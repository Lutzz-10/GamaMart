<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;
use ZipArchive;

class AdminReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_export_filtered_sales_as_xlsx(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create([
            'role' => User::ROLE_CUSTOMER,
            'name' => 'Pelanggan & Satu',
        ]);

        $period = now()->startOfMonth();
        $this->createOrder($customer, 'GM-CURRENT', 125000, Order::STATUS_COMPLETED, $period->copy()->addDay()->setTime(10, 0)->format('Y-m-d H:i:s'));
        $this->createOrder($customer, 'GM-BEFORE', 50000, Order::STATUS_COMPLETED, $period->copy()->subSecond()->format('Y-m-d H:i:s'));
        $this->createOrder($customer, 'GM-AFTER', 60000, Order::STATUS_COMPLETED, $period->copy()->addMonth()->format('Y-m-d H:i:s'));
        $this->createOrder($customer, 'GM-CANCELLED', 75000, Order::STATUS_CANCELLED, $period->copy()->addDay()->setTime(11, 0)->format('Y-m-d H:i:s'));

        $filters = [
            'month' => $period->month,
            'year' => $period->year,
        ];

        $this->actingAs($admin)
            ->get(route('admin.reports.index', $filters))
            ->assertOk()
            ->assertSee('Export .xlsx')
            ->assertSee($period->year)
            ->assertSee(e(route('admin.reports.export', $filters)), false);

        $response = $this->actingAs($admin)->get(route('admin.reports.export', $filters));

        $monthSlugs = [
            1 => 'januari',
            2 => 'februari',
            3 => 'maret',
            4 => 'april',
            5 => 'mei',
            6 => 'juni',
            7 => 'juli',
            8 => 'agustus',
            9 => 'september',
            10 => 'oktober',
            11 => 'november',
            12 => 'desember',
        ];

        $response->assertOk()->assertDownload(sprintf(
            'laporan-penjualan-%s-%d.xlsx',
            $monthSlugs[$period->month],
            $period->year,
        ));

        $archive = new ZipArchive;
        $filePath = $response->baseResponse->getFile()->getPathname();

        try {
            $this->assertSame(true, $archive->open($filePath));
            $worksheet = $archive->getFromName('xl/worksheets/sheet1.xml');
        } finally {
            $archive->close();
            unlink($filePath);
        }

        $this->assertIsString($worksheet);
        $this->assertStringContainsString('GM-CURRENT', $worksheet);
        $this->assertStringContainsString('Pelanggan &amp; Satu', $worksheet);
        $this->assertStringContainsString('<v>125000.00</v>', $worksheet);
        $this->assertStringNotContainsString('GM-BEFORE', $worksheet);
        $this->assertStringNotContainsString('GM-AFTER', $worksheet);
        $this->assertStringNotContainsString('GM-CANCELLED', $worksheet);
    }

    public function test_customer_cannot_export_sales_report(): void
    {
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);

        $this->actingAs($customer)
            ->get(route('admin.reports.export'))
            ->assertForbidden();
    }

    public function test_sales_report_defaults_to_the_current_month(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $customer = User::factory()->create(['role' => User::ROLE_CUSTOMER]);
        $period = Carbon::now()->startOfMonth();

        $this->createOrder($customer, 'GM-CURRENT-MONTH', 125000, Order::STATUS_COMPLETED, $period->copy()->addDay()->setTime(10, 0)->format('Y-m-d H:i:s'));
        $this->createOrder($customer, 'GM-PREVIOUS-MONTH', 50000, Order::STATUS_COMPLETED, $period->copy()->subSecond()->format('Y-m-d H:i:s'));

        $this->actingAs($admin)
            ->get(route('admin.reports.index'))
            ->assertOk()
            ->assertSee('GM-CURRENT-MONTH')
            ->assertDontSee('GM-PREVIOUS-MONTH');
    }

    private function createOrder(User $customer, string $orderNumber, int $totalPrice, string $status, string $createdAt): void
    {
        $order = Order::query()->create([
            'user_id' => $customer->id,
            'order_number' => $orderNumber,
            'total_price' => $totalPrice,
            'address' => 'Jl. Kenanga No. 8',
            'payment_method' => 'Transfer Bank',
            'status' => $status,
        ]);

        $order->forceFill(['created_at' => $createdAt])->saveQuietly();
    }
}
