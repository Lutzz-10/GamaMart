@extends('layouts.app')

@section('title', 'GAMA MART — Belanja Produk Pilihan & Affiliate')

@section('content')
    <!-- Hero Banner -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-4 pb-10">
        <div class="relative overflow-hidden rounded-3xl bg-[#F5F3FF] border border-purple-100 px-6 py-12 sm:px-12 sm:py-16">
            <div class="max-w-2xl relative z-10">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-white text-[#6D28D9] border border-purple-200 mb-4">
                    Hybrid E-Commerce Terkurasi
                </span>
                <h1 class="text-3xl sm:text-5xl font-bold tracking-tight text-[#252238] leading-tight">
                    Belanja Produk <span class="text-[#6D28D9]">GAMA MART</span> &amp; Rekomendasi Terbaik
                </h1>
                <p class="mt-4 text-base sm:text-lg text-[#6B7280] leading-relaxed">
                    Temukan produk eksklusif GAMA MART dengan checkout cepat serta koleksi produk affiliate pilihan dari berbagai marketplace terpercaya.
                </p>
                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="{{ route('products.index') }}"
                       class="px-6 py-3 rounded-xl bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold shadow-sm transition">
                        Jelajahi Katalog
                    </a>
                    <a href="{{ route('products.index', ['type' => 'own']) }}"
                       class="px-6 py-3 rounded-xl bg-white hover:bg-purple-50 text-[#6D28D9] border border-purple-200 text-sm font-semibold transition">
                        Produk Sendiri
                    </a>
                </div>
            </div>

            <div class="hidden lg:block absolute -right-12 -bottom-12 w-72 h-72 rounded-full bg-[#A78BFA]/20 blur-2xl"></div>
            <div class="hidden lg:block absolute right-16 top-8 w-36 h-36 rounded-full bg-[#6D28D9]/10"></div>
        </div>
    </section>

    <!-- Kategori Populer -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#252238]">Kategori Populer</h2>
                <p class="text-sm text-[#6B7280] mt-0.5">Pilih kategori sesuai kebutuhan Anda</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-[#6D28D9] hover:underline">
                Semua Produk →
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4">
            @forelse ($categories as $category)
                <a href="{{ route('categories.show', $category) }}"
                   class="group rounded-2xl border border-[#E5E7EB] bg-white hover:border-[#6D28D9] hover:bg-[#F5F3FF]/60 p-4 transition">
                    <div class="w-10 h-10 rounded-xl bg-[#F5F3FF] text-[#6D28D9] flex items-center justify-center font-bold text-sm mb-3 group-hover:bg-[#6D28D9] group-hover:text-white transition">
                        {{ strtoupper(substr($category->name, 0, 2)) }}
                    </div>
                    <h3 class="text-sm font-semibold text-[#252238] truncate">{{ $category->name }}</h3>
                    <p class="text-xs text-[#6B7280] mt-0.5">{{ $category->products_count }} produk</p>
                </a>
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E5E7EB] p-8 text-center text-sm text-[#6B7280]">
                    Kategori belum tersedia.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Produk Pilihan -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#252238]">Produk Pilihan</h2>
                <p class="text-sm text-[#6B7280] mt-0.5">Kombinasi produk unggulan GAMA MART &amp; affiliate terpopuler</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-sm font-semibold text-[#6D28D9] hover:underline">
                Lihat Semua →
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse ($featuredProducts as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E5E7EB] p-10 text-center text-sm text-[#6B7280]">
                    Belum ada produk aktif untuk ditampilkan.
                </div>
            @endforelse
        </div>
    </section>

    <!-- Produk Terbaru -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-xl sm:text-2xl font-bold text-[#252238]">Produk Terbaru</h2>
                <p class="text-sm text-[#6B7280] mt-0.5">Baru ditambahkan ke katalog GAMA MART</p>
            </div>
            <a href="{{ route('products.index', ['sort' => 'latest']) }}" class="text-sm font-semibold text-[#6D28D9] hover:underline">
                Lainnya →
            </a>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-6">
            @forelse ($latestProducts as $product)
                <x-product-card :product="$product" />
            @empty
                <div class="col-span-full rounded-2xl border border-dashed border-[#E5E7EB] p-10 text-center text-sm text-[#6B7280]">
                    Belum ada produk terbaru.
                </div>
            @endforelse
        </div>
    </section>
@endsection
