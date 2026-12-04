<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class FashionProductSizeTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_must_provide_sizes_and_size_chart_for_own_fashion_product(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $fashion = Category::query()->create(['name' => 'Fashion', 'slug' => 'fashion']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $fashion->id,
                'name' => 'Sneakers GAMA',
                'description' => 'Sepatu kasual',
                'price' => 350000,
                'type' => Product::TYPE_OWN,
                'status' => Product::STATUS_ACTIVE,
                'stock' => 10,
            ])
            ->assertSessionHasErrors(['fashion_type', 'sizes', 'size_chart_image']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $fashion->id,
                'name' => 'Sneakers GAMA',
                'description' => 'Sepatu kasual',
                'price' => 350000,
                'type' => Product::TYPE_OWN,
                'status' => Product::STATUS_ACTIVE,
                'fashion_type' => 'sepatu',
                'sizes' => [
                    ['label' => '39', 'stock' => 4],
                    ['label' => '40', 'stock' => 6],
                ],
                'size_chart_image' => UploadedFile::fake()->image('size-chart.jpg'),
            ])
            ->assertRedirect(route('admin.products.index'));

        $product = Product::query()->where('slug', 'sneakers-gama')->firstOrFail();
        $this->assertEquals(10, $product->stock);
        $this->assertEquals(['39' => 4, '40' => 6], $product->size_stocks);
        $this->assertNotNull($product->size_chart_image);
        Storage::disk('public')->assertExists($product->size_chart_image);
    }

    public function test_affiliate_fashion_product_does_not_require_sizes_or_size_chart(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $fashion = Category::query()->create(['name' => 'Fashion', 'slug' => 'fashion']);

        $this->actingAs($admin)
            ->post(route('admin.products.store'), [
                'category_id' => $fashion->id,
                'name' => 'Jaket Affiliate',
                'description' => 'Jaket luar ruang',
                'price' => 250000,
                'type' => Product::TYPE_AFFILIATE,
                'affiliate_store' => 'Shopee',
                'affiliate_url' => 'https://shopee.co.id/jaket',
                'status' => Product::STATUS_ACTIVE,
            ])
            ->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', [
            'slug' => 'jaket-affiliate',
            'type' => Product::TYPE_AFFILIATE,
        ]);
    }

    public function test_customer_can_order_specific_fashion_size_and_cancel_restores_size_stock(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $fashion = Category::query()->create(['name' => 'Fashion', 'slug' => 'fashion']);

        $product = Product::query()->create([
            'category_id' => $fashion->id,
            'name' => 'Kemeja Linen',
            'slug' => 'kemeja-linen',
            'description' => 'Kemeja adem',
            'price' => 180000,
            'stock' => 7,
            'type' => Product::TYPE_OWN,
            'fashion_type' => 'baju',
            'size_stocks' => ['M' => 3, 'L' => 4],
            'size_chart_image' => 'size_charts/kemeja.jpg',
            'status' => Product::STATUS_ACTIVE,
        ]);

        // Must pick a size
        $this->actingAs($customer)
            ->post(route('cart.store'), [
                'product_id' => $product->id,
                'quantity' => 1,
            ])
            ->assertSessionHas('error');

        // Add size M and size L of the same product
        $this->actingAs($customer)
            ->post(route('cart.store'), [
                'product_id' => $product->id,
                'size' => 'M',
                'quantity' => 2,
            ])
            ->assertRedirect(route('cart.index'));

        $this->actingAs($customer)
            ->post(route('cart.store'), [
                'product_id' => $product->id,
                'size' => 'L',
                'quantity' => 1,
            ])
            ->assertRedirect(route('cart.index'));

        $this->assertDatabaseCount('carts', 2);

        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'address' => 'Jl. Malioboro No. 99, Yogyakarta',
                'payment_method' => 'Transfer Bank BCA',
                'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            ])
            ->assertSessionHas('success');

        $product->refresh();
        $this->assertEquals(4, $product->stock);
        $this->assertEquals(['M' => 1, 'L' => 3], $product->size_stocks);

        $order = Order::query()->firstOrFail();
        $this->assertDatabaseHas('order_details', [
            'order_id' => $order->id,
            'size' => 'M',
            'quantity' => 2,
        ]);

        // Admin cancels order -> stock per size restored
        $this->actingAs($admin)
            ->patch(route('admin.orders.updateStatus', $order), [
                'status' => Order::STATUS_CANCELLED,
            ])
            ->assertSessionHas('success');

        $product->refresh();
        $this->assertEquals(7, $product->stock);
        $this->assertEquals(['M' => 3, 'L' => 4], $product->size_stocks);
    }
}
