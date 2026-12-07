<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Product;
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
            ->with('category')
            ->where('type', Product::TYPE_OWN)
            ->where('stock', '>', 0)
            ->latest()
            ->take(4)
            ->get();

        $featuredAffiliate = Product::active()
            ->with('category')
            ->where('type', Product::TYPE_AFFILIATE)
            ->withCount('affiliateClicks')
            ->orderByDesc('affiliate_clicks_count')
            ->latest()
            ->take(4)
            ->get();

        $featuredProducts = $featuredOwn->concat($featuredAffiliate)->take(8);

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::active()
                ->with('category')
                ->latest()
                ->take(8)
                ->get();
        }

        $latestProducts = Product::active()
            ->with('category')
            ->latest()
            ->take(8)
            ->get();

        $latestPosts = Post::published()
            ->with('author')
            ->orderByDesc('published_at')
            ->latest()
            ->take(3)
            ->get();

        return view('home', compact('categories', 'featuredProducts', 'latestProducts', 'latestPosts'));
    }
}
