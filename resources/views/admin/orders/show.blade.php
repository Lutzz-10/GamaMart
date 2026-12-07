@extends('layouts.admin')

@section('title', 'Detail Pesanan '.$order->order_number)
@section('page_title', 'Detail & Verifikasi Pesanan')

@section('content')
    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#5B21B6] hover:underline">
                ← Kembali ke Daftar Pesanan
            </a>
            <h2 class="text-xl font-bold text-[#18181B] mt-1">{{ $order->order_number }}</h2>
            <p class="text-xs text-[#475569]">Tanggal transaksi: {{ $order->created_at?->format('d M Y, H:i') }}</p>
        </div>

        <x-order-status-badge :status="$order->status" class="text-sm px-3.5 py-1" />
    </div>

    @if ($order->isPending() && $order->confirmationDeadline())
        <div class="mb-4 rounded-xl bg-amber-50 border border-amber-300 px-4 py-3 text-xs sm:text-sm text-amber-900">
            Pesanan ini wajib dikonfirmasi sebelum <strong>{{ $order->confirmationDeadline()->format('d M Y, H:i') }}</strong> (batas 24 jam). Jika melewati batas waktu tersebut, sistem akan membatalkan pesanan secara otomatis.
        </div>
    @elseif ($order->status === \App\Models\Order::STATUS_CANCELLED && $order->cancellation_reason)
        <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs sm:text-sm text-red-900">
            <strong>Alasan Pembatalan:</strong> {{ $order->cancellation_reason }}
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Detail Item Pesanan -->
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5">
                <h3 class="font-semibold text-[#18181B] mb-4">Rincian Produk Pesanan</h3>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                            <tr>
                                <th class="px-4 py-2.5">Produk</th>
                                <th class="px-4 py-2.5">Harga Satuan</th>
                                <th class="px-4 py-2.5 text-center">Qty</th>
                                <th class="px-4 py-2.5 text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#E2E8F0]">
                            @foreach ($order->details as $detail)
                                <tr>
                                    <td class="px-4 py-3 font-medium text-[#18181B]">
                                        {{ $detail->product_name }}
                                        @if ($detail->size)
                                            <span class="ml-1.5 px-2 py-0.5 rounded-md text-[11px] font-semibold bg-[#EDE9FE] text-[#4C1D95]">Ukuran: {{ $detail->size }}</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-[#475569]">Rp {{ number_format((float) $detail->price, 0, ',', '.') }}</td>
                                    <td class="px-4 py-3 text-center">{{ $detail->quantity }}</td>
                                    <td class="px-4 py-3 text-right font-semibold">Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr class="border-t border-[#E2E8F0]">
                                <td colspan="3" class="px-4 py-3 font-bold text-[#18181B]">Total Pembayaran</td>
                                <td class="px-4 py-3 text-right text-lg font-bold text-[#5B21B6]">
                                    Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5 text-sm space-y-3">
                <h3 class="font-semibold text-[#18181B]">Informasi Pelanggan &amp; Pengiriman</h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <p class="text-xs text-[#475569]">Pelanggan</p>
                        <p class="font-medium text-[#18181B]">{{ $order->user?->name ?? '-' }}</p>
                        <p class="text-xs text-[#475569]">{{ $order->user?->email ?? '-' }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-[#475569]">Metode Pembayaran</p>
                        <p class="font-medium text-[#18181B]">{{ $order->payment_method }}</p>
                    </div>
                </div>
                <div>
                    <p class="text-xs text-[#475569]">Alamat Pengiriman</p>
                    <p class="font-medium text-[#18181B] whitespace-pre-line mt-0.5">{{ $order->address }}</p>
                </div>
            </div>
        </div>

        <!-- Verifikasi Pembayaran & Ubah Status -->
        <div class="space-y-6">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5">
                <h3 class="font-semibold text-[#18181B] mb-3">Bukti Pembayaran</h3>
                @if ($order->payment_proof)
                    @php
                        $isPdf = str_ends_with(strtolower($order->payment_proof), '.pdf');
                    @endphp
                    @if ($isPdf)
                        <a href="{{ asset('storage/'.$order->payment_proof) }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="inline-flex items-center px-4 py-2 rounded-xl bg-[#EDE9FE] text-[#4C1D95] text-sm font-semibold hover:bg-purple-200">
                            Buka Bukti PDF ↗
                        </a>
                    @else
                        <a href="{{ asset('storage/'.$order->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="block">
                            <img src="{{ asset('storage/'.$order->payment_proof) }}"
                                 alt="Bukti Transfer {{ $order->order_number }}"
                                 class="w-full rounded-xl border border-[#E2E8F0] object-cover max-h-72">
                        </a>
                        <p class="text-xs text-[#475569] mt-2">Klik gambar untuk melihat ukuran penuh.</p>
                    @endif
                @else
                    <p class="text-sm text-[#475569]">Pelanggan belum mengunggah bukti pembayaran.</p>
                @endif
            </div>

            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-5">
                <h3 class="font-semibold text-[#18181B] mb-3">Ubah Status Pesanan</h3>
                <form method="POST" action="{{ route('admin.orders.updateStatus', $order) }}" class="space-y-3">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="status" class="block text-xs font-medium text-[#475569] mb-1">Status Terbaru</label>
                        <select id="status"
                                name="status"
                                class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm bg-white focus:border-[#5B21B6] outline-none">
                            @foreach ($statuses as $status)
                                <option value="{{ $status }}" @selected($order->status === $status)>{{ $status }}</option>
                            @endforeach
                        </select>
                    </div>

                    <p class="text-xs text-[#475569]">
                        Mengubah status menjadi <strong>Dibatalkan</strong> akan otomatis mengembalikan stok produk ke katalog.
                    </p>

                    <button type="submit"
                            class="w-full min-h-[44px] py-2.5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition">
                        Simpan Status
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
