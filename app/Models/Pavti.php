<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pavti extends Model
{
    protected $fillable = ['challan_id', 'amount_paid', 'payment_date', 'receipt_number'];

    public function challan()
    {
        return $this->belongsTo(Challan::class);
    }
}
