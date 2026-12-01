<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GAMA MART | Katalog Produk &amp; Pilihan Affiliate</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-[#FAFAFC] text-[#252238] antialiased">
    <header class="bg-white border-b border-[#252238]/10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-lg font-bold tracking-tight text-[#252238]">
                <img src="{{ asset('logo.png') }}"
                     alt="Logo GAMA MART"
                     width="36"
                     height="36"
                     class="w-9 h-9 object-contain shrink-0">
                <span>GAMA <span class="text-[#6D28D9]">MART</span></span>
            </a>

            <nav aria-label="Navigasi Utama" class="hidden sm:flex items-center gap-3 text-sm font-medium">
                <a href="{{ route('home') }}" class="min-h-[44px] inline-flex items-center px-3 rounded-md text-[#252238] hover:bg-[#F5F3FF]">
                    Katalog
                </a>
                @auth
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="min-h-[44px] inline-flex items-center px-4 rounded-md bg-[#6D28D9] text-white hover:bg-purple-800 transition-colors">
                            Panel Admin
                        </a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="min-h-[44px] inline-flex items-center px-3 rounded-md border border-[#252238]/15 text-[#252238] hover:bg-red-50 hover:text-red-700 transition-colors">
                            Keluar
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="min-h-[44px] inline-flex items-center px-3 rounded-md text-[#252238] hover:bg-[#F5F3FF]">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="min-h-[44px] inline-flex items-center px-4 rounded-md bg-[#6D28D9] text-white hover:bg-purple-800 transition-colors">
                        Daftar Akun
                    </a>
                @endauth
            </nav>

            <button type="button"
                    id="store-menu-btn"
                    aria-label="Buka menu"
                    aria-controls="store-mobile-menu"
                    aria-expanded="false"
                    class="sm:hidden min-h-[44px] min-w-[44px] inline-flex items-center justify-center rounded-md border border-[#252238]/15 text-[#252238]">
                <span aria-hidden="true" class="text-base font-semibold">&#9776;</span>
            </button>
        </div>

        <nav id="store-mobile-menu" aria-label="Navigasi Mobile" class="hidden sm:hidden border-t border-[#252238]/10 bg-white px-4 py-3 space-y-2 text-sm">
            <a href="{{ route('home') }}" class="min-h-[44px] flex items-center px-3 rounded-md hover:bg-[#F5F3FF] font-medium">Katalog</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="min-h-[44px] flex items-center px-3 rounded-md bg-[#6D28D9] text-white font-medium">Panel Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full min-h-[44px] flex items-center px-3 rounded-md text-red-700 hover:bg-red-50 font-medium text-left">
                        Keluar
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="min-h-[44px] flex items-center px-3 rounded-md hover:bg-[#F5F3FF] font-medium">Masuk</a>
                <a href="{{ route('register') }}" class="min-h-[44px] flex items-center px-3 rounded-md bg-[#6D28D9] text-white font-medium">Daftar Akun</a>
            @endauth
        </nav>
    </header>

    <main class="flex-1">
        <!-- Editorial Storefront Header -->
        <section class="bg-[#F5F3FF] border-b border-[#252238]/10">
            <div class="max-w-6xl mx-auto px-4 sm:px-6 py-10 sm:py-12">
                <div class="max-w-2xl">
                    <h1 class="text-2xl sm:text-3xl font-bold tracking-tight text-[#252238]">
                        Belanja Produk Pilihan GAMA MART dan Rekomendasi Marketplace
                    </h1>
                    <p class="mt-2.5 text-sm sm:text-base text-gray-700 leading-relaxed">
                        Temukan produk stok langsung toko serta tautan kurasi ke marketplace terpercaya dalam satu katalog.
                    </p>
                </div>

                <form method="GET" action="{{ route('home') }}" class="mt-6 flex flex-col sm:flex-row gap-2.5 max-w-2xl">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if (request('type'))
                        <input type="hidden" name="type" value="{{ request('type') }}">
                    @endif
                    <label for="catalog-search" class="sr-only">Cari nama produk</label>
                    <input id="catalog-search"
                           type="search"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari produk, misalnya earbuds, tumbler, keyboard..."
                           class="flex-1 min-h-[44px] rounded-md border border-[#252238]/20 bg-white px-3.5 text-sm focus:border-[#6D28D9]">
                    <button type="submit"
                            class="min-h-[44px] px-5 rounded-md bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition-colors">
                        Cari Produk
                    </button>
                </form>
            </div>
        </section>

        <!-- Catalog Filters & Grid -->
        <section class="max-w-6xl mx-auto px-4 sm:px-6 py-8">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 pb-6 border-b border-[#252238]/10">
                <div class="flex flex-wrap items-center gap-2" aria-label="Filter Kategori">
                    <a href="{{ route('home', array_filter(['type' => request('type'), 'search' => request('search')])) }}"
                       class="min-h-[44px] inline-flex items-center px-3.5 rounded-md text-sm font-medium border transition-colors {{ ! request('category') ? 'bg-[#252238] text-white border-[#252238]' : 'bg-white text-[#252238] border-[#252238]/15 hover:bg-[#F5F3FF]' }}">
                        Semua Kategori
                    </a>
                    @foreach ($categories as $category)
                        @php $catActive = request('category') === $category->slug; @endphp
                        <a href="{{ route('home', array_filter(['category' => $category->slug, 'type' => request('type'), 'search' => request('search')])) }}"
                           class="min-h-[44px] inline-flex items-center px-3.5 rounded-md text-sm font-medium border transition-colors {{ $catActive ? 'bg-[#252238] text-white border-[#252238]' : 'bg-white text-[#252238] border-[#252238]/15 hover:bg-[#F5F3FF]' }}">
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>

                <form method="GET" action="{{ route('home') }}" class="flex items-center gap-2 shrink-0">
                    @if (request('category'))
                        <input type="hidden" name="category" value="{{ request('category') }}">
                    @endif
                    @if (request('search'))
                        <input type="hidden" name="search" value="{{ request('search') }}">
                    @endif
                    <label for="type-filter" class="text-sm font-medium text-gray-700">Jenis:</label>
                    <select id="type-filter" name="type" onchange="this.form.submit()"
                            class="min-h-[44px] rounded-md border border-[#252238]/20 bg-white px-3 text-sm">
                        <option value="">Semua Jenis</option>
                        <option value="own" @selected(request('type') === 'own')>Produk Sendiri</option>
                        <option value="affiliate" @selected(request('type') === 'affiliate')>Produk Affiliate</option>
                    </select>
                </form>
            </div>

            @if ($products->count() > 0)
                <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($products as $product)
                        <article class="bg-white rounded-lg border border-[#252238]/10 flex flex-col overflow-hidden">
                            <div class="aspect-[4/3] bg-[#F5F3FF] overflow-hidden border-b border-[#252238]/10">
                                @if ($product->image)
                                    <img src="{{ asset('storage/'.$product->image) }}"
                                         alt="{{ $product->name }}"
                                         width="640"
                                         height="480"
                                         loading="lazy"
                                         class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full flex items-center justify-center text-sm font-semibold text-[#6D28D9]">
                                        {{ $product->category?->name ?? 'GAMA MART' }}
                                    </div>
                                @endif
                            </div>

                            <div class="p-4 flex-1 flex flex-col">
                                <div class="flex items-center justify-between gap-2 text-xs text-gray-600 mb-1.5">
                                    <span>{{ $product->category?->name ?? 'Umum' }}</span>
                                    <span class="px-2 py-0.5 rounded bg-[#F5F3FF] text-[#252238] font-medium">
                                        {{ $product->isOwn() ? 'Stok Toko' : ($product->affiliate_store ?? 'Affiliate') }}
                                    </span>
                                </div>

                                <h2 class="text-base font-semibold text-[#252238] leading-snug">
                                    {{ $product->name }}
                                </h2>

                                <p class="mt-1.5 text-sm text-gray-600 line-clamp-2">
                                    {{ $product->description }}
                                </p>

                                <div class="mt-auto pt-4 flex items-center justify-between gap-3 border-t border-[#252238]/10 mt-4">
                                    <div>
                                        <p class="text-base font-bold text-[#252238]">
                                            Rp {{ number_format((float) $product->price, 0, ',', '.') }}
                                        </p>
                                        @if ($product->isOwn())
                                            <p class="text-xs text-gray-600">
                                                {{ $product->stock > 0 ? 'Stok: '.$product->stock.' unit' : 'Stok habis' }}
                                            </p>
                                        @endif
                                    </div>

                                    @if ($product->isAffiliate() && $product->affiliate_url)
                                        <a href="{{ route('affiliate.redirect', $product) }}"
                                           target="_blank"
                                           rel="noopener noreferrer"
                                           class="min-h-[44px] inline-flex items-center px-3.5 rounded-md bg-[#6D28D9] hover:bg-purple-800 text-white text-xs sm:text-sm font-semibold transition-colors">
                                            Beli di {{ $product->affiliate_store ?? 'Marketplace' }}
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @else
                <div class="mt-8 bg-white rounded-lg border border-[#252238]/10 p-8 text-center">
                    <h2 class="text-base font-semibold text-[#252238]">Produk tidak ditemukan</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Belum ada produk aktif yang cocok dengan filter atau kata kunci Anda.
                    </p>
                    @if (request()->hasAny(['category', 'type', 'search']))
                        <a href="{{ route('home') }}"
                           class="mt-4 min-h-[44px] inline-flex items-center px-4 rounded-md bg-[#6D28D9] text-white text-sm font-semibold hover:bg-purple-800">
                            Reset Filter
                        </a>
                    @endif
                </div>
            @endif
        </section>
    </main>

    <footer class="bg-white border-t border-[#252238]/10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-gray-600">
            <p class="font-medium text-[#252238]">GAMA MART</p>
            <p>Katalog produk sendiri dan tautan affiliate.</p>
        </div>
    </footer>

    <script>
        (function () {
            const btn = document.getElementById('store-menu-btn');
            const menu = document.getElementById('store-mobile-menu');

            function toggleMenu(forceState) {
                if (!btn || !menu) {
                    return;
                }
                const nextOpen = typeof forceState === 'boolean' ? forceState : menu.classList.contains('hidden');
                menu.classList.toggle('hidden', !nextOpen);
                btn.setAttribute('aria-expanded', nextOpen ? 'true' : 'false');
            }

            btn?.addEventListener('click', () => toggleMenu());
            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && menu && !menu.classList.contains('hidden')) {
                    toggleMenu(false);
                    btn?.focus();
                }
            });
        })();
    </script>
</body>
</html>
