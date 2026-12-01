<?php

namespace App\Http\Controllers;

use App\Models\AffiliateClick;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AffiliateController extends Controller
{
    /**
     * Record an affiliate click and redirect to the marketplace URL.
     */
    public function redirect(Request $request, Product $product): RedirectResponse
    {
        if (! $product->isAffiliate() || ! $product->isActive() || empty($product->affiliate_url)) {
            abort(404, 'Produk affiliate tidak tersedia.');
        }

        AffiliateClick::query()->create([
            'product_id' => $product->id,
            'user_id' => $request->user()?->id,
            'clicked_at' => now(),
        ]);

        return redirect()->away($product->affiliate_url);
    }
}
