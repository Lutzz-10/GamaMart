<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateClick;
use App\Models\Product;
use Illuminate\View\View;

class AffiliateController extends Controller
{
    public function index(): View
    {
        $affiliateProducts = Product::query()
            ->with('category')
            ->where('type', Product::TYPE_AFFILIATE)
            ->withCount('affiliateClicks')
            ->orderByDesc('affiliate_clicks_count')
            ->paginate(10);

        $totalClicks = AffiliateClick::query()->count();

        return view('admin.affiliate.index', compact('affiliateProducts', 'totalClicks'));
    }
}
