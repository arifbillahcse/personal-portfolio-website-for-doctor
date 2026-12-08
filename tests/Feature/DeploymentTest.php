<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\SchedulerHeartbeat;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class DeploymentTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    protected string $seeder = DatabaseSeeder::class;

    protected function setUp(): void
    {
        parent::setUp();
        @unlink(SchedulerHeartbeat::path());
    }

    protected function tearDown(): void
    {
        @unlink(SchedulerHeartbeat::path());
        parent::tearDown();
    }

    public function test_the_heartbeat_survives_a_cache_clear(): void
    {
        SchedulerHeartbeat::beat();
        Artisan::call('cache:clear');

        [, $output] = $this->siteCheck();

        $this->assertMatchesRegularExpression('/OK\s*\|\s*Scheduler \(cron\)/', $output);
    }

    private function siteCheck(): array
    {
        $code = Artisan::call('site:check');

        return [$code, Artisan::output()];
    }

    public function test_site_check_blocks_a_non_production_setup(): void
    {
        [$code, $output] = $this->siteCheck();

        $this->assertSame(1, $code);
        $this->assertMatchesRegularExpression('/FAIL\s*\|\s*APP_ENV/', $output);
        $this->assertMatchesRegularExpression('/FAIL\s*\|\s*Admin user/', $output);
        $this->assertMatchesRegularExpression('/FAIL\s*\|\s*Scheduler \(cron\)/', $output);
        $this->assertMatchesRegularExpression('/OK\s*\|\s*Migrations/', $output);
        $this->assertMatchesRegularExpression('/WARN\s*\|\s*Condition pages reviewed\s*\|\s*10 not yet checked/', $output);
        $this->assertMatchesRegularExpression('/WARN\s*\|\s*Patient reviews\s*\|\s*None yet — the homepage shows sample reviews/', $output);
    }

    public function test_site_check_passes_for_a_healthy_production_server(): void
    {
        $this->app->detectEnvironment(fn () => 'production');
        config([
            'app.debug' => false,
            'app.url' => 'https://example.com',
            'session.secure' => true,
        ]);
        User::factory()->admin()->create();
        SchedulerHeartbeat::beat();

        // A fresh checkout (CI) has no public/storage link yet; create it
        // for this test and remove it again only if we made it.
        $madeLink = ! file_exists(public_path('storage'));
        if ($madeLink) {
            Artisan::call('storage:link');
        }

        try {
            [$code, $output] = $this->siteCheck();
        } finally {
            if ($madeLink && is_link(public_path('storage'))) {
                unlink(public_path('storage'));
            }
        }

        $this->assertSame(0, $code, $output);
        $this->assertMatchesRegularExpression('/OK\s*\|\s*Scheduler \(cron\)/', $output);
        $this->assertStringContainsString('No blocking problems', $output);
    }

    public function test_stale_scheduler_heartbeat_is_reported(): void
    {
        file_put_contents(SchedulerHeartbeat::path(), now()->subHour()->toIso8601String());

        [, $output] = $this->siteCheck();

        $this->assertMatchesRegularExpression('/FAIL\s*\|\s*Scheduler \(cron\)\s*\|\s*Last ran 1 hour ago/', $output);
    }

    public function test_backups_and_maintenance_jobs_are_scheduled(): void
    {
        $commands = collect(app(Schedule::class)->events())->map(fn ($e) => $e->command ?? $e->description)->implode("\n");

        foreach (['backup:run', 'backup:clean', 'backup:monitor', 'model:prune', 'scheduler-heartbeat'] as $job) {
            $this->assertStringContainsString($job, $commands);
        }
    }

    public function test_backup_config_is_safe_by_default(): void
    {
        $this->assertSame(['backups'], config('backup.backup.destination.disks'));
        $this->assertSame([storage_path('app/public')], config('backup.backup.source.files.include'));
        $this->assertSame(storage_path('app/backups'), config('filesystems.disks.backups.root'));
        // Backups never land in a web-served folder.
        $this->assertStringNotContainsString(public_path(), config('filesystems.disks.backups.root'));
        // Without a recipient, no mail is attempted.
        $this->assertSame([], collect(config('backup.notifications.notifications'))->flatten()->all());
    }
}
