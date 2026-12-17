@extends('layouts.app')

@section('title', $product->name.' | GAMA MART')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Breadcrumb -->
        <nav class="text-xs text-[#475569] mb-5 flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-[#5B21B6]">Beranda</a>
            <span>/</span>
            @if ($product->category)
                <a href="{{ route('categories.show', $product->category) }}" class="hover:text-[#5B21B6]">{{ $product->category->name }}</a>
                <span>/</span>
            @endif
            <span class="text-[#18181B] font-medium truncate">{{ $product->name }}</span>
        </nav>

        <div class="bg-white rounded-3xl border border-[#E2E8F0] p-5 sm:p-8 grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Foto Produk -->
            <div class="aspect-square rounded-2xl bg-[#EDE9FE] overflow-hidden border border-purple-200 flex items-center justify-center">
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover">
                @else
                    <div class="text-center text-[#5B21B6]/70">
                        <svg class="w-20 h-20 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                        <span class="text-sm font-semibold tracking-wider">GAMA MART</span>
                    </div>
                @endif
            </div>

            <!-- Info & Aksi Produk -->
            @php
                $effectivePrice = $product->effectivePrice();
                $hasActivePromotion = $effectivePrice < (float) $product->price;
            @endphp
            <div class="flex flex-col">
                <div class="flex flex-wrap items-center gap-2 mb-3">
                    @if ($product->category)
                        <a href="{{ route('categories.show', $product->category) }}"
                           class="px-3 py-1 rounded-full text-xs font-semibold bg-[#EDE9FE] text-[#4C1D95]">
                            {{ $product->category->name }}
                        </a>
                    @endif

                    @if ($product->isOwn())
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#5B21B6] text-white">
                            Produk Sendiri
                        </span>
                    @else
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-[#F59E0B] text-[#18181B]">
                            Affiliate · {{ $product->affiliate_store ?? 'Marketplace' }}
                        </span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-3xl font-bold text-[#18181B] leading-snug">
                    {{ $product->name }}
                </h1>

                <div class="mt-4">
                    @if ($hasActivePromotion)
                        <p class="text-sm text-[#475569] line-through">
                            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                        </p>
                        <p class="text-3xl font-bold text-[#5B21B6]">
                            Rp {{ number_format($effectivePrice, 0, ',', '.') }}
                        </p>
                        <p class="mt-1 text-xs font-medium text-[#4C1D95]">Harga promo</p>
                    @else
                        <p class="text-3xl font-bold text-[#5B21B6]">
                            Rp {{ number_format($effectivePrice, 0, ',', '.') }}
                        </p>
                    @endif
                </div>

                <div class="mt-5 pt-5 border-t border-[#E2E8F0]">
                    <h2 class="text-sm font-semibold text-[#18181B] mb-2">Deskripsi Produk</h2>
                    <div class="text-sm text-[#475569] leading-relaxed whitespace-pre-line">
                        {{ $product->description }}
                    </div>
                </div>

                <div class="mt-auto pt-6">
                    @if ($product->isOwn())
                        <div class="mb-4 flex items-center gap-2 text-sm">
                            <span class="text-[#475569]">Ketersediaan Stok:</span>
                            @if ($product->stock > 0)
                                <span class="font-semibold text-emerald-700">{{ $product->stock }} unit tersedia</span>
                            @else
                                <span class="font-semibold text-red-600">Stok habis</span>
                            @endif
                        </div>

                        @if ($product->stock > 0)
                            <form method="POST" action="{{ route('cart.store') }}" class="space-y-4">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">

                                @if ($product->hasSizes())
                                    <div>
                                        <div class="flex items-center justify-between mb-2">
                                            <span class="text-xs font-semibold uppercase tracking-wider text-[#18181B]">Pilih Ukuran</span>
                                            @if ($product->size_chart_image)
                                                <a href="#size-chart" class="text-xs font-semibold text-[#5B21B6] hover:underline">
                                                    Lihat Size Chart ↓
                                                </a>
                                            @endif
                                        </div>
                                        <div class="flex flex-wrap gap-2">
                                            @foreach ($product->size_stocks as $sizeLabel => $sizeStock)
                                                @php $isAvailable = (int) $sizeStock > 0; @endphp
                                                <label class="relative">
                                                    <input type="radio"
                                                           name="size"
                                                           value="{{ $sizeLabel }}"
                                                           data-size-stock="{{ (int) $sizeStock }}"
                                                           @disabled(! $isAvailable)
                                                           required
                                                           class="peer sr-only">
                                                    <span class="min-h-[44px] min-w-[52px] px-3.5 py-2 rounded-xl border text-xs font-semibold inline-flex flex-col items-center justify-center transition {{ $isAvailable ? 'border-[#CBD5E1] bg-white text-[#18181B] hover:border-[#5B21B6] peer-checked:border-[#5B21B6] peer-checked:bg-[#5B21B6] peer-checked:text-white cursor-pointer' : 'border-[#E2E8F0] bg-slate-100 text-slate-400 cursor-not-allowed line-through' }}">
                                                        <span>{{ $sizeLabel }}</span>
                                                        <span class="text-[10px] font-normal opacity-80">{{ $isAvailable ? $sizeStock.' pcs' : 'Habis' }}</span>
                                                    </span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif

                                <div class="flex flex-col sm:flex-row gap-3">
                                    <div class="flex items-center border border-[#CBD5E1] rounded-xl overflow-hidden w-full sm:w-36">
                                        <label for="quantity" class="sr-only">Jumlah</label>
                                        <span class="px-3 text-xs text-[#475569] bg-[#EDE9FE] h-full flex items-center">Qty</span>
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
                                            class="flex-1 min-h-[44px] px-6 py-3 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition shadow-sm">
                                        + Tambah ke Keranjang
                                    </button>
                                </div>
                            </form>
                        @else
                            <button type="button" disabled
                                    class="w-full px-6 py-3 rounded-xl bg-gray-200 text-gray-500 text-sm font-semibold cursor-not-allowed">
                                Stok Habis: Tidak Dapat Dibeli
                            </button>
                        @endif
                    @else
                        <div class="rounded-2xl bg-[#EDE9FE]/70 border border-purple-200 p-4 mb-4 text-xs text-[#475569]">
                            Produk ini merupakan produk <strong class="text-[#18181B]">Affiliate</strong> yang dijual melalui
                            <strong class="text-[#5B21B6]">{{ $product->affiliate_store ?? 'marketplace partner' }}</strong>.
                            Menekan tombol di bawah akan mengarahkan Anda ke halaman resmi toko tujuan.
                        </div>

                        <a href="{{ route('affiliate.redirect', $product) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="block w-full text-center px-6 py-3.5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition shadow-sm">
                            Beli Sekarang di {{ $product->affiliate_store ?? 'Marketplace' }} ↗
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Size Chart -->
        @if ($product->isOwn() && $product->size_chart_image)
            <div id="size-chart" class="mt-8 bg-white rounded-3xl border border-[#E2E8F0] p-5 sm:p-8">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-[#18181B]">Panduan Ukuran (Size Chart)</h2>
                        <p class="text-xs text-[#475569]">Klik gambar untuk melihat ukuran penuh sebelum memilih ukuran.</p>
                    </div>
                    <a href="{{ asset('storage/'.$product->size_chart_image) }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="text-xs font-semibold text-[#5B21B6] hover:underline">
                        Buka Penuh ↗
                    </a>
                </div>
                <a href="{{ asset('storage/'.$product->size_chart_image) }}" target="_blank" rel="noopener noreferrer" class="block">
                    <img src="{{ asset('storage/'.$product->size_chart_image) }}"
                         alt="Size Chart {{ $product->name }}"
                         class="max-h-96 rounded-2xl border border-[#E2E8F0] object-contain mx-auto">
                </a>
            </div>
        @endif

        <!-- Produk Terkait -->
        @if ($relatedProducts->isNotEmpty())
            <div class="mt-12">
                <h2 class="text-xl font-bold text-[#18181B] mb-5">Produk Terkait</h2>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
                    @foreach ($relatedProducts as $related)
                        <x-product-card :product="$related" />
                    @endforeach
                </div>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const qtyInput = document.getElementById('quantity');
        const sizeRadios = document.querySelectorAll('input[name="size"][data-size-stock]');
        if (!qtyInput || sizeRadios.length === 0) {
            return;
        }

        sizeRadios.forEach((radio) => {
            radio.addEventListener('change', () => {
                const maxStock = parseInt(radio.dataset.sizeStock || '1', 10);
                qtyInput.max = String(maxStock);
                if (parseInt(qtyInput.value || '1', 10) > maxStock) {
                    qtyInput.value = String(maxStock);
                }
            });
        });
    })();
</script>
@endpush
