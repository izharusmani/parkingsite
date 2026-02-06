<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks'; // 👈 Add this line

    protected $fillable = [
        'user_id',
        'first_name',
        'last_name',
        'email',
        'parking_location',
        'rating',
        'title',
        'feedback',
        'status'
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    /**
     * Get the user that owns the feedback.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope a query to only include active feedbacks.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }
}
