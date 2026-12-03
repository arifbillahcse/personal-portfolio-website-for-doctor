<?php

namespace App\Support;

use App\Enums\AppointmentStatus;
use App\Enums\ArticleStatus;
use App\Models\AppointmentRequest;
use App\Models\Article;
use App\Models\Service;
use App\Models\Testimonial;
use Carbon\CarbonImmutable;

/**
 * Numbers for the monthly report to the client: how many patients asked
 * for a serial through the website, how staff handled them, and what
 * content was added. Counts only — no patient names or phone numbers.
 */
final class MonthlyReport
{
    public readonly CarbonImmutable $from;

    public readonly CarbonImmutable $to;

    public function __construct(CarbonImmutable $month)
    {
        $tz = config('site.timezone');
        $this->from = $month->setTimezone($tz)->startOfMonth();
        $this->to = $this->from->endOfMonth();
    }

    public static function forPreviousMonth(): self
    {
        return new self(CarbonImmutable::now(config('site.timezone'))->subMonthNoOverflow());
    }

    public function label(): string
    {
        return $this->from->format('F Y');
    }

    /** @return array<string, int|string> */
    public function requests(): array
    {
        $base = AppointmentRequest::query()->whereBetween('created_at', [$this->from->utc(), $this->to->utc()]);
        $total = (clone $base)->count();

        $byStatus = (clone $base)->selectRaw('status, count(*) as n')->groupBy('status')->pluck('n', 'status');
        $confirmedOrSeen = (int) ($byStatus[AppointmentStatus::Confirmed->value] ?? 0) + (int) ($byStatus[AppointmentStatus::Completed->value] ?? 0);

        return [
            'Total requests' => $total,
            'From the website' => (clone $base)->whereNotNull('ip_address')->count(),
            'Added by staff (phone)' => (clone $base)->whereNull('ip_address')->count(),
            'Confirmed or seen' => $confirmedOrSeen,
            'Confirmation rate' => $total ? round($confirmedOrSeen / $total * 100).'%' : '—',
            'Still pending' => (int) ($byStatus[AppointmentStatus::Pending->value] ?? 0),
            'Cancelled / no-show' => (int) ($byStatus[AppointmentStatus::Cancelled->value] ?? 0) + (int) ($byStatus[AppointmentStatus::NoShow->value] ?? 0),
            'New patients' => (clone $base)->where('visit_type', 'new')->count(),
            'Follow-ups' => (clone $base)->where('visit_type', 'follow_up')->count(),
            'Bangla page' => (clone $base)->where('locale', 'bn')->count(),
            'English page' => (clone $base)->where('locale', 'en')->count(),
            'Confirmation SMS sent' => (clone $base)->whereNotNull('confirmation_sms_sent_at')->count(),
            'Reminder SMS sent' => (clone $base)->whereNotNull('reminder_sms_sent_at')->count(),
            'Cancelled by patient (SMS link)' => (clone $base)->whereNotNull('cancelled_by_patient_at')->count(),
        ];
    }

    /** @return array<string, int> */
    public function content(): array
    {
        $between = [$this->from->utc(), $this->to->utc()];

        return [
            'Articles published' => Article::where('status', ArticleStatus::Published)->whereBetween('published_at', $between)->count(),
            'Draft articles waiting' => Article::where('status', ArticleStatus::Draft)->count(),
            'Reviews added (published)' => Testimonial::published()->whereBetween('created_at', $between)->count(),
            'Condition pages not yet doctor-reviewed' => Service::published()->whereNull('reviewed_at')->count(),
        ];
    }

    /** Busiest preferred days of the week, e.g. ["Saturday" => 12, …]. @return array<string, int> */
    public function busiestDays(): array
    {
        return AppointmentRequest::query()
            ->whereBetween('created_at', [$this->from->utc(), $this->to->utc()])
            ->get(['preferred_date'])
            ->countBy(fn ($r) => $r->preferred_date->format('l'))
            ->sortDesc()
            ->all();
    }
}
