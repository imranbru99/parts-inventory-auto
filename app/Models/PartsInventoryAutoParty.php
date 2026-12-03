<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartsInventoryAutoParty extends Model
{
    protected $table = 'b0733_party';

    protected $fillable = ['account_name', 'contact_name', 'due_on', 'priority_band', 'channel_name', 'window_end'];

    protected $casts = ['due_on' => 'date', 'window_end' => 'datetime'];
}
