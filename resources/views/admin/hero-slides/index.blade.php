@extends('layouts.admin')

@section('title', 'Kelola Hero Banner')
@section('page_title', 'Manajemen Hero Banner')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <p class="text-sm text-[#475569]">
            Atur slide yang tampil setelah slide sambutan utama di beranda (Kategori, Promo/Diskon, atau Produk Baru Rilis).
        </p>
        <a href="{{ route('admin.hero-slides.create') }}"
           class="min-h-[44px] inline-flex items-center justify-center px-4 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors shrink-0">
            + Tambah Slide
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-4 py-3">Urutan</th>
                        <th class="px-4 py-3">Tipe</th>
                        <th class="px-4 py-3">Judul &amp; Target</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($slides as $slide)
                        <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                            <td class="px-4 py-3 font-semibold text-[#18181B]">#{{ $slide->sort_order }}</td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-lg text-xs font-semibold {{ $slide->type === \App\Models\HeroSlide::TYPE_PROMO ? 'bg-amber-100 text-amber-800' : ($slide->type === \App\Models\HeroSlide::TYPE_NEW_RELEASE ? 'bg-emerald-100 text-emerald-800' : 'bg-[#EDE9FE] text-[#5B21B6]') }}">
                                    {{ $slide->typeLabel() }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-[#18181B]">{{ $slide->title }}</div>
                                <div class="text-xs text-[#475569] mt-0.5">
                                    @if ($slide->type === \App\Models\HeroSlide::TYPE_CATEGORY && $slide->category)
                                        Kategori: {{ $slide->category->name }}
                                    @elseif ($slide->type === \App\Models\HeroSlide::TYPE_PROMO && $slide->promo_target_type === \App\Models\HeroSlide::PROMO_TARGET_CATEGORY && $slide->promoCategory)
                                        Diskon Kategori: {{ $slide->promoCategory->name }}
                                    @elseif ($slide->type === \App\Models\HeroSlide::TYPE_PROMO && ! empty($slide->promo_product_ids))
                                        {{ count($slide->promo_product_ids) }} Produk Diskon Dipilih
                                    @elseif ($slide->product)
                                        Produk: {{ $slide->product->name }}
                                    @elseif ($slide->cta_url)
                                        Link: {{ $slide->cta_url }}
                                    @else
                                        {{ $slide->badge ?: 'Slide Banner' }}
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <form action="{{ route('admin.hero-slides.toggle', $slide) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold transition {{ $slide->is_active ? 'bg-emerald-100 text-emerald-800 hover:bg-emerald-200' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                                        {{ $slide->is_active ? 'Aktif' : 'Nonaktif' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.hero-slides.edit', $slide) }}"
                                   class="min-h-[44px] inline-flex items-center px-2.5 text-[#5B21B6] hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.hero-slides.destroy', $slide) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus slide hero banner ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="min-h-[44px] inline-flex items-center px-2.5 text-red-700 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-[#475569]">
                                Belum ada slide custom. Jika kosong, beranda otomatis menampilkan slide sambutan + kategori produk aktif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $slides->links() }}
    </div>
@endsection
