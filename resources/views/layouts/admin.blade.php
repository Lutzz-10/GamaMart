<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | GAMA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FAFAFC] text-[#252238] antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Mobile Drawer Backdrop -->
        <div id="admin-drawer-backdrop"
             class="fixed inset-0 z-30 bg-[#252238]/40 hidden md:hidden"
             aria-hidden="true"></div>

        <!-- Sidebar (Desktop static + Mobile slide-over) -->
        <aside id="admin-sidebar"
               aria-label="Sidebar Admin"
               class="fixed inset-y-0 left-0 z-40 w-64 bg-white border-r border-[#252238]/10 flex flex-col transform -translate-x-full transition-transform duration-150 md:static md:translate-x-0 md:flex-shrink-0">
            <div class="h-16 flex items-center justify-between px-5 border-b border-[#252238]/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5">
                    <img src="{{ asset('logo.png') }}"
                         alt="Logo GAMA MART"
                         width="32"
                         height="32"
                         class="w-8 h-8 object-contain shrink-0">
                    <span class="flex items-baseline gap-1.5">
                        <span class="text-lg font-bold tracking-tight text-[#252238]">GAMA MART</span>
                        <span class="text-xs font-medium text-[#6D28D9]">Admin</span>
                    </span>
                </a>
                <button type="button"
                        id="admin-drawer-close"
                        aria-label="Tutup menu navigasi"
                        class="md:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-md text-[#252238] hover:bg-[#F5F3FF]">
                    <span aria-hidden="true" class="text-lg leading-none">&times;</span>
                </button>
            </div>

            <nav aria-label="Navigasi Admin" class="flex-1 px-3 py-4 space-y-1 text-sm overflow-y-auto">
                @php
                    $navItems = [
                        ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'pattern' => 'admin.dashboard'],
                        ['label' => 'Data Produk', 'route' => 'admin.products.index', 'pattern' => 'admin.products.*'],
                        ['label' => 'Kategori', 'route' => 'admin.categories.index', 'pattern' => 'admin.categories.*'],
                        ['label' => 'Pelanggan', 'route' => 'admin.customers.index', 'pattern' => 'admin.customers.*'],
                        ['label' => 'Affiliate & Klik', 'route' => 'admin.affiliate.index', 'pattern' => 'admin.affiliate.*'],
                        ['label' => 'Laporan Penjualan', 'route' => 'admin.reports.index', 'pattern' => 'admin.reports.*'],
                        ['label' => 'Profil Admin', 'route' => 'admin.profile.edit', 'pattern' => 'admin.profile.*'],
                    ];
                @endphp

                @foreach ($navItems as $item)
                    @php $isActive = request()->routeIs($item['pattern']); @endphp
                    <a href="{{ route($item['route']) }}"
                       @if ($isActive) aria-current="page" @endif
                       class="min-h-[44px] flex items-center px-3 rounded-md transition-colors {{ $isActive ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-[#F5F3FF]/60 font-medium' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach

                @if (Route::has('admin.orders.index'))
                    @php $isOrdersActive = request()->routeIs('admin.orders.*'); @endphp
                    <a href="{{ route('admin.orders.index') }}"
                       @if ($isOrdersActive) aria-current="page" @endif
                       class="min-h-[44px] flex items-center px-3 rounded-md transition-colors {{ $isOrdersActive ? 'bg-[#F5F3FF] text-[#6D28D9] font-semibold' : 'text-[#252238] hover:bg-[#F5F3FF]/60 font-medium' }}">
                        Pesanan
                    </a>
                @endif
            </nav>

            <div class="p-3 border-t border-[#252238]/10">
                <form method="POST" action="{{ route('logout') }}" data-loading-form>
                    @csrf
                    <button type="submit"
                            class="w-full min-h-[44px] px-3 rounded-md text-sm font-medium text-red-700 hover:bg-red-50 text-left transition-colors">
                        Keluar Akun
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="h-16 bg-white border-b border-[#252238]/10 flex items-center justify-between px-4 sm:px-6 gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            id="admin-drawer-open"
                            aria-label="Buka menu navigasi"
                            aria-controls="admin-sidebar"
                            aria-expanded="false"
                            class="md:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-md border border-[#252238]/15 text-[#252238] hover:bg-[#F5F3FF]">
                        <span aria-hidden="true" class="text-base font-semibold">&#9776;</span>
                    </button>
                    <h1 class="text-base sm:text-lg font-semibold text-[#252238] truncate">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-3 sm:gap-4 text-sm shrink-0">
                    <span class="hidden sm:inline text-gray-600">{{ auth()->user()->name }}</span>
                    <a href="{{ route('home') }}"
                       class="min-h-[44px] inline-flex items-center px-3 rounded-md border border-[#252238]/15 text-[#252238] hover:bg-[#F5F3FF] font-medium transition-colors">
                        Lihat Toko
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-6xl w-full">
                @if (session('success'))
                    <div role="status" class="mb-5 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-5 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-900">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-md bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-900">
                        <p class="font-semibold mb-1">Periksa kembali input Anda:</p>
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
        (function () {
            const sidebar = document.getElementById('admin-sidebar');
            const backdrop = document.getElementById('admin-drawer-backdrop');
            const openBtn = document.getElementById('admin-drawer-open');
            const closeBtn = document.getElementById('admin-drawer-close');

            function setDrawer(open) {
                if (!sidebar || !backdrop || !openBtn) {
                    return;
                }
                sidebar.classList.toggle('-translate-x-full', !open);
                backdrop.classList.toggle('hidden', !open);
                openBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
                if (open) {
                    closeBtn?.focus();
                } else {
                    openBtn.focus();
                }
            }

            openBtn?.addEventListener('click', () => setDrawer(true));
            closeBtn?.addEventListener('click', () => setDrawer(false));
            backdrop?.addEventListener('click', () => setDrawer(false));

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && backdrop && !backdrop.classList.contains('hidden')) {
                    setDrawer(false);
                }
            });

            document.querySelectorAll('form[data-loading-form]').forEach((form) => {
                form.addEventListener('submit', () => {
                    const submitBtn = form.querySelector('button[type="submit"]');
                    if (submitBtn && !submitBtn.disabled) {
                        submitBtn.disabled = true;
                        submitBtn.dataset.originalText = submitBtn.textContent;
                        submitBtn.textContent = 'Memproses...';
                    }
                });
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>
