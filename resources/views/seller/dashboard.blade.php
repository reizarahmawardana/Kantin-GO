@extends('layouts.seller')
@section('title','Dashboard')
@section('page-title','Dashboard')
@section('page-sub','Ringkasan aktivitas kantin Anda')

@section('content')
<style>
    .stat-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;padding:1.25rem;transition:box-shadow .2s;}
    .stat-card:hover{box-shadow:0 4px 20px rgba(0,0,0,.08);}
    .stat-ico{width:42px;height:42px;border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:.95rem;flex-shrink:0;}
    .card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;}
    .card-head{padding:1rem 1.25rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;justify-content:space-between;}
    .card-head h3{font-size:.9rem;font-weight:700;color:#0f172a;}
    .card-body{padding:1.25rem;}
    .product-item{display:flex;align-items:center;gap:.75rem;padding:.65rem 0;border-bottom:1px solid #f8fafc;}
    .product-item:last-child{border-bottom:none;}
    .product-img{width:42px;height:42px;border-radius:10px;object-fit:cover;flex-shrink:0;background:#f1f5f9;display:flex;align-items:center;justify-content:center;color:#94a3b8;font-size:.8rem;}
    .order-item{display:flex;align-items:center;justify-content:space-between;padding:.65rem 0;border-bottom:1px solid #f8fafc;}
    .order-item:last-child{border-bottom:none;}
    .status-badge{display:inline-flex;align-items:center;gap:3px;padding:2px 8px;border-radius:999px;font-size:.7rem;font-weight:600;}
    .s-pending{background:#fef9c3;color:#a16207;}
    .s-confirmed{background:#dbeafe;color:#1d4ed8;}
    .s-preparing{background:#ede9fe;color:#6d28d9;}
    .s-ready{background:#dcfce7;color:#15803d;}
    .s-completed{background:#f0fdf4;color:#166534;}
    .s-cancelled{background:#fee2e2;color:#b91c1c;}
    .kantin-info-card{background:linear-gradient(135deg,#064e3b,#065f46);border-radius:16px;padding:1.25rem;color:#fff;margin-bottom:1.5rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;}
    .quick-btn{display:inline-flex;align-items:center;gap:.4rem;padding:.55rem 1rem;border-radius:10px;font-size:.8rem;font-weight:600;text-decoration:none;transition:all .2s;border:none;cursor:pointer;font-family:inherit;}
</style>

{{-- Kantin Info Bar --}}
@if($kantin)

          <div class="kantin-info-card">
    <div style="display:flex;align-items:center;gap:1rem;">
        <div style="width:48px;height:48px;background:rgba(255,255,255,.15);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:1.25rem;flex-shrink:0;">🏪</div>
        <div>
            <div style="display:flex;align-items:center;gap:1rem;">
                <p style="font-weight:800;font-size:1.1rem;">{{ $kantin->name }}</p>
                @if($kantin->open_time)
                <p style="font-size:.8rem;color:#6ee7b7;display:flex;align-items:center;gap:.35rem;">
                    <i class="fas fa-clock" style="font-size:.7rem;"></i>
                    {{ \Carbon\Carbon::parse($kantin->open_time)->format('H:i') }} – {{ \Carbon\Carbon::parse($kantin->close_time)->format('H:i') }}
                </p>
                @endif
            </div>
            <p style="font-size:.8rem;color:#6ee7b7;margin-top:3px;display:flex;align-items:center;gap:.35rem;">
                <i class="fas fa-map-marker-alt" style="font-size:.7rem;"></i>
                {{ $kantin->location ?? 'Lokasi belum diset' }}
            </p>
        </div>
    </div>
    <div style="display:flex;align-items:center;gap:.6rem;flex-wrap:wrap;">
        <span style="background:{{ $kantin->status==='open' ? 'rgba(52,211,153,.2)':'rgba(248,113,113,.2)' }};color:{{ $kantin->status==='open' ? '#34d399':'#f87171' }};padding:5px 12px;border-radius:999px;font-size:.8rem;font-weight:700;display:inline-flex;align-items:center;gap:5px;">
            <i class="fas fa-circle" style="font-size:.4rem;"></i>
            {{ $kantin->status==='open' ? 'Sedang Buka':'Sedang Tutup' }}
        </span>
        <a href="{{ route('seller.kantin.settings') }}" class="quick-btn" style="background:rgba(255,255,255,.1);color:#fff;">
            <i class="fas fa-cog"></i> Atur Kantin
        </a>
        <a href="{{ route('seller.products.create') }}" class="quick-btn" style="background:#10b981;color:#fff;">
            <i class="fas fa-plus"></i> Tambah Produk
        </a>
    </div>
</div>
@endif

{{-- Stat Cards --}}
<div style="display:grid;grid-template-columns:repeat(4,1fr);gap:1rem;margin-bottom:1.5rem;">
    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;">
            <div class="stat-ico" style="background:#f0fdf4;color:#16a34a;"><i class="fas fa-box"></i></div>
            <span style="font-size:.7rem;font-weight:600;background:#f0fdf4;color:#16a34a;padding:2px 8px;border-radius:999px;">{{ $stats['active_products'] }} aktif</span>
        </div>
        <p style="font-size:1.75rem;font-weight:800;color:#0f172a;">{{ $stats['total_products'] }}</p>
        <p style="font-size:.75rem;color:#94a3b8;margin-top:2px;">Total Produk</p>
    </div>
    <div class="stat-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:.75rem;">
            <div class="stat-ico" style="background:#eff6ff;color:#2563eb;"><i class="fas fa-receipt"></i></div>
            <span style="font-size:.7rem;font-weight:600;background:#fef9c3;color:#a16207;padding:2px 8px;border-radius:999px;">{{ $stats['pending_orders'] }} pending</span>
        </div>
        <p style="font-size:1.75rem;font-weight:800;color:#0f172a;">{{ $stats['orders_today'] }}</p>
        <p style="font-size:.75rem;color:#94a3b8;margin-top:2px;">Pesanan Hari Ini</p>
    </div>
    <div class="stat-card">
        <div style="display:flex;align-items:center;margin-bottom:.75rem;">
            <div class="stat-ico" style="background:#fef9c3;color:#d97706;"><i class="fas fa-coins"></i></div>
        </div>
        <p style="font-size:1.4rem;font-weight:800;color:#0f172a;">Rp {{ number_format($stats['revenue_today'],0,',','.') }}</p>
        <p style="font-size:.75rem;color:#94a3b8;margin-top:2px;">Revenue Hari Ini</p>
    </div>
    <div class="stat-card" style="background:linear-gradient(135deg,#10b981,#059669);border:none;">
        <div style="display:flex;align-items:center;margin-bottom:.75rem;">
            <div class="stat-ico" style="background:rgba(255,255,255,.2);color:#fff;"><i class="fas fa-chart-line"></i></div>
        </div>
        <p style="font-size:1.4rem;font-weight:800;color:#fff;">Rp {{ number_format($stats['revenue_month'],0,',','.') }}</p>
        <p style="font-size:.75rem;color:#d1fae5;margin-top:2px;">Revenue Bulan Ini</p>
    </div>
</div>

{{-- Tables --}}
<div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

    {{-- Produk Terbaru --}}
    <div class="card">
        <div class="card-head">
            <h3><i class="fas fa-box" style="color:#10b981;margin-right:.4rem;"></i> Produk Terbaru</h3>
            <a href="{{ route('seller.products.index') }}" style="font-size:.8rem;color:#10b981;text-decoration:none;font-weight:600;">Lihat semua →</a>
        </div>
        <div style="padding:.5rem 1.25rem;">
            @forelse($recent_products as $product)
            <div class="product-item">
                <div class="product-img">
                    @if($product->photo)
                    <img src="{{ asset('storage/'.$product->photo) }}" style="width:42px;height:42px;border-radius:10px;object-fit:cover;" alt="">
                    @else
                    <i class="fas fa-image"></i>
                    @endif
                </div>
                <div style="flex:1;min-width:0;">
                    <p style="font-weight:600;color:#0f172a;font-size:.875rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $product->name }}</p>
                    <p style="font-size:.75rem;color:#94a3b8;">Rp {{ number_format((float)$product->price,0,',','.') }} · Stok: {{ $product->stock }}</p>
                </div>
                <span style="font-size:.7rem;font-weight:600;padding:2px 8px;border-radius:999px;{{ $product->is_available ? 'background:#dcfce7;color:#15803d;':'background:#fee2e2;color:#b91c1c;' }}">
                    {{ $product->is_available ? 'Tersedia':'Habis' }}
                </span>
            </div>
            @empty
            <div style="text-align:center;padding:2rem;color:#94a3b8;">
                <i class="fas fa-box" style="font-size:2rem;opacity:.3;display:block;margin-bottom:.5rem;"></i>
                <p style="font-size:.85rem;">Belum ada produk</p>
                <a href="{{ route('seller.products.create') }}" style="display:inline-flex;align-items:center;gap:.3rem;margin-top:.75rem;padding:.5rem 1rem;background:#10b981;color:#fff;border-radius:8px;font-size:.8rem;font-weight:600;text-decoration:none;">
                    <i class="fas fa-plus" style="font-size:.7rem;"></i> Tambah Produk
                </a>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Pesanan Terbaru --}}
    <div class="card">
        <div class="card-head">
            <h3><i class="fas fa-receipt" style="color:#3b82f6;margin-right:.4rem;"></i> Pesanan Terbaru</h3>
        </div>
        <div style="padding:.5rem 1.25rem;">
            @forelse($recent_orders as $order)
            <div class="order-item">
                <div>
                    <p style="font-weight:600;font-size:.875rem;color:#0f172a;">{{ $order->buyer->name ?? 'Pembeli' }}</p>
                    <p style="font-size:.75rem;color:#94a3b8;">#{{ $order->order_number }} · Rp {{ number_format($order->total_amount,0,',','.') }}</p>
                </div>
                <span class="status-badge s-{{ $order->status }}">{{ ucfirst($order->status) }}</span>
            </div>
            @empty
            <div style="text-align:center;padding:2rem;color:#94a3b8;">
                <i class="fas fa-receipt" style="font-size:2rem;opacity:.3;display:block;margin-bottom:.5rem;"></i>
                <p style="font-size:.85rem;">Belum ada pesanan masuk</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection