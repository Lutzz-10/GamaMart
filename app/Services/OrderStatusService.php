<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Notifications\OrderNotification;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

class OrderStatusService
{
    public const AUTO_CANCEL_REASON = 'Dibatalkan otomatis oleh sistem karena belum dikonfirmasi admin dalam 24 jam.';

    /**
     * Update an order's status atomically and synchronize per-size product stock.
     */
    public function updateStatus(Order $order, string $newStatus, ?string $cancellationReason = null): bool
    {
        $updated = DB::transaction(function () use ($order, $newStatus, $cancellationReason): bool {
            $lockedOrder = Order::query()
                ->with('details')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->firstOrFail();

            $previousStatus = $lockedOrder->status;

            if ($previousStatus === $newStatus) {
                return false;
            }

            $productIds = $lockedOrder->details
                ->pluck('product_id')
                ->filter()
                ->unique()
                ->values();

            $products = $productIds->isNotEmpty()
                ? Product::query()->whereIn('id', $productIds)->lockForUpdate()->get()->keyBy('id')
                : collect();

            if ($previousStatus !== Order::STATUS_CANCELLED && $newStatus === Order::STATUS_CANCELLED) {
                foreach ($lockedOrder->details as $detail) {
                    $product = $detail->product_id ? $products->get($detail->product_id) : null;
                    if ($product && $product->isOwn()) {
                        $product->incrementStockForSize($detail->size, $detail->quantity);
                    }
                }
            } elseif ($previousStatus === Order::STATUS_CANCELLED && $newStatus !== Order::STATUS_CANCELLED) {
                foreach ($lockedOrder->details as $detail) {
                    $product = $detail->product_id ? $products->get($detail->product_id) : null;
                    if (! $product || ! $product->isOwn() || $product->stockForSize($detail->size) < $detail->quantity) {
                        throw new RuntimeException('Stok produk tidak mencukupi untuk mengaktifkan kembali pesanan ini.');
                    }
                }

                foreach ($lockedOrder->details as $detail) {
                    $product = $products->get($detail->product_id);
                    $product->decrementStockForSize($detail->size, $detail->quantity);
                }
            }

            $payload = ['status' => $newStatus];
            if ($newStatus === Order::STATUS_CANCELLED) {
                $payload['cancelled_at'] = now();
                $payload['cancellation_reason'] = $cancellationReason ?? 'Dibatalkan oleh admin.';
            } else {
                $payload['cancelled_at'] = null;
                $payload['cancellation_reason'] = null;
            }

            $lockedOrder->update($payload);

            return true;
        });

        if ($updated) {
            $order->refresh()->loadMissing(['user', 'details']);
            if ($order->user) {
                try {
                    $order->user->notify(new OrderNotification($order, isNewOrder: false));
                } catch (Throwable $e) {
                    report($e);
                }
            }
        }

        return $updated;
    }

    /**
     * Cancel all pending orders that have exceeded the 24-hour confirmation window.
     */
    public function cancelExpiredPendingOrders(): int
    {
        $cutoff = now()->subHours(Order::CONFIRMATION_TIMEOUT_HOURS);

        $expiredOrders = Order::query()
            ->where('status', Order::STATUS_PENDING)
            ->where('created_at', '<=', $cutoff)
            ->get();

        $cancelledCount = 0;

        foreach ($expiredOrders as $order) {
            if ($this->updateStatus($order, Order::STATUS_CANCELLED, self::AUTO_CANCEL_REASON)) {
                $cancelledCount++;
            }
        }

        return $cancelledCount;
    }
}
