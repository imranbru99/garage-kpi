<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageKpiDiary extends Model
{
    protected $table = 'b0750_diary';

    protected $fillable = ['owner_name', 'entry_body', 'severity', 'attachment_ref', 'minutes_spent', 'happened_at'];

    protected $casts = ['happened_at' => 'datetime'];
}
