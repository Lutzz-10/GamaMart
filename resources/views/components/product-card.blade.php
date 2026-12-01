@props(['product'])

<article class="group bg-white rounded-2xl border border-[#E5E7EB] hover:border-[#A78BFA] hover:shadow-md transition-all duration-200 flex flex-col overflow-hidden">
    <a href="{{ route('products.show', $product) }}" class="relative aspect-square bg-[#F5F3FF] overflow-hidden block">
        @if ($product->image)
            <img src="{{ asset('storage/'.$product->image) }}"
                 alt="{{ $product->name }}"
                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
        @else
            <div class="w-full h-full flex flex-col items-center justify-center text-[#6D28D9]/60">
                <svg class="w-12 h-12 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                </svg>
                <span class="text-xs font-semibold tracking-wider">GAMA MART</span>
            </div>
        @endif

        <!-- Badge Tipe Produk -->
        <div class="absolute top-2.5 left-2.5">
            @if ($product->isOwn())
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-[#6D28D9] text-white shadow-sm">
                    Produk Sendiri
                </span>
            @else
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-[11px] font-semibold bg-amber-500 text-white shadow-sm">
                    {{ $product->affiliate_store ?? 'Affiliate' }}
                </span>
            @endif
        </div>
    </a>

    <div class="p-4 flex-1 flex flex-col">
        <p class="text-xs font-medium text-[#6B7280] mb-1 truncate">
            {{ $product->category?->name ?? 'Umum' }}
        </p>

        <h3 class="text-sm font-semibold text-[#252238] line-clamp-2 min-h-[2.5rem] group-hover:text-[#6D28D9] transition">
            <a href="{{ route('products.show', $product) }}">
                {{ $product->name }}
            </a>
        </h3>

        <div class="mt-auto pt-3 space-y-2.5">
            <div class="flex items-center justify-between gap-2">
                <p class="text-base font-bold text-[#252238]">
                    Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                </p>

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
                   class="block w-full text-center py-2 px-3 rounded-xl text-xs font-semibold bg-[#F5F3FF] text-[#6D28D9] hover:bg-[#6D28D9] hover:text-white transition">
                    Lihat Detail
                </a>
            @else
                <a href="{{ route('affiliate.redirect', $product) }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="block w-full text-center py-2 px-3 rounded-xl text-xs font-semibold bg-[#6D28D9] text-white hover:bg-purple-800 transition">
                    Beli Sekarang ↗
                </a>
            @endif
        </div>
    </div>
</article>
