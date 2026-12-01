@extends('layouts.admin')

@section('title', 'Kategori Produk')
@section('page_title', 'Manajemen Kategori')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <p class="text-sm text-gray-600">Kelola kategori produk GAMA MART.</p>
        <a href="{{ route('admin.categories.create') }}"
           class="px-4 py-2 rounded-lg bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition">
            + Tambah Kategori
        </a>
    </div>

    <div class="bg-white rounded-xl border border-purple-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F5F3FF] text-xs font-semibold text-[#252238] uppercase">
                    <tr>
                        <th class="px-5 py-3">Nama Kategori</th>
                        <th class="px-5 py-3">Slug</th>
                        <th class="px-5 py-3">Jumlah Produk</th>
                        <th class="px-5 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($categories as $category)
                        <tr>
                            <td class="px-5 py-3 font-medium">{{ $category->name }}</td>
                            <td class="px-5 py-3 text-gray-500">{{ $category->slug }}</td>
                            <td class="px-5 py-3">{{ $category->products_count }}</td>
                            <td class="px-5 py-3 text-right space-x-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="text-[#6D28D9] hover:underline font-medium">Edit</a>
                                <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-8 text-center text-gray-400">Belum ada kategori.</td>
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
