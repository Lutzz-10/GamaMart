<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — GAMA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F5F3FF] text-[#252238] flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-purple-100 p-8">
        <div class="text-center mb-6">
            <a href="{{ url('/') }}" class="text-2xl font-bold text-[#6D28D9]">GAMA MART</a>
            <p class="text-sm text-gray-500 mt-1">Masuk ke akun Anda</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf
            <div>
                <label for="email" class="block text-sm font-medium mb-1">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium mb-1">Password</label>
                <input id="password" type="password" name="password" required
                       class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">
            </div>

            <div class="flex items-center justify-between text-sm">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="rounded border-gray-300 text-[#6D28D9]">
                    <span>Ingat saya</span>
                </label>
            </div>

            <button type="submit"
                    class="w-full bg-[#6D28D9] hover:bg-purple-800 text-white font-semibold py-2.5 rounded-lg transition">
                Masuk
            </button>
        </form>

        <p class="text-center text-sm text-gray-600 mt-6">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-[#6D28D9] font-semibold hover:underline">Daftar sekarang</a>
        </p>
    </div>
</body>
</html>
