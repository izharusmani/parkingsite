<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\ParkingSpace;

class ParkingSpaceDetail extends Model
{
    use HasFactory;
    
    protected $table = 'space_zone'; 

    protected $fillable = ['space_id', 'owner_id', 'name', 'space_ip', 'max_slots', 'available_slots', 'occupied_slots', 'status'];
    

    public function parkingSpace()
    {
        return $this->belongsTo(ParkingSpace::class, 'space_id');
    }

    public function parkingOwner()
    {
        return $this->belongsTo(ParkingOwner::class, 'owner_id');
    }

    public function rateCharts()
    {
        return $this->hasMany(RateChart::class, 'zone_id');
    }

    public function slots()
    {
        return $this->hasMany(AdminSlots::class, 'zone_id');
    }
}
