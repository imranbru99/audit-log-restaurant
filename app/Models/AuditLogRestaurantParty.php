<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogRestaurantParty extends Model
{
    protected $table = 'b0141_party';

    protected $fillable = ['guest_name', 'favourite_dish', 'cover_count', 'account_name', 'balance_due', 'external_ref'];

    protected $casts = ['balance_due' => 'decimal:2'];
}
