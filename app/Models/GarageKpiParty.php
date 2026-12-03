<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageKpiParty extends Model
{
    protected $table = 'b0750_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'quantity_count', 'handler_name', 'sequence_no'];

    protected $casts = ['due_on' => 'date'];
}
