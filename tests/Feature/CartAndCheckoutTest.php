<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\Promotion;
use App\Models\User;
use App\Notifications\OrderNotification;
use App\Services\OrderStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_for_cart_and_checkout(): void
    {
        $this->get(route('cart.index'))->assertRedirect(route('login'));
        $this->get(route('checkout.index'))->assertRedirect(route('login'));
    }

    public function test_affiliate_and_inactive_products_cannot_be_added_to_cart(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $category = Category::query()->create(['name' => 'Gadget', 'slug' => 'gadget']);

        $affiliate = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Keyboard Affiliate',
            'slug' => 'keyboard-affiliate',
            'description' => 'Affiliate',
            'price' => 400000,
            'stock' => 0,
            'type' => Product::TYPE_AFFILIATE,
            'affiliate_store' => 'Tokopedia',
            'affiliate_url' => 'https://www.tokopedia.com/keyboard',
            'status' => Product::STATUS_ACTIVE,
        ]);

        $inactive = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Produk Nonaktif',
            'slug' => 'produk-nonaktif',
            'description' => 'Nonaktif',
            'price' => 100000,
            'stock' => 5,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_INACTIVE,
        ]);

        $this->actingAs($customer)
            ->post(route('cart.store'), ['product_id' => $affiliate->id, 'quantity' => 1])
            ->assertSessionHas('error');

        $this->actingAs($customer)
            ->post(route('cart.store'), ['product_id' => $inactive->id, 'quantity' => 1])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('carts', 0);
    }

    public function test_customer_cannot_exceed_stock_when_adding_to_cart(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $category = Category::query()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Powerbank',
            'slug' => 'powerbank',
            'description' => '10000mAh',
            'price' => 150000,
            'stock' => 3,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $this->actingAs($customer)
            ->post(route('cart.store'), ['product_id' => $product->id, 'quantity' => 4])
            ->assertSessionHas('error');

        $this->assertDatabaseCount('carts', 0);
    }

    public function test_checkout_creates_order_snapshot_decrements_stock_and_clears_cart(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $category = Category::query()->create(['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga']);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Tumbler Stainless',
            'slug' => 'tumbler-stainless',
            'description' => '500ml',
            'price' => 89000,
            'stock' => 10,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        Cart::query()->create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $proof = UploadedFile::fake()->create('bukti-transfer.pdf', 120, 'application/pdf');

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'address' => 'Jl. Sudirman No. 45, Bandung, Jawa Barat',
            'payment_method' => 'Transfer Bank BCA',
            'payment_proof' => $proof,
        ]);

        $order = Order::query()->firstOrFail();

        $response->assertRedirect(route('account.orders.show', $order));

        $this->assertEquals(Order::STATUS_PENDING, $order->status);
        $this->assertEquals('178000.00', $order->total_price);
        $this->assertDatabaseHas('order_details', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => 'Tumbler Stainless',
            'price' => 89000,
            'quantity' => 2,
            'subtotal' => 178000,
        ]);

        // Stock decremented
        $this->assertEquals(8, $product->fresh()->stock);

        // Cart cleared
        $this->assertDatabaseCount('carts', 0);

        // Price snapshot stays immutable even if admin changes product price later
        $product->update(['price' => 120000]);
        $this->assertEquals('89000.00', $order->details()->firstOrFail()->price);

        Storage::disk('public')->assertExists($order->payment_proof);
    }

    public function test_checkout_uses_the_discounted_price_for_cart_totals_and_order_snapshot(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $category = Category::query()->create(['name' => 'Rumah Tangga', 'slug' => 'rumah-tangga']);
        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Lampu Meja',
            'slug' => 'lampu-meja',
            'description' => 'Lampu meja hemat energi',
            'price' => 80000,
            'stock' => 5,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $promotion = Promotion::query()->create([
            'name' => 'Promo Lampu',
            'target_type' => Promotion::TARGET_PRODUCT,
            'discount_type' => Promotion::DISCOUNT_TYPE_FIXED,
            'discount_value' => 15000,
            'is_active' => true,
        ]);
        $promotion->products()->attach($product);

        Cart::query()->create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

        $this->actingAs($customer)
            ->get(route('cart.index'))
            ->assertOk()
            ->assertSee('Rp 65.000')
            ->assertSee('Rp 130.000');

        $this->actingAs($customer)
            ->get(route('checkout.index'))
            ->assertOk()
            ->assertSee('Rp 130.000');

        $response = $this->actingAs($customer)->post(route('checkout.store'), [
            'address' => 'Jl. Sudirman No. 45, Bandung, Jawa Barat',
            'payment_method' => 'Transfer Bank BCA',
            'payment_proof' => UploadedFile::fake()->create('bukti-transfer.pdf', 120, 'application/pdf'),
        ]);

        $order = Order::query()->firstOrFail();

        $response->assertRedirect(route('account.orders.show', $order));
        $this->assertSame('130000.00', $order->total_price);
        $this->assertDatabaseHas('order_details', [
            'order_id' => $order->id,
            'product_id' => $product->id,
            'price' => 65000,
            'quantity' => 2,
            'subtotal' => 130000,
        ]);
    }

    public function test_customer_can_checkout_only_selected_cart_items(): void
    {
        Storage::fake('public');

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $category = Category::query()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $mouse = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Mouse Wireless',
            'slug' => 'mouse-wireless',
            'description' => 'Mouse',
            'price' => 100000,
            'stock' => 10,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $keyboard = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Keyboard Gaming',
            'slug' => 'keyboard-gaming',
            'description' => 'Keyboard',
            'price' => 300000,
            'stock' => 5,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $mouseCart = Cart::query()->create([
            'user_id' => $customer->id,
            'product_id' => $mouse->id,
            'quantity' => 2,
        ]);

        $keyboardCart = Cart::query()->create([
            'user_id' => $customer->id,
            'product_id' => $keyboard->id,
            'quantity' => 1,
        ]);

        // Preview checkout only for mouseCart
        $this->actingAs($customer)
            ->get(route('checkout.index', ['selected' => [$mouseCart->id]]))
            ->assertOk()
            ->assertSee('Mouse Wireless')
            ->assertDontSee('Keyboard Gaming');

        // Submit checkout only for mouseCart
        $proof = UploadedFile::fake()->image('bukti.jpg');
        $this->actingAs($customer)
            ->post(route('checkout.store'), [
                'selected' => [$mouseCart->id],
                'address' => 'Jl. Kaliurang KM 5, Sleman, Yogyakarta',
                'payment_method' => 'Transfer Bank BNI',
                'payment_proof' => $proof,
            ])
            ->assertSessionHas('success');

        $order = Order::query()->firstOrFail();
        $this->assertEquals('200000.00', $order->total_price);
        $this->assertDatabaseHas('order_details', [
            'order_id' => $order->id,
            'product_id' => $mouse->id,
            'quantity' => 2,
        ]);
        $this->assertDatabaseMissing('order_details', [
            'order_id' => $order->id,
            'product_id' => $keyboard->id,
        ]);

        // Only mouse stock decremented; keyboard stays in cart with untouched stock
        $this->assertEquals(8, $mouse->fresh()->stock);
        $this->assertEquals(5, $keyboard->fresh()->stock);
        $this->assertDatabaseMissing('carts', ['id' => $mouseCart->id]);
        $this->assertDatabaseHas('carts', ['id' => $keyboardCart->id]);
    }

    public function test_checkout_and_status_update_send_order_notifications_to_customer_email(): void
    {
        Storage::fake('public');
        Notification::fake();

        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $category = Category::query()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Speaker Bluetooth',
            'slug' => 'speaker-bluetooth',
            'description' => 'Speaker',
            'price' => 250000,
            'stock' => 5,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        Cart::query()->create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $proof = UploadedFile::fake()->image('bukti.jpg');

        $this->actingAs($customer)->post(route('checkout.store'), [
            'address' => 'Jl. Diponegoro No. 10, Semarang',
            'payment_method' => 'Transfer Bank BCA',
            'payment_proof' => $proof,
        ])->assertRedirect();

        $order = Order::query()->firstOrFail();

        Notification::assertSentTo($customer, OrderNotification::class, function (OrderNotification $notification) use ($order): bool {
            return $notification->order->id === $order->id && $notification->isNewOrder === true;
        });

        app(OrderStatusService::class)->updateStatus($order, Order::STATUS_PROCESSING);

        Notification::assertSentTo($customer, OrderNotification::class, function (OrderNotification $notification) use ($order): bool {
            return $notification->order->id === $order->id
                && $notification->isNewOrder === false
                && $notification->order->status === Order::STATUS_PROCESSING;
        });
    }
}
