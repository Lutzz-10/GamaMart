<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AffiliateClick;
use App\Models\Order;
use App\Models\Post;
use App\Models\Product;
use App\Models\User;
use App\Services\OrderStatusService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(OrderStatusService $orderStatusService): View
    {
        $orderStatusService->cancelExpiredPendingOrders();

        $totalProducts = Product::query()->count();
        $totalOrders = Order::query()->count();
        $totalCustomers = User::query()->where('role', User::ROLE_CUSTOMER)->count();
        $totalSales = Order::query()
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->sum('total_price');
        $totalAffiliateClicks = AffiliateClick::query()->count();

        $recentOrders = Order::query()
            ->with('user')
            ->latest()
            ->limit(5)
            ->get();

        $topAffiliateProducts = Product::query()
            ->where('type', Product::TYPE_AFFILIATE)
            ->withCount('affiliateClicks')
            ->orderByDesc('affiliate_clicks_count')
            ->limit(5)
            ->get();

        $recentPosts = Post::query()
            ->with('author')
            ->latest()
            ->limit(4)
            ->get();

        $totalPublishedPosts = Post::published()->count();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalCustomers',
            'totalSales',
            'totalAffiliateClicks',
            'recentOrders',
            'topAffiliateProducts',
            'recentPosts',
            'totalPublishedPosts',
        ));
    }
}
