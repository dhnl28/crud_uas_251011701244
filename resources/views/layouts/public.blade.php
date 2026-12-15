<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Explore Technology') | TechWorkshop</title>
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

    <!-- Custom Public CSS -->
    <link rel="stylesheet"
          href="{{ asset('css/public.css') }}">

    @stack('styles')

</head>

<body>

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg public-navbar sticky-top">

    <div class="container">

        <a class="navbar-brand brand" href="{{ route('home') }}">

            <div class="brand-icon">
                <i class="bi bi-code-slash"></i>
            </div>

            <span>Tech<span class="brand-accent">Workshop.</span></span>

        </a>

        <button class="navbar-toggler"
                type="button"
                data-bs-toggle="collapse"
                data-bs-target="#publicNav"
                aria-controls="publicNav"
                aria-expanded="false"
                aria-label="Buka navigasi">

            <span class="navbar-toggler-icon"></span>

        </button>

        <div class="collapse navbar-collapse" id="publicNav">

            <ul class="navbar-nav mx-auto gap-lg-4">

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}">
                        Beranda
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#workshops">
                        Workshop
                    </a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('home') }}#about">
                        Tentang Kami
                    </a>
                </li>

            </ul>

            @auth

                <a href="{{ route('admin.dashboard') }}"
                   class="btn btn-primary">

                    <i class="bi bi-grid me-2"></i>
                    Dashboard

                </a>

            @else

                <a href="{{ route('login') }}"
                   class="btn btn-primary">

                    <i class="bi bi-person-lock me-2"></i>
                    Admin Login

                </a>

            @endauth

        </div>

    </div>

</nav>

<!-- MAIN CONTENT -->

<main>

    @yield('content')

</main>

<!-- FOOTER -->

<footer class="public-footer">

    <div class="container">

        <div class="row g-5">

            <div class="col-lg-5">

                <h3 class="footer-brand">
                    Tech<span>Workshop.</span>
                </h3>

                <p class="footer-description">
                    Platform informasi workshop teknologi untuk mendukung
                    pengembangan keterampilan dan kompetensi digital.
                </p>

            </div>

            <div class="col-lg-3 col-md-6">

                <h6>Navigasi</h6>

                <a href="{{ route('home') }}">Beranda</a>

                <a href="{{ route('home') }}#workshops">Workshop</a>

                <a href="{{ route('home') }}#about">Tentang Kami</a>

                <a href="{{ route('login') }}">Administrator</a>

            </div>

            <div class="col-lg-4 col-md-6">

                <h6>Informasi Project</h6>

                <p class="footer-description mb-2">
                    <i class="bi bi-mortarboard me-2"></i>
                    Universitas Pamulang
                </p>

                <p class="footer-description mb-2">
                    <i class="bi bi-book me-2"></i>
                    Rekayasa Web
                </p>

                <p class="footer-description">
                    <i class="bi bi-code-slash me-2"></i>
                    Laravel & Bootstrap
                </p>

            </div>

        </div>

        <hr>

        <div class="footer-bottom">

            <span>
                &copy; {{ date('Y') }} TechWorkshop.
            </span>

            <span>
                Developed by Dhanil Surya Prawira
            </span>

        </div>

    </div>

</footer>

<!-- Bootstrap JavaScript Local -->

<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>

@stack('scripts')

</body>
</html>