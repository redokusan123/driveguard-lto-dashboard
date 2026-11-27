<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ViolationLog extends Model
{
    protected $fillable = [
        'driver_id', 'violation_type', 'gps_latitude', 
        'gps_longitude', 'speed', 'recorded_at'
    ];

    public function driver() {
        return $this->belongsTo(Driver::class);
    }
}
