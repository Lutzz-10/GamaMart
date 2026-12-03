@php
    $selectedType = old('type', $product->type ?? 'own');
@endphp

<div class="space-y-4">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="name" class="block text-sm font-medium text-[#18181B] mb-1.5">Nama Produk</label>
            <input id="name" type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
                   class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
        </div>

        <div>
            <label for="category_id" class="block text-sm font-medium text-[#18181B] mb-1.5">Kategori</label>
            <select id="category_id" name="category_id" required
                    class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm bg-white focus:border-[#5B21B6] outline-none">
                <option value="">Pilih Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div>
            <label for="type" class="block text-sm font-medium text-[#18181B] mb-1.5">Jenis Produk</label>
            <select id="type" name="type" required
                    class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm bg-white focus:border-[#5B21B6] outline-none">
                <option value="own" @selected($selectedType === 'own')>Produk Sendiri</option>
                <option value="affiliate" @selected($selectedType === 'affiliate')>Produk Affiliate</option>
            </select>
        </div>

        <div>
            <label for="price" class="block text-sm font-medium text-[#18181B] mb-1.5">Harga (Rp)</label>
            <input id="price" type="number" name="price" min="0" step="100" value="{{ old('price', isset($product) ? (int) $product->price : '') }}" required
                   class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
        </div>

        <div>
            <label for="status" class="block text-sm font-medium text-[#18181B] mb-1.5">Status</label>
            <select id="status" name="status" required
                    class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm bg-white focus:border-[#5B21B6] outline-none">
                <option value="active" @selected(old('status', $product->status ?? 'active') === 'active')>Aktif</option>
                <option value="inactive" @selected(old('status', $product->status ?? '') === 'inactive')>Nonaktif</option>
            </select>
        </div>
    </div>

    <div id="own-fields" class="{{ $selectedType === 'own' ? '' : 'hidden' }}">
        <label for="stock" class="block text-sm font-medium text-[#18181B] mb-1.5">Stok Produk</label>
        <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}"
               class="w-full md:w-1/3 min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
    </div>

    <div id="affiliate-fields" class="grid grid-cols-1 md:grid-cols-2 gap-4 {{ $selectedType === 'affiliate' ? '' : 'hidden' }}">
        <div>
            <label for="affiliate_store" class="block text-sm font-medium text-[#18181B] mb-1.5">Nama Marketplace / Penjual</label>
            <input id="affiliate_store" type="text" name="affiliate_store" value="{{ old('affiliate_store', $product->affiliate_store ?? '') }}"
                   placeholder="Contoh: Shopee, Tokopedia"
                   class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
        </div>

        <div>
            <label for="affiliate_url" class="block text-sm font-medium text-[#18181B] mb-1.5">Tautan Affiliate (URL)</label>
            <input id="affiliate_url" type="url" name="affiliate_url" value="{{ old('affiliate_url', $product->affiliate_url ?? '') }}"
                   placeholder="https://..."
                   class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
        </div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-[#18181B] mb-1.5">Deskripsi Produk</label>
        <textarea id="description" name="description" rows="4" required
                  class="w-full rounded-xl border border-[#CBD5E1] px-3.5 py-2.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-[#18181B] mb-1.5">Foto Produk (Opsional)</label>
        <input id="image" type="file" name="image" accept="image/*"
               class="block w-full text-sm text-[#475569] file:mr-4 file:min-h-[44px] file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#EDE9FE] file:text-[#4C1D95] hover:file:bg-purple-200">
        @if (! empty($product?->image))
            <img src="{{ asset('storage/'.$product->image) }}" alt="{{ $product->name }}" width="96" height="96"
                 class="mt-3 w-24 h-24 rounded-xl object-cover border border-[#E2E8F0]">
        @endif
    </div>

    <div class="flex items-center gap-3 pt-2">
        <button type="submit"
                class="min-h-[44px] px-5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
            Simpan Produk
        </button>
        <a href="{{ route('admin.products.index') }}"
           class="min-h-[44px] inline-flex items-center px-5 rounded-xl border border-[#CBD5E1] text-sm font-medium text-[#18181B] hover:bg-[#EDE9FE]/50">
            Batal
        </a>
    </div>
</div>

@push('scripts')
<script>
    document.getElementById('type')?.addEventListener('change', function (event) {
        const isOwn = event.target.value === 'own';
        document.getElementById('own-fields').classList.toggle('hidden', !isOwn);
        document.getElementById('affiliate-fields').classList.toggle('hidden', isOwn);
    });
</script>
@endpush
