<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Kantin-GO</title>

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
            align-items: center;
            justify-content: center;
            padding: 1rem;
            background-color: #0f172a;
            background-image:
                radial-gradient(ellipse at 20% 50%, rgba(99,102,241,0.15) 0%, transparent 50%),
                radial-gradient(ellipse at 80% 20%, rgba(139,92,246,0.1) 0%, transparent 50%),
                radial-gradient(rgba(255,255,255,0.03) 1px, transparent 1px);
            background-size: 100% 100%, 100% 100%, 28px 28px;
        }

        .wrapper {
            width: 100%;
            max-width: 420px;
        }

        /* Logo */
        .logo-area {
            text-align: center;
            margin-bottom: 2rem;
        }

        .logo-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border-radius: 18px;
            margin-bottom: 1rem;
            box-shadow: 0 8px 32px rgba(99,102,241,0.35);
        }

        .logo-icon i {
            color: #fff;
            font-size: 1.5rem;
        }

        .logo-title {
            font-size: 1.75rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -0.5px;
        }

        .logo-title span {
            color: #818cf8;
        }

        .logo-sub {
            font-size: 0.8rem;
            color: #475569;
            margin-top: 0.25rem;
        }

        /* Card */
        .card {
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 20px;
            padding: 2rem;
            backdrop-filter: blur(20px);
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: #f1f5f9;
            margin-bottom: 1.5rem;
        }

        /* Alert */
        .alert-error,
        .alert-success {
            border-radius: 12px;
            padding: 0.75rem 1rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .alert-error {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
        }

        .alert-error i { color: #f87171; font-size: 0.85rem; }
        .alert-error p { color: #fca5a5; font-size: 0.85rem; }

        .alert-success {
            background: rgba(34,197,94,0.1);
            border: 1px solid rgba(34,197,94,0.25);
        }

        .alert-success i { color: #4ade80; font-size: 0.85rem; }
        .alert-success p { color: #86efac; font-size: 0.85rem; }

        /* Form */
        .form-group {
            margin-bottom: 1.1rem;
        }

        .form-label {
            display: block;
            font-size: 0.8rem;
            font-weight: 600;
            color: #94a3b8;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #475569;
            font-size: 0.85rem;
            pointer-events: none;
        }

        .form-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.5rem;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 12px;
            font-size: 0.9rem;
            color: #f1f5f9;
            transition: all 0.2s;
        }

        .form-input::placeholder {
            color: #334155;
        }

        .form-input:focus {
            outline: none;
            border-color: #6366f1;
            background: rgba(99,102,241,0.08);
            box-shadow: 0 0 0 3px rgba(99,102,241,0.2);
        }

        /* Toggle password */
        .toggle-pw {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            cursor: pointer;
            color: #475569;
            font-size: 0.85rem;
        }

        /* Button */
        .btn-submit {
            width: 100%;
            padding: 0.85rem;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            border: none;
            border-radius: 12px;
            color: #fff;
            font-weight: 700;
            cursor: pointer;
        }

        /* Footer */
        .footer-text {
            text-align: center;
            font-size: 0.75rem;
            color: #1e293b;
            margin-top: 1.5rem;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.25rem 0;
        }

        .divider-line {
            flex: 1;
            height: 1px;
            background: rgba(255,255,255,0.06);
        }

        .divider-text {
            font-size: 0.75rem;
            color: #334155;
        }

        .seller-link {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.7rem;
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 12px;
            color: #64748b;
            font-size: 0.85rem;
            text-decoration: none;
        }

        .remember-row {
            color: #64748b;
            padding: 0.9rem;
            font-size:0.85rem;  
        }
    </style>
</head>

<body>
    <div class="wrapper">

        <!-- Logo -->
        <div class="logo-area">
            <img src="{{ asset('images/canteen.png') }}" alt="Kantin-GO" style="height:80px;width:80px;object-fit:contain;filter:brightness(0) invert(1);">

            <div class="logo-title" style="margin-top:.5rem;">
                Kantin<span>GO</span>
            </div>

            <div class="logo-sub">Panel Administrator</div>
        </div>

        <!-- Card -->
        <div class="card">
            <p class="card-title">Masuk ke Dashboard</p>

            @if(session('success'))
                <div class="alert-success">
                    <i class="fas fa-check-circle"></i>
                    <p>{{ session('success') }}</p>
                </div>
            @endif

            @if(session('error'))
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @if($errors->any())
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <p>{{ $errors->first() }}</p>
                </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Email Address</label>

                    <div class="input-wrap">
                        <i class="fas fa-envelope input-icon"></i>

                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            class="form-input"
                            placeholder="admin@kantin-go.id"
                            required
                            autocomplete="email"
                        >
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>

                    <div class="input-wrap">
                        <i class="fas fa-lock input-icon"></i>

                        <input
                            type="password"
                            name="password"
                            id="passwordInput"
                            class="form-input"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                            style="padding-right: 2.75rem;"
                        >

                        <button type="button" class="toggle-pw" onclick="togglePassword()">
                            <i class="fas fa-eye" id="eyeIcon"></i>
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
                <span class="divider-text">atau</span>
                <div class="divider-line"></div>
            </div>

            <a href="{{ route('seller.login') }}" class="seller-link">
                <i class="fas fa-store"></i>
                Login sebagai Seller
            </a>
        </div>

        <div class="footer-text">
            Kantin-GO © {{ date('Y') }} · Platform Kantin Digital Sekolah Indonesia
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById('passwordInput');
            const icon = document.getElementById('eyeIcon');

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