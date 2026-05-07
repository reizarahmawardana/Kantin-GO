<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard') — Kantin-GO Admin</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        .sidebar {
            background: linear-gradient(180deg, #0f172a 0%, #1e1b4b 100%);
        }

        .nav-item {
            transition: all 0.2s;
            border-radius: 10px;
        }

        .nav-item:hover,
        .nav-item.active {
            background: rgba(99, 102, 241, 0.15);
            color: #a5b4fc;
        }

        .nav-item.active {
            border-left: 3px solid #6366f1;
        }

        ::-webkit-scrollbar {
            width: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: #374151;
            border-radius: 4px;
        }
    </style>
</head>

<body class="bg-slate-100 min-h-screen" x-data="{ sidebarOpen: false }">

    <!-- Sidebar -->
    <aside
        class="sidebar fixed top-0 left-0 h-full w-64 z-40 shadow-2xl"
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
        style="transition: transform 0.3s ease;"
    >

        <!-- Logo -->
        <div class="flex items-center gap-3 px-6 py-5 border-b border-white/10">
            <img
                src="{{ asset('images/canteen.png') }}"
                alt="Kantin-GO"
                style="height:32px;width:32px;object-fit:contain;filter:brightness(0) invert(1);"
            >

            <div>
                <span class="text-white font-bold text-lg">
                    Kantin<span class="text-indigo-400">GO</span>
                </span>
                <p class="text-slate-500 text-xs">Admin Panel</p>
            </div>
        </div>

        <!-- Nav -->
        <nav class="px-4 py-4 space-y-1">
            <p class="text-slate-600 text-xs font-semibold uppercase tracking-wider px-3 mb-3">
                Menu Utama
            </p>

            <a
                href="{{ route('admin.dashboard') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-slate-400 text-sm {{ request()->routeIs('admin.dashboard') ? 'active text-indigo-400' : '' }}"
            >
                <i class="fas fa-chart-pie w-4"></i>
                Dashboard
            </a>

            <a
                href="{{ route('admin.sellers.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-slate-400 text-sm {{ request()->routeIs('admin.sellers.*') ? 'active text-indigo-400' : '' }}"
            >
                <i class="fas fa-store w-4"></i>
                Kelola Seller
            </a>

            <a
                href="{{ route('admin.buyers.index') }}"
                class="nav-item flex items-center gap-3 px-3 py-2.5 text-slate-400 text-sm {{ request()->routeIs('admin.buyers.*') ? 'active text-indigo-400' : '' }}"
            >
                <i class="fas fa-users w-4"></i>
                Kelola Pembeli
            </a>

            <p class="text-slate-600 text-xs font-semibold uppercase tracking-wider px-3 mt-5 mb-3">
                Laporan
            </p>

            <a href="#" class="nav-item flex items-center gap-3 px-3 py-2.5 text-slate-400 text-sm">
                <i class="fas fa-receipt w-4"></i>
                Semua Transaksi
            </a>
        </nav>

        <!-- User info bottom -->
        <div class="absolute bottom-0 left-0 right-0 p-4 border-t border-white/10">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-xl bg-indigo-700 flex items-center justify-center text-white text-xs font-bold">
                    {{ substr(Auth::guard('admin')->user()->name, 0, 2) }}
                </div>

                <div class="flex-1 min-w-0">
                    <p class="text-white text-sm font-medium truncate">
                        {{ Auth::guard('admin')->user()->name }}
                    </p>
                    <p class="text-slate-500 text-xs">Super Admin</p>
                </div>

                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button class="text-slate-500 hover:text-red-400 transition-colors">
                        <i class="fas fa-sign-out-alt"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main -->
    <div class="md:ml-64 min-h-screen">

        <!-- Topbar -->
        <header class="bg-white border-b border-slate-200 sticky top-0 z-30 px-6 py-4 flex items-center justify-between shadow-sm">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="md:hidden text-slate-500">
                    <i class="fas fa-bars"></i>
                </button>

                <div>
                    <h1 class="text-slate-800 font-semibold text-lg">
                        @yield('page-title', 'Dashboard')
                    </h1>
                    <p class="text-slate-400 text-xs">
                        @yield('page-subtitle', 'Selamat datang di panel admin')
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <span class="text-slate-400 text-sm hidden sm:block">
                    {{ now()->format('d M Y') }}
                </span>

                <div class="w-9 h-9 rounded-xl bg-indigo-100 flex items-center justify-center text-indigo-700 text-xs font-bold">
                    {{ substr(Auth::guard('admin')->user()->name, 0, 2) }}
                </div>
            </div>
        </header>

        <!-- Flash messages -->
        @if(session('success'))
            <div
                class="mx-6 mt-4 bg-green-50 border border-green-200 rounded-xl px-4 py-3 flex items-center gap-3"
                x-data="{ show: true }"
                x-show="show"
                x-init="setTimeout(() => show = false, 4000)"
            >
                <i class="fas fa-check-circle text-green-500"></i>
                <p class="text-green-700 text-sm">{{ session('success') }}</p>
            </div>
        @endif

        <!-- Page Content -->
        <main class="p-6">
            @yield('content')
        </main>

    </div>

</body>
</html>