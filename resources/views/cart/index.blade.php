@extends('layouts.app')

@section('title', 'Keranjang Belanja | GAMA MART')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-2xl sm:text-3xl font-bold text-[#252238]">Keranjang Belanja</h1>
                <p class="text-sm text-[#6B7280] mt-0.5">Kelola produk pilihan Anda sebelum melanjutkan ke checkout</p>
            </div>
            <a href="{{ route('products.index', ['type' => 'own']) }}"
               class="text-sm font-semibold text-[#6D28D9] hover:underline">
                + Tambah Produk Lain
            </a>
        </div>

        @if ($cartItems->isEmpty())
            <div class="bg-white rounded-3xl border border-[#E5E7EB] p-12 text-center">
                <div class="w-16 h-16 mx-auto rounded-2xl bg-[#F5F3FF] text-[#6D28D9] flex items-center justify-center mb-4">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h2 class="text-lg font-bold text-[#252238]">Keranjang Anda masih kosong</h2>
                <p class="text-sm text-[#6B7280] mt-1 mb-6">Yuk jelajahi katalog produk GAMA MART dan temukan kebutuhan Anda.</p>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center px-6 py-3 rounded-xl bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition">
                    Belanja Sekarang
                </a>
            </div>
        @else
            @if ($hasUnavailableItem)
                <div class="mb-5 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
                    Beberapa item di keranjang memiliki stok terbatas atau tidak tersedia. Mohon sesuaikan jumlah sebelum checkout.
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Daftar Item Keranjang -->
                <div class="lg:col-span-2 space-y-4">
                    @foreach ($cartItems as $item)
                        @php
                            $product = $item->product;
                            $itemSubtotal = $product ? (float) $product->price * $item->quantity : 0;
                        @endphp
                        <div class="bg-white rounded-2xl border border-[#E5E7EB] p-4 sm:p-5 flex flex-col sm:flex-row gap-4">
                            <div class="w-full sm:w-24 h-24 rounded-xl bg-[#F5F3FF] overflow-hidden shrink-0">
                                @if ($product?->image)
                                    <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-xs font-bold text-[#6D28D9]">GM</div>
                                @endif
                            </div>

                            <div class="flex-1 min-w-0 flex flex-col justify-between">
                                <div class="flex items-start justify-between gap-3">
                                    <div>
                                        <p class="text-xs text-[#6B7280]">{{ $product?->category?->name ?? 'Produk' }}</p>
                                        <h3 class="text-base font-semibold text-[#252238]">
                                            @if ($product)
                                                <a href="{{ route('products.show', $product) }}" class="hover:text-[#6D28D9]">
                                                    {{ $product->name }}
                                                </a>
                                            @else
                                                Produk Tidak Tersedia
                                            @endif
                                        </h3>
                                        <p class="text-sm font-bold text-[#6D28D9] mt-1">
                                            Rp {{ number_format((float) ($product?->price ?? 0), 0, ',', '.') }}
                                        </p>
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
                                                <div class="inline-flex items-center rounded-xl border border-[#E5E7EB] overflow-hidden">
                                                    <button type="submit"
                                                            name="quantity"
                                                            value="{{ max(1, $item->quantity - 1) }}"
                                                            @disabled($item->quantity <= 1)
                                                            class="px-3 py-1.5 text-sm font-semibold bg-[#F5F3FF] text-[#6D28D9] hover:bg-purple-100 disabled:opacity-40">
                                                        −
                                                    </button>
                                                    <span class="px-3.5 py-1.5 text-sm font-semibold text-[#252238]">{{ $item->quantity }}</span>
                                                    <button type="submit"
                                                            name="quantity"
                                                            value="{{ $item->quantity + 1 }}"
                                                            @disabled($item->quantity >= $product->stock)
                                                            class="px-3 py-1.5 text-sm font-semibold bg-[#F5F3FF] text-[#6D28D9] hover:bg-purple-100 disabled:opacity-40">
                                                        +
                                                    </button>
                                                </div>
                                            </form>
                                            <span class="text-xs text-[#6B7280]">Stok: {{ $product->stock }}</span>
                                        @else
                                            <span class="text-xs text-red-600 font-medium">Produk tidak aktif / tidak tersedia</span>
                                        @endif
                                    </div>

                                    <div class="text-right">
                                        <span class="text-xs text-[#6B7280] block">Subtotal</span>
                                        <span class="text-sm font-bold text-[#252238]">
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
                    <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6 sticky top-24">
                        <h2 class="text-lg font-bold text-[#252238] mb-4">Ringkasan Belanja</h2>

                        <div class="space-y-3 text-sm border-b border-[#E5E7EB] pb-4 mb-4">
                            <div class="flex items-center justify-between text-[#6B7280]">
                                <span>Total Item</span>
                                <span class="font-semibold text-[#252238]">{{ $cartItems->sum('quantity') }} unit</span>
                            </div>
                            <div class="flex items-center justify-between text-[#6B7280]">
                                <span>Subtotal Produk</span>
                                <span class="font-semibold text-[#252238]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mb-6">
                            <span class="text-base font-bold text-[#252238]">Total Pembayaran</span>
                            <span class="text-xl font-bold text-[#6D28D9]">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                        </div>

                        @if ($hasUnavailableItem)
                            <button type="button" disabled
                                    class="w-full py-3 rounded-xl bg-gray-200 text-gray-500 text-sm font-semibold cursor-not-allowed">
                                Perbaiki Item untuk Checkout
                            </button>
                        @else
                            <a href="{{ route('checkout.index') }}"
                               class="block w-full text-center py-3 rounded-xl bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition shadow-sm">
                                Lanjut ke Checkout
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        @endif
    </section>
@endsection
