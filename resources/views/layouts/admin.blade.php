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

<div class="main-content" id="mainContent">

    <div class="topbar">

        <button id="hamburger">

            <i class="bi bi-list"></i>

        </button>

    </div>

    @yield('content')

</div>

<script>

const sidebar = document.getElementById('sidebar');

const main = document.getElementById('mainContent');

document.getElementById('hamburger').onclick = () => {

    sidebar.classList.toggle('close');

    main.classList.toggle('full');

};

</script>

@stack('scripts')

</body>
</html>