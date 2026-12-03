<?php

namespace App\Filament\Pages;

use App\Enums\AppointmentStatus;
use App\Models\AppointmentRequest;
use App\Models\Chamber;
use App\Support\ChamberHours;
use BackedEnum;
use Carbon\CarbonImmutable;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Livewire\Attributes\Url;
use UnitEnum;

/**
 * The day's patient list for the chamber desk, in serial order, ready to
 * print. Open to admins and reception staff.
 */
class DailySerialList extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedPrinter;

    protected static string|UnitEnum|null $navigationGroup = 'Appointments';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Daily serial list';

    protected static ?string $title = 'Daily serial list';

    protected static ?string $slug = 'daily-serial-list';

    protected string $view = 'filament.pages.daily-serial-list';

    #[Url]
    public string $date = '';

    public function mount(): void
    {
        if (! $this->validDate($this->date)) {
            $this->date = CarbonImmutable::now(config('site.timezone'))->toDateString();
        }
    }

    public function previousDay(): void
    {
        $this->date = $this->day()->subDay()->toDateString();
    }

    public function nextDay(): void
    {
        $this->date = $this->day()->addDay()->toDateString();
    }

    public function today(): void
    {
        $this->date = CarbonImmutable::now(config('site.timezone'))->toDateString();
    }

    private function validDate(string $value): bool
    {
        return (bool) preg_match('/^\d{4}-\d{2}-\d{2}$/', $value) && strtotime($value) !== false;
    }

    private function day(): CarbonImmutable
    {
        return CarbonImmutable::parse($this->validDate($this->date) ? $this->date : 'today', config('site.timezone'));
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $day = $this->day();
        $requests = AppointmentRequest::query()
            ->with('chamber')
            ->whereDate('preferred_date', $day->toDateString())
            ->get();

        $listed = $requests
            ->whereIn('status', [AppointmentStatus::Confirmed, AppointmentStatus::Completed])
            ->sortBy(fn (AppointmentRequest $r) => [$r->serial_number ?? PHP_INT_MAX, $r->created_at])
            ->values();

        $chamber = Chamber::published()->ordered()->first();

        return [
            'day' => $day,
            'listed' => $listed,
            'pendingCount' => $requests->where('status', AppointmentStatus::Pending)->count(),
            'patientCancelled' => $requests
                ->where('status', AppointmentStatus::Cancelled)
                ->whereNotNull('cancelled_by_patient_at')
                ->sortBy('serial_number')
                ->values(),
            'chamber' => $chamber,
            'hours' => $chamber?->hoursFor($day->dayOfWeek),
            'closed' => $chamber && ! $chamber->isOpenOn($day->dayOfWeek),
            'hoursLabel' => $chamber ? implode(' · ', ChamberHours::summary($chamber, 'en')) : '',
        ];
    }
}
