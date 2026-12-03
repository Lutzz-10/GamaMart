@extends('layouts.app')

@section('title', 'Profil Saya | GAMA MART')

@section('content')
    <section class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
            <!-- Navigasi Akun -->
            <aside class="bg-white rounded-2xl border border-[#E2E8F0] p-4 h-fit space-y-1 text-sm font-medium">
                <a href="{{ route('account.profile') }}"
                   class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('account.profile') ? 'bg-[#EDE9FE] text-[#4C1D95] font-semibold' : 'text-[#18181B] hover:bg-slate-50' }}">
                    Profil Saya
                </a>
                <a href="{{ route('account.orders.index') }}"
                   class="block px-3.5 py-2.5 rounded-xl {{ request()->routeIs('account.orders.*') ? 'bg-[#EDE9FE] text-[#4C1D95] font-semibold' : 'text-[#18181B] hover:bg-slate-50' }}">
                    Riwayat Pesanan
                </a>
            </aside>

            <!-- Form Edit Profil -->
            <div class="md:col-span-3 bg-white rounded-2xl border border-[#E2E8F0] p-6">
                <h1 class="text-xl font-bold text-[#18181B] mb-1">Profil Pelanggan</h1>
                <p class="text-sm text-[#475569] mb-6">Perbarui informasi akun dan kata sandi Anda.</p>

                <form method="POST" action="{{ route('account.profile.update') }}" class="space-y-4 max-w-lg">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="name" class="block text-sm font-medium text-[#18181B] mb-1">Nama Lengkap</label>
                        <input id="name"
                               type="text"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               required
                               class="w-full rounded-xl border border-[#CBD5E1] px-3.5 py-2.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-[#18181B] mb-1">Email</label>
                        <input id="email"
                               type="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               class="w-full rounded-xl border border-[#CBD5E1] px-3.5 py-2.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
                    </div>

                    <div class="pt-3 border-t border-[#E2E8F0]">
                        <p class="text-xs font-semibold text-[#475569] uppercase mb-3">Ubah Password (Opsional)</p>

                        <div class="space-y-4">
                            <div>
                                <label for="password" class="block text-sm font-medium text-[#18181B] mb-1">Password Baru</label>
                                <input id="password"
                                       type="password"
                                       name="password"
                                       placeholder="Kosongkan jika tidak ingin mengganti"
                                       class="w-full rounded-xl border border-[#CBD5E1] px-3.5 py-2.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-sm font-medium text-[#18181B] mb-1">Konfirmasi Password Baru</label>
                                <input id="password_confirmation"
                                       type="password"
                                       name="password_confirmation"
                                       class="w-full rounded-xl border border-[#CBD5E1] px-3.5 py-2.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
                            </div>
                        </div>
                    </div>

                    <div class="pt-2">
                        <button type="submit"
                                class="px-6 py-2.5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection
