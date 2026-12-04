@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page_title', 'Laporan Penjualan Produk Sendiri')

@section('content')
    <p class="mb-4 text-sm text-[#475569]">
        Periode laporan:
        <span class="font-semibold text-[#18181B]">{{ $months[$month] }} {{ $year }}</span>
    </p>

    <form method="GET" action="{{ route('admin.reports.index') }}" class="bg-white rounded-2xl border border-[#E2E8F0] p-4 mb-6 flex flex-wrap items-end gap-3">
        <div>
            <label for="month" class="block text-xs font-medium text-[#475569] mb-1">Bulan</label>
            <select id="month" name="month" required
                    class="min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 text-sm focus:border-[#5B21B6] outline-none">
                @foreach ($months as $monthNumber => $monthName)
                    <option value="{{ $monthNumber }}" @selected($month === $monthNumber)>{{ $monthName }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="year" class="block text-xs font-medium text-[#475569] mb-1">Tahun</label>
            <input id="year" type="number" name="year" min="1900" max="9999" value="{{ $year }}" required
                   class="min-h-[44px] w-28 rounded-xl border border-[#CBD5E1] px-3 text-sm focus:border-[#5B21B6] outline-none">
        </div>
        <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-[#5B21B6] text-white text-sm font-semibold hover:bg-[#4C1D95] transition-colors">
            Terapkan Filter
        </button>
        <a href="{{ route('admin.reports.index') }}" class="min-h-[44px] inline-flex items-center px-4 rounded-xl border border-[#CBD5E1] text-sm text-[#18181B] hover:bg-[#EDE9FE]/50">
            Reset
        </a>
        <a href="{{ route('admin.reports.export', request()->query()) }}"
           class="min-h-[44px] inline-flex items-center px-4 rounded-xl border border-[#5B21B6] text-sm font-semibold text-[#5B21B6] hover:bg-[#EDE9FE]/50 transition-colors">
            Export .xlsx
        </a>
    </form>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] grid grid-cols-1 md:grid-cols-3 divide-y md:divide-y-0 md:divide-x divide-[#E2E8F0] mb-6">
        <div class="p-5">
            <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Total Pendapatan</p>
            <p class="text-2xl font-bold text-[#5B21B6] mt-1">Rp {{ number_format((float) $totalRevenue, 0, ',', '.') }}</p>
        </div>
        <div class="p-5">
            <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Transaksi Aktif</p>
            <p class="text-2xl font-bold text-[#18181B] mt-1">{{ number_format($totalTransactions) }}</p>
        </div>
        <div class="p-5">
            <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Pesanan Selesai</p>
            <p class="text-2xl font-bold text-emerald-700 mt-1">{{ number_format($completedTransactions) }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-4 py-3">No. Pesanan</th>
                        <th class="px-4 py-3">Pelanggan</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                            <td class="px-4 py-3 font-medium text-[#18181B]">{{ $order->order_number }}</td>
                            <td class="px-4 py-3 text-[#475569]">{{ $order->user?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-[#475569]">{{ $order->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-4 py-3">
                                <x-order-status-badge :status="$order->status" />
                            </td>
                            <td class="px-4 py-3 text-right font-semibold text-[#18181B]">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-[#475569]">Belum ada transaksi pada periode ini.</td>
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
