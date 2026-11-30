@extends('layouts.home')

@section('title', 'Layanan Lainnya | BPMSPH')

@section('content')

<div class="layanan-page portal-services-page">

    <div class="page-header">
        <span class="home-eyebrow">PORTAL LAYANAN</span>
        <h1>Layanan BPMSPH</h1>
        <p>Akses layanan publik BPMSPH dan kanal layanan resmi yang tersedia.</p>
    </div>

    <div class="services-grid">

    <!-- WBS -->
    <a href="https://wbs.pertanian.go.id/"
       target="_blank"
       class="service-card">

        <div class="service-image">
            <img src="{{ asset('img/logo kementrian pertanian.jpeg') }}" alt="WBS">
        </div>

        <div class="service-info">
            <h4>Whistleblower's System</h4>
            <p>Kementerian Pertanian RI</p>
        </div>

    </a>

    <!-- DUMAS -->
    <a href="https://wa.me/6281112122023"
       target="_blank"
       class="service-card">

        <div class="service-image">
            <img src="{{ asset('img/logo si intan.jpeg') }}" alt="DUMAS">
        </div>

        <div class="service-info">
            <h4>DUMAS ITJENTAN</h4>
            <p>SIINTAN</p>
        </div>

    </a>

    <!-- KALDU EMAS -->
    <a href="https://dumas.pertanian.go.id/"
       target="_blank"
       class="service-card">

        <div class="service-image">
            <img src="{{ asset('img/logo kaldu emas.jpeg') }}" alt="Kaldu">
        </div>

        <div class="service-info">
            <h4>KALDU EMAS</h4>
            <p>Kanal Pengaduan Elektronik</p>
        </div>

    </a>

    <!-- SP4N LAPOR -->
    <a href="https://www.lapor.go.id/"
       target="_blank"
       class="service-card">

        <div class="service-image">
            <img src="{{ asset('img/logo span lapor.jpeg') }}" alt="SP4N">
        </div>

        <div class="service-info">
            <h4>SP4N LAPOR!</h4>
            <p>Layanan Aspirasi Online</p>
        </div>

    </a>

    <!-- SIGAP -->
    <a href="https://sigap-upg.pertanian.go.id/"
       target="_blank"
       class="service-card">

        <div class="service-image">
            <img src="{{ asset('img/logo sigap upg.jpeg') }}" alt="SIGAP">
        </div>

        <div class="service-info">
            <h4>siGAP UPG</h4>
            <p>Unit Pengendalian Gratifikasi</p>
        </div>

    </a>

    <!-- HALLO -->
    <a href="https://wa.me/6281382287646"
       target="_blank"
       class="service-card">

        <div class="service-image">
            <img src="{{ asset('img/logo simin.jpeg') }}" alt="Hallo BPMSPH">
        </div>

        <div class="service-info">
            <h4>Hallo BPMSPH</h4>
            <p>Konsultasi & Pengaduan</p>
        </div>

    </a>

    <!-- SPG -->
    <a href="https://form.jotform.com/212288407937060"
       target="_blank"
       class="service-card">

        <div class="service-image">
            <img src="{{ asset('img/logo spg.jpeg') }}" alt="SPG">
        </div>

        <div class="service-info">
            <h4>Lapor SPG!</h4>
            <p>Penolakan Suap & Pungli</p>
        </div>

    </a>

    <!-- K3 -->
    <a href="https://docs.google.com/document/d/1btODQp8yFu-Z_XMPkGhrpju69Ja-jA4V/edit?pli=1"
       target="_blank"
       class="service-card">

        <div class="service-image">
            <img src="{{ asset('img/logo k3.jpeg') }}" alt="K3">
        </div>

        <div class="service-info">
            <h4>Lapor K3</h4>
            <p>Kecelakaan Kerja BPMSPH</p>
        </div>

    </a>

</div>

</div>

@endsection