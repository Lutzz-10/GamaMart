@extends('layouts.app')

@section('title', $product->name.' — GAMA MART')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Breadcrumb -->
        <nav class="text-xs text-[#6B7280] mb-5 flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-[#6D28D9]">Beranda</a>
            <span>/</span>
            @if ($product->category)
                <a href="{{ route('categories.show', $product->category) }}" class="hover:text-[#6D28D9]">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            <span class="text-[#252238] font-medium truncate">{{ $product->name }}</span>
        </nav>

        <div class="bg-white rounded-3xl border border-[#E5E7EB] p-5 sm:p-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Foto Produk -->
            <div class="aspect-square rounded-2xl bg-[#F5F3FF] overflow-hidden border border-purple-100 flex items-center justify-center">
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="text-center text-[#6D28D9]/60">
                        <svg class="w-20 h-20 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span class="text-sm font-semibold tracking-wider">GAMA MART</span>
                    </div>
                @endif
            </div>

            <!-- Info & Aksi Produk -->
            <div class="flex flex-col">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    @if ($product->category)
                        <a href="{{ route('categories.show', $product->category) }}"
                           class="px-3 py-1 rounded-full text-xs font-semibold bg-[#F5F3FF] text-[#6D28D9]">
                            {{ $product->category->name }}
                        </a>
                    @endif

                    @if ($product->isOwn())
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-[#6D28D9]">
                            Produk Sendiri
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-800">
                            Affiliate · {{ $product->affiliate_store ?? 'Marketplace' }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-[#252238] leading-snug">
                    {{ $product->name }}
                </h1>

                <p class="mt-4 text-3xl font-bold text-[#6D28D9]">
                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                </p>

                <div class="mt-5 pt-5 border-t border-[#E5E7EB]">
                    <h2 class="text-sm font-semibold text-[#252238] mb-2">Deskripsi Produk</h2>
                    <div class="text-sm text-[#6B7280] leading-relaxed whitespace-pre-line">
                        {{ $product->description }}
                    </div>
                </div>

                <div class="mt-auto pt-6">
                    @if ($product->isOwn())
                        <div class="mb-4 flex items-center gap-2 text-sm">
                            <span class="text-[#6B7280]">Ketersediaan Stok:</span>
                            @if ($product->stock > 0)
                                <span class="font-semibold text-emerald-700">{{ $product->stock }} unit tersedia</span>
                            @else
                                <span class="font-semibold text-red-600">Stok habis</span>
                            @endif
                        </div>

                        @if ($product->stock > 0)
                            <form method="POST" action="{{ route('cart.store') }}" class="flex flex-col sm:flex-row gap-3">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                <div class="flex items-center border border-[#E5E7EB] rounded-xl overflow-hidden w-full sm:w-36">
                                    <label for="quantity" class="sr-only">Jumlah</label>
                                    <span class="px-3 text-xs text-[#6B7280] bg-[#F5F3FF] h-full flex items-center">Qty</span>
                                    <input id="quantity"
                                           type="number"
                                           name="quantity"
                                           value="1"
                                           min="1"
                                           max="{{ $product->stock }}"
                                           required
                                           class="w-full px-3 py-2.5 text-sm font-semibold text-center focus:outline-none">
                                </div>

                                <button type="submit"
                                        class="flex-1 px-6 py-3 rounded-xl bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition shadow-sm">
                                    + Tambah ke Keranjang
                                </button>
                            </form>
                        @else
                            <button type="button" disabled
                                    class="w-full px-6 py-3 rounded-xl bg-gray-200 text-gray-500 text-sm font-semibold cursor-not-allowed">
                                Stok Habis — Tidak Dapat Dibeli
                            </button>
                        @endif
                    @else
                        <div class="rounded-2xl bg-[#F5F3FF] border border-purple-100 p-4 mb-4 text-xs text-[#6B7280]">
                            Produk ini merupakan produk <strong class="text-[#252238]">Affiliate</strong> yang dijual melalui
                            <strong class="text-[#6D28D9]">{{ $product->affiliate_store ?? 'marketplace partner' }}</strong>.
                            Menekan tombol di bawah akan mengarahkan Anda ke halaman resmi toko tujuan.
                        </div>

                        <a href="{{ route('affiliate.redirect', $product) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="block w-full text-center px-6 py-3.5 rounded-xl bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition shadow-sm">
                            Beli Sekarang di {{ $product->affiliate_store ?? 'Marketplace' }} ↗
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Produk Terkait -->
        @if ($relatedProducts->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-xl font-bold text-[#252238] mb-5">Produk Terkait</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection
