<?php

namespace App\Filament\DeskWidgets;

use App\Models\WholesaleWhiteLabelRecord;
use App\Models\WholesaleWhiteLabelParty;
use App\Models\WholesaleWhiteLabelCash;
use App\Models\WholesaleWhiteLabelCrew;
use App\Models\WholesaleWhiteLabelSupply;
use App\Models\WholesaleWhiteLabelDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Wholesale White Label', (string) WholesaleWhiteLabelRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Wholesale White Label', (string) WholesaleWhiteLabelParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live party rows')->color('primary'),            Stat::make('Money · Amberdock', (string) WholesaleWhiteLabelCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Lagos', (string) WholesaleWhiteLabelCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Wholesale White Label', (string) WholesaleWhiteLabelSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Amberdock', (string) WholesaleWhiteLabelDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'NGN') . ' · live diary rows')->color('primary'),
        ];
    }
}
