@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan Produk Sendiri')

@section('content')
    <form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white rounded-xl border border-purple-100 p-4 mb-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="start_date" class="block text-xs font-medium text-gray-600 mb-1">Dari Tanggal</label>
            <input id="start_date" type="date" name="start_date" value="{{ request('start_date') }}"
                   class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#6D28D9] outline-none">
        </div>
        <div>
            <label for="end_date" class="block text-xs font-medium text-gray-600 mb-1">Sampai Tanggal</label>
            <input id="end_date" type="date" name="end_date" value="{{ request('end_date') }}"
                   class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#6D28D9] outline-none">
        </div>
        <button type="submit" class="px-4 py-2 rounded-lg bg-[#6D28D9] text-white text-sm font-semibold hover:bg-purple-800 transition">
            Terapkan
        </button>
        <a href="{{ route('admin.reports.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 text-sm text-gray-700 hover:bg-gray-50">
            Reset
        </a>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl border border-purple-100 p-5">
            <p class="text-xs font-medium text-gray-500 uppercase">Total Pendapatan</p>
            <p class="text-2xl font-bold text-[#6D28D9] mt-1">Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="bg-white rounded-xl border border-purple-100 p-5">
            <p class="text-xs font-medium text-gray-500 uppercase">Transaksi Aktif</p>
            <p class="text-2xl font-bold text-[#252238] mt-1">{{ number_format($totalTransactions) }}</p>
        </div>
        <div class="bg-white rounded-xl border border-purple-100 p-5">
            <p class="text-xs font-medium text-gray-500 uppercase">Pesanan Selesai</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ number_format($completedTransactions) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-xl border border-purple-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase">
                    <tr>
                        <th class="px-5 py-3">No. Pesanan</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $order->order_number }}</td>
                            <td class="px-5 py-3">{{ $order->user?->name ?? '-' }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $order->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-5 py-3">
                                <span class="px-2 py-0.5 text-xs rounded-full bg-[#F5F3FF] text-[#6D28D9]">{{ $order->status }}</span>
                            </td>
                            <td class="px-5 py-3 text-right font-semibold">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-8 text-center text-gray-400">Belum ada data transaksi pada periode ini.</td>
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
