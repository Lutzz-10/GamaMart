<div class="space-y-4">
    <div>
        <label for="name" class="block text-sm font-medium mb-1">Nama Kategori</label>
        <input id="name" type="text" name="name" value="{{ old('name', $category->name ?? '') }}" required
               class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">
    </div>

    <div>
        <label for="description" class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea id="description" name="description" rows="3"
                  class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:border-[#6D28D9] focus:ring-2 focus:ring-[#A78BFA]/40 outline-none">{{ old('description', $category->description ?? '') }}</textarea>
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="px-5 py-2.5 rounded-lg bg-[#6D28D9] hover:bg-purple-800 text-white text-sm font-semibold transition">
            Simpan
        </button>
        <a href="{{ route('admin.categories.index') }}"
           class="px-5 py-2.5 rounded-lg border border-gray-300 text-sm font-medium text-gray-700 hover:bg-gray-50">
            Batal
        </a>
    </div>
</div>
