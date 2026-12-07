<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderStatusService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    /**
     * Show the customer profile edit form.
     */
    public function profile(Request $request): View
    {
        return view('account.profile', ['user' => $request->user()]);
    }

    /**
     * Update the authenticated customer's profile.
     */
    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $payload = [
            'name' => $validated['name'],
            'email' => $validated['email'],
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = $validated['password'];
        }

        $user->update($payload);

        return back()->with('success', 'Profil akun berhasil diperbarui.');
    }

    /**
     * Display the authenticated customer's order history.
     */
    public function index(Request $request, OrderStatusService $orderStatusService): View
    {
        $orderStatusService->cancelExpiredPendingOrders();

        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->withCount('details')
            ->latest()
            ->paginate(10);

        return view('account.orders.index', compact('orders'));
    }

    /**
     * Display details for a specific customer order.
     */
    public function show(Request $request, Order $order, OrderStatusService $orderStatusService): View
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        $orderStatusService->cancelExpiredPendingOrders();
        $order->refresh()->load('details.product');

        return view('account.orders.show', compact('order'));
    }
}
