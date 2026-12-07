<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title','Admin BPMSPH')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/layout.css') }}?v={{ filemtime(public_path('css/layout.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}?v={{ filemtime(public_path('css/admin/dashboard.css')) }}">
@stack('styles')
</head>

<body>

<div class="sidebar" id="sidebar">

    <div class="sidebar-header">

        <img src="{{ asset('img/logo-bpmsph.jpeg') }}"
             class="logo-img"
             alt="Logo">

        <div class="logo-text">

            <h3>BPMSPH</h3>

        <p>
    @if(auth()->user()->isSuperAdmin())
        Super Admin
    @elseif(auth()->user()->role === 'admin_pengaduan')
    Admin Pengaduan
    @elseif(auth()->user()->role === 'admin_pakta')
        Admin Pakta Integritas
@elseif(auth()->user()->role === 'kepala')
    {{ \Illuminate\Support\Str::title(auth()->user()->username) }}
        Admin
    @endif
</p>


        </div>

        <button type="button" class="sidebar-close-toggle" aria-label="Tutup menu">
            <i class="bi bi-x-lg"></i>
        </button>

    </div>

   <ul class="sidebar-menu">

{{-- Dashboard utama --}}
@if(auth()->user()->isSuperAdmin() || auth()->user()->isPengaduanAdmin() || auth()->user()->role === 'kepala')
    <li class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <a href="{{ route('admin.dashboard') }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>
    </li>
@endif

{{-- Data Pengaduan --}}
@if(auth()->user()->isPengaduanAdmin() || auth()->user()->role === 'kepala')
    <li class="{{ request()->routeIs('admin.pengaduan*') ? 'active' : '' }}">
        <a href="{{ route('admin.pengaduan.index') }}">
            <i class="bi bi-file-earmark-text-fill"></i>
            <span>Data Pengaduan</span>
        </a>
    </li>
@endif

{{-- Dashboard khusus Admin Pakta --}}
@if(auth()->user()->role === 'admin_pakta')
    <li class="{{ request()->routeIs('pakta.admin.dashboard') ? 'active' : '' }}">
        <a href="{{ route('pakta.admin.dashboard') }}">
            <i class="bi bi-grid-fill"></i>
            <span>Dashboard</span>
        </a>
    </li>
@endif

    {{-- Pengisi Pakta: Super Admin dan Admin Pakta --}}
    @if(auth()->user()->isSuperAdmin() || auth()->user()->role === 'admin_pakta')
    <li class="{{ request()->routeIs('pakta.admin.pengisi-pakta', 'pakta.admin.pakta.penilaian') ? 'active' : '' }}">
        <a href="{{ route('pakta.admin.pengisi-pakta') }}">
            <i class="bi bi-file-earmark-check"></i>
            <span>Pengisi Pakta</span>
        </a>
    </li>
    @endif

    {{-- Kelola Akun: Super Admin --}}
    @if(auth()->user()->isSuperAdmin())
    <li class="{{ request()->routeIs('admin.users*') ? 'active' : '' }}">
        <a href="{{ route('admin.users.index') }}">
            <i class="bi bi-people-fill"></i>
            <span>Kelola Akun</span>
        </a>
    </li>
    <li class="{{ request()->routeIs('admin.form-options.*') ? 'active' : '' }}">
        <a href="{{ route('admin.form-options.index') }}">
            <i class="bi bi-list-check"></i>
            <span>Data Kategori dan Kepentingan</span>
        </a>
    </li>
    <li class="{{ request()->routeIs('admin.website.*') ? 'active' : '' }}">
        <a href="{{ route('admin.website.contents.index') }}">
            <i class="bi bi-globe"></i>
            <span>Kelola Website</span>
        </a>
    </li>
    @endif
    {{-- Menu Admin Pengaduan --}}
@if(auth()->user()->role === 'admin_pengaduan')
    <li class="{{ request()->routeIs('admin.form-options.*') ? 'active' : '' }}">
        <a href="{{ route('admin.form-options.index') }}">
            <i class="bi bi-list-check"></i>
            <span>Kelola Kategori Pengaduan</span>
        </a>
    </li>
@endif

{{-- Menu Admin Pakta --}}
@if(auth()->user()->role === 'admin_pakta')
    <li class="{{ request()->routeIs('admin.form-options.*') ? 'active' : '' }}">
        <a href="{{ route('admin.form-options.index') }}">
            <i class="bi bi-list-check"></i>
            <span>Kelola Kepentingan Pakta</span>
        </a>
    </li>
@endif

</ul>

<div class="logout-item">
<a href="{{ auth()->user()->role === 'admin_pakta' ? route('pakta.admin.logout.confirm') : route('logout.confirm') }}"
   @class(['logout-btn', 'active' => request()->routeIs('logout.confirm', 'pakta.admin.logout.confirm')])>
        <i class="bi bi-box-arrow-right"></i>

        <span>Logout</span>

</a>

</div>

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
    const closeToggle = document.querySelector('.sidebar-close-toggle');

    const isMobile = window.matchMedia('(max-width: 1100px)');

    if (!sidebar || !main || !hamburger || !backdrop) return;

    function setIcon(isOpen) {
        const icon = hamburger.querySelector('i');

        if (icon) {
            icon.className = isOpen ? 'bi bi-x-lg' : 'bi bi-list';
        }

        hamburger.setAttribute('aria-expanded', String(isOpen));
        hamburger.setAttribute(
            'aria-label',
            isOpen ? 'Tutup menu' : 'Buka menu'
        );
    }

    function openSidebar() {
        sidebar.classList.add('show');
        backdrop.classList.add('show');
        setIcon(true);
    }

    function closeSidebar() {
        sidebar.classList.remove('show');
        backdrop.classList.remove('show');
        setIcon(false);
    }

    function toggleSidebar() {
        if (!isMobile.matches) return;

        const isOpen = sidebar.classList.contains('show');

        if (isOpen) {
            closeSidebar();
        } else {
            openSidebar();
        }
    }

    hamburger.setAttribute('aria-controls', 'sidebar');

    hamburger.addEventListener('click', toggleSidebar);

    backdrop.addEventListener('click', closeSidebar);

    if (closeToggle) {
        closeToggle.addEventListener('click', closeSidebar);
    }

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape' && isMobile.matches) {
            closeSidebar();
        }
    });

    function updateLayout() {
        closeSidebar();

        if (isMobile.matches) {
            sidebar.classList.remove('close');
            main.classList.remove('full');
        } else {
            sidebar.classList.remove('show', 'close');
            main.classList.remove('full');
        }
    }

    isMobile.addEventListener('change', updateLayout);

    updateLayout();
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>