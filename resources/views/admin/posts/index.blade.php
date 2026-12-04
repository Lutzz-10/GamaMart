@extends('layouts.admin')

@section('title', 'Blog & Berita')
@section('page_title', 'Manajemen Blog & Berita')

@section('content')
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 mb-4">
        <form method="GET" action="{{ route('admin.posts.index') }}" class="flex flex-wrap items-center gap-2">
            <label for="post-search" class="sr-only">Cari judul berita</label>
            <input id="post-search" type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul berita..."
                   class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">

            <label for="post-status-filter" class="sr-only">Filter status berita</label>
            <select id="post-status-filter" name="status" class="min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] outline-none">
                <option value="">Semua Status</option>
                <option value="published" @selected(request('status') === 'published')>Terbit</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>

            <button type="submit" class="min-h-[44px] px-4 rounded-xl bg-[#EDE9FE] text-[#4C1D95] text-sm font-semibold hover:bg-purple-200 transition-colors">
                Terapkan
            </button>
        </form>

        <a href="{{ route('admin.posts.create') }}"
           class="min-h-[44px] inline-flex items-center justify-center px-4 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
            + Tulis Artikel
        </a>
    </div>

    <div class="bg-white rounded-2xl border border-[#E2E8F0] overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-[#F8FAFC] text-xs font-semibold text-[#475569] uppercase border-b border-[#E2E8F0]">
                    <tr>
                        <th class="px-4 py-3">Judul</th>
                        <th class="px-4 py-3">Topik</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Tanggal</th>
                        <th class="px-4 py-3 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#E2E8F0]">
                    @forelse ($posts as $post)
                        <tr class="hover:bg-[#EDE9FE]/25 transition-colors">
                            <td class="px-4 py-3 font-medium text-[#18181B]">
                                <div class="max-w-md truncate">{{ $post->title }}</div>
                            </td>
                            <td class="px-4 py-3 text-[#475569]">{{ $post->category_label ?? 'Berita' }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2.5 py-0.5 text-xs rounded-md font-semibold {{ $post->isPublished() ? 'bg-emerald-50 text-emerald-800 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                    {{ $post->isPublished() ? 'Terbit' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-[#475569] whitespace-nowrap">
                                {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                            </td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @if ($post->isPublished())
                                    <a href="{{ route('posts.show', $post) }}" target="_blank" rel="noopener noreferrer"
                                       class="min-h-[44px] inline-flex items-center px-2.5 text-[#475569] hover:text-[#18181B] font-medium">Lihat</a>
                                @endif
                                <a href="{{ route('admin.posts.edit', $post) }}"
                                   class="min-h-[44px] inline-flex items-center px-2.5 text-[#5B21B6] hover:underline font-semibold">Edit</a>
                                <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Hapus artikel ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="min-h-[44px] inline-flex items-center px-2.5 text-red-700 hover:underline font-medium">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-[#475569]">Belum ada artikel atau berita.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-4">
        {{ $posts->links() }}
    </div>
@endsection
