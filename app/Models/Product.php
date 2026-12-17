<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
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
     * @return BelongsToMany<Promotion, $this>
     */
    public function promotions(): BelongsToMany
    {
        return $this->belongsToMany(Promotion::class, 'promotion_products');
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

    public function effectivePrice(): float
    {
        $price = (float) $this->price;
        if (! $this->isOwn()) {
            return $price;
        }

        $productPromotions = $this->relationLoaded('promotions')
            ? $this->promotions
            : $this->promotions()->activeAt()->get();

        $category = $this->relationLoaded('category')
            ? $this->category
            : $this->category()->with([
                'promotions' => fn ($query) => $query->activeAt(),
            ])->first();

        $categoryPromotions = $category === null
            ? collect()
            : ($category->relationLoaded('promotions')
                ? $category->promotions
                : $category->promotions()->activeAt()->get());

        $lowestPrice = $productPromotions
            ->merge($categoryPromotions)
            ->filter(fn (Promotion $promotion): bool => $promotion->isActiveAt())
            ->map(fn (Promotion $promotion): float => $promotion->discountedPrice($price))
            ->min();

        return $lowestPrice === null ? $price : min($price, $lowestPrice);
    }

    /**
     * Eager load active product and category promotions for product listings.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeWithActivePromotions(Builder $query): Builder
    {
        return $query->with([
            'promotions' => fn ($promotionQuery) => $promotionQuery->activeAt(),
            'category.promotions' => fn ($promotionQuery) => $promotionQuery->activeAt(),
        ]);
    }

    /**
     * Order products by their current customer-facing price.
     *
     * @param  Builder<Product>  $query
     * @return Builder<Product>
     */
    public function scopeOrderByEffectivePrice(Builder $query, bool $descending = false): Builder
    {
        $now = now()->toDateTimeString();
        $direction = $descending ? 'desc' : 'asc';

        return $query->orderByRaw(
            'CASE WHEN products.type = ? THEN COALESCE((
                SELECT MIN(CASE WHEN promotions.discount_type = ?
                    THEN CASE WHEN products.price - promotions.discount_value < 0
                        THEN 0 ELSE products.price - promotions.discount_value END
                    ELSE products.price - (products.price * promotions.discount_value / 100) END)
                FROM promotions
                WHERE (
                    EXISTS (
                        SELECT 1 FROM promotion_products
                        WHERE promotion_products.promotion_id = promotions.id
                            AND promotion_products.product_id = products.id
                    )
                    OR EXISTS (
                        SELECT 1 FROM promotion_categories
                        WHERE promotion_categories.promotion_id = promotions.id
                            AND promotion_categories.category_id = products.category_id
                    )
                )
                    AND promotions.is_active = 1
                    AND (promotions.starts_at IS NULL OR promotions.starts_at <= ?)
                    AND (promotions.ends_at IS NULL OR promotions.ends_at >= ?)
            ), products.price) ELSE products.price END '.$direction,
            [self::TYPE_OWN, Promotion::DISCOUNT_TYPE_FIXED, $now, $now],
        );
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
