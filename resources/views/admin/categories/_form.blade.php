<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium text-[#252238] mb-1.5">Nama Kategori</label>
        <input id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
               class="w-full min-h-[44px] rounded-md border border-[#252238]/20 px-3.5 text-sm focus:border-[#6D28D9]">
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-[#252238] mb-1.5">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  class="w-full rounded-md border border-[#252238]/20 px-3.5 py-2.5 text-sm focus:border-[#6D28D9]">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="min-h-[44px] px-5 rounded-md bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition-colors">
            Simpan Kategori
        </button>
        <a href="{{ route('admin.categories.index') }}"
           class="min-h-[44px] inline-flex items-center px-5 rounded-md border border-[#252238]/20 text-sm font-medium text-[#252238] hover:bg-[#F5F3FF]">
            Batal
        </a>
    </div>
</div>
