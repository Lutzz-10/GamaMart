<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCategoryProductTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_category_and_own_and_affiliate_products(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Elektronik',
            'description' => 'Produk elektronik',
        ])->assertRedirect(route('admin.categories.index'));

        $category = Category::query()->where('slug', 'elektronik')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Mouse Wireless',
            'description' => 'Mouse ergonomis',
            'price' => 150000,
            'type' => Product::TYPE_OWN,
            'stock' => 12,
            'status' => Product::STATUS_ACTIVE,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Mouse Wireless',
            'type' => Product::TYPE_OWN,
            'stock' => 12,
            'affiliate_url' => null,
        ]);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Monitor 24 Inch',
            'description' => 'Monitor IPS Full HD',
            'price' => 1850000,
            'type' => Product::TYPE_AFFILIATE,
            'affiliate_store' => 'Tokopedia',
            'affiliate_url' => 'https://www.tokopedia.com/example',
            'status' => Product::STATUS_ACTIVE,
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'name' => 'Monitor 24 Inch',
            'type' => Product::TYPE_AFFILIATE,
            'stock' => 0,
            'affiliate_store' => 'Tokopedia',
        ]);
    }

    public function test_category_with_products_cannot_be_deleted(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::query()->create([
            'name' => 'Fashion',
            'slug' => 'fashion',
        ]);

        Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Kaos Polos',
            'slug' => 'kaos-polos',
            'description' => 'Kaos katun',
            'price' => 75000,
            'stock' => 10,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.categories.destroy', $category))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('categories', ['id' => $category->id]);
    }

    public function test_admin_can_fetch_affiliate_metadata_from_url(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $html = <<<'HTML'
<!doctype html>
<html>
<head>
    <meta property="og:title" content="Keyboard Mechanical RGB">
    <meta property="og:description" content="Keyboard gaming switch biru">
    <meta property="og:image" content="https://cdn.tokopedia.com/keyboard.jpg">
    <meta property="product:price:amount" content="350000">
</head>
<body></body>
</html>
HTML;

        Http::fake([
            'https://www.tokopedia.com/*' => Http::response($html, 200),
        ]);

        $response = $this->actingAs($admin)->postJson(route('admin.products.fetchAffiliate'), [
            'url' => 'https://www.tokopedia.com/toko/keyboard-mechanical',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'partial' => false,
                'data' => [
                    'name' => 'Keyboard Mechanical RGB',
                    'price' => 350000,
                    'description' => 'Keyboard gaming switch biru',
                    'image_url' => 'https://cdn.tokopedia.com/keyboard.jpg',
                    'affiliate_store' => 'Tokopedia',
                ],
            ]);
    }

    public function test_admin_gets_warning_when_affiliate_page_blocks_fetch(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        Http::fake([
            'https://shopee.co.id/*' => Http::response('Forbidden', 403),
        ]);

        $response = $this->actingAs($admin)->postJson(route('admin.products.fetchAffiliate'), [
            'url' => 'https://shopee.co.id/product/12345',
        ]);

        $response->assertOk()
            ->assertJson([
                'success' => false,
                'partial' => false,
                'data' => [
                    'affiliate_store' => 'Shopee',
                ],
            ]);

        $this->assertStringContainsString('manual', (string) $response->json('message'));
    }

    public function test_admin_can_store_affiliate_product_using_fetched_image_url(): void
    {
        Storage::fake('public');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $category = Category::query()->create([
            'name' => 'Elektronik',
            'slug' => 'elektronik',
        ]);

        Http::fake([
            'https://cdn.example.com/item.jpg' => Http::response('fake-jpeg-binary', 200, [
                'Content-Type' => 'image/jpeg',
            ]),
        ]);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Headset Wireless',
            'description' => 'Headset bluetooth',
            'price' => 275000,
            'type' => Product::TYPE_AFFILIATE,
            'affiliate_store' => 'Shopee',
            'affiliate_url' => 'https://shopee.co.id/headset',
            'affiliate_image_url' => 'https://cdn.example.com/item.jpg',
            'status' => Product::STATUS_ACTIVE,
        ])->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('name', 'Headset Wireless')->firstOrFail();
        $this->assertNotNull($product->image);
        Storage::disk('public')->assertExists($product->image);
    }
}
