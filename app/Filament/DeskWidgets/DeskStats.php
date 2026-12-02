<?php

namespace App\Filament\DeskWidgets;

use App\Models\TimeBill;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Time and bill', (string) TimeBill::query()->count())
                ->description('Timebill records')
                ->color('primary'),
        ];
    }
}
