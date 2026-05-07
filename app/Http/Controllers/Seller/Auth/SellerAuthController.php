<?php
namespace App\Http\Controllers\Seller\Auth;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use App\Models\Kantin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class SellerAuthController extends Controller
{
    // ── Login ──────────────────────────────────────────────
    public function showLoginForm()
    {
        if (Auth::guard('seller')->check()) {
            return redirect()->route('seller.dashboard');
        }
        return view('seller.auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::guard('seller')->attempt($credentials, $request->boolean('remember'))) {
            $seller = Auth::guard('seller')->user();

            if ($seller->status === 'inactive') {
                Auth::guard('seller')->logout();
                return back()->withErrors(['email' => 'Akun Anda dinonaktifkan. Hubungi admin.']);
            }

            $request->session()->regenerate();
            return redirect()->route('seller.dashboard');
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->withInput();
    }

    // ── Register ───────────────────────────────────────────
    public function showRegisterForm()
    {
        return view('seller.auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:100',
            'email'        => 'required|email|unique:sellers,email',
            'password'     => 'required|min:8|confirmed',
            'phone'        => 'nullable|string|max:20',
            'kantin_name'  => 'required|string|max:100|unique:kantins,name',
            'kantin_desc'  => 'nullable|string|max:500',
            'kantin_loc'   => 'nullable|string|max:200',
        ], [
            'name.required'        => 'Nama wajib diisi.',
            'email.unique'         => 'Email sudah terdaftar.',
            'password.confirmed'   => 'Konfirmasi password tidak cocok.',
            'password.min'         => 'Password minimal 8 karakter.',
            'kantin_name.required' => 'Nama kantin wajib diisi.',
            'kantin_name.unique'   => '⚠️ Nama kantin sudah digunakan. Pilih nama lain.',
        ]);

        // Buat seller (password otomatis di-hash via model cast)
        $seller = Seller::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => Hash::make($request->password),
            'phone'    => $request->phone,
            'status'   => 'active',
        ]);

        // Buat kantin milik seller ini
        Kantin::create([
            'seller_id'   => $seller->id,
            'name'        => $request->kantin_name,
            'description' => $request->kantin_desc,
            'location'    => $request->kantin_loc,
            'status'      => 'open',
        ]);

        // Auto login setelah register
        Auth::guard('seller')->login($seller);

        return redirect()->route('seller.dashboard')
            ->with('success', 'Selamat! Kantin ' . $request->kantin_name . ' berhasil didaftarkan.');
    }

    // ── Logout ─────────────────────────────────────────────
    public function logout(Request $request)
    {
        Auth::guard('seller')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('seller.login');
    }
}