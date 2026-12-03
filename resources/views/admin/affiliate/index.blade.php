@extends('layouts.admin')

@section('title', 'Statistik Affiliate')
@section('page_title', 'Affiliate & Statistik Klik')

@section('content')
    <div class="mb-4 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
        <p class="text-sm text-[#475569]">
            Total klik tercatat: <strong class="text-[#5B21B6]">{{ number_format($totalClicks) }}</strong>
        </p>
        <a href="{{ route('admin.products.create') }}"
           class="min-h-[44px] inline-flex items-center px-4 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
            + Tambah Produk Affiliate
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Marketplace</th>
                        <th class="px-4 py-3">Tautan</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Total Klik</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($affiliateProducts as $product)
                        <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                            <td class="px-4 py-3 font-medium text-[#18181B]">{{ $product->name }}</td>
                            <td class="px-4 py-3 text-[#475569]">{{ $product->category?->name ?? '-' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 rounded-md text-xs font-semibold bg-amber-100 text-amber-900">
                                    {{ $product->affiliate_store ?? '-' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 max-w-xs truncate">
                                <a href="{{ $product->affiliate_url }}" target="_blank" rel="noopener noreferrer" class="text-[#5B21B6] hover:underline">
                                    {{ $product->affiliate_url }}
                                </a>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 text-xs rounded-md font-semibold {{ $product->isActive() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $product->isActive() ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right font-bold text-[#5B21B6]">{{ number_format($product->affiliate_clicks_count) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-[#475569]">Belum ada produk affiliate.</td>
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
