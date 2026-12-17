<?php

namespace App\Support;

use App\Models\Chamber;
use Carbon\CarbonInterface;

/**
 * Opening-hours presentation for a chamber: grouped summaries
 * ("Sat – Thu · 4 PM – 9 PM") and the live "open now" status.
 * Weeks start on Saturday, as on the client's flyer.
 */
final class ChamberHours
{
    /** Bangladesh working-week order: Saturday … Friday. */
    public const WEEK = [6, 0, 1, 2, 3, 4, 5];

    /** @return list<string> */
    public static function summary(Chamber $chamber, ?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $groups = [];

        foreach (self::WEEK as $day) {
            $hours = $chamber->hoursFor($day);
            $key = $hours ? $hours['opens'].'-'.$hours['closes'] : null;
            $last = array_key_last($groups);

            if ($key !== null && $last !== null && $groups[$last]['key'] === $key && $groups[$last]['to'] === self::previous($day)) {
                $groups[$last]['to'] = $day;
            } elseif ($key !== null) {
                $groups[] = ['key' => $key, 'from' => $day, 'to' => $day, 'hours' => $hours];
            }
        }

        return array_map(function (array $g) use ($locale) {
            $days = $g['from'] === $g['to']
                ? self::dayName($g['from'], $locale)
                : self::dayName($g['from'], $locale).' – '.self::dayName($g['to'], $locale);

            return $days.' · '.TimeLabel::format($g['hours']['opens'], $locale).' – '.TimeLabel::format($g['hours']['closes'], $locale);
        }, $groups);
    }

    /**
     * Days the chamber has no hours, as long names ("Friday"). Empty when it is open every day
     * or has no hours at all.
     *
     * @return list<string>
     */
    public static function closedDays(Chamber $chamber, ?string $locale = null): array
    {
        $closed = array_values(array_filter(self::WEEK, fn (int $day) => ! $chamber->hoursFor($day)));

        return count($closed) === 7 ? [] : array_map(fn (int $day) => self::dayName($day, $locale, 'long'), $closed);
    }

    /** @return array{open: bool, text: string} */
    public static function status(Chamber $chamber, CarbonInterface $now, ?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $local = $now->copy()->setTimezone(config('site.timezone'));
        $today = $chamber->hoursFor($local->dayOfWeek);
        $time = $local->format('H:i');

        if ($today && $time >= $today['opens'] && $time < $today['closes']) {
            return ['open' => true, 'text' => __('site.status.open', ['time' => TimeLabel::format($today['closes'], $locale)], $locale)];
        }

        if ($today && $time < $today['opens']) {
            return ['open' => false, 'text' => __('site.status.opens_today', ['time' => TimeLabel::format($today['opens'], $locale)], $locale)];
        }

        for ($offset = 1; $offset <= 7; $offset++) {
            $day = ($local->dayOfWeek + $offset) % 7;
            if ($hours = $chamber->hoursFor($day)) {
                $time = TimeLabel::format($hours['opens'], $locale);

                return ['open' => false, 'text' => $offset === 1
                    ? __('site.status.opens_tomorrow', ['time' => $time], $locale)
                    : __('site.status.opens_on', ['day' => self::dayName($day, $locale, 'long'), 'time' => $time], $locale)];
            }
        }

        return ['open' => false, 'text' => __('site.status.closed', [], $locale)];
    }

    public static function dayName(int $day, ?string $locale = null, string $style = 'short'): string
    {
        return __("site.days.$style.$day", [], $locale ?? app()->getLocale());
    }

    private static function previous(int $day): int
    {
        $i = array_search($day, self::WEEK, true);

        return self::WEEK[($i + 6) % 7];
    }
}
