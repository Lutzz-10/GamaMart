<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\HeroSlide;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the customer storefront homepage.
     */
    public function index(): View
    {
        $categories = Category::query()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderByDesc('products_count')
            ->orderBy('name')
            ->take(12)
            ->get();

        $featuredOwn = Product::active()
            ->withActivePromotions()
            ->where('type', Product::TYPE_OWN)
            ->where('stock', '>', 0)
            ->latest()
            ->take(4)
            ->get();

        $featuredAffiliate = Product::active()
            ->withActivePromotions()
            ->where('type', Product::TYPE_AFFILIATE)
            ->withCount('affiliateClicks')
            ->orderByDesc('affiliate_clicks_count')
            ->latest()
            ->take(4)
            ->get();

        $featuredProducts = $featuredOwn->concat($featuredAffiliate)->take(8);

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::active()
                ->withActivePromotions()
                ->latest()
                ->take(8)
                ->get();
        }

        $latestProducts = Product::active()
            ->withActivePromotions()
            ->latest()
            ->take(8)
            ->get();

        $latestPosts = Post::published()
            ->with('author')
            ->orderByDesc('published_at')
            ->latest()
            ->take(3)
            ->get();

        $heroSlides = $this->buildHeroSlides();

        return view('home', compact('categories', 'heroSlides', 'featuredProducts', 'latestProducts', 'latestPosts'));
    }

    /**
     * Build ordered hero banner slides from admin configuration, or fallback to active categories.
     *
     * @return Collection<int, array<string, mixed>>
     */
    private function buildHeroSlides(): Collection
    {
        if (HeroSlide::query()->exists()) {
            return HeroSlide::active()
                ->with([
                    'category' => fn ($query) => $query
                        ->withCount(['products' => fn ($q) => $q->active()])
                        ->with(['products' => fn ($q) => $q->active()->withActivePromotions()->latest()->orderByDesc('id')]),
                    'promoCategory' => fn ($query) => $query
                        ->with(['products' => fn ($q) => $q->active()->withActivePromotions()->latest()->orderByDesc('id')]),
                    'product' => fn ($query) => $query->withActivePromotions(),
                ])
                ->orderBy('sort_order')
                ->orderBy('id')
                ->get()
                ->map(function (HeroSlide $slide): ?array {
                    if ($slide->type === HeroSlide::TYPE_CATEGORY) {
                        if (! $slide->category) {
                            return null;
                        }

                        $selectedIds = collect($slide->category_product_ids ?? [])
                            ->map(fn ($id): int => (int) $id)
                            ->filter(fn (int $id): bool => $id > 0)
                            ->values();

                        $chosenProducts = collect();

                        if ($selectedIds->isNotEmpty()) {
                            $chosenProducts = Product::active()
                                ->withActivePromotions()
                                ->whereIn('id', $selectedIds)
                                ->get()
                                ->sortBy(fn (Product $product): int|false => $selectedIds->search($product->id))
                                ->values();
                        }

                        if ($chosenProducts->count() < 3) {
                            $remaining = 3 - $chosenProducts->count();
                            $fallbackProducts = $slide->category->products
                                ->reject(fn (Product $product): bool => $chosenProducts->contains('id', $product->id))
                                ->take($remaining);
                            $chosenProducts = $chosenProducts->concat($fallbackProducts)->values();
                        }

                        return [
                            'kind' => HeroSlide::TYPE_CATEGORY,
                            'badge' => $slide->badge ?: 'Kategori Pilihan • '.$slide->category->products_count.' Produk',
                            'title' => $slide->title,
                            'highlight_text' => $slide->highlight_text ?: $slide->category->name,
                            'subtitle' => $slide->subtitle ?: 'Produk pilihan dari kategori '.$slide->category->name.' — tersedia produk GAMA MART & affiliate terkurasi.',
                            'category' => $slide->category,
                            'products' => $chosenProducts->take(3)->values(),
                            'cta_label' => $slide->cta_label ?: 'Lihat '.$slide->category->name,
                            'cta_url' => $slide->cta_url ?: route('categories.show', $slide->category),
                            'dot_label' => $slide->category->name,
                        ];
                    }

                    $defaultBadge = $slide->type === HeroSlide::TYPE_NEW_RELEASE ? 'Produk Baru Rilis' : 'Promo & Diskon';
                    $promoProducts = collect();
                    $defaultCtaUrl = $slide->product ? route('products.show', $slide->product) : route('products.index');

                    if ($slide->type === HeroSlide::TYPE_PROMO) {
                        if ($slide->promo_target_type === HeroSlide::PROMO_TARGET_CATEGORY && $slide->promoCategory) {
                            $promoProducts = $slide->promoCategory->products->values();
                            $defaultCtaUrl = route('categories.show', $slide->promoCategory);
                        } else {
                            $promoIds = collect($slide->promo_product_ids ?? [])
                                ->map(fn ($id): int => (int) $id)
                                ->filter(fn (int $id): bool => $id > 0)
                                ->values();

                            if ($promoIds->isNotEmpty()) {
                                $promoProducts = Product::active()
                                    ->withActivePromotions()
                                    ->whereIn('id', $promoIds)
                                    ->get()
                                    ->sortBy(fn (Product $product): int|false => $promoIds->search($product->id))
                                    ->values();
                            }
                        }
                    }

                    return [
                        'kind' => $slide->type,
                        'badge' => $slide->badge ?: $defaultBadge,
                        'title' => $slide->title,
                        'highlight_text' => $slide->highlight_text,
                        'subtitle' => $slide->subtitle,
                        'image' => $slide->image,
                        'product' => $slide->product,
                        'products' => $promoProducts,
                        'promo_category' => $slide->promoCategory,
                        'cta_label' => $slide->cta_label ?: ($slide->product ? 'Lihat Produk' : 'Belanja Sekarang'),
                        'cta_url' => $slide->cta_url ?: $defaultCtaUrl,
                        'dot_label' => $slide->title,
                    ];
                })
                ->filter()
                ->values();
        }

        return Category::query()
            ->whereHas('products', fn ($query) => $query->active())
            ->withCount(['products' => fn ($query) => $query->active()])
            ->with(['products' => fn ($query) => $query->active()->withActivePromotions()->latest()->orderByDesc('id')])
            ->orderByDesc('products_count')
            ->orderBy('name')
            ->take(8)
            ->get()
            ->map(function (Category $category): array {
                return [
                    'kind' => HeroSlide::TYPE_CATEGORY,
                    'badge' => 'Kategori Pilihan • '.$category->products_count.' Produk',
                    'title' => 'Koleksi '.$category->name,
                    'highlight_text' => $category->name,
                    'subtitle' => '3 produk terbaru dari kategori '.$category->name.' — tersedia produk GAMA MART & affiliate terkurasi.',
                    'category' => $category,
                    'products' => $category->products->take(3)->values(),
                    'cta_label' => 'Lihat '.$category->name,
                    'cta_url' => route('categories.show', $category),
                    'dot_label' => $category->name,
                ];
            })
            ->values();
    }
}
