@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page_title', 'Ringkasan Operasional')

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 mb-6">
        <!-- Focal Metric: Total Penjualan -->
        <section aria-label="Total Penjualan"
                 class="lg:col-span-5 relative overflow-hidden rounded-2xl bg-[#1E1035] border border-[#3B1F6E] text-white p-6 flex flex-col justify-between shadow-sm">
            <div aria-hidden="true" class="pointer-events-none absolute -right-10 -bottom-10 w-44 h-44 rounded-full bg-[#F59E0B]/15 blur-xl"></div>
            <div class="relative z-10">
                <div class="flex items-center justify-between gap-3">
                    <span class="text-xs font-semibold text-[#FCD34D] uppercase tracking-wider">Total Penjualan Aktif</span>
                    <span class="px-2.5 py-1 rounded-lg bg-white/10 text-xs font-semibold text-slate-200">Produk Sendiri</span>
                </div>
                <p class="text-3xl sm:text-4xl font-bold mt-3 tracking-tight">
                    Rp {{ number_format((float) $totalSales, 0, ',', '.') }}
                </p>
                <p class="text-xs text-slate-300 mt-2">Akumulasi pesanan non-batal yang tercatat di sistem.</p>
            </div>
            <div class="relative z-10 mt-5 pt-4 border-t border-white/10 flex items-center justify-between text-xs">
                <a href="{{ route('admin.reports.index') }}" class="font-semibold text-[#FCD34D] hover:text-[#FBBF24] hover:underline">
                    Buka Laporan Penjualan →
                </a>
                @if (Route::has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}" class="font-semibold text-slate-200 hover:text-white hover:underline">
                        Verifikasi Pesanan
                    </a>
                @endif
            </div>
        </section>

        <!-- Operational Metric Cards -->
        <section aria-label="Ringkasan Data" class="lg:col-span-7 grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-2 gap-4">
            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 flex flex-col justify-between hover:border-[#5B21B6]/50 transition-colors">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Produk</p>
                    <span class="w-8 h-8 rounded-lg bg-[#EDE9FE] text-[#5B21B6] inline-flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-[#18181B] mt-2">{{ number_format($totalProducts) }}</p>
                <a href="{{ route('admin.products.index') }}" class="mt-2 text-xs font-semibold text-[#5B21B6] hover:underline">Kelola Produk →</a>
            </div>

            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 flex flex-col justify-between hover:border-[#5B21B6]/50 transition-colors">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Pesanan</p>
                    <span class="w-8 h-8 rounded-lg bg-[#EDE9FE] text-[#5B21B6] inline-flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/>
                            <rect x="9" y="3" width="6" height="4" rx="1"/>
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-[#18181B] mt-2">{{ number_format($totalOrders) }}</p>
                <a href="{{ Route::has('admin.orders.index') ? route('admin.orders.index') : route('admin.reports.index') }}" class="mt-2 text-xs font-semibold text-[#5B21B6] hover:underline">
                    {{ Route::has('admin.orders.index') ? 'Cek Pesanan →' : 'Laporan →' }}
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 flex flex-col justify-between hover:border-[#5B21B6]/50 transition-colors">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Pelanggan</p>
                    <span class="w-8 h-8 rounded-lg bg-[#EDE9FE] text-[#5B21B6] inline-flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-[#18181B] mt-2">{{ number_format($totalCustomers) }}</p>
                <a href="{{ route('admin.customers.index') }}" class="mt-2 text-xs font-semibold text-[#5B21B6] hover:underline">Lihat Daftar →</a>
            </div>

            <div class="bg-white rounded-2xl border border-[#E2E8F0] p-4 sm:p-5 flex flex-col justify-between hover:border-[#F59E0B] transition-colors">
                <div class="flex items-center justify-between gap-2">
                    <p class="text-xs font-semibold text-[#475569] uppercase tracking-wider">Klik Affiliate</p>
                    <span class="w-8 h-8 rounded-lg bg-amber-100 text-amber-900 inline-flex items-center justify-center">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/>
                        </svg>
                    </span>
                </div>
                <p class="text-2xl font-bold text-[#18181B] mt-2">{{ number_format($totalAffiliateClicks) }}</p>
                <a href="{{ route('admin.affiliate.index') }}" class="mt-2 text-xs font-semibold text-amber-800 hover:underline">Statistik Affiliate →</a>
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <section class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#18181B]">Pesanan Terbaru</h2>
                @if (Route::has('admin.orders.index'))
                    <a href="{{ route('admin.orders.index') }}" class="text-xs font-semibold text-[#5B21B6] hover:underline">Lihat Semua →</a>
                @endif
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                        <tr>
                            <th class="px-5 py-3">No. Pesanan</th>
                            <th class="px-5 py-3">Pelanggan</th>
                            <th class="px-5 py-3">Total</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($recentOrders as $order)
                            <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                                <td class="px-5 py-3 font-semibold text-[#18181B]">
                                    @if (Route::has('admin.orders.show'))
                                        <a href="{{ route('admin.orders.show', $order) }}" class="text-[#5B21B6] hover:underline">
                                            {{ $order->order_number }}
                                        </a>
                                    @else
                                        {{ $order->order_number }}
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-[#475569]">{{ $order->user?->name ?? '-' }}</td>
                                <td class="px-5 py-3 font-medium whitespace-nowrap">Rp {{ number_format((float) $order->total_price, 0, ',', '.') }}</td>
                                <td class="px-5 py-3">
                                    <x-order-status-badge :status="$order->status" />
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-[#475569]">Belum ada pesanan masuk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
            <div class="px-5 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                <h2 class="text-sm font-bold text-[#18181B]">Top Produk Affiliate ({{ number_format($totalAffiliateClicks) }} Klik)</h2>
                <a href="{{ route('admin.affiliate.index') }}" class="text-xs font-semibold text-[#5B21B6] hover:underline">Detail Klik →</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                        <tr>
                            <th class="px-5 py-3">Produk</th>
                            <th class="px-5 py-3">Marketplace</th>
                            <th class="px-5 py-3 text-right">Klik</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0]">
                        @forelse ($topAffiliateProducts as $item)
                            <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                                <td class="px-5 py-3 font-medium text-[#18181B]">{{ $item->name }}</td>
                                <td class="px-5 py-3">
                                    <span class="inline-flex px-2 py-0.5 rounded-md text-xs font-semibold bg-amber-100 text-amber-900">
                                        {{ $item->affiliate_store ?? '-' }}
                                    </span>
                                </td>
                                <td class="px-5 py-3 text-right font-bold text-[#5B21B6]">{{ number_format($item->affiliate_clicks_count) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-5 py-8 text-center text-[#475569]">Belum ada produk affiliate.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <!-- Ringkasan Blog & Berita di Dashboard Admin -->
    <section class="mt-6 bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="px-5 py-4 border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-2">
            <div>
                <h2 class="text-sm font-bold text-[#18181B]">Blog &amp; Berita ({{ number_format($totalPublishedPosts) }} Terbit)</h2>
                <p class="text-xs text-[#475569]">Artikel yang tampil di halaman awal toko</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.posts.create') }}" class="text-xs font-semibold text-[#5B21B6] hover:underline">+ Tulis Berita</a>
                <a href="{{ route('admin.posts.index') }}" class="text-xs font-semibold text-[#475569] hover:text-[#18181B] hover:underline">Kelola Semua →</a>
            </div>
        </div>
        <div class="divide-y divide-[#E2E8F0]">
            @forelse ($recentPosts as $post)
                <div class="px-5 py-3.5 flex flex-col sm:flex-row sm:items-center justify-between gap-2 hover:bg-[#EDE9FE]/20 transition-colors">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <span class="px-2 py-0.5 rounded-md text-[11px] font-semibold {{ $post->isPublished() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                {{ $post->isPublished() ? 'Terbit' : 'Draft' }}
                            </span>
                            <span class="text-xs font-medium text-[#5B21B6]">{{ $post->category_label ?? 'Berita' }}</span>
                        </div>
                        <p class="text-sm font-semibold text-[#18181B] truncate mt-1">{{ $post->title }}</p>
                    </div>
                    <div class="flex items-center gap-3 shrink-0 text-xs">
                        <span class="text-[#475569]">{{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}</span>
                        <a href="{{ route('admin.posts.edit', $post) }}" class="font-semibold text-[#5B21B6] hover:underline">Edit</a>
                    </div>
                </div>
            @empty
                <div class="px-5 py-6 text-center text-sm text-[#475569]">
                    Belum ada artikel blog atau berita.
                </div>
            @endforelse
        </div>
    </section>
@endsection
