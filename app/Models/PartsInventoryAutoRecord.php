<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartsInventoryAutoRecord extends Model
{
    protected $table = 'b0733_record';

    protected $fillable = ['sku_code', 'bin_code', 'unit_cost', 'odometer_km', 'owner_name', 'location_name'];

    protected $casts = ['unit_cost' => 'decimal:2'];
}
