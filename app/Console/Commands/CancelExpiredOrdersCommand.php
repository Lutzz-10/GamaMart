<?php

namespace App\Console\Commands;

use App\Services\OrderStatusService;
use Illuminate\Console\Command;

class CancelExpiredOrdersCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'orders:cancel-expired';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Membatalkan pesanan Menunggu Pembayaran yang belum dikonfirmasi admin selama 24 jam';

    /**
     * Execute the console command.
     */
    public function handle(OrderStatusService $orderStatusService): int
    {
        $cancelledCount = $orderStatusService->cancelExpiredPendingOrders();

        $this->info("Pesanan dibatalkan otomatis: {$cancelledCount}");

        return self::SUCCESS;
    }
}
