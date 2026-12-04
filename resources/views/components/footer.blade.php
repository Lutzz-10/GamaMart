<footer class="bg-[#1E1035] border-t border-[#3B1F6E] text-slate-300 mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div>
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5 text-xl font-bold text-[#F59E0B]">
                    <img src="{{ asset('logo.png') }}"
                         alt="Logo GAMA MART"
                         width="32"
                         height="32"
                         class="w-8 h-8 object-contain shrink-0 rounded-lg bg-white/95 p-0.5">
                    <span>GAMA <span class="text-white">MART</span></span>
                </a>
                <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                    Platform e-commerce hybrid modern: belanja produk pilihan GAMA MART langsung atau temukan produk affiliate terbaik dari marketplace terpercaya.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Navigasi</h3>
                <ul class="space-y-2 text-sm text-slate-300">
                    <li><a href="{{ route('home') }}" class="hover:text-[#FBBF24] transition">Beranda</a></li>
                    <li><a href="{{ Route::has('products.index') ? route('products.index') : url('/products') }}" class="hover:text-[#FBBF24] transition">Katalog Produk</a></li>
                    <li><a href="{{ Route::has('posts.index') ? route('posts.index') : url('/blog') }}" class="hover:text-[#FBBF24] transition">Blog &amp; Berita</a></li>
                    <li><a href="{{ Route::has('cart.index') ? route('cart.index') : url('/cart') }}" class="hover:text-[#FBBF24] transition">Keranjang Belanja</a></li>
                    <li><a href="{{ Route::has('account.orders.index') ? route('account.orders.index') : url('/account/orders') }}" class="hover:text-[#FBBF24] transition">Riwayat Pesanan</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-semibold text-white uppercase tracking-wider mb-3">Kategori Populer</h3>
                <ul class="space-y-2 text-sm text-slate-300">
                    @forelse ($navCategories->take(4) as $category)
                        <li>
                            <a href="{{ Route::has('categories.show') ? route('categories.show', $category) : url('/categories/'.$category->slug) }}"
                               class="hover:text-[#FBBF24] transition">
                                {{ $category->name }}
                            </a>
                        </li>
                    @empty
                        <li>Elektronik & Fashion</li>
                    @endforelse
                </ul>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-400">
            <p>&copy; {{ date('Y') }} GAMA MART. Seluruh hak cipta dilindungi.</p>
            <p>Pembayaran Transfer Manual &amp; Katalog Affiliate Terkurasi</p>
        </div>
    </div>
</footer>
