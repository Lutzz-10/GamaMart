@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan Operasional')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4 mb-6">
        <!-- Focal Metric -->
        <section aria-label="Total Penjualan" class="bg-[#252238] text-white rounded-lg p-5 flex flex-col justify-between">
            <p class="text-xs font-medium text-purple-200 uppercase tracking-wider">Total Penjualan Aktif</p>
            <p class="text-2xl sm:text-3xl font-bold mt-2">Rp {{ number_format((float) $totalSales, 0, ',', '.') }}</p>
            <p class="text-xs text-purple-200 mt-3">Akumulasi pesanan non-batal dari database.</p>
        </section>

        <!-- Operational Counts Strip -->
        <section aria-label="Ringkasan Data" class="lg:col-span-2 bg-white rounded-lg border border-[#252238]/10 grid grid-cols-3 divide-x divide-[#252238]/10">
            <div class="p-4 sm:p-5 flex flex-col justify-between">
                <p class="text-xs font-medium text-gray-600">Produk</p>
                <p class="text-xl sm:text-2xl font-bold text-[#252238] mt-1">{{ number_format($totalProducts) }}</p>
                <a href="{{ route('admin.products.index') }}" class="mt-2 text-xs font-medium text-[#6D28D9] hover:underline">Kelola</a>
            </div>
            <div class="p-4 sm:p-5 flex flex-col justify-between">
                <p class="text-xs font-medium text-gray-600">Pesanan</p>
                <p class="text-xl sm:text-2xl font-bold text-[#252238] mt-1">{{ number_format($totalOrders) }}</p>
                <a href="{{ route('admin.reports.index') }}" class="mt-2 text-xs font-medium text-[#6D28D9] hover:underline">Laporan</a>
            </div>
            <div class="p-4 sm:p-5 flex flex-col justify-between">
                <p class="text-xs font-medium text-gray-600">Pelanggan</p>
                <p class="text-xl sm:text-2xl font-bold text-[#252238] mt-1">{{ number_format($totalCustomers) }}</p>
                <a href="{{ route('admin.customers.index') }}" class="mt-2 text-xs font-medium text-[#6D28D9] hover:underline">Daftar</a>
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-white rounded-lg border border-[#252238]/10 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-[#252238]">Pesanan Terbaru</h2>
                @if (Route::has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-medium text-[#6D28D9] hover:underline">Lihat Semua</a>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-600 border-b border-[#252238]/10">
                        <tr>
                            <th class="py-2 pr-3">No. Pesanan</th>
                            <th class="py-2 pr-3">Pelanggan</th>
                            <th class="py-2 pr-3">Total</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#252238]/10">
                        @forelse ($recentOrders as $order)
                            <tr>
                                <td class="py-2.5 pr-3 font-medium">{{ $order->order_number }}</td>
                                <td class="py-2.5 pr-3">{{ $order->user?->name ?? '-' }}</td>
                                <td class="py-2.5 pr-3">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                <td class="py-2.5">
                                    <span class="px-2 py-0.5 text-xs rounded bg-[#F5F3FF] text-[#252238] font-medium">{{ $order->status }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-6 text-center text-gray-500">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white rounded-lg border border-[#252238]/10 p-5">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-sm font-semibold text-[#252238]">Produk Affiliate ({{ number_format($totalAffiliateClicks) }} Klik)</h2>
                <a href="{{ route('admin.affiliate.index') }}" class="text-xs font-medium text-[#6D28D9] hover:underline">Detail Klik</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="text-xs text-gray-600 border-b border-[#252238]/10">
                        <tr>
                            <th class="py-2 pr-3">Produk</th>
                            <th class="py-2 pr-3">Marketplace</th>
                            <th class="py-2 text-right">Klik</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#252238]/10">
                        @forelse ($topAffiliateProducts as $item)
                            <tr>
                                <td class="py-2.5 pr-3 font-medium">{{ $item->name }}</td>
                                <td class="py-2.5 pr-3 text-gray-600">{{ $item->affiliate_store ?? '-' }}</td>
                                <td class="py-2.5 text-right font-semibold text-[#6D28D9]">{{ number_format($item->affiliate_clicks_count) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="py-6 text-center text-gray-500">Belum ada produk affiliate.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
