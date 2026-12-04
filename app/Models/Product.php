<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'category_id',
    'name',
    'slug',
    'description',
    'price',
    'stock',
    'image',
    'size_chart_image',
    'fashion_type',
    'size_stocks',
    'type',
    'affiliate_url',
    'affiliate_store',
    'status',
])]
class Product extends Model
{
    public const TYPE_OWN = 'own';

    public const TYPE_AFFILIATE = 'affiliate';

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'stock' => 'integer',
            'size_stocks' => 'array',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return HasMany<Cart, $this>
     */
    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    /**
     * @return HasMany<OrderDetail, $this>
     */
    public function orderDetails(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    /**
     * @return HasMany<AffiliateClick, $this>
     */
    public function affiliateClicks(): HasMany
    {
        return $this->hasMany(AffiliateClick::class);
    }

    /**
     * Scope query to only active products.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function isOwn(): bool
    {
        return $this->type === self::TYPE_OWN;
    }

    public function isAffiliate(): bool
    {
        return $this->type === self::TYPE_AFFILIATE;
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function hasSizes(): bool
    {
        return is_array($this->size_stocks) && count($this->size_stocks) > 0;
    }

    public function stockForSize(?string $size): int
    {
        if (! $this->hasSizes()) {
            return (int) $this->stock;
        }

        if ($size === null || $size === '') {
            return 0;
        }

        return (int) ($this->size_stocks[$size] ?? 0);
    }

    public function decrementStockForSize(?string $size, int $quantity): void
    {
        if (! $this->hasSizes()) {
            $this->decrement('stock', $quantity);

            return;
        }

        $sizeStocks = $this->size_stocks ?? [];
        $current = (int) ($sizeStocks[$size] ?? 0);
        $sizeStocks[$size] = max(0, $current - $quantity);

        $this->update([
            'size_stocks' => $sizeStocks,
            'stock' => array_sum($sizeStocks),
        ]);
    }

    public function incrementStockForSize(?string $size, int $quantity): void
    {
        if (! $this->hasSizes()) {
            $this->increment('stock', $quantity);

            return;
        }

        $sizeStocks = $this->size_stocks ?? [];
        if ($size !== null && $size !== '' && array_key_exists($size, $sizeStocks)) {
            $sizeStocks[$size] = (int) $sizeStocks[$size] + $quantity;
        }

        $this->update([
            'size_stocks' => $sizeStocks,
            'stock' => array_sum($sizeStocks),
        ]);
    }
}
