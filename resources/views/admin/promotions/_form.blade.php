@php
    $targetType = old('target_type', $promotion->target_type ?? \App\Models\Promotion::TARGET_PRODUCT);
    $selectedProductIds = collect(old('product_ids', isset($promotion) ? $promotion->products->modelKeys() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    $selectedCategoryIds = collect(old('category_ids', isset($promotion) ? $promotion->categories->modelKeys() : []))
        ->map(fn ($id) => (int) $id)
        ->all();
    $startsAt = isset($promotion)
        ? $promotion->starts_at?->copy()->timezone(\App\Models\Promotion::TIMEZONE)->format('Y-m-d\TH:i')
        : '';
    $endsAt = isset($promotion)
        ? $promotion->ends_at?->copy()->timezone(\App\Models\Promotion::TIMEZONE)->format('Y-m-d\TH:i')
        : '';
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="block text-sm font-medium text-[#18181B] mb-1.5">Nama Promo</label>
        <input id="name" type="text" name="name" value="{{ old('name', $promotion->name ?? '') }}" required
               class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
        @error('name')
            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 space-y-4">
        <div>
            <label for="target_type" class="block text-sm font-medium text-[#18181B] mb-1.5">Terapkan Promo Ke</label>
            <select id="target_type" name="target_type" required
                    class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
                <option value="product" @selected($targetType === 'product')>Produk tertentu</option>
                <option value="category" @selected($targetType === 'category')>Kategori tertentu</option>
            </select>
            @error('target_type')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div id="product-target" class="{{ $targetType === 'product' ? '' : 'hidden' }}">
            <label for="product_ids" class="block text-sm font-medium text-[#18181B] mb-1.5">Produk GAMA MART</label>
            <select id="product_ids" name="product_ids[]" multiple size="6"
                    class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" @selected(in_array($product->id, $selectedProductIds, true))>
                        {{ $product->name }} (Rp {{ number_format((float) $product->price, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-[#475569]">Pilih satu atau beberapa produk. Gunakan Ctrl (Windows) atau Command (Mac) untuk memilih lebih dari satu.</p>
            @error('product_ids')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
            @error('product_ids.*')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div id="category-target" class="{{ $targetType === 'category' ? '' : 'hidden' }}">
            <label for="category_ids" class="block text-sm font-medium text-[#18181B] mb-1.5">Kategori</label>
            <select id="category_ids" name="category_ids[]" multiple size="6"
                    class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(in_array($category->id, $selectedCategoryIds, true))>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-[#475569]">Pilih satu atau beberapa kategori.</p>
            @error('category_ids')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
            @error('category_ids.*')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <p class="text-xs text-[#475569]">Promo kategori mengubah harga produk milik GAMA MART di kategori tersebut. Harga affiliate mengikuti marketplace.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="discount_type" class="block text-sm font-medium text-[#18181B] mb-1.5">Jenis Diskon</label>
            <select id="discount_type" name="discount_type" required
                    class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
                <option value="percentage" @selected(old('discount_type', $promotion->discount_type ?? '') === 'percentage')>Persentase (%)</option>
                <option value="fixed" @selected(old('discount_type', $promotion->discount_type ?? '') === 'fixed')>Potongan harga (Rp)</option>
            </select>
            @error('discount_type')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="discount_value" class="block text-sm font-medium text-[#18181B] mb-1.5">Nilai Diskon</label>
            <input id="discount_value" type="number" name="discount_value" min="0.01" step="0.01"
                   value="{{ old('discount_value', $promotion->discount_value ?? '') }}" required
                   class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
            @error('discount_value')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div>
        <h3 class="text-sm font-semibold text-[#18181B]">Jadwal Promo (WIB)</h3>
        <p class="mt-1 text-xs text-[#475569]">Waktu menggunakan WIB. Kosongkan tanggal mulai agar promo langsung berlaku, dan kosongkan tanggal akhir agar promo tidak memiliki batas waktu.</p>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="starts_at" class="block text-sm font-medium text-[#18181B] mb-1.5">Mulai</label>
            <input id="starts_at" type="datetime-local" name="starts_at" value="{{ old('starts_at', $startsAt) }}"
                   class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
            @error('starts_at')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="ends_at" class="block text-sm font-medium text-[#18181B] mb-1.5">Berakhir</label>
            <input id="ends_at" type="datetime-local" name="ends_at" value="{{ old('ends_at', $endsAt) }}"
                   class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
            @error('ends_at')
                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <label for="is_active" class="min-h-[44px] inline-flex items-center gap-3 text-sm font-medium text-[#18181B]">
        <input id="is_active" type="checkbox" name="is_active" value="1"
               @checked(old('is_active', $promotion->is_active ?? true))
               class="h-4 w-4 rounded border-[#CBD5E1] text-[#5B21B6] focus:ring-[#5B21B6]">
        <span>Promo aktif</span>
    </label>

    <div class="flex flex-wrap items-center gap-3 pt-2">
        <button type="submit"
                class="min-h-[44px] px-5 rounded-xl bg-[#5B21B6] hover:bg-[#4C1D95] text-white text-sm font-semibold transition-colors">
            Simpan Promo
        </button>
        <a href="{{ route('admin.promotions.index') }}"
           class="min-h-[44px] inline-flex items-center px-5 rounded-xl border border-[#CBD5E1] text-sm font-medium text-[#18181B] hover:bg-[#EDE9FE]/50">
            Batal
        </a>
    </div>
</div>

@push('scripts')
    <script>
        (function () {
            const targetType = document.getElementById('target_type');
            const productTarget = document.getElementById('product-target');
            const categoryTarget = document.getElementById('category-target');
            const productSelect = document.getElementById('product_ids');
            const categorySelect = document.getElementById('category_ids');

            function syncTargetFields() {
                const isProductTarget = targetType.value === 'product';
                productTarget.classList.toggle('hidden', !isProductTarget);
                categoryTarget.classList.toggle('hidden', isProductTarget);
                productSelect.disabled = !isProductTarget;
                categorySelect.disabled = isProductTarget;
                productSelect.required = isProductTarget;
                categorySelect.required = !isProductTarget;
            }

            targetType.addEventListener('change', syncTargetFields);
            syncTargetFields();
        })();
    </script>
@endpush
