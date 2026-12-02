<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogRestaurantSupply extends Model
{
    protected $table = 'b0141_supply';

    protected $fillable = ['supplier_name', 'preferred', 'contact_name', 'quality_ok', 'warehouse_name', 'currency_code'];

    protected $casts = ['preferred' => 'boolean', 'quality_ok' => 'boolean'];
}
