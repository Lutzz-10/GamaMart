<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun — GAMA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F3FF] text-[#252238] flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-purple-100 p-8">
        <div class="text-center mb-6">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-[#6D28D9]">GAMA MART</a>
            <p class="text-sm text-gray-500 mt-1">Buat akun pelanggan baru</p>
        </div>

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" class="space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium mb-1">Nama Lengkap</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">
            </div>

            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium mb-1">Konfirmasi Password</label>
                <input id="password_confirmation" type="password" name="password_confirmation" required
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">
            </div>

            <button type="submit"
                    class="w-full bg-[#6D28D9] hover:bg-purple-800 text-white font-semibold py-2.5 rounded-lg transition">
                Daftar
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-[#6D28D9] font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
</body>
</html>
