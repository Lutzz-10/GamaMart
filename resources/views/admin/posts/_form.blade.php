<div class="space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="md:col-span-2">
            <label for="title" class="block text-sm font-medium text-[#18181B] mb-1.5">Judul Artikel / Berita</label>
            <input id="title" type="text" name="title" value="{{ old('title', $post->title ?? '') }}" required
                   class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
        </div>

        <div>
            <label for="category_label" class="block text-sm font-medium text-[#18181B] mb-1.5">Topik / Label</label>
            <input id="category_label" type="text" name="category_label" value="{{ old('category_label', $post->category_label ?? 'Berita') }}"
                   placeholder="Contoh: Tips Belanja, Promo"
                   class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="status" class="block text-sm font-medium text-[#18181B] mb-1.5">Status Publikasi</label>
            <select id="status" name="status" required
                    class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm bg-white focus:border-[#5B21B6] outline-none">
                <option value="published" @selected(old('status', $post->status ?? 'published') === 'published')>Terbitkan Sekarang</option>
                <option value="draft" @selected(old('status', $post->status ?? '') === 'draft')>Simpan sebagai Draft</option>
            </select>
        </div>

        <div>
            <label for="image" class="block text-sm font-medium text-[#18181B] mb-1.5">Gambar Sampul (Opsional)</label>
            <input id="image" type="file" name="image" accept="image/*"
                   class="block w-full text-sm text-[#475569] file:mr-4 file:min-h-[44px] file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#EDE9FE] file:text-[#4C1D95] hover:file:bg-purple-200">
        </div>
    </div>

    @if (! empty($post?->image))
        <img src="{{ asset('storage/'.$post->image) }}" alt="{{ $post->title }}" width="160" height="90"
             class="w-40 aspect-video rounded-xl object-cover border border-[#E2E8F0]">
    @endif

    <div>
        <label for="excerpt" class="block text-sm font-medium text-[#18181B] mb-1.5">Ringkasan Singkat (Opsional)</label>
        <textarea id="excerpt" name="excerpt" rows="2"
                  placeholder="Ringkasan yang tampil di kartu berita halaman awal..."
                  class="w-full rounded-xl border border-[#CBD5E1] px-3.5 py-2.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">{{ old('excerpt', $post->excerpt ?? '') }}</textarea>
    </div>

    <div>
        <label for="content" class="block text-sm font-medium text-[#18181B] mb-1.5">Isi Artikel / Berita</label>
        <textarea id="content" name="content" rows="8" required
                  class="w-full rounded-xl border border-[#CBD5E1] px-3.5 py-2.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">{{ old('content', $post->content ?? '') }}</textarea>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="min-h-[44px] px-5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
            Simpan Artikel
        </button>
        <a href="{{ route('admin.posts.index') }}"
           class="min-h-[44px] inline-flex items-center px-5 rounded-xl border border-[#CBD5E1] text-sm font-medium text-[#18181B] hover:bg-[#EDE9FE]/50">
            Batal
        </a>
    </div>
</div>
