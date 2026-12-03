<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageKpiCrew extends Model
{
    protected $table = 'b0750_crew';

    protected $fillable = ['phone_no', 'station_name', 'skill_name', 'emergency_name', 'shift_name', 'hourly_rate'];

    protected $casts = ['hourly_rate' => 'decimal:2'];
}
