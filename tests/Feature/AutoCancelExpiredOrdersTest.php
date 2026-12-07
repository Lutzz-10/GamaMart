<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderStatusService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutoCancelExpiredOrdersTest extends TestCase
{
    use RefreshDatabase;

    public function test_pending_order_older_than_24_hours_is_auto_cancelled_and_restores_stock(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $fashion = Category::query()->create(['name' => 'Fashion', 'slug' => 'fashion']);

        $product = Product::query()->create([
            'category_id' => $fashion->id,
            'name' => 'Jaket Denim',
            'slug' => 'jaket-denim',
            'description' => 'Jaket denim tebal',
            'price' => 299000,
            'stock' => 5,
            'type' => Product::TYPE_OWN,
            'fashion_type' => 'baju',
            'size_stocks' => ['M' => 2, 'L' => 3],
            'size_chart_image' => 'size_charts/jaket.jpg',
            'status' => Product::STATUS_ACTIVE,
        ]);

        $expiredOrder = Order::query()->create([
            'user_id' => $customer->id,
            'order_number' => 'GM-EXP-001',
            'total_price' => 598000,
            'address' => 'Jl. Sudirman No. 1, Yogyakarta',
            'payment_method' => 'Transfer Bank BCA',
            'payment_proof' => 'payment_proofs/exp.jpg',
            'status' => Order::STATUS_PENDING,
        ]);
        $expiredOrder->forceFill(['created_at' => now()->subHours(25)])->saveQuietly();

        OrderDetail::query()->create([
            'order_id' => $expiredOrder->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'size' => 'L',
            'price' => 299000,
            'quantity' => 2,
            'subtotal' => 598000,
        ]);

        $freshOrder = Order::query()->create([
            'user_id' => $customer->id,
            'order_number' => 'GM-NEW-002',
            'total_price' => 299000,
            'address' => 'Jl. Sudirman No. 2, Yogyakarta',
            'payment_method' => 'Transfer Bank BCA',
            'payment_proof' => 'payment_proofs/new.jpg',
            'status' => Order::STATUS_PENDING,
        ]);
        $freshOrder->forceFill(['created_at' => now()->subHours(12)])->saveQuietly();

        $confirmedOldOrder = Order::query()->create([
            'user_id' => $customer->id,
            'order_number' => 'GM-PROC-003',
            'total_price' => 299000,
            'address' => 'Jl. Sudirman No. 3, Yogyakarta',
            'payment_method' => 'Transfer Bank BCA',
            'payment_proof' => 'payment_proofs/proc.jpg',
            'status' => Order::STATUS_PROCESSING,
        ]);
        $confirmedOldOrder->forceFill(['created_at' => now()->subHours(48)])->saveQuietly();

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('1')
            ->assertSee('dibatalkan otomatis oleh sistem');

        $expiredOrder->refresh();
        $freshOrder->refresh();
        $confirmedOldOrder->refresh();
        $product->refresh();

        $this->assertEquals(Order::STATUS_CANCELLED, $expiredOrder->status);
        $this->assertEquals(OrderStatusService::AUTO_CANCEL_REASON, $expiredOrder->cancellation_reason);
        $this->assertNotNull($expiredOrder->cancelled_at);

        $this->assertEquals(Order::STATUS_PENDING, $freshOrder->status);
        $this->assertEquals(Order::STATUS_PROCESSING, $confirmedOldOrder->status);

        $this->assertEquals(7, $product->stock);
        $this->assertEquals(['M' => 2, 'L' => 5], $product->size_stocks);
    }

    public function test_artisan_command_cancels_expired_pending_orders(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $expiredOrder = Order::query()->create([
            'user_id' => $customer->id,
            'order_number' => 'GM-CMD-001',
            'total_price' => 100000,
            'address' => 'Jl. Diponegoro No. 5, Bandung',
            'payment_method' => 'Transfer Bank BNI',
            'payment_proof' => 'payment_proofs/cmd.jpg',
            'status' => Order::STATUS_PENDING,
        ]);
        $expiredOrder->forceFill(['created_at' => now()->subHours(26)])->saveQuietly();

        $this->artisan('orders:cancel-expired')
            ->expectsOutput('Pesanan dibatalkan otomatis: 1')
            ->assertExitCode(0);

        $this->assertEquals(Order::STATUS_CANCELLED, $expiredOrder->fresh()->status);
    }
}
