@extends('layouts.app')

@section('title', 'Riwayat Pesanan — GAMA MART')

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Navigasi Akun -->
            <aside class="bg-white rounded-2xl border border-[#E5E7EB] p-4 h-fit space-y-1 text-sm font-medium">
                <a href="{{ route('account.profile') }}"
                   class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('account.profile') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-gray-50' }}">
                    Profil Saya
                </a>
                <a href="{{ route('account.orders.index') }}"
                   class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('account.orders.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-gray-50' }}">
                    Riwayat Pesanan
                </a>
            </aside>

            <!-- Daftar Pesanan -->
            <div class="md:col-span-3 space-y-4">
                <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6">
                    <h1 class="text-xl font-bold text-[#252238]">Riwayat Pesanan Saya</h1>
                    <p class="text-sm text-[#6B7280] mt-0.5">Pantau status verifikasi dan pengiriman pesanan Anda.</p>
                </div>

                @forelse ($orders as $order)
                    <div class="bg-white rounded-2xl border border-[#E5E7EB] p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:border-[#A78BFA] transition">
                        <div class="space-y-1">
                            <div class="flex flex-wrap items-center gap-2.5">
                                <span class="font-bold text-[#252238]">{{ $order->order_number }}</span>
                                <x-order-status-badge :status="$order->status" />
                            </div>
                            <p class="text-xs text-[#6B7280]">
                                {{ $order->created_at?->format('d M Y, H:i') }} · {{ $order->details_count }} item · {{ $order->payment_method }}
                            </p>
                        </div>

                        <div class="flex items-center justify-between sm:justify-end gap-4">
                            <div class="text-left sm:text-right">
                                <span class="text-xs text-[#6B7280] block">Total</span>
                                <span class="text-base font-bold text-[#6D28D9]">
                                    Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}
                                </span>
                            </div>

                            <a href="{{ route('account.orders.show', $order) }}"
                               class="px-4 py-2 rounded-xl bg-[#F5F3FF] text-[#6D28D9] hover:bg-[#6D28D9] hover:text-white text-xs font-semibold transition">
                                Detail
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="bg-white rounded-2xl border border-dashed border-[#E5E7EB] p-10 text-center">
                        <p class="text-sm font-semibold text-[#252238]">Anda belum memiliki pesanan.</p>
                        <a href="{{ route('products.index', ['type' => 'own']) }}"
                           class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-[#6D28D9] text-white text-xs font-semibold hover:bg-purple-800 transition">
                            Mulai Belanja
                        </a>
                    </div>
                @endforelse

                <div>
                    {{ $orders->links() }}
                </div>
            </div>
        </div>
    </section>
@endsection
