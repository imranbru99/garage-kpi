<?php

namespace App\Filament\DeskWidgets;

use App\Models\GarageKpiRecord;
use App\Models\GarageKpiParty;
use App\Models\GarageKpiCash;
use App\Models\GarageKpiCrew;
use App\Models\GarageKpiSupply;
use App\Models\GarageKpiDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Garage KPI', (string) GarageKpiRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Garage KPI', (string) GarageKpiParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Yarrowloft', (string) GarageKpiCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Dublin', (string) GarageKpiCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Garage KPI', (string) GarageKpiSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Yarrowloft', (string) GarageKpiDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
