<?php

namespace App\Filament\Widgets;

use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use BezhanSalleh\FilamentShield\Traits\HasWidgetShield;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SystemOverView extends StatsOverviewWidget
{
    use HasWidgetShield;

    protected static ?int $sort = 0;

    protected function getStats(): array
    {
        return [
            stat::make('Number of Users', User::count()),
            stat::make('Number of Clients', Client::count()),
            stat::make('Number of Projects', Project::count()),
            stat::make('Number of Tasks', Task::count()),
        ];
    }
}
