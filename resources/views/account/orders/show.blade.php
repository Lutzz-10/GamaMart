@extends('layouts.app')

@section('title', 'Detail Pesanan '.$order->order_number.' — GAMA MART')

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
            <div>
                <a href="{{ route('account.orders.index') }}" class="text-xs font-semibold text-[#6D28D9] hover:underline">
                    ← Kembali ke Riwayat Pesanan
                </a>
                <h1 class="text-2xl font-bold text-[#252238] mt-1">Pesanan {{ $order->order_number }}</h1>
                <p class="text-xs text-[#6B7280] mt-0.5">Dibuat pada {{ $order->created_at?->format('d M Y, H:i') }}</p>
            </div>

            <x-order-status-badge :status="$order->status" class="text-sm px-3.5 py-1" />
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Snapshot Item Pesanan -->
            <div class="lg:col-span-2 bg-white rounded-2xl border border-[#E5E7EB] p-6">
                <h2 class="text-base font-bold text-[#252238] mb-4">Daftar Produk</h2>

                <div class="divide-y divide-[#E5E7EB]">
                    @foreach ($order->details as $detail)
                        <div class="py-4 flex items-center justify-between gap-4">
                            <div class="min-w-0">
                                <p class="font-semibold text-[#252238]">{{ $detail->product_name }}</p>
                                <p class="text-xs text-[#6B7280] mt-0.5">
                                    Harga satuan: Rp {{ number_format((float) $detail->price, 0, ',', '.') }} &times; {{ $detail->quantity }}
                                </p>
                            </div>
                            <p class="font-bold text-[#252238] shrink-0">
                                Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                            </p>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-[#E5E7EB] mt-2 pt-4 flex items-center justify-between">
                    <span class="text-sm font-bold text-[#252238]">Total Pembayaran</span>
                    <span class="text-xl font-bold text-[#6D28D9]">
                        Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                    </span>
                </div>
            </div>

            <!-- Info Pengiriman & Bukti Bayar -->
            <div class="space-y-5">
                <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6 text-sm space-y-3">
                    <h2 class="text-base font-bold text-[#252238]">Informasi Pengiriman &amp; Pembayaran</h2>

                    <div>
                        <p class="text-xs text-[#6B7280]">Alamat Pengiriman</p>
                        <p class="font-medium text-[#252238] mt-0.5 whitespace-pre-line">{{ $order->address }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-[#6B7280]">Metode Pembayaran</p>
                        <p class="font-semibold text-[#252238] mt-0.5">{{ $order->payment_method }}</p>
                    </div>

                    <div>
                        <p class="text-xs text-[#6B7280] mb-1.5">Bukti Pembayaran</p>
                        @if ($order->payment_proof)
                            @php
                                $isPdf = str_ends_with(strtolower($order->payment_proof), '.pdf');
                            @endphp
                            @if ($isPdf)
                                <a href="{{ asset('storage/'.$order->payment_proof) }}"
                                   target="_blank"
                                   rel="noopener noreferrer"
                                   class="inline-flex items-center px-3.5 py-2 rounded-xl bg-[#F5F3FF] text-[#6D28D9] text-xs font-semibold hover:bg-purple-100">
                                    Lihat Dokumen PDF ↗
                                </a>
                            @else
                                <a href="{{ asset('storage/'.$order->payment_proof) }}" target="_blank" rel="noopener noreferrer" class="block">
                                    <img src="{{ asset('storage/'.$order->payment_proof) }}"
                                         alt="Bukti Pembayaran {{ $order->order_number }}"
                                         class="w-full rounded-xl border border-[#E5E7EB] object-cover max-h-56">
                                </a>
                            @endif
                        @else
                            <p class="text-xs text-[#6B7280]">Tidak ada bukti pembayaran.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
