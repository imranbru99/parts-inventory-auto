<?php

namespace App\Filament\DeskWidgets;

use App\Models\PartsInventoryAutoRecord;
use App\Models\PartsInventoryAutoParty;
use App\Models\PartsInventoryAutoCash;
use App\Models\PartsInventoryAutoCrew;
use App\Models\PartsInventoryAutoSupply;
use App\Models\PartsInventoryAutoDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Parts Inventory Auto', (string) PartsInventoryAutoRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Parts Inventory Auto', (string) PartsInventoryAutoParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live party rows')->color('primary'),            Stat::make('Money · Groveloft', (string) PartsInventoryAutoCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Hanoi', (string) PartsInventoryAutoCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Parts Inventory Auto', (string) PartsInventoryAutoSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Groveloft', (string) PartsInventoryAutoDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'VND') . ' · live diary rows')->color('primary'),
        ];
    }
}
