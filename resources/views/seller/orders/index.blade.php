@extends('layouts.seller')
@section('title','Semua Pesanan')
@section('page-title','Semua Pesanan')
@section('page-sub','Kelola pesanan masuk dari pembeli')

@section('content')
<style>
    .stat-tab{background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:.75rem 1rem;text-align:center;cursor:pointer;transition:all .2s;text-decoration:none;display:block;}
    .stat-tab:hover{border-color:#10b981;box-shadow:0 2px 8px rgba(16,185,129,.15);}
    .stat-tab.active{border-color:#10b981;background:#f0fdf4;}
    .stat-tab .num{font-size:1.5rem;font-weight:800;color:#0f172a;}
    .stat-tab .lbl{font-size:.7rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.05em;}
    .table-wrap{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;}
    .data-table{width:100%;border-collapse:collapse;}
    .data-table th{background:#f8fafc;padding:.75rem 1rem;text-align:left;font-size:.75rem;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:.05em;border-bottom:1px solid #e2e8f0;}
    .data-table td{padding:.85rem 1rem;font-size:.875rem;color:#334155;border-bottom:1px solid #f1f5f9;vertical-align:middle;}
    .data-table tr:last-child td{border-bottom:none;}
    .data-table tr:hover td{background:#fafafa;}
    .badge{display:inline-flex;align-items:center;gap:3px;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:600;}
    .s-pending{background:#fef9c3;color:#a16207;}
    .s-confirmed{background:#dbeafe;color:#1d4ed8;}
    .s-preparing{background:#ede9fe;color:#6d28d9;}
    .s-ready{background:#dcfce7;color:#15803d;}
    .s-completed{background:#f0fdf4;color:#166534;}
    .s-cancelled{background:#fee2e2;color:#b91c1c;}
    .search-box{padding:.6rem 1rem .6rem 2.4rem;border:1px solid #e2e8f0;border-radius:10px;font-size:.875rem;color:#334155;background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' stroke='%2394a3b8' stroke-width='2' viewBox='0 0 24 24'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='M21 21l-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center / 16px;outline:none;width:220px;}
    .search-box:focus{border-color:#10b981;}
    .filter-sel{padding:.6rem .9rem;border:1px solid #e2e8f0;border-radius:10px;font-size:.875rem;color:#334155;background:#fff;outline:none;}
    .btn-view{display:inline-flex;align-items:center;gap:.3rem;padding:.4rem .85rem;background:#f0fdf4;color:#15803d;border:none;border-radius:8px;font-size:.78rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .2s;}
    .btn-view:hover{background:#dcfce7;}
    .empty-state{text-align:center;padding:3rem 1rem;color:#94a3b8;}
</style>

@if(session('success'))
<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:.75rem 1rem;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;">
    <i class="fas fa-check-circle" style="color:#16a34a;"></i>
    <p style="color:#15803d;font-size:.875rem;">{{ session('success') }}</p>
</div>
@endif

{{-- Status Tabs --}}
<div style="display:grid;grid-template-columns:repeat(6,1fr);gap:.75rem;margin-bottom:1.25rem;">
    <a href="{{ route('seller.orders.index') }}" class="stat-tab {{ !request('status') ? 'active':'' }}">
        <div class="num">{{ $stats['all'] }}</div>
        <div class="lbl">Semua</div>
    </a>
    <a href="{{ route('seller.orders.index', ['status'=>'pending']) }}" class="stat-tab {{ request('status')=='pending' ? 'active':'' }}">
        <div class="num" style="color:#a16207;">{{ $stats['pending'] }}</div>
        <div class="lbl">Pending</div>
    </a>
    <a href="{{ route('seller.orders.index', ['status'=>'preparing']) }}" class="stat-tab {{ request('status')=='preparing' ? 'active':'' }}">
        <div class="num" style="color:#6d28d9;">{{ $stats['preparing'] }}</div>
        <div class="lbl">Diproses</div>
    </a>
    <a href="{{ route('seller.orders.index', ['status'=>'ready']) }}" class="stat-tab {{ request('status')=='ready' ? 'active':'' }}">
        <div class="num" style="color:#15803d;">{{ $stats['ready'] }}</div>
        <div class="lbl">Siap</div>
    </a>
    <a href="{{ route('seller.orders.index', ['status'=>'completed']) }}" class="stat-tab {{ request('status')=='completed' ? 'active':'' }}">
        <div class="num" style="color:#166534;">{{ $stats['completed'] }}</div>
        <div class="lbl">Selesai</div>
    </a>
    <a href="{{ route('seller.orders.index', ['status'=>'cancelled']) }}" class="stat-tab {{ request('status')=='cancelled' ? 'active':'' }}">
        <div class="num" style="color:#b91c1c;">{{ $stats['cancelled'] }}</div>
        <div class="lbl">Batal</div>
    </a>
</div>

{{-- Table --}}
<div class="table-wrap">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;padding:1rem 1.25rem;border-bottom:1px solid #f1f5f9;">
        <form method="GET" style="display:flex;gap:.6rem;flex-wrap:wrap;">
            @if(request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="search" class="search-box" placeholder="Cari no. order / pembeli..." value="{{ request('search') }}">
            <button type="submit" style="padding:.6rem 1rem;background:#f1f5f9;color:#475569;border:none;border-radius:10px;font-size:.85rem;font-weight:600;cursor:pointer;">
                <i class="fas fa-search" style="font-size:.75rem;"></i> Cari
            </button>
            @if(request('search'))
            <a href="{{ route('seller.orders.index', request('status') ? ['status'=>request('status')] : []) }}"
               style="padding:.6rem 1rem;background:#f1f5f9;color:#475569;border-radius:10px;font-size:.85rem;font-weight:600;text-decoration:none;">
                <i class="fas fa-times" style="font-size:.75rem;"></i> Reset
            </a>
            @endif
        </form>
        <p style="font-size:.8rem;color:#94a3b8;">{{ $orders->total() }} pesanan ditemukan</p>
    </div>

    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>No. Order</th>
                    <th>Pembeli</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th>Waktu</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                <tr>
                    <td>
                        <p style="font-weight:700;color:#0f172a;font-size:.85rem;">#{{ $order->order_number }}</p>
                        <p style="font-size:.72rem;color:#94a3b8;">{{ $order->items->count() }} item</p>
                    </td>
                    <td>
                        <p style="font-weight:600;color:#334155;">{{ $order->buyer->name ?? '-' }}</p>
                        <p style="font-size:.75rem;color:#94a3b8;">{{ $order->buyer->class ?? '' }}</p>
                    </td>
                    <td>
                        <p style="font-weight:700;color:#10b981;">Rp {{ number_format((float)$order->total_amount,0,',','.') }}</p>
                    </td>
                    <td>
                        <span class="badge s-{{ $order->status }}">
                            <i class="fas fa-circle" style="font-size:.4rem;"></i>
                            {{ ucfirst($order->status) }}
                        </span>
                    </td>
                    <td style="font-size:.8rem;color:#64748b;">
                        {{ $order->created_at->format('d M Y') }}<br>
                        <span style="color:#94a3b8;">{{ $order->created_at->format('H:i') }}</span>
                    </td>
                    <td style="text-align:center;">
                        <a href="{{ route('seller.orders.show', $order) }}" class="btn-view">
                            <i class="fas fa-eye" style="font-size:.7rem;"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6">
                        <div class="empty-state">
                            <i class="fas fa-receipt" style="font-size:2.5rem;opacity:.3;display:block;margin-bottom:.75rem;"></i>
                            <p style="font-weight:600;color:#475569;">Belum ada pesanan</p>
                            <p style="font-size:.8rem;margin-top:.25rem;">Pesanan akan muncul saat pembeli memesan lewat aplikasi</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($orders->hasPages())
    <div style="padding:.75rem 1.25rem;border-top:1px solid #f1f5f9;">
        <p style="font-size:.8rem;color:#94a3b8;">Menampilkan {{ $orders->firstItem() }}–{{ $orders->lastItem() }} dari {{ $orders->total() }}</p>
        {{ $orders->links() }}
    </div>
    @endif
</div>
@endsection