<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    private function kantin()
    {
        return Auth::guard('seller')->user()->kantin;
    }

    public function index(Request $request)
    {
        $kantin = $this->kantin();
        $query  = Order::where('kantin_id', $kantin->id)
                       ->with(['buyer', 'items.product']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('order_number', 'like', "%$search%")
                  ->orWhereHas('buyer', fn($b) => $b->where('name', 'like', "%$search%"));
            });
        }

        $orders = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'all'       => Order::where('kantin_id', $kantin->id)->count(),
            'pending'   => Order::where('kantin_id', $kantin->id)->where('status', 'pending')->count(),
            'preparing' => Order::where('kantin_id', $kantin->id)->where('status', 'preparing')->count(),
            'ready'     => Order::where('kantin_id', $kantin->id)->where('status', 'ready')->count(),
            'completed' => Order::where('kantin_id', $kantin->id)->where('status', 'completed')->count(),
            'cancelled' => Order::where('kantin_id', $kantin->id)->where('status', 'cancelled')->count(),
        ];

        return view('seller.orders.index', compact('orders', 'stats', 'kantin'));
    }

    public function show(Order $order)
    {
        $kantin = $this->kantin();
        if ($order->kantin_id !== $kantin->id) abort(403);
        $order->load(['buyer', 'items.product']);
        return view('seller.orders.show', compact('order', 'kantin'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $kantin = $this->kantin();
        if ($order->kantin_id !== $kantin->id) abort(403);

        $request->validate([
            'status' => 'required|in:pending,confirmed,preparing,ready,completed,cancelled',
        ]);

        $order->update(['status' => $request->status]);

        $labels = [
            'confirmed' => 'dikonfirmasi',
            'preparing' => 'sedang diproses',
            'ready'     => 'siap diambil',
            'completed' => 'selesai',
            'cancelled' => 'dibatalkan',
        ];

        $label = $labels[$request->status] ?? $request->status;
        return back()->with('success', "Pesanan #{$order->order_number} berhasil {$label}!");
    }
}