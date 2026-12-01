@extends('layouts.admin')

@section('title', 'Data Produk')
@section('page_title', 'Manajemen Produk')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama produk..."
                   class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#6D28D9] outline-none">
            <select name="type" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#6D28D9] outline-none">
                <option value="">Semua Jenis</option>
                <option value="own" @selected(request('type') === 'own')>Produk Sendiri</option>
                <option value="affiliate" @selected(request('type') === 'affiliate')>Affiliate</option>
            </select>
            <select name="status" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#6D28D9] outline-none">
                <option value="">Semua Status</option>
                <option value="active" @selected(request('status') === 'active')>Aktif</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Nonaktif</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-[#F5F3FF] text-[#6D28D9] text-sm font-semibold hover:bg-purple-100">
                Filter
            </button>
        </form>

        <a href="{{ route('admin.products.create') }}"
           class="px-4 py-2 rounded-lg bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold text-center transition">
            + Tambah Produk
        </a>
    </div>

    <div class="bg-white rounded-xl border border-purple-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase">
                    <tr>
                        <th class="px-5 py-3">Produk</th>
                        <th class="px-5 py-3">Kategori</th>
                        <th class="px-5 py-3">Jenis</th>
                        <th class="px-5 py-3">Harga</th>
                        <th class="px-5 py-3">Stok / Marketplace</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($products as $product)
                        <tr>
                            <td class="px-5 py-3">
                                <div class="flex items-center gap-3">
                                    @if ($product->image)
                                        <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}"
                                             class="w-10 h-10 rounded-lg object-cover border border-purple-100">
                                    @else
                                        <div class="w-10 h-10 rounded-lg bg-[#F5F3FF] flex items-center justify-center text-xs text-[#6D28D9] font-semibold">
                                            GM
                                        </div>
                                    @endif
                                    <span class="font-medium">{{ $product->name }}</span>
                                </div>
                            </td>
                            <td class="px-5 py-3 text-gray-600">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-5 py-3">
                                @if ($product->isOwn())
                                    <span class="px-2 py-0.5 text-xs rounded-full bg-purple-100 text-[#6D28D9] font-medium">Sendiri</span>
                                @else
                                    <span class="px-2 py-0.5 text-xs rounded-full bg-amber-100 text-amber-800 font-medium">Affiliate</span>
                                @endif
                            </td>
                            <td class="px-5 py-3">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                {{ $product->isOwn() ? $product->stock.' unit' : ($product->affiliate_store ?? '-') }}
                            </td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 text-xs rounded-full {{ $product->isActive() ? 'bg-emerald-100 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                    {{ $product->isActive() ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="{{ route('admin.products.edit', $product) }}" class="text-[#6D28D9] hover:underline font-medium">Edit</a>
                                <form action="{{ route('admin.products.destroy', $product) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-400">Belum ada produk.</td>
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
