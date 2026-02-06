<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OffenseType extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'offense_charge', 'description'];
}

