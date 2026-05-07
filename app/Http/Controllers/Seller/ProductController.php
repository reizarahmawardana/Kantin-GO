<?php
namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    private function kantin()
    {
        return Auth::guard('seller')->user()->kantin;
    }

    public function index()
    {
        $kantin   = $this->kantin();
        $products = Product::where('kantin_id', $kantin->id)
                           ->latest()->paginate(12);
        return view('seller.products.index', compact('kantin', 'products'));
    }

    public function create()
    {
        $kantin = $this->kantin();
        return view('seller.products.create', compact('kantin'));
    }

    public function store(Request $request)
    {
        $kantin = $this->kantin();

        $request->validate([
            'name'         => 'required|string|max:100',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'category'     => 'nullable|string|max:50',
            'description'  => 'nullable|string|max:500',
            'photo'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'nullable',
        ], [
            'price.numeric' => 'Harga harus berupa angka.',
            'stock.integer' => 'Stok harus berupa angka.',
            'photo.image'   => 'File harus berupa gambar.',
            'photo.max'     => 'Ukuran gambar maksimal 2MB.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('products', 'public');
        }

        Product::create([
            'kantin_id'    => $kantin->id,
            'name'         => $request->name,
            'price'        => $request->price,
            'stock'        => $request->stock,
            'category'     => $request->category,
            'description'  => $request->description,
            'photo'        => $photoPath,
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('seller.products.index')
            ->with('success', "Produk {$request->name} berhasil ditambahkan!");
    }

    public function edit(Product $product)
    {
        $kantin = $this->kantin();
        if ($product->kantin_id !== $kantin->id) abort(403);
        return view('seller.products.edit', compact('product', 'kantin'));
    }

    public function update(Request $request, Product $product)
    {
        $kantin = $this->kantin();
        if ($product->kantin_id !== $kantin->id) abort(403);

        $request->validate([
            'name'         => 'required|string|max:100',
            'price'        => 'required|numeric|min:0',
            'stock'        => 'required|integer|min:0',
            'category'     => 'nullable|string|max:50',
            'description'  => 'nullable|string|max:500',
            'photo'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $photoPath = $product->photo;
        if ($request->hasFile('photo')) {
            if ($photoPath) Storage::disk('public')->delete($photoPath);
            $photoPath = $request->file('photo')->store('products', 'public');
        }

        $product->update([
            'name'         => $request->name,
            'price'        => $request->price,
            'stock'        => $request->stock,
            'category'     => $request->category,
            'description'  => $request->description,
            'photo'        => $photoPath,
            'is_available' => $request->has('is_available'),
        ]);

        return redirect()->route('seller.products.index')
            ->with('success', "Produk {$product->name} berhasil diperbarui!");
    }

    public function destroy(Product $product)
    {
        $kantin = $this->kantin();
        if ($product->kantin_id !== $kantin->id) abort(403);
        if ($product->photo) Storage::disk('public')->delete($product->photo);
        $name = $product->name;
        $product->delete();
        return redirect()->route('seller.products.index')
            ->with('success', "Produk {$name} berhasil dihapus.");
    }

    public function toggleAvailability(Product $product)
    {
        $kantin = $this->kantin();
        if ($product->kantin_id !== $kantin->id) abort(403);
        $product->update(['is_available' => !$product->is_available]);
        $label = $product->is_available ? 'tersedia' : 'tidak tersedia';
        return back()->with('success', "Produk {$product->name} diset $label.");
    }
}