<?php

namespace App\Filament\Widgets;

use App\Support\LaunchChecklist;
use Filament\Widgets\Widget;

/**
 * "Before launch" to-do list on the dashboard, for admins only. Hides
 * itself once everything is done.
 */
class LaunchChecklistWidget extends Widget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    protected string $view = 'filament.widgets.launch-checklist';

    public static function canView(): bool
    {
        return (auth()->user()?->isAdmin() ?? false)
            && collect(LaunchChecklist::items())->contains('done', false);
    }

    /** @return array<string, mixed> */
    protected function getViewData(): array
    {
        $items = LaunchChecklist::items();

        return [
            'items' => $items,
            'done' => collect($items)->where('done', true)->count(),
            'total' => count($items),
        ];
    }
}
