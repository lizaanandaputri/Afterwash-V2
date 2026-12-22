@php
    $menus = [
        ['route' => 'admin.dashboard',    'label' => 'Dashboard',        'icon' => 'bi-speedometer2'],
        ['route' => 'admin.services',     'label' => 'Layanan & Harga',  'icon' => 'bi-tags'],
        ['route' => 'admin.customers',    'label' => 'Data Pelanggan',   'icon' => 'bi-people'],
        ['route' => 'admin.orders',       'label' => 'Data Pesanan',     'icon' => 'bi-bag-check'],
        ['route' => 'admin.pickups',      'label' => 'Penjemputan',      'icon' => 'bi-box-arrow-in-down'],
        ['route' => 'admin.weighings',    'label' => 'Penimbangan',      'icon' => 'bi-speedometer'],
        ['route' => 'admin.transactions', 'label' => 'Transaksi',        'icon' => 'bi-receipt'],
        ['route' => 'admin.processes',    'label' => 'Proses Pencucian', 'icon' => 'bi-water'],
        ['route' => 'admin.deliveries',   'label' => 'Pengantaran',      'icon' => 'bi-truck'],
        ['route' => 'admin.reports',      'label' => 'Laporan',          'icon' => 'bi-bar-chart-line'],
    ];
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') - Program Laundry</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="{{ asset('css/laundry.css') }}" rel="stylesheet">

    @stack('styles')
</head>
<body>

    @include('partials.sidebar', ['menus' => $menus, 'roleLabel' => 'Administrator'])
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="main-wrap">
        <header class="topbar">
            <button class="menu-toggle" id="menuToggle" type="button"><i class="bi bi-list"></i></button>
            <h1 class="topbar-title">@yield('page_title', 'Dashboard')</h1>
            <div class="user-chip">
                <div class="user-avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                <span class="d-none d-md-inline">{{ auth()->user()->name }}</span>
            </div>
        </header>

        <main class="page-content">
            @if (session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="app-footer">&copy; {{ date('Y') }} Program Laundry. Semua Hak Dilindungi.</footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        document.getElementById('menuToggle').addEventListener('click', () => {
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        });
        overlay.addEventListener('click', () => {
            sidebar.classList.remove('show');
            overlay.classList.remove('show');
        });
    </script>
    @stack('scripts')
</body>
</html>