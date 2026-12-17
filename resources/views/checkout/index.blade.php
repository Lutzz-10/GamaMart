@extends('layouts.app')

@section('title', 'Checkout | GAMA MART')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="mb-6">
            <a href="{{ route('cart.index') }}" class="text-xs font-semibold text-[#5B21B6] hover:underline">
                ← Kembali ke Keranjang
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#18181B] mt-1">Checkout Pesanan</h1>
            <p class="text-sm text-[#475569] mt-0.5">Lengkapi alamat pengiriman dan unggah bukti transfer manual Anda</p>
        </div>

        <form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data"
              class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf
            @foreach ($selectedCartIds ?? [] as $selectedId)
                <input type="hidden" name="selected[]" value="{{ $selectedId }}">
            @endforeach

            <!-- Form Pengiriman & Pembayaran -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6">
                    <h2 class="text-base font-bold text-[#18181B] mb-4">1. Alamat Pengiriman</h2>
                    <div>
                        <label for="address" class="block text-sm font-medium text-[#18181B] mb-1.5">
                            Alamat Lengkap Penerima <span class="text-red-500">*</span>
                        </label>
                        <textarea id="address"
                                  name="address"
                                  rows="4"
                                  required
                                  placeholder="Contoh: Jl. Merdeka No. 12, RT 02/RW 05, Kec. Coblong, Kota Bandung, Jawa Barat 40132 (No. HP: 0812xxxx)"
                                  class="w-full rounded-xl border border-[#CBD5E1] px-4 py-3 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6">
                    <h2 class="text-base font-bold text-[#18181B] mb-4">2. Metode Transfer Manual</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                        @foreach ($paymentMethods as $key => $method)
                            <label class="relative flex items-start gap-3 p-4 rounded-xl border border-[#E2E8F0] hover:border-[#5B21B6]/50 cursor-pointer has-[:checked]:border-[#5B21B6] has-[:checked]:bg-[#EDE9FE]/50 transition">
                                <input type="radio"
                                       name="payment_method"
                                       value="{{ $key }}"
                                       @checked(old('payment_method', array_key_first($paymentMethods)) === $key)
                                       class="mt-1 text-[#5B21B6] focus:ring-[#5B21B6]">
                                <div class="text-sm">
                                    <p class="font-semibold text-[#18181B]">{{ $method['label'] }}</p>
                                    <p class="text-xs font-mono text-[#5B21B6] mt-0.5">{{ $method['account_number'] }}</p>
                                    <p class="text-xs text-[#475569]">a.n. {{ $method['account_name'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div>
                        <label for="payment_proof" class="block text-sm font-medium text-[#18181B] mb-1.5">
                            Unggah Bukti Pembayaran (JPG, PNG, atau PDF, maks. 2MB) <span class="text-red-500">*</span>
                        </label>
                        <input id="payment_proof"
                               type="file"
                               name="payment_proof"
                               accept=".jpg,.jpeg,.png,.pdf"
                               required
                               class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-4 py-2.5 text-sm file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#5B21B6] file:text-white hover:file:bg-[#4C1D95]">
                        @error('payment_proof')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Ringkasan Pesanan -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-[#E2E8F0] p-6 sticky top-24">
                    <h2 class="text-base font-bold text-[#18181B] mb-4">Ringkasan Pesanan</h2>

                    <div class="divide-y divide-[#E2E8F0] max-h-80 overflow-y-auto mb-4">
                        @foreach ($cartItems as $item)
                            @php
                                $unitPrice = $item->product->effectivePrice();
                                $hasActivePromotion = $unitPrice < (float) $item->product->price;
                            @endphp
                            <div class="py-3 flex items-start justify-between gap-3 text-sm">
                                <div class="min-w-0">
                                    <p class="font-medium text-[#18181B] truncate">{{ $item->product->name }}</p>
                                    <p class="text-xs text-[#475569]">
                                        @if ($item->size)
                                            <span class="font-semibold text-[#5B21B6]">Ukuran {{ $item->size }}</span> ·
                                        @endif
                                        @if ($hasActivePromotion)
                                            <span class="line-through">Rp {{ number_format((float) $item->product->price, 0, ',', '.') }}</span>
                                            <span aria-label="Harga promo">{{ $item->quantity }} &times; Rp {{ number_format($unitPrice, 0, ',', '.') }}</span>
                                        @else
                                            {{ $item->quantity }} &times; Rp {{ number_format($unitPrice, 0, ',', '.') }}
                                        @endif
                                    </p>
                                </div>
                                <span class="font-semibold text-[#18181B] shrink-0">
                                    Rp {{ number_format($unitPrice * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-[#E2E8F0] pt-4 mb-6 flex items-center justify-between">
                        <span class="text-sm font-bold text-[#18181B]">Total Pembayaran</span>
                        <span class="text-xl font-bold text-[#5B21B6]">
                            Rp {{ number_format($totalPrice, 0, ',', '.') }}
                        </span>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition shadow-sm">
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </form>
    </section>
@endsection
