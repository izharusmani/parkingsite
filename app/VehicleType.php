<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class VehicleType extends Model
{
    //
    protected $fillable = [
        'title', 'image', 'status'
    ];
    protected $table = 'vehicle_type';
    protected $appends = ['imageUri'];
    public function getImageUriAttribute()
    {
        $image = $this->attributes['image'] ?? null;

        if (!$image) {
            // Optional: return a default image path
            return url('images/default-vehicle.webp');
        }

        return url('vehicleType/' . $image);
    }

    public function UserVehicle()
    {
        return $this->hasOne(UserVehicle::class);
    }
}
