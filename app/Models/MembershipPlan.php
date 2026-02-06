<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\ParkingSpace;
use App\VehicleType;
use App\Models\MembershipType;
use App\Models\MembershipPlanDetail;

class MembershipPlan extends Model
{
    use HasFactory;

    protected $table = 'membership_plans';
    protected $fillable = [
        'space_id',
        'vehicle_type_id',
        'plan_type',
        'price',
        'duration_days',
        'is_active',
    ];

    public function space()
    {
        return $this->belongsTo(ParkingSpace::class, 'space_id');
    }

    public function vehicleType()
    {
        return $this->belongsTo(VehicleType::class, 'vehicle_type_id');
    }

    public function planType()
    {
        return $this->belongsTo(MembershipType::class, 'plan_type');
    }
}
