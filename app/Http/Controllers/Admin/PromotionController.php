<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Promotion;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PromotionController extends Controller
{
    public function index(): View
    {
        $promotions = Promotion::query()
            ->with(['products', 'categories'])
            ->latest()
            ->paginate(10);

        return view('admin.promotions.index', compact('promotions'));
    }

    public function create(): View
    {
        $products = $this->availableProducts();
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.promotions.create', compact('products', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatePromotion($request);
        DB::transaction(function () use ($validated): void {
            $promotion = Promotion::query()->create($this->promotionData($validated));
            $this->syncPromotionTargets($promotion, $validated);
        });

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil dibuat.');
    }

    public function edit(Promotion $promotion): View
    {
        $promotion->load(['products:id,name,price', 'categories:id,name']);
        $products = $this->availableProducts();
        $categories = Category::query()->orderBy('name')->get();

        return view('admin.promotions.edit', compact('promotion', 'products', 'categories'));
    }

    public function update(Request $request, Promotion $promotion): RedirectResponse
    {
        $validated = $this->validatePromotion($request);
        DB::transaction(function () use ($promotion, $validated): void {
            $promotion->update($this->promotionData($validated));
            $this->syncPromotionTargets($promotion, $validated);
        });

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil diperbarui.');
    }

    public function destroy(Promotion $promotion): RedirectResponse
    {
        $promotion->delete();

        return redirect()->route('admin.promotions.index')->with('success', 'Promo berhasil dihapus.');
    }

    /**
     * @return Collection<int, Product>
     */
    private function availableProducts(): Collection
    {
        return Product::query()
            ->where('type', Product::TYPE_OWN)
            ->orderBy('name')
            ->get(['id', 'name', 'price']);
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePromotion(Request $request): array
    {
        $discountValueRules = ['required', 'numeric', 'gt:0'];
        if ($request->input('discount_type') === Promotion::DISCOUNT_TYPE_PERCENTAGE) {
            $discountValueRules[] = 'max:100';
        }

        $endDateRules = ['nullable', 'date'];
        if ($request->filled('starts_at')) {
            $endDateRules[] = 'after_or_equal:starts_at';
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'target_type' => ['required', Rule::in([Promotion::TARGET_PRODUCT, Promotion::TARGET_CATEGORY])],
            'product_ids' => [
                'nullable',
                'required_if:target_type,'.Promotion::TARGET_PRODUCT,
                'prohibited_unless:target_type,'.Promotion::TARGET_PRODUCT,
                'array',
                'min:1',
            ],
            'product_ids.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('products', 'id')->where('type', Product::TYPE_OWN),
            ],
            'category_ids' => [
                'nullable',
                'required_if:target_type,'.Promotion::TARGET_CATEGORY,
                'prohibited_unless:target_type,'.Promotion::TARGET_CATEGORY,
                'array',
                'min:1',
            ],
            'category_ids.*' => [
                'required',
                'integer',
                'distinct',
                'exists:categories,id',
            ],
            'discount_type' => [
                'required',
                Rule::in([Promotion::DISCOUNT_TYPE_PERCENTAGE, Promotion::DISCOUNT_TYPE_FIXED]),
            ],
            'discount_value' => $discountValueRules,
            'starts_at' => ['nullable', 'date'],
            'ends_at' => $endDateRules,
            'is_active' => ['sometimes', 'boolean'],
        ], [
            'product_ids.required_if' => 'Pilih minimal satu produk GAMA MART yang akan mendapat promo.',
            'product_ids.min' => 'Pilih minimal satu produk GAMA MART yang akan mendapat promo.',
            'product_ids.*.exists' => 'Promo produk hanya dapat dipasang pada produk milik GAMA MART.',
            'category_ids.required_if' => 'Pilih minimal satu kategori yang akan mendapat promo.',
            'category_ids.min' => 'Pilih minimal satu kategori yang akan mendapat promo.',
            'discount_value.max' => 'Persentase diskon tidak boleh lebih dari 100%.',
        ]);
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array<string, mixed>
     */
    private function promotionData(array $validated): array
    {
        return [
            'name' => $validated['name'],
            'target_type' => $validated['target_type'],
            'discount_type' => $validated['discount_type'],
            'discount_value' => $validated['discount_value'],
            'starts_at' => isset($validated['starts_at'])
                ? Carbon::parse((string) $validated['starts_at'], Promotion::TIMEZONE)->utc()
                : null,
            'ends_at' => isset($validated['ends_at'])
                ? Carbon::parse((string) $validated['ends_at'], Promotion::TIMEZONE)->utc()
                : null,
            'is_active' => (bool) ($validated['is_active'] ?? false),
        ];
    }

    /**
     * @param  array<string, mixed>  $validated
     */
    private function syncPromotionTargets(Promotion $promotion, array $validated): void
    {
        $isProductTarget = $validated['target_type'] === Promotion::TARGET_PRODUCT;

        $promotion->products()->sync($isProductTarget ? $validated['product_ids'] : []);
        $promotion->categories()->sync($isProductTarget ? [] : $validated['category_ids']);
    }
}
