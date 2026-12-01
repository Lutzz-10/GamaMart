<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $validated = $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $baseQuery = Order::query()
            ->with('user')
            ->where('status', '!=', Order::STATUS_CANCELLED)
            ->when(! empty($validated['start_date']), fn ($q) => $q->whereDate('created_at', '>=', $validated['start_date']))
            ->when(! empty($validated['end_date']), fn ($q) => $q->whereDate('created_at', '<=', $validated['end_date']));

        $totalRevenue = (clone $baseQuery)->sum('total_price');
        $totalTransactions = (clone $baseQuery)->count();
        $completedTransactions = (clone $baseQuery)->where('status', Order::STATUS_COMPLETED)->count();

        $orders = $baseQuery->latest()->paginate(15)->withQueryString();

        return view('admin.reports.index', compact(
            'orders',
            'totalRevenue',
            'totalTransactions',
            'completedTransactions',
        ));
    }
}
