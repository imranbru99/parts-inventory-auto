<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartsInventoryAutoCash extends Model
{
    protected $table = 'b0733_cash';

    protected $fillable = ['payer_name', 'tax_amount', 'money_state', 'chase_on', 'receipt_sent', 'currency_code'];

    protected $casts = ['tax_amount' => 'decimal:2', 'chase_on' => 'date', 'receipt_sent' => 'boolean'];
}
