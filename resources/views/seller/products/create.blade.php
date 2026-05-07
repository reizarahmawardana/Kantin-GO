@extends('layouts.seller')
@section('title','Tambah Produk')
@section('page-title','Tambah Produk')
@section('page-sub','Tambahkan produk baru ke kantin Anda')

@section('content')
<style>
    .card{background:#fff;border:1px solid #e2e8f0;border-radius:16px;overflow:hidden;margin-bottom:1rem;}
    .card-head{padding:1.1rem 1.25rem;border-bottom:1px solid #f1f5f9;display:flex;align-items:center;gap:.6rem;}
    .card-ico{width:32px;height:32px;border-radius:9px;display:flex;align-items:center;justify-content:center;font-size:.8rem;flex-shrink:0;}
    .card-body{padding:1.25rem;}
    .grid2{display:grid;grid-template-columns:1fr 1fr;gap:1rem;}
    .fg{display:flex;flex-direction:column;gap:.35rem;}
    .lbl{font-size:.75rem;font-weight:700;color:#374151;text-transform:uppercase;letter-spacing:.04em;}
    .lbl span{color:#ef4444;}
    .inp{padding:.65rem .9rem;border:1px solid #e2e8f0;border-radius:10px;font-size:.875rem;color:#0f172a;font-family:inherit;width:100%;outline:none;transition:border-color .2s,box-shadow .2s;background:#fff;}
    .inp:focus{border-color:#10b981;box-shadow:0 0 0 3px rgba(16,185,129,.12);}
    .inp.err{border-color:#ef4444;}
    .errmsg{font-size:.75rem;color:#ef4444;}
    .hint{font-size:.75rem;color:#94a3b8;}
    .btn-submit{display:inline-flex;align-items:center;gap:.4rem;padding:.7rem 1.5rem;background:linear-gradient(135deg,#10b981,#059669);color:#fff;border:none;border-radius:10px;font-size:.875rem;font-weight:700;cursor:pointer;font-family:inherit;transition:all .2s;}
    .btn-submit:hover{transform:translateY(-1px);box-shadow:0 4px 15px rgba(16,185,129,.3);}
    .btn-sec{display:inline-flex;align-items:center;gap:.4rem;padding:.7rem 1.5rem;background:#f8fafc;color:#475569;border:1px solid #e2e8f0;border-radius:10px;font-size:.875rem;font-weight:600;text-decoration:none;}
    .photo-drop{border:2px dashed #e2e8f0;border-radius:12px;padding:2rem;text-align:center;cursor:pointer;transition:all .2s;background:#fafafa;}
    .photo-drop:hover{border-color:#10b981;background:#f0fdf4;}
    .photo-drop.dragover{border-color:#10b981;background:#ecfdf5;}
    .switch{position:relative;width:44px;height:24px;}
    .switch input{opacity:0;width:0;height:0;}
    .slider{position:absolute;inset:0;background:#e2e8f0;border-radius:999px;cursor:pointer;transition:.3s;}
    .slider:before{content:'';position:absolute;width:18px;height:18px;left:3px;top:3px;background:#fff;border-radius:50%;transition:.3s;}
    input:checked+.slider{background:#10b981;}
    input:checked+.slider:before{transform:translateX(20px);}
    @media(max-width:640px){.grid2{grid-template-columns:1fr;}}
</style>

<div style="max-width:720px;">
    <a href="{{ route('seller.products.index') }}" style="display:inline-flex;align-items:center;gap:.4rem;color:#64748b;font-size:.875rem;text-decoration:none;margin-bottom:1.25rem;">
        <i class="fas fa-arrow-left" style="font-size:.75rem;"></i> Kembali ke produk
    </a>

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

    <form method="POST" action="{{ route('seller.products.store') }}" enctype="multipart/form-data">
        @csrf

        {{-- Info Produk --}}
        <div class="card">
            <div class="card-head">
                <div class="card-ico" style="background:#f0fdf4;color:#16a34a;">
                    <i class="fas fa-box"></i>
                </div>
                <div>
                    <p style="font-weight:700;color:#0f172a;font-size:.9rem;">Informasi Produk</p>
                    <p style="font-size:.72rem;color:#94a3b8;">Detail produk yang akan dijual di kantin</p>
                </div>
            </div>
            <div class="card-body">
                <div class="grid2" style="margin-bottom:1rem;">

                    <div class="fg" style="grid-column:1/-1;">
                        <label class="lbl">Nama Produk <span>*</span></label>
                        <input type="text" name="name"
                            class="inp {{ $errors->has('name') ? 'err':'' }}"
                            value="{{ old('name') }}"
                            placeholder="Contoh: Nasi Goreng Spesial"
                            required>
                        @error('name')<p class="errmsg">{{ $message }}</p>@enderror
                    </div>

                    <div class="fg">
                        <label class="lbl">Harga (Rp) <span>*</span></label>
                        <input type="number" name="price"
                            class="inp {{ $errors->has('price') ? 'err':'' }}"
                            value="{{ old('price') }}"
                            placeholder="5000"
                            min="0"
                            required>
                        @error('price')<p class="errmsg">{{ $message }}</p>@enderror
                    </div>

                    <div class="fg">
                        <label class="lbl">Stok <span>*</span></label>
                        <input type="number" name="stock"
                            class="inp {{ $errors->has('stock') ? 'err':'' }}"
                            value="{{ old('stock', 0) }}"
                            placeholder="0"
                            min="0"
                            required>
                        @error('stock')<p class="errmsg">{{ $message }}</p>@enderror
                    </div>

                    <div class="fg">
                        <label class="lbl">Kategori</label>
                        <select name="category" class="inp" style="appearance:none;background-image:url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%2394a3b8' stroke-width='2'%3E%3Cpath d='M19 9l-7 7-7-7'/%3E%3C/svg%3E\");background-repeat:no-repeat;background-position:right .75rem center;background-size:14px;padding-right:2.25rem;">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="Makanan Berat"  {{ old('category')=='Makanan_Berat' ?'selected':'' }}> Makanan Berat</option>
                            <option value="Makanan Ringan"  {{ old('category')=='Makanan_Ringan' ?'selected':'' }}> Makanan Ringan</option>
                            <option value="Minuman"    {{ old('category')=='Minuman'   ?'selected':'' }}> Minuman</option>
                            <option value="Dessert"  {{ old('category')=='Dessert' ?'selected':'' }}> Dessert</option>
                          
                        </select>
                    </div>

                    <div class="fg" style="grid-column:1/-1;">
                        <label class="lbl">Deskripsi</label>
                        <textarea name="description" class="inp" rows="3"
                            placeholder="Deskripsi singkat produk...">{{ old('description') }}</textarea>
                    </div>
                </div>

                {{-- Toggle Tersedia --}}
                <div style="display:flex;align-items:center;justify-content:space-between;padding:.75rem;background:#f8fafc;border-radius:10px;">
                    <div>
                        <p style="font-size:.875rem;font-weight:600;color:#374151;">Produk Tersedia</p>
                        <p style="font-size:.75rem;color:#94a3b8;">Produk langsung bisa dipesan pembeli</p>
                    </div>
                    <label class="switch">
                        <input type="checkbox" name="is_available" value="1" checked>
                        <span class="slider"></span>
                    </label>
                </div>
            </div>
        </div>

        {{-- Upload Foto --}}
        <div class="card">
            <div class="card-head">
                <div class="card-ico" style="background:#eff6ff;color:#3b82f6;">
                    <i class="fas fa-image"></i>
                </div>
                <div>
                    <p style="font-weight:700;color:#0f172a;font-size:.9rem;">Foto Produk</p>
                    <p style="font-size:.72rem;color:#94a3b8;">JPG, PNG, WEBP · Maks 2MB (opsional)</p>
                </div>
            </div>
            <div class="card-body">
                <div class="photo-drop" id="photoDrop" onclick="document.getElementById('photoInp').click()">
                    <div id="photoPreview">
                        <i class="fas fa-cloud-upload-alt" style="font-size:2.5rem;color:#cbd5e1;display:block;margin-bottom:.75rem;"></i>
                        <p style="font-size:.875rem;font-weight:600;color:#64748b;">Klik atau drag foto ke sini</p>
                        <p style="font-size:.75rem;color:#94a3b8;margin-top:.3rem;">JPG, PNG, WEBP · Max 2MB</p>
                    </div>
                    <img id="photoImg" style="display:none;max-height:200px;border-radius:10px;margin:0 auto;" alt="Preview">
                </div>
                <input type="file" id="photoInp" name="photo" accept="image/*" style="display:none;" onchange="previewPhoto(this)">
                @error('photo')<p class="errmsg" style="margin-top:.4rem;">{{ $message }}</p>@enderror
            </div>
        </div>

        {{-- Actions --}}
        <div style="display:flex;gap:.75rem;justify-content:flex-end;">
            <a href="{{ route('seller.products.index') }}" class="btn-sec">
                <i class="fas fa-times" style="font-size:.75rem;"></i> Batal
            </a>
            <button type="submit" class="btn-submit">
                <i class="fas fa-plus" style="font-size:.75rem;"></i> Tambah Produk
            </button>
        </div>
    </form>
</div>

<script>
function previewPhoto(input) {
    const file = input.files[0];
    if (!file) return;
    const reader = new FileReader();
    reader.onload = e => {
        document.getElementById('photoPreview').style.display = 'none';
        const img = document.getElementById('photoImg');
        img.src = e.target.result;
        img.style.display = 'block';
    };
    reader.readAsDataURL(file);
}

const drop = document.getElementById('photoDrop');
drop.addEventListener('dragover', e => {
    e.preventDefault();
    drop.classList.add('dragover');
});
drop.addEventListener('dragleave', () => drop.classList.remove('dragover'));
drop.addEventListener('drop', e => {
    e.preventDefault();
    drop.classList.remove('dragover');
    const file = e.dataTransfer.files[0];
    if (file && file.type.startsWith('image/')) {
        const dt = new DataTransfer();
        dt.items.add(file);
        document.getElementById('photoInp').files = dt.files;
        previewPhoto(document.getElementById('photoInp'));
    }
});
</script>
@endsection