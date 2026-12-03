<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleWhiteLabelParty extends Model
{
    protected $table = 'b0813_party';

    protected $fillable = ['account_name', 'contact_name', 'channel_name', 'approved_flag', 'condition_note', 'sequence_no'];

    protected $casts = ['approved_flag' => 'boolean'];
}
