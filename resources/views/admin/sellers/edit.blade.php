@extends('layouts.admin')
@section('title', 'Edit Seller')
@section('page-title', 'Edit Seller')
@section('page-subtitle', 'Perbarui data seller & kantin')

@section('content')
<style>
    .card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .card-head {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: .75rem;
    }

    .card-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .85rem;
    }

    .card-body {
        padding: 1.5rem;
    }

    .grid2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }

    .fg {
        display: flex;
        flex-direction: column;
        gap: .4rem;
    }

    .lbl {
        font-size: .8rem;
        font-weight: 700;
        color: #374151;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .lbl span {
        color: #ef4444;
    }

    .inp {
        padding: .65rem .9rem;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: .875rem;
        color: #0f172a;
        font-family: inherit;
        width: 100%;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .inp:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, .12);
    }

    .inp.err {
        border-color: #ef4444;
    }

    .errmsg {
        font-size: .775rem;
        color: #ef4444;
    }

    .hint {
        font-size: .775rem;
        color: #94a3b8;
    }

    .sel {
        appearance: none;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath d='M19 9l-7 7-7-7'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right .75rem center;
        background-size: 14px;
        padding-right: 2.25rem;
    }

    .btn-primary {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .7rem 1.5rem;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: .875rem;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        transition: all .2s;
        text-decoration: none;
    }

    .btn-primary:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(99, 102, 241, .3);
    }

    .btn-sec {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .7rem 1.5rem;
        background: #f8fafc;
        color: #475569;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        font-size: .875rem;
        font-weight: 600;
        text-decoration: none;
    }

    @media(max-width:640px) {
        .grid2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div style="max-width:780px;">
    <a href="{{ route('admin.sellers.index') }}" style="display:inline-flex;align-items:center;gap:.4rem;color:#64748b;font-size:.875rem;text-decoration:none;margin-bottom:1.25rem;">
        <i class="fas fa-arrow-left" style="font-size:.75rem;"></i> Kembali
    </a>

    {{-- Header seller --}}
    <div class="card" style="margin-bottom:1rem;">
        <div style="padding:1.25rem 1.5rem;display:flex;align-items:center;gap:1rem;">
            <div style="width:48px;height:48px;background:linear-gradient(135deg,#6366f1,#8b5cf6);border-radius:14px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:1rem;font-weight:800;flex-shrink:0;">
                {{ strtoupper(substr($seller->name,0,2)) }}
            </div>
            <div style="flex:1;">
                <p style="font-weight:700;color:#0f172a;">{{ $seller->name }}</p>
                <p style="font-size:.8rem;color:#94a3b8;">{{ $seller->email }} &middot; Bergabung {{ $seller->created_at->format('d M Y') }}</p>
            </div>
            @php
            $sc = ['active'=>['#dcfce7','#15803d'], 'pending'=>['#fef9c3','#a16207'], 'inactive'=>['#fee2e2','#b91c1c']];
            $col = $sc[$seller->status] ?? ['#f1f5f9','#64748b'];
            @endphp
            <span style="background:{{ $col[0] }};color:{{ $col[1] }};padding:4px 12px;border-radius:999px;font-size:.75rem;font-weight:700;">
                {{ ucfirst($seller->status) }}
            </span>
        </div>
    </div>

    @if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:.75rem 1rem;margin-bottom:1rem;">
        <p style="color:#dc2626;font-size:.875rem;font-weight:600;margin-bottom:.4rem;"><i class="fas fa-exclamation-circle"></i> Terdapat kesalahan:</p>
        <ul style="list-style:disc;padding-left:1.5rem;">
            @foreach($errors->all() as $e)<li style="color:#ef4444;font-size:.8rem;">{{ $e }}</li>@endforeach
        </ul>
    </div>
    @endif

    <form method="POST" action="{{ route('admin.sellers.update', $seller) }}">
        @csrf @method('PUT')

        <div class="card">
            <div class="card-head">
                <div class="card-icon" style="background:#eff6ff;color:#3b82f6;"><i class="fas fa-user"></i></div>
                <div>
                    <p style="font-weight:700;color:#0f172a;font-size:.9rem;">Informasi Seller</p>
                    <p style="font-size:.75rem;color:#94a3b8;">Kosongkan password jika tidak ingin diubah</p>
                </div>
            </div>
            <div class="card-body">
                <div class="grid2">
                    <div class="fg">
                        <label class="lbl">Nama Lengkap <span>*</span></label>
                        <input type="text" name="name" class="inp {{ $errors->has('name')?'err':'' }}" value="{{ old('name',$seller->name) }}" required>
                        @error('name')<p class="errmsg">{{ $message }}</p>@enderror
                    </div>
                    <div class="fg">
                        <label class="lbl">Email <span>*</span></label>
                        <input type="email" name="email" class="inp {{ $errors->has('email')?'err':'' }}" value="{{ old('email',$seller->email) }}" required>
                        @error('email')<p class="errmsg">{{ $message }}</p>@enderror
                    </div>
                    <div class="fg">
                        <label class="lbl">Password Baru</label>
                        <div style="position:relative;">
                            <input type="password" name="password" id="pw" class="inp" placeholder="Kosongkan jika tidak diubah" style="padding-right:2.5rem;">
                            <button type="button" onclick="togglePw()" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:#94a3b8;"><i class="fas fa-eye" id="eyeIco"></i></button>
                        </div>
                        <p class="hint">Min. 8 karakter jika diubah</p>
                    </div>
                    <div class="fg">
                        <label class="lbl">No. Telepon</label>
                        <input type="text" name="phone" class="inp" value="{{ old('phone',$seller->phone) }}" placeholder="08xxxxxxxxxx">
                    </div>
                    <div class="fg">
                        <label class="lbl">Status Akun <span>*</span></label>
                        <select name="status" class="inp sel">
                            <option value="active" {{ old('status',$seller->status)=='active'  ?'selected':'' }}>Aktif</option>
                            <option value="pending" {{ old('status',$seller->status)=='pending' ?'selected':'' }}>Pending</option>
                            <option value="inactive" {{ old('status',$seller->status)=='inactive'?'selected':'' }}>Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
        </div>

        @if($seller->kantin)
        <div class="card">
            <div class="card-head">
                <div class="card-icon" style="background:#f0fdf4;color:#16a34a;"><i class="fas fa-store"></i></div>
                <div>
                    <p style="font-weight:700;color:#0f172a;font-size:.9rem;">Informasi Kantin</p>
                    <p style="font-size:.75rem;color:#94a3b8;">Data kantin yang dikelola seller ini</p>
                </div>
            </div>
            <div class="card-body">
                <div class="grid2">
                    <div class="fg">
                        <label class="lbl">Nama Kantin</label>
                        <input type="text" name="kantin_name" class="inp {{ $errors->has('kantin_name')?'err':'' }}" value="{{ old('kantin_name',$seller->kantin->name) }}">
                        @error('kantin_name')<p class="errmsg">{{ $message }}</p>@enderror
                        <p class="hint"><i class="fas fa-info-circle"></i> Nama kantin harus unik</p>
                    </div>
                    <div class="fg">
                        <label class="lbl">Lokasi</label>
                        <input type="text" name="kantin_loc" class="inp" value="{{ old('kantin_loc',$seller->kantin->location) }}" placeholder="Gedung A Lt. 1">
                    </div>
                    <div class="fg" style="grid-column:1/-1;">
                        <label class="lbl">Deskripsi</label>
                        <textarea name="kantin_desc" class="inp" rows="3">{{ old('kantin_desc',$seller->kantin->description) }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        @endif

        <div style="display:flex;gap:.75rem;justify-content:flex-end;">
            <a href="{{ route('admin.sellers.index') }}" class="btn-sec"><i class="fas fa-times" style="font-size:.75rem;"></i> Batal</a>
            <button type="submit" class="btn-primary"><i class="fas fa-save" style="font-size:.75rem;"></i> Simpan Perubahan</button>
        </div>
    </form>
</div>
<script>
    function togglePw() {
        const i = document.getElementById('pw'),
            e = document.getElementById('eyeIco');
        i.type = i.type === 'password' ? 'text' : 'password';
        e.classList.toggle('fa-eye');
        e.classList.toggle('fa-eye-slash');
    }
</script>
@endsection