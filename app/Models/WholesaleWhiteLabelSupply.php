<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleWhiteLabelSupply extends Model
{
    protected $table = 'b0813_supply';

    protected $fillable = ['tax_number', 'pack_qty', 'last_cost', 'lead_days', 'next_delivery', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
