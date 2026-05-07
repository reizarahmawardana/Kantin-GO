@extends('layouts.seller')
@section('title','Pengaturan Kantin')
@section('page-title','Pengaturan Kantin')
@section('page-sub','Kelola informasi kantin Anda')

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
        padding: 1.1rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        align-items: center;
        gap: .6rem;
    }

    .card-ico {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .85rem;
        flex-shrink: 0;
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
        font-size: .75rem;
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
        background: #fff;
    }

    .inp:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 3px rgba(16, 185, 129, .12);
    }

    .inp.err {
        border-color: #ef4444;
    }

    .errmsg {
        font-size: .75rem;
        color: #ef4444;
    }

    .hint {
        font-size: .75rem;
        color: #94a3b8;
    }

    .btn-submit {
        display: inline-flex;
        align-items: center;
        gap: .4rem;
        padding: .7rem 1.5rem;
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-size: .875rem;
        font-weight: 700;
        cursor: pointer;
        font-family: inherit;
        transition: all .2s;
    }

    .btn-submit:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 15px rgba(16, 185, 129, .3);
    }

    .switch {
        position: relative;
        width: 44px;
        height: 24px;
    }

    .switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .slider {
        position: absolute;
        inset: 0;
        background: #e2e8f0;
        border-radius: 999px;
        cursor: pointer;
        transition: .3s;
    }

    .slider:before {
        content: '';
        position: absolute;
        width: 18px;
        height: 18px;
        left: 3px;
        top: 3px;
        background: #fff;
        border-radius: 50%;
        transition: .3s;
    }

    input:checked+.slider {
        background: #10b981;
    }

    input:checked+.slider:before {
        transform: translateX(20px);
    }

    @media(max-width:640px) {
        .grid2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<div style="max-width:720px;">

    @if(session('success'))
    <div style="background:#f0fdf4;border:1px solid #bbf7d0;border-radius:12px;padding:.75rem 1rem;margin-bottom:1rem;display:flex;align-items:center;gap:.5rem;">
        <i class="fas fa-check-circle" style="color:#16a34a;"></i>
        <p style="color:#15803d;font-size:.875rem;">{{ session('success') }}</p>
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fef2f2;border:1px solid #fecaca;border-radius:12px;padding:.75rem 1rem;margin-bottom:1rem;">
        <p style="color:#dc2626;font-size:.875rem;font-weight:600;margin-bottom:.35rem;">
            <i class="fas fa-exclamation-circle"></i> Terdapat kesalahan:
        </p>
        <ul style="list-style:disc;padding-left:1.25rem;">
            @foreach($errors->all() as $e)
            <li style="color:#ef4444;font-size:.8rem;">{{ $e }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- Status Kantin Card --}}
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:#f0fdf4;color:#16a34a;">
                <i class="fas fa-store"></i>
            </div>
            <div>
                <p style="font-weight:700;color:#0f172a;font-size:.9rem;">Status Kantin</p>
                <p style="font-size:.72rem;color:#94a3b8;">Buka atau tutup kantin Anda</p>
            </div>
        </div>
        <div class="card-body">
            <div style="display:flex;align-items:center;justify-content:space-between;padding:1rem;border-radius:12px;background:{{ $kantin->status==='open' ? '#f0fdf4':'#fef2f2' }};border:1px solid {{ $kantin->status==='open' ? '#bbf7d0':'#fecaca' }};">
                <div style="display:flex;align-items:center;gap:.75rem;">
                    <div style="width:42px;height:42px;border-radius:12px;background:{{ $kantin->status==='open' ? '#dcfce7':'#fee2e2' }};display:flex;align-items:center;justify-content:center;font-size:1.1rem;">
                        {{ $kantin->status==='open' ? '🟢':'🔴' }}
                    </div>
                    <div>
                        <p style="font-weight:700;color:#0f172a;font-size:.9rem;">
                            Kantin Sedang <span style="color:{{ $kantin->status==='open' ? '#15803d':'#b91c1c' }}">{{ $kantin->status==='open' ? 'BUKA':'TUTUP' }}</span>
                        </p>
                        <p style="font-size:.75rem;color:#64748b;margin-top:2px;">
                            Klik tombol untuk mengubah status kantin
                        </p>
                    </div>
                </div>
                <form method="POST" action="{{ route('seller.kantin.toggle') }}">
                    @csrf @method('PATCH')
                    <button type="submit" style="padding:.6rem 1.25rem;border:none;border-radius:10px;font-size:.85rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s;background:{{ $kantin->status==='open' ? '#dc2626':'#10b981' }};color:#fff;">
                        <i class="fas fa-power-off" style="margin-right:.3rem;"></i>
                        {{ $kantin->status==='open' ? 'Tutup Kantin':'Buka Kantin' }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    {{-- Info Kantin Card --}}
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:#eff6ff;color:#3b82f6;">
                <i class="fas fa-edit"></i>
            </div>
            <div>
                <p style="font-weight:700;color:#0f172a;font-size:.9rem;">Informasi Kantin</p>
                <p style="font-size:.72rem;color:#94a3b8;">Perbarui data kantin Anda</p>
            </div>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('seller.kantin.update') }}">
                @csrf @method('PUT')

                <div class="grid2" style="margin-bottom:1rem;">
                    <div class="fg" style="grid-column:1/-1;">
                        <label class="lbl">Nama Kantin <span>*</span></label>
                        <input type="text" name="name" class="inp {{ $errors->has('name')?'err':'' }}"
                            value="{{ old('name', $kantin->name) }}" required
                            placeholder="Nama kantin Anda">
                        @error('name')<p class="errmsg">{{ $message }}</p>@enderror
                        <p class="hint"><i class="fas fa-info-circle"></i> Nama kantin harus unik</p>
                    </div>

                    <div class="fg" style="grid-column:1/-1;">
                        <label class="lbl">Lokasi</label>
                        <input type="text" name="location" class="inp"
                            value="{{ old('location', $kantin->location) }}"
                            placeholder="Contoh: Gedung A Lantai 1">
                    </div>

                    <div class="fg" style="grid-column:1/-1;">
                        <label class="lbl">Deskripsi</label>
                        <textarea name="description" class="inp" rows="3"
                            placeholder="Ceritakan tentang kantin Anda...">{{ old('description', $kantin->description) }}</textarea>
                    </div>

                    <div class="fg">
                        <label class="lbl">Jam Buka</label>
                        <input type="time" name="open_time" class="inp"
                            value="{{ old('open_time', $kantin->open_time) }}">
                    </div>

                    <div class="fg">
                        <label class="lbl">Jam Tutup</label>
                        <input type="time" name="close_time" class="inp"
                            value="{{ old('close_time', $kantin->close_time) }}">
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;">
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-save" style="font-size:.75rem;"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Info Akun Seller --}}
    <div class="card">
        <div class="card-head">
            <div class="card-ico" style="background:#fef9c3;color:#a16207;">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <p style="font-weight:700;color:#0f172a;font-size:.9rem;">Informasi Akun</p>
                <p style="font-size:.72rem;color:#94a3b8;">Data akun seller Anda</p>
            </div>
        </div>
        <div class="card-body">
            <div class="grid2">
                <div class="fg">
                    <label class="lbl">Nama</label>
                    <div class="inp" style="background:#f8fafc;color:#64748b;cursor:not-allowed;">
                        {{ $seller->name }}
                    </div>
                </div>
                <div class="fg">
                    <label class="lbl">Email</label>
                    <div class="inp" style="background:#f8fafc;color:#64748b;cursor:not-allowed;">
                        {{ $seller->email }}
                    </div>
                </div>
                <div class="fg">
                    <label class="lbl">No. Telepon</label>
                    <div class="inp" style="background:#f8fafc;color:#64748b;cursor:not-allowed;">
                        {{ $seller->phone ?? '— Belum diset' }}
                    </div>
                </div>
                <div class="fg">
                    <label class="lbl">Status Akun</label>
                    <div class="inp" style="background:#f8fafc;cursor:not-allowed;">
                        @if($seller->status === 'active')
                        <span style="color:#15803d;font-weight:600;">✓ Aktif</span>
                        @else
                        <span style="color:#b91c1c;font-weight:600;">✕ {{ ucfirst($seller->status) }}</span>
                        @endif
                    </div>
                </div>
            </div>
            <p class="hint" style="margin-top:.75rem;">
                <i class="fas fa-info-circle"></i> Untuk mengubah data akun, hubungi admin sekolah.
            </p>
        </div>
    </div>

</div>
@endsection