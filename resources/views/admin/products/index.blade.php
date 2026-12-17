@extends('layouts.admin')

@section('title', 'Data Produk')
@section('page_title', 'Manajemen Produk')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-center gap-2">
            <label for="product-search" class="sr-only">Cari nama produk</label>
            <input id="product-search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
                   class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">

            <label for="product-type-filter" class="sr-only">Filter jenis produk</label>
            <select id="product-type-filter" name="type" class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] outline-none">
                <option value="">Semua Jenis</option>
                <option value="own" @selected(request('type') === 'own')>Produk Sendiri</option>
                <option value="affiliate" @selected(request('type') === 'affiliate')>Affiliate</option>
            </select>

            <label for="product-status-filter" class="sr-only">Filter status produk</label>
            <select id="product-status-filter" name="status" class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] outline-none">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>

            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-[#EDE9FE] text-[#4C1D95] text-sm font-semibold hover:bg-purple-200 transition-colors">
                Terapkan
            </button>
        </form>

        <a href="{{ route('admin.products.create') }}"
           class="min-h-[44px] inline-flex items-center justify-center px-4 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
            + Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Jenis</th>
                        <th class="px-4 py-3">Harga</th>
                        <th class="px-4 py-3">Stok / Toko</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($products as $product)
                        @php
                            $effectivePrice = $product->effectivePrice();
                            $hasActivePromotion = $effectivePrice < (float) $product->price;
                        @endphp
                        <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                                             width="40" height="40"
                                             class="w-10 h-10 rounded-lg object-cover border border-[#E2E8F0] shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-[#EDE9FE] flex items-center justify-center text-xs text-[#5B21B6] font-bold shrink-0">
                                            GM
                                        </div>
                                    @endif
                                    <span class="font-medium text-[#18181B]">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-[#475569]">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 text-xs rounded-md font-semibold {{ $product->isOwn() ? 'bg-[#EDE9FE] text-[#4C1D95]' : 'bg-amber-100 text-amber-900' }}">
                                    {{ $product->isOwn() ? 'Sendiri' : 'Affiliate' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($hasActivePromotion)
                                    <span class="block text-xs text-[#475569] line-through">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</span>
                                    <span class="font-semibold text-[#5B21B6]">Rp {{ number_format($effectivePrice, 0, ',', '.') }}</span>
                                @else
                                    <span class="font-medium text-[#18181B]">Rp {{ number_format($effectivePrice, 0, ',', '.') }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-[#475569]">{{ $product->isOwn() ? $product->stock.' unit' : ($product->affiliate_store ?? '-') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 text-xs rounded-md font-semibold {{ $product->isActive() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $product->isActive() ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.products.edit', $product) }}" class="min-h-[44px] inline-flex items-center px-2.5 text-[#5B21B6] hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="min-h-[44px] inline-flex items-center px-2.5 text-red-700 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-[#475569]">Belum ada produk yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
@endsection
