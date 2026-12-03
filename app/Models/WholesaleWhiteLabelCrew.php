<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleWhiteLabelCrew extends Model
{
    protected $table = 'b0813_crew';

    protected $fillable = ['station_name', 'review_on', 'crew_note', 'language_name', 'shift_name', 'active_crew'];

    protected $casts = ['review_on' => 'date', 'active_crew' => 'boolean'];
}
