<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun | GAMA MART</title>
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
                <h1 class="text-xl font-bold text-[#18181B]">Daftar Akun Pelanggan</h1>
                <p class="text-sm text-[#475569] mt-1">Buat akun untuk berbelanja di GAMA MART.</p>
            </div>

            @if ($errors->any())
                <div role="alert" class="mb-4 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-900">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4" id="register-form">
                @csrf
                <div>
                    <label for="name" class="block text-sm font-medium text-[#18181B] mb-1.5">Nama Lengkap</label>
                    <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                           class="w-full min-h-[44px] rounded-lg border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6]">
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-[#18181B] mb-1.5">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                           class="w-full min-h-[44px] rounded-lg border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6]">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-[#18181B] mb-1.5">Password (minimal 8 karakter)</label>
                    <input id="password" type="password" name="password" required autocomplete="new-password"
                           class="w-full min-h-[44px] rounded-lg border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6]">
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-[#18181B] mb-1.5">Konfirmasi Password</label>
                    <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                           class="w-full min-h-[44px] rounded-lg border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6]">
                </div>

                <button type="submit" id="register-submit"
                        class="w-full min-h-[44px] bg-[#5B21B6] hover:bg-[#4C1D95] text-white font-semibold rounded-lg text-sm transition-colors">
                    Buat Akun
                </button>
            </form>

            <p class="text-center text-sm text-[#475569] mt-6 pt-5 border-t border-[#E2E8F0]">
                Sudah memiliki akun?
                <a href="{{ route('login') }}" class="text-[#5B21B6] font-semibold hover:underline">Masuk di sini</a>
            </p>
        </div>
    </main>

    <script>
        document.getElementById('register-form')?.addEventListener('submit', function () {
            const btn = document.getElementById('register-submit');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Memproses...';
            }
        });
    </script>
</body>
</html>
