<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class HeroSlideController extends Controller
{
    public function index(): View
    {
        $slides = HeroSlide::query()
            ->with(['category', 'product', 'promoCategory'])
            ->orderBy('sort_order')
            ->orderByDesc('id')
            ->paginate(15);

        return view('admin.hero-slides.index', compact('slides'));
    }

    public function create(): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $products = Product::active()->orderByDesc('id')->get(['id', 'category_id', 'name', 'price', 'type']);

        return view('admin.hero-slides.create', compact('categories', 'products'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSlide($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('hero-slides', 'public');
        }

        HeroSlide::query()->create($validated);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Slide hero banner berhasil ditambahkan.');
    }

    public function edit(HeroSlide $heroSlide): View
    {
        $categories = Category::query()->orderBy('name')->get();
        $products = Product::active()->orderByDesc('id')->get(['id', 'category_id', 'name', 'price', 'type']);

        return view('admin.hero-slides.edit', compact('heroSlide', 'categories', 'products'));
    }

    public function update(Request $request, HeroSlide $heroSlide): RedirectResponse
    {
        $validated = $this->validateSlide($request);

        if ($request->boolean('remove_image') && $heroSlide->image) {
            Storage::disk('public')->delete($heroSlide->image);
            $validated['image'] = null;
        }

        if ($request->hasFile('image')) {
            if ($heroSlide->image) {
                Storage::disk('public')->delete($heroSlide->image);
            }
            $validated['image'] = $request->file('image')->store('hero-slides', 'public');
        }

        $heroSlide->update($validated);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Slide hero banner berhasil diperbarui.');
    }

    public function toggleActive(HeroSlide $heroSlide): RedirectResponse
    {
        $heroSlide->update([
            'is_active' => ! $heroSlide->is_active,
        ]);

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Status slide berhasil diperbarui.');
    }

    public function destroy(HeroSlide $heroSlide): RedirectResponse
    {
        if ($heroSlide->image) {
            Storage::disk('public')->delete($heroSlide->image);
        }

        $heroSlide->delete();

        return redirect()
            ->route('admin.hero-slides.index')
            ->with('success', 'Slide hero banner berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateSlide(Request $request): array
    {
        $validated = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys(HeroSlide::typeOptions()))],
            'badge' => ['nullable', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:255'],
            'highlight_text' => ['nullable', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:500'],
            'category_id' => ['nullable', 'required_if:type,category', 'exists:categories,id'],
            'category_product_ids' => ['nullable', 'array', 'max:3'],
            'category_product_ids.*' => ['nullable', 'integer', 'exists:products,id'],
            'product_id' => ['nullable', 'exists:products,id'],
            'promo_target_type' => ['nullable', 'string', Rule::in([HeroSlide::PROMO_TARGET_PRODUCT, HeroSlide::PROMO_TARGET_CATEGORY])],
            'promo_category_id' => ['nullable', 'exists:categories,id'],
            'promo_product_ids' => ['nullable', 'array'],
            'promo_product_ids.*' => ['nullable', 'integer', 'exists:products,id'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cta_label' => ['nullable', 'string', 'max:80'],
            'cta_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'category_id.required_if' => 'Pilih kategori untuk slide bertipe Kategori.',
        ]);

        if (
            $validated['type'] === HeroSlide::TYPE_PROMO
            && ($validated['promo_target_type'] ?? HeroSlide::PROMO_TARGET_PRODUCT) === HeroSlide::PROMO_TARGET_CATEGORY
            && empty($validated['promo_category_id'])
        ) {
            throw \Illuminate\Validation\ValidationException::withMessages([
                'promo_category_id' => 'Pilih kategori yang mendapatkan diskon/promo.',
            ]);
        }

        $validated['sort_order'] = (int) ($validated['sort_order'] ?? 0);
        $validated['is_active'] = $request->boolean('is_active');

        if ($validated['type'] === HeroSlide::TYPE_CATEGORY) {
            $selectedIds = array_values(array_unique(array_filter(
                array_map('intval', $request->input('category_product_ids', [])),
                static fn (int $id): bool => $id > 0
            )));
            $validated['category_product_ids'] = array_slice($selectedIds, 0, 3);
            $validated['product_id'] = null;
            $validated['promo_target_type'] = HeroSlide::PROMO_TARGET_PRODUCT;
            $validated['promo_category_id'] = null;
            $validated['promo_product_ids'] = null;
        } elseif ($validated['type'] === HeroSlide::TYPE_PROMO) {
            $validated['category_id'] = null;
            $validated['category_product_ids'] = null;
            $validated['product_id'] = null;

            $targetType = $validated['promo_target_type'] ?? HeroSlide::PROMO_TARGET_PRODUCT;
            $validated['promo_target_type'] = $targetType;

            if ($targetType === HeroSlide::PROMO_TARGET_CATEGORY) {
                $validated['promo_product_ids'] = null;
            } else {
                $validated['promo_category_id'] = null;
                $validated['promo_product_ids'] = array_values(array_unique(array_filter(
                    array_map('intval', $request->input('promo_product_ids', [])),
                    static fn (int $id): bool => $id > 0
                )));
            }
        } else {
            $validated['category_id'] = null;
            $validated['category_product_ids'] = null;
            $validated['promo_target_type'] = HeroSlide::PROMO_TARGET_PRODUCT;
            $validated['promo_category_id'] = null;
            $validated['promo_product_ids'] = null;
        }

        return $validated;
    }
}
