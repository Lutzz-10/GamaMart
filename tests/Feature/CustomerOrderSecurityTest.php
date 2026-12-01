<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerOrderSecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_cannot_view_another_customers_order(): void
    {
        $owner = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $intruder = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $order = Order::query()->create([
            'user_id' => $owner->id,
            'order_number' => 'GM-20261201-ABCD',
            'total_price' => 150000,
            'address' => 'Jl. Anggrek No. 1, Jakarta',
            'payment_method' => 'Transfer Bank BCA',
            'payment_proof' => 'payment_proofs/sample.jpg',
            'status' => Order::STATUS_PENDING,
        ]);

        $this->actingAs($owner)
            ->get(route('account.orders.show', $order))
            ->assertOk();

        $this->actingAs($intruder)
            ->get(route('account.orders.show', $order))
            ->assertForbidden();
    }

    public function test_customer_can_update_profile(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->put(route('account.profile.update'), [
                'name' => 'Nama Baru Pelanggan',
                'email' => 'baru@gamamart.test',
            ])
            ->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $customer->id,
            'name' => 'Nama Baru Pelanggan',
            'email' => 'baru@gamamart.test',
        ]);
    }
}
