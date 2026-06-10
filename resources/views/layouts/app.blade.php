<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sistem Monitoring Logistik Fiber - Monitoring arus pengeluaran dan profit bisnis pengangkutan fiber">
    <title>@yield('title', 'Dashboard') - {{ config('app.name') }}</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- AdminLTE 4 -->
    <link href="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc2/dist/css/adminlte.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">

    <!-- DateRangePicker -->
    <link href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" rel="stylesheet">

    <style>
        :root {
            --primary: #0d6efd;
            --primary-dark: #0b5ed7;
            --sidebar-bg: #1a1f2e;
            --sidebar-hover: #252d42;
            --sidebar-active: #0d6efd;
            --sidebar-text: #9ba3b5;
            --sidebar-text-active: #ffffff;
            --card-shadow: 0 2px 12px rgba(0,0,0,.08);
        }

        * { font-family: 'Inter', sans-serif; }

        body { background: #f0f2f5; }

        /* Sidebar */
        .app-sidebar {
            background: var(--sidebar-bg) !important;
            box-shadow: 2px 0 15px rgba(0,0,0,.15);
        }

        .sidebar-brand {
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            padding: 1.2rem 1rem;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .brand-text {
            font-weight: 700;
            font-size: 1rem;
            color: #fff !important;
            letter-spacing: .5px;
        }

        .sidebar-wrapper .nav-sidebar .nav-item .nav-link {
            color: var(--sidebar-text);
            border-radius: 8px;
            margin: 2px 8px;
            padding: .5rem .75rem;
            transition: all .2s ease;
            font-size: .875rem;
        }

        .sidebar-wrapper .nav-sidebar .nav-item .nav-link:hover {
            background: var(--sidebar-hover);
            color: #fff;
        }

        .sidebar-wrapper .nav-sidebar .nav-item .nav-link.active {
            background: var(--sidebar-active);
            color: var(--sidebar-text-active);
            box-shadow: 0 4px 12px rgba(13,110,253,.3);
        }

        .nav-sidebar .nav-header {
            color: #5a6278;
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: .75rem 1rem .25rem;
        }

        /* Navbar */
        .app-header {
            background: #fff;
            border-bottom: 1px solid #e8ecf0;
            box-shadow: 0 1px 8px rgba(0,0,0,.06);
        }

        .navbar-badge { font-size: .6rem; }

        /* Cards */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: var(--card-shadow);
            transition: box-shadow .2s ease;
        }

        .card:hover { box-shadow: 0 4px 20px rgba(0,0,0,.12); }

        .card-header {
            background: transparent;
            border-bottom: 1px solid #f0f2f5;
            padding: 1rem 1.25rem;
            font-weight: 600;
        }

        /* Stat Cards */
        .stat-card {
            background: #fff;
            border-radius: 12px;
            padding: 1.25rem;
            position: relative;
            overflow: hidden;
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,.12);
        }

        .stat-card .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .stat-card .stat-value {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a1f2e;
            margin: .25rem 0 .1rem;
        }

        .stat-card .stat-label {
            font-size: .78rem;
            color: #6c757d;
            font-weight: 500;
        }

        /* Breadcrumb */
        .content-header {
            padding: 1rem 1.5rem;
        }

        /* Buttons */
        .btn {
            border-radius: 8px;
            font-weight: 500;
            font-size: .875rem;
            padding: .4rem .875rem;
            transition: all .2s ease;
        }

        .btn-primary {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            border: none;
            box-shadow: 0 2px 8px rgba(13,110,253,.3);
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(13,110,253,.4);
        }

        /* Tables */
        .table th {
            font-weight: 600;
            font-size: .8rem;
            text-transform: uppercase;
            letter-spacing: .5px;
            color: #6c757d;
            border-top: none;
        }

        .dataTables_wrapper .dataTables_filter input {
            border-radius: 8px;
            border: 1px solid #dee2e6;
            padding: .375rem .75rem;
            font-size: .875rem;
        }

        /* Alerts */
        .alert {
            border: none;
            border-radius: 10px;
            font-size: .875rem;
        }

        /* Form */
        .form-control, .form-select {
            border-radius: 8px;
            border-color: #dee2e6;
            font-size: .875rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 .25rem rgba(13,110,253,.15);
        }

        .form-label {
            font-weight: 500;
            font-size: .875rem;
            margin-bottom: .375rem;
        }

        /* Badges */
        .badge { border-radius: 6px; font-weight: 500; }

        /* Page content */
        .app-content { padding: 1.5rem; }

        /* Calculated field highlight */
        .field-calculated {
            background: #f8f9fa;
            color: #495057;
        }

        /* Profit positive/negative */
        .profit-positive { color: #198754; font-weight: 600; }
        .profit-negative { color: #dc3545; font-weight: 600; }

        /* Scrollbar */
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #c1c9d4; border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: #a0aab4; }

        /* Responsive */
        @media (max-width: 768px) {
            .stat-value { font-size: 1.1rem; }
        }
    </style>

    @stack('styles')
</head>
<body class="layout-fixed sidebar-expand-lg sidebar-mini">
<div class="app-wrapper">

    <!-- Navbar -->
    <nav class="app-header navbar navbar-expand">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button">
                        <i class="fas fa-bars"></i>
                    </a>
                </li>
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown user-menu">
                    <a href="#" class="nav-link dropdown-toggle d-flex align-items-center gap-2" data-bs-toggle="dropdown">
                        <div class="d-flex align-items-center justify-content-center bg-primary text-white rounded-circle" style="width:32px;height:32px;font-size:.85rem;font-weight:600;">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="d-none d-md-inline fw-500 text-dark" style="font-size:.875rem;">{{ auth()->user()->name }}</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0" style="border-radius:10px;min-width:200px;">
                        <li>
                            <div class="px-3 py-2 border-bottom">
                                <div class="fw-600 text-dark" style="font-size:.875rem;">{{ auth()->user()->name }}</div>
                                <div class="text-muted" style="font-size:.75rem;">{{ ucfirst(auth()->user()->role) }}</div>
                            </div>
                        </li>
                        <li>
                            <a class="dropdown-item" href="{{ route('profile.edit') }}">
                                <i class="fas fa-user me-2 text-muted" style="width:14px;"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider my-1"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2" style="width:14px;"></i> Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="app-sidebar shadow-sm" data-bs-theme="dark">
        <div class="sidebar-brand">
            <a href="{{ route('dashboard') }}" class="brand-link d-flex align-items-center gap-2 text-decoration-none">
                <div class="d-flex align-items-center justify-content-center bg-white rounded-2" style="width:32px;height:32px;">
                    <i class="fas fa-truck text-primary" style="font-size:.9rem;"></i>
                </div>
                <span class="brand-text">Monitoring Fiber</span>
            </a>
        </div>

        <div class="sidebar-wrapper">
            <nav class="mt-2">
                <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu">

                    <li class="nav-header">MAIN</li>

                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('trips.index') }}" class="nav-link {{ request()->routeIs('trips.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-truck"></i>
                            <p>Data Trip</p>
                        </a>
                    </li>

                    <li class="nav-header">LAPORAN</li>

                    <li class="nav-item">
                        <a href="{{ route('reports.daily') }}" class="nav-link {{ request()->routeIs('reports.daily') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-day"></i>
                            <p>Laporan Harian</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('reports.monthly') }}" class="nav-link {{ request()->routeIs('reports.monthly') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar-alt"></i>
                            <p>Laporan Bulanan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('reports.yearly') }}" class="nav-link {{ request()->routeIs('reports.yearly') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-calendar"></i>
                            <p>Laporan Tahunan</p>
                        </a>
                    </li>

                    @if(auth()->user()->isAdmin())
                    <li class="nav-header">ADMINISTRASI</li>

                    <li class="nav-item">
                        <a href="{{ route('users.index') }}" class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-users"></i>
                            <p>Kelola User</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('activity-logs.index') }}" class="nav-link {{ request()->routeIs('activity-logs.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-history"></i>
                            <p>Activity Log</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('settings.index') }}" class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-cog"></i>
                            <p>Pengaturan</p>
                        </a>
                    </li>
                    @endif

                </ul>
            </nav>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="app-main">
        <!-- Content Header -->
        <div class="app-content-header">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-sm-6">
                        <h3 class="mb-0 fw-600" style="font-size:1.15rem;">@yield('title', 'Dashboard')</h3>
                    </div>
                    <div class="col-sm-6">
                        <ol class="breadcrumb float-sm-end mb-0" style="font-size:.8rem;">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                <!-- Flash Messages -->
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="app-footer" style="background:#fff;border-top:1px solid #e8ecf0;font-size:.8rem;">
        <div class="float-end d-none d-sm-inline">
            <b>Versi</b> 1.0.0
        </div>
        <strong>© {{ date('Y') }} {{ config('app.name') }}</strong> — Sistem Monitoring Logistik Fiber
    </footer>

</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@4.0.0-rc2/dist/js/adminlte.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.2/dist/chart.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/moment/moment.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

<script>
    // Global AJAX CSRF setup
    $.ajaxSetup({
        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
    });

    // Auto-dismiss alerts
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);
</script>

@stack('scripts')
</body>
</html>
