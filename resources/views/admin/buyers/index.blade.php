@extends('layouts.admin')
@section('title', 'Kelola Pembeli')
@section('page-title', 'Kelola Pembeli')
@section('page-subtitle', 'Manajemen data siswa pembeli')

@section('content')
<style>
    .stat-mini { background:#fff; border:1px solid #e2e8f0; border-radius:14px; padding:1rem 1.25rem; }
    .btn-icon { display:inline-flex; align-items:center; justify-content:center; width:32px; height:32px; border-radius:8px; border:none; cursor:pointer; transition:all .2s; font-size:.8rem; text-decoration:none; }
    .btn-edit { background:#eff6ff; color:#2563eb; }
    .btn-edit:hover { background:#dbeafe; }
    .btn-del  { background:#fef2f2; color:#dc2626; }
    .btn-del:hover  { background:#fee2e2; }
    .table-wrap { background:#fff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; }
    .data-table { width:100%; border-collapse:collapse; }
    .data-table th { background:#f8fafc; padding:.75rem 1rem; text-align:left; font-size:.75rem; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:.05em; border-bottom:1px solid #e2e8f0; }
    .data-table td { padding:.85rem 1rem; font-size:.875rem; color:#334155; border-bottom:1px solid #f1f5f9; vertical-align:middle; }
    .data-table tr:last-child td { border-bottom:none; }
    .data-table tr:hover td { background:#fafafa; }
    .avatar { width:36px; height:36px; border-radius:10px; background:linear-gradient(135deg,#3b82f6,#06b6d4); display:flex; align-items:center; justify-content:center; color:#fff; font-size:.75rem; font-weight:700; flex-shrink:0; }
    .search-box { padding:.6rem 1rem .6rem 2.4rem; border:1px solid #e2e8f0; border-radius:10px; font-size:.875rem; color:#334155; background:#fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' stroke='%2394a3b8' stroke-width='2' viewBox='0 0 24 24'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cpath d='M21 21l-4.35-4.35'/%3E%3C/svg%3E") no-repeat 10px center / 16px; width:240px; outline:none; }
    .search-box:focus { border-color:#6366f1; }
    .btn-primary { display:inline-flex; align-items:center; gap:.4rem; padding:.6rem 1.1rem; background:linear-gradient(135deg,#6366f1,#8b5cf6); color:#fff; border:none; border-radius:10px; font-size:.85rem; font-weight:600; cursor:pointer; text-decoration:none; transition:all .2s; }
    .btn-primary:hover { transform:translateY(-1px); box-shadow:0 4px 15px rgba(99,102,241,.3); }
    .btn-gray { background:#f1f5f9; color:#475569; box-shadow:none; }
    .btn-gray:hover { background:#e2e8f0; transform:none; box-shadow:none; }
    .modal-bg { display:none; position:fixed; inset:0; background:rgba(0,0,0,.5); z-index:999; align-items:center; justify-content:center; }
    .modal-bg.open { display:flex; }
    .modal-box { background:#fff; border-radius:18px; padding:1.5rem; max-width:400px; width:90%; text-align:center; }
</style>

<div style="display:grid;grid-template-columns:repeat(3,1fr);gap:1rem;margin-bottom:1.5rem;">
    <div class="stat-mini">
        <p style="font-size:.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Total Pembeli</p>
        <p style="font-size:1.75rem;font-weight:800;color:#0f172a;margin-top:.25rem;">{{ $total }}</p>
    </div>
    <div class="stat-mini">
        <p style="font-size:.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Bulan Ini</p>
        <p style="font-size:1.75rem;font-weight:800;color:#2563eb;margin-top:.25rem;">{{ \App\Models\Buyer::whereMonth('created_at',now()->month)->count() }}</p>
    </div>
    <div class="stat-mini">
        <p style="font-size:.75rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:.05em;">Hari Ini</p>
        <p style="font-size:1.75rem;font-weight:800;color:#16a34a;margin-top:.25rem;">{{ \App\Models\Buyer::whereDate('created_at',today())->count() }}</p>
    </div>
</div>

@if(session('success'))
<div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:.75rem 1rem;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;">
    <i class="fas fa-check-circle" style="color:#16a34a;"></i>
    <p style="color:#15803d;font-size:.875rem;">{{ session('success') }}</p>
</div>
@endif

<div class="table-wrap">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:.75rem;padding:1rem 1.25rem;border-bottom:1px solid #f1f5f9;">
        <form method="GET" style="display:flex;gap:.6rem;">
            <input type="text" name="search" class="search-box" placeholder="Cari nama / email / kelas..." value="{{ request('search') }}">
            <button type="submit" class="btn-primary btn-gray"><i class="fas fa-search" style="font-size:.75rem;"></i> Cari</button>
            @if(request('search'))
            <a href="{{ route('admin.buyers.index') }}" class="btn-primary btn-gray"><i class="fas fa-times" style="font-size:.75rem;"></i> Reset</a>
            @endif
        </form>
        <a href="{{ route('admin.buyers.create') }}" class="btn-primary">
            <i class="fas fa-plus" style="font-size:.75rem;"></i> Tambah Pembeli
        </a>
    </div>

    <div style="overflow-x:auto;">
        <table class="data-table">
            <thead>
                <tr>
                    <th>#</th><th>Pembeli</th><th>Kelas</th><th>No. HP</th><th>Total Order</th><th>Bergabung</th><th style="text-align:center;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($buyers as $i => $buyer)
                <tr>
                    <td style="color:#94a3b8;font-size:.8rem;">{{ $buyers->firstItem() + $i }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:.75rem;">
                            <div class="avatar">{{ strtoupper(substr($buyer->name,0,2)) }}</div>
                            <div>
                                <p style="font-weight:600;color:#0f172a;">{{ $buyer->name }}</p>
                                <p style="font-size:.75rem;color:#94a3b8;">{{ $buyer->email }}</p>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if($buyer->class)
                        <span style="background:#eff6ff;color:#1d4ed8;padding:3px 10px;border-radius:999px;font-size:.72rem;font-weight:600;">{{ $buyer->class }}</span>
                        @else
                        <span style="color:#cbd5e1;font-size:.8rem;">—</span>
                        @endif
                    </td>
                    <td style="color:#64748b;font-size:.85rem;">{{ $buyer->phone ?? '—' }}</td>
                    <td>
                        <span style="font-weight:700;color:#0f172a;">{{ $buyer->orders_count }}</span>
                        <span style="font-size:.75rem;color:#94a3b8;"> pesanan</span>
                    </td>
                    <td style="color:#64748b;font-size:.8rem;">{{ $buyer->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;align-items:center;justify-content:center;gap:.4rem;">
                            <a href="{{ route('admin.buyers.edit', $buyer) }}" class="btn-icon btn-edit" title="Edit"><i class="fas fa-pen"></i></a>
                            <button onclick="confirmDel({{ $buyer->id }},'{{ addslashes($buyer->name) }}')" class="btn-icon btn-del" title="Hapus"><i class="fas fa-trash"></i></button>
                            <form id="del-{{ $buyer->id }}" method="POST" action="{{ route('admin.buyers.destroy', $buyer) }}" style="display:none;">
                                @csrf @method('DELETE')
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:3rem;color:#94a3b8;">
                    <i class="fas fa-users" style="font-size:2.5rem;opacity:.3;display:block;margin-bottom:.75rem;"></i>
                    <p style="font-weight:600;color:#475569;">Belum ada pembeli</p>
                    <p style="font-size:.8rem;">Pembeli akan muncul saat mendaftar via aplikasi mobile</p>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($buyers->hasPages())
    <div style="padding:.75rem 1.25rem;border-top:1px solid #f1f5f9;">
        <p style="font-size:.8rem;color:#94a3b8;">Menampilkan {{ $buyers->firstItem() }}–{{ $buyers->lastItem() }} dari {{ $buyers->total() }}</p>
        {{ $buyers->links() }}
    </div>
    @endif
</div>

<div class="modal-bg" id="delModal">
    <div class="modal-box">
        <div style="width:52px;height:52px;background:#fef2f2;border-radius:14px;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
            <i class="fas fa-user-times" style="color:#dc2626;font-size:1.25rem;"></i>
        </div>
        <h3 style="font-size:1rem;font-weight:700;color:#0f172a;margin-bottom:.5rem;">Hapus Pembeli?</h3>
        <p id="delText" style="font-size:.875rem;color:#64748b;margin-bottom:1.25rem;"></p>
        <div style="display:flex;gap:.75rem;justify-content:center;">
            <button onclick="closeModal()" style="padding:.6rem 1.25rem;border:1px solid #e2e8f0;border-radius:10px;font-size:.85rem;color:#64748b;background:#fff;cursor:pointer;">Batal</button>
            <button id="delBtn" style="padding:.6rem 1.25rem;background:#dc2626;border:none;border-radius:10px;font-size:.85rem;color:#fff;font-weight:600;cursor:pointer;">Ya, Hapus</button>
        </div>
    </div>
</div>
<script>
let delTarget=null;
function confirmDel(id,name){delTarget=id;document.getElementById('delText').textContent=`Pembeli "${name}" akan dihapus permanen.`;document.getElementById('delModal').classList.add('open');}
function closeModal(){document.getElementById('delModal').classList.remove('open');delTarget=null;}
document.getElementById('delBtn').onclick=()=>{if(delTarget)document.getElementById('del-'+delTarget).submit();};
document.getElementById('delModal').onclick=(e)=>{if(e.target===document.getElementById('delModal'))closeModal();};
</script>
@endsection