<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class AdminPromotionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_an_undated_fixed_promotion_for_a_product(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::query()->create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Headset GAMA',
            'slug' => 'headset-gama',
            'description' => 'Headset nirkabel',
            'price' => 100000,
            'stock' => 10,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);
        $secondProduct = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Headset GAMA Mini',
            'slug' => 'headset-gama-mini',
            'description' => 'Headset mini',
            'price' => 50000,
            'stock' => 5,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.promotions.create'))
            ->assertOk()
            ->assertSee('Terapkan Promo Ke')
            ->assertSee('Produk tertentu');

        $this->actingAs($admin)
            ->post(route('admin.promotions.store'), [
                'name' => 'Potongan Headset',
                'target_type' => Promotion::TARGET_PRODUCT,
                'product_ids' => [$product->id, $secondProduct->id],
                'discount_type' => Promotion::DISCOUNT_TYPE_FIXED,
                'discount_value' => 15000,
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.promotions.index'));

        $promotion = Promotion::query()->firstOrFail();

        $this->assertEqualsCanonicalizing(
            [$product->id, $secondProduct->id],
            $promotion->products()->pluck('products.id')->all(),
        );
        $this->assertNull($promotion->starts_at);
        $this->assertNull($promotion->ends_at);
        $this->assertSame(85000.0, $product->fresh()->effectivePrice());
        $this->assertSame(35000.0, $secondProduct->fresh()->effectivePrice());

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Rp 85.000')
            ->assertSee('Rp 100.000');
    }

    public function test_promotion_schedule_uses_wib_and_displays_the_effective_price(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-16 04:15:00', 'UTC'));

        try {
            $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
            $category = Category::query()->create([
                'name' => 'Elektronik',
                'slug' => 'elektronik',
            ]);
            $product = Product::query()->create([
                'category_id' => $category->id,
                'name' => 'Earbuds Promo',
                'slug' => 'earbuds-promo',
                'description' => 'Earbuds untuk tes promo',
                'price' => 249000,
                'stock' => 10,
                'type' => Product::TYPE_OWN,
                'status' => Product::STATUS_ACTIVE,
            ]);

            $this->actingAs($admin)
                ->post(route('admin.promotions.store'), [
                    'name' => 'Promo Earbuds WIB',
                    'target_type' => Promotion::TARGET_PRODUCT,
                    'product_ids' => [$product->id],
                    'discount_type' => Promotion::DISCOUNT_TYPE_FIXED,
                    'discount_value' => 49000,
                    'starts_at' => '2026-12-16T11:08',
                    'ends_at' => '2026-12-18T11:08',
                    'is_active' => 1,
                ])
                ->assertRedirect(route('admin.promotions.index'));

            $this->assertDatabaseHas('promotions', [
                'name' => 'Promo Earbuds WIB',
                'starts_at' => '2026-12-16 04:08:00',
                'ends_at' => '2026-12-18 04:08:00',
            ]);

            $this->get(route('products.show', $product))
                ->assertOk()
                ->assertSee('Rp 249.000')
                ->assertSee('Rp 200.000')
                ->assertSee('Harga promo');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_category_promotions_apply_to_own_products_but_not_affiliate_products(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::query()->create([
            'name' => 'Rumah Tangga',
            'slug' => 'rumah-tangga',
        ]);
        $ownProduct = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Teko GAMA',
            'slug' => 'teko-gama',
            'description' => 'Teko listrik',
            'price' => 200000,
            'stock' => 8,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);
        $affiliateProduct = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Rak Affiliate',
            'slug' => 'rak-affiliate',
            'description' => 'Rak dari marketplace',
            'price' => 200000,
            'stock' => 0,
            'type' => Product::TYPE_AFFILIATE,
            'affiliate_store' => 'Tokopedia',
            'affiliate_url' => 'https://www.tokopedia.com/example',
            'status' => Product::STATUS_ACTIVE,
        ]);
        $secondCategory = Category::query()->create([
            'name' => 'Dapur',
            'slug' => 'dapur',
        ]);
        $secondOwnProduct = Product::query()->create([
            'category_id' => $secondCategory->id,
            'name' => 'Panci GAMA',
            'slug' => 'panci-gama',
            'description' => 'Panci masak',
            'price' => 100000,
            'stock' => 4,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->post(route('admin.promotions.store'), [
                'name' => 'Diskon Rumah Tangga',
                'target_type' => Promotion::TARGET_CATEGORY,
                'category_ids' => [$category->id, $secondCategory->id],
                'discount_type' => Promotion::DISCOUNT_TYPE_PERCENTAGE,
                'discount_value' => 20,
                'starts_at' => now()->subHour()->format('Y-m-d\TH:i'),
                'ends_at' => now()->addDay()->format('Y-m-d\TH:i'),
                'is_active' => 1,
            ])
            ->assertRedirect(route('admin.promotions.index'));

        $this->assertSame(160000.0, $ownProduct->fresh()->effectivePrice());
        $this->assertSame(200000.0, $affiliateProduct->fresh()->effectivePrice());
        $this->assertSame(80000.0, $secondOwnProduct->fresh()->effectivePrice());
    }

    public function test_product_uses_the_best_applicable_promotion_without_stacking(): void
    {
        $category = Category::query()->create([
            'name' => 'Fashion',
            'slug' => 'fashion',
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Kaos GAMA',
            'slug' => 'kaos-gama',
            'description' => 'Kaos katun',
            'price' => 100000,
            'stock' => 10,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $categoryPromotion = Promotion::query()->create([
            'name' => 'Diskon Kategori',
            'target_type' => Promotion::TARGET_CATEGORY,
            'discount_type' => Promotion::DISCOUNT_TYPE_PERCENTAGE,
            'discount_value' => 20,
            'is_active' => true,
        ]);
        $categoryPromotion->categories()->attach($category);
        $productPromotion = Promotion::query()->create([
            'name' => 'Potongan Produk',
            'target_type' => Promotion::TARGET_PRODUCT,
            'discount_type' => Promotion::DISCOUNT_TYPE_FIXED,
            'discount_value' => 10000,
            'is_active' => true,
        ]);
        $productPromotion->products()->attach($product);

        $this->assertSame(80000.0, $product->effectivePrice());

        $this->get(route('products.index', ['sort' => 'price_asc']))
            ->assertOk()
            ->assertSee('Rp 80.000');
    }

    public function test_admin_cannot_create_invalid_discount_or_end_before_start(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::query()->create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Speaker GAMA',
            'slug' => 'speaker-gama',
            'description' => 'Speaker portable',
            'price' => 100000,
            'stock' => 5,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->from(route('admin.promotions.create'))
            ->post(route('admin.promotions.store'), [
                'name' => 'Promo Tidak Valid',
                'target_type' => Promotion::TARGET_PRODUCT,
                'product_ids' => [$product->id],
                'discount_type' => Promotion::DISCOUNT_TYPE_PERCENTAGE,
                'discount_value' => 101,
                'starts_at' => '2026-12-20T12:00',
                'ends_at' => '2026-12-19T12:00',
            ])
            ->assertSessionHasErrors(['discount_value', 'ends_at']);

        $this->assertDatabaseCount('promotions', 0);
    }
}
