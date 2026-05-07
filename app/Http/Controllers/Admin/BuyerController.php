<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buyer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class BuyerController extends Controller
{
    public function index(Request $request)
    {
        $query = Buyer::withCount('orders');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%$search%")
                  ->orWhere('email', 'like', "%$search%")
                  ->orWhere('class', 'like', "%$search%");
            });
        }

        $buyers = $query->latest()->paginate(10)->withQueryString();
        $total  = Buyer::count();

        return view('admin.buyers.index', compact('buyers', 'total'));
    }

    public function create()
    {
        return view('admin.buyers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:100',
            'email'    => 'required|email|unique:buyers,email',
            'password' => 'required|min:8',
            'phone'    => 'nullable|string|max:20',
            'class'    => 'nullable|string|max:20',
        ], [
            'email.unique'  => 'Email sudah terdaftar.',
            'password.min'  => 'Password minimal 8 karakter.',
        ]);

        Buyer::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'class'    => $request->class,
        ]);

        return redirect()->route('admin.buyers.index')
            ->with('success', "Pembeli {$request->name} berhasil ditambahkan!");
    }

    public function edit(Buyer $buyer)
    {
        return view('admin.buyers.edit', compact('buyer'));
    }

    public function update(Request $request, Buyer $buyer)
    {
        $request->validate([
            'name'  => 'required|string|max:100',
            'email' => 'required|email|unique:buyers,email,' . $buyer->id,
            'phone' => 'nullable|string|max:20',
            'class' => 'nullable|string|max:20',
        ], [
            'email.unique' => 'Email sudah digunakan pembeli lain.',
        ]);

        $buyer->update([
            'name'  => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'class' => $request->class,
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8']);
            $buyer->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.buyers.index')
            ->with('success', "Data pembeli {$buyer->name} berhasil diperbarui!");
    }

    public function destroy(Buyer $buyer)
    {
        $name = $buyer->name;
        $buyer->delete();
        return redirect()->route('admin.buyers.index')
            ->with('success', "Pembeli {$name} berhasil dihapus.");
    }
}