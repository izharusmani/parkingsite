<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosTerminal extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'terminal_id',
        'merchant_id',
        'location',
        'store_id',
        'model',
        'status',
        'last_used_at',
        'notes',
    ];

    protected $casts = [
        'last_used_at' => 'datetime',
    ];
}
