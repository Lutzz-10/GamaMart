@extends('layouts.admin')

@section('title', 'Kategori Produk')
@section('page_title', 'Manajemen Kategori')

@section('content')
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
        <p class="text-sm text-gray-600">Kelola kategori produk GAMA MART.</p>
        <a href="{{ route('admin.categories.create') }}"
           class="min-h-[44px] inline-flex items-center justify-center px-4 rounded-md bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition-colors">
            + Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-lg border border-[#252238]/10 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase border-b border-[#252238]/10">
                    <tr>
                        <th class="px-4 py-3">Nama Kategori</th>
                        <th class="px-4 py-3">Slug</th>
                        <th class="px-4 py-3">Produk</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#252238]/10">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $category->name }}</td>
                            <td class="px-4 py-3 text-gray-600">{{ $category->slug }}</td>
                            <td class="px-4 py-3">{{ $category->products_count }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="min-h-[44px] inline-flex items-center px-2.5 text-[#6D28D9] hover:underline font-medium">Edit</a>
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
                            <td colspan="4" class="px-4 py-8 text-center text-gray-500">Belum ada kategori.</td>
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
