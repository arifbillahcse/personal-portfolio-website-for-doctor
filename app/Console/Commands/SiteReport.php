<?php

namespace App\Console\Commands;

use App\Notifications\MonthlyReportNotification;
use App\Settings\GeneralSettings;
use App\Support\MonthlyReport;
use Carbon\CarbonImmutable;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

/**
 *   php artisan site:report                 # last month, printed
 *   php artisan site:report --month=2027-01
 *   php artisan site:report --email         # also email the staff list
 *
 * Scheduled on the 1st of each month with --email (routes/console.php).
 */
class SiteReport extends Command
{
    protected $signature = 'site:report {--month= : YYYY-MM (default: last month)} {--email : Email it to the staff notification addresses}';

    protected $description = 'Monthly website report: serial requests and content activity (counts only, no patient data)';

    public function handle(GeneralSettings $settings): int
    {
        $month = $this->option('month');
        if ($month !== null && ! preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month)) {
            $this->error('Use --month=YYYY-MM, e.g. --month=2027-01.');

            return self::FAILURE;
        }

        $report = $month
            ? new MonthlyReport(CarbonImmutable::createFromFormat('!Y-m', $month, config('site.timezone')))
            : MonthlyReport::forPreviousMonth();

        $this->info('Website report — '.$report->label());
        $this->table(['Serial requests', ''], collect($report->requests())->map(fn ($v, $k) => [$k, $v])->values());
        $this->table(['Content', ''], collect($report->content())->map(fn ($v, $k) => [$k, $v])->values());
        if ($days = $report->busiestDays()) {
            $this->table(['Most requested days', ''], collect($days)->take(3)->map(fn ($v, $k) => [$k, $v])->values());
        }

        if ($this->option('email')) {
            $emails = array_values(array_filter($settings->notification_emails));
            if ($emails === []) {
                $this->warn('No staff notification emails set (Admin > Settings > Contact & links); nothing sent.');

                return self::SUCCESS;
            }
            Notification::route('mail', $emails)->notify(MonthlyReportNotification::from($report));
            $this->info('Emailed to '.implode(', ', $emails).'.');
        }

        return self::SUCCESS;
    }
}
