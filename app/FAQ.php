<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FAQ extends Model
{
    protected $fillable = [
        'question', 'answer', 'faq_category_id'
    ];

    protected $table = 'faq';

    /**
     * Get the category that owns the FAQ
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(\App\Models\FAQCategory::class, 'faq_category_id');
    }

    /**
     * Scope active FAQs
     */
    public function scopeActive($query)
    {
        return $query->whereHas('category', function($q) {
            $q->where('is_active', true);
        });
    }
}