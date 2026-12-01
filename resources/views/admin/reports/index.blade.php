@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan Produk Sendiri')

@section('content')
    <form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white rounded-lg border border-[#252238]/10 p-4 mb-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="start_date" class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
            <input id="start_date" type="date" name="start_date" value="{{ request('start_date') }}"
                   class="min-h-[44px] rounded-md border border-[#252238]/20 px-3 text-sm focus:border-[#6D28D9]">
        </div>
        <div>
            <label for="end_date" class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
            <input id="end_date" type="date" name="end_date" value="{{ request('end_date') }}"
                   class="min-h-[44px] rounded-md border border-[#252238]/20 px-3 text-sm focus:border-[#6D28D9]">
        </div>
        <button type="submit" class="min-h-[44px] px-4 rounded-md bg-[#6D28D9] text-white text-sm font-semibold hover:bg-purple-800 transition-colors">
            Terapkan Filter
        </button>
        <a href="{{ route('admin.reports.index') }}" class="min-h-[44px] inline-flex items-center px-4 rounded-md border border-[#252238]/20 text-sm text-[#252238] hover:bg-[#F5F3FF]">
            Reset
        </a>
    </form>

    <div class="bg-white rounded-lg border border-[#252238]/10 grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[#252238]/10 mb-6">
        <div class="p-5">
            <p class="text-xs font-medium text-gray-600 uppercase">Total Pendapatan</p>
            <p class="text-2xl font-bold text-[#6D28D9] mt-1">Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="p-5">
            <p class="text-xs font-medium text-gray-600 uppercase">Transaksi Aktif</p>
            <p class="text-2xl font-bold text-[#252238] mt-1">{{ number_format($totalTransactions) }}</p>
        </div>
        <div class="p-5">
            <p class="text-xs font-medium text-gray-600 uppercase">Pesanan Selesai</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ number_format($completedTransactions) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-lg border border-[#252238]/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase border-b border-[#252238]/10">
                    <tr>
                        <th class="px-4 py-3">No. Pesanan</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#252238]/10">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $order->order_number }}</td>
                            <td class="px-4 py-3">{{ $order->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $order->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-0.5 text-xs rounded bg-[#F5F3FF] text-[#252238] font-medium">{{ $order->status }}</span>
                            </td>
                            <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">Belum ada transaksi pada periode ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $orders->links() }}
    </div>
@endsection
