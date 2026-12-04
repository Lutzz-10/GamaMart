<header class="sticky top-0 z-40 bg-white border-b border-[#E2E8F0]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="h-16 flex items-center justify-between gap-4">
            <!-- Logo -->
            <div class="flex items-center gap-3">
                <button type="button"
                        id="mobile-menu-toggle"
                        aria-label="Buka menu navigasi"
                        class="md:hidden inline-flex items-center justify-center p-2 rounded-lg text-[#18181B] hover:bg-[#EDE9FE] hover:text-[#5B21B6] transition">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>

                <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                    <img src="{{ asset('logo.png') }}"
                         alt="Logo GAMA MART"
                         width="36"
                         height="36"
                         class="w-9 h-9 object-contain shrink-0">
                    <span class="text-xl font-bold tracking-tight text-[#5B21B6]">
                        GAMA <span class="text-[#18181B]">MART</span>
                    </span>
                </a>
            </div>

            <!-- Search Bar (Desktop) -->
            <form method="GET" action="{{ Route::has('products.index') ? route('products.index') : url('/products') }}"
                  class="hidden md:flex flex-1 max-w-lg items-center">
                <div class="relative w-full">
                    <input type="search"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari produk sendiri atau affiliate..."
                           class="w-full rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] pl-4 pr-11 py-2 text-sm text-[#18181B] placeholder:text-[#475569] focus:bg-white focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none transition">
                    <button type="submit"
                            aria-label="Cari produk"
                            class="absolute right-2 top-1/2 -translate-y-1/2 p-1.5 rounded-lg text-[#5B21B6] hover:bg-[#EDE9FE] transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 1010.5 18a7.5 7.5 0 006.15-3.35z"/>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Desktop Nav Actions -->
            <nav class="hidden md:flex items-center gap-5 text-sm font-medium">
                <a href="{{ Route::has('products.index') ? route('products.index') : url('/products') }}"
                   class="text-[#18181B] hover:text-[#5B21B6] transition {{ request()->routeIs('products.*') ? 'text-[#5B21B6] font-semibold' : '' }}">
                    Katalog
                </a>

                <a href="{{ Route::has('posts.index') ? route('posts.index') : url('/blog') }}"
                   class="text-[#18181B] hover:text-[#5B21B6] transition {{ request()->routeIs('posts.*') ? 'text-[#5B21B6] font-semibold' : '' }}">
                    Blog
                </a>

                <!-- Kategori Dropdown -->
                <div class="relative group">
                    <button type="button"
                            class="inline-flex items-center gap-1 text-[#18181B] hover:text-[#5B21B6] transition py-2">
                        <span>Kategori</span>
                        <svg class="w-4 h-4 text-[#475569]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute left-0 top-full w-56 rounded-xl bg-white border border-[#E2E8F0] shadow-lg py-2 z-50">
                        @forelse ($navCategories as $category)
                            <a href="{{ Route::has('categories.show') ? route('categories.show', $category) : url('/categories/'.$category->slug) }}"
                               class="block px-4 py-2 text-sm text-[#18181B] hover:bg-[#EDE9FE] hover:text-[#5B21B6] transition">
                                {{ $category->name }}
                            </a>
                        @empty
                            <span class="block px-4 py-2 text-xs text-[#475569]">Belum ada kategori</span>
                        @endforelse
                    </div>
                </div>

                <!-- Keranjang -->
                <a href="{{ Route::has('cart.index') ? route('cart.index') : url('/cart') }}"
                   class="relative inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-[#18181B] hover:bg-[#EDE9FE] hover:text-[#5B21B6] transition"
                   aria-label="Keranjang Belanja">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span>Keranjang</span>
                    @auth
                        @if ($cartCount > 0)
                            <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 text-xs font-bold rounded-full bg-[#F59E0B] text-[#18181B]">
                                {{ $cartCount }}
                            </span>
                        @endif
                    @endauth
                </a>

                @auth
                    <div class="relative group">
                        <button type="button"
                                class="inline-flex items-center gap-2 px-3.5 py-2 rounded-xl bg-[#EDE9FE] text-[#4C1D95] font-semibold hover:bg-purple-200 transition">
                            <span class="max-w-[120px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div class="invisible opacity-0 group-hover:visible group-hover:opacity-100 transition-all duration-150 absolute right-0 top-full w-52 rounded-xl bg-white border border-[#E2E8F0] shadow-lg py-2 z-50">
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}"
                                   class="block px-4 py-2 text-sm font-semibold text-[#5B21B6] hover:bg-[#EDE9FE]">
                                    Panel Admin
                                </a>
                            @endif
                            <a href="{{ Route::has('account.profile') ? route('account.profile') : url('/account/profile') }}"
                               class="block px-4 py-2 text-sm text-[#18181B] hover:bg-[#EDE9FE] hover:text-[#5B21B6]">
                                Profil Saya
                            </a>
                            <a href="{{ Route::has('account.orders.index') ? route('account.orders.index') : url('/account/orders') }}"
                               class="block px-4 py-2 text-sm text-[#18181B] hover:bg-[#EDE9FE] hover:text-[#5B21B6]">
                                Riwayat Pesanan
                            </a>
                            <div class="my-1 border-t border-[#E2E8F0]"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                        class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}"
                           class="px-3.5 py-2 rounded-xl text-[#5B21B6] hover:bg-[#EDE9FE] font-semibold transition">
                            Masuk
                        </a>
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white font-semibold transition">
                            Daftar
                        </a>
                    </div>
                @endauth
            </nav>

            <!-- Mobile Cart Icon -->
            <a href="{{ Route::has('cart.index') ? route('cart.index') : url('/cart') }}"
               class="md:hidden relative inline-flex items-center p-2 rounded-lg text-[#18181B] hover:bg-[#EDE9FE] hover:text-[#5B21B6]"
               aria-label="Keranjang">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                @auth
                    @if ($cartCount > 0)
                        <span class="absolute -top-0.5 -right-0.5 inline-flex items-center justify-center min-w-[18px] h-[18px] px-1 text-[10px] font-bold rounded-full bg-[#F59E0B] text-[#18181B]">
                            {{ $cartCount }}
                        </span>
                    @endif
                @endauth
            </a>
        </div>

        <!-- Mobile Drawer -->
        <div id="mobile-menu-drawer" class="hidden md:hidden pb-4 pt-2 border-t border-[#E2E8F0] space-y-3">
            <form method="GET" action="{{ Route::has('products.index') ? route('products.index') : url('/products') }}" class="flex gap-2">
                <input type="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari produk..."
                       class="flex-1 rounded-xl border border-[#CBD5E1] px-3.5 py-2 text-sm focus:border-[#5B21B6] outline-none">
                <button type="submit" class="px-4 py-2 rounded-xl bg-[#5B21B6] text-white text-sm font-semibold">
                    Cari
                </button>
            </form>

            <div class="space-y-1 text-sm">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-[#EDE9FE] font-medium">Beranda</a>
                <a href="{{ Route::has('products.index') ? route('products.index') : url('/products') }}" class="block px-3 py-2 rounded-lg hover:bg-[#EDE9FE] font-medium">Semua Produk</a>
                <a href="{{ Route::has('posts.index') ? route('posts.index') : url('/blog') }}" class="block px-3 py-2 rounded-lg hover:bg-[#EDE9FE] font-medium">Blog &amp; Berita</a>

                @if ($navCategories->isNotEmpty())
                    <div class="pt-1">
                        <p class="px-3 py-1 text-xs font-semibold text-[#475569] uppercase">Kategori</p>
                        @foreach ($navCategories as $category)
                            <a href="{{ Route::has('categories.show') ? route('categories.show', $category) : url('/categories/'.$category->slug) }}"
                               class="block px-3 py-1.5 rounded-lg text-[#18181B] hover:bg-[#EDE9FE] hover:text-[#5B21B6]">
                                {{ $category->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="pt-2 border-t border-[#E2E8F0] space-y-1 text-sm">
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg font-semibold text-[#5B21B6] bg-[#EDE9FE]">
                            Panel Admin
                        </a>
                    @endif
                    <a href="{{ Route::has('account.profile') ? route('account.profile') : url('/account/profile') }}" class="block px-3 py-2 rounded-lg hover:bg-[#EDE9FE]">Profil Saya</a>
                    <a href="{{ Route::has('account.orders.index') ? route('account.orders.index') : url('/account/orders') }}" class="block px-3 py-2 rounded-lg hover:bg-[#EDE9FE]">Riwayat Pesanan</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 font-medium">
                            Logout
                        </button>
                    </form>
                @else
                    <div class="flex gap-2 pt-1">
                        <a href="{{ route('login') }}" class="flex-1 text-center py-2 rounded-xl border border-[#5B21B6] text-[#5B21B6] font-semibold">Masuk</a>
                        <a href="{{ route('register') }}" class="flex-1 text-center py-2 rounded-xl bg-[#5B21B6] text-white font-semibold">Daftar</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>

@push('scripts')
<script>
    document.getElementById('mobile-menu-toggle')?.addEventListener('click', function () {
        document.getElementById('mobile-menu-drawer')?.classList.toggle('hidden');
    });
</script>
@endpush
