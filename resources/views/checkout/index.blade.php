@extends('layouts.app')

@section('title', 'Checkout | GAMA MART')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="mb-6">
            <a href="{{ route('cart.index') }}" class="text-xs font-semibold text-[#6D28D9] hover:underline">
                ← Kembali ke Keranjang
            </a>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#252238] mt-1">Checkout Pesanan</h1>
            <p class="text-sm text-[#6B7280] mt-0.5">Lengkapi alamat pengiriman dan unggah bukti transfer manual Anda</p>
        </div>

        <form method="POST" action="{{ route('checkout.store') }}" enctype="multipart/form-data"
              class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            @csrf

            <!-- Form Pengiriman & Pembayaran -->
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6">
                    <h2 class="text-base font-bold text-[#252238] mb-4">1. Alamat Pengiriman</h2>
                    <div>
                        <label for="address" class="block text-sm font-medium text-[#252238] mb-1.5">
                            Alamat Lengkap Penerima <span class="text-red-500">*</span>
                        </label>
                        <textarea id="address"
                                  name="address"
                                  rows="4"
                                  required
                                  placeholder="Contoh: Jl. Merdeka No. 12, RT 02/RW 05, Kec. Coblong, Kota Bandung, Jawa Barat 40132 (No. HP: 0812xxxx)"
                                  class="w-full rounded-xl border border-[#E5E7EB] px-4 py-3 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6">
                    <h2 class="text-base font-bold text-[#252238] mb-4">2. Metode Transfer Manual</h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 mb-5">
                        @foreach ($paymentMethods as $key => $method)
                            <label class="relative flex items-start gap-3 p-4 rounded-xl border border-[#E5E7EB] hover:border-[#A78BFA] cursor-pointer has-[:checked]:border-[#6D28D9] has-[:checked]:bg-[#F5F3FF]/60 transition">
                                <input type="radio"
                                       name="payment_method"
                                       value="{{ $key }}"
                                       @checked(old('payment_method', array_key_first($paymentMethods)) === $key)
                                       class="mt-1 text-[#6D28D9] focus:ring-[#6D28D9]">
                                <div class="text-sm">
                                    <p class="font-semibold text-[#252238]">{{ $method['label'] }}</p>
                                    <p class="text-xs font-mono text-[#6D28D9] mt-0.5">{{ $method['account_number'] }}</p>
                                    <p class="text-xs text-[#6B7280]">a.n. {{ $method['account_name'] }}</p>
                                </div>
                            </label>
                        @endforeach
                    </div>

                    <div>
                        <label for="payment_proof" class="block text-sm font-medium text-[#252238] mb-1.5">
                            Unggah Bukti Pembayaran (JPG, PNG, atau PDF, maks. 2MB) <span class="text-red-500">*</span>
                        </label>
                        <input id="payment_proof"
                               type="file"
                               name="payment_proof"
                               accept=".jpg,.jpeg,.png,.pdf"
                               required
                               class="w-full rounded-xl border border-[#E5E7EB] bg-[#F5F3FF]/40 px-4 py-2.5 text-sm file:mr-4 file:py-1.5 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#6D28D9] file:text-white hover:file:bg-purple-800">
                        @error('payment_proof')
                            <p class="text-xs text-red-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Ringkasan Pesanan -->
            <div class="lg:col-span-1">
                <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6 sticky top-24">
                    <h2 class="text-base font-bold text-[#252238] mb-4">Ringkasan Pesanan</h2>

                    <div class="divide-y divide-[#E5E7EB] max-h-80 overflow-y-auto mb-4">
                        @foreach ($cartItems as $item)
                            <div class="py-3 flex items-start justify-between gap-3 text-sm">
                                <div class="min-w-0">
                                    <p class="font-medium text-[#252238] truncate">{{ $item->product->name }}</p>
                                    <p class="text-xs text-[#6B7280]">
                                        {{ $item->quantity }} &times; Rp {{ number_format((float) $item->product->price, 0, ',', '.') }}
                                    </p>
                                </div>
                                <span class="font-semibold text-[#252238] shrink-0">
                                    Rp {{ number_format((float) $item->product->price * $item->quantity, 0, ',', '.') }}
                                </span>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-t border-[#E5E7EB] pt-4 mb-6 flex items-center justify-between">
                        <span class="text-sm font-bold text-[#252238]">Total Pembayaran</span>
                        <span class="text-xl font-bold text-[#6D28D9]">
                            Rp {{ number_format($totalPrice, 0, ',', '.') }}
                        </span>
                    </div>

                    <button type="submit"
                            class="w-full py-3.5 rounded-xl bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition shadow-sm">
                        Buat Pesanan
                    </button>
                </div>
            </div>
        </form>
    </section>
@endsection
