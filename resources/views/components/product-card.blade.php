@props(['product'])

@php
    $effectivePrice = $product->effectivePrice();
    $hasActivePromotion = $effectivePrice < (float) $product->price;
@endphp

<article class="group bg-white rounded-2xl border border-[#E2E8F0] hover:border-[#5B21B6]/60 hover:shadow-md transition-all duration-200 flex flex-col overflow-hidden">
    <a href="{{ route('products.show', $product) }}" class="relative aspect-square bg-[#EDE9FE] overflow-hidden block">
        @if ($product->image)
            <img src="{{ asset('storage/'.$product->image) }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-[#5B21B6]/70">
                <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span class="text-xs font-semibold tracking-wider">GAMA MART</span>
            </div>
        @endif

        <!-- Badge Tipe Produk -->
        <div class="absolute top-2.5 left-2.5">
            @if ($product->isOwn())
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-[#5B21B6] text-white shadow-sm">
                    Produk Sendiri
                </span>
            @else
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-bold bg-[#F59E0B] text-[#18181B] shadow-sm">
                    {{ $product->affiliate_store ?? 'Affiliate' }}
                </span>
            @endif
        </div>
        @if ($hasActivePromotion)
            <span class="absolute top-2.5 right-2.5 inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-amber-300 text-[#18181B]">
                Promo
            </span>
        @endif
    </a>

    <div class="p-4 flex-1 flex flex-col">
        <p class="text-xs font-medium text-[#475569] mb-1 truncate">
            {{ $product->category?->name ?? 'Umum' }}
        </p>

        <h3 class="text-sm font-semibold text-[#18181B] line-clamp-2 min-h-[2.5rem] group-hover:text-[#5B21B6] transition">
            <a href="{{ route('products.show', $product) }}">
                {{ $product->name }}
            </a>
        </h3>

        <div class="mt-auto pt-3 space-y-2.5">
            <div class="flex items-center justify-between gap-2">
                <div>
                    @if ($hasActivePromotion)
                        <p class="text-xs text-[#475569] line-through">
                            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                        </p>
                    @endif
                    <p class="text-base font-bold {{ $hasActivePromotion ? 'text-[#5B21B6]' : 'text-[#18181B]' }}">
                        Rp {{ number_format($effectivePrice, 0, ',', '.') }}
                    </p>
                </div>

                @if ($product->isOwn())
                    @if ($product->stock > 0)
                        <span class="text-[11px] font-medium text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                            Stok: {{ $product->stock }}
                        </span>
                    @else
                        <span class="text-[11px] font-medium text-red-700 bg-red-50 px-2 py-0.5 rounded-full">
                            Habis
                        </span>
                    @endif
                @endif
            </div>

            @if ($product->isOwn())
                <a href="{{ route('products.show', $product) }}"
                   class="block w-full text-center py-2 px-3 rounded-xl text-xs font-semibold bg-[#EDE9FE] text-[#4C1D95] hover:bg-[#5B21B6] hover:text-white transition">
                    Lihat Detail
                </a>
            @else
                <a href="{{ route('affiliate.redirect', $product) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block w-full text-center py-2 px-3 rounded-xl text-xs font-semibold bg-[#5B21B6] text-white hover:bg-[#4C1D95] transition">
                    Beli Sekarang ↗
                </a>
            @endif
        </div>
    </div>
</article>
