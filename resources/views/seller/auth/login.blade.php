<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Seller — Kantin-GO</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            display: flex;
            background-color: #0f172a;
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(16,185,129,.12) 0%, transparent 50%),
                radial-gradient(rgba(255,255,255,.03) 1px, transparent 1px);
            background-size: 100% 100%, 28px 28px;
        }

        .left {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .right {
            width: 420px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            background: rgba(255,255,255,.02);
            border-left: 1px solid rgba(255,255,255,.06);
        }

        @media (max-width: 768px) {
            .right {
                width: 100%;
            }

            .left {
                display: none;
            }
        }

        .brand-area {
            text-align: center;
            margin-bottom: 2rem;
        }

        .brand-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #10b981, #06b6d4);
            border-radius: 18px;
            margin-bottom: 1rem;
            box-shadow: 0 8px 32px rgba(16,185,129,.35);
        }

        .brand-icon i {
            color: #fff;
            font-size: 1.5rem;
        }

        .brand-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #fff;
        }

        .brand-title span {
            color: #34d399;
        }

        .brand-sub {
            font-size: .8rem;
            color: #475569;
            margin-top: .25rem;
        }

        .card {
            background: rgba(255,255,255,.04);
            border: 1px solid rgba(255,255,255,.08);
            border-radius: 20px;
            padding: 2rem;
            width: 100%;
            max-width: 380px;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: .25rem;
        }

        .card-sub {
            font-size: .8rem;
            color: #475569;
            margin-bottom: 1.5rem;
        }

        .alert-err,
        .alert-ok {
            border-radius: 12px;
            padding: .75rem 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .alert-err {
            background: rgba(239,68,68,.1);
            border: 1px solid rgba(239,68,68,.25);
        }

        .alert-err i { color: #f87171; }
        .alert-err p { color: #fca5a5; font-size: .85rem; }

        .alert-ok {
            background: rgba(34,197,94,.1);
            border: 1px solid rgba(34,197,94,.25);
        }

        .alert-ok i { color: #4ade80; }
        .alert-ok p { color: #86efac; font-size: .85rem; }

        .fg {
            margin-bottom: 1rem;
        }

        .lbl {
            display: block;
            font-size: .75rem;
            font-weight: 700;
            color: #94a3b8;
            margin-bottom: .5rem;
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        .inp-wrap {
            position: relative;
        }

        .inp-ico {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
            font-size: .85rem;
            pointer-events: none;
        }

        .inp {
            width: 100%;
            padding: .75rem 1rem .75rem 2.5rem;
            background: rgba(255,255,255,.06);
            border: 1px solid rgba(255,255,255,.1);
            border-radius: 12px;
            font-size: .9rem;
            color: #f1f5f9;
            transition: all .2s;
            outline: none;
        }

        .inp::placeholder {
            color: #334155;
        }

        .inp:focus {
            border-color: #10b981;
            background: rgba(16,185,129,.08);
            box-shadow: 0 0 0 3px rgba(16,185,129,.2);
        }

        .inp:-webkit-autofill,
        .inp:-webkit-autofill:focus {
            -webkit-box-shadow: 0 0 0px 1000px #1a2744 inset !important;
            -webkit-text-fill-color: #f1f5f9 !important;
        }

        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #475569;
            font-size: .85rem;
        }

        .toggle-pw:hover {
            color: #34d399;
        }

        .remember-row {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 1.25rem;
        }

        .remember-row input {
            width: 16px;
            height: 16px;
            accent-color: #10b981;
            cursor: pointer;
        }

        .remember-row label {
            font-size: .85rem;
            color: #64748b;
            cursor: pointer;
        }

        .btn-submit {
            width: 100%;
            padding: .85rem;
            background: linear-gradient(135deg, #10b981, #06b6d4);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-size: .9rem;
            font-weight: 700;
            cursor: pointer;
            transition: all .2s;
            box-shadow: 0 4px 20px rgba(16,185,129,.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(16,185,129,.45);
        }

        .divider {
            display: flex;
            align-items: center;
            gap: .75rem;
            margin: 1.25rem 0;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,.06);
        }

        .divider-text {
            font-size: .75rem;
            color: #334155;
        }

        .extra-link {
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
            transition: all .2s;
            margin-top: .5rem;
        }

        .extra-link:hover {
            border-color: rgba(16,185,129,.3);
            color: #34d399;
            background: rgba(16,185,129,.05);
        }

        .admin-link:hover {
            border-color: rgba(99,102,241,.3) !important;
            color: #818cf8 !important;
            background: rgba(99,102,241,.05) !important;
        }

        .hero {
            max-width: 480px;
            text-align: center;
        }

        .hero h1 {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
            line-height: 1.2;
            margin-bottom: 1rem;
        }

        .hero h1 span {
            color: #34d399;
        }

        .hero p {
            color: #475569;
            font-size: 1rem;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        .feature-list {
            display: flex;
            flex-direction: column;
            gap: .75rem;
            text-align: left;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: .75rem;
            background: rgba(255,255,255,.03);
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 12px;
            padding: .75rem 1rem;
        }

        .feature-ico {
            width: 36px;
            height: 36px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            font-size: .85rem;
        }

        .feature-item p {
            font-size: .85rem;
            color: #94a3b8;
        }

        .feature-item strong {
            color: #e2e8f0;
            display: block;
            font-size: .875rem;
        }

        .footer-text {
            text-align: center;
            font-size: .75rem;
            color: #1e293b;
            margin-top: 1.5rem;
        }
    </style>
</head>

<body>

    <div class="left">
        <div class="hero">
            <h1>
                Kelola Kantin<br>
                Sekolah Lebih <span>Mudah</span>
            </h1>

            <p>
                Platform digital untuk seller kantin sekolah. Kelola produk, pantau pesanan, dan tingkatkan penjualan dengan mudah.
            </p>

            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-ico" style="background:rgba(16,185,129,.15);color:#34d399;">
                        <i class="fas fa-store"></i>
                    </div>
                    <div>
                        <strong>Manajemen Kantin</strong>
                        <p>Kelola produk dan stok kantin dengan mudah</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-ico" style="background:rgba(6,182,212,.15);color:#22d3ee;">
                        <i class="fas fa-receipt"></i>
                    </div>
                    <div>
                        <strong>Pantau Pesanan</strong>
                        <p>Lihat dan proses pesanan siswa secara real-time</p>
                    </div>
                </div>

                <div class="feature-item">
                    <div class="feature-ico" style="background:rgba(139,92,246,.15);color:#a78bfa;">
                        <i class="fas fa-chart-line"></i>
                    </div>
                    <div>
                        <strong>Laporan Penjualan</strong>
                        <p>Analisis pendapatan dan performa kantin</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="right">
        <div style="width:100%;max-width:380px;">

            <div class="brand-area">
                <img src="{{ asset('images/canteen.png') }}" alt="Kantin-GO" style="height:80px;width:80px;object-fit:contain;filter:brightness(0) invert(1);">

                <div class="brand-title" style="margin-top:.5rem;">
                    Kantin<span>GO</span>
                </div>

                <div class="brand-sub">Portal Seller</div>
            </div>

            <div class="card">
                <p class="card-title">Masuk ke Dashboard</p>
                <p class="card-sub">Kelola kantin sekolah Anda</p>

                @if(session('success'))
                    <div class="alert-ok">
                        <i class="fas fa-check-circle"></i>
                        <p>{{ session('success') }}</p>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert-err">
                        <i class="fas fa-exclamation-circle"></i>
                        <p>{{ session('error') }}</p>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert-err">
                        <i class="fas fa-exclamation-circle"></i>
                        <p>{{ $errors->first() }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('seller.login.post') }}">
                    @csrf

                    <div class="fg">
                        <label class="lbl">Email</label>

                        <div class="inp-wrap">
                            <i class="fas fa-envelope inp-ico"></i>

                            <input
                                type="email"
                                name="email"
                                class="inp"
                                placeholder="email@kantin.com"
                                value="{{ old('email') }}"
                                required
                                autocomplete="email"
                            >
                        </div>
                    </div>

                    <div class="fg">
                        <label class="lbl">Password</label>

                        <div class="inp-wrap">
                            <i class="fas fa-lock inp-ico"></i>

                            <input
                                type="password"
                                name="password"
                                id="pw"
                                class="inp"
                                placeholder="Password"
                                required
                                autocomplete="current-password"
                                style="padding-right:2.75rem;"
                            >

                            <button type="button" class="toggle-pw" onclick="togglePw()">
                                <i class="fas fa-eye" id="eyeIco"></i>
                            </button>
                        </div>
                    </div>

                    <div class="remember-row">
                        <input type="checkbox" name="remember" id="remember">
                        <label for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn-submit">
                        Masuk ke Dashboard →
                    </button>
                </form>

                <div class="divider">
                    <div class="divider-line"></div>
                    <span class="divider-text">belum punya akun?</span>
                    <div class="divider-line"></div>
                </div>

                <a href="{{ route('seller.register') }}" class="extra-link">
                    <i class="fas fa-store" style="font-size:.8rem;"></i>
                    Daftar Kantin Baru
                </a>

                <a href="{{ route('admin.login') }}" class="extra-link admin-link">
                    <i class="fas fa-shield-alt" style="font-size:.8rem;"></i>
                    Login sebagai Admin
                </a>
            </div>

            <div class="footer-text">
                Kantin-GO © {{ date('Y') }} · Platform Kantin Digital Sekolah Indonesia
            </div>

        </div>
    </div>

    <script>
        function togglePw() {
            const i = document.getElementById('pw');
            const e = document.getElementById('eyeIco');

            i.type = i.type === 'password' ? 'text' : 'password';
            e.classList.toggle('fa-eye');
            e.classList.toggle('fa-eye-slash');
        }
    </script>

</body>
</html>