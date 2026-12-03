<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleWhiteLabelDiary extends Model
{
    protected $table = 'b0813_diary';

    protected $fillable = ['owner_name', 'location_name', 'closed_flag', 'severity', 'minutes_spent', 'cost_impact'];

    protected $casts = ['closed_flag' => 'boolean', 'cost_impact' => 'decimal:2'];
}
