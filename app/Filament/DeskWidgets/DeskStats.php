<?php

namespace App\Filament\DeskWidgets;

use App\Models\AuditLogRestaurantRecord;
use App\Models\AuditLogRestaurantParty;
use App\Models\AuditLogRestaurantCash;
use App\Models\AuditLogRestaurantCrew;
use App\Models\AuditLogRestaurantSupply;
use App\Models\AuditLogRestaurantDiary;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            
Stat::make('Audit Log Restaurant', (string) AuditLogRestaurantRecord::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live record rows')->color('primary'),            Stat::make('Accounts · Audit Log Restaurant', (string) AuditLogRestaurantParty::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live party rows')->color('primary'),            Stat::make('Money · Orcharddesk', (string) AuditLogRestaurantCash::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live cash rows')->color('primary'),            Stat::make('Crew · Karachi', (string) AuditLogRestaurantCrew::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live crew rows')->color('primary'),            Stat::make('Suppliers · Audit Log Restaurant', (string) AuditLogRestaurantSupply::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live supply rows')->color('primary'),            Stat::make('Diary · Orcharddesk', (string) AuditLogRestaurantDiary::query()->count())->description(\App\Models\Setting::getValue('currency', 'PKR') . ' · live diary rows')->color('primary'),
        ];
    }
}
