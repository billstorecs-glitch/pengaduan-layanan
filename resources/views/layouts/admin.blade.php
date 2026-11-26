<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Admin BPMSPH')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/layout.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">

</head>

<body>

<div class="sidebar" id="sidebar">

    <div class="sidebar-header">

        <img src="{{ asset('img/logo-bpmsph.jpeg') }}"
             class="logo-img"
             alt="Logo">

        <div class="logo-text">

            <h3>BPMSPH</h3>

            <p>Admin Pengaduan</p>

        </div>

    </div>

    <ul class="sidebar-menu">

        <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">

            <a href="{{ route('admin.dashboard') }}">

                <i class="bi bi-grid-fill"></i>

                <span>Dashboard</span>

            </a>

        </li>

<li class="{{ request()->routeIs('admin.pengaduan*') ? 'active' : '' }}">

    <a href="{{ route('admin.pengaduan.index') }}">

        <i class="bi bi-file-earmark-text-fill"></i>

        <span>Data Pengaduan</span>

    </a>

</li>

@if(auth()->user()->role === 'admin')
<li class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
    <a href="{{ route('admin.users.index') }}">
        <i class="bi bi-people-fill"></i>
        <span>Kelola Akun</span>
    </a>
</li>
@endif

</ul>

<li class="logout-item">

<form action="{{ route('logout') }}" method="POST">

    @csrf

    <button class="logout-btn">

        <i class="bi bi-box-arrow-right"></i>

        <span>Logout</span>

    </button>

</form>

</li>

</div>

<button type="button"
        class="sidebar-backdrop"
        id="sidebarBackdrop"
        aria-label="Tutup menu"></button>

<div class="main-content" id="mainContent">

    <div class="topbar">

        <button type="button" id="hamburger">

            <i class="bi bi-list"></i>

        </button>

    </div>

    @yield('content')

</div>


<script>
document.addEventListener('DOMContentLoaded', function () {

    const sidebar = document.getElementById('sidebar');
    const main = document.getElementById('mainContent');
    const hamburger = document.getElementById('hamburger');
    const backdrop = document.getElementById('sidebarBackdrop');
    const overlayBreakpoint = window.matchMedia('(max-width: 1100px)');

    function closeOverlaySidebar() {
        sidebar.classList.remove('show');
        backdrop.classList.remove('show');
        hamburger.setAttribute('aria-expanded', 'false');
    }

    hamburger.setAttribute('aria-controls', 'sidebar');
    hamburger.setAttribute('aria-expanded', 'false');

    hamburger.addEventListener('click', function () {
        if (overlayBreakpoint.matches) {
            const isOpen = sidebar.classList.toggle('show');
            backdrop.classList.toggle('show', isOpen);
            hamburger.setAttribute('aria-expanded', String(isOpen));
        } else {
            const isClosed = sidebar.classList.toggle('close');
            main.classList.toggle('full', isClosed);
            hamburger.setAttribute('aria-expanded', String(!isClosed));
        }
    });

    backdrop.addEventListener('click', closeOverlaySidebar);

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && overlayBreakpoint.matches) {
            closeOverlaySidebar();
        }
    });

    overlayBreakpoint.addEventListener('change', function () {
        sidebar.classList.remove('close', 'show');
        main.classList.remove('full');
        backdrop.classList.remove('show');
        hamburger.setAttribute('aria-expanded', 'false');
    });

    if (overlayBreakpoint.matches) {
        sidebar.classList.remove('close');
        main.classList.remove('full');
    }

});
</script>

@stack('scripts')

</body>
</html>