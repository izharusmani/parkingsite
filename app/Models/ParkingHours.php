<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ParkingHours extends Model
{
    use HasFactory;
    protected $fillable = [
        'title', 'status'
    ];
    protected $table = 'parking_hours';
}
