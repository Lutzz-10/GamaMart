<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun | GAMA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#FAFAFC] text-[#252238] antialiased flex flex-col">
    <header class="bg-white border-b border-[#252238]/10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-lg font-bold tracking-tight text-[#252238]">
                <img src="{{ asset('logo.png') }}"
                     alt="Logo GAMA MART"
                     width="32"
                     height="32"
                     class="w-8 h-8 object-contain shrink-0">
                <span>GAMA <span class="text-[#6D28D9]">MART</span></span>
            </a>
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center px-3 rounded-md text-sm font-medium text-[#252238] hover:bg-[#F5F3FF]">
                Kembali ke Katalog
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-md bg-white rounded-lg border border-[#252238]/10 p-6 sm:p-8">
            <div class="mb-6">
                <h1 class="text-xl font-bold text-[#252238]">Masuk ke GAMA MART</h1>
                <p class="text-sm text-gray-600 mt-1">Gunakan email dan password yang terdaftar.</p>
            </div>

            @if (session('success'))
                <div role="status" class="mb-4 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-900">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-4" id="login-form">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-medium text-[#252238] mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           class="w-full min-h-[44px] rounded-md border border-[#252238]/20 px-3.5 text-sm focus:border-[#6D28D9]">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-[#252238] mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="w-full min-h-[44px] rounded-md border border-[#252238]/20 px-3.5 text-sm focus:border-[#6D28D9]">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label for="remember" class="min-h-[44px] inline-flex items-center gap-2 text-gray-700">
                        <input id="remember" type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#6D28D9]">
                        <span>Ingat sesi saya</span>
                    </label>
                </div>

                <button type="submit" id="login-submit"
                        class="w-full min-h-[44px] bg-[#6D28D9] hover:bg-purple-800 text-white font-semibold rounded-md text-sm transition-colors">
                    Masuk
                </button>
            </form>

            <p class="text-center text-sm text-gray-600 mt-6 pt-5 border-t border-[#252238]/10">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="text-[#6D28D9] font-semibold hover:underline">Daftar pelanggan</a>
            </p>
        </div>
    </main>

    <script>
        document.getElementById('login-form')?.addEventListener('submit', function () {
            const btn = document.getElementById('login-submit');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Memproses...';
            }
        });
    </script>
</body>
</html>
