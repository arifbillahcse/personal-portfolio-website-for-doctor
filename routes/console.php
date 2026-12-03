<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schedule;

// Deletes closed appointment requests older than the retention window
// (config/site.php → appointments.retention_days). Patient data minimisation.
Schedule::command('model:prune')->dailyAt('03:15')->timezone(config('site.timezone'));

// Backups (config/backup.php): database + uploaded photos, every night in
// Dhaka time, then old archives are cleaned up and the backups checked.
Schedule::command('backup:run')->dailyAt('02:30')->timezone(config('site.timezone'))->onOneServer()->withoutOverlapping();
Schedule::command('backup:clean')->dailyAt('03:30')->timezone(config('site.timezone'));
Schedule::command('backup:monitor')->dailyAt('09:00')->timezone(config('site.timezone'));

// Evening-before reminder SMS to confirmed patients. The action itself
// checks the on/off setting and the sending window (Admin → Settings).
Schedule::command('site:send-reminders')->everyFifteenMinutes()->timezone(config('site.timezone'))->onOneServer()->withoutOverlapping();

// Monthly report to the staff email list (counts only, no patient data).
Schedule::command('site:report --email')->monthlyOn(1, '09:10')->timezone(config('site.timezone'));

// Heartbeat so `php artisan site:check` can tell whether cron is running.
Schedule::call(fn () => Cache::forever('site:scheduler-heartbeat', now()->toIso8601String()))
    ->everyMinute()
    ->name('scheduler-heartbeat');
