<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // Today's stats
        $todaySales = Transaction::where('status', 'completed')
            ->whereDate('created_at', $today)
            ->sum('total_amount');

        $todayTransactions = Transaction::where('status', 'completed')
            ->whereDate('created_at', $today)
            ->count();

        $totalProducts = Product::count();

        $lowStock = Product::where('stock', '<=', 10)->count();

        // Last 7 days chart data
        $salesChart = [];
        $labelsChart = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $labelsChart[] = $date->format('d M');
            $salesChart[] = Transaction::where('status', 'completed')
                ->whereDate('created_at', $date)
                ->sum('total_amount');
        }

        // Top 5 selling products
        $topProducts = \App\Models\TransactionDetail::with('product')
            ->selectRaw('product_id, product_name, SUM(quantity) as total_sold')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('total_sold')
            ->limit(5)
            ->get();

        // Recent transactions
        $recentTransactions = Transaction::with('user')
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard', compact(
            'todaySales', 'todayTransactions', 'totalProducts', 'lowStock',
            'salesChart', 'labelsChart', 'topProducts', 'recentTransactions'
        ));
    }
}
