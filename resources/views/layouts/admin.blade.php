<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') | GAMA MART</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F8FAFC] text-[#18181B] antialiased">
    <div class="min-h-screen flex flex-col md:flex-row">
        <!-- Mobile Drawer Backdrop -->
        <div id="admin-drawer-backdrop"
             class="fixed inset-0 z-30 bg-[#1E1035]/60 backdrop-blur-xs hidden md:hidden"
             aria-hidden="true"></div>

        <!-- Sidebar (Desktop fixed + Mobile slide-over) -->
        <aside id="admin-sidebar"
               aria-label="Sidebar Admin"
               class="fixed inset-y-0 left-0 z-40 w-68 bg-[#1E1035] text-slate-200 border-r border-[#3B1F6E] flex flex-col transform -translate-x-full transition-transform duration-200 md:translate-x-0 md:shrink-0">
            <div class="h-16 flex items-center justify-between px-5 border-b border-white/10">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-2.5 min-w-0">
                    <img src="{{ asset('logo.png') }}"
                         alt="Logo GAMA MART"
                         width="32"
                         height="32"
                         class="w-8 h-8 object-contain shrink-0 rounded-lg bg-white/95 p-0.5">
                    <span class="flex items-center gap-2 min-w-0">
                        <span class="text-base font-bold tracking-tight text-white truncate">GAMA MART</span>
                        <span class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-[#F59E0B] text-[#18181B]">Admin</span>
                    </span>
                </a>
                <button type="button"
                        id="admin-drawer-close"
                        aria-label="Tutup menu navigasi"
                        class="md:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-lg text-slate-200 hover:bg-white/10">
                    <span aria-hidden="true" class="text-xl leading-none">&times;</span>
                </button>
            </div>

            <nav aria-label="Navigasi Admin" class="admin-sidebar-scroll flex-1 px-3 py-5 space-y-6 text-sm overflow-y-auto">
                <div>
                    <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Operasional</p>
                    <div class="space-y-1">
                        @php $isDashboardActive = request()->routeIs('admin.dashboard'); @endphp
                        <a href="{{ route('admin.dashboard') }}"
                           @if ($isDashboardActive) aria-current="page" @endif
                           class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isDashboardActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $isDashboardActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="3" width="7" height="9" rx="1.5"/>
                                <rect x="14" y="3" width="7" height="5" rx="1.5"/>
                                <rect x="14" y="12" width="7" height="9" rx="1.5"/>
                                <rect x="3" y="16" width="7" height="5" rx="1.5"/>
                            </svg>
                            <span>Dashboard</span>
                        </a>

                        @if (Route::has('admin.orders.index'))
                            @php $isOrdersActive = request()->routeIs('admin.orders.*'); @endphp
                            <a href="{{ route('admin.orders.index') }}"
                               @if ($isOrdersActive) aria-current="page" @endif
                               class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isOrdersActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                                <svg class="w-5 h-5 shrink-0 {{ $isOrdersActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                                    <rect x="9" y="3" width="6" height="4" rx="1"/>
                                    <path d="M9 14l2 2 4-4"/>
                                </svg>
                                <span>Pesanan</span>
                            </a>
                        @endif

                        @php $isCustomersActive = request()->routeIs('admin.customers.*'); @endphp
                        <a href="{{ route('admin.customers.index') }}"
                           @if ($isCustomersActive) aria-current="page" @endif
                           class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isCustomersActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $isCustomersActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                <circle cx="9" cy="7" r="4"/>
                                <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                                <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                            </svg>
                            <span>Pelanggan</span>
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Katalog &amp; Laporan</p>
                    <div class="space-y-1">
                        @php $isProductsActive = request()->routeIs('admin.products.*'); @endphp
                        <a href="{{ route('admin.products.index') }}"
                           @if ($isProductsActive) aria-current="page" @endif
                           class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isProductsActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $isProductsActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                            <span>Data Produk</span>
                        </a>

                        @php $isPromotionsActive = request()->routeIs('admin.promotions.*'); @endphp
                        <a href="{{ route('admin.promotions.index') }}"
                           @if ($isPromotionsActive) aria-current="page" @endif
                           class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isPromotionsActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $isPromotionsActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="7.5" cy="7.5" r="3.5"/>
                                <circle cx="16.5" cy="16.5" r="3.5"/>
                                <path d="M19 5 5 19"/>
                            </svg>
                            <span>Promo &amp; Diskon</span>
                        </a>

                        @php $isCategoriesActive = request()->routeIs('admin.categories.*'); @endphp
                        <a href="{{ route('admin.categories.index') }}"
                           @if ($isCategoriesActive) aria-current="page" @endif
                           class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isCategoriesActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $isCategoriesActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                <circle cx="7" cy="7" r="1.2" fill="currentColor" stroke="none"/>
                            </svg>
                            <span>Kategori</span>
                        </a>

                        @php $isAffiliateActive = request()->routeIs('admin.affiliate.*'); @endphp
                        <a href="{{ route('admin.affiliate.index') }}"
                           @if ($isAffiliateActive) aria-current="page" @endif
                           class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isAffiliateActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $isAffiliateActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                                <path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                            </svg>
                            <span>Affiliate &amp; Klik</span>
                        </a>

                        @php $isReportsActive = request()->routeIs('admin.reports.*'); @endphp
                        <a href="{{ route('admin.reports.index') }}"
                           @if ($isReportsActive) aria-current="page" @endif
                           class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isReportsActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $isReportsActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M3 3v18h18"/>
                                <path d="M7 14l4-4 4 3 5-6"/>
                            </svg>
                            <span>Laporan Penjualan</span>
                        </a>

                        @if (Route::has('admin.posts.index'))
                            @php $isPostsActive = request()->routeIs('admin.posts.*'); @endphp
                            <a href="{{ route('admin.posts.index') }}"
                               @if ($isPostsActive) aria-current="page" @endif
                               class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isPostsActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                                <svg class="w-5 h-5 shrink-0 {{ $isPostsActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/>
                                    <path d="M10 6h8"/>
                                    <path d="M10 10h8"/>
                                    <path d="M10 14h5"/>
                                </svg>
                                <span>Blog &amp; Berita</span>
                            </a>
                        @endif

                        @if (Route::has('admin.hero-slides.index'))
                            @php $isHeroSlidesActive = request()->routeIs('admin.hero-slides.*'); @endphp
                            <a href="{{ route('admin.hero-slides.index') }}"
                               @if ($isHeroSlidesActive) aria-current="page" @endif
                               class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isHeroSlidesActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                                <svg class="w-5 h-5 shrink-0 {{ $isHeroSlidesActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="2" y="5" width="20" height="14" rx="2"/>
                                    <path d="M8 12h8"/>
                                    <path d="m13 9 3 3-3 3"/>
                                </svg>
                                <span>Hero Banner</span>
                            </a>
                        @endif
                    </div>
                </div>

                <div>
                    <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">Akun</p>
                    <div class="space-y-1">
                        @php $isProfileActive = request()->routeIs('admin.profile.*'); @endphp
                        <a href="{{ route('admin.profile.edit') }}"
                           @if ($isProfileActive) aria-current="page" @endif
                           class="min-h-[44px] flex items-center gap-3 px-3 rounded-xl transition-colors {{ $isProfileActive ? 'bg-[#5B21B6] text-white font-semibold shadow-sm' : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium' }}">
                            <svg class="w-5 h-5 shrink-0 {{ $isProfileActive ? 'text-[#F59E0B]' : 'text-slate-400' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="8" r="4"/>
                                <path d="M4 20a8 8 0 0 1 16 0"/>
                            </svg>
                            <span>Profil Admin</span>
                        </a>
                    </div>
                </div>
            </nav>

            <div class="p-3 border-t border-white/10 space-y-2">
                <div class="px-3 py-2 rounded-xl bg-white/5 border border-white/10">
                    <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-slate-400 truncate">{{ auth()->user()->email }}</p>
                </div>
                <form method="POST" action="{{ route('logout') }}" data-loading-form>
                    @csrf
                    <button type="submit"
                            class="w-full min-h-[44px] flex items-center gap-2.5 px-3 rounded-xl text-sm font-medium text-red-300 hover:bg-red-500/15 hover:text-red-200 text-left transition-colors">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        <span>Keluar Akun</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Workspace -->
        <div class="flex-1 flex flex-col min-w-0 md:ml-[17rem]">
            <header class="sticky top-0 z-20 h-16 bg-white/95 backdrop-blur border-b border-[#E2E8F0] flex items-center justify-between px-4 sm:px-6 gap-3">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            id="admin-drawer-open"
                            aria-label="Buka menu navigasi"
                            aria-controls="admin-sidebar"
                            aria-expanded="false"
                            class="md:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-xl border border-[#CBD5E1] text-[#18181B] hover:bg-[#EDE9FE]">
                        <span aria-hidden="true" class="text-base font-semibold">&#9776;</span>
                    </button>
                    <h1 class="text-base sm:text-lg font-bold text-[#18181B] truncate">@yield('page_title', 'Dashboard')</h1>
                </div>

                <div class="flex items-center gap-2.5 sm:gap-3 text-sm shrink-0">
                    <a href="{{ route('admin.products.create') }}"
                       class="hidden sm:inline-flex min-h-[44px] items-center px-3.5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white font-semibold transition-colors">
                        + Produk
                    </a>
                    <a href="{{ route('home') }}"
                       class="min-h-[44px] inline-flex items-center px-3.5 rounded-xl border border-[#CBD5E1] text-[#18181B] hover:border-[#5B21B6] hover:text-[#5B21B6] hover:bg-[#EDE9FE]/50 font-medium transition-colors">
                        Lihat Toko ↗
                    </a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 max-w-6xl w-full">
                @if (session('success'))
                    <div role="status" class="mb-5 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-900">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div role="alert" class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-900">
                        {{ session('error') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mb-5 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-900">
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
