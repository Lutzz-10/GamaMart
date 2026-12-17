@extends('layouts.app')

@section('title', 'GAMA MART — Belanja Produk Pilihan & Affiliate')

@section('content')
    <!-- Hero Banner Slider -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-10">
        <div id="hero-banner"
             tabindex="0"
             role="region"
             aria-roledescription="carousel"
             aria-label="Sorotan beranda dan kategori produk GAMA MART"
             class="group/hero relative overflow-hidden rounded-3xl bg-[#1E1035] border border-[#3B1F6E] transition-colors duration-500 ease-out hover:border-[#F59E0B]/70 hover:shadow-[0_24px_48px_-20px_rgba(30,16,53,0.55)] focus:outline-none">
            <!-- Soft interactive spotlight on hover -->
            <div aria-hidden="true"
                 class="pointer-events-none absolute inset-0 opacity-0 group-hover/hero:opacity-100 transition-opacity duration-500 ease-out motion-reduce:hidden"
                 style="background: radial-gradient(480px circle at var(--hero-x, 82%) var(--hero-y, 38%), rgba(245, 158, 11, 0.2), rgba(139, 92, 246, 0.14) 45%, transparent 72%);"></div>

            <!-- Fixed-height viewport with horizontal swipe track -->
            <div id="hero-viewport" class="relative z-10 overflow-hidden h-[500px] sm:h-[510px] lg:h-[370px] touch-pan-y select-none">
                <div id="hero-slides-track"
                     class="flex h-full transition-transform duration-700 ease-out will-change-transform motion-reduce:transition-none">
                    <!-- Slide 1: Ucapan Selamat Datang Utama -->
                    <div class="hero-slide relative w-full h-full shrink-0 flex items-center px-6 py-8 sm:px-12 sm:py-10 overflow-hidden"
                         data-slide-index="0"
                         aria-hidden="false">
                        <div class="max-w-2xl relative z-10">
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#2E1A4E] text-[#FCD34D] border border-[#F59E0B]/40 mb-4">
                                Hybrid E-Commerce Terkurasi
                            </span>
                            <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-white leading-tight">
                                Belanja Produk <span class="text-[#F59E0B]">GAMA MART</span> &amp; Rekomendasi Terbaik
                            </h1>
                            <p class="mt-4 text-sm sm:text-lg text-slate-300 leading-relaxed">
                                Temukan produk eksklusif GAMA MART dengan checkout cepat serta koleksi produk affiliate pilihan dari berbagai marketplace terpercaya.
                            </p>
                            <div class="mt-7 flex flex-wrap items-center gap-3">
                                <a href="{{ route('products.index') }}"
                                   class="min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#18181B] text-sm font-bold shadow-sm transition">
                                    Jelajahi Katalog
                                </a>
                                <a href="{{ route('products.index', ['type' => 'own']) }}"
                                   class="min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/25 hover:border-[#F59E0B]/70 text-sm font-semibold transition">
                                    Produk Sendiri
                                </a>
                            </div>
                        </div>

                        <!-- Decorative geometric layers -->
                        <div aria-hidden="true"
                             class="pointer-events-none hidden lg:block absolute -right-12 -bottom-12 w-72 h-72 rounded-full bg-[#5B21B6]/40 blur-2xl"></div>
                        <div aria-hidden="true"
                             class="pointer-events-none hidden lg:block absolute right-16 top-8 w-36 h-36 rounded-full bg-[#F59E0B]/15"></div>
                        <div aria-hidden="true"
                             class="pointer-events-none hidden lg:block absolute right-8 top-1/2 -translate-y-1/2 w-56 h-56 rounded-full border border-[#A78BFA]/25">
                            <div class="absolute inset-5 rounded-full border border-dashed border-[#F59E0B]/35"></div>
                        </div>
                    </div>

                    <!-- Slide 2..N: Slide Terkelola Admin (Kategori, Promo/Diskon, Produk Baru Rilis) -->
                    @foreach ($heroSlides as $index => $slide)
                        <div class="hero-slide w-full h-full shrink-0 flex items-center px-6 py-6 sm:px-10 sm:py-8 overflow-hidden"
                             data-slide-index="{{ $index + 1 }}"
                             aria-hidden="true">
                            <div class="w-full grid grid-cols-1 lg:grid-cols-12 gap-5 lg:gap-8 items-center">
                                <!-- Info Slide -->
                                <div class="lg:col-span-5">
                                    <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-[#2E1A4E] text-[#FCD34D] border border-[#F59E0B]/40 mb-3">
                                        {{ $slide['badge'] }}
                                    </span>

                                    <h2 class="text-2xl sm:text-4xl font-bold tracking-tight text-white leading-tight line-clamp-2">
                                        {{ $slide['title'] }}
                                        @if (! empty($slide['highlight_text']) && ! str_contains($slide['title'], $slide['highlight_text']))
                                            <span class="text-[#F59E0B]">{{ $slide['highlight_text'] }}</span>
                                        @endif
                                    </h2>

                                    @if (! empty($slide['subtitle']))
                                        <p class="mt-2.5 text-xs sm:text-base text-slate-300 leading-relaxed line-clamp-2">
                                            {{ $slide['subtitle'] }}
                                        </p>
                                    @endif

                                    <div class="mt-5 flex flex-wrap items-center gap-2.5">
                                        <a href="{{ $slide['cta_url'] }}"
                                           class="min-h-[42px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#18181B] text-sm font-bold shadow-sm transition">
                                            {{ $slide['cta_label'] }}
                                        </a>
                                        <a href="{{ route('products.index') }}"
                                           class="min-h-[42px] inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/25 hover:border-[#F59E0B]/70 text-sm font-semibold transition">
                                            Semua Katalog
                                        </a>
                                    </div>
                                </div>

                                <!-- Konten Kanan Slide -->
                                <div class="lg:col-span-7">
                                    @if ($slide['kind'] === \App\Models\HeroSlide::TYPE_CATEGORY)
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 sm:gap-4">
                                            @foreach ($slide['products'] as $slideProduct)
                                                @php
                                                    $slideEffectivePrice = $slideProduct->effectivePrice();
                                                    $slideHasPromotion = $slideEffectivePrice < (float) $slideProduct->price;
                                                @endphp
                                                <a href="{{ route('products.show', $slideProduct) }}"
                                                   class="group/card flex sm:flex-col items-center sm:items-stretch gap-3 sm:gap-0 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 hover:border-[#F59E0B]/70 p-2 sm:p-3 transition-all duration-200">
                                                    <div class="relative w-16 h-16 sm:w-full sm:h-36 lg:h-40 shrink-0 rounded-xl bg-[#EDE9FE] overflow-hidden">
                                                        @if ($slideProduct->image)
                                                            <img src="{{ asset('storage/'.$slideProduct->image) }}"
                                                                 alt="{{ $slideProduct->name }}"
                                                                 draggable="false"
                                                                 class="w-full h-full object-cover group-hover/card:scale-105 transition-transform duration-300">
                                                        @else
                                                            <div class="w-full h-full flex items-center justify-center text-[#5B21B6]/70">
                                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                                </svg>
                                                            </div>
                                                        @endif
                                                        <span class="hidden sm:inline-flex absolute top-2 left-2 px-2 py-0.5 rounded-md text-[10px] font-semibold {{ $slideProduct->isOwn() ? 'bg-[#5B21B6] text-white' : 'bg-[#F59E0B] text-[#18181B]' }}">
                                                            {{ $slideProduct->isOwn() ? 'GAMA MART' : ($slideProduct->affiliate_store ?? 'Affiliate') }}
                                                        </span>
                                                    </div>
                                                    <div class="min-w-0 flex-1 sm:pt-2.5">
                                                        <p class="text-xs sm:text-sm font-semibold text-white line-clamp-2 sm:min-h-[2.5rem] group-hover/card:text-[#FCD34D] transition-colors">
                                                            {{ $slideProduct->name }}
                                                        </p>
                                                        <div class="mt-0.5 sm:mt-1">
                                                            @if ($slideHasPromotion)
                                                                <p class="text-[10px] text-slate-200 line-through">Rp{{ number_format((float) $slideProduct->price, 0, ',', '.') }}</p>
                                                            @endif
                                                            <p class="text-xs sm:text-sm font-bold text-[#F59E0B]">
                                                                Rp{{ number_format($slideEffectivePrice, 0, ',', '.') }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    @elseif ($slide['kind'] === \App\Models\HeroSlide::TYPE_PROMO && $slide['products']->isNotEmpty())
                                        <div class="promo-products-scroll flex gap-3 overflow-x-auto pb-1.5 snap-x snap-mandatory [scrollbar-width:none] [&::-webkit-scrollbar]:hidden">
                                            @foreach ($slide['products'] as $promoProduct)
                                                @php
                                                    $promoEffectivePrice = $promoProduct->effectivePrice();
                                                    $promoHasDiscount = $promoEffectivePrice < (float) $promoProduct->price;
                                                @endphp
                                                <a href="{{ route('products.show', $promoProduct) }}"
                                                   class="group/card w-[170px] sm:w-[190px] shrink-0 snap-start flex flex-col rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 hover:border-[#F59E0B]/70 p-2.5 sm:p-3 transition-all duration-200">
                                                    <div class="relative w-full h-28 sm:h-36 lg:h-40 rounded-xl bg-[#EDE9FE] overflow-hidden">
                                                        @if ($promoProduct->image)
                                                            <img src="{{ asset('storage/'.$promoProduct->image) }}"
                                                                 alt="{{ $promoProduct->name }}"
                                                                 draggable="false"
                                                                 class="w-full h-full object-cover group-hover/card:scale-105 transition-transform duration-300">
                                                        @else
                                                            <div class="w-full h-full flex items-center justify-center text-[#5B21B6]/70">
                                                                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                                </svg>
                                                            </div>
                                                        @endif
                                                        <span class="inline-flex absolute top-2 left-2 px-2 py-0.5 rounded-md text-[10px] font-bold bg-[#F59E0B] text-[#18181B]">
                                                            Promo
                                                        </span>
                                                    </div>
                                                    <div class="pt-2">
                                                        <p class="text-xs sm:text-sm font-semibold text-white line-clamp-2 min-h-[2.25rem] group-hover/card:text-[#FCD34D] transition-colors">
                                                            {{ $promoProduct->name }}
                                                        </p>
                                                        <div class="mt-1">
                                                            @if ($promoHasDiscount)
                                                                <p class="text-[10px] text-slate-200 line-through">Rp{{ number_format((float) $promoProduct->price, 0, ',', '.') }}</p>
                                                            @endif
                                                            <p class="text-xs sm:text-sm font-bold text-[#F59E0B]">
                                                                Rp{{ number_format($promoEffectivePrice, 0, ',', '.') }}
                                                            </p>
                                                        </div>
                                                    </div>
                                                </a>
                                            @endforeach
                                        </div>
                                    @elseif (! empty($slide['image']))
                                        <div class="h-44 sm:h-52 lg:h-[260px] rounded-2xl overflow-hidden border border-white/15 bg-white/5">
                                            <img src="{{ asset('storage/'.$slide['image']) }}"
                                                 alt="{{ $slide['title'] }}"
                                                 draggable="false"
                                                 class="w-full h-full object-cover">
                                        </div>
                                    @elseif (! empty($slide['product']))
                                        @php
                                            $featuredSlideProduct = $slide['product'];
                                            $featuredEffectivePrice = $featuredSlideProduct->effectivePrice();
                                            $featuredHasPromotion = $featuredEffectivePrice < (float) $featuredSlideProduct->price;
                                        @endphp
                                        <a href="{{ route('products.show', $featuredSlideProduct) }}"
                                           class="group/card flex items-center gap-4 sm:gap-6 rounded-2xl bg-white/10 hover:bg-white/15 border border-white/15 hover:border-[#F59E0B]/70 p-4 sm:p-5 transition-all duration-200">
                                            <div class="relative w-28 h-28 sm:w-40 sm:h-40 lg:w-48 lg:h-48 shrink-0 rounded-xl bg-[#EDE9FE] overflow-hidden">
                                                @if ($featuredSlideProduct->image)
                                                    <img src="{{ asset('storage/'.$featuredSlideProduct->image) }}"
                                                         alt="{{ $featuredSlideProduct->name }}"
                                                         draggable="false"
                                                         class="w-full h-full object-cover group-hover/card:scale-105 transition-transform duration-300">
                                                @else
                                                    <div class="w-full h-full flex items-center justify-center text-[#5B21B6]/70">
                                                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                        </svg>
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="min-w-0 flex-1">
                                                <span class="inline-flex px-2.5 py-0.5 rounded-md text-[11px] font-semibold {{ $featuredSlideProduct->isOwn() ? 'bg-[#5B21B6] text-white' : 'bg-[#F59E0B] text-[#18181B]' }}">
                                                    {{ $featuredSlideProduct->isOwn() ? 'Produk GAMA MART' : ($featuredSlideProduct->affiliate_store ?? 'Affiliate') }}
                                                </span>
                                                <h3 class="mt-2 text-base sm:text-xl font-bold text-white line-clamp-2 group-hover/card:text-[#FCD34D] transition-colors">
                                                    {{ $featuredSlideProduct->name }}
                                                </h3>
                                                <div class="mt-2">
                                                    @if ($featuredHasPromotion)
                                                        <p class="text-xs text-slate-200 line-through">Rp{{ number_format((float) $featuredSlideProduct->price, 0, ',', '.') }}</p>
                                                    @endif
                                                    <p class="text-lg sm:text-2xl font-bold text-[#F59E0B]">
                                                        Rp{{ number_format($featuredEffectivePrice, 0, ',', '.') }}
                                                    </p>
                                                </div>
                                            </div>
                                        </a>
                                    @else
                                        <div class="rounded-2xl border border-white/15 bg-white/10 p-6 sm:p-8 flex items-center justify-between gap-4">
                                            <div>
                                                <p class="text-xs font-semibold uppercase tracking-wider text-[#FCD34D]">{{ $slide['badge'] }}</p>
                                                <p class="mt-2 text-2xl sm:text-3xl font-bold text-white">{{ $slide['highlight_text'] ?: $slide['title'] }}</p>
                                                <p class="mt-1 text-sm text-slate-300">Penawaran terbatas di GAMA MART</p>
                                            </div>
                                            <div class="hidden sm:flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-[#F59E0B] text-[#18181B] font-extrabold text-xl">
                                                %
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            @if ($heroSlides->isNotEmpty())
                <!-- Slide Controls Bar -->
                <div class="relative z-10 flex flex-wrap items-center justify-between gap-3 border-t border-white/10 bg-[#160B29]/70 px-6 py-3 sm:px-10">
                    <div class="flex items-center gap-2 overflow-x-auto py-0.5" role="tablist" aria-label="Pilih slide banner">
                        <button type="button"
                                class="hero-dot h-2.5 w-7 rounded-full bg-[#F59E0B] transition-all duration-300 shrink-0"
                                data-slide-target="0"
                                aria-label="Slide 1: Beranda GAMA MART"
                                aria-current="true">
                        </button>
                        @foreach ($heroSlides as $index => $slide)
                            <button type="button"
                                    class="hero-dot h-2.5 w-2.5 rounded-full bg-white/30 hover:bg-white/60 transition-all duration-300 shrink-0"
                                    data-slide-target="{{ $index + 1 }}"
                                    aria-label="Slide {{ $index + 2 }}: {{ $slide['dot_label'] }}"
                                    aria-current="false">
                            </button>
                        @endforeach
                    </div>

                    <div class="flex items-center gap-2">
                        <span id="hero-slide-counter" class="text-xs font-medium text-slate-300 mr-1">
                            1 / {{ $heroSlides->count() + 1 }}
                        </span>
                        <button type="button"
                                id="hero-prev"
                                aria-label="Slide sebelumnya"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white hover:border-[#F59E0B] hover:bg-white/20 transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M15 18l-6-6 6-6"/>
                            </svg>
                        </button>
                        <button type="button"
                                id="hero-autoplay-toggle"
                                aria-label="Jeda slide otomatis"
                                aria-pressed="false"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white hover:border-[#F59E0B] hover:bg-white/20 transition">
                            <svg id="hero-icon-pause" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="6" y="4" width="4" height="16" rx="1"/>
                                <rect x="14" y="4" width="4" height="16" rx="1"/>
                            </svg>
                            <svg id="hero-icon-play" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polygon points="6 4 20 12 6 20 6 4"/>
                            </svg>
                        </button>
                        <button type="button"
                                id="hero-next"
                                aria-label="Slide berikutnya"
                                class="inline-flex h-9 w-9 items-center justify-center rounded-xl border border-white/20 bg-white/10 text-white hover:border-[#F59E0B] hover:bg-white/20 transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M9 18l6-6-6-6"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- Kategori Populer -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-wrap items-end justify-between gap-4 mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#18181B]">Kategori Populer</h2>
                <p class="text-sm text-[#475569] mt-0.5">Geser atau pilih kategori sesuai kebutuhan Anda</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="inline-flex items-center gap-1.5" role="group" aria-label="Kontrol geser kategori">
                    <button type="button"
                            id="cat-prev"
                            aria-label="Kategori sebelumnya"
                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl border border-[#CBD5E1] bg-white text-[#18181B] hover:border-[#5B21B6] hover:text-[#5B21B6] hover:bg-[#EDE9FE]/50 active:scale-95 transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M15 18l-6-6 6-6"/>
                        </svg>
                    </button>
                    <button type="button"
                            id="cat-autoplay-toggle"
                            aria-label="Jeda geser otomatis kategori"
                            aria-pressed="false"
                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl border border-[#CBD5E1] bg-white text-[#475569] hover:border-[#5B21B6] hover:text-[#5B21B6] hover:bg-[#EDE9FE]/50 active:scale-95 transition">
                        <svg id="cat-icon-pause" class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="6" y="4" width="4" height="16" rx="1"/>
                            <rect x="14" y="4" width="4" height="16" rx="1"/>
                        </svg>
                        <svg id="cat-icon-play" class="w-4 h-4 hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <polygon points="6 4 20 12 6 20 6 4"/>
                        </svg>
                    </button>
                    <button type="button"
                            id="cat-next"
                            aria-label="Kategori berikutnya"
                            class="min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl border border-[#CBD5E1] bg-white text-[#18181B] hover:border-[#5B21B6] hover:text-[#5B21B6] hover:bg-[#EDE9FE]/50 active:scale-95 transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 18l6-6-6-6"/>
                        </svg>
                    </button>
                </div>
                <a href="{{ route('products.index') }}" class="ml-2 text-sm font-semibold text-[#5B21B6] hover:text-[#4C1D95] hover:underline whitespace-nowrap">
                    Semua Produk →
                </a>
            </div>
        </div>

        <div id="category-slider"
             tabindex="0"
             aria-label="Daftar kategori populer"
             class="flex gap-4 overflow-x-auto scroll-smooth snap-x snap-mandatory py-2 px-0.5 [scrollbar-width:none] [&::-webkit-scrollbar]:hidden focus:outline-none">
            @forelse ($categories as $category)
                <a href="{{ route('categories.show', $category) }}"
                   class="group relative snap-start shrink-0 w-[180px] sm:w-[220px] lg:w-[248px] rounded-2xl border border-[#E2E8F0] bg-white hover:border-[#5B21B6] hover:-translate-y-1.5 hover:shadow-[0_16px_30px_-14px_rgba(91,33,182,0.28)] p-5 transition-all duration-300 ease-out overflow-hidden motion-reduce:hover:translate-y-0">
                    <div class="flex items-start justify-between gap-2 mb-4">
                        <div class="w-12 h-12 rounded-xl bg-[#EDE9FE] text-[#5B21B6] flex items-center justify-center group-hover:bg-[#5B21B6] group-hover:text-white group-hover:scale-110 group-hover:-rotate-3 transition-all duration-300 ease-out motion-reduce:group-hover:scale-100 motion-reduce:group-hover:rotate-0">
                            <x-category-icon :category="$category" class="w-6 h-6" />
                        </div>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold bg-[#F8FAFC] text-[#475569] border border-[#E2E8F0] group-hover:border-[#5B21B6]/30 group-hover:text-[#5B21B6] transition-colors">
                            {{ $category->products_count }} produk
                        </span>
                    </div>
                    <h3 class="text-sm font-bold text-[#18181B] truncate group-hover:text-[#5B21B6] transition-colors">
                        {{ $category->name }}
                    </h3>
                    <p class="text-xs text-[#475569] mt-1 inline-flex items-center gap-1 group-hover:text-[#18181B] transition-colors">
                        <span>Lihat koleksi</span>
                        <span aria-hidden="true" class="inline-block group-hover:translate-x-1 transition-transform duration-300">→</span>
                    </p>
                    <span aria-hidden="true" class="absolute bottom-0 left-0 h-1 w-0 bg-gradient-to-r from-[#5B21B6] to-[#F59E0B] group-hover:w-full transition-all duration-300 ease-out"></span>
                </a>
            @empty
                <div class="w-full rounded-2xl border border-dashed border-[#E2E8F0] bg-white p-8 text-center text-sm text-[#475569]">
                    Kategori belum tersedia.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Produk Pilihan -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#18181B]">Produk Pilihan</h2>
                <p class="text-sm text-[#475569] mt-0.5">Kombinasi produk unggulan GAMA MART &amp; affiliate terpopuler</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-[#5B21B6] hover:text-[#4C1D95] hover:underline">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse ($featuredProducts as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E2E8F0] bg-white p-10 text-center text-sm text-[#475569]">
                    Belum ada produk aktif untuk ditampilkan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Produk Terbaru -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#18181B]">Produk Terbaru</h2>
                <p class="text-sm text-[#475569] mt-0.5">Baru ditambahkan ke katalog GAMA MART</p>
            </div>
            <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="text-sm font-semibold text-[#5B21B6] hover:text-[#4C1D95] hover:underline">
                Lainnya →
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse ($latestProducts as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E2E8F0] bg-white p-10 text-center text-sm text-[#475569]">
                    Belum ada produk terbaru.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Blog & Berita Terbaru -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#18181B]">Blog &amp; Berita Terbaru</h2>
                <p class="text-sm text-[#475569] mt-0.5">Tips belanja, panduan produk, dan kabar terbaru GAMA MART</p>
            </div>
            <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-[#5B21B6] hover:text-[#4C1D95] hover:underline">
                Semua Berita →
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            @forelse ($latestPosts as $post)
                <article class="group bg-white rounded-2xl border border-[#E2E8F0] hover:border-[#5B21B6]/60 hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col">
                    <a href="{{ route('posts.show', $post) }}" class="block aspect-video bg-[#1E1035] overflow-hidden relative">
                        @if ($post->image)
                            <img src="{{ asset('storage/'.$post->image) }}"
                                 alt="{{ $post->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-200 px-4 text-center">
                                <svg class="w-10 h-10 text-[#F59E0B] mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/>
                                    <path d="M10 6h8"/>
                                    <path d="M10 10h8"/>
                                    <path d="M10 14h5"/>
                                </svg>
                                <span class="text-xs font-semibold tracking-wider text-slate-300 uppercase">{{ $post->category_label ?? 'Berita' }}</span>
                            </div>
                        @endif
                    </a>

                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 text-xs mb-2.5">
                            <span class="px-2.5 py-0.5 rounded-full font-semibold bg-[#EDE9FE] text-[#4C1D95]">
                                {{ $post->category_label ?? 'Berita' }}
                            </span>
                            <time datetime="{{ ($post->published_at ?? $post->created_at)?->toDateString() }}" class="text-[#475569]">
                                {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                            </time>
                        </div>

                        <h3 class="text-base font-bold text-[#18181B] line-clamp-2 group-hover:text-[#5B21B6] transition">
                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                        </h3>

                        <p class="mt-2 text-sm text-[#475569] line-clamp-2 leading-relaxed">
                            {{ $post->excerpt }}
                        </p>

                        <div class="mt-auto pt-4">
                            <a href="{{ route('posts.show', $post) }}"
                               class="inline-flex items-center text-xs font-semibold text-[#5B21B6] hover:text-[#4C1D95] hover:underline">
                                Baca Artikel →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E2E8F0] bg-white p-10 text-center text-sm text-[#475569]">
                    Belum ada artikel atau berita yang diterbitkan.
                </div>
            @endforelse
        </div>
    </section>
@endsection

@push('scripts')
<script>
    (function () {
        const banner = document.getElementById('hero-banner');
        if (!banner) {
            return;
        }

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (!prefersReducedMotion) {
            banner.addEventListener('pointermove', function (event) {
                const rect = banner.getBoundingClientRect();
                const x = ((event.clientX - rect.left) / rect.width) * 100;
                const y = ((event.clientY - rect.top) / rect.height) * 100;
                banner.style.setProperty('--hero-x', x.toFixed(2) + '%');
                banner.style.setProperty('--hero-y', y.toFixed(2) + '%');
            });
        }

        const viewport = document.getElementById('hero-viewport');
        const track = document.getElementById('hero-slides-track');
        const slides = Array.from(banner.querySelectorAll('.hero-slide'));
        if (!viewport || !track || slides.length <= 1) {
            return;
        }

        const dots = Array.from(banner.querySelectorAll('.hero-dot'));
        const prevBtn = document.getElementById('hero-prev');
        const nextBtn = document.getElementById('hero-next');
        const toggleBtn = document.getElementById('hero-autoplay-toggle');
        const pauseIcon = document.getElementById('hero-icon-pause');
        const playIcon = document.getElementById('hero-icon-play');
        const counterEl = document.getElementById('hero-slide-counter');

        let currentIndex = 0;
        let isPaused = prefersReducedMotion;
        let isHovered = false;
        let timerId = null;

        function renderSlide(index) {
            currentIndex = (index + slides.length) % slides.length;
            track.style.transform = `translateX(-${currentIndex * 100}%)`;

            slides.forEach((slide, idx) => {
                const active = idx === currentIndex;
                slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            });

            dots.forEach((dot, idx) => {
                const active = idx === currentIndex;
                dot.classList.toggle('w-7', active);
                dot.classList.toggle('bg-[#F59E0B]', active);
                dot.classList.toggle('w-2.5', !active);
                dot.classList.toggle('bg-white/30', !active);
                dot.setAttribute('aria-current', active ? 'true' : 'false');
            });

            if (counterEl) {
                counterEl.textContent = `${currentIndex + 1} / ${slides.length}`;
            }
        }

        function syncToggleUi() {
            if (!toggleBtn || !pauseIcon || !playIcon) {
                return;
            }
            pauseIcon.classList.toggle('hidden', isPaused);
            playIcon.classList.toggle('hidden', !isPaused);
            toggleBtn.setAttribute('aria-pressed', isPaused ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', isPaused ? 'Putar slide otomatis' : 'Jeda slide otomatis');
        }

        function startAutoplay() {
            if (timerId) {
                clearInterval(timerId);
                timerId = null;
            }
            if (isPaused || prefersReducedMotion) {
                return;
            }
            timerId = setInterval(() => {
                if (!isHovered && !isPaused) {
                    renderSlide(currentIndex + 1);
                }
            }, 7000);
        }

        function goToSlide(index) {
            renderSlide(index);
            startAutoplay();
        }

        // Smooth touch & pointer swipe support
        let swipeStartX = 0;
        let swipeDeltaX = 0;
        let isSwiping = false;
        let suppressClick = false;

        viewport.addEventListener('pointerdown', (event) => {
            if (event.target.closest('.promo-products-scroll')) {
                return;
            }
            if (event.pointerType === 'mouse' && event.button !== 0) {
                return;
            }
            isSwiping = true;
            swipeStartX = event.clientX;
            swipeDeltaX = 0;
            suppressClick = false;
            track.style.transition = 'none';
        });

        viewport.addEventListener('pointermove', (event) => {
            if (!isSwiping) {
                return;
            }
            swipeDeltaX = event.clientX - swipeStartX;
            if (Math.abs(swipeDeltaX) > 8) {
                suppressClick = true;
            }
            const width = viewport.clientWidth || 1;
            const offsetPercent = (swipeDeltaX / width) * 100;
            track.style.transform = `translateX(calc(-${currentIndex * 100}% + ${offsetPercent}%))`;
        });

        function finishSwipe() {
            if (!isSwiping) {
                return;
            }
            isSwiping = false;
            track.style.transition = '';

            if (swipeDeltaX <= -50) {
                goToSlide(currentIndex + 1);
            } else if (swipeDeltaX >= 50) {
                goToSlide(currentIndex - 1);
            } else {
                renderSlide(currentIndex);
            }
            swipeDeltaX = 0;
        }

        viewport.addEventListener('pointerup', finishSwipe);
        viewport.addEventListener('pointercancel', finishSwipe);
        viewport.addEventListener('click', (event) => {
            if (suppressClick) {
                event.preventDefault();
                suppressClick = false;
            }
        });

        prevBtn?.addEventListener('click', () => goToSlide(currentIndex - 1));
        nextBtn?.addEventListener('click', () => goToSlide(currentIndex + 1));

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                const target = Number(dot.getAttribute('data-slide-target'));
                if (!Number.isNaN(target)) {
                    goToSlide(target);
                }
            });
        });

        toggleBtn?.addEventListener('click', () => {
            isPaused = !isPaused;
            syncToggleUi();
            startAutoplay();
        });

        banner.addEventListener('mouseenter', () => { isHovered = true; });
        banner.addEventListener('mouseleave', () => { isHovered = false; });
        banner.addEventListener('focusin', () => { isHovered = true; });
        banner.addEventListener('focusout', () => { isHovered = false; });

        banner.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                goToSlide(currentIndex + 1);
            } else if (event.key === 'ArrowLeft') {
                event.preventDefault();
                goToSlide(currentIndex - 1);
            }
        });

        renderSlide(0);
        syncToggleUi();
        startAutoplay();
    })();

    (function () {
        const slider = document.getElementById('category-slider');
        const prevBtn = document.getElementById('cat-prev');
        const nextBtn = document.getElementById('cat-next');
        const toggleBtn = document.getElementById('cat-autoplay-toggle');
        const pauseIcon = document.getElementById('cat-icon-pause');
        const playIcon = document.getElementById('cat-icon-play');

        if (!slider) {
            return;
        }

        const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let isPaused = prefersReducedMotion;
        let isHovered = false;
        let timerId = null;

        function getStepWidth() {
            const firstCard = slider.querySelector('a');
            return firstCard ? firstCard.getBoundingClientRect().width + 16 : 240;
        }

        function slideBy(direction) {
            const maxScroll = slider.scrollWidth - slider.clientWidth;
            if (maxScroll <= 4) {
                return;
            }
            const step = getStepWidth();
            if (direction > 0 && slider.scrollLeft >= maxScroll - 4) {
                slider.scrollTo({ left: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            } else if (direction < 0 && slider.scrollLeft <= 4) {
                slider.scrollTo({ left: maxScroll, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            } else {
                slider.scrollBy({ left: direction * step, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
            }
        }

        function syncToggleUi() {
            if (!toggleBtn || !pauseIcon || !playIcon) {
                return;
            }
            pauseIcon.classList.toggle('hidden', isPaused);
            playIcon.classList.toggle('hidden', !isPaused);
            toggleBtn.setAttribute('aria-pressed', isPaused ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', isPaused ? 'Putar geser otomatis kategori' : 'Jeda geser otomatis kategori');
        }

        function startAutoplay() {
            if (timerId) {
                clearInterval(timerId);
            }
            if (isPaused || prefersReducedMotion) {
                return;
            }
            timerId = setInterval(() => {
                if (!isHovered && !isPaused) {
                    slideBy(1);
                }
            }, 3500);
        }

        prevBtn?.addEventListener('click', () => slideBy(-1));
        nextBtn?.addEventListener('click', () => slideBy(1));
        toggleBtn?.addEventListener('click', () => {
            isPaused = !isPaused;
            syncToggleUi();
            startAutoplay();
        });

        slider.addEventListener('mouseenter', () => { isHovered = true; });
        slider.addEventListener('mouseleave', () => { isHovered = false; });
        slider.addEventListener('focusin', () => { isHovered = true; });
        slider.addEventListener('focusout', () => { isHovered = false; });

        slider.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowRight') {
                event.preventDefault();
                slideBy(1);
            } else if (event.key === 'ArrowLeft') {
                event.preventDefault();
                slideBy(-1);
            }
        });

        syncToggleUi();
        startAutoplay();
    })();
</script>
@endpush
