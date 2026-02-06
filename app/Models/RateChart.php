<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\VehicleType;
use App\SpaceZone;
use App\Models\ParkingHours;
use App\ParkingSpace;

class RateChart extends Model
{
    use HasFactory;

    protected $fillable = [
        'vehicle_id',
        'parking_space',
        'zone_id',
        'rate',
        'from_time',
        'to_time',
        'status',
    ];

    protected $table = 'rate_chart';

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_id');
    }

    public function parkingHours()
    {
        return $this->belongsTo(ParkingHours::class, 'parking_hours');
    }

    // Define relationship with ParkingSpace
    public function parkingSpace()
    {
        return $this->belongsTo(ParkingSpace::class, 'parking_space');
    }

    public function zone()
    {
        return $this->belongsTo(SpaceZone::class, 'zone_id');
    }
}
