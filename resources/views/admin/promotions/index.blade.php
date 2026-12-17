@extends('layouts.admin')

@section('title', 'Promo & Diskon')
@section('page_title', 'Promo & Diskon')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <p class="text-sm text-[#475569]">Atur potongan harga untuk produk atau seluruh produk milik GAMA MART dalam kategori.</p>
        <a href="{{ route('admin.promotions.create') }}"
           class="min-h-[44px] inline-flex items-center justify-center px-4 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
            + Buat Promo
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-4 py-3">Promo</th>
                        <th class="px-4 py-3">Target</th>
                        <th class="px-4 py-3">Diskon</th>
                        <th class="px-4 py-3">Jadwal</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($promotions as $promotion)
                        @php
                            $statusLabel = ! $promotion->is_active
                                ? 'Nonaktif'
                                : ($promotion->starts_at?->isFuture()
                                    ? 'Terjadwal'
                                    : ($promotion->ends_at?->isPast() ? 'Berakhir' : 'Aktif'));
                            $statusClass = match ($statusLabel) {
                                'Aktif' => 'bg-emerald-50 text-emerald-800 border-emerald-200',
                                'Terjadwal' => 'bg-amber-50 text-amber-900 border-amber-200',
                                default => 'bg-slate-100 text-slate-700 border-slate-200',
                            };
                        @endphp
                        <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                            <td class="px-4 py-3 font-semibold text-[#18181B]">{{ $promotion->name }}</td>
                            <td class="px-4 py-3 text-[#475569]">
                                @if ($promotion->target_type === \App\Models\Promotion::TARGET_PRODUCT)
                                    Produk: {{ $promotion->products->pluck('name')->implode(', ') ?: 'Target produk kosong' }}
                                @else
                                    Kategori: {{ $promotion->categories->pluck('name')->implode(', ') ?: 'Target kategori kosong' }}
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap font-semibold text-[#5B21B6]">
                                @if ($promotion->discount_type === \App\Models\Promotion::DISCOUNT_TYPE_PERCENTAGE)
                                    {{ rtrim(rtrim(number_format((float) $promotion->discount_value, 2, ',', '.'), '0'), ',') }}%
                                @else
                                    Rp {{ number_format((float) $promotion->discount_value, 0, ',', '.') }}
                                @endif
                            </td>
                            <td class="px-4 py-3 text-xs text-[#475569] whitespace-nowrap">
                                @if ($promotion->starts_at)
                                    <span class="block">Mulai {{ $promotion->starts_at->copy()->timezone(\App\Models\Promotion::TIMEZONE)->format('d/m/Y H:i') }} WIB</span>
                                @else
                                    <span class="block">Langsung</span>
                                @endif
                                @if ($promotion->ends_at)
                                    <span class="block">Sampai {{ $promotion->ends_at->copy()->timezone(\App\Models\Promotion::TIMEZONE)->format('d/m/Y H:i') }} WIB</span>
                                @else
                                    <span class="block">Tanpa batas akhir</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex px-2.5 py-1 text-xs rounded-md font-semibold border {{ $statusClass }}">
                                    {{ $statusLabel }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.promotions.edit', $promotion) }}"
                                   class="min-h-[44px] inline-flex items-center px-2.5 text-[#5B21B6] hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.promotions.destroy', $promotion) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus promo ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="min-h-[44px] inline-flex items-center px-2.5 text-red-700 hover:underline font-medium">
                                        Hapus
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-10 text-center">
                                <p class="font-semibold text-[#18181B]">Belum ada promo</p>
                                <p class="mt-1 text-sm text-[#475569]">Buat promo untuk mulai mengatur potongan harga katalog.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $promotions->links() }}
    </div>
@endsection
