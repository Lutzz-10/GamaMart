@extends('layouts.app')

@section('title', ($activeCategory ? $activeCategory->name.' — ' : '').'Katalog Produk — GAMA MART')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Header Katalog -->
        <div class="rounded-2xl bg-[#F5F3FF] border border-purple-100 p-6 mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-[#252238]">
                {{ $activeCategory ? $activeCategory->name : 'Katalog Produk' }}
            </h1>
            <p class="text-sm text-[#6B7280] mt-1">
                {{ $activeCategory?->description ?: 'Temukan produk sendiri GAMA MART dan rekomendasi produk affiliate terbaik.' }}
            </p>
        </div>

        <div class="flex flex-col lg:flex-row gap-6">
            <!-- Sidebar Filter -->
            <aside class="w-full lg:w-64 shrink-0 space-y-5">
                <div class="bg-white rounded-2xl border border-[#E5E7EB] p-5">
                    <h2 class="text-sm font-bold text-[#252238] uppercase tracking-wider mb-3">Kategori</h2>
                    <ul class="space-y-1 text-sm">
                        <li>
                            <a href="{{ route('products.index', array_filter(['type' => $selectedType, 'search' => $search, 'sort' => $sort])) }}"
                               class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ $categorySlug === '' ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-gray-50' }}">
                                <span>Semua Kategori</span>
                            </a>
                        </li>
                        @foreach ($categories as $category)
                            <li>
                                <a href="{{ route('categories.show', array_merge(['category' => $category], array_filter(['type' => $selectedType, 'search' => $search, 'sort' => $sort]))) }}"
                                   class="flex items-center justify-between px-3 py-2 rounded-xl transition {{ $categorySlug === $category->slug ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-gray-50' }}">
                                    <span class="truncate">{{ $category->name }}</span>
                                    <span class="text-xs text-[#6B7280]">{{ $category->products_count }}</span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </aside>

            <!-- Konten Utama Katalog -->
            <div class="flex-1 min-w-0">
                <form method="GET"
                      action="{{ $activeCategory ? route('categories.show', $activeCategory) : route('products.index') }}"
                      class="bg-white rounded-2xl border border-[#E5E7EB] p-4 mb-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
                    @if (! $activeCategory && $categorySlug !== '')
                        <input type="hidden" name="category" value="{{ $categorySlug }}">
                    @endif

                    <input type="search"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari kata kunci..."
                           class="rounded-xl border border-[#E5E7EB] px-3.5 py-2 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">

                    <select name="type"
                            class="rounded-xl border border-[#E5E7EB] px-3.5 py-2 text-sm bg-white focus:border-[#6D28D9] outline-none">
                        <option value="">Semua Jenis Produk</option>
                        <option value="own" @selected($selectedType === 'own')>Produk Sendiri</option>
                        <option value="affiliate" @selected($selectedType === 'affiliate')>Produk Affiliate</option>
                    </select>

                    <select name="sort"
                            class="rounded-xl border border-[#E5E7EB] px-3.5 py-2 text-sm bg-white focus:border-[#6D28D9] outline-none">
                        <option value="latest" @selected($sort === '' || $sort === 'latest')>Urutkan: Terbaru</option>
                        <option value="price_asc" @selected($sort === 'price_asc')>Harga: Termurah</option>
                        <option value="price_desc" @selected($sort === 'price_desc')>Harga: Termahal</option>
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="flex-1 px-4 py-2 rounded-xl bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition">
                            Terapkan
                        </button>
                        <a href="{{ $activeCategory ? route('categories.show', $activeCategory) : route('products.index') }}"
                           class="px-3.5 py-2 rounded-xl border border-[#E5E7EB] text-sm text-[#6B7280] hover:bg-gray-50 transition">
                            Reset
                        </a>
                    </div>
                </form>

                <!-- Info Jumlah -->
                <div class="flex items-center justify-between text-xs text-[#6B7280] mb-4">
                    <p>Menampilkan <span class="font-semibold text-[#252238]">{{ $products->count() }}</span> dari <span class="font-semibold text-[#252238]">{{ $products->total() }}</span> produk</p>
                </div>

                <!-- Grid Produk -->
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
                    @forelse ($products as $product)
                        <x-product-card :product="$product" />
                    @empty
                        <div class="col-span-full bg-white rounded-2xl border border-dashed border-[#E5E7EB] p-12 text-center">
                            <p class="text-base font-semibold text-[#252238]">Produk tidak ditemukan</p>
                            <p class="text-sm text-[#6B7280] mt-1">Coba ubah kata kunci pencarian atau filter kategori lainnya.</p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection
