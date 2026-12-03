<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PartsInventoryAutoCrew extends Model
{
    protected $table = 'b0733_crew';

    protected $fillable = ['role_title', 'hours_week', 'station_name', 'review_on', 'badge_code', 'emergency_name'];

    protected $casts = ['review_on' => 'date'];
}
