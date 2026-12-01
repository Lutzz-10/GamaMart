@extends('layouts.admin')

@section('title', 'Statistik Affiliate')
@section('page_title', 'Affiliate & Statistik Klik')

@section('content')
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <p class="text-sm text-gray-600">
            Total klik tercatat: <strong class="text-[#6D28D9]">{{ number_format($totalClicks) }}</strong>
        </p>
        <a href="{{ route('admin.products.create') }}"
           class="min-h-[44px] inline-flex items-center text-sm font-semibold text-[#6D28D9] hover:underline">
            + Tambah Produk Affiliate
        </a>
    </div>

    <div class="bg-white rounded-lg border border-[#252238]/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase border-b border-[#252238]/10">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Marketplace</th>
                        <th class="px-4 py-3">Tautan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Total Klik</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#252238]/10">
                    @forelse ($affiliateProducts as $product)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $product->affiliate_store ?? '-' }}</td>
                            <td class="px-4 py-3 max-w-xs truncate">
                                <a href="{{ $product->affiliate_url }}" target="_blank" rel="noopener noreferrer" class="text-[#6D28D9] hover:underline">
                                    {{ $product->affiliate_url }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 text-xs rounded font-medium {{ $product->isActive() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-gray-100 text-gray-700' }}">
                                    {{ $product->isActive() ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-[#6D28D9]">{{ number_format($product->affiliate_clicks_count) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada produk affiliate.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $affiliateProducts->links() }}
    </div>
@endsection
