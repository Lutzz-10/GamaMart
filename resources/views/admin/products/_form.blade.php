@php
    $selectedType = old('type', $product->type ?? 'own');
    $selectedCategoryId = (int) old('category_id', $product->category_id ?? 0);
    $isFashionSelected = $selectedType === 'own' && in_array($selectedCategoryId, $fashionCategoryIds ?? [], true);
    $selectedFashionType = old('fashion_type', $product->fashion_type ?? 'baju');

    $initialSizes = old('sizes');
    if (! is_array($initialSizes)) {
        $existingSizeStocks = $product->size_stocks ?? [];
        if (is_array($existingSizeStocks) && count($existingSizeStocks) > 0) {
            $initialSizes = collect($existingSizeStocks)
                ->map(fn ($qty, $label) => ['label' => (string) $label, 'stock' => (int) $qty])
                ->values()
                ->all();
        } else {
            $initialSizes = [
                ['label' => 'S', 'stock' => 0],
                ['label' => 'M', 'stock' => 0],
                ['label' => 'L', 'stock' => 0],
                ['label' => 'XL', 'stock' => 0],
            ];
        }
    }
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
                    <option value="{{ $category->id }}" @selected($selectedCategoryId === $category->id)>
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

    <!-- Stok Tunggal (Non-Fashion Own Product) -->
    <div id="own-fields" class="{{ $selectedType === 'own' && ! $isFashionSelected ? '' : 'hidden' }}">
        <label for="stock" class="block text-sm font-medium text-[#18181B] mb-1.5">Stok Produk</label>
        <input id="stock" type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}"
               class="w-full md:w-1/3 min-h-[44px] rounded-xl border border-[#CBD5E1] px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
    </div>

    <!-- Ukuran, Stok per Ukuran & Size Chart (Fashion Own Product) -->
    <div id="fashion-size-fields" class="rounded-2xl border border-[#5B21B6]/25 bg-[#F8FAFC] p-5 space-y-5 {{ $isFashionSelected ? '' : 'hidden' }}">
        <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E2E8F0] pb-3">
            <div>
                <h3 class="text-sm font-bold text-[#18181B]">Pengaturan Ukuran &amp; Size Chart (Fashion)</h3>
                <p class="text-xs text-[#475569]">Tentukan rentang ukuran, stok per ukuran, dan unggah foto size chart.</p>
            </div>
            <span class="px-2.5 py-1 rounded-lg bg-[#EDE9FE] text-[#4C1D95] text-xs font-semibold">
                Total Stok: <span id="fashion-total-stock">0</span> unit
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
            <div>
                <label for="fashion_type" class="block text-xs font-semibold text-[#18181B] mb-1.5">Tipe Produk Fashion</label>
                <select id="fashion_type" name="fashion_type"
                        class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 text-sm bg-white focus:border-[#5B21B6] outline-none">
                    <option value="baju" @selected($selectedFashionType === 'baju')>Baju / Atasan (XS - 3XL)</option>
                    <option value="celana" @selected($selectedFashionType === 'celana')>Celana / Bawahan (Angka)</option>
                    <option value="sepatu" @selected($selectedFashionType === 'sepatu')>Sepatu / Alas Kaki (Angka)</option>
                    <option value="custom" @selected($selectedFashionType === 'custom')>Kustom (Input Bebas)</option>
                </select>
            </div>

            <div id="range-controls" class="md:col-span-3 grid grid-cols-1 sm:grid-cols-3 gap-3 items-end">
                <div>
                    <label for="size_from" class="block text-xs font-semibold text-[#18181B] mb-1.5">Dari Ukuran</label>
                    <select id="size_from_letter" class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 text-sm bg-white focus:border-[#5B21B6] outline-none"></select>
                    <input id="size_from_number" type="number" min="1" max="99" value="38"
                           class="hidden w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 text-sm bg-white focus:border-[#5B21B6] outline-none">
                </div>
                <div>
                    <label for="size_to" class="block text-xs font-semibold text-[#18181B] mb-1.5">Sampai Ukuran</label>
                    <select id="size_to_letter" class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 text-sm bg-white focus:border-[#5B21B6] outline-none"></select>
                    <input id="size_to_number" type="number" min="1" max="99" value="43"
                           class="hidden w-full min-h-[44px] rounded-xl border border-[#CBD5E1] px-3 text-sm bg-white focus:border-[#5B21B6] outline-none">
                </div>
                <div>
                    <button type="button" id="apply-size-range"
                            class="w-full min-h-[44px] px-4 rounded-xl bg-[#EDE9FE] hover:bg-purple-200 text-[#4C1D95] text-xs font-bold transition">
                        Terapkan Rentang Ukuran
                    </button>
                </div>
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between mb-2">
                <span class="text-xs font-semibold text-[#18181B]">Daftar Ukuran &amp; Stok</span>
                <button type="button" id="add-custom-size"
                        class="text-xs font-semibold text-[#5B21B6] hover:underline">
                    + Tambah Baris Ukuran
                </button>
            </div>
            <div id="size-rows-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-2.5"></div>
        </div>

        <div>
            <label for="size_chart_image" class="block text-sm font-medium text-[#18181B] mb-1.5">
                Foto Size Chart <span class="text-red-600">{{ ! empty($product?->size_chart_image) ? '(Opsional jika tidak diganti)' : '* (Wajib)' }}</span>
            </label>
            <input id="size_chart_image" type="file" name="size_chart_image" accept="image/*"
                   class="block w-full text-sm text-[#475569] file:mr-4 file:min-h-[44px] file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#5B21B6] file:text-white hover:file:bg-[#4C1D95]">
            @if (! empty($product?->size_chart_image))
                <div class="mt-3">
                    <p class="text-xs text-[#475569] mb-1">Size Chart saat ini:</p>
                    <img src="{{ asset('storage/'.$product->size_chart_image) }}" alt="Size Chart {{ $product->name }}" width="160" height="120"
                         class="w-40 h-auto rounded-xl object-cover border border-[#E2E8F0]">
                </div>
            @endif
        </div>
    </div>

    <div id="affiliate-fields" class="rounded-2xl border border-[#E2E8F0] bg-[#F8FAFC] p-4 space-y-4 {{ $selectedType === 'affiliate' ? '' : 'hidden' }}">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label for="affiliate_store" class="block text-sm font-medium text-[#18181B] mb-1.5">Nama Marketplace / Penjual</label>
                <input id="affiliate_store" type="text" name="affiliate_store" value="{{ old('affiliate_store', $product->affiliate_store ?? '') }}"
                       placeholder="Contoh: Shopee, Tokopedia"
                       class="w-full min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
            </div>

            <div>
                <label for="affiliate_url" class="block text-sm font-medium text-[#18181B] mb-1.5">Tautan Affiliate (URL)</label>
                <div class="flex flex-col sm:flex-row gap-2">
                    <input id="affiliate_url" type="url" name="affiliate_url" value="{{ old('affiliate_url', $product->affiliate_url ?? '') }}"
                           placeholder="https://..."
                           class="flex-1 min-h-[44px] rounded-xl border border-[#CBD5E1] bg-white px-3.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">
                    <button type="button" id="fetch-affiliate-btn"
                            class="min-h-[44px] px-4 rounded-xl bg-[#EDE9FE] hover:bg-purple-200 disabled:opacity-60 text-[#4C1D95] text-sm font-semibold whitespace-nowrap transition-colors">
                        Ambil Data Otomatis
                    </button>
                </div>
            </div>
        </div>

        <div id="affiliate-fetch-alert" class="hidden rounded-xl px-4 py-3 text-sm" role="status" aria-live="polite"></div>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-[#18181B] mb-1.5">Deskripsi Produk</label>
        <textarea id="description" name="description" rows="4" required
                  class="w-full rounded-xl border border-[#CBD5E1] px-3.5 py-2.5 text-sm focus:border-[#5B21B6] focus:ring-2 focus:ring-[#5B21B6]/20 outline-none">{{ old('description', $product->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="image" class="block text-sm font-medium text-[#18181B] mb-1.5">Foto Produk (Opsional)</label>
        <input type="hidden" id="affiliate_image_url" name="affiliate_image_url" value="{{ old('affiliate_image_url', '') }}">
        <input id="image" type="file" name="image" accept="image/*"
               class="block w-full text-sm text-[#475569] file:mr-4 file:min-h-[44px] file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-[#EDE9FE] file:text-[#4C1D95] hover:file:bg-purple-200">
        <div id="affiliate-image-preview-wrap" class="{{ old('affiliate_image_url') ? 'mt-3 flex items-center gap-3' : 'hidden mt-3 flex items-center gap-3' }}">
            <img id="affiliate-image-preview" src="{{ old('affiliate_image_url', '') }}" alt="Pratinjau foto otomatis" width="96" height="96"
                 class="w-24 h-24 rounded-xl object-cover border border-[#E2E8F0]">
            <div class="space-y-1">
                <p class="text-xs font-medium text-[#475569]">Foto diambil otomatis dari tautan affiliate.</p>
                <button type="button" id="clear-affiliate-image"
                        class="min-h-[36px] px-3 rounded-lg border border-[#CBD5E1] text-xs font-semibold text-[#18181B] hover:bg-[#F1F5F9]">
                    Hapus Foto Otomatis
                </button>
            </div>
        </div>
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
    (function () {
        const fashionCategoryIds = @json($fashionCategoryIds ?? []);
        const letterScale = ['XS', 'S', 'M', 'L', 'XL', 'XXL', '3XL'];
        const initialSizes = @json($initialSizes);

        const typeEl = document.getElementById('type');
        const categoryEl = document.getElementById('category_id');
        const ownFields = document.getElementById('own-fields');
        const affiliateFields = document.getElementById('affiliate-fields');
        const fashionFields = document.getElementById('fashion-size-fields');

        const fashionTypeEl = document.getElementById('fashion_type');
        const rangeControls = document.getElementById('range-controls');
        const fromLetter = document.getElementById('size_from_letter');
        const toLetter = document.getElementById('size_to_letter');
        const fromNumber = document.getElementById('size_from_number');
        const toNumber = document.getElementById('size_to_number');
        const applyRangeBtn = document.getElementById('apply-size-range');
        const addCustomBtn = document.getElementById('add-custom-size');
        const container = document.getElementById('size-rows-container');
        const totalStockEl = document.getElementById('fashion-total-stock');
        const sizeChartInput = document.getElementById('size_chart_image');
        const hasExistingSizeChart = @json(! empty($product?->size_chart_image));

        letterScale.forEach((size) => {
            fromLetter.add(new Option(size, size));
            toLetter.add(new Option(size, size));
        });
        fromLetter.value = 'S';
        toLetter.value = 'XL';

        function isFashionOwnActive() {
            const isOwn = typeEl?.value === 'own';
            const catId = parseInt(categoryEl?.value || '0', 10);
            return isOwn && fashionCategoryIds.includes(catId);
        }

        function updateTotalStock() {
            let sum = 0;
            container.querySelectorAll('input[data-size-stock]').forEach((input) => {
                sum += Math.max(0, parseInt(input.value || '0', 10));
            });
            totalStockEl.textContent = sum;
        }

        function reindexRows() {
            const rows = container.querySelectorAll('[data-size-row]');
            rows.forEach((row, idx) => {
                row.querySelector('[data-size-label]').name = `sizes[${idx}][label]`;
                row.querySelector('[data-size-stock]').name = `sizes[${idx}][stock]`;
            });
            updateTotalStock();
        }

        function addSizeRow(label = '', stock = 0) {
            const row = document.createElement('div');
            row.setAttribute('data-size-row', '');
            row.className = 'flex items-center gap-2 bg-white rounded-xl border border-[#E2E8F0] p-2.5';

            const labelInput = document.createElement('input');
            labelInput.type = 'text';
            labelInput.required = true;
            labelInput.placeholder = 'Ukuran';
            labelInput.value = label;
            labelInput.setAttribute('data-size-label', '');
            labelInput.className = 'w-20 min-h-[38px] rounded-lg border border-[#CBD5E1] px-2.5 text-sm font-semibold text-[#18181B] focus:border-[#5B21B6] outline-none';

            const stockInput = document.createElement('input');
            stockInput.type = 'number';
            stockInput.min = '0';
            stockInput.required = true;
            stockInput.placeholder = 'Stok';
            stockInput.value = stock;
            stockInput.setAttribute('data-size-stock', '');
            stockInput.className = 'flex-1 min-w-0 min-h-[38px] rounded-lg border border-[#CBD5E1] px-2.5 text-sm focus:border-[#5B21B6] outline-none';
            stockInput.addEventListener('input', updateTotalStock);

            const removeBtn = document.createElement('button');
            removeBtn.type = 'button';
            removeBtn.title = 'Hapus ukuran';
            removeBtn.setAttribute('aria-label', 'Hapus ukuran');
            removeBtn.textContent = '×';
            removeBtn.className = 'w-8 h-8 rounded-lg text-red-600 hover:bg-red-50 font-bold text-base shrink-0';
            removeBtn.addEventListener('click', () => {
                if (container.querySelectorAll('[data-size-row]').length > 1) {
                    row.remove();
                    reindexRows();
                }
            });

            row.appendChild(labelInput);
            row.appendChild(stockInput);
            row.appendChild(removeBtn);
            container.appendChild(row);
        }

        function syncFashionTypeInputs(applyDefaultRange = false) {
            const mode = fashionTypeEl.value;
            const isLetter = mode === 'baju';
            const isCustom = mode === 'custom';

            rangeControls.classList.toggle('hidden', isCustom);
            fromLetter.classList.toggle('hidden', !isLetter);
            toLetter.classList.toggle('hidden', !isLetter);
            fromNumber.classList.toggle('hidden', isLetter);
            toNumber.classList.toggle('hidden', isLetter);

            if (applyDefaultRange) {
                if (mode === 'baju') {
                    fromLetter.value = 'S';
                    toLetter.value = 'XL';
                    applyRange();
                } else if (mode === 'celana') {
                    fromNumber.value = 28;
                    toNumber.value = 34;
                    applyRange();
                } else if (mode === 'sepatu') {
                    fromNumber.value = 38;
                    toNumber.value = 43;
                    applyRange();
                }
            }
        }

        function applyRange() {
            const mode = fashionTypeEl.value;
            const existingMap = {};
            container.querySelectorAll('[data-size-row]').forEach((row) => {
                const lbl = row.querySelector('[data-size-label]').value.trim();
                const stk = parseInt(row.querySelector('[data-size-stock]').value || '0', 10);
                if (lbl !== '') {
                    existingMap[lbl] = stk;
                }
            });

            let labels = [];
            if (mode === 'baju') {
                const startIdx = letterScale.indexOf(fromLetter.value);
                const endIdx = letterScale.indexOf(toLetter.value);
                const minIdx = Math.min(startIdx, endIdx);
                const maxIdx = Math.max(startIdx, endIdx);
                labels = letterScale.slice(minIdx, maxIdx + 1);
            } else if (mode === 'celana' || mode === 'sepatu') {
                const startNum = parseInt(fromNumber.value || '1', 10);
                const endNum = parseInt(toNumber.value || '1', 10);
                const minNum = Math.min(startNum, endNum);
                const maxNum = Math.min(Math.max(startNum, endNum), minNum + 30);
                for (let n = minNum; n <= maxNum; n++) {
                    labels.push(String(n));
                }
            }

            if (labels.length > 0) {
                container.innerHTML = '';
                labels.forEach((lbl) => addSizeRow(lbl, existingMap[lbl] ?? 0));
                reindexRows();
            }
        }

        function toggleSections() {
            const isOwn = typeEl?.value === 'own';
            const isFashionOwn = isFashionOwnActive();

            ownFields.classList.toggle('hidden', !isOwn || isFashionOwn);
            fashionFields.classList.toggle('hidden', !isFashionOwn);
            affiliateFields.classList.toggle('hidden', isOwn);

            container.querySelectorAll('input').forEach((input) => {
                input.disabled = !isFashionOwn;
            });
            fashionTypeEl.disabled = !isFashionOwn;
            if (sizeChartInput) {
                sizeChartInput.required = isFashionOwn && !hasExistingSizeChart;
            }
        }

        initialSizes.forEach((item) => addSizeRow(item.label ?? '', item.stock ?? 0));
        reindexRows();
        syncFashionTypeInputs(false);
        toggleSections();

        typeEl?.addEventListener('change', toggleSections);
        categoryEl?.addEventListener('change', toggleSections);
        fashionTypeEl?.addEventListener('change', () => syncFashionTypeInputs(true));
        applyRangeBtn?.addEventListener('click', applyRange);
        addCustomBtn?.addEventListener('click', () => {
            addSizeRow('', 0);
            reindexRows();
        });

        const fetchAffiliateBtn = document.getElementById('fetch-affiliate-btn');
        const affiliateUrlInput = document.getElementById('affiliate_url');
        const affiliateStoreInput = document.getElementById('affiliate_store');
        const affiliateFetchAlert = document.getElementById('affiliate-fetch-alert');
        const nameInput = document.getElementById('name');
        const priceInput = document.getElementById('price');
        const descriptionInput = document.getElementById('description');
        const imageInput = document.getElementById('image');
        const affiliateImageUrlInput = document.getElementById('affiliate_image_url');
        const affiliateImageWrap = document.getElementById('affiliate-image-preview-wrap');
        const affiliateImagePreview = document.getElementById('affiliate-image-preview');
        const clearAffiliateImageBtn = document.getElementById('clear-affiliate-image');

        function showAffiliateAlert(message, tone) {
            if (!affiliateFetchAlert) {
                return;
            }
            affiliateFetchAlert.textContent = message;
            affiliateFetchAlert.classList.remove(
                'hidden',
                'bg-amber-50', 'border', 'border-amber-300', 'text-amber-950',
                'bg-emerald-50', 'border-emerald-300', 'text-emerald-950'
            );

            if (tone === 'success') {
                affiliateFetchAlert.setAttribute('role', 'status');
                affiliateFetchAlert.classList.add('bg-emerald-50', 'border', 'border-emerald-300', 'text-emerald-950');
            } else {
                affiliateFetchAlert.setAttribute('role', 'alert');
                affiliateFetchAlert.classList.add('bg-amber-50', 'border', 'border-amber-300', 'text-amber-950');
            }
        }

        function setAffiliateImagePreview(url) {
            if (!affiliateImageUrlInput || !affiliateImageWrap || !affiliateImagePreview) {
                return;
            }
            if (url) {
                affiliateImageUrlInput.value = url;
                affiliateImagePreview.src = url;
                affiliateImageWrap.classList.remove('hidden');
            } else {
                affiliateImageUrlInput.value = '';
                affiliateImagePreview.removeAttribute('src');
                affiliateImageWrap.classList.add('hidden');
            }
        }

        clearAffiliateImageBtn?.addEventListener('click', () => setAffiliateImagePreview(''));
        imageInput?.addEventListener('change', () => {
            if (imageInput.files && imageInput.files.length > 0) {
                setAffiliateImagePreview('');
            }
        });

        fetchAffiliateBtn?.addEventListener('click', async () => {
            const url = affiliateUrlInput?.value.trim() || '';
            if (!url) {
                showAffiliateAlert('Masukkan tautan affiliate terlebih dahulu sebelum mengambil data otomatis.', 'warning');
                affiliateUrlInput?.focus();
                return;
            }

            fetchAffiliateBtn.disabled = true;
            fetchAffiliateBtn.textContent = 'Mengambil...';

            try {
                const response = await fetch(@json(route('admin.products.fetchAffiliate')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({ url }),
                });

                const payload = await response.json();

                if (!response.ok) {
                    const validationMsg = payload?.errors?.url?.[0] || payload?.message || 'Gagal memproses tautan affiliate. Silakan isi data secara manual.';
                    showAffiliateAlert(validationMsg, 'warning');
                    return;
                }

                const data = payload?.data || {};
                if (data.affiliate_store && affiliateStoreInput) {
                    affiliateStoreInput.value = data.affiliate_store;
                }
                if (data.name && nameInput) {
                    nameInput.value = data.name;
                }
                if (data.price !== null && data.price !== undefined && priceInput) {
                    priceInput.value = data.price;
                }
                if (data.description && descriptionInput && !descriptionInput.value.trim()) {
                    descriptionInput.value = data.description;
                }
                if (data.image_url) {
                    setAffiliateImagePreview(data.image_url);
                }

                const tone = payload.success && !payload.partial ? 'success' : 'warning';
                showAffiliateAlert(payload.message || 'Silakan periksa kembali data produk.', tone);
            } catch (error) {
                showAffiliateAlert('Terjadi gangguan jaringan saat mengambil data otomatis. Silakan isi nama, harga, dan foto secara manual.', 'warning');
            } finally {
                fetchAffiliateBtn.disabled = false;
                fetchAffiliateBtn.textContent = 'Ambil Data Otomatis';
            }
        });
    })();
</script>
@endpush
