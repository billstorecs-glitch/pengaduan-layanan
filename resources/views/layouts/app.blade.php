<!DOCTYPE html>
<html lang="id">
<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>@yield('title','BPMSPH')</title>

<link rel="stylesheet" href="{{ asset('css/layout.css') }}?v={{ filemtime(public_path('css/layout.css')) }}">
<link rel="stylesheet" href="{{ asset('css/bpmsph-theme.css') }}?v={{ filemtime(public_path('css/bpmsph-theme.css')) }}">
<link rel="stylesheet" href="{{ asset('css/welcome.css') }}?v={{ filemtime(public_path('css/welcome.css')) }}">
<link rel="stylesheet" href="{{ asset('css/layanan.css') }}?v={{ filemtime(public_path('css/layanan.css')) }}">
<link rel="stylesheet" href="{{ asset('css/kontak.css') }}?v={{ filemtime(public_path('css/kontak.css')) }}">
<link rel="stylesheet" href="{{ asset('css/login.css') }}?v={{ filemtime(public_path('css/login.css')) }}">
<link rel="stylesheet" href="{{ asset('css/pengaduan.css') }}?v={{ filemtime(public_path('css/pengaduan.css')) }}">
<link rel="stylesheet" href="{{ asset('css/searchable-select.css') }}?v={{ filemtime(public_path('css/searchable-select.css')) }}">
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
        ...(!request()->routeIs('login')
            ? [['label' => 'Pengaduan', 'url' => route('pengaduan.index'), 'icon' => 'bi bi-chat-left-text', 'active' => request()->routeIs('pengaduan.index')]]
            : []),
        ...(request()->routeIs('login')
            ? [['label' => 'Login Admin', 'url' => route('login'), 'icon' => 'bi bi-box-arrow-in-right', 'action' => true, 'active' => true]]
            : []),
    ],
])

<main class="main-content">
    @yield('content')
</main>

<script src="{{ asset('js/searchable-select.js') }}?v={{ filemtime(public_path('js/searchable-select.js')) }}" defer></script>

</body>

</html>