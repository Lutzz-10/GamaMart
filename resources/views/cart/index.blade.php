@extends('layouts.app')

@section('title', 'Keranjang Belanja | GAMA MART')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#18181B]">Keranjang Belanja</h1>
                <p class="text-sm text-[#475569] mt-0.5">Kelola produk pilihan Anda sebelum melanjutkan ke checkout</p>
            </div>
            <a href="{{ route('products.index', ['type' => 'own']) }}"
               class="text-sm font-semibold text-[#5B21B6] hover:underline">
                + Tambah Produk Lain
            </a>
        </div>

        @if ($cartItems->isEmpty())
            <div class="bg-white rounded-3xl border border-[#E2E8F0] p-12 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-[#EDE9FE] text-[#5B21B6] flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-[#18181B]">Keranjang Anda masih kosong</h2>
                <p class="text-sm text-[#475569] mt-1 mb-6">Yuk jelajahi katalog produk GAMA MART dan temukan kebutuhan Anda.</p>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center px-6 py-3 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition">
                    Belanja Sekarang
                </a>
            </div>
        @else
            @if ($hasUnavailableItem)
                <div class="mb-5 rounded-xl bg-amber-50 border border-amber-300 px-4 py-3 text-sm text-amber-900">
                    Beberapa item di keranjang memiliki stok terbatas atau tidak tersedia. Mohon sesuaikan jumlah sebelum checkout.
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Daftar Item Keranjang -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="bg-white rounded-2xl border border-[#E2E8F0] px-4 py-3 flex items-center justify-between">
                        <label for="select-all-cart" class="min-h-[44px] inline-flex items-center gap-3 text-sm font-semibold text-[#18181B]">
                            <input id="select-all-cart"
                                   type="checkbox"
                                   checked
                                   class="w-4 h-4 rounded border-[#CBD5E1] text-[#5B21B6] focus:ring-[#5B21B6]">
                            <span>Pilih Semua ({{ $cartItems->count() }} produk)</span>
                        </label>
                        <span class="text-xs text-[#475569]">Centang barang yang ingin dibayar</span>
                    </div>

                    @foreach ($cartItems as $item)
                        @php
                            $product = $item->product;
                            $itemUnitPrice = $product?->effectivePrice() ?? 0;
                            $hasActivePromotion = $product && $itemUnitPrice < (float) $product->price;
                            $itemSubtotal = $itemUnitPrice * $item->quantity;
                            $itemMaxStock = $product ? $product->stockForSize($item->size) : 0;
                            $isSelectable = $product && $product->isActive() && $product->isOwn() && $itemMaxStock >= $item->quantity;
                        @endphp
                        <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 flex flex-col sm:flex-row gap-4">
                            <div class="flex items-start gap-3 shrink-0">
                                <label for="cart-item-{{ $item->id }}" class="min-h-[44px] min-w-[28px] inline-flex items-center justify-center">
                                    <span class="sr-only">Pilih {{ $product?->name ?? 'produk' }}</span>
                                    <input id="cart-item-{{ $item->id }}"
                                           type="checkbox"
                                           value="{{ $item->id }}"
                                           data-cart-checkbox
                                           data-quantity="{{ $item->quantity }}"
                                           data-subtotal="{{ $itemSubtotal }}"
                                           @checked($isSelectable)
                                           @disabled(! $isSelectable)
                                           class="w-4 h-4 rounded border-[#CBD5E1] text-[#5B21B6] focus:ring-[#5B21B6] disabled:opacity-40">
                                </label>

                                <div class="w-24 h-24 rounded-xl bg-[#EDE9FE] overflow-hidden shrink-0">
                                    @if ($product?->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                    @else
                                        <div class="w-full h-full flex items-center justify-center text-xs font-bold text-[#5B21B6]">GM</div>
                                    @endif
                                </div>
                            </div>

                            <div class="flex-1 min-w-0 flex flex-col justify-between">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs text-[#475569]">{{ $product?->category?->name ?? 'Produk' }}</p>
                                        <h3 class="text-base font-semibold text-[#18181B]">
                                            @if ($product)
                                                <a href="{{ route('products.show', $product) }}" class="hover:text-[#5B21B6]">
                                                    {{ $product->name }}
                                                </a>
                                            @else
                                                Produk Tidak Tersedia
                                            @endif
                                        </h3>
                                        @if ($item->size)
                                            <span class="inline-block mt-1 px-2 py-0.5 rounded-md text-xs font-semibold bg-[#EDE9FE] text-[#4C1D95]">
                                                Ukuran: {{ $item->size }}
                                            </span>
                                        @endif
                                        <div class="mt-1">
                                            @if ($hasActivePromotion)
                                                <p class="text-xs text-[#475569] line-through">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                                            @endif
                                            <p class="text-sm font-bold text-[#5B21B6]">
                                                Rp {{ number_format($itemUnitPrice, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </div>

                                    <form method="POST" action="{{ route('cart.destroy', $item) }}">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-xs font-medium text-red-600 hover:underline">
                                            Hapus
                                        </button>
                                    </form>
                                </div>

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-3">
                                    <div class="flex items-center gap-2">
                                        @if ($product && $product->isActive() && $product->isOwn())
                                            <form method="POST" action="{{ route('cart.update', $item) }}" class="inline-flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <div class="inline-flex items-center rounded-xl border border-[#CBD5E1] overflow-hidden">
                                                    <button type="submit"
                                                            name="quantity"
                                                            value="{{ max(1, $item->quantity - 1) }}"
                                                            @disabled($item->quantity <= 1)
                                                            class="px-3 py-1.5 text-sm font-semibold bg-[#EDE9FE] text-[#4C1D95] hover:bg-purple-200 disabled:opacity-40">
                                                        −
                                                    </button>
                                                    <span class="px-3.5 py-1.5 text-sm font-semibold text-[#18181B]">{{ $item->quantity }}</span>
                                                    <button type="submit"
                                                            name="quantity"
                                                            value="{{ $item->quantity + 1 }}"
                                                            @disabled($item->quantity >= $itemMaxStock)
                                                            class="px-3 py-1.5 text-sm font-semibold bg-[#EDE9FE] text-[#4C1D95] hover:bg-purple-200 disabled:opacity-40">
                                                        +
                                                    </button>
                                                </div>
                                            </form>
                                            <span class="text-xs text-[#475569]">Stok: {{ $itemMaxStock }}</span>
                                        @else
                                            <span class="text-xs text-red-600 font-medium">Produk tidak aktif / tidak tersedia</span>
                                        @endif
                                    </div>

                                    <div class="text-right">
                                        <span class="text-xs text-[#475569] block">Subtotal</span>
                                        <span class="text-sm font-bold text-[#18181B]">
                                            Rp {{ number_format($itemSubtotal, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Ringkasan Pembayaran -->
                <div class="lg:col-span-1">
                    <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sticky top-24">
                        <h2 class="text-lg font-bold text-[#18181B] mb-4">Ringkasan Belanja</h2>

                        <div class="space-y-3 text-sm border-b border-[#E2E8F0] pb-4 mb-4">
                            <div class="flex items-center justify-between text-[#475569]">
                                <span>Produk Dipilih</span>
                                <span id="cart-selected-count" class="font-semibold text-[#18181B]">{{ $cartItems->sum('quantity') }} unit</span>
                            </div>
                            <div class="flex items-center justify-between text-[#475569]">
                                <span>Subtotal Produk</span>
                                <span id="cart-selected-subtotal" class="font-semibold text-[#18181B]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mb-6">
                            <span class="text-base font-bold text-[#18181B]">Total Pembayaran</span>
                            <span id="cart-selected-total" class="text-xl font-bold text-[#5B21B6]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        <form id="selective-checkout-form" method="GET" action="{{ route('checkout.index') }}">
                            <div id="selected-inputs-container"></div>
                            <button type="submit"
                                    id="checkout-submit-btn"
                                    class="w-full min-h-[44px] py-3 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition shadow-sm disabled:bg-gray-200 disabled:text-gray-500 disabled:shadow-none disabled:cursor-not-allowed">
                                Lanjut ke Checkout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const selectAll = document.getElementById('select-all-cart');
        const checkboxes = Array.from(document.querySelectorAll('input[data-cart-checkbox]'));
        const countEl = document.getElementById('cart-selected-count');
        const subtotalEl = document.getElementById('cart-selected-subtotal');
        const totalEl = document.getElementById('cart-selected-total');
        const inputsContainer = document.getElementById('selected-inputs-container');
        const submitBtn = document.getElementById('checkout-submit-btn');

        if (!checkboxes.length || !inputsContainer || !submitBtn) {
            return;
        }

        function formatRupiah(amount) {
            return 'Rp ' + Math.round(amount).toLocaleString('id-ID');
        }

        function syncSelection() {
            let totalQty = 0;
            let totalAmount = 0;
            let enabledCount = 0;
            let checkedEnabledCount = 0;

            inputsContainer.innerHTML = '';

            checkboxes.forEach((cb) => {
                if (!cb.disabled) {
                    enabledCount++;
                }
                if (cb.checked && !cb.disabled) {
                    checkedEnabledCount++;
                    totalQty += parseInt(cb.dataset.quantity || '0', 10);
                    totalAmount += parseFloat(cb.dataset.subtotal || '0');

                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'selected[]';
                    hidden.value = cb.value;
                    inputsContainer.appendChild(hidden);
                }
            });

            if (selectAll) {
                selectAll.checked = enabledCount > 0 && checkedEnabledCount === enabledCount;
                selectAll.indeterminate = checkedEnabledCount > 0 && checkedEnabledCount < enabledCount;
            }

            if (countEl) {
                countEl.textContent = totalQty + ' unit';
            }
            if (subtotalEl) {
                subtotalEl.textContent = formatRupiah(totalAmount);
            }
            if (totalEl) {
                totalEl.textContent = formatRupiah(totalAmount);
            }

            submitBtn.disabled = checkedEnabledCount === 0;
            submitBtn.textContent = checkedEnabledCount > 0
                ? 'Lanjut ke Checkout (' + checkedEnabledCount + ')'
                : 'Pilih Produk untuk Checkout';
        }

        selectAll?.addEventListener('change', () => {
            checkboxes.forEach((cb) => {
                if (!cb.disabled) {
                    cb.checked = selectAll.checked;
                }
            });
            syncSelection();
        });

        checkboxes.forEach((cb) => cb.addEventListener('change', syncSelection));
        syncSelection();
    })();
</script>
@endpush
