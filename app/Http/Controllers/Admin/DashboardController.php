<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\Buyer;
use App\Models\Order;
use App\Models\Kantin;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_sellers'  => Seller::count(),
            'active_sellers' => Seller::where('status', 'active')->count(),
            'total_buyers'   => Buyer::count(),
            'total_orders'   => Order::count(),
            'total_kantins'  => Kantin::count(),
            'total_products' => Product::count(),
            'revenue_today'  => Order::whereDate('created_at', today())
                                     ->where('status', 'completed')
                                     ->sum('total_amount'),
            'orders_today'   => Order::whereDate('created_at', today())->count(),
        ];

        $recent_sellers = Seller::with('kantin')->latest()->take(5)->get();
        $recent_orders  = Order::with(['buyer', 'kantin'])->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'recent_sellers', 'recent_orders'));
    }
}