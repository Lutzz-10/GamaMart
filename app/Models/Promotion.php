<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

#[Fillable([
    'name',
    'target_type',
    'discount_type',
    'discount_value',
    'starts_at',
    'ends_at',
    'is_active',
])]
class Promotion extends Model
{
    public const TIMEZONE = 'Asia/Jakarta';

    public const TARGET_PRODUCT = 'product';

    public const TARGET_CATEGORY = 'category';

    public const DISCOUNT_TYPE_PERCENTAGE = 'percentage';

    public const DISCOUNT_TYPE_FIXED = 'fixed';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    /** @return BelongsToMany<Product, $this> */
    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'promotion_products');
    }

    /** @return BelongsToMany<Category, $this> */
    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'promotion_categories');
    }

    /**
     * Scope promotions that are enabled and within their optional schedule.
     *
     * @param  Builder<Promotion>  $query
     * @return Builder<Promotion>
     */
    public function scopeActiveAt(Builder $query, ?Carbon $date = null): Builder
    {
        $currentDate = $date ?? now();

        return $query->where('is_active', true)
            ->where(fn (Builder $query): Builder => $query
                ->whereNull('starts_at')
                ->orWhere('starts_at', '<=', $currentDate))
            ->where(fn (Builder $query): Builder => $query
                ->whereNull('ends_at')
                ->orWhere('ends_at', '>=', $currentDate));
    }

    public function isActiveAt(?Carbon $date = null): bool
    {
        $currentDate = $date ?? now();

        return $this->is_active
            && ($this->starts_at === null || $this->starts_at->lte($currentDate))
            && ($this->ends_at === null || $this->ends_at->gte($currentDate));
    }

    public function discountedPrice(float $price): float
    {
        $discountedPrice = $this->discount_type === self::DISCOUNT_TYPE_FIXED
            ? $price - (float) $this->discount_value
            : $price - ($price * (float) $this->discount_value / 100);

        return round(max(0, $discountedPrice), 2);
    }
}
