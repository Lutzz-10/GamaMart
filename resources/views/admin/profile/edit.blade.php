@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page_title', 'Profil Admin')

@section('content')
    <div class="max-w-xl bg-white rounded-xl border border-purple-100 p-6">
        <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-4">
            @csrf
            @method('PUT')

            <div>
                <label for="name" class="block text-sm font-medium mb-1">Nama</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] outline-none">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] outline-none">
            </div>

            <div class="border-t border-gray-100 pt-4">
                <label for="password" class="block text-sm font-medium mb-1">Password Baru (opsional)</label>
                <input id="password" type="password" name="password"
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1">Konfirmasi Password Baru</label>
                <input id="password_confirmation" type="password" name="password_confirmation"
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] outline-none">
            </div>

            <button type="submit"
                    class="px-5 py-2.5 rounded-lg bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition">
                Simpan Perubahan
            </button>
        </form>
    </div>
@endsection
