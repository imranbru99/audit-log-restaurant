<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogRestaurantCash extends Model
{
    protected $table = 'b0141_cash';

    protected $fillable = ['money_title', 'tax_amount', 'method_name', 'money_state', 'currency_code', 'money_note'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
