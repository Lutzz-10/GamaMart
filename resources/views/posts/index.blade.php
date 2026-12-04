@extends('layouts.app')

@section('title', 'Blog & Berita | GAMA MART')

@section('content')
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <div class="rounded-2xl bg-[#1E1035] border border-[#3B1F6E] p-6 sm:p-8 mb-6">
            <h1 class="text-2xl sm:text-3xl font-bold text-white">Blog &amp; Berita GAMA MART</h1>
            <p class="text-sm text-slate-300 mt-1">
                Informasi produk terbaru, tips belanja cerdas, serta panduan bertransaksi di GAMA MART.
            </p>
        </div>

        <form method="GET" action="{{ route('posts.index') }}"
              class="bg-white rounded-2xl border border-[#E2E8F0] p-4 mb-6 flex flex-col sm:flex-row gap-3">
            <label for="blog-search" class="sr-only">Cari artikel</label>
            <input id="blog-search"
                   type="search"
                   name="search"
                   value="{{ $search }}"
                   placeholder="Cari judul atau topik berita..."
                   class="flex-1 min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">

            <label for="blog-label" class="sr-only">Filter kategori berita</label>
            <select id="blog-label"
                    name="label"
                    class="min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm bg-white focus:border-[#5B21B6] outline-none">
                <option value="">Semua Topik</option>
                @foreach ($labels as $itemLabel)
                    <option value="{{ $itemLabel }}" @selected($label === $itemLabel)>{{ $itemLabel }}</option>
                @endforeach
            </select>

            <div class="flex gap-2">
                <button type="submit"
                        class="min-h-[44px] px-5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition">
                    Cari
                </button>
                @if ($search !== '' || $label !== '')
                    <a href="{{ route('posts.index') }}"
                       class="min-h-[44px] inline-flex items-center px-4 rounded-xl border border-[#CBD5E1] text-sm text-[#475569] hover:bg-slate-50">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
            @forelse ($posts as $post)
                <article class="group bg-white rounded-2xl border border-[#E2E8F0] hover:border-[#5B21B6]/60 hover:shadow-md transition-all duration-200 overflow-hidden flex flex-col">
                    <a href="{{ route('posts.show', $post) }}" class="block aspect-video bg-[#1E1035] overflow-hidden">
                        @if ($post->image)
                            <img src="{{ asset('storage/'.$post->image) }}"
                                 alt="{{ $post->title }}"
                                 class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-200 px-4 text-center">
                                <svg class="w-10 h-10 text-[#F59E0B] mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M4 22h16a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2H8a2 2 0 0 0-2 2v16a2 2 0 0 1-2 2Zm0 0a2 2 0 0 1-2-2v-9c0-1.1.9-2 2-2h2"/>
                                    <path d="M10 6h8"/>
                                    <path d="M10 10h8"/>
                                    <path d="M10 14h5"/>
                                </svg>
                                <span class="text-xs font-semibold tracking-wider text-slate-300 uppercase">{{ $post->category_label ?? 'Berita' }}</span>
                            </div>
                        @endif
                    </a>

                    <div class="p-5 flex-1 flex flex-col">
                        <div class="flex items-center justify-between gap-2 text-xs mb-2.5">
                            <span class="px-2.5 py-0.5 rounded-full font-semibold bg-[#EDE9FE] text-[#4C1D95]">
                                {{ $post->category_label ?? 'Berita' }}
                            </span>
                            <time datetime="{{ ($post->published_at ?? $post->created_at)?->toDateString() }}" class="text-[#475569]">
                                {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                            </time>
                        </div>

                        <h2 class="text-base font-bold text-[#18181B] line-clamp-2 group-hover:text-[#5B21B6] transition">
                            <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
                        </h2>

                        <p class="mt-2 text-sm text-[#475569] line-clamp-3 leading-relaxed">
                            {{ $post->excerpt }}
                        </p>

                        <div class="mt-auto pt-4">
                            <a href="{{ route('posts.show', $post) }}"
                               class="inline-flex items-center text-xs font-semibold text-[#5B21B6] hover:text-[#4C1D95] hover:underline">
                                Baca Artikel →
                            </a>
                        </div>
                    </div>
                </article>
            @empty
                <div class="col-span-full bg-white rounded-2xl border border-dashed border-[#CBD5E1] p-12 text-center">
                    <p class="text-base font-semibold text-[#18181B]">Belum ada artikel ditemukan</p>
                    <p class="text-sm text-[#475569] mt-1">Coba kata kunci lain atau lihat kembali nanti.</p>
                </div>
            @endforelse
        </div>

        <div class="mt-8">
            {{ $posts->links() }}
        </div>
    </section>
@endsection
