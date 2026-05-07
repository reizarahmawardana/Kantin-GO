@extends('layouts.seller')
@section('title','Produk Saya')
@section('page-title','Produk Saya')
@section('page-sub','Kelola semua produk kantin Anda')

@section('content')
<style>
    .product-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(220px,1fr));gap:1rem;}
    .product-card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;transition:all .2s;}
    .product-card:hover{box-shadow:0 4px 20px rgba(0,0,0,.08);transform:translateY(-2px);}
    .product-img-wrap{position:relative;height:160px;background:#f8fafc;display:flex;align-items:center;justify-content:center;}
    .product-img-wrap img{width:100%;height:160px;object-fit:cover;}
    .product-img-placeholder{font-size:3rem;color:#e2e8f0;}
    .avail-badge{position:absolute;top:.6rem;right:.6rem;padding:3px 8px;border-radius:999px;font-size:.65rem;font-weight:700;}
    .avail-yes{background:#dcfce7;color:#15803d;}
    .avail-no{background:#fee2e2;color:#b91c1c;}
    .product-body{padding:.9rem;}
    .product-name{font-weight:700;color:#0f172a;font-size:.9rem;margin-bottom:.25rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
    .product-cat{font-size:.7rem;color:#94a3b8;margin-bottom:.5rem;}
    .product-price{font-size:1rem;font-weight:800;color:#10b981;}
    .product-stock{font-size:.75rem;color:#64748b;margin-top:.2rem;}
    .product-actions{display:flex;gap:.4rem;margin-top:.75rem;padding-top:.75rem;border-top:1px solid #f1f5f9;}
    .act-btn{flex:1;display:flex;align-items:center;justify-content:center;gap:.3rem;padding:.5rem;border-radius:8px;font-size:.75rem;font-weight:600;border:none;cursor:pointer;font-family:inherit;text-decoration:none;transition:all .2s;}
    .act-edit{background:#eff6ff;color:#2563eb;}
    .act-edit:hover{background:#dbeafe;}
    .act-toggle-on{background:#dcfce7;color:#15803d;}
    .act-toggle-on:hover{background:#bbf7d0;}
    .act-toggle-off{background:#fef9c3;color:#a16207;}
    .act-toggle-off:hover{background:#fef08a;}
    .act-del{background:#fef2f2;color:#dc2626;}
    .act-del:hover{background:#fee2e2;}
    .toolbar{background:#fff;border:1px solid #e2e8f0;border-radius:14px;padding:.85rem 1.1rem;display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;margin-bottom:1.25rem;}
    .search-box{padding:.55rem 1rem .55rem 2.2rem;border:1px solid #e2e8f0;border-radius:10px;font-size:.85rem;color:#334155;background:#f8fafc url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' stroke='%2394a3b8' stroke-width='2' viewBox='0 0 24 24'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='M21 21l-4.35-4.35'/%3E%3C/svg%3E") no-repeat 8px center / 14px;outline:none;width:200px;}
    .search-box:focus{border-color:#10b981;}
    .btn-add{display:inline-flex;align-items:center;gap:.4rem;padding:.6rem 1.1rem;background:linear-gradient(135deg,#10b981,#059669);color:#fff;border:none;border-radius:10px;font-size:.85rem;font-weight:600;cursor:pointer;text-decoration:none;transition:all .2s;font-family:inherit;}
    .btn-add:hover{transform:translateY(-1px);box-shadow:0 4px 15px rgba(16,185,129,.3);}
    .modal-bg{display:none;position:fixed;inset:0;background:rgba(0,0,0,.5);z-index:999;align-items:center;justify-content:center;}
    .modal-bg.open{display:flex;}
    .modal-box{background:#fff;border-radius:18px;padding:1.5rem;max-width:400px;width:90%;text-align:center;}
    .empty-state{text-align:center;padding:4rem 1rem;background:#fff;border:1px solid #e2e8f0;border-radius:16px;}
</style>

<div class="toolbar">
    <div style="display:flex;align-items:center;gap:.5rem;">
        <input type="text" id="searchInp" class="search-box" placeholder="Cari produk..." oninput="filterProducts()">
        <span style="font-size:.8rem;color:#94a3b8;">{{ $products->total() }} produk</span>
    </div>
    <a href="{{ route('seller.products.create') }}" class="btn-add">
        <i class="fas fa-plus" style="font-size:.75rem;"></i> Tambah Produk
    </a>
</div>

@if($products->count() > 0)
<div class="product-grid" id="productGrid">
    @foreach($products as $product)
    <div class="product-card" data-name="{{ strtolower($product->name) }}">
        <div class="product-img-wrap">
            @if($product->photo)
            <img src="{{ asset('storage/'.$product->photo) }}" alt="{{ $product->name }}">
            @else
            <i class="fas fa-image product-img-placeholder"></i>
            @endif
            <span class="avail-badge {{ $product->is_available ? 'avail-yes':'avail-no' }}">
                {{ $product->is_available ? '✓ Tersedia':'✕ Habis' }}
            </span>
        </div>
        <div class="product-body">
            <div class="product-name" title="{{ $product->name }}">{{ $product->name }}</div>
            @if($product->category)
            <div class="product-cat"><i class="fas fa-tag" style="font-size:.6rem;"></i> {{ $product->category }}</div>
            @endif
            <div class="product-price">Rp {{ number_format($product->price,0,',','.') }}</div>
            <div class="product-stock"><i class="fas fa-cubes" style="font-size:.65rem;"></i> Stok: {{ $product->stock }}</div>

            <div class="product-actions">
                <a href="{{ route('seller.products.edit',$product) }}" class="act-btn act-edit">
                    <i class="fas fa-pen" style="font-size:.65rem;"></i> Edit
                </a>
                <form method="POST" action="{{ route('seller.products.toggle',$product) }}" style="flex:1;">
                    @csrf @method('PATCH')
                    <button type="submit" class="act-btn {{ $product->is_available ? 'act-toggle-on':'act-toggle-off' }}" style="width:100%;">
                        <i class="fas fa-{{ $product->is_available ? 'eye-slash':'eye' }}" style="font-size:.65rem;"></i>
                        {{ $product->is_available ? 'Hide':'Show' }}
                    </button>
                </form>
                <button onclick="confirmDel({{ $product->id }},'{{ addslashes($product->name) }}')" class="act-btn act-del">
                    <i class="fas fa-trash" style="font-size:.65rem;"></i>
                </button>
                <form id="del-{{ $product->id }}" method="POST" action="{{ route('seller.products.destroy',$product) }}" style="display:none;">
                    @csrf @method('DELETE')
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>

@if($products->hasPages())
<div style="margin-top:1.25rem;">{{ $products->links() }}</div>
@endif

@else
<div class="empty-state">
    <div style="font-size:4rem;margin-bottom:1rem;">🛒</div>
    <p style="font-size:1.1rem;font-weight:700;color:#334155;margin-bottom:.5rem;">Belum ada produk</p>
    <p style="font-size:.875rem;color:#94a3b8;margin-bottom:1.25rem;">Mulai tambahkan produk untuk kantin Anda</p>
    <a href="{{ route('seller.products.create') }}" class="btn-add" style="display:inline-flex;">
        <i class="fas fa-plus" style="font-size:.75rem;"></i> Tambah Produk Pertama
    </a>
</div>
@endif

<div class="modal-bg" id="delModal">
    <div class="modal-box">
        <div style="width:52px;height:52px;background:#fef2f2;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <i class="fas fa-trash" style="color:#dc2626;font-size:1.25rem;"></i>
        </div>
        <h3 style="font-size:1rem;font-weight:700;color:#0f172a;margin-bottom:.5rem;">Hapus Produk?</h3>
        <p id="delText" style="font-size:.875rem;color:#64748b;margin-bottom:1.25rem;"></p>
        <div style="display:flex;gap:.75rem;justify-content:center;">
            <button onclick="closeModal()" style="padding:.6rem 1.25rem;border:1px solid #e2e8f0;border-radius:10px;font-size:.85rem;color:#64748b;background:#fff;cursor:pointer;">Batal</button>
            <button id="delBtn" style="padding:.6rem 1.25rem;background:#dc2626;border:none;border-radius:10px;font-size:.85rem;color:#fff;font-weight:600;cursor:pointer;">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
let delTarget=null;
function confirmDel(id,name){delTarget=id;document.getElementById('delText').textContent=`Produk "${name}" akan dihapus permanen.`;document.getElementById('delModal').classList.add('open');}
function closeModal(){document.getElementById('delModal').classList.remove('open');delTarget=null;}
document.getElementById('delBtn').onclick=()=>{if(delTarget)document.getElementById('del-'+delTarget).submit();};
document.getElementById('delModal').onclick=(e)=>{if(e.target===document.getElementById('delModal'))closeModal();};
function filterProducts(){
    const q=document.getElementById('searchInp').value.toLowerCase();
    document.querySelectorAll('.product-card').forEach(c=>{
        c.style.display=c.dataset.name.includes(q)?'':'none';
    });
}
</script>
@endsection