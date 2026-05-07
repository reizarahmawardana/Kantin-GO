@extends('layouts.seller')
@section('title','Detail Pesanan')
@section('page-title','Detail Pesanan')
@section('page-sub','Informasi lengkap pesanan')

@section('content')
<style>
    .card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;margin-bottom:1rem;}
    .card-head{padding:1rem 1.25rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:.6rem;}
    .card-ico{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0;}
    .card-body{padding:1.25rem;}
    .badge{display:inline-flex;align-items:center;gap:4px;padding:4px 12px;border-radius:999px;font-size:.8rem;font-weight:700;}
    .s-pending{background:#fef9c3;color:#a16207;}
    .s-confirmed{background:#dbeafe;color:#1d4ed8;}
    .s-preparing{background:#ede9fe;color:#6d28d9;}
    .s-ready{background:#dcfce7;color:#15803d;}
    .s-completed{background:#f0fdf4;color:#166534;}
    .s-cancelled{background:#fee2e2;color:#b91c1c;}
    .info-row{display:flex;justify-content:space-between;align-items:center;padding:.6rem 0;border-bottom:1px solid #f8fafc;}
    .info-row:last-child{border-bottom:none;}
    .info-label{font-size:.8rem;color:#94a3b8;font-weight:600;}
    .info-value{font-size:.875rem;color:#334155;font-weight:600;text-align:right;}
    .item-row{display:flex;align-items:center;gap:.75rem;padding:.75rem 0;border-bottom:1px solid #f8fafc;}
    .item-row:last-child{border-bottom:none;}
    .item-img{width:44px;height:44px;border-radius:10px;object-fit:cover;background:#f1f5f9;display:flex;align-items:center;justify-content:center;flex-shrink:0;}
    .status-btn{padding:.55rem 1rem;border:none;border-radius:9px;font-size:.82rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s;}
</style>

<div style="max-width:780px;">
    <a href="{{ route('seller.orders.index') }}" style="display:inline-flex;align-items:center;gap:.4rem;color:#64748b;font-size:.875rem;text-decoration:none;margin-bottom:1.25rem;">
        <i class="fas fa-arrow-left" style="font-size:.75rem;"></i> Kembali ke semua pesanan
    </a>

    @if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:.75rem 1rem;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;">
        <i class="fas fa-check-circle" style="color:#16a34a;"></i>
        <p style="color:#15803d;font-size:.875rem;">{{ session('success') }}</p>
    </div>
    @endif

    {{-- Header Order --}}
    <div class="card">
        <div style="padding:1.25rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:1rem;">
            <div>
                <p style="font-size:.8rem;color:#94a3b8;font-weight:600;">NOMOR PESANAN</p>
                <p style="font-size:1.25rem;font-weight:800;color:#0f172a;">#{{ $order->order_number }}</p>
                <p style="font-size:.8rem;color:#94a3b8;margin-top:.25rem;">
                    {{ $order->created_at->format('d M Y, H:i') }}
                </p>
            </div>
            <span class="badge s-{{ $order->status }}">
                <i class="fas fa-circle" style="font-size:.45rem;"></i>
                {{ ucfirst($order->status) }}
            </span>
        </div>
    </div>

    <div style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;">

        {{-- Info Pembeli --}}
        <div class="card">
            <div class="card-head">
                <div class="card-ico" style="background:#eff6ff;color:#3b82f6;"><i class="fas fa-user"></i></div>
                <p style="font-weight:700;color:#0f172a;font-size:.875rem;">Info Pembeli</p>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <span class="info-label">Nama</span>
                    <span class="info-value">{{ $order->buyer->name ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Kelas</span>
                    <span class="info-value">{{ $order->buyer->class ?? '-' }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">No. HP</span>
                    <span class="info-value">{{ $order->buyer->phone ?? '-' }}</span>
                </div>
                @if($order->notes)
                <div class="info-row">
                    <span class="info-label">Catatan</span>
                    <span class="info-value" style="color:#f59e0b;">{{ $order->notes }}</span>
                </div>
                @endif
            </div>
        </div>

        {{-- Ringkasan Pembayaran --}}
        <div class="card">
            <div class="card-head">
                <div class="card-ico" style="background:#f0fdf4;color:#16a34a;"><i class="fas fa-coins"></i></div>
                <p style="font-weight:700;color:#0f172a;font-size:.875rem;">Ringkasan Pembayaran</p>
            </div>
            <div class="card-body">
                <div class="info-row">
                    <span class="info-label">Subtotal</span>
                    <span class="info-value">Rp {{ number_format((float)$order->total_amount,0,',','.') }}</span>
                </div>
                <div class="info-row">
                    <span class="info-label">Total Item</span>
                    <span class="info-value">{{ $order->items->count() }} item</span>
                </div>
                <div class="info-row" style="border-bottom:none;">
                    <span class="info-label" style="color:#0f172a;font-size:.9rem;">TOTAL</span>
                    <span class="info-value" style="color:#10b981;font-size:1.1rem;">
                        Rp {{ number_format((float)$order->total_amount,0,',','.') }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- Item Pesanan --}}
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:#fef9c3;color:#a16207;"><i class="fas fa-box"></i></div>
            <p style="font-weight:700;color:#0f172a;font-size:.875rem;">Item Pesanan</p>
        </div>
        <div class="card-body">
            @foreach($order->items as $item)
            <div class="item-row">
                <div class="item-img">
                    @if($item->product && $item->product->photo)
                    <img src="{{ asset('storage/'.$item->product->photo) }}" style="width:44px;height:44px;border-radius:10px;object-fit:cover;" alt="">
                    @else
                    <i class="fas fa-image" style="color:#cbd5e1;font-size:.9rem;"></i>
                    @endif
                </div>
                <div style="flex:1;">
                    <p style="font-weight:600;color:#0f172a;font-size:.875rem;">{{ $item->product->name ?? 'Produk dihapus' }}</p>
                    <p style="font-size:.75rem;color:#94a3b8;">Rp {{ number_format((float)$item->price,0,',','.') }} × {{ $item->quantity }}</p>
                </div>
                <p style="font-weight:700;color:#334155;">Rp {{ number_format((float)$item->subtotal,0,',','.') }}</p>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Update Status --}}
    @if($order->status !== 'completed' && $order->status !== 'cancelled')
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:#ede9fe;color:#6d28d9;"><i class="fas fa-edit"></i></div>
            <p style="font-weight:700;color:#0f172a;font-size:.875rem;">Update Status Pesanan</p>
        </div>
        <div class="card-body">
            <p style="font-size:.8rem;color:#94a3b8;margin-bottom:1rem;">Status saat ini: <strong style="color:#334155;">{{ ucfirst($order->status) }}</strong></p>
            <form method="POST" action="{{ route('seller.orders.status', $order) }}">
                @csrf @method('PATCH')
                <div style="display:flex;flex-wrap:wrap;gap:.6rem;">
                    @if($order->status === 'pending')
                    <button type="submit" name="status" value="confirmed" class="status-btn" style="background:#dbeafe;color:#1d4ed8;">
                        <i class="fas fa-check"></i> Konfirmasi
                    </button>
                    <button type="submit" name="status" value="cancelled" class="status-btn" style="background:#fee2e2;color:#b91c1c;">
                        <i class="fas fa-times"></i> Batalkan
                    </button>
                    @endif
                    @if($order->status === 'confirmed')
                    <button type="submit" name="status" value="preparing" class="status-btn" style="background:#ede9fe;color:#6d28d9;">
                        <i class="fas fa-fire"></i> Mulai Proses
                    </button>
                    @endif
                    @if($order->status === 'preparing')
                    <button type="submit" name="status" value="ready" class="status-btn" style="background:#dcfce7;color:#15803d;">
                        <i class="fas fa-bell"></i> Siap Diambil
                    </button>
                    @endif
                    @if($order->status === 'ready')
                    <button type="submit" name="status" value="completed" class="status-btn" style="background:#10b981;color:#fff;">
                        <i class="fas fa-check-double"></i> Selesai
                    </button>
                    @endif
                </div>
            </form>
        </div>
    </div>
    @endif

</div>
@endsection