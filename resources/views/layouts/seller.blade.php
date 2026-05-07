<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Kantin-GO Seller</title>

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
            background: #f1f5f9;
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            height: 100%;
            width: 240px;
            background: linear-gradient(180deg, #064e3b 0%, #065f46 50%, #047857 100%);
            z-index: 40;
            transition: transform .3s;
            display: flex;
            flex-direction: column;
        }

        .sidebar-logo {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: 1.25rem;
            border-bottom: 1px solid rgba(255, 255, 255, .08);
        }

        .sidebar-logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #10b981, #06b6d4);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-logo-icon i {
            color: #fff;
            font-size: .9rem;
        }

        .sidebar-logo-text {
            font-size: 1.1rem;
            font-weight: 800;
            color: #fff;
        }

        .sidebar-logo-text span {
            color: #6ee7b7;
        }

        .sidebar-logo-sub {
            font-size: .65rem;
            color: #6ee7b7;
            margin-top: 1px;
        }

        nav {
            padding: .75rem;
            flex: 1;
            overflow-y: auto;
        }

        .nav-label {
            font-size: .65rem;
            font-weight: 700;
            color: #6ee7b7;
            text-transform: uppercase;
            letter-spacing: .08em;
            padding: .5rem .75rem;
            margin-top: .5rem;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: .6rem;
            padding: .6rem .75rem;
            border-radius: 10px;
            color: rgba(255, 255, 255, .6);
            font-size: .85rem;
            font-weight: 500;
            text-decoration: none;
            transition: all .2s;
            margin-bottom: 2px;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, .08);
            color: #fff;
        }

        .nav-item.active {
            background: rgba(255, 255, 255, .12);
            color: #fff;
            font-weight: 600;
        }

        .nav-item.active .nav-ico {
            color: #34d399;
        }

        .nav-ico {
            width: 16px;
            text-align: center;
            font-size: .85rem;
        }

        .nav-badge {
            margin-left: auto;
            background: #ef4444;
            color: #fff;
            font-size: .65rem;
            font-weight: 700;
            padding: 2px 6px;
            border-radius: 999px;
        }

        .sidebar-user {
            padding: .75rem 1rem;
            border-top: 1px solid rgba(255, 255, 255, .08);
        }

        .sidebar-user-inner {
            display: flex;
            align-items: center;
            gap: .6rem;
        }

        .user-ava {
            width: 34px;
            height: 34px;
            background: rgba(255, 255, 255, .15);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .75rem;
            font-weight: 700;
        }

        .user-name {
            font-size: .8rem;
            font-weight: 600;
            color: #fff;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-role {
            font-size: .65rem;
            color: #6ee7b7;
        }

        .btn-logout {
            background: none;
            border: none;
            cursor: pointer;
            color: rgba(255, 255, 255, .4);
            font-size: .85rem;
            transition: color .2s;
            padding: 4px;
        }

        .btn-logout:hover {
            color: #f87171;
        }

        .main {
            margin-left: 240px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: .85rem 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 30;
            box-shadow: 0 1px 3px rgba(0, 0, 0, .05);
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .menu-btn {
            display: none;
            background: none;
            border: none;
            cursor: pointer;
            color: #64748b;
            font-size: 1.1rem;
        }

        .page-title {
            font-size: 1rem;
            font-weight: 700;
            color: #0f172a;
        }

        .page-sub {
            font-size: .75rem;
            color: #94a3b8;
            margin-top: 1px;
        }

        .topbar-right {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .kantin-badge {
            display: flex;
            align-items: center;
            gap: .4rem;
            padding: .4rem .75rem;
            border-radius: 8px;
            font-size: .8rem;
            font-weight: 600;
        }

        .kantin-open {
            background: #dcfce7;
            color: #15803d;
        }

        .kantin-closed {
            background: #fee2e2;
            color: #b91c1c;
        }

        .content {
            padding: 1.5rem;
            flex: 1;
        }

        .flash-ok {
            background: #f0fdf4;
            border: 1px solid #bbf7d0;
            border-radius: 12px;
            padding: .75rem 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .flash-err {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 12px;
            padding: .75rem 1rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.open {
                transform: translateX(0);
            }

            .main {
                margin-left: 0;
            }

            .menu-btn {
                display: block;
            }
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: #d1fae5;
            border-radius: 4px;
        }
    </style>

    @stack('styles')
</head>

<body>

    <aside class="sidebar" id="sidebar">
        <div class="sidebar-logo">
            <img src="{{ asset('images/canteen.png') }}" alt="Kantin-GO" style="height:32px;width:32px;object-fit:contain;filter:brightness(0) invert(1);">

            <div>
                <div class="sidebar-logo-text">Kantin<span>GO</span></div>
                <div class="sidebar-logo-sub">Seller Dashboard</div>
            </div>
        </div>

        <nav>
            <div class="nav-label">Menu Utama</div>

            <a href="{{ route('seller.dashboard') }}" class="nav-item {{ request()->routeIs('seller.dashboard') ? 'active':'' }}">
                <i class="fas fa-chart-pie nav-ico"></i>
                Dashboard
            </a>

            <a href="{{ route('seller.products.index') }}" class="nav-item {{ request()->routeIs('seller.products.*') ? 'active':'' }}">
                <i class="fas fa-box nav-ico"></i>
                Produk Saya
            </a>

            <div class="nav-label">Pesanan</div>

            <<a href="{{ route('seller.orders.index') }}" class="nav-item {{ request()->routeIs('seller.orders.*') ? 'active':'' }}">
              <i class="fas fa-receipt nav-ico"></i> Semua Pesanan

                @php
                    $pending = Auth::guard('seller')->user()->kantin
                        ? \App\Models\Order::where('kantin_id', Auth::guard('seller')->user()->kantin->id)
                            ->where('status', 'pending')
                            ->count()
                        : 0;
                @endphp

                @if($pending > 0)
                    <span class="nav-badge">{{ $pending }}</span>
                @endif
            </a>

            <div class="nav-label">Pengaturan</div>

            <a href="{{ route('seller.kantin.settings') }}" class="nav-item {{ request()->routeIs('seller.kantin.*') ? 'active':'' }}">
                <i class="fas fa-store nav-ico"></i>
                Pengaturan Kantin
            </a>
        </nav>

        <div class="sidebar-user">
            <div class="sidebar-user-inner">
                <div class="user-ava">
                    {{ strtoupper(substr(Auth::guard('seller')->user()->name, 0, 2)) }}
                </div>

                <div style="flex:1;min-width:0;">
                    <div class="user-name">{{ Auth::guard('seller')->user()->name }}</div>
                    <div class="user-role">{{ Auth::guard('seller')->user()->kantin->name ?? 'Seller' }}</div>
                </div>

                <form method="POST" action="{{ route('seller.logout') }}">
                    @csrf
                    <button type="submit" class="btn-logout" title="Logout">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <div class="main">
        <header class="topbar">
            <div class="topbar-left">
                <button class="menu-btn" onclick="toggleSidebar()">
                    <i class="fas fa-bars"></i>
                </button>

                <div>
                    <div class="page-title">@yield('page-title','Dashboard')</div>
                    <div class="page-sub">@yield('page-sub','Selamat datang')</div>
                </div>
            </div>

            <div class="topbar-right">
                @php $kantin = Auth::guard('seller')->user()->kantin; @endphp

                @if($kantin)
                    <form method="POST" action="{{ route('seller.kantin.toggle') }}">
                        @csrf
                        @method('PATCH')

                        <button
                            type="submit"
                            class="kantin-badge {{ $kantin->status==='open' ? 'kantin-open':'kantin-closed' }}"
                            style="border:none;cursor:pointer;font-family:inherit;"
                        >
                            <i class="fas fa-circle" style="font-size:.45rem;"></i>
                            Kantin {{ $kantin->status==='open' ? 'Buka':'Tutup' }}
                        </button>
                    </form>
                @endif

                <div style="font-size:.8rem;color:#94a3b8;">
                    {{ now()->format('d M Y') }}
                </div>
            </div>
        </header>

        <div class="content">
            @if(session('success'))
              <div class="flash-ok" id="flashMsg"><i class="fas fa-check-circle"></i><p>{{ session('success') }}</p></div>
            @endif
            @if(session('error'))
              <div class="flash-err" id="flashMsg"><i class="fas fa-exclamation-circle"></i><p>{{ session('error') }}</p></div>
           @endif

            @if(session('error'))
                <div class="flash-err">
                    <i class="fas fa-exclamation-circle"></i>
                    <p>{{ session('error') }}</p>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('open');
        }

        document.addEventListener('click', function (e) {
            const s = document.getElementById('sidebar');

            if (
                window.innerWidth <= 768 &&
                s.classList.contains('open') &&
                !s.contains(e.target) &&
                !e.target.closest('.menu-btn')
            ) {
                s.classList.remove('open');
            }
        });
    </script>

       <script>
     const flash = document.getElementById('flashMsg');
    if (flash) {
    setTimeout(() => {
        flash.style.transition = 'opacity .5s ease';
        flash.style.opacity = '0';
        setTimeout(() => flash.remove(), 500);
      }, 3000);
   }
</script>

    @stack('scripts')
</body>
</html>