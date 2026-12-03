@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page_title', 'Profil Admin')

@section('content')
    <div class="max-w-xl bg-white rounded-2xl border border-[#E2E8F0] p-6">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4" data-loading-form>
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-[#18181B] mb-1.5">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-[#18181B] mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
            </div>

            <div class="border-t border-[#E2E8F0] pt-4">
                <label for="password" class="block text-sm font-medium text-[#18181B] mb-1.5">Password Baru (opsional)</label>
                <input id="password" type="password" name="password"
                       class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-[#18181B] mb-1.5">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
            </div>

            <button type="submit"
                    class="min-h-[44px] px-5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
