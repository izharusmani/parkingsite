<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\ParkingSpace;
use Carbon\Carbon;

class MaintenanceTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'parking_space_id',
        'equipment_id',
        'title',
        'description',
        'remarks',
        'scheduled_at',
        'status',
        'assigned_to',
        'completed_at',
        'is_escalated',
        'escalated_to',
        'escalated_at',
        'rescheduled_date',
        'rescheduled_reason',
        'rescheduled_by', 
    ];

    protected $dates = ['scheduled_at', 'completed_at'];

    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    public function assignedUser()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function logs()
    {
        return $this->hasMany(MaintenanceLog::class);
    }

    public function parkingSpace()
    {
        return $this->belongsTo(ParkingSpace::class, 'parking_space_id');
    }

    public function escalatedToUser()
    {
        return $this->belongsTo(User::class, 'escalated_to');
    }
}