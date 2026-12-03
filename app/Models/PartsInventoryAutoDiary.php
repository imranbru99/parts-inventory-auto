<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartsInventoryAutoDiary extends Model
{
    protected $table = 'b0733_diary';

    protected $fillable = ['owner_name', 'location_name', 'entry_body', 'severity', 'next_step', 'happened_at'];

    protected $casts = ['happened_at' => 'datetime'];
}
