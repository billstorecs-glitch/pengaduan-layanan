<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title','BPMSPH')</title>

<link rel="stylesheet" href="{{ asset('css/layout.css') }}">
<link rel="stylesheet" href="{{ asset('css/bpmsph-theme.css') }}">
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}?v={{ filemtime(public_path('css/welcome.css')) }}">
<link rel="stylesheet" href="{{ asset('css/layanan.css') }}">
<link rel="stylesheet" href="{{ asset('css/kontak.css') }}">
<link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ filemtime(public_path('css/login.css')) }}">
<link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}">
<link rel="stylesheet" href="{{ asset('css/bpmsph-navigation.css') }}?v={{ filemtime(public_path('css/bpmsph-navigation.css')) }}">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="bpmsph-portal">

@include('layouts.bpmsph-navbar', [
    'themeName' => 'pengaduan',
    'serviceName' => 'Pengaduan Layanan',
    'navigationItems' => [
        ['label' => 'Beranda', 'url' => route('home'), 'icon' => 'bi bi-house-door', 'active' => false],
        ['label' => 'Pengaduan', 'url' => route('pengaduan.index'), 'icon' => 'bi bi-chat-left-text', 'active' => request()->routeIs('pengaduan.index')],
        ['label' => 'Login Admin', 'url' => route('login'), 'icon' => 'bi bi-box-arrow-in-right', 'action' => true, 'active' => request()->routeIs('login')],
    ],
])

<main class="main-content">
    @yield('content')
</main>

</body>

</html>