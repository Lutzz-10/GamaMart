@php
    $currentType = old('type', $heroSlide->type ?? \App\Models\HeroSlide::TYPE_PROMO);
    $currentPromoTarget = old('promo_target_type', $heroSlide->promo_target_type ?? \App\Models\HeroSlide::PROMO_TARGET_PRODUCT);
    $selectedPromoProductIds = collect(old('promo_product_ids', $heroSlide->promo_product_ids ?? []))
        ->map(fn ($id) => (int) $id)
        ->all();
@endphp

<div class="space-y-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="slide-type" class="block text-sm font-semibold text-[#18181B] mb-1.5">Tipe Slide</label>
            <select id="slide-type" name="type" required
                    class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
                @foreach (\App\Models\HeroSlide::typeOptions() as $value => $label)
                    <option value="{{ $value }}" @selected($currentType === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="slide-sort-order" class="block text-sm font-semibold text-[#18181B] mb-1.5">Urutan Tampil</label>
            <input type="number" id="slide-sort-order" name="sort_order" min="0" max="999"
                   value="{{ old('sort_order', $heroSlide->sort_order ?? 1) }}"
                   class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
            <p class="mt-1 text-xs text-[#475569]">Angka lebih kecil tampil lebih dulu.</p>
            @error('sort_order') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="slide-badge" class="block text-sm font-semibold text-[#18181B] mb-1.5">Badge (Opsional)</label>
            <input type="text" id="slide-badge" name="badge" maxlength="100"
                   placeholder="Contoh: Promo Spesial / Baru Rilis / Kategori Pilihan"
                   value="{{ old('badge', $heroSlide->badge ?? '') }}"
                   class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
            @error('badge') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="slide-highlight" class="block text-sm font-semibold text-[#18181B] mb-1.5">Teks Highlight Kuning (Opsional)</label>
            <input type="text" id="slide-highlight" name="highlight_text" maxlength="120"
                   placeholder="Contoh: Diskon 30% atau Edisi Terbaru"
                   value="{{ old('highlight_text', $heroSlide->highlight_text ?? '') }}"
                   class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
            @error('highlight_text') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="slide-title" class="block text-sm font-semibold text-[#18181B] mb-1.5">Judul Utama Slide</label>
        <input type="text" id="slide-title" name="title" required maxlength="255"
               placeholder="Contoh: Promo Akhir Tahun GAMA MART"
               value="{{ old('title', $heroSlide->title ?? '') }}"
               class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
        @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="slide-subtitle" class="block text-sm font-semibold text-[#18181B] mb-1.5">Deskripsi Singkat</label>
        <textarea id="slide-subtitle" name="subtitle" rows="2" maxlength="500"
                  placeholder="Deskripsi singkat promo, diskon, produk baru, atau kategori..."
                  class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">{{ old('subtitle', $heroSlide->subtitle ?? '') }}</textarea>
        @error('subtitle') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <!-- Field Khusus Tipe Kategori -->
    <div id="field-category-wrap" class="space-y-4 {{ $currentType === \App\Models\HeroSlide::TYPE_CATEGORY ? '' : 'hidden' }}">
        <div>
            <label for="slide-category" class="block text-sm font-semibold text-[#18181B] mb-1.5">Pilih Kategori</label>
            <select id="slide-category" name="category_id"
                    class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
                <option value="">-- Pilih Kategori --</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $heroSlide->category_id ?? '') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <p class="block text-sm font-semibold text-[#18181B] mb-1">Pilih 3 Produk untuk Ditampilkan di Slide Kategori</p>
            <p class="text-xs text-[#475569] mb-2.5">Anda bisa memilih hingga 3 produk sendiri. Jika ada slot yang dikosongkan, sistem otomatis mengisi dari produk terbaru di kategori ini.</p>
            @php
                $selectedCategoryProducts = old('category_product_ids', $heroSlide->category_product_ids ?? []);
            @endphp
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                @for ($slot = 0; $slot < 3; $slot++)
                    <div>
                        <label for="category-product-{{ $slot }}" class="block text-xs font-medium text-[#475569] mb-1">Produk {{ $slot + 1 }}</label>
                        <select id="category-product-{{ $slot }}"
                                name="category_product_ids[]"
                                class="category-product-select w-full rounded-xl border border-[#CBD5E1] bg-white px-3 py-2 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
                            <option value="">-- Otomatis Terbaru --</option>
                            @foreach ($products as $product)
                                <option value="{{ $product->id }}"
                                        data-category-id="{{ $product->category_id }}"
                                        @selected((string) ($selectedCategoryProducts[$slot] ?? '') === (string) $product->id)>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endfor
            </div>
            @error('category_product_ids') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            @error('category_product_ids.*') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <!-- Field Khusus Promo / Produk Baru Rilis -->
    <div id="field-promo-wrap" class="space-y-4 {{ $currentType !== \App\Models\HeroSlide::TYPE_CATEGORY ? '' : 'hidden' }}">
        <!-- Pilihan Target Diskon/Promo (khusus tipe Promo) -->
        <div id="promo-target-section" class="space-y-4 {{ $currentType === \App\Models\HeroSlide::TYPE_PROMO ? '' : 'hidden' }}">
            <div>
                <p class="block text-sm font-semibold text-[#18181B] mb-2">Target Diskon / Promo</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <label class="flex items-center gap-2.5 rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-3.5 py-2.5 text-sm font-medium text-[#18181B] cursor-pointer hover:border-[#5B21B6]">
                        <input type="radio" name="promo_target_type" value="{{ \App\Models\HeroSlide::PROMO_TARGET_PRODUCT }}"
                               @checked($currentPromoTarget === \App\Models\HeroSlide::PROMO_TARGET_PRODUCT)
                               class="promo-target-radio text-[#5B21B6] focus:ring-[#5B21B6]">
                        <span>Pilih Produk (Bisa Banyak / Tanpa Batas)</span>
                    </label>
                    <label class="flex items-center gap-2.5 rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] px-3.5 py-2.5 text-sm font-medium text-[#18181B] cursor-pointer hover:border-[#5B21B6]">
                        <input type="radio" name="promo_target_type" value="{{ \App\Models\HeroSlide::PROMO_TARGET_CATEGORY }}"
                               @checked($currentPromoTarget === \App\Models\HeroSlide::PROMO_TARGET_CATEGORY)
                               class="promo-target-radio text-[#5B21B6] focus:ring-[#5B21B6]">
                        <span>Pilih Kategori yang Dapat Diskon</span>
                    </label>
                </div>
            </div>

            <!-- Multi-select Produk Promo Tanpa Batas -->
            <div id="promo-products-picker" class="{{ $currentPromoTarget === \App\Models\HeroSlide::PROMO_TARGET_PRODUCT ? '' : 'hidden' }}">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-2">
                    <label for="promo-product-search" class="text-sm font-semibold text-[#18181B]">
                        Pilih Produk Promo (<span id="promo-selected-count">{{ count($selectedPromoProductIds) }}</span> dipilih)
                    </label>
                    <input type="search"
                           id="promo-product-search"
                           placeholder="Cari nama produk..."
                           class="w-full sm:w-64 rounded-lg border border-[#CBD5E1] bg-white px-3 py-1.5 text-xs text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
                </div>
                <div id="promo-product-list" class="max-h-56 overflow-y-auto rounded-xl border border-[#CBD5E1] bg-[#F8FAFC] p-2.5 grid grid-cols-1 sm:grid-cols-2 gap-2">
                    @foreach ($products as $product)
                        <label data-product-name="{{ mb_strtolower($product->name) }}"
                               class="promo-product-item flex items-center gap-2.5 rounded-lg border border-[#E2E8F0] bg-white px-3 py-2 text-xs hover:border-[#5B21B6] cursor-pointer">
                            <input type="checkbox"
                                   name="promo_product_ids[]"
                                   value="{{ $product->id }}"
                                   @checked(in_array($product->id, $selectedPromoProductIds, true))
                                   class="promo-product-checkbox rounded border-[#CBD5E1] text-[#5B21B6] focus:ring-[#5B21B6]">
                            <span class="min-w-0 flex-1 truncate font-medium text-[#18181B]">{{ $product->name }}</span>
                            <span class="shrink-0 font-semibold text-[#5B21B6]">Rp{{ number_format((float) $product->price, 0, ',', '.') }}</span>
                        </label>
                    @endforeach
                </div>
                @error('promo_product_ids') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <!-- Pilihan Kategori Diskon -->
            <div id="promo-category-picker" class="{{ $currentPromoTarget === \App\Models\HeroSlide::PROMO_TARGET_CATEGORY ? '' : 'hidden' }}">
                <label for="promo-category-id" class="block text-sm font-semibold text-[#18181B] mb-1.5">Pilih Kategori yang Mendapat Diskon</label>
                <select id="promo-category-id" name="promo_category_id"
                        class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
                    <option value="">-- Pilih Kategori Diskon --</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) old('promo_category_id', $heroSlide->promo_category_id ?? '') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('promo_category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <!-- Single Product (khusus Produk Baru Rilis) -->
        <div id="single-product-section" class="{{ $currentType === \App\Models\HeroSlide::TYPE_NEW_RELEASE ? '' : 'hidden' }}">
            <label for="slide-product" class="block text-sm font-semibold text-[#18181B] mb-1.5">Tautkan Produk Baru Rilis (Opsional)</label>
            <select id="slide-product" name="product_id"
                    class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
                <option value="">-- Tidak menautkan produk spesifik --</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" @selected((string) old('product_id', $heroSlide->product_id ?? '') === (string) $product->id)>
                        {{ $product->name }} (Rp{{ number_format((float) $product->price, 0, ',', '.') }})
                    </option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-[#475569]">Jika dipilih, kartu produk akan tampil di sisi kanan slide.</p>
            @error('product_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="slide-image" class="block text-sm font-semibold text-[#18181B] mb-1.5">Gambar Banner Kanan (Opsional)</label>
            <input type="file" id="slide-image" name="image" accept="image/jpeg,image/png,image/webp"
                   class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2 text-sm text-[#18181B]">
            <p class="mt-1 text-xs text-[#475569]">Format JPG/PNG/WebP maksimal 2MB. Jika kosong dan produk dipilih, otomatis memakai foto produk.</p>
            @error('image') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror

            @if (! empty($heroSlide?->image))
                <div class="mt-2 flex items-center gap-3">
                    <img src="{{ asset('storage/'.$heroSlide->image) }}" alt="Preview gambar slide" class="h-16 w-24 rounded-lg object-cover border border-[#E2E8F0]">
                    <label class="inline-flex items-center gap-2 text-xs text-red-700">
                        <input type="checkbox" name="remove_image" value="1" class="rounded border-[#CBD5E1]">
                        Hapus gambar ini
                    </label>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div>
            <label for="slide-cta-label" class="block text-sm font-semibold text-[#18181B] mb-1.5">Teks Tombol CTA (Opsional)</label>
            <input type="text" id="slide-cta-label" name="cta_label" maxlength="80"
                   placeholder="Contoh: Cek Promo / Beli Sekarang"
                   value="{{ old('cta_label', $heroSlide->cta_label ?? '') }}"
                   class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
            @error('cta_label') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="slide-cta-url" class="block text-sm font-semibold text-[#18181B] mb-1.5">Link Tujuan Tombol (Opsional)</label>
            <input type="text" id="slide-cta-url" name="cta_url" maxlength="255"
                   placeholder="Contoh: /products atau https://..."
                   value="{{ old('cta_url', $heroSlide->cta_url ?? '') }}"
                   class="w-full rounded-xl border border-[#CBD5E1] bg-white px-3.5 py-2.5 text-sm text-[#18181B] focus:border-[#5B21B6] focus:outline-none">
            @error('cta_url') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex items-center gap-2.5 pt-1">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" id="slide-active" name="is_active" value="1"
               @checked(old('is_active', $heroSlide->is_active ?? true))
               class="h-4 w-4 rounded border-[#CBD5E1] text-[#5B21B6] focus:ring-[#5B21B6]">
        <label for="slide-active" class="text-sm font-medium text-[#18181B]">Tampilkan slide ini di Hero Banner beranda</label>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const typeSelect = document.getElementById('slide-type');
    const categoryWrap = document.getElementById('field-category-wrap');
    const promoWrap = document.getElementById('field-promo-wrap');
    const categorySelect = document.getElementById('slide-category');
    const categoryProductSelects = Array.from(document.querySelectorAll('.category-product-select'));
    const promoTargetSection = document.getElementById('promo-target-section');
    const singleProductSection = document.getElementById('single-product-section');
    const promoTargetRadios = Array.from(document.querySelectorAll('.promo-target-radio'));
    const promoProductsPicker = document.getElementById('promo-products-picker');
    const promoCategoryPicker = document.getElementById('promo-category-picker');
    const promoSearchInput = document.getElementById('promo-product-search');
    const promoItems = Array.from(document.querySelectorAll('.promo-product-item'));
    const promoCheckboxes = Array.from(document.querySelectorAll('.promo-product-checkbox'));
    const promoSelectedCount = document.getElementById('promo-selected-count');

    if (!typeSelect || !categoryWrap || !promoWrap) {
        return;
    }

    const syncFields = () => {
        const typeVal = typeSelect.value;
        const isCategory = typeVal === '{{ \App\Models\HeroSlide::TYPE_CATEGORY }}';
        const isPromo = typeVal === '{{ \App\Models\HeroSlide::TYPE_PROMO }}';

        categoryWrap.classList.toggle('hidden', !isCategory);
        promoWrap.classList.toggle('hidden', isCategory);
        promoTargetSection?.classList.toggle('hidden', !isPromo);
        singleProductSection?.classList.toggle('hidden', isCategory || isPromo);
    };

    const syncPromoTarget = () => {
        const checked = promoTargetRadios.find((r) => r.checked);
        const isCatTarget = checked?.value === '{{ \App\Models\HeroSlide::PROMO_TARGET_CATEGORY }}';
        promoProductsPicker?.classList.toggle('hidden', isCatTarget);
        promoCategoryPicker?.classList.toggle('hidden', !isCatTarget);
    };

    const updatePromoCount = () => {
        if (!promoSelectedCount) {
            return;
        }
        const count = promoCheckboxes.filter((cb) => cb.checked).length;
        promoSelectedCount.textContent = String(count);
    };

    promoSearchInput?.addEventListener('input', () => {
        const q = promoSearchInput.value.trim().toLowerCase();
        promoItems.forEach((item) => {
            const name = item.getAttribute('data-product-name') || '';
            item.classList.toggle('hidden', q !== '' && !name.includes(q));
        });
    });

    promoCheckboxes.forEach((cb) => cb.addEventListener('change', updatePromoCount));
    promoTargetRadios.forEach((radio) => radio.addEventListener('change', syncPromoTarget));

    const filterCategoryProducts = () => {
        if (!categorySelect) {
            return;
        }
        const selectedCategoryId = categorySelect.value;

        categoryProductSelects.forEach((selectEl) => {
            Array.from(selectEl.options).forEach((option) => {
                if (!option.value) {
                    option.hidden = false;
                    return;
                }
                const matches = !selectedCategoryId || option.getAttribute('data-category-id') === selectedCategoryId;
                option.hidden = !matches;
                if (!matches && option.selected) {
                    selectEl.value = '';
                }
            });
        });
    };

    typeSelect.addEventListener('change', syncFields);
    categorySelect?.addEventListener('change', filterCategoryProducts);
    syncFields();
    syncPromoTarget();
    updatePromoCount();
    filterCategoryProducts();
});
</script>
@endpush
