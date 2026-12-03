<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GarageKpiSupply extends Model
{
    protected $table = 'b0750_supply';

    protected $fillable = ['sku_code', 'pack_qty', 'lead_days', 'contact_name', 'warehouse_name', 'supply_note'];

    protected $casts = [];
}
