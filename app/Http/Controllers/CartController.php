<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    /**
     * Display the authenticated customer's shopping cart.
     */
    public function index(Request $request): View
    {
        $cartItems = Cart::query()
            ->with([
                'product.category',
                'product.promotions' => fn ($query) => $query->activeAt(),
                'product.category.promotions' => fn ($query) => $query->activeAt(),
            ])
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        $subtotal = 0.0;
        $hasUnavailableItem = false;

        foreach ($cartItems as $item) {
            $product = $item->product;
            $availableStock = $product ? $product->stockForSize($item->size) : 0;
            if (! $product || ! $product->isActive() || ! $product->isOwn() || $availableStock < $item->quantity) {
                $hasUnavailableItem = true;
            }

            if ($product) {
                $subtotal += $product->effectivePrice() * $item->quantity;
            }
        }

        return view('cart.index', compact('cartItems', 'subtotal', 'hasUnavailableItem'));
    }

    /**
     * Add an active own product to the shopping cart.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'size' => ['nullable', 'string', 'max:30'],
        ]);

        $product = Product::query()->findOrFail($validated['product_id']);

        if (! $product->isActive()) {
            return back()->with('error', 'Produk sedang tidak aktif dan tidak dapat dibeli.');
        }

        if (! $product->isOwn()) {
            return back()->with('error', 'Produk affiliate tidak dapat ditambahkan ke keranjang.');
        }

        $selectedSize = null;
        if ($product->hasSizes()) {
            $selectedSize = trim((string) ($validated['size'] ?? ''));
            if ($selectedSize === '' || ! array_key_exists($selectedSize, $product->size_stocks ?? [])) {
                return back()->with('error', 'Silakan pilih ukuran produk terlebih dahulu.');
            }
        }

        $availableStock = $product->stockForSize($selectedSize);

        if ($availableStock <= 0) {
            return back()->with('error', $selectedSize !== null ? "Stok ukuran {$selectedSize} sedang habis." : 'Stok produk sedang habis.');
        }

        $existingItem = Cart::query()
            ->where('user_id', $request->user()->id)
            ->where('product_id', $product->id)
            ->when(
                $selectedSize === null,
                fn ($q) => $q->whereNull('size'),
                fn ($q) => $q->where('size', $selectedSize),
            )
            ->first();

        $requestedQty = (int) $validated['quantity'];
        $totalQty = ($existingItem?->quantity ?? 0) + $requestedQty;

        if ($totalQty > $availableStock) {
            return back()->with('error', "Jumlah melebihi stok tersedia ({$availableStock} unit).");
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $totalQty]);
        } else {
            Cart::query()->create([
                'user_id' => $request->user()->id,
                'product_id' => $product->id,
                'size' => $selectedSize,
                'quantity' => $requestedQty,
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    /**
     * Update the quantity of a cart item owned by the customer.
     */
    public function update(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        $product = $cart->product;

        if (! $product || ! $product->isActive() || ! $product->isOwn()) {
            $cart->delete();

            return redirect()->route('cart.index')->with('error', 'Produk sudah tidak tersedia dan dihapus dari keranjang.');
        }

        $quantity = (int) $validated['quantity'];
        $availableStock = $product->stockForSize($cart->size);

        if ($quantity > $availableStock) {
            $sizeNote = $cart->size ? " (ukuran {$cart->size})" : '';

            return back()->with('error', "Stok produk {$product->name}{$sizeNote} hanya tersisa {$availableStock} unit.");
        }

        $cart->update(['quantity' => $quantity]);

        return redirect()->route('cart.index')->with('success', 'Jumlah item di keranjang diperbarui.');
    }

    /**
     * Remove an item from the customer's cart.
     */
    public function destroy(Request $request, Cart $cart): RedirectResponse
    {
        if ($cart->user_id !== $request->user()->id) {
            abort(403);
        }

        $cart->delete();

        return redirect()->route('cart.index')->with('success', 'Item berhasil dihapus dari keranjang.');
    }
}
