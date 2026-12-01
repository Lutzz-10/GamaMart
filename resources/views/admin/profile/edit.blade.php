@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page_title', 'Profil Admin')

@section('content')
    <div class="max-w-xl bg-white rounded-lg border border-[#252238]/10 p-6">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4" data-loading-form>
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium text-[#252238] mb-1.5">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full min-h-[44px] rounded-md border border-[#252238]/20 px-3.5 text-sm focus:border-[#6D28D9]">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium text-[#252238] mb-1.5">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full min-h-[44px] rounded-md border border-[#252238]/20 px-3.5 text-sm focus:border-[#6D28D9]">
            </div>

            <div class="border-t border-[#252238]/10 pt-4">
                <label for="password" class="block text-sm font-medium text-[#252238] mb-1.5">Password Baru (opsional)</label>
                <input id="password" type="password" name="password"
                       class="w-full min-h-[44px] rounded-md border border-[#252238]/20 px-3.5 text-sm focus:border-[#6D28D9]">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-[#252238] mb-1.5">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="w-full min-h-[44px] rounded-md border border-[#252238]/20 px-3.5 text-sm focus:border-[#6D28D9]">
            </div>

            <button type="submit"
                    class="min-h-[44px] px-5 rounded-md bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition-colors">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
