<?php

namespace App\Filament\Widgets;

use App\Models\Task;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverView extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Tareas', Task::count()),
        ];
    }
}
