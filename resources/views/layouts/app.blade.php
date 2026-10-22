<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title','BPMSPH')</title>

<link rel="stylesheet" href="{{ asset('css/layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
<link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
<link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
<link rel="stylesheet" href="{{ asset('css/login.css') }}">
<link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body>

<div class="sidebar" id="sidebar">

    <div class="sidebar-header">

        <img src="{{ asset('img/logo-bpmsph.jpeg') }}"
             class="logo-img">

        <div class="logo-text">

            <h5>BPMSPH</h5>

            <span>Pengaduan Layanan</span>

        </div>

    </div>

    <ul class="sidebar-menu">

        <li class="{{ request()->routeIs('home') ? 'active' : '' }}">

            <a href="{{ route('home') }}">

                <i class="bi bi-house-door-fill"></i>

                <span>Beranda</span>

            </a>

        </li>

        <li class="{{ request()->routeIs('layanan') ? 'active' : '' }}">

            <a href="{{ route('layanan') }}">

                <i class="bi bi-grid-fill"></i>

                <span>Layanan</span>

            </a>

        </li>

        <li class="{{ request()->routeIs('pengaduan.index') ? 'active' : '' }}">

            <a href="{{ route('pengaduan.index') }}">

                <i class="bi bi-chat-left-text-fill"></i>

                <span>Pengaduan</span>

            </a>

        </li>

        <li class="{{ request()->routeIs('kontak') ? 'active' : '' }}">

            <a href="{{ route('kontak') }}">

                <i class="bi bi-telephone-fill"></i>

                <span>Kontak</span>

            </a>

        </li>

        <li class="{{ request()->routeIs('login') ? 'active' : '' }}">

            <a href="{{ route('login') }}">

                <i class="bi bi-box-arrow-in-right"></i>

                <span>Login</span>

            </a>

        </li>

    </ul>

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

const sidebar=document.getElementById("sidebar");

const main=document.getElementById("mainContent");

const hamburger=document.getElementById("hamburger");

hamburger.addEventListener("click",()=>{

    sidebar.classList.toggle("close");

    main.classList.toggle("full");

});

</script>

</body>

</html>