<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'model',
        'serial_no',
        'location',
        'status',
        'type',
        'iot_config'
    ];

    public function maintenanceTasks()
    {
        return $this->hasMany(MaintenanceTask::class);
    }
}