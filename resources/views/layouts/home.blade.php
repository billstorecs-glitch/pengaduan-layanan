<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'BPMSPH')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/bpmsph-theme.css') }}?v={{ filemtime(public_path('css/bpmsph-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/home.css') }}?v={{ filemtime(public_path('css/home.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}?v={{ filemtime(public_path('css/welcome.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/layanan.css') }}?v={{ filemtime(public_path('css/layanan.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/bpmsph-navigation.css') }}?v={{ filemtime(public_path('css/bpmsph-navigation.css')) }}">
</head>
<body class="bpmsph-home">

@include('layouts.bpmsph-navbar', [
    'themeName' => 'home',
'navigationItems' => [
    ['label' => 'Beranda', 'url' => route('home'), 'icon' => 'bi bi-house-door', 'active' => request()->routeIs('home')],
    ['label' => 'Pakta Integritas', 'url' => route('home') . '#layanan-pakta', 'icon' => 'bi bi-file-earmark-check', 'active' => false],
    ['label' => 'Pengaduan', 'url' => route('home') . '#layanan-pengaduan', 'icon' => 'bi bi-chat-left-text', 'active' => false],
    ['label' => 'Layanan Lainnya', 'url' => route('layanan'), 'icon' => 'bi bi-grid', 'active' => request()->routeIs('layanan')],
    ['label' => 'Kontak', 'url' => route('kontak'), 'icon' => 'bi bi-envelope', 'active' => request()->routeIs('kontak')],
],
])

    <main>
        @yield('content')
    </main>

    <footer class="home-footer">
        <div class="footer-identity">
            <strong>{{ $websiteContents['footer_name'] ?? 'BPMSPH' }}</strong>
            <p>{{ $websiteContents['footer_description'] ?? 'Balai Pengujian Mutu dan Sertifikasi Produk Hewan' }}</p>
        </div>

        <address class="footer-contact">
            {{ $websiteContents['contact_address'] ?? '' }}
            <a href="tel:{{ preg_replace('/[^0-9+]/', '', $websiteContents['contact_phone'] ?? '') }}">
                {{ $websiteContents['contact_phone'] ?? '' }}
            </a>
            <a href="mailto:{{ $websiteContents['contact_email'] ?? '' }}">
                {{ $websiteContents['contact_email'] ?? '' }}
            </a>
        </address>

        <span class="footer-copyright">
            © {{ date('Y') }} {{ $websiteContents['footer_name'] ?? 'BPMSPH' }}.
            {{ $websiteContents['footer_copyright'] ?? 'Seluruh hak cipta dilindungi.' }}
        </span>
    </footer>

</body>
</html>