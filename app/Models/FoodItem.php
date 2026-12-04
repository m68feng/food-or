<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FoodItem extends Model
{
    protected $fillable = ['category_id', 'name', 'description', 'price', 'image', 'is_available'];

    protected $casts = [
        'price'        => 'decimal:2',
        'is_available' => 'boolean',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** Menu search: keyword + optional category slug, alphabetical. */
    public function scopeSearch(Builder $query, string $keyword = '', string $categorySlug = ''): Builder
    {
        return $query->with('category')
            ->when($keyword !== '', fn (Builder $q) => $q->where(
                fn (Builder $inner) => $inner->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%")
            ))
            ->when($categorySlug !== '', fn (Builder $q) => $q->whereHas(
                'category',
                fn (Builder $inner) => $inner->where('slug', $categorySlug)
            ))
            ->orderBy('name');
    }
}
