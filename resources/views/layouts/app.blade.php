<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'JLab - Sistem Informasi Jaringan Laboratorium')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8fafc; color: #1e293b; }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
        }
        .sidebar .nav-link {
            color: #475569;
            font-weight: 500;
            padding: 10px 16px;
            border-radius: 8px;
            margin-bottom: 4px;
        }
        .sidebar .nav-link:hover, .sidebar .nav-link.active {
            background-color: #eff6ff;
            color: #2563eb;
        }
        .main-content { flex: 1; min-width: 0; }
    </style>
</head>
<body>
    <div class="d-flex">
        <!-- Sidebar -->
        <aside class="sidebar p-3 d-flex flex-column">
            <div class="d-flex align-items-center gap-2 px-2 py-2 mb-3 border-bottom">
                <i class="bi bi-hdd-network-fill text-primary fs-4"></i>
                <div>
                    <h6 class="fw-bold mb-0 text-dark">JLab Network</h6>
                    <small class="text-muted" style="font-size: 11px;">Lab Infrastructure System</small>
                </div>
            </div>

            <ul class="nav flex-column mb-auto">
                <li class="nav-item">
                    <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2 me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('perangkat.index') }}" class="nav-link {{ request()->routeIs('perangkat.*') ? 'active' : '' }}">
                        <i class="bi bi-router me-2"></i> Inventaris Perangkat
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('ip.index') }}" class="nav-link {{ request()->routeIs('ip.*') ? 'active' : '' }}">
                        <i class="bi bi-diagram-2 me-2"></i> Manajemen Alamat IP
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('topologi.index') }}" class="nav-link {{ request()->routeIs('topologi.*') ? 'active' : '' }}">
                        <i class="bi bi-share me-2"></i> Topologi & Koneksi
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('monitoring.index') }}" class="nav-link {{ request()->routeIs('monitoring.*') ? 'active' : '' }}">
                        <i class="bi bi-activity me-2"></i> Monitoring & Ping
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('insiden.index') }}" class="nav-link {{ request()->routeIs('insiden.*') ? 'active' : '' }}">
                        <i class="bi bi-exclamation-triangle me-2"></i> Laporan Insiden
                    </a>
                </li>
            </ul>

            <div class="border-top pt-3 mt-3">
                <div class="d-flex align-items-center justify-content-between px-2 mb-2">
                    <small class="text-muted text-truncate"><i class="bi bi-person-circle me-1"></i> {{ Auth::user()->name }}</small>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                        <i class="bi bi-box-arrow-left me-1"></i> Keluar
                    </button>
                </form>
            </div>
        </aside>

        <!-- Konten Utama -->
        <div class="main-content d-flex flex-column">
            <header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark">@yield('header_title', 'Dashboard')</h5>
                <span class="badge bg-light text-dark border"><i class="bi bi-calendar3 me-1"></i> {{ date('d M Y') }}</span>
            </header>

            <main class="p-4">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="bi bi-exclamation-triangle me-1"></i> {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>