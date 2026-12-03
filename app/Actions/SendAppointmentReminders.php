<?php

namespace App\Actions;

use App\Enums\AppointmentStatus;
use App\Jobs\SendSms;
use App\Models\AppointmentRequest;
use App\Settings\GeneralSettings;
use App\Support\SmsDetails;
use Carbon\CarbonImmutable;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Cache;

/**
 * Texts confirmed patients the evening before their visit, with a link to
 * cancel if they cannot come. Run every 15 minutes by the scheduler; each
 * patient gets at most one reminder per visit.
 *
 * - Sends only from the configured time until 3 hours later (never after
 *   22:30), so a server that was down does not text patients at midnight.
 * - Skips patients who got their confirmation SMS earlier the same day.
 */
class SendAppointmentReminders
{
    public const LATEST = '22:30';

    public function __construct(private readonly GeneralSettings $settings) {}

    public function enabled(): bool
    {
        return $this->settings->sms_reminders_enabled;
    }

    /** Whether reminders may go out at this moment (Dhaka time). */
    public function windowOpen(?CarbonInterface $now = null): bool
    {
        $now = CarbonImmutable::instance($now ?? now())->setTimezone(config('site.timezone'));
        [$start, $end] = $this->window($now);

        return $now->betweenIncluded($start, $end);
    }

    /** @return array{0: CarbonImmutable, 1: CarbonImmutable} */
    public function window(CarbonImmutable $now): array
    {
        $start = $now->setTimeFromTimeString($this->settings->sms_reminder_time);
        $latest = $now->setTimeFromTimeString(self::LATEST);

        return [$start, $start->addHours(3)->min($latest)];
    }

    /** @return Collection<int, AppointmentRequest> */
    public function due(?CarbonInterface $now = null): Collection
    {
        $now = CarbonImmutable::instance($now ?? now())->setTimezone(config('site.timezone'));
        $startOfToday = $now->startOfDay()->utc();

        return AppointmentRequest::query()
            ->with('chamber')
            ->where('status', AppointmentStatus::Confirmed)
            ->whereDate('preferred_date', $now->addDay()->toDateString())
            ->whereNotNull('serial_number')
            ->whereNull('reminder_sms_sent_at')
            ->where(fn ($q) => $q->whereNull('confirmation_sms_sent_at')->orWhere('confirmation_sms_sent_at', '<', $startOfToday))
            ->orderBy('serial_number')
            ->get();
    }

    /** Queues the reminders that are due now. Returns how many were queued. */
    public function handle(?CarbonInterface $now = null): int
    {
        if (! $this->enabled() || ! $this->windowOpen($now)) {
            return 0;
        }

        $queued = 0;

        foreach ($this->due($now) as $appointment) {
            // One attempt per visit, even if two schedulers overlap or the
            // gateway fails: never risk texting a patient twice.
            if (! Cache::add("sms-reminder:{$appointment->getKey()}:{$appointment->preferred_date->toDateString()}", true, now()->addDays(2))) {
                continue;
            }

            SendSms::dispatch($appointment, $this->message($appointment), SendSms::REMINDER);
            $queued++;
        }

        return $queued;
    }

    public function message(AppointmentRequest $appointment): string
    {
        $details = SmsDetails::for($appointment);

        // No chamber name: it would make a Bangla text three SMS parts
        // instead of two, and the link page shows the full details.
        return __($details['time'] !== '' ? 'site.sms.reminder' : 'site.sms.reminder_no_time', [
            'serial' => $details['serial'],
            'date' => $details['date'],
            'time' => $details['time'],
            'link' => localized_route('serial.manage', ['token' => $appointment->manageToken()], $details['locale']),
        ], $details['locale']);
    }
}
