<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = [
    'name',
    'license_number',
    'plate_number',
    'vehicle_type',
    'password',
    'contact_number',
];
    protected $hidden = ['password'];  
    public function vehicles() {
        return $this->hasMany(Vehicle::class);
    }

    public function violationLogs() {
        return $this->hasMany(ViolationLog::class);
    }
}