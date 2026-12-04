@extends('layouts.app')

@section('title', 'GAMA MART — Belanja Produk Pilihan & Affiliate')

@section('content')
    <!-- Hero Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-10">
        <div id="hero-banner"
             class="group/hero relative overflow-hidden rounded-3xl bg-[#1E1035] border border-[#3B1F6E] px-6 py-12 sm:px-12 sm:py-16 transition-all duration-500 ease-out hover:border-[#F59E0B]/70 hover:shadow-[0_24px_48px_-20px_rgba(30,16,53,0.55)]">
            <!-- Soft interactive spotlight & sheen on hover -->
            <div aria-hidden="true"
                 class="pointer-events-none absolute inset-0 opacity-0 group-hover/hero:opacity-100 transition-opacity duration-500 ease-out motion-reduce:hidden"
                 style="background: radial-gradient(480px circle at var(--hero-x, 82%) var(--hero-y, 38%), rgba(245, 158, 11, 0.2), rgba(139, 92, 246, 0.14) 45%, transparent 72%);"></div>
            <div aria-hidden="true"
                 class="pointer-events-none absolute inset-y-0 -left-1/2 w-1/2 -skew-x-12 bg-gradient-to-r from-transparent via-white/15 to-transparent -translate-x-full group-hover/hero:translate-x-[320%] transition-transform duration-1000 ease-out motion-reduce:hidden"></div>

            <div class="max-w-2xl relative z-10">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-[#2E1A4E] text-[#FCD34D] border border-[#F59E0B]/40 mb-4 transition-colors duration-300 group-hover/hero:border-[#F59E0B]">
                    Hybrid E-Commerce Terkurasi
                </span>
                <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-white leading-tight">
                    Belanja Produk <span class="text-[#F59E0B] transition-colors duration-300 group-hover/hero:text-[#FBBF24]">GAMA MART</span> &amp; Rekomendasi Terbaik
                </h1>
                <p class="mt-4 text-base sm:text-lg text-slate-300 leading-relaxed">
                    Temukan produk eksklusif GAMA MART dengan checkout cepat serta koleksi produk affiliate pilihan dari berbagai marketplace terpercaya.
                </p>
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('products.index') }}"
                       class="min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl bg-[#F59E0B] hover:bg-[#FBBF24] text-[#18181B] text-sm font-bold shadow-sm hover:-translate-y-0.5 hover:shadow-[0_12px_24px_-8px_rgba(245,158,11,0.55)] active:translate-y-0 transition-all duration-200">
                        Jelajahi Katalog
                    </a>
                    <a href="{{ route('products.index', ['type' => 'own']) }}"
                       class="min-h-[44px] inline-flex items-center justify-center px-6 py-3 rounded-xl bg-white/10 hover:bg-white/20 text-white border border-white/25 hover:border-[#F59E0B]/70 text-sm font-semibold hover:-translate-y-0.5 active:translate-y-0 transition-all duration-200">
                        Produk Sendiri
                    </a>
                </div>
            </div>

            <!-- Decorative geometric layers with counter-drift on hover -->
            <div aria-hidden="true"
                 class="pointer-events-none hidden lg:block absolute -right-12 -bottom-12 w-72 h-72 rounded-full bg-[#5B21B6]/40 blur-2xl transition-transform duration-700 ease-out group-hover/hero:translate-x-3 group-hover/hero:-translate-y-3 group-hover/hero:scale-110 motion-reduce:transition-none"></div>
            <div aria-hidden="true"
                 class="pointer-events-none hidden lg:block absolute right-16 top-8 w-36 h-36 rounded-full bg-[#F59E0B]/15 transition-transform duration-700 ease-out group-hover/hero:-translate-x-4 group-hover/hero:translate-y-2 group-hover/hero:scale-105 motion-reduce:transition-none"></div>
            <div aria-hidden="true"
                 class="pointer-events-none hidden lg:block absolute right-8 top-1/2 -translate-y-1/2 w-56 h-56 rounded-full border border-[#A78BFA]/25 transition-transform duration-700 ease-out group-hover/hero:rotate-12 group-hover/hero:scale-105 motion-reduce:transition-none">
                <div class="absolute inset-5 rounded-full border border-dashed border-[#F59E0B]/35"></div>
            </div>
        </div>
    </section>

    <!-- Kategori Populer -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#18181B]">Kategori Populer</h2>
                <p class="text-sm text-[#475569] mt-0.5">Pilih kategori sesuai kebutuhan Anda</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-[#5B21B6] hover:text-[#4C1D95] hover:underline">
                Semua Produk →
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
            @forelse ($categories as $category)
                <a href="{{ route('categories.show', $category) }}"
                   class="group rounded-2xl border border-[#E2E8F0] bg-white hover:border-[#5B21B6] hover:shadow-md p-4 transition">
                    <div class="w-11 h-11 rounded-xl bg-[#EDE9FE] text-[#5B21B6] flex items-center justify-center mb-3 group-hover:bg-[#5B21B6] group-hover:text-white transition">
                        <x-category-icon :category="$category" class="w-6 h-6" />
                    </div>
                    <h3 class="text-sm font-semibold text-[#18181B] truncate">{{ $category->name }}</h3>
                    <p class="text-xs text-[#475569] mt-0.5">{{ $category->products_count }} produk</p>
                </a>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E2E8F0] bg-white p-8 text-center text-sm text-[#475569]">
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
        if (!banner || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            return;
        }

        banner.addEventListener('pointermove', function (event) {
            const rect = banner.getBoundingClientRect();
            const x = ((event.clientX - rect.left) / rect.width) * 100;
            const y = ((event.clientY - rect.top) / rect.height) * 100;
            banner.style.setProperty('--hero-x', x.toFixed(2) + '%');
            banner.style.setProperty('--hero-y', y.toFixed(2) + '%');
        });
    })();
</script>
@endpush
