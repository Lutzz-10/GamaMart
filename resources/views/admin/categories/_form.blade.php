<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-[#18181B] mb-1.5">Nama Kategori</label>
        <input id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
               class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-[#18181B] mb-1.5">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  class="w-full rounded-xl border border-[#CBD5E1] px-3.5 py-2.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="min-h-[44px] px-5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
            Simpan Kategori
        </button>
        <a href="{{ route('admin.categories.index') }}"
           class="min-h-[44px] inline-flex items-center px-5 rounded-xl border border-[#CBD5E1] text-sm font-medium text-[#18181B] hover:bg-[#EDE9FE]/50">
            Batal
        </a>
    </div>
</div>
