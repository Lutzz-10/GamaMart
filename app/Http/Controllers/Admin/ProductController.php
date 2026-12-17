<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\AffiliateMetadataFetcher;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->withActivePromotions()
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->string('type')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.$request->string('search').'%'))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $fashionCategoryIds = $this->fashionCategoryIds($categories);

        return view('admin.products.create', compact('categories', 'fashionCategoryIds'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);
        $data = $this->prepareProductData($request, $validated);

        Product::query()->create($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $fashionCategoryIds = $this->fashionCategoryIds($categories);

        return view('admin.products.edit', compact('product', 'categories', 'fashionCategoryIds'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request, $product);
        $data = $this->prepareProductData($request, $validated, $product);

        $product->update($data);

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        if ($product->size_chart_image) {
            Storage::disk('public')->delete($product->size_chart_image);
        }

        $product->delete();

        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function fetchAffiliateMetadata(Request $request, AffiliateMetadataFetcher $fetcher): JsonResponse
    {
        $validated = $request->validate([
            'url' => ['required', 'url', 'max:2048'],
        ], [
            'url.required' => 'Masukkan tautan affiliate terlebih dahulu.',
            'url.url' => 'Format tautan affiliate tidak valid.',
        ]);

        return response()->json($fetcher->fetch((string) $validated['url']));
    }

    /**
     * Validate product input based on product type and fashion category rules.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request, ?Product $existing = null): array
    {
        $isOwn = $request->input('type') === Product::TYPE_OWN;
        $isAffiliate = $request->input('type') === Product::TYPE_AFFILIATE;
        $category = $request->filled('category_id')
            ? Category::query()->find($request->input('category_id'))
            : null;
        $isFashionOwn = $isOwn && $category !== null && $this->isFashionCategory($category);

        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'price' => ['required', 'numeric', 'min:0'],
            'type' => ['required', Rule::in([Product::TYPE_OWN, Product::TYPE_AFFILIATE])],
            'stock' => [$isOwn && ! $isFashionOwn ? 'required' : 'nullable', 'integer', 'min:0'],
            'fashion_type' => [$isFashionOwn ? 'required' : 'nullable', Rule::in(['baju', 'celana', 'sepatu', 'custom'])],
            'sizes' => [$isFashionOwn ? 'required' : 'nullable', 'array', $isFashionOwn ? 'min:1' : 'min:0'],
            'sizes.*.label' => [$isFashionOwn ? 'required' : 'nullable', 'string', 'max:30', 'distinct'],
            'sizes.*.stock' => [$isFashionOwn ? 'required' : 'nullable', 'integer', 'min:0'],
            'size_chart_image' => [
                $isFashionOwn && ! $existing?->size_chart_image ? 'required' : 'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'affiliate_store' => [$isAffiliate ? 'required' : 'nullable', 'string', 'max:100'],
            'affiliate_url' => [$isAffiliate ? 'required' : 'nullable', 'url', 'max:2048'],
            'affiliate_image_url' => ['nullable', 'url', 'max:2048'],
            'status' => ['required', Rule::in([Product::STATUS_ACTIVE, Product::STATUS_INACTIVE])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'sizes.required' => 'Produk sendiri kategori Fashion wajib memiliki minimal satu ukuran.',
            'sizes.*.label.distinct' => 'Nama ukuran tidak boleh duplikat.',
            'size_chart_image.required' => 'Foto Size Chart wajib diunggah untuk produk sendiri kategori Fashion.',
        ]);
    }

    /**
     * Build normalized attributes for creating or updating a product.
     *
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function prepareProductData(Request $request, array $validated, ?Product $existing = null): array
    {
        $isOwn = $validated['type'] === Product::TYPE_OWN;
        $category = Category::query()->find($validated['category_id']);
        $isFashionOwn = $isOwn && $category !== null && $this->isFashionCategory($category);

        $imagePath = $existing?->image;
        if ($request->hasFile('image')) {
            if ($imagePath) {
                Storage::disk('public')->delete($imagePath);
            }
            $imagePath = $request->file('image')->store('products', 'public');
        } elseif (! $isOwn && ! empty($validated['affiliate_image_url'])) {
            $downloadedPath = $this->downloadAffiliateImage((string) $validated['affiliate_image_url']);
            if ($downloadedPath !== null) {
                if ($imagePath) {
                    Storage::disk('public')->delete($imagePath);
                }
                $imagePath = $downloadedPath;
            }
        }

        $sizeChartPath = $existing?->size_chart_image;
        $fashionType = null;
        $sizeStocks = null;
        $stock = $isOwn ? (int) ($validated['stock'] ?? 0) : 0;

        if ($isFashionOwn) {
            $fashionType = $validated['fashion_type'];
            $sizeStocks = [];
            foreach ($validated['sizes'] as $sizeRow) {
                $label = trim((string) $sizeRow['label']);
                if ($label !== '') {
                    $sizeStocks[$label] = (int) $sizeRow['stock'];
                }
            }
            $stock = array_sum($sizeStocks);

            if ($request->hasFile('size_chart_image')) {
                if ($sizeChartPath) {
                    Storage::disk('public')->delete($sizeChartPath);
                }
                $sizeChartPath = $request->file('size_chart_image')->store('size_charts', 'public');
            }
        } else {
            if ($sizeChartPath) {
                Storage::disk('public')->delete($sizeChartPath);
            }
            $sizeChartPath = null;
        }

        return [
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => $this->generateUniqueSlug($validated['name'], $existing?->id),
            'description' => $validated['description'],
            'price' => $validated['price'],
            'stock' => $stock,
            'image' => $imagePath,
            'size_chart_image' => $sizeChartPath,
            'fashion_type' => $fashionType,
            'size_stocks' => $sizeStocks,
            'type' => $validated['type'],
            'affiliate_store' => $isOwn ? null : $validated['affiliate_store'],
            'affiliate_url' => $isOwn ? null : $validated['affiliate_url'],
            'status' => $validated['status'],
        ];
    }

    private function isFashionCategory(Category $category): bool
    {
        return Str::contains(Str::lower($category->slug.' '.$category->name), 'fashion');
    }

    /**
     * @param  Collection<int, Category>  $categories
     * @return list<int>
     */
    private function fashionCategoryIds(Collection $categories): array
    {
        return $categories
            ->filter(fn (Category $category): bool => $this->isFashionCategory($category))
            ->pluck('id')
            ->values()
            ->all();
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $baseSlug = Str::slug($name);
        $slug = $baseSlug;
        $counter = 1;

        while (
            Product::query()
                ->where('slug', $slug)
                ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $baseSlug.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    private function downloadAffiliateImage(string $imageUrl): ?string
    {
        try {
            $response = Http::timeout(8)->get($imageUrl);
        } catch (Throwable) {
            return null;
        }

        if ($response->failed()) {
            return null;
        }

        $body = $response->body();
        if ($body === '' || strlen($body) > 2 * 1024 * 1024) {
            return null;
        }

        $contentType = Str::lower(Str::before((string) $response->header('Content-Type'), ';'));
        $extensionMap = [
            'image/jpeg' => 'jpg',
            'image/jpg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
            'image/gif' => 'gif',
        ];

        $extension = $extensionMap[trim($contentType)] ?? null;
        if ($extension === null) {
            return null;
        }

        $path = 'products/'.Str::uuid().'.'.$extension;
        Storage::disk('public')->put($path, $body);

        return $path;
    }
}
