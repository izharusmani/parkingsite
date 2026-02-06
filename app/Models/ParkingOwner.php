<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingOwner extends Model
{
    use HasFactory;
    
    protected $table = 'parking_owner';

    protected $fillable = ['name', 'email', 'phone', 'address'];

    public function parkingSpaces()
    {
        return $this->hasMany(ParkingSpace::class, 'owner_id');
    }
}