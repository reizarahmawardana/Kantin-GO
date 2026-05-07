<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\Kantin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SellerController extends Controller
{
    public function index(Request $request)
    {
        $query = Seller::with('kantin');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhereHas('kantin', fn($k) => $k->where('name', 'like', "%$search%"));
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sellers = $query->latest()->paginate(10)->withQueryString();
        $total   = Seller::count();
        $active  = Seller::where('status', 'active')->count();
        $pending = Seller::where('status', 'pending')->count();

        return view('admin.sellers.index', compact('sellers', 'total', 'active', 'pending'));
    }

    public function create()
    {
        return view('admin.sellers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:sellers,email',
            'password'    => 'required|min:8',
            'phone'       => 'nullable|string|max:20',
            'kantin_name' => 'required|string|max:100|unique:kantins,name',
            'kantin_desc' => 'nullable|string|max:500',
            'kantin_loc'  => 'nullable|string|max:200',
            'status'      => 'required|in:active,inactive,pending',
        ], [
            'kantin_name.unique' => 'Nama kantin sudah digunakan, pilih nama lain.',
            'email.unique'       => 'Email sudah terdaftar.',
            'password.min'       => 'Password minimal 8 karakter.',
        ]);

        $seller = Seller::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'status'   => $request->status,
        ]);

        Kantin::create([
            'seller_id'   => $seller->id,
            'name'        => $request->kantin_name,
            'description' => $request->kantin_desc,
            'location'    => $request->kantin_loc,
            'status'      => 'open',
        ]);

        return redirect()->route('admin.sellers.index')
            ->with('success', "Seller {$seller->name} berhasil ditambahkan!");
    }

    public function edit(Seller $seller)
    {
        $seller->load('kantin');
        return view('admin.sellers.edit', compact('seller'));
    }

    public function update(Request $request, Seller $seller)
    {
        $request->validate([
            'name'        => 'required|string|max:100',
            'email'       => 'required|email|unique:sellers,email,' . $seller->id,
            'phone'       => 'nullable|string|max:20',
            'status'      => 'required|in:active,inactive,pending',
            'kantin_name' => 'nullable|string|max:100|unique:kantins,name,' . ($seller->kantin?->id ?? 0),
        ], [
            'email.unique'       => 'Email sudah digunakan seller lain.',
            'kantin_name.unique' => 'Nama kantin sudah digunakan.',
        ]);

        $seller->update([
            'name'   => $request->name,
            'email'  => $request->email,
            'phone'  => $request->phone,
            'status' => $request->status,
        ]);

        if ($request->filled('password')) {
            $seller->update(['password' => Hash::make($request->password)]);
        }

        if ($request->filled('kantin_name') && $seller->kantin) {
            $seller->kantin->update([
                'name'        => $request->kantin_name,
                'description' => $request->kantin_desc,
                'location'    => $request->kantin_loc,
            ]);
        }

        return redirect()->route('admin.sellers.index')
            ->with('success', "Data seller {$seller->name} berhasil diperbarui!");
    }

    public function destroy(Seller $seller)
    {
        $name = $seller->name;
        $seller->delete();
        return redirect()->route('admin.sellers.index')
            ->with('success', "Seller {$name} berhasil dihapus.");
    }

    public function toggleStatus(Seller $seller)
    {
        $newStatus = $seller->status === 'active' ? 'inactive' : 'active';
        $seller->update(['status' => $newStatus]);
        $label = $newStatus === 'active' ? 'diaktifkan' : 'dinonaktifkan';
        return back()->with('success', "Seller {$seller->name} berhasil {$label}.");
    }
}