<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'icon', 'route', 'roles', 'parent_id', 'order', 'status'];

    public function submenus() {
        return $this->hasMany(Menu::class, 'parent_id');
    }

    public function parent() {
        return $this->belongsTo(Menu::class, 'parent_id');
    }
}
