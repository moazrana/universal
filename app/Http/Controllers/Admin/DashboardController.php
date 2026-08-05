<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $todayOrders = Order::whereDate('placed_at', today());

        return view('admin.dashboard', [
            'todayOrderCount' => (clone $todayOrders)->count(),
            'todayRevenue' => (clone $todayOrders)->whereIn('payment_status', ['paid', 'cod_pending'])->sum('total'),
            'pendingCodCount' => Order::where('payment_method', 'cod')->where('payment_status', 'cod_pending')->count(),
            'lowStockProducts' => Product::where('manage_stock', true)
                ->where('stock_quantity', '<=', 5)
                ->orderBy('stock_quantity')
                ->limit(10)
                ->get(),
            'recentOrders' => Order::latest('placed_at')->limit(5)->get(),
        ]);
    }
}
