<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $seller = Auth::guard('seller')->user();
        $kantin = $seller->kantin;

        $stats = [
            'total_products'   => $kantin ? Product::where('kantin_id', $kantin->id)->count() : 0,
            'active_products'  => $kantin ? Product::where('kantin_id', $kantin->id)->where('is_available', true)->count() : 0,
            'total_orders'     => $kantin ? Order::where('kantin_id', $kantin->id)->count() : 0,
            'orders_today'     => $kantin ? Order::where('kantin_id', $kantin->id)->whereDate('created_at', today())->count() : 0,
            'revenue_today'    => $kantin ? Order::where('kantin_id', $kantin->id)->whereDate('created_at', today())->where('status', 'completed')->sum('total_amount') : 0,
            'revenue_month'    => $kantin ? Order::where('kantin_id', $kantin->id)->whereMonth('created_at', now()->month)->where('status', 'completed')->sum('total_amount') : 0,
            'pending_orders'   => $kantin ? Order::where('kantin_id', $kantin->id)->where('status', 'pending')->count() : 0,
        ];

        $recent_products = $kantin ? Product::where('kantin_id', $kantin->id)->latest()->take(5)->get() : collect();
        $recent_orders   = $kantin ? Order::where('kantin_id', $kantin->id)->with('buyer')->latest()->take(6)->get() : collect();

        return view('seller.dashboard', compact('seller', 'kantin', 'stats', 'recent_products', 'recent_orders'));
    }

    public function kantinSettings()
    {
        $seller = Auth::guard('seller')->user();
        $kantin = $seller->kantin;
        return view('seller.kantin-settings', compact('seller', 'kantin'));
    }

    public function updateKantin(Request $request)
    {
        $seller = Auth::guard('seller')->user();
        $kantin = $seller->kantin;

        $request->validate([
            'name'        => 'required|string|max:100|unique:kantins,name,' . $kantin->id,
            'description' => 'nullable|string|max:500',
            'location'    => 'nullable|string|max:200',
            'open_time'   => 'nullable|date_format:H:i',
            'close_time'  => 'nullable|date_format:H:i',
        ], [
            'name.unique' => 'Nama kantin sudah digunakan.',
        ]);

        $kantin->update([
            'name'        => $request->name,
            'description' => $request->description,
            'location'    => $request->location,
            'open_time'   => $request->open_time,
            'close_time'  => $request->close_time,
        ]);

        return back()->with('success', 'Data kantin berhasil diperbarui!');
    }

    public function toggleKantin()
    {
        $seller = Auth::guard('seller')->user();
        $kantin = $seller->kantin;
        $kantin->update(['status' => $kantin->status === 'open' ? 'closed' : 'open']);
        $label = $kantin->status === 'open' ? 'dibuka' : 'ditutup';
        return back()->with('success', "Kantin berhasil $label.");
    }
}