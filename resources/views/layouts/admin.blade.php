<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Dashboard') | TechWorkshop</title>
    <link rel="icon" type="image/svg+xml"
      href="{{ asset('favicon.svg') }}">

    <!-- Bootstrap Local -->
    <link rel="stylesheet"
          href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">

    <!-- Bootstrap Icons Local -->
    <link rel="stylesheet"
          href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">

    <!-- Plus Jakarta Sans Local -->
    <link rel="stylesheet"
          href="{{ asset('vendor/fonts/fonts.css') }}">

    <!-- DataTables Local -->
    <link rel="stylesheet"
          href="{{ asset('vendor/datatables/dataTables.bootstrap5.min.css') }}">

    <!-- Custom Admin CSS -->
    <link rel="stylesheet"
          href="{{ asset('css/admin.css') }}">

    @stack('styles')

</head>

<body>

<div class="sidebar-overlay" id="sidebarOverlay"></div>

<!-- SIDEBAR -->

<aside class="sidebar" id="sidebar">

    <a href="{{ route('admin.dashboard') }}" class="sidebar-brand">

        <div class="brand-logo">
            <i class="bi bi-code-slash"></i>
        </div>

        <div>

            <div class="brand-name">
                Tech<span>Workshop.</span>
            </div>

            <small>Administration Panel</small>

        </div>

    </a>

    <div class="sidebar-menu">

        <!-- MAIN MENU -->

        <div class="menu-label">MAIN MENU</div>

        <a href="{{ route('admin.dashboard') }}"
           class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <i class="bi bi-grid-1x2"></i>

            <span>Dashboard</span>

        </a>

        <!-- MANAGEMENT -->

        <div class="menu-label">MANAGEMENT</div>

        <a href="{{ route('admin.workshops.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.workshops.*') ? 'active' : '' }}">

            <i class="bi bi-calendar-event"></i>

            <span>Data Workshop</span>

        </a>

        <a href="{{ route('admin.registrations.index') }}"
           class="sidebar-link {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}">

            <i class="bi bi-people"></i>

            <span>Data Peserta</span>

        </a>

        <!-- OTHER -->

        <div class="menu-label">OTHER</div>

        <a href="{{ route('home') }}"
           class="sidebar-link"
           target="_blank"
           rel="noopener">

            <i class="bi bi-globe2"></i>

            <span>Lihat Website</span>

            <i class="bi bi-box-arrow-up-right ms-auto small"></i>

        </a>

    </div>

    <!-- SIDEBAR BOTTOM -->

    <div class="sidebar-bottom">

        <form action="{{ route('logout') }}" method="POST">

            @csrf

            <button type="submit"
                    class="sidebar-link logout-button">

                <i class="bi bi-box-arrow-right"></i>

                <span>Logout</span>

            </button>

        </form>

        <div class="sidebar-version">

            TechWorkshop v2.0

        </div>

    </div>

</aside>

<!-- MAIN WRAPPER -->

<div class="main-wrapper">

    <!-- TOP NAVBAR -->

    <header class="topbar">

        <div class="d-flex align-items-center gap-3">

            <button class="btn sidebar-toggle"
                    id="sidebarToggle"
                    type="button"
                    aria-label="Buka atau tutup menu">

                <i class="bi bi-list"></i>

            </button>

            <div>

                <div class="topbar-title">

                    @yield('page-title', 'Dashboard')

                </div>

                <div class="topbar-subtitle">

                    TechWorkshop Administration

                </div>

            </div>

        </div>

        <!-- ADMIN PROFILE -->

        <div class="admin-profile">

            <div class="admin-avatar">

                {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}

            </div>

            <div class="d-none d-sm-block">

                <div class="admin-name">

                    {{ ucfirst(auth()->user()->username) }}

                </div>

                <div class="admin-role">

                    Administrator

                </div>

            </div>

        </div>

    </header>

    <!-- PAGE CONTENT -->

    <main class="content-area">

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                <i class="bi bi-check-circle me-2"></i>

                {{ session('success') }}

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="alert"
                        aria-label="Tutup">
                </button>

            </div>

        @endif

        @yield('content')

    </main>

    <!-- FOOTER -->

    <footer class="admin-footer">

        <span>

            &copy; {{ date('Y') }} TechWorkshop.

        </span>

        <span>

            Developed by Dhanil Surya Prawira

        </span>

    </footer>

</div>

<!-- LOCAL JAVASCRIPT LIBRARIES -->

<!-- jQuery -->
<script src="{{ asset('vendor/jquery/jquery-3.7.1.min.js') }}"></script>

<!-- Bootstrap -->
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>

<!-- DataTables -->
<script src="{{ asset('vendor/datatables/dataTables.min.js') }}"></script>

<!-- DataTables Bootstrap Integration -->
<script src="{{ asset('vendor/datatables/dataTables.bootstrap5.min.js') }}"></script>

<!-- SweetAlert2 -->
<script src="{{ asset('vendor/sweetalert2/sweetalert2.all.min.js') }}"></script>

<!-- SIDEBAR JAVASCRIPT -->

<script>

    const sidebar = document.getElementById('sidebar');

    const sidebarToggle = document.getElementById('sidebarToggle');

    const sidebarOverlay = document.getElementById('sidebarOverlay');

    sidebarToggle.addEventListener('click', function () {

        sidebar.classList.toggle('show');

        sidebarOverlay.classList.toggle('show');

    });

    sidebarOverlay.addEventListener('click', function () {

        sidebar.classList.remove('show');

        sidebarOverlay.classList.remove('show');

    });

</script>

@stack('scripts')

</body>
</html>