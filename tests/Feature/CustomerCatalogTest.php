<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_homepage_and_catalog_display_only_active_products(): void
    {
        $category = Category::query()->create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Headset Aktif',
            'slug' => 'headset-aktif',
            'description' => 'Suara jernih',
            'price' => 250000,
            'stock' => 10,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Produk Rahasia Nonaktif',
            'slug' => 'produk-rahasia-nonaktif',
            'description' => 'Tidak tampil',
            'price' => 100000,
            'stock' => 5,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_INACTIVE,
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Headset Aktif')
            ->assertDontSee('Produk Rahasia Nonaktif');

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Headset Aktif')
            ->assertDontSee('Produk Rahasia Nonaktif');
    }

    public function test_catalog_supports_type_search_category_and_sort_filters(): void
    {
        $elektronik = Category::query()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        $fashion = Category::query()->create(['name' => 'Fashion', 'slug' => 'fashion']);

        Product::query()->create([
            'category_id' => $elektronik->id,
            'name' => 'Mouse Murah',
            'slug' => 'mouse-murah',
            'description' => 'Mouse kantor',
            'price' => 50000,
            'stock' => 10,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        Product::query()->create([
            'category_id' => $fashion->id,
            'name' => 'Jaket Affiliate',
            'slug' => 'jaket-affiliate',
            'description' => 'Jaket keren',
            'price' => 300000,
            'stock' => 0,
            'type' => Product::TYPE_AFFILIATE,
            'affiliate_store' => 'Shopee',
            'affiliate_url' => 'https://shopee.co.id/jaket',
            'status' => Product::STATUS_ACTIVE,
        ]);

        $this->get(route('products.index', ['type' => Product::TYPE_OWN]))
            ->assertOk()
            ->assertSee('Mouse Murah')
            ->assertDontSee('Jaket Affiliate');

        $this->get(route('categories.show', $fashion))
            ->assertOk()
            ->assertSee('Jaket Affiliate')
            ->assertDontSee('Mouse Murah');

        $this->get(route('products.index', ['search' => 'Mouse', 'sort' => 'price_asc']))
            ->assertOk()
            ->assertSee('Mouse Murah')
            ->assertDontSee('Jaket Affiliate');
    }

    public function test_inactive_product_detail_returns_404(): void
    {
        $category = Category::query()->create(['name' => 'Umum', 'slug' => 'umum']);

        $inactive = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Barang Nonaktif',
            'slug' => 'barang-nonaktif',
            'description' => 'Nonaktif',
            'price' => 75000,
            'stock' => 3,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_INACTIVE,
        ]);

        $this->get(route('products.show', $inactive))->assertNotFound();
    }

    public function test_homepage_renders_category_icons_instead_of_abbreviations(): void
    {
        Category::query()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);
        Category::query()->create(['name' => 'Fashion', 'slug' => 'fashion']);
        Category::query()->create(['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga']);
        Category::query()->create(['name' => 'Alat Tulis & Kantor', 'slug' => 'alat-tulis-kantor']);

        $response = $this->get(route('home'))->assertOk();

        $response->assertSee('Elektronik')
            ->assertSee('Fashion')
            ->assertSee('Rumah Tangga')
            ->assertSee('Alat Tulis &amp; Kantor', false)
            ->assertSee('aria-hidden="true"', false)
            ->assertDontSeeText('EL')
            ->assertDontSeeText('FA')
            ->assertDontSeeText('RU')
            ->assertDontSeeText('AL');
    }
}
