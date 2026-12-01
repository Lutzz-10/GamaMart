@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-purple-100 p-5">
            <p class="text-xs font-medium text-gray-500 uppercase">Total Produk</p>
            <p class="text-2xl font-bold text-[#252238] mt-1">{{ number_format($totalProducts) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-purple-100 p-5">
            <p class="text-xs font-medium text-gray-500 uppercase">Total Pesanan</p>
            <p class="text-2xl font-bold text-[#252238] mt-1">{{ number_format($totalOrders) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-purple-100 p-5">
            <p class="text-xs font-medium text-gray-500 uppercase">Pelanggan</p>
            <p class="text-2xl font-bold text-[#252238] mt-1">{{ number_format($totalCustomers) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-purple-100 p-5">
            <p class="text-xs font-medium text-gray-500 uppercase">Total Penjualan</p>
            <p class="text-2xl font-bold text-[#6D28D9] mt-1">Rp {{ number_format((float) $totalSales, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl border border-purple-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-[#252238]">Pesanan Terbaru</h2>
                @if (Route::has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-[#6D28D9] hover:underline">Lihat Semua</a>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 border-b border-gray-100">
                        <tr>
                            <th class="py-2">No. Pesanan</th>
                            <th class="py-2">Pelanggan</th>
                            <th class="py-2">Total</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="py-2.5 font-medium">{{ $order->order_number }}</td>
                                <td class="py-2.5">{{ $order->user?->name ?? '-' }}</td>
                                <td class="py-2.5">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                <td class="py-2.5">
                                    <span class="px-2 py-0.5 text-xs rounded-full bg-[#F5F3FF] text-[#6D28D9]">{{ $order->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-400">Belum ada pesanan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="bg-white rounded-xl border border-purple-100 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="font-semibold text-[#252238]">Top Produk Affiliate ({{ number_format($totalAffiliateClicks) }} Klik)</h2>
                <a href="{{ route('admin.affiliate.index') }}" class="text-xs font-medium text-[#6D28D9] hover:underline">Detail Statistik</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-500 border-b border-gray-100">
                        <tr>
                            <th class="py-2">Produk</th>
                            <th class="py-2">Marketplace</th>
                            <th class="py-2 text-right">Klik</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($topAffiliateProducts as $item)
                            <tr>
                                <td class="py-2.5 font-medium">{{ $item->name }}</td>
                                <td class="py-2.5 text-gray-600">{{ $item->affiliate_store ?? '-' }}</td>
                                <td class="py-2.5 text-right font-semibold text-[#6D28D9]">{{ number_format($item->affiliate_clicks_count) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-gray-400">Belum ada produk affiliate.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
