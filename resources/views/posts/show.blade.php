@extends('layouts.app')

@section('title', $post->title.' | GAMA MART')

@section('content')
    <article class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <nav class="text-xs text-[#475569] mb-5 flex items-center gap-2 flex-wrap">
            <a href="{{ route('home') }}" class="hover:text-[#5B21B6]">Beranda</a>
            <span>/</span>
            <a href="{{ route('posts.index') }}" class="hover:text-[#5B21B6]">Blog &amp; Berita</a>
            <span>/</span>
            <span class="text-[#18181B] font-medium truncate">{{ $post->title }}</span>
        </nav>

        <div class="bg-white rounded-3xl border border-[#E2E8F0] overflow-hidden">
            @if ($post->image)
                <div class="aspect-video bg-[#1E1035] overflow-hidden">
                    <img src="{{ asset('storage/'.$post->image) }}"
                         alt="{{ $post->title }}"
                         class="w-full h-full object-cover">
                </div>
            @endif

            <div class="p-6 sm:p-10">
                <div class="flex flex-wrap items-center gap-3 text-xs mb-4">
                    <span class="px-3 py-1 rounded-full font-semibold bg-[#EDE9FE] text-[#4C1D95]">
                        {{ $post->category_label ?? 'Berita' }}
                    </span>
                    <time datetime="{{ ($post->published_at ?? $post->created_at)?->toDateString() }}" class="text-[#475569]">
                        {{ ($post->published_at ?? $post->created_at)?->format('d M Y') }}
                    </time>
                    @if ($post->author)
                        <span class="text-[#475569]">Oleh <strong class="text-[#18181B]">{{ $post->author->name }}</strong></span>
                    @endif
                </div>

                <h1 class="text-2xl sm:text-4xl font-bold text-[#18181B] leading-tight">
                    {{ $post->title }}
                </h1>

                @if ($post->excerpt)
                    <p class="mt-4 text-base text-[#475569] leading-relaxed border-l-4 border-[#F59E0B] pl-4">
                        {{ $post->excerpt }}
                    </p>
                @endif

                <div class="mt-6 pt-6 border-t border-[#E2E8F0] text-sm sm:text-base text-[#18181B] leading-relaxed whitespace-pre-line">
                    {{ $post->content }}
                </div>

                <div class="mt-8 pt-6 border-t border-[#E2E8F0] flex flex-wrap items-center justify-between gap-3">
                    <a href="{{ route('posts.index') }}"
                       class="min-h-[44px] inline-flex items-center px-4 rounded-xl border border-[#CBD5E1] text-sm font-semibold text-[#18181B] hover:border-[#5B21B6] hover:text-[#5B21B6] transition">
                        ← Kembali ke Daftar Berita
                    </a>
                    <a href="{{ route('products.index') }}"
                       class="min-h-[44px] inline-flex items-center px-5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition">
                        Jelajahi Katalog Produk
                    </a>
                </div>
            </div>
        </div>

        @if ($recentPosts->isNotEmpty())
            <section class="mt-10">
                <h2 class="text-lg sm:text-xl font-bold text-[#18181B] mb-4">Berita Lainnya</h2>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach ($recentPosts as $item)
                        <a href="{{ route('posts.show', $item) }}"
                           class="group bg-white rounded-2xl border border-[#E2E8F0] hover:border-[#5B21B6] p-4 transition flex flex-col">
                            <span class="text-[11px] font-semibold text-[#5B21B6]">{{ $item->category_label ?? 'Berita' }}</span>
                            <h3 class="text-sm font-bold text-[#18181B] mt-1 line-clamp-2 group-hover:text-[#5B21B6]">{{ $item->title }}</h3>
                            <span class="text-xs text-[#475569] mt-auto pt-3">{{ ($item->published_at ?? $item->created_at)?->format('d M Y') }}</span>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
