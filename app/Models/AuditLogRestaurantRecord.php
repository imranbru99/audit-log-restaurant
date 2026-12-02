<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AuditLogRestaurantRecord extends Model
{
    protected $table = 'b0141_record';

    protected $fillable = ['ticket_no', 'table_code', 'course_name', 'bill_total', 'reference_code', 'source_name'];

    protected $casts = ['bill_total' => 'decimal:2'];
}
