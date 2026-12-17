<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\Product;
use App\Notifications\OrderNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class CheckoutController extends Controller
{
    /**
     * Available manual bank transfer methods.
     *
     * @var array<string, array{label: string, account_number: string, account_name: string}>
     */
    public const PAYMENT_METHODS = [
        'Transfer Bank BCA' => [
            'label' => 'Transfer Bank BCA',
            'account_number' => '1234-5678-90',
            'account_name' => 'PT Gama Mart Indonesia',
        ],
        'Transfer Bank BNI' => [
            'label' => 'Transfer Bank BNI',
            'account_number' => '0987-6543-21',
            'account_name' => 'PT Gama Mart Indonesia',
        ],
        'Transfer Bank Mandiri' => [
            'label' => 'Transfer Bank Mandiri',
            'account_number' => '1400-0123-4567-8',
            'account_name' => 'PT Gama Mart Indonesia',
        ],
        'Transfer Bank BRI' => [
            'label' => 'Transfer Bank BRI',
            'account_number' => '0021-01-009876-50-1',
            'account_name' => 'PT Gama Mart Indonesia',
        ],
    ];

    /**
     * Show the checkout page for the customer's selected cart items.
     */
    public function index(Request $request): View|RedirectResponse
    {
        $selectedIds = $this->resolveSelectedCartIds($request, fallbackToSession: true);

        $cartItems = Cart::query()
            ->with([
                'product.promotions' => fn ($query) => $query->activeAt(),
                'product.category.promotions' => fn ($query) => $query->activeAt(),
            ])
            ->where('user_id', $request->user()->id)
            ->when($selectedIds !== null, fn ($q) => $q->whereIn('id', $selectedIds))
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Pilih minimal satu produk di keranjang untuk checkout.');
        }

        if ($selectedIds !== null) {
            $request->session()->put('checkout_selected_cart_ids', $cartItems->pluck('id')->all());
        } else {
            $request->session()->forget('checkout_selected_cart_ids');
        }

        $totalPrice = 0.0;

        foreach ($cartItems as $item) {
            $product = $item->product;
            if (! $product || ! $product->isActive() || ! $product->isOwn()) {
                return redirect()->route('cart.index')->with('error', 'Terdapat produk yang tidak valid di keranjang Anda.');
            }

            $availableStock = $product->stockForSize($item->size);
            if ($availableStock < $item->quantity) {
                $sizeLabel = $item->size ? " ukuran {$item->size}" : '';

                return redirect()->route('cart.index')->with('error', "Stok produk {$product->name}{$sizeLabel} tidak mencukupi (tersisa {$availableStock} unit).");
            }

            $totalPrice += $product->effectivePrice() * $item->quantity;
        }

        $paymentMethods = self::PAYMENT_METHODS;
        $selectedCartIds = $cartItems->pluck('id')->all();

        return view('checkout.index', compact('cartItems', 'totalPrice', 'paymentMethods', 'selectedCartIds'));
    }

    /**
     * Process checkout, store payment proof, create order snapshot, and decrement product stock.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'address' => ['required', 'string', 'min:10', 'max:1000'],
            'payment_method' => ['required', 'string', Rule::in(array_keys(self::PAYMENT_METHODS))],
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:2048'],
            'selected' => ['nullable', 'array'],
            'selected.*' => ['integer'],
        ]);

        $selectedIds = $this->resolveSelectedCartIds($request, fallbackToSession: false);
        $userId = $request->user()->id;
        $proofPath = null;

        try {
            $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');

            $order = DB::transaction(function () use ($userId, $validated, $proofPath, $selectedIds): Order {
                $cartItems = Cart::query()
                    ->where('user_id', $userId)
                    ->when($selectedIds !== null, fn ($q) => $q->whereIn('id', $selectedIds))
                    ->orderBy('id')
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new RuntimeException('Pilih minimal satu produk di keranjang untuk checkout.');
                }

                $products = Product::query()
                    ->whereIn('id', $cartItems->pluck('product_id'))
                    ->withActivePromotions()
                    ->lockForUpdate()
                    ->get()
                    ->keyBy('id');

                $totalPrice = 0.0;
                $orderDetailsPayload = [];

                foreach ($cartItems as $item) {
                    $product = $products->get($item->product_id);

                    if (! $product || ! $product->isActive() || ! $product->isOwn()) {
                        throw new RuntimeException('Salah satu produk di keranjang sudah tidak tersedia.');
                    }

                    $availableStock = $product->stockForSize($item->size);
                    if ($availableStock < $item->quantity) {
                        $sizeLabel = $item->size ? " ukuran {$item->size}" : '';
                        throw new RuntimeException("Stok produk {$product->name}{$sizeLabel} tidak mencukupi (tersisa {$availableStock} unit).");
                    }

                    $unitPrice = $product->effectivePrice();
                    $lineSubtotal = round($unitPrice * $item->quantity, 2);
                    $totalPrice += $lineSubtotal;

                    $orderDetailsPayload[] = [
                        'product' => $product,
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'size' => $item->size,
                        'price' => $unitPrice,
                        'quantity' => $item->quantity,
                        'subtotal' => $lineSubtotal,
                    ];
                }

                $order = Order::query()->create([
                    'user_id' => $userId,
                    'order_number' => $this->generateOrderNumber(),
                    'total_price' => round($totalPrice, 2),
                    'address' => $validated['address'],
                    'payment_method' => $validated['payment_method'],
                    'payment_proof' => $proofPath,
                    'status' => Order::STATUS_PENDING,
                ]);

                foreach ($orderDetailsPayload as $detail) {
                    OrderDetail::query()->create([
                        'order_id' => $order->id,
                        'product_id' => $detail['product_id'],
                        'product_name' => $detail['product_name'],
                        'size' => $detail['size'],
                        'price' => $detail['price'],
                        'quantity' => $detail['quantity'],
                        'subtotal' => $detail['subtotal'],
                    ]);

                    $detail['product']->decrementStockForSize($detail['size'], $detail['quantity']);
                }

                Cart::query()
                    ->where('user_id', $userId)
                    ->whereIn('id', $cartItems->pluck('id'))
                    ->delete();

                return $order;
            });
        } catch (RuntimeException $e) {
            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }

            return redirect()->route('cart.index')->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }

            throw $e;
        }

        $request->session()->forget('checkout_selected_cart_ids');

        $order->loadMissing(['user', 'details']);
        if ($order->user) {
            try {
                $order->user->notify(new OrderNotification($order, isNewOrder: true));
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return redirect()
            ->route('account.orders.show', $order)
            ->with('success', 'Pesanan berhasil dibuat! Silakan tunggu verifikasi pembayaran dari admin.');
    }

    /**
     * Resolve selected cart IDs from request input or session.
     *
     * @return list<int>|null
     */
    private function resolveSelectedCartIds(Request $request, bool $fallbackToSession): ?array
    {
        if ($request->has('selected')) {
            $raw = $request->input('selected', []);
            if (! is_array($raw)) {
                return [];
            }

            return array_values(array_unique(array_map('intval', $raw)));
        }

        if ($fallbackToSession && $request->session()->has('checkout_selected_cart_ids')) {
            $sessionIds = $request->session()->get('checkout_selected_cart_ids', []);

            return is_array($sessionIds) ? array_values(array_unique(array_map('intval', $sessionIds))) : null;
        }

        return null;
    }

    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'GM-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
        } while (Order::query()->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }
}
