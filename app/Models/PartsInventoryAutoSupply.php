<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartsInventoryAutoSupply extends Model
{
    protected $table = 'b0733_supply';

    protected $fillable = ['item_name', 'contact_name', 'min_order', 'quality_ok', 'warehouse_name', 'tax_number'];

    protected $casts = ['quality_ok' => 'boolean'];
}
