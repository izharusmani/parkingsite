<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class FAQCategory extends Model
{
    protected $fillable = [
        'name', 'slug', 'description', 'sort_order', 'is_active'
    ];

    protected $table = 'faq_categories';

    /**
     * Get all FAQs for the category
     */
    public function faqs(): HasMany
    {
        return $this->hasMany(\App\FAQ::class, 'faq_category_id');
    }

    /**
     * Scope active categories
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope ordered by sort order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}