<?php

namespace App\Filament\DeskWidgets;

use App\Models\MarketReport;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Reports', (string) MarketReport::query()->count())
                ->description('Marketreport records')
                ->color('primary'),
        ];
    }
}
