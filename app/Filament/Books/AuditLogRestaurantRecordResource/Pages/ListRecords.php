<?php

namespace App\Filament\Books\AuditLogRestaurantRecordResource\Pages;

use App\Filament\Books\AuditLogRestaurantRecordResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = AuditLogRestaurantRecordResource::class;
}
