@extends('layouts.admin')

@section('title', 'Manajemen Pesanan')
@section('page_title', 'Manajemen Pesanan')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
        <form method="GET" action="{{ route('admin.orders.index') }}" class="flex flex-wrap items-center gap-2">
            <input type="text"
                   name="search"
                   value="{{ request('search') }}"
                   placeholder="Cari no. pesanan / pelanggan..."
                   class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#6D28D9] outline-none">

            <select name="status" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:border-[#6D28D9] outline-none">
                <option value="">Semua Status</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>

            <button type="submit" class="px-4 py-2 rounded-lg bg-[#F5F3FF] text-[#6D28D9] text-sm font-semibold hover:bg-purple-100">
                Filter
            </button>

            @if (request()->filled('search') || request()->filled('status'))
                <a href="{{ route('admin.orders.index') }}" class="px-3 py-2 rounded-lg border border-gray-300 text-sm text-gray-600 hover:bg-gray-50">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="bg-white rounded-xl border border-purple-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase">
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
                <tbody class="divide-y divide-gray-100">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="px-5 py-3 font-semibold text-[#252238]">{{ $order->order_number }}</td>
                            <td class="px-5 py-3">
                                <div class="font-medium">{{ $order->user?->name ?? '-' }}</div>
                                <div class="text-xs text-gray-500">{{ $order->user?->email ?? '' }}</div>
                            </td>
                            <td class="px-5 py-3 text-gray-600">{{ $order->created_at?->format('d M Y H:i') }}</td>
                            <td class="px-5 py-3 text-gray-600">{{ $order->details_count }} item</td>
                            <td class="px-5 py-3 font-semibold">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                            <td class="px-5 py-3">
                                <x-order-status-badge :status="$order->status" />
                            </td>
                            <td class="px-5 py-3 text-right">
                                <a href="{{ route('admin.orders.show', $order) }}"
                                   class="inline-flex items-center px-3 py-1.5 rounded-lg bg-[#F5F3FF] text-[#6D28D9] hover:bg-[#6D28D9] hover:text-white text-xs font-semibold transition">
                                    Verifikasi / Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-5 py-8 text-center text-gray-400">Belum ada pesanan masuk.</td>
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
