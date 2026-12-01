@extends('layouts.admin')

@section('title', 'Detail Pesanan '.$order->order_number)
@section('page_title', 'Detail & Verifikasi Pesanan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#6D28D9] hover:underline">
                ← Kembali ke Daftar Pesanan
            </a>
            <h2 class="text-xl font-bold text-[#252238] mt-1">{{ $order->order_number }}</h2>
            <p class="text-xs text-gray-500">Tanggal transaksi: {{ $order->created_at?->format('d M Y, H:i') }}</p>
        </div>

        <x-order-status-badge :status="$order->status" class="text-sm px-3.5 py-1" />
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Detail Item Pesanan -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-xl border border-purple-100 p-5">
                <h3 class="font-semibold text-[#252238] mb-4">Rincian Produk Pesanan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase">
                            <tr>
                                <th class="px-4 py-2.5">Produk</th>
                                <th class="px-4 py-2.5">Harga Satuan</th>
                                <th class="px-4 py-2.5 text-center">Qty</th>
                                <th class="px-4 py-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($order->details as $detail)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-[#252238]">{{ $detail->product_name }}</td>
                                    <td class="px-4 py-3 text-gray-600">Rp {{ number_format((float) $detail->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-center">{{ $detail->quantity }}</td>
                                    <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-purple-100">
                                <td colspan="3" class="px-4 py-3 font-bold text-[#252238]">Total Pembayaran</td>
                                <td class="px-4 py-3 text-right text-lg font-bold text-[#6D28D9]">
                                    Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-xl border border-purple-100 p-5 text-sm space-y-3">
                <h3 class="font-semibold text-[#252238]">Informasi Pelanggan &amp; Pengiriman</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-gray-500">Pelanggan</p>
                        <p class="font-medium text-[#252238]">{{ $order->user?->name ?? '-' }}</p>
                        <p class="text-xs text-gray-500">{{ $order->user?->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500">Metode Pembayaran</p>
                        <p class="font-medium text-[#252238]">{{ $order->payment_method }}</p>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-gray-500">Alamat Pengiriman</p>
                    <p class="font-medium text-[#252238] whitespace-pre-line mt-0.5">{{ $order->address }}</p>
                </div>
            </div>
        </div>

        <!-- Verifikasi Pembayaran & Ubah Status -->
        <div class="space-y-6">
            <div class="bg-white rounded-xl border border-purple-100 p-5">
                <h3 class="font-semibold text-[#252238] mb-3">Bukti Pembayaran</h3>
                @if ($order->payment_proof)
                    @php
                        $isPdf = str_ends_with(strtolower($order->payment_proof), '.pdf');
                    @endphp
                    @if ($isPdf)
                        <a href="{{ asset('storage/'.$order->payment_proof) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center px-4 py-2 rounded-lg bg-[#F5F3FF] text-[#6D28D9] text-sm font-semibold hover:bg-purple-100">
                            Buka Bukti PDF ↗
                        </a>
                    @else
                        <a href="{{ asset('storage/'.$order->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="block">
                            <img src="{{ asset('storage/'.$order->payment_proof) }}"
                                 alt="Bukti Transfer {{ $order->order_number }}"
                                 class="w-full rounded-lg border border-purple-100 object-cover max-h-72">
                        </a>
                        <p class="text-xs text-gray-500 mt-2">Klik gambar untuk melihat ukuran penuh.</p>
                    @endif
                @else
                    <p class="text-sm text-gray-500">Pelanggan belum mengunggah bukti pembayaran.</p>
                @endif
            </div>

            <div class="bg-white rounded-xl border border-purple-100 p-5">
                <h3 class="font-semibold text-[#252238] mb-3">Ubah Status Pesanan</h3>
                <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="block text-xs font-medium text-gray-600 mb-1">Status Terbaru</label>
                        <select id="status"
                                name="status"
                                class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-[#6D28D9] outline-none">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                    <p class="text-xs text-gray-500">
                        Mengubah status menjadi <strong>Dibatalkan</strong> akan otomatis mengembalikan stok produk ke katalog.
                    </p>

                    <button type="submit"
                            class="w-full py-2.5 rounded-lg bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition">
                        Simpan Status
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
