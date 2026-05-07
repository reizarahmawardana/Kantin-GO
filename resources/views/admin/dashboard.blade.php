@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan data sistem Kantin-GO')

@section('content')

{{-- Stat Cards --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-indigo-100 flex items-center justify-center">
                <i class="fas fa-store text-indigo-600 text-sm"></i>
            </div>
            <span class="text-xs font-semibold text-green-600 bg-green-50 px-2 py-1 rounded-full">
                {{ $stats['active_sellers'] }} aktif
            </span>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['total_sellers'] }}</p>
        <p class="text-slate-400 text-xs mt-1">Total Seller</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-blue-100 flex items-center justify-center">
                <i class="fas fa-users text-blue-600 text-sm"></i>
            </div>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['total_buyers'] }}</p>
        <p class="text-slate-400 text-xs mt-1">Total Pembeli</p>
    </div>

    <div class="bg-white rounded-2xl p-5 shadow-sm border border-slate-100 hover:shadow-md transition-shadow">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-amber-100 flex items-center justify-center">
                <i class="fas fa-receipt text-amber-600 text-sm"></i>
            </div>
            <span class="text-xs font-semibold text-amber-600 bg-amber-50 px-2 py-1 rounded-full">
                +{{ $stats['orders_today'] }} hari ini
            </span>
        </div>
        <p class="text-2xl font-bold text-slate-800">{{ $stats['total_orders'] }}</p>
        <p class="text-slate-400 text-xs mt-1">Total Transaksi</p>
    </div>

    <div class="bg-gradient-to-br from-indigo-600 to-purple-600 rounded-2xl p-5 shadow-sm">
        <div class="flex items-center justify-between mb-3">
            <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                <i class="fas fa-coins text-white text-sm"></i>
            </div>
            <span class="text-xs font-semibold text-white/80 bg-white/10 px-2 py-1 rounded-full">Hari ini</span>
        </div>
        <p class="text-2xl font-bold text-white">Rp {{ number_format($stats['revenue_today'], 0, ',', '.') }}</p>
        <p class="text-indigo-200 text-xs mt-1">Total Revenue</p>
    </div>
</div>

{{-- Tables Row --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

    {{-- Recent Sellers --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100">
        <div class="flex items-center justify-between p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Seller Terbaru</h3>
            <a href="{{ route('admin.sellers.index') }}" class="text-indigo-600 text-sm font-medium hover:text-indigo-800">
                Lihat semua →
            </a>
        </div>
        <div class="divide-y divide-slate-50">
            @forelse($recent_sellers as $seller)
            <div class="flex items-center gap-3 px-5 py-3 hover:bg-slate-50 transition-colors">
                <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-700 text-xs font-bold flex-shrink-0">
                    {{ strtoupper(substr($seller->name, 0, 2)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="text-slate-800 text-sm font-medium truncate">{{ $seller->name }}</p>
                    <p class="text-slate-400 text-xs truncate">{{ $seller->kantin->name ?? '-' }}</p>
                </div>
                <span class="text-xs font-semibold px-2 py-1 rounded-full flex-shrink-0
                    {{ $seller->status === 'active' ? 'text-green-700 bg-green-50' :
                       ($seller->status === 'pending' ? 'text-amber-700 bg-amber-50' : 'text-red-700 bg-red-50') }}">
                    {{ ucfirst($seller->status) }}
                </span>
            </div>
            @empty
            <div class="px-5 py-8 text-center text-slate-400 text-sm">Belum ada seller terdaftar</div>
            @endforelse
        </div>
    </div>

    {{-- Quick Stats --}}
    <div class="bg-white rounded-2xl shadow-sm border border-slate-100">
        <div class="p-5 border-b border-slate-100">
            <h3 class="font-semibold text-slate-800">Ringkasan Platform</h3>
        </div>
        <div class="p-5 space-y-4">
            <div>
                <div class="flex justify-between text-sm mb-2">
                    <span class="text-slate-600">Seller Aktif</span>
                    <span class="font-semibold text-slate-800">
                        {{ $stats['active_sellers'] }}/{{ $stats['total_sellers'] }}
                    </span>
                </div>
                <div class="h-2 bg-slate-100 rounded-full overflow-hidden">
                    <div class="h-full bg-indigo-500 rounded-full transition-all duration-700"
                         style="width: {{ $stats['total_sellers'] > 0 ? ($stats['active_sellers']/$stats['total_sellers'])*100 : 0 }}%">
                    </div>
                </div>
            </div>
            <div class="grid grid-cols-3 gap-3 pt-2">
                <div class="text-center p-3 bg-slate-50 rounded-xl">
                    <p class="text-lg font-bold text-slate-800">{{ $stats['total_kantins'] }}</p>
                    <p class="text-xs text-slate-400 mt-1">Kantin</p>
                </div>
                <div class="text-center p-3 bg-slate-50 rounded-xl">
                    <p class="text-lg font-bold text-slate-800">{{ $stats['total_products'] }}</p>
                    <p class="text-xs text-slate-400 mt-1">Produk</p>
                </div>
                <div class="text-center p-3 bg-slate-50 rounded-xl">
                    <p class="text-lg font-bold text-slate-800">{{ $stats['total_buyers'] }}</p>
                    <p class="text-xs text-slate-400 mt-1">Pembeli</p>
                </div>
            </div>
            <div class="pt-2 border-t border-slate-100 flex gap-3">
                <a href="{{ route('admin.sellers.create') }}"
                   class="flex-1 text-center bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium py-2.5 rounded-xl transition-colors">
                    + Tambah Seller
                </a>
                <a href="{{ route('admin.buyers.index') }}"
                   class="flex-1 text-center bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-medium py-2.5 rounded-xl transition-colors">
                    Lihat Pembeli
                </a>
            </div>
        </div>
    </div>
</div>

@endsection