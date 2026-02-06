<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Challan extends Model
{
    protected $fillable = ['offense_log_id', 'challan_number', 'status'];

    public function offenseLog()
    {
        return $this->belongsTo(OffenseLog::class);
    }

    public function pavti()
    {
        return $this->hasOne(Pavti::class);
    }
}
