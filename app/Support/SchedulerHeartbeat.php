<?php

namespace App\Support;

use Illuminate\Support\Carbon;

/**
 * The scheduler writes the time to a file every minute so `site:check` can tell
 * whether cron is running. A file, not the cache: every deploy clears the cache
 * (`optimize:clear`), which made a running scheduler look as if it never ran.
 */
final class SchedulerHeartbeat
{
    public static function path(): string
    {
        // storage/framework/schedule-* is git-ignored.
        return storage_path('framework/schedule-heartbeat');
    }

    public static function beat(): void
    {
        file_put_contents(self::path(), now()->toIso8601String(), LOCK_EX);
    }

    public static function last(): ?Carbon
    {
        $value = is_file(self::path()) ? trim((string) file_get_contents(self::path())) : '';

        return $value !== '' ? Carbon::parse($value) : null;
    }
}
