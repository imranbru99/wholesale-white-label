<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleWhiteLabelRecord extends Model
{
    protected $table = 'b0813_record';

    protected $fillable = ['order_no', 'account_name', 'channel_name', 'handler_name', 'tax_amount', 'condition_note'];

    protected $casts = ['tax_amount' => 'decimal:2'];
}
