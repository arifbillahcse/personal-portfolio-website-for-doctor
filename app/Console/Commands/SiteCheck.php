<?php

namespace App\Console\Commands;

use App\Enums\UserRole;
use App\Models\DoctorProfile;
use App\Models\Service;
use App\Models\Testimonial;
use App\Models\User;
use App\Settings\GeneralSettings;
use App\Settings\SeoSettings;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

/**
 * Launch / health checklist for the live server:
 *   php artisan site:check
 * FAIL = must fix (exit code 1), WARN = should look at, OK = fine.
 */
class SiteCheck extends Command
{
    protected $signature = 'site:check';

    protected $description = 'Check that the server and site are ready for (and healthy in) production';

    /** @var list<array{string, string, string}> */
    private array $rows = [];

    public function handle(): int
    {
        $this->environment();
        $this->database();
        $this->runtime();
        $this->content();

        $this->table(['', 'Check', 'Details'], $this->rows);

        $failed = collect($this->rows)->where(0, 'FAIL')->count();
        $warned = collect($this->rows)->where(0, 'WARN')->count();
        $failed
            ? $this->error("{$failed} problem(s) to fix, {$warned} warning(s).")
            : $this->info("No blocking problems. {$warned} warning(s).");

        return $failed ? self::FAILURE : self::SUCCESS;
    }

    private function pass(string $check, string $detail = ''): void
    {
        $this->rows[] = ['OK', $check, $detail];
    }

    private function caution(string $check, string $detail): void
    {
        $this->rows[] = ['WARN', $check, $detail];
    }

    private function problem(string $check, string $detail): void
    {
        $this->rows[] = ['FAIL', $check, $detail];
    }

    private function check(bool $passed, string $check, string $okDetail, string $failDetail, bool $blocking = true): void
    {
        if ($passed) {
            $this->pass($check, $okDetail);
        } elseif ($blocking) {
            $this->problem($check, $failDetail);
        } else {
            $this->caution($check, $failDetail);
        }
    }

    private function environment(): void
    {
        $this->check(app()->isProduction(), 'APP_ENV', 'production', 'Set APP_ENV=production.');
        $this->check(! config('app.debug'), 'APP_DEBUG', 'off', 'Set APP_DEBUG=false — debug pages leak secrets.');
        $this->check(filled(config('app.key')), 'APP_KEY', 'set', 'Run php artisan key:generate.');
        $this->check(str_starts_with((string) config('app.url'), 'https://'), 'APP_URL', (string) config('app.url'), 'Use the real https:// domain (image and sitemap links are built from it).');
        $this->check(
            ! in_array(config('mail.default'), ['log', 'array'], true),
            'Mailer',
            (string) config('mail.default'),
            'MAIL_MAILER is "'.config('mail.default').'" — staff emails are not sent.',
            blocking: false,
        );
        $this->check(config('queue.default') !== 'sync', 'Queue connection', (string) config('queue.default'), 'QUEUE_CONNECTION=sync makes the form wait for email/SMS.', blocking: false);
        $this->check(config('session.secure') === true, 'Secure cookies', 'on', 'Set SESSION_SECURE_COOKIE=true on HTTPS.', blocking: false);
    }

    private function database(): void
    {
        try {
            DB::connection()->getPdo();
            $this->pass('Database', DB::connection()->getDriverName().' connected');
        } catch (Throwable $e) {
            $this->problem('Database', 'Cannot connect: '.$e->getMessage());

            return;
        }

        $migrator = app('migrator');
        $files = $migrator->getMigrationFiles($migrator->paths() ?: [database_path('migrations')]);
        $pending = $migrator->repositoryExists() ? count(array_diff(array_keys($files), $migrator->getRepository()->getRan())) : count($files);
        $this->check($pending === 0, 'Migrations', 'up to date', "{$pending} pending — run php artisan migrate --force.");
    }

    private function runtime(): void
    {
        $this->check(is_link(public_path('storage')) || is_dir(public_path('storage')), 'Storage link', 'public/storage exists', 'Run php artisan storage:link (uploaded photos 404 otherwise).');
        $this->check(is_writable(storage_path('framework')) && is_writable(storage_path('logs')), 'Writable storage', 'ok', 'storage/ must be writable by the web user.');

        $beat = Cache::get('site:scheduler-heartbeat');
        $this->check(
            $beat && Carbon::parse($beat)->gt(now()->subMinutes(5)),
            'Scheduler (cron)',
            'last ran '.($beat ? Carbon::parse($beat)->diffForHumans() : ''),
            $beat ? 'Last ran '.Carbon::parse($beat)->diffForHumans().' — is the cron entry installed?' : 'Never ran — install deploy/cron/doctor-site.',
        );

        if (config('queue.default') === 'database') {
            $stuck = DB::table('jobs')->where('created_at', '<', now()->subMinutes(10)->getTimestamp())->count();
            $this->check($stuck === 0, 'Queue worker', 'no stuck jobs', "{$stuck} job(s) waiting >10 min — is the Supervisor worker running?");
        }
        $failedJobs = DB::table('failed_jobs')->count();
        $this->check($failedJobs === 0, 'Failed jobs', 'none', "{$failedJobs} failed — see php artisan queue:failed.", blocking: false);

        $disk = config('backup.backup.destination.disks')[0] ?? null;
        $latest = $disk ? collect(Storage::disk($disk)->allFiles())->filter(fn ($f) => str_ends_with($f, '.zip'))
            ->map(fn ($f) => Storage::disk($disk)->lastModified($f))->max() : null;
        $this->check(
            $latest && $latest > now()->subDays(2)->getTimestamp(),
            'Backups',
            'latest '.($latest ? Carbon::createFromTimestamp($latest)->diffForHumans() : ''),
            $latest ? 'Latest backup is '.Carbon::createFromTimestamp($latest)->diffForHumans().'.' : 'No backup yet — run php artisan backup:run.',
            blocking: false,
        );
        $this->check(filled(config('backup.backup.password')), 'Backup encryption', 'on', 'Set BACKUP_ARCHIVE_PASSWORD (backups contain patient data).', blocking: false);
        $this->check(count(config('backup.backup.destination.disks')) > 1, 'Off-server backup copy', implode(', ', config('backup.backup.destination.disks')), 'Only one backup disk — add an off-server copy (BACKUP_DISKS=backups,s3).', blocking: false);
        $this->check(is_file(public_path('fonts/fonts.css')), 'Self-hosted fonts', 'public/fonts', 'Run php artisan site:fetch-fonts.', blocking: false);
    }

    private function content(): void
    {
        $this->check(User::where('role', UserRole::Admin)->exists(), 'Admin user', 'exists', 'Create one: php artisan site:user you@example.com');

        $general = app(GeneralSettings::class);
        $this->check(filled(array_filter($general->notification_emails)), 'Staff notification emails', implode(', ', $general->notification_emails), 'Add recipients in Admin > Settings > Contact & links.', blocking: false);
        $this->check(DoctorProfile::current()->getFirstMedia('portrait') !== null, 'Doctor portrait', 'uploaded', 'Still the flyer crop — upload a professional photo.', blocking: false);

        $unreviewed = Service::published()->whereNull('reviewed_at')->count();
        $this->check($unreviewed === 0, 'Condition pages reviewed', 'all', "{$unreviewed} not yet checked by the doctor.", blocking: false);

        $this->check(app(SeoSettings::class)->allow_indexing, 'Search indexing', 'on', 'Off (noindex) — switch on in Settings > SEO at launch.', blocking: false);
        $this->check(filled($general->google_reviews_url), 'Google reviews link', 'set', 'Not set — needed for the review QR poster.', blocking: false);
        $this->check(Testimonial::published()->exists(), 'Patient reviews', 'published', 'None yet — the homepage shows sample reviews (tagged) until one is published.', blocking: false);

        if ($general->sms_confirmations_enabled || $general->sms_reminders_enabled) {
            $this->check(config('sms.driver') === 'http', 'SMS gateway', 'http', 'Patient SMS is switched on in admin, but SMS_DRIVER is "'.config('sms.driver').'" — texts only go to the log.', blocking: false);
        }
    }
}
