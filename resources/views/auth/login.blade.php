<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Login | TechWorkshop</title>
    <link rel="icon" type="image/svg+xml"
      href="{{ asset('favicon.svg') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css"
          rel="stylesheet">

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
          rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/login.css') }}">
</head>

<body>

<div class="container-fluid min-vh-100">
    <div class="row min-vh-100">

        <!-- Branding Section -->
        <div class="col-lg-6 branding-section d-none d-lg-flex">

            <div class="branding-content">

                <div class="brand-icon">
                    <i class="bi bi-code-slash"></i>
                </div>

                <h1>Tech<span>Workshop.</span></h1>

                <h2>
                    Explore Technology.<br>
                    Upgrade Your Skills.
                </h2>

                <p>
                    Platform informasi dan manajemen workshop
                    teknologi untuk mendukung pengembangan
                    kompetensi digital.
                </p>

                <div class="brand-footer">
                    <i class="bi bi-mortarboard"></i>
                    Rekayasa Web — Universitas Pamulang
                </div>

            </div>

        </div>

        <!-- Login Section -->
        <div class="col-lg-6 login-section">

            <div class="login-wrapper">

                <a href="{{ route('home') }}" class="back-link">
                    <i class="bi bi-arrow-left"></i>
                    Kembali ke Beranda
                </a>

                <div class="login-icon">
                    <i class="bi bi-shield-lock"></i>
                </div>

                <h2>Selamat Datang!</h2>

                <p class="login-description">
                    Masuk untuk mengelola data workshop IT.
                </p>

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('login.process') }}"
                      method="POST">

                    @csrf

                    <div class="mb-4">
                        <label class="form-label" for="username">
                            Username
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-person"></i>
                            </span>

                            <input type="text"
                                   id="username"
                                   name="username"
                                   class="form-control"
                                   placeholder="Masukkan username"
                                   value="{{ old('username') }}"
                                   autocomplete="username"
                                   required>
                        </div>
                    </div>

                    <div class="mb-4">

                        <label class="form-label" for="password">
                            Password
                        </label>

                        <div class="input-group">

                            <span class="input-group-text">
                                <i class="bi bi-lock"></i>
                            </span>

                            <input type="password"
                                   id="password"
                                   name="password"
                                   class="form-control"
                                   placeholder="Masukkan password"
                                   autocomplete="current-password"
                                   required>

                            <button class="btn password-toggle"
                                    type="button"
                                    aria-label="Tampilkan password"
                                    onclick="togglePassword(this)">

                                <i class="bi bi-eye"
                                   id="passwordIcon"></i>

                            </button>

                        </div>

                    </div>

                    <button type="submit"
                            class="btn btn-login w-100">

                        Masuk ke Dashboard
                        <i class="bi bi-arrow-right ms-2"></i>

                    </button>

                </form>

                <div class="login-footer">
                    &copy; {{ date('Y') }} TechWorkshop.
                    All rights reserved.
                </div>

            </div>

        </div>

    </div>
</div>

<script>
    function togglePassword(button) {
        const password = document.getElementById('password');
        const icon = document.getElementById('passwordIcon');

        const isHidden = password.type === 'password';

        password.type = isHidden ? 'text' : 'password';

        icon.className = isHidden
            ? 'bi bi-eye-slash'
            : 'bi bi-eye';

        button.setAttribute(
            'aria-label',
            isHidden ? 'Sembunyikan password' : 'Tampilkan password'
        );
    }
</script>

</body>
</html>