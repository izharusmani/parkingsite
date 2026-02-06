<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\ParkingSpace;
use App\VehicleType;
use App\SpaceZone;

class AdminSlots extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'space_slot'; 

    protected $fillable = [
        'zone_id', 'space_id', 'vehicle_type_id', 'name', 
        'ip_address', 'floor_number', 'position', 'status'
    ];

    public function parkingSpace()
    {
        return $this->belongsTo(ParkingSpace::class, 'space_id');
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type_id');
    }

    public function zone()
    {
        return $this->belongsTo(SpaceZone::class, 'zone_id');
    }
}

