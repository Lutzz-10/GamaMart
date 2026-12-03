@extends('layouts.admin')

@section('title', 'Kategori Produk')
@section('page_title', 'Manajemen Kategori')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <p class="text-sm text-[#475569]">Kelola kategori produk GAMA MART.</p>
        <a href="{{ route('admin.categories.create') }}"
           class="min-h-[44px] inline-flex items-center justify-center px-4 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
            + Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-4 py-3">Nama Kategori</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                            <td class="px-4 py-3 font-medium text-[#18181B]">
                                <div class="flex items-center gap-3">
                                    <span class="w-8 h-8 rounded-lg bg-[#EDE9FE] text-[#5B21B6] inline-flex items-center justify-center shrink-0">
                                        <x-category-icon :category="$category" class="w-4 h-4" />
                                    </span>
                                    <span>{{ $category->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-[#475569]">{{ $category->slug }}</td>
                            <td class="px-4 py-3 font-semibold text-[#18181B]">{{ $category->products_count }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="min-h-[44px] inline-flex items-center px-2.5 text-[#5B21B6] hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="min-h-[44px] inline-flex items-center px-2.5 text-red-700 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-8 text-center text-[#475569]">Belum ada kategori.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $categories->links() }}
    </div>
@endsection
