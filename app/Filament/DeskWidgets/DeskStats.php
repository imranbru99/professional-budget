<?php

namespace App\Filament\DeskWidgets;

use App\Models\ProfessionalBudgetRecord;
use App\Models\ProfessionalBudgetParty;
use App\Models\ProfessionalBudgetCash;
use App\Models\ProfessionalBudgetCrew;
use App\Models\ProfessionalBudgetSupply;
use App\Models\ProfessionalBudgetDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Professional Budget', (string) ProfessionalBudgetRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Professional Budget', (string) ProfessionalBudgetParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live party rows')->color('primary'),            Stat::make('Money · Quietgate', (string) ProfessionalBudgetCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Madrid', (string) ProfessionalBudgetCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Professional Budget', (string) ProfessionalBudgetSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Quietgate', (string) ProfessionalBudgetDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'EUR') . ' · live diary rows')->color('primary'),
        ];
    }
}
