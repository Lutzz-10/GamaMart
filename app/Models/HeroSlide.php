<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'type',
    'badge',
    'title',
    'highlight_text',
    'subtitle',
    'category_id',
    'category_product_ids',
    'product_id',
    'promo_target_type',
    'promo_category_id',
    'promo_product_ids',
    'image',
    'cta_label',
    'cta_url',
    'sort_order',
    'is_active',
])]
class HeroSlide extends Model
{
    public const TYPE_CATEGORY = 'category';

    public const TYPE_PROMO = 'promo';

    public const TYPE_NEW_RELEASE = 'new_release';

    public const PROMO_TARGET_PRODUCT = 'product';

    public const PROMO_TARGET_CATEGORY = 'category';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category_product_ids' => 'array',
            'promo_product_ids' => 'array',
            'sort_order' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function typeOptions(): array
    {
        return [
            self::TYPE_CATEGORY => 'Kategori (3 Produk Terbaru)',
            self::TYPE_PROMO => 'Info Diskon / Promo',
            self::TYPE_NEW_RELEASE => 'Produk Baru Rilis',
        ];
    }

    public function typeLabel(): string
    {
        return self::typeOptions()[$this->type] ?? ucfirst($this->type);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function promoCategory(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'promo_category_id');
    }

    /**
     * @param  Builder<HeroSlide>  $query
     * @return Builder<HeroSlide>
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }
}
