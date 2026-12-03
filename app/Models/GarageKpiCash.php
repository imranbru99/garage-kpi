<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageKpiCash extends Model
{
    protected $table = 'b0750_cash';

    protected $fillable = ['payer_name', 'reference_code', 'chase_on', 'receipt_sent', 'late_fee', 'approved_flag'];

    protected $casts = ['chase_on' => 'date', 'receipt_sent' => 'boolean', 'late_fee' => 'decimal:2', 'approved_flag' => 'boolean'];
}
