<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Seller — Kantin-GO</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background-color: #0f172a;
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(16,185,129,.12) 0%, transparent 50%),
                radial-gradient(rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 100% 100%, 28px 28px;
        }

        .wrapper { width: 100%; max-width: 680px; }

        .brand-area {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .brand-title {
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
            margin-top: .5rem;
        }

        .brand-title span { color: #34d399; }

        .brand-sub {
            font-size: .8rem;
            color: #475569;
            margin-top: .2rem;
        }

        .card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 20px;
            padding: 1.75rem;
            margin-bottom: 1rem;
        }

        .card-head {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin-bottom: 1.25rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255,255,255,.06);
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

        .card-head p { font-weight: 700; color: #f1f5f9; font-size: .9rem; }
        .card-head small { font-size: .75rem; color: #475569; }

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
            color: #94a3b8;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .lbl span { color: #ef4444; }

        .inp-wrap { position: relative; }

        .inp-ico {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
            font-size: .8rem;
            pointer-events: none;
        }

        .inp {
            width: 100%;
            padding: .7rem 1rem .7rem 2.25rem;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 10px;
            font-size: .875rem;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #f1f5f9;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }

        .inp::placeholder { color: #334155; }

        .inp:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16,185,129,.2);
        }

        .inp.err {
            border-color: #ef4444;
            box-shadow: 0 0 0 3px rgba(239,68,68,.15);
        }

        textarea.inp {
            padding-top: .7rem;
            padding-bottom: .7rem;
            resize: vertical;
            min-height: 80px;
        }

        .errmsg { font-size: .75rem; color: #f87171; }
        .hint   { font-size: .75rem; color: #475569; }

        .toggle-pw {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #475569;
            font-size: .8rem;
        }

        .toggle-pw:hover { color: #34d399; }

        .alert-err {
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.25);
            border-radius: 12px;
            padding: .75rem 1rem;
            margin-bottom: 1rem;
        }

        .alert-err p {
            color: #fca5a5;
            font-size: .85rem;
            font-weight: 600;
            margin-bottom: .35rem;
        }

        .alert-err ul {
            list-style: disc;
            padding-left: 1.25rem;
        }

        .alert-err li {
            color: #f87171;
            font-size: .8rem;
        }

        .btn-submit {
            width: 100%;
            padding: .85rem;
            background: linear-gradient(135deg,#10b981,#06b6d4);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: .9rem;
            font-weight: 700;
            cursor: pointer;
            transition: opacity .2s;
        }

        .btn-submit:hover { opacity: .9; }

        .login-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .4rem;
            padding: .7rem;
            border: 1px solid rgba(255,255,255,.07);
            border-radius: 12px;
            color: #64748b;
            font-size: .85rem;
            text-decoration: none;
            margin-top: .75rem;
            transition: border-color .2s, color .2s;
        }

        .login-link:hover { border-color: rgba(16,185,129,.3); color: #34d399; }

        .footer-text {
            text-align: center;
            font-size: .75rem;
            color: #1e293b;
            margin-top: 1.25rem;
        }

        .step-bar {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            margin-bottom: 1.5rem;
        }

        .step {
            display: flex;
            align-items: center;
            gap: .4rem;
            font-size: .8rem;
            color: #475569;
        }

        .step-num {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .7rem;
            font-weight: 700;
        }

        .step.active .step-num { background: #10b981; color: #fff; }
        .step.active            { color: #f1f5f9; }
        .step.done   .step-num  { background: #064e3b; color: #34d399; }

        .step:not(.active):not(.done) .step-num {
            background: rgba(255,255,255,.06);
            color: #475569;
        }

        .step-line {
            width: 40px;
            height: 1px;
            background: rgba(255,255,255,.06);
        }

        @media(max-width:600px) {
            .grid2 { grid-template-columns: 1fr; }
            body { padding: 1rem; }
        }
    </style>
</head>

<body>
<div class="wrapper">

    {{-- Brand --}}
    <div class="brand-area">
        <img src="{{ asset('images/canteen.png') }}" alt="Kantin-GO"
             style="height:72px;width:72px;object-fit:contain;filter:brightness(0) invert(1);">
        <div class="brand-title" style="margin-top:.5rem;">Kantin<span>GO</span></div>
        <div class="brand-sub">Daftarkan Kantin Sekolah Anda</div>
    </div>

    {{-- Step Bar --}}
    <div class="step-bar">
        <div class="step active">
            <div class="step-num">1</div>
            <span>Info Seller</span>
        </div>
        <div class="step-line"></div>
        <div class="step active">
            <div class="step-num">2</div>
            <span>Info Kantin</span>
        </div>
        <div class="step-line"></div>
        <div class="step">
            <div class="step-num">3</div>
            <span>Selesai</span>
        </div>
    </div>

    {{-- Error Alert --}}
    @if ($errors->any())
        <div class="alert-err">
            <p><i class="fa-solid fa-circle-exclamation"></i> Terdapat kesalahan:</p>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('seller.register') }}">
        @csrf

        {{-- ── Card 1: Info Seller ── --}}
        <div class="card">
            <div class="card-head">
                <div class="card-ico" style="background:rgba(16,185,129,.15);">
                    <i class="fa-solid fa-user" style="color:#10b981;"></i>
                </div>
                <div>
                    <p>Informasi Akun Seller</p>
                    <small>Data pribadi pemilik kantin</small>
                </div>
            </div>

            {{-- Nama Lengkap --}}
            <div class="fg" style="margin-bottom:1rem;">
                <label class="lbl">Nama Lengkap <span>*</span></label>
                <div class="inp-wrap">
                    <i class="fa-solid fa-user inp-ico"></i>
                    <input type="text" name="name" class="inp @error('name') err @enderror"
                           placeholder="Contoh: Budi Santoso"
                           value="{{ old('name') }}" autocomplete="name">
                </div>
                @error('name') <span class="errmsg">{{ $message }}</span> @enderror
            </div>

            {{-- Email & No. HP --}}
            <div class="grid2" style="margin-bottom:1rem;">
                <div class="fg">
                    <label class="lbl">Email <span>*</span></label>
                    <div class="inp-wrap">
                        <i class="fa-solid fa-envelope inp-ico"></i>
                        <input type="email" name="email" class="inp @error('email') err @enderror"
                               placeholder="email@contoh.com"
                               value="{{ old('email') }}" autocomplete="email">
                    </div>
                    @error('email') <span class="errmsg">{{ $message }}</span> @enderror
                </div>

                <div class="fg">
                    <label class="lbl">No. HP</label>
                    <div class="inp-wrap">
                        <i class="fa-solid fa-phone inp-ico"></i>
                        <input type="text" name="phone" class="inp @error('phone') err @enderror"
                               placeholder="08xxxxxxxxxx"
                               value="{{ old('phone') }}" autocomplete="tel">
                    </div>
                    @error('phone') <span class="errmsg">{{ $message }}</span> @enderror
                </div>
            </div>

            {{-- Password & Konfirmasi --}}
            <div class="grid2">
                <div class="fg">
                    <label class="lbl">Password <span>*</span></label>
                    <div class="inp-wrap">
                        <i class="fa-solid fa-lock inp-ico"></i>
                        <input type="password" name="password" id="pw"
                               class="inp @error('password') err @enderror"
                               placeholder="Min. 8 karakter" autocomplete="new-password">
                        <button type="button" class="toggle-pw" onclick="togglePw('pw','eyePw')">
                            <i class="fa-solid fa-eye" id="eyePw"></i>
                        </button>
                    </div>
                    @error('password') <span class="errmsg">{{ $message }}</span> @enderror
                </div>

                <div class="fg">
                    <label class="lbl">Konfirmasi Password <span>*</span></label>
                    <div class="inp-wrap">
                        <i class="fa-solid fa-lock inp-ico"></i>
                        <input type="password" name="password_confirmation" id="pwc"
                               class="inp"
                               placeholder="Ulangi password" autocomplete="new-password">
                        <button type="button" class="toggle-pw" onclick="togglePw('pwc','eyePwc')">
                            <i class="fa-solid fa-eye" id="eyePwc"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Card 2: Info Kantin ── --}}
        <div class="card">
            <div class="card-head">
                <div class="card-ico" style="background:rgba(6,182,212,.15);">
                    <i class="fa-solid fa-store" style="color:#06b6d4;"></i>
                </div>
                <div>
                    <p>Informasi Kantin</p>
                    <small>Detail kantin yang akan didaftarkan</small>
                </div>
            </div>

            {{-- Nama Kantin --}}
            <div class="fg" style="margin-bottom:1rem;">
                <label class="lbl">Nama Kantin <span>*</span></label>
                <div class="inp-wrap">
                    <i class="fa-solid fa-utensils inp-ico"></i>
                    <input type="text" name="kantin_name" class="inp @error('kantin_name') err @enderror"
                           placeholder="Contoh: Kantin Bu Sari"
                           value="{{ old('kantin_name') }}">
                </div>
                @error('kantin_name') <span class="errmsg">{{ $message }}</span> @enderror
            </div>

            {{-- Lokasi --}}
            <div class="fg" style="margin-bottom:1rem;">
                <label class="lbl">Lokasi Kantin</label>
                <div class="inp-wrap">
                    <i class="fa-solid fa-location-dot inp-ico"></i>
                    <input type="text" name="kantin_loc" class="inp @error('kantin_loc') err @enderror"
                           placeholder="Contoh: Gedung A, Lantai 1"
                           value="{{ old('kantin_loc') }}">
                </div>
                @error('kantin_loc') <span class="errmsg">{{ $message }}</span> @enderror
            </div>

            {{-- Deskripsi --}}
            <div class="fg">
                <label class="lbl">Deskripsi Kantin</label>
                <div class="inp-wrap">
                    <textarea name="kantin_desc" class="inp @error('kantin_desc') err @enderror"
                              placeholder="Ceritakan sedikit tentang kantin Anda...">{{ old('kantin_desc') }}</textarea>
                </div>
                <span class="hint">Opsional — maks. 500 karakter</span>
                @error('kantin_desc') <span class="errmsg">{{ $message }}</span> @enderror
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn-submit">
            <i class="fa-solid fa-rocket" style="margin-right:.5rem;"></i>
            Daftarkan Sekarang
        </button>

        <a href="{{ route('seller.login') }}" class="login-link">
            <i class="fa-solid fa-arrow-left"></i>
            Sudah punya akun? Masuk di sini
        </a>
    </form>

    <p class="footer-text">© {{ date('Y') }} KantinGO — Platform Kantin Sekolah Digital</p>
</div>

<script>
    function togglePw(inputId, iconId) {
        const input = document.getElementById(inputId);
        const icon  = document.getElementById(iconId);
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }
</script>
</body>
</html>