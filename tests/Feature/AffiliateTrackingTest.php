<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AffiliateTrackingTest extends TestCase
{
    use RefreshDatabase;

    public function test_active_affiliate_product_records_click_and_redirects(): void
    {
        $category = Category::query()->create(['name' => 'Gadget', 'slug' => 'gadget']);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Smartwatch Promo',
            'slug' => 'smartwatch-promo',
            'description' => 'Smartwatch keren',
            'price' => 350000,
            'stock' => 0,
            'type' => Product::TYPE_AFFILIATE,
            'affiliate_store' => 'Shopee',
            'affiliate_url' => 'https://shopee.co.id/product-test',
            'status' => Product::STATUS_ACTIVE,
        ]);

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $response = $this->actingAs($customer)
            ->get(route('affiliate.redirect', $product));

        $response->assertRedirect('https://shopee.co.id/product-test');
        $this->assertDatabaseHas('affiliate_clicks', [
            'product_id' => $product->id,
            'user_id' => $customer->id,
        ]);
    }

    public function test_inactive_or_own_product_returns_404_on_affiliate_redirect(): void
    {
        $category = Category::query()->create(['name' => 'Gadget', 'slug' => 'gadget']);

        $inactiveAffiliate = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Produk Nonaktif',
            'slug' => 'produk-nonaktif',
            'description' => 'Tidak aktif',
            'price' => 100000,
            'stock' => 0,
            'type' => Product::TYPE_AFFILIATE,
            'affiliate_store' => 'Shopee',
            'affiliate_url' => 'https://shopee.co.id',
            'status' => Product::STATUS_INACTIVE,
        ]);

        $ownProduct = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Produk Sendiri',
            'slug' => 'produk-sendiri',
            'description' => 'Milik sendiri',
            'price' => 100000,
            'stock' => 5,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $this->get(route('affiliate.redirect', $inactiveAffiliate))->assertNotFound();
        $this->get(route('affiliate.redirect', $ownProduct))->assertNotFound();
    }
}
