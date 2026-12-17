<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Display the public product catalog with filters and sorting.
     */
    public function index(Request $request): View
    {
        return $this->renderCatalog($request);
    }

    /**
     * Display active products filtered by a specific category.
     */
    public function category(Request $request, Category $category): View
    {
        return $this->renderCatalog($request, $category);
    }

    /**
     * Display a single active product detail page.
     */
    public function show(Product $product): View
    {
        if (! $product->isActive()) {
            abort(404);
        }

        $product->load([
            'promotions' => fn ($query) => $query->activeAt(),
            'category.promotions' => fn ($query) => $query->activeAt(),
        ]);

        $relatedProducts = Product::active()
            ->withActivePromotions()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->latest()
            ->take(4)
            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }

    /**
     * Shared catalog query builder for all-products and category pages.
     */
    private function renderCatalog(Request $request, ?Category $activeCategory = null): View
    {
        $categorySlug = $activeCategory?->slug ?? $request->string('category')->toString();
        $selectedType = $request->string('type')->toString();
        $search = trim($request->string('search')->toString());
        $sort = $request->string('sort')->toString();

        $query = Product::active()->withActivePromotions();

        if ($categorySlug !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $categorySlug));
        }

        if (in_array($selectedType, [Product::TYPE_OWN, Product::TYPE_AFFILIATE], true)) {
            $query->where('type', $selectedType);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search): void {
                $q->where('name', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%');
            });
        }

        match ($sort) {
            'price_asc' => $query->orderByEffectivePrice(),
            'price_desc' => $query->orderByEffectivePrice(descending: true),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();
        $categories = Category::query()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->orderBy('name')
            ->get();

        return view('products.index', compact(
            'products',
            'categories',
            'activeCategory',
            'categorySlug',
            'selectedType',
            'search',
            'sort',
        ));
    }
}
