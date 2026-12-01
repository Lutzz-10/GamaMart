@extends('layouts.admin')

@section('title', 'Data Produk')
@section('page_title', 'Manajemen Produk')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-center gap-2">
            <label for="product-search" class="sr-only">Cari nama produk</label>
            <input id="product-search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
                   class="min-h-[44px] rounded-md border border-[#252238]/20 bg-white px-3 text-sm focus:border-[#6D28D9]">

            <label for="product-type-filter" class="sr-only">Filter jenis produk</label>
            <select id="product-type-filter" name="type" class="min-h-[44px] rounded-md border border-[#252238]/20 bg-white px-3 text-sm focus:border-[#6D28D9]">
                <option value="">Semua Jenis</option>
                <option value="own" @selected(request('type') === 'own')>Produk Sendiri</option>
                <option value="affiliate" @selected(request('type') === 'affiliate')>Affiliate</option>
            </select>

            <label for="product-status-filter" class="sr-only">Filter status produk</label>
            <select id="product-status-filter" name="status" class="min-h-[44px] rounded-md border border-[#252238]/20 bg-white px-3 text-sm focus:border-[#6D28D9]">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>

            <button type="submit" class="min-h-[44px] px-4 rounded-md bg-[#F5F3FF] text-[#6D28D9] text-sm font-semibold hover:bg-purple-100">
                Terapkan
            </button>
        </form>

        <a href="{{ route('admin.products.create') }}"
           class="min-h-[44px] inline-flex items-center justify-center px-4 rounded-md bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition-colors">
            + Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-lg border border-[#252238]/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase border-b border-[#252238]/10">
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
                <tbody class="divide-y divide-[#252238]/10">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                                             width="40" height="40"
                                             class="w-10 h-10 rounded-md object-cover border border-[#252238]/10 shrink-0">
                                    @else
                                        <div class="w-10 h-10 rounded-md bg-[#F5F3FF] flex items-center justify-center text-xs text-[#6D28D9] font-semibold shrink-0">
                                            GM
                                        </div>
                                    @endif
                                    <span class="font-medium">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-gray-600">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 text-xs rounded font-medium {{ $product->isOwn() ? 'bg-[#F5F3FF] text-[#6D28D9]' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                    {{ $product->isOwn() ? 'Sendiri' : 'Affiliate' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td class="px-4 py-3">{{ $product->isOwn() ? $product->stock.' unit' : ($product->affiliate_store ?? '-') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 text-xs rounded font-medium {{ $product->isActive() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $product->isActive() ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.products.edit', $product) }}" class="min-h-[44px] inline-flex items-center px-2.5 text-[#6D28D9] hover:underline font-medium">Edit</a>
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
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">Belum ada produk yang cocok.</td>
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
