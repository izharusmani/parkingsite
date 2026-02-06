<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\ParkingSpace;
use App\User;

class OffenseLog extends Model
{
    use HasFactory;

    protected $fillable = [
        'offense_number',
        'offense_reason',
        'offense_time',
        'offense_date',
        'location',
        'ocr_image_path',
        'offense_type_id',
        'towing_charge',
        'parking_space_id',
        'vehicle_number',
        'created_by',
        'status',
    ];

    public function offenseType()
    {
        return $this->belongsTo(OffenseType::class);
    }

    public function parkingSpace()
    {
        return $this->belongsTo(ParkingSpace::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    // Define the inverse relationship with Challan (One OffenseLog can have one Challan)
    public function challan()
    {
        return $this->hasOne(Challan::class);
    }
}
