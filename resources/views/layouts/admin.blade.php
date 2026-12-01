<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') — GAMA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F5F3FF] text-[#252238] antialiased">
    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside class="w-64 bg-white border-r border-purple-100 flex-shrink-0 hidden md:flex flex-col">
            <div class="h-16 flex items-center px-6 border-b border-purple-100">
                <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold tracking-tight text-[#6D28D9]">
                    GAMA MART <span class="text-xs font-medium text-[#A78BFA] block">Admin Panel</span>
                </a>
            </div>

            <nav class="flex-1 px-4 py-6 space-y-1 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-purple-50' }}">
                    Dashboard
                </a>
                <a href="{{ route('admin.products.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-purple-50' }}">
                    Data Produk
                </a>
                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-purple-50' }}">
                    Kategori
                </a>
                @if (Route::has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}"
                       class="flex items-center px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-purple-50' }}">
                        Pesanan
                    </a>
                @endif
                <a href="{{ route('admin.customers.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.customers.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-purple-50' }}">
                    Pelanggan
                </a>
                <a href="{{ route('admin.affiliate.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.affiliate.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-purple-50' }}">
                    Affiliate & Klik
                </a>
                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.reports.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-purple-50' }}">
                    Laporan Penjualan
                </a>
                <a href="{{ route('admin.profile.edit') }}"
                   class="flex items-center px-3 py-2.5 rounded-lg {{ request()->routeIs('admin.profile.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-purple-50' }}">
                    Profil Admin
                </a>
            </nav>

            <div class="p-4 border-t border-purple-100">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50 rounded-lg text-left transition">
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-purple-100 flex items-center justify-between px-4 sm:px-6">
                <div class="flex items-center gap-3">
                    <button type="button"
                            id="admin-mobile-toggle"
                            aria-label="Menu Admin"
                            class="md:hidden p-2 rounded-lg text-[#252238] hover:bg-[#F5F3FF] hover:text-[#6D28D9]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-lg font-semibold text-[#252238]">@yield('page_title', 'Dashboard')</h1>
                </div>
                <div class="flex items-center gap-4 text-sm">
                    <span class="hidden sm:inline text-gray-600">{{ auth()->user()->name }}</span>
                    <a href="{{ url('/') }}" class="text-[#6D28D9] hover:underline font-medium">Lihat Toko</a>
                </div>
            </header>

            <!-- Mobile Sidebar Drawer -->
            <div id="admin-mobile-nav" class="hidden md:hidden bg-white border-b border-purple-100 px-4 py-3 space-y-1 text-sm font-medium">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238]' }}">Dashboard</a>
                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.products.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238]' }}">Data Produk</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.categories.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238]' }}">Kategori</a>
                @if (Route::has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.orders.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238]' }}">Pesanan</a>
                @endif
                <a href="{{ route('admin.customers.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.customers.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238]' }}">Pelanggan</a>
                <a href="{{ route('admin.affiliate.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.affiliate.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238]' }}">Affiliate & Klik</a>
                <a href="{{ route('admin.reports.index') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.reports.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238]' }}">Laporan Penjualan</a>
                <a href="{{ route('admin.profile.edit') }}" class="block px-3 py-2 rounded-lg {{ request()->routeIs('admin.profile.*') ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238]' }}">Profil Admin</a>
            </div>

            <main class="flex-1 p-6">
                @if (session('success'))
                    <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        document.getElementById('admin-mobile-toggle')?.addEventListener('click', function () {
            document.getElementById('admin-mobile-nav')?.classList.toggle('hidden');
        });
    </script>
    @stack('scripts')
</body>
</html>
