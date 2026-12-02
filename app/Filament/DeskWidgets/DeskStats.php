<?php

namespace App\Filament\DeskWidgets;

use App\Models\MailList;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Lists', (string) MailList::query()->count())
                ->description('Listbook records')
                ->color('primary'),
        ];
    }
}
