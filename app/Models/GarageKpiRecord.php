<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageKpiRecord extends Model
{
    protected $table = 'b0750_record';

    protected $fillable = ['job_card', 'plate_no', 'due_on', 'channel_name', 'window_end', 'external_ref'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime'];
}
