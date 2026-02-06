<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashCollection extends Model
{
    use HasFactory;

    protected $fillable = [
        'parking_owner_id',
        'daily_closure_amount',
        'actual_collected_amount',
        'due_amount',
        'daily_closure_date',
        'remarks',
    ];

    public function parkingOwner()
    {
        return $this->belongsTo(ParkingOwner::class, 'parking_owner_id');
    }
}
