<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PosSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'api_key',
        'api_secret',
        'base_url',
        'mode',
        'enable_pos',
        'notes',
    ];

    protected $casts = [
        'enable_pos' => 'boolean',
    ];
}
