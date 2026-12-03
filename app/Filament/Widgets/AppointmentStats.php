<?php

namespace App\Filament\Widgets;

use App\Enums\AppointmentStatus;
use App\Filament\Pages\DailySerialList;
use App\Models\AppointmentRequest;
use App\Models\Chamber;
use App\Support\ChamberHours;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AppointmentStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $today = now(config('site.timezone'))->toDateString();

        $chamber = Chamber::published()->ordered()->first();
        $status = $chamber ? ChamberHours::status($chamber, now(), 'en') : null;
        $todayCount = AppointmentRequest::query()
            ->whereIn('status', [AppointmentStatus::Confirmed, AppointmentStatus::Completed])
            ->whereDate('preferred_date', $today)
            ->count();

        return [
            Stat::make('Chamber today', $status ? ($status['open'] ? 'Open now' : 'Closed now') : '—')
                ->description(($status['text'] ?? '').' · '.$todayCount.' patient(s) on the list')
                ->color($status && $status['open'] ? 'success' : 'gray')
                ->url(DailySerialList::getUrl()),
            Stat::make('Waiting for a call-back', AppointmentRequest::pending()->count())
                ->description('Pending serial requests')
                ->color('warning'),
            Stat::make('Requests this week', AppointmentRequest::query()
                ->where('created_at', '>=', now()->subDays(7))
                ->count()),
        ];
    }
}
