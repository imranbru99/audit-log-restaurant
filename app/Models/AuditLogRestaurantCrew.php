<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogRestaurantCrew extends Model
{
    protected $table = 'b0141_crew';

    protected $fillable = ['crew_name', 'hours_week', 'active_crew', 'skill_name', 'review_on', 'badge_code'];

    protected $casts = ['active_crew' => 'boolean', 'review_on' => 'date'];
}
