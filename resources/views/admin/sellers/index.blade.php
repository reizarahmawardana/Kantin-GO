@extends('layouts.admin')
@section('title', 'Kelola Seller')
@section('page-title', 'Kelola Seller')
@section('page-subtitle', 'Manajemen data seller & kantin')

@section('content')
<style>
    .stat-mini { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:1rem 1.25rem; }
    .badge { display:inline-flex; align-items:center; gap:4px; padding:3px 10px; border-radius:999px; font-size:.72rem; font-weight:600; }
    .badge-active   { background:#dcfce7; color:#15803d; }
    .badge-inactive { background:#fee2e2; color:#b91c1c; }
    .badge-pending  { background:#fef9c3; color:#a16207; }
    .btn-icon { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:8px; border:none; cursor:pointer; transition:all .2s; font-size:.8rem; text-decoration:none; }
    .btn-edit       { background:#eff6ff; color:#2563eb; }
    .btn-edit:hover { background:#dbeafe; }
    .btn-del        { background:#fef2f2; color:#dc2626; }
    .btn-del:hover  { background:#fee2e2; }
    .btn-on         { background:#dcfce7; color:#16a34a; }
    .btn-on:hover   { background:#bbf7d0; }
    .btn-off        { background:#fee2e2; color:#dc2626; }
    .btn-off:hover  { background:#fecaca; }
    .table-wrap { background:#fff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; }
    .data-table { width:100%; border-collapse:collapse; }
    .data-table th { background:#f8fafc; padding:.75rem 1rem; text-align:left; font-size:.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.05em; border-bottom:1px solid #e2e8f0; }
    .data-table td { padding:.85rem 1rem; font-size:.875rem; color:#334155; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
    .data-table tr:last-child td { border-bottom:none; }
    .data-table tr:hover td { background:#fafafa; }
    .avatar { width:36px; height:36px; border-radius:10px; background:linear-gradient(135deg,#6366f1,#8b5cf6); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.75rem; font-weight:700; flex-shrink:0; }
    .search-box { padding:.6rem 1rem .6rem 2.4rem; border:1px solid #e2e8f0; border-radius:10px; font-size:.875rem; color:#334155; background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' stroke='%2394a3b8' stroke-width='2' viewBox='0 0 24 24'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='M21 21l-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center / 16px; width:240px; outline:none; }
    .search-box:focus { border-color:#6366f1; }
    .filter-sel { padding:.6rem .9rem; border:1px solid #e2e8f0; border-radius:10px; font-size:.875rem; color:#334155; background:#fff; outline:none; }
    .btn-primary { display:inline-flex; align-items:center; gap:.4rem; padding:.6rem 1.1rem; background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; border:none; border-radius:10px; font-size:.85rem; font-weight:600; cursor:pointer; text-decoration:none; transition:all .2s; }
    .btn-primary:hover { transform:translateY(-1px); box-shadow:0 4px 15px rgba(99,102,241,.3); }
    .btn-gray { background:#f1f5f9; color:#475569; box-shadow:none; }
    .btn-gray:hover { background:#e2e8f0; transform:none; box-shadow:none; }
    .empty-state { text-align:center; padding:3rem 1rem; color:#94a3b8; }
    .modal-bg { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:999; align-items:center; justify-content:center; }
    .modal-bg.open { display:flex; }
    .modal-box { background:#fff; border-radius:18px; padding:1.5rem; max-width:400px; width:90%; text-align:center; }
</style>

{{-- Stats --}}
<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem;">
    <div class="stat-mini">
        <p style="font-size:.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Total Seller</p>
        <p style="font-size:1.75rem;font-weight:800;color:#0f172a;margin-top:.25rem;">{{ $total }}</p>
    </div>
    <div class="stat-mini">
        <p style="font-size:.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Aktif</p>
        <p style="font-size:1.75rem;font-weight:800;color:#16a34a;margin-top:.25rem;">{{ $active }}</p>
    </div>
    <div class="stat-mini">
        <p style="font-size:.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Pending</p>
        <p style="font-size:1.75rem;font-weight:800;color:#d97706;margin-top:.25rem;">{{ $pending }}</p>
    </div>
</div>

@if(session('success'))
<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:.75rem 1rem;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;">
    <i class="fas fa-check-circle" style="color:#16a34a;"></i>
    <p style="color:#15803d;font-size:.875rem;">{{ session('success') }}</p>
</div>
@endif

<div class="table-wrap">
    {{-- Toolbar --}}
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;padding:1rem 1.25rem;border-bottom:1px solid #f1f5f9;">
        <form method="GET" style="display:flex;gap:.6rem;flex-wrap:wrap;">
            <input type="text" name="search" class="search-box" placeholder="Cari seller / kantin..." value="{{ request('search') }}">
            <select name="status" class="filter-sel" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                <option value="active"   {{ request('status')=='active'   ?'selected':'' }}>Aktif</option>
                <option value="inactive" {{ request('status')=='inactive' ?'selected':'' }}>Nonaktif</option>
                <option value="pending"  {{ request('status')=='pending'  ?'selected':'' }}>Pending</option>
            </select>
            <button type="submit" class="btn-primary btn-gray"><i class="fas fa-search" style="font-size:.75rem;"></i> Cari</button>
            @if(request('search') || request('status'))
            <a href="{{ route('admin.sellers.index') }}" class="btn-primary btn-gray"><i class="fas fa-times" style="font-size:.75rem;"></i> Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.sellers.create') }}" class="btn-primary">
            <i class="fas fa-plus" style="font-size:.75rem;"></i> Tambah Seller
        </a>
    </div>

    {{-- Table --}}
    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Seller</th>
                    <th>Kantin</th>
                    <th>Kontak</th>
                    <th>Status</th>
                    <th>Bergabung</th>
                    <th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sellers as $i => $seller)
                <tr>
                    <td style="color:#94a3b8;font-size:.8rem;">{{ $sellers->firstItem() + $i }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <div class="avatar">{{ strtoupper(substr($seller->name,0,2)) }}</div>
                            <div>
                                <p style="font-weight:600;color:#0f172a;">{{ $seller->name }}</p>
                                <p style="font-size:.75rem;color:#94a3b8;">{{ $seller->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($seller->kantin)
                            <p style="font-weight:600;color:#334155;">{{ $seller->kantin->name }}</p>
                            <p style="font-size:.75rem;color:#94a3b8;">{{ $seller->kantin->location ?? '-' }}</p>
                        @else
                            <span style="color:#cbd5e1;font-size:.8rem;">— Belum ada kantin</span>
                        @endif
                    </td>
                    <td style="color:#64748b;font-size:.85rem;">{{ $seller->phone ?? '—' }}</td>
                    <td>
                        <span class="badge badge-{{ $seller->status }}">
                            <i class="fas fa-circle" style="font-size:.4rem;"></i>
                            {{ ucfirst($seller->status) }}
                        </span>
                    </td>
                    <td style="color:#64748b;font-size:.8rem;">{{ $seller->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;align-items:center;justify-content:center;gap:.4rem;">
                            <form method="POST" action="{{ route('admin.sellers.toggle-status', $seller) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn-icon {{ $seller->status==='active' ? 'btn-on':'btn-off' }}"
                                    title="{{ $seller->status==='active' ? 'Nonaktifkan':'Aktifkan' }}">
                                    <i class="fas fa-power-off"></i>
                                </button>
                            </form>
                            <a href="{{ route('admin.sellers.edit', $seller) }}" class="btn-icon btn-edit" title="Edit">
                                <i class="fas fa-pen"></i>
                            </a>
                            <button onclick="confirmDel({{ $seller->id }},'{{ addslashes($seller->name) }}')" class="btn-icon btn-del" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                            <form id="del-{{ $seller->id }}" method="POST" action="{{ route('admin.sellers.destroy', $seller) }}" style="display:none;">
                                @csrf @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7">
                    <div class="empty-state">
                        <i class="fas fa-store" style="font-size:2.5rem;opacity:.3;display:block;margin-bottom:.75rem;"></i>
                        <p style="font-weight:600;color:#475569;">Belum ada seller</p>
                        <p style="font-size:.8rem;">Klik "Tambah Seller" untuk menambahkan</p>
                    </div>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($sellers->hasPages())
    <div style="padding:.75rem 1.25rem;border-top:1px solid #f1f5f9;display:flex;align-items:center;gap:.5rem;">
        <p style="font-size:.8rem;color:#94a3b8;flex:1;">Menampilkan {{ $sellers->firstItem() }}–{{ $sellers->lastItem() }} dari {{ $sellers->total() }}</p>
        {{ $sellers->links() }}
    </div>
    @endif
</div>

{{-- Modal Hapus --}}
<div class="modal-bg" id="delModal">
    <div class="modal-box">
        <div style="width:52px;height:52px;background:#fef2f2;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <i class="fas fa-trash" style="color:#dc2626;font-size:1.25rem;"></i>
        </div>
        <h3 style="font-size:1rem;font-weight:700;color:#0f172a;margin-bottom:.5rem;">Hapus Seller?</h3>
        <p id="delText" style="font-size:.875rem;color:#64748b;margin-bottom:1.25rem;"></p>
        <div style="display:flex;gap:.75rem;justify-content:center;">
            <button onclick="closeModal()" style="padding:.6rem 1.25rem;border:1px solid #e2e8f0;border-radius:10px;font-size:.85rem;color:#64748b;background:#fff;cursor:pointer;">Batal</button>
            <button id="delBtn" style="padding:.6rem 1.25rem;background:#dc2626;border:none;border-radius:10px;font-size:.85rem;color:#fff;font-weight:600;cursor:pointer;">Ya, Hapus</button>
        </div>
    </div>
</div>

<script>
let delTarget = null;
function confirmDel(id, name) {
    delTarget = id;
    document.getElementById('delText').textContent = `Seller "${name}" beserta data kantinnya akan dihapus permanen.`;
    document.getElementById('delModal').classList.add('open');
}
function closeModal() {
    document.getElementById('delModal').classList.remove('open');
    delTarget = null;
}
document.getElementById('delBtn').onclick = () => { if(delTarget) document.getElementById('del-'+delTarget).submit(); };
document.getElementById('delModal').onclick = (e) => { if(e.target===document.getElementById('delModal')) closeModal(); };
</script>
@endsection