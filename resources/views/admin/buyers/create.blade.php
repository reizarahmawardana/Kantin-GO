@extends('layouts.admin')
@section('title', 'Tambah Pembeli')
@section('page-title', 'Tambah Pembeli')
@section('page-subtitle', 'Daftarkan akun pembeli baru')

@section('content')
<style>
    .card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;margin-bottom:1rem;}
    .card-head{padding:1.25rem 1.5rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:.75rem;}
    .card-icon{width:36px;height:36px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:.85rem;}
    .card-body{padding:1.5rem;}
    .grid2{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
    .fg{display:flex;flex-direction:column;gap:.4rem;}
    .lbl{font-size:.8rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.04em;}
    .lbl span{color:#ef4444;}
    .inp{padding:.65rem .9rem;border:1px solid #e2e8f0;border-radius:10px;font-size:.875rem;color:#0f172a;font-family:inherit;width:100%;outline:none;transition:border-color .2s,box-shadow .2s;}
    .inp:focus{border-color:#6366f1;box-shadow:0 0 0 3px rgba(99,102,241,.12);}
    .inp.err{border-color:#ef4444;}
    .errmsg{font-size:.775rem;color:#ef4444;}
    .hint{font-size:.775rem;color:#94a3b8;}
    .btn-primary{display:inline-flex;align-items:center;gap:.4rem;padding:.7rem 1.5rem;background:linear-gradient(135deg,#6366f1,#8b5cf6);color:#fff;border:none;border-radius:10px;font-size:.875rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s;text-decoration:none;}
    .btn-primary:hover{transform:translateY(-1px);box-shadow:0 4px 15px rgba(99,102,241,.3);}
    .btn-sec{display:inline-flex;align-items:center;gap:.4rem;padding:.7rem 1.5rem;background:#f8fafc;color:#475569;border:1px solid #e2e8f0;border-radius:10px;font-size:.875rem;font-weight:600;text-decoration:none;}
    @media(max-width:640px){.grid2{grid-template-columns:1fr;}}
</style>
<div style="max-width:680px;">
    <a href="{{ route('admin.buyers.index') }}" style="display:inline-flex;align-items:center;gap:.4rem;color:#64748b;font-size:.875rem;text-decoration:none;margin-bottom:1.25rem;">
        <i class="fas fa-arrow-left" style="font-size:.75rem;"></i> Kembali
    </a>
    @if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:.75rem 1rem;margin-bottom:1rem;">
        <p style="color:#dc2626;font-size:.875rem;font-weight:600;margin-bottom:.4rem;"><i class="fas fa-exclamation-circle"></i> Terdapat kesalahan:</p>
        <ul style="list-style:disc;padding-left:1.5rem;">@foreach($errors->all() as $e)<li style="color:#ef4444;font-size:.8rem;">{{ $e }}</li>@endforeach</ul>
    </div>
    @endif
    <form method="POST" action="{{ route('admin.buyers.store') }}">
        @csrf
        <div class="card">
            <div class="card-head">
                <div class="card-icon" style="background:#eff6ff;color:#3b82f6;"><i class="fas fa-user-graduate"></i></div>
                <div>
                    <p style="font-weight:700;color:#0f172a;font-size:.9rem;">Data Pembeli / Siswa</p>
                    <p style="font-size:.75rem;color:#94a3b8;">Akun untuk login di aplikasi mobile</p>
                </div>
            </div>
            <div class="card-body">
                <div class="grid2">
                    <div class="fg">
                        <label class="lbl">Nama Lengkap <span>*</span></label>
                        <input type="text" name="name" class="inp {{ $errors->has('name')?'err':'' }}" value="{{ old('name') }}" placeholder="Nama siswa" required>
                        @error('name')<p class="errmsg">{{ $message }}</p>@enderror
                    </div>
                    <div class="fg">
                        <label class="lbl">Email <span>*</span></label>
                        <input type="email" name="email" class="inp {{ $errors->has('email')?'err':'' }}" value="{{ old('email') }}" placeholder="siswa@email.com" required>
                        @error('email')<p class="errmsg">{{ $message }}</p>@enderror
                    </div>
                    <div class="fg">
                        <label class="lbl">Password <span>*</span></label>
                        <div style="position:relative;">
                            <input type="password" name="password" id="pw" class="inp" placeholder="Min. 8 karakter" style="padding-right:2.5rem;" required>
                            <button type="button" onclick="togglePw()" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;"><i class="fas fa-eye" id="eyeIco"></i></button>
                        </div>
                        @error('password')<p class="errmsg">{{ $message }}</p>@enderror
                    </div>
                    <div class="fg">
                        <label class="lbl">Kelas</label>
                        <input type="text" name="class" class="inp" value="{{ old('class') }}" placeholder="Contoh: X RPL 1">
                        <p class="hint">Kelas / jurusan siswa</p>
                    </div>
                    <div class="fg">
                        <label class="lbl">No. Telepon</label>
                        <input type="text" name="phone" class="inp" value="{{ old('phone') }}" placeholder="08xxxxxxxxxx">
                    </div>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:.75rem;justify-content:flex-end;">
            <a href="{{ route('admin.buyers.index') }}" class="btn-sec"><i class="fas fa-times" style="font-size:.75rem;"></i> Batal</a>
            <button type="submit" class="btn-primary"><i class="fas fa-plus" style="font-size:.75rem;"></i> Tambah Pembeli</button>
        </div>
    </form>
</div>
<script>
function togglePw(){const i=document.getElementById('pw'),e=document.getElementById('eyeIco');i.type=i.type==='password'?'text':'password';e.classList.toggle('fa-eye');e.classList.toggle('fa-eye-slash');}
</script>
@endsection