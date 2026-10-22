@extends('layouts.app')

@section('title','Beranda')

@section('content')

<section class="hero">

    <h1>
        SELAMAT DATANG DI<br>
        SISTEM PENGADUAN LAYANAN
    </h1>

    <p class="subtitle">
        Balai Pengujian Mutu dan Sertifikasi Produk Hewan
    </p>

    <a href="{{ route('pengaduan.index') }}" class="btn-hero">

        <i class="bi bi-file-earmark-text"></i>

        Buat Pengaduan

    </a>

</section>


<div class="stats-wrap">

    <div class="stat">

        <div class="num">

            {{ $total ?? 0 }}

        </div>

        <div class="label">

            Total Pengaduan

        </div>

    </div>

        <div class="stat">
        <div class="num">
            {{ $baru ?? 0 }}
        </div>
        <div class="label">
            Menunggu Diproses
        </div>
        </div>


    <div class="stat">

        <div class="num">

            {{ $diproses ?? 0 }}

        </div>

        <div class="label">

            Sedang Diproses

        </div>

    </div>

    <div class="stat">

        <div class="num">

            {{ $selesai ?? 0 }}

        </div>

        <div class="label">

            Pengaduan Selesai

        </div>

    </div>

</div>


<section class="section">

    <h2 class="section-title">

        Cara Mengajukan Pengaduan

    </h2>

    <p class="section-desc">

        Ikuti langkah berikut untuk menyampaikan pengaduan layanan.

    </p>

    <div class="steps">

        <div class="step-card">

            <div class="step-num">1</div>

            <h3>Isi Formulir</h3>

            <p>
                Lengkapi seluruh data pelapor dengan benar.
            </p>

        </div>

        <div class="step-card">

            <div class="step-num">2</div>

            <h3>Jelaskan Pengaduan</h3>

            <p>
                Tuliskan kronologi secara lengkap.
            </p>

        </div>

        <div class="step-card">

            <div class="step-num">3</div>

            <h3>Verifikasi</h3>

            <p>
                Tim BPMSPH akan melakukan verifikasi laporan.
            </p>

        </div>

        <div class="step-card">

            <div class="step-num">4</div>

            <h3>Selesai</h3>

            <p>
                Pengaduan akan ditindaklanjuti sesuai prosedur.
            </p>

        </div>

    </div>

</section>


<section class="section about-section">

    <h2 class="section-title">

        Tentang Sistem

    </h2>

    <p>

        Sistem Pengaduan Layanan BPMSPH merupakan media resmi bagi
        masyarakat untuk menyampaikan kritik, saran, maupun
        pengaduan terhadap pelayanan yang diberikan.

    </p>

</section>

@endsection