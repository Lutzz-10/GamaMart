@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('page_title', 'Manajemen Pesanan')

@section('content')
    @if (($autoCancelledCount ?? 0) > 0)
        <div role="status" class="mb-4 rounded-xl bg-amber-50 border border-amber-300 px-4 py-3 text-sm text-amber-900">
            <strong>{{ $autoCancelledCount }}</strong> pesanan dibatalkan otomatis oleh sistem karena belum dikonfirmasi lebih dari 24 jam. Stok produk telah dikembalikan.
        </div>
    @endif

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari no. pesanan / pelanggan..."
                   class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">

            <select name="status" class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] outline-none">
                <option value="">Semua Status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>

            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-[#EDE9FE] text-[#4C1D95] text-sm font-semibold hover:bg-purple-200 transition-colors">
                Filter
            </button>

            @if (request()->filled('search') || request()->filled('status'))
                <a href="{{ route('admin.orders.index') }}" class="min-h-[44px] inline-flex items-center px-3.5 rounded-xl border border-[#CBD5E1] text-sm text-[#475569] hover:bg-slate-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-5 py-3">No. Pesanan</th>
                        <th class="px-5 py-3">Pelanggan</th>
                        <th class="px-5 py-3">Tanggal</th>
                        <th class="px-5 py-3">Item</th>
                        <th class="px-5 py-3">Total</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($orders as $order)
                        <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                            <td class="px-5 py-3 font-semibold text-[#18181B]">{{ $order->order_number }}</td>
                            <td class="px-5 py-3">
                                <div class="font-medium text-[#18181B]">{{ $order->user?->name ?? '-' }}</div>
                                <div class="text-xs text-[#475569]">{{ $order->user?->email ?? '' }}</div>
                            </td>
                            <td class="px-5 py-3 text-[#475569]">{{ $order->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-5 py-3 text-[#475569]">{{ $order->details_count }} item</td>
                            <td class="px-5 py-3 font-semibold text-[#18181B]">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <x-order-status-badge :status="$order->status" />
                                @if ($order->isPending() && $order->confirmationDeadline())
                                    <div class="text-[11px] text-amber-800 mt-1">
                                        Batas: {{ $order->confirmationDeadline()->format('d M H:i') }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="min-h-[36px] inline-flex items-center px-3 py-1.5 rounded-lg bg-[#EDE9FE] text-[#4C1D95] hover:bg-[#5B21B6] hover:text-white text-xs font-semibold transition">
                                    Verifikasi / Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-[#475569]">Belum ada pesanan masuk.</td>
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
