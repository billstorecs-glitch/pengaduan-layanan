<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="{{ asset('css/bpmsph-theme.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bpmsph-navigation.css') }}?v={{ filemtime(public_path('css/bpmsph-navigation.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ filemtime(public_path('css/login.css')) }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <title>Login Admin Pakta Integritas</title>
</head>
<body class="bpmsph-public-theme bpmsph-pakta bpmsph-admin-login">

@include('layouts.bpmsph-navbar', [
    'themeName' => 'pakta',
    'serviceName' => 'Pakta Integritas',
    'navigationItems' => [
        ['label' => 'Beranda', 'url' => route('home'), 'icon' => 'bi bi-house-door', 'active' => false],
        ['label' => 'Pakta Integritas', 'url' => route('pakta.form'), 'icon' => 'bi bi-file-earmark-text', 'active' => false],
        ['label' => 'Login Admin', 'url' => route('pakta.admin.login'), 'icon' => 'bi bi-box-arrow-in-right', 'action' => true, 'active' => request()->routeIs('pakta.admin.login')],
    ],
])

<main class="login-page">
    <section class="login-card">

        <div class="login-header">
            <img src="{{ asset('img/logo-bpmsph.jpeg') }}" alt="Logo BPMSPH" class="login-logo">
            <h2>Login Admin</h2>
            <p>Masuk untuk mengelola dashboard Pakta Integritas</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('pakta.admin.login.post') }}">
            @csrf

            <div class="mb-3">
                <label for="adminUsername" class="form-label">Username</label>
                <input type="text"
                       id="adminUsername"
                       name="username"
                       value="{{ old('username') }}"
                       class="form-control"
                       required
                       autofocus>
            </div>

            <div class="mb-3">
                <label for="adminPassword" class="form-label">Password</label>
                <div class="input-group">
                    <input id="adminPassword"
                           type="password"
                           name="password"
                           class="form-control"
                           required>

                    <button class="btn btn-outline-secondary password-toggle"
                            type="button"
                            id="togglePassword"
                            aria-label="Tampilkan password"
                            aria-pressed="false">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-login">
                Masuk
            </button>
        </form>

    </section>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const toggle = document.getElementById('togglePassword');
    const pwd = document.getElementById('adminPassword');

    if (toggle && pwd) {
        toggle.addEventListener('click', function () {
            const icon = this.querySelector('i');

            if (pwd.type === 'password') {
                pwd.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
                toggle.setAttribute('aria-label', 'Sembunyikan password');
                toggle.setAttribute('aria-pressed', 'true');
            } else {
                pwd.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
                toggle.setAttribute('aria-label', 'Tampilkan password');
                toggle.setAttribute('aria-pressed', 'false');
            }
        });
    }
});
</script>

</body>
</html>
