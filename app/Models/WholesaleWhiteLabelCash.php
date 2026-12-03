<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WholesaleWhiteLabelCash extends Model
{
    protected $table = 'b0813_cash';

    protected $fillable = ['reference_code', 'chase_on', 'money_note', 'issued_on', 'paid_amount', 'method_name'];

    protected $casts = ['chase_on' => 'date', 'issued_on' => 'date', 'paid_amount' => 'decimal:2'];
}
