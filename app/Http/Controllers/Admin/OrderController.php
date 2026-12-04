<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    /**
     * Display a listing of customer orders with status and search filters.
     */
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->with('user')
            ->withCount('details')
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')->toString()))
            ->when($request->filled('search'), function ($q) use ($request): void {
                $search = trim($request->string('search')->toString());
                $q->where(function ($sub) use ($search): void {
                    $sub->where('order_number', 'like', '%'.$search.'%')
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $statuses = Order::statuses();

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    /**
     * Display order details, payment proof, and status verification controls.
     */
    public function show(Order $order): View
    {
        $order->load(['user', 'details.product']);
        $statuses = Order::statuses();

        return view('admin.orders.show', compact('order', 'statuses'));
    }

    /**
     * Update an order status and synchronize product stock when cancelling or uncancelling.
     */
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'string', Rule::in(Order::statuses())],
        ]);

        $newStatus = $validated['status'];

        try {
            DB::transaction(function () use ($order, $newStatus): void {
                $lockedOrder = Order::query()
                    ->with('details')
                    ->whereKey($order->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $previousStatus = $lockedOrder->status;

                if ($previousStatus === $newStatus) {
                    return;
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

                $lockedOrder->update(['status' => $newStatus]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
