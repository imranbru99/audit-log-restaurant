<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogRestaurantDiary extends Model
{
    protected $table = 'b0141_diary';

    protected $fillable = ['owner_name', 'location_name', 'severity', 'next_step', 'happened_on', 'happened_at'];

    protected $casts = ['happened_on' => 'date', 'happened_at' => 'datetime'];
}
