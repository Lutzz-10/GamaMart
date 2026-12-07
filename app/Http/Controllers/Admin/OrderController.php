<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderStatusService $orderStatusService,
    ) {}

    /**
     * Display a listing of customer orders with status and search filters.
     */
    public function index(Request $request): View
    {
        $autoCancelledCount = $this->orderStatusService->cancelExpiredPendingOrders();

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

        return view('admin.orders.index', compact('orders', 'statuses', 'autoCancelledCount'));
    }

    /**
     * Display order details, payment proof, and status verification controls.
     */
    public function show(Order $order): View
    {
        $this->orderStatusService->cancelExpiredPendingOrders();

        $order->refresh()->load(['user', 'details.product']);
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

        try {
            $this->orderStatusService->updateStatus($order, $validated['status']);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Status pesanan berhasil diperbarui.');
    }
}
