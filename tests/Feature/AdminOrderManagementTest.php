<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_access_admin_orders_routes(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->get(route('admin.orders.index'))
            ->assertForbidden();
    }

    public function test_admin_can_verify_and_cancel_order_which_restores_stock(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $category = Category::query()->create(['name' => 'Elektronik', 'slug' => 'elektronik']);

        $product = Product::query()->create([
            'category_id' => $category->id,
            'name' => 'Earbuds X1',
            'slug' => 'earbuds-x1',
            'description' => 'Audio',
            'price' => 250000,
            'stock' => 7,
            'type' => Product::TYPE_OWN,
            'status' => Product::STATUS_ACTIVE,
        ]);

        $order = Order::query()->create([
            'user_id' => $customer->id,
            'order_number' => 'GM-20261201-XYZ1',
            'total_price' => 750000,
            'address' => 'Jl. Kenanga No. 8, Yogyakarta',
            'payment_method' => 'Transfer Bank BNI',
            'payment_proof' => 'payment_proofs/bukti.jpg',
            'status' => Order::STATUS_PENDING,
        ]);

        OrderDetail::query()->create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'price' => 250000,
            'quantity' => 3,
            'subtotal' => 750000,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.orders.index'))
            ->assertOk()
            ->assertSee('GM-20261201-XYZ1');

        $this->actingAs($admin)
            ->get(route('admin.orders.show', $order))
            ->assertOk()
            ->assertSee('Earbuds X1');

        // Verify payment -> Diproses (stock stays 7)
        $this->actingAs($admin)
            ->patch(route('admin.orders.updateStatus', $order), [
                'status' => Order::STATUS_PROCESSING,
            ])
            ->assertSessionHas('success');

        $this->assertEquals(Order::STATUS_PROCESSING, $order->fresh()->status);
        $this->assertEquals(7, $product->fresh()->stock);

        // Cancel order -> Dibatalkan (stock restored to 10)
        $this->actingAs($admin)
            ->patch(route('admin.orders.updateStatus', $order), [
                'status' => Order::STATUS_CANCELLED,
            ])
            ->assertSessionHas('success');

        $this->assertEquals(Order::STATUS_CANCELLED, $order->fresh()->status);
        $this->assertEquals(10, $product->fresh()->stock);

        // Repeated cancel does not double-restore stock
        $this->actingAs($admin)
            ->patch(route('admin.orders.updateStatus', $order), [
                'status' => Order::STATUS_CANCELLED,
            ])
            ->assertSessionHas('success');

        $this->assertEquals(10, $product->fresh()->stock);
    }
}
