<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun | GAMA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] text-[#18181B] antialiased flex flex-col">
    <header class="bg-white border-b border-[#E2E8F0]">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-lg font-bold tracking-tight text-[#18181B]">
                <img src="{{ asset('logo.png') }}"
                     alt="Logo GAMA MART"
                     width="32"
                     height="32"
                     class="w-8 h-8 object-contain shrink-0">
                <span>GAMA <span class="text-[#5B21B6]">MART</span></span>
            </a>
            <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center px-3 rounded-md text-sm font-medium text-[#18181B] hover:bg-[#EDE9FE]">
                Kembali ke Katalog
            </a>
        </div>
    </header>

    <main class="flex-1 flex items-center justify-center p-4 sm:p-6">
        <div class="w-full max-w-md bg-white rounded-2xl border border-[#E2E8F0] p-6 sm:p-8 shadow-sm">
            <div class="mb-6">
                <h1 class="text-xl font-bold text-[#18181B]">Masuk ke GAMA MART</h1>
                <p class="text-sm text-[#475569] mt-1">Masuk dengan email terdaftar atau akun Google Anda.</p>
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
                    <label for="email" class="block text-sm font-medium text-[#18181B] mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email"
                           class="w-full min-h-[44px] rounded-lg border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6]">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-[#18181B] mb-1.5">Password</label>
                    <input id="password" type="password" name="password" required autocomplete="current-password"
                           class="w-full min-h-[44px] rounded-lg border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6]">
                </div>

                <div class="flex items-center justify-between text-sm">
                    <label for="remember" class="min-h-[44px] inline-flex items-center gap-2 text-[#475569]">
                        <input id="remember" type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-[#5B21B6]">
                        <span>Ingat sesi saya</span>
                    </label>
                    <a href="{{ route('password.request') }}" class="min-h-[44px] inline-flex items-center text-sm font-semibold text-[#5B21B6] hover:underline">
                        Lupa password?
                    </a>
                </div>

                <button type="submit" id="login-submit"
                        class="w-full min-h-[44px] bg-[#5B21B6] hover:bg-[#4C1D95] text-white font-semibold rounded-lg text-sm transition-colors">
                    Masuk
                </button>
            </form>

            <div class="relative my-5 flex items-center" aria-hidden="true">
                <div class="flex-grow border-t border-[#E2E8F0]"></div>
                <span class="mx-3 shrink-0 text-xs font-medium uppercase tracking-wide text-[#64748B]">atau</span>
                <div class="flex-grow border-t border-[#E2E8F0]"></div>
            </div>

            <a href="{{ route('auth.google.redirect') }}"
               id="google-login-button"
               class="w-full min-h-[44px] inline-flex items-center justify-center gap-2.5 rounded-lg border border-[#CBD5E1] bg-white px-4 text-sm font-semibold text-[#18181B] hover:bg-[#F8FAFC] active:bg-[#F1F5F9] transition-colors">
                <svg width="18" height="18" viewBox="0 0 24 24" aria-hidden="true" class="shrink-0">
                    <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/>
                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.37 24 12 24Z"/>
                    <path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/>
                    <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.37 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/>
                </svg>
                <span>Masuk dengan Google</span>
            </a>

            <p class="text-center text-sm text-[#475569] mt-6 pt-5 border-t border-[#E2E8F0]">
                Belum memiliki akun?
                <a href="{{ route('register') }}" class="text-[#5B21B6] font-semibold hover:underline">Daftar pelanggan</a>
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
