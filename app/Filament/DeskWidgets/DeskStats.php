<?php

namespace App\Filament\DeskWidgets;

use App\Models\TransportIntegrationRecord;
use App\Models\TransportIntegrationParty;
use App\Models\TransportIntegrationCash;
use App\Models\TransportIntegrationCrew;
use App\Models\TransportIntegrationSupply;
use App\Models\TransportIntegrationDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Transport Integration', (string) TransportIntegrationRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Transport Integration', (string) TransportIntegrationParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live party rows')->color('primary'),            Stat::make('Money · Lanternline', (string) TransportIntegrationCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Cairo', (string) TransportIntegrationCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Transport Integration', (string) TransportIntegrationSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Lanternline', (string) TransportIntegrationDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EGP') . ' · live diary rows')->color('primary'),
        ];
    }
}
