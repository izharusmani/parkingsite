<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class MembershipBuy extends Model
{
    //
    protected $fillable = [
        'owner_id', 'membership_id', 'price', 'start_at', 'end_at','payment_status','status','duration','payment_token','payment_type'
    ];
    protected $table = 'membership_buy';

    public function Owner()
    {
        return $this->belongsTo('App\ParkingOwner', 'owner_id', 'id');
    }

    public function membership()
    {
        return $this->belongsTo('App\Membership', 'membership_id', 'id');
    }
}
