<?php

namespace App\Filament\Widgets;

use App\Enums\AppointmentStatus;
use App\Models\AppointmentRequest;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AppointmentStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $today = now(config('site.timezone'))->toDateString();

        return [
            Stat::make('Waiting for a call-back', AppointmentRequest::pending()->count())
                ->description('Pending serial requests')
                ->color('warning'),
            Stat::make('Confirmed for today', AppointmentRequest::query()
                ->where('status', AppointmentStatus::Confirmed)
                ->whereDate('preferred_date', $today)
                ->count()),
            Stat::make('Requests this week', AppointmentRequest::query()
                ->where('created_at', '>=', now()->subDays(7))
                ->count()),
        ];
    }
}
