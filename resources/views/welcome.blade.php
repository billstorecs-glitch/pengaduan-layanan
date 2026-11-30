@extends('layouts.home')

@section('title', 'Beranda | BPMSPH')

@section('content')

<div class="home-page">

    {{-- HERO --}}
    <section class="home-hero">
        <div class="hero-content">

            <h1>
                Selamat Datang di
                <span>BPMSPH</span>
            </h1>

            <p>
                Kami berkomitmen menjaga mutu dan keamanan produk hewan
                melalui layanan pengujian dan sertifikasi yang profesional.
                Temukan informasi layanan publik BPMSPH di sini.
            </p>

            <div class="hero-actions">
                <a href="#layanan" class="home-btn-primary">
                    Kenali Layanan
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>

        <div class="home-hero-photo">
            @if (file_exists(public_path('img/home-hero.jpg')))
                <img src="{{ asset('img/home-hero.jpg') }}" alt="Gedung BPMSPH">
            @else
                <div class="home-hero-photo-placeholder" role="img" aria-label="Tempat foto BPMSPH"></div>
            @endif
        </div>
    </section>

    {{-- PENJELASAN LAYANAN --}}
    <section class="home-explanation" id="layanan">
        <div class="home-section-heading">
            <span class="home-eyebrow">LAYANAN PUBLIK</span>
            <h2>Mengenal Layanan Kami</h2>
            <p>Layanan yang mendukung pelayanan publik yang terbuka dan berintegritas.</p>
        </div>

        <div class="explanation-grid">
            <article class="explanation-item explanation-item--pengaduan">
                <div class="explanation-item-heading">
                    <span class="explanation-item-icon" aria-hidden="true">
                        <i class="bi bi-chat-left-text"></i>
                    </span>
                    <h3>Pengaduan Layanan</h3>
                </div>
                <p>
                    Pengaduan Layanan merupakan sarana bagi masyarakat
                    untuk menyampaikan kritik, saran, maupun keluhan
                    terkait pelayanan BPMSPH. Setiap pengaduan menjadi
                    bahan evaluasi untuk meningkatkan kualitas pelayanan publik.
                </p>
                <a class="explanation-item-cta" href="{{ route('pengaduan.index') }}">
                    Sampaikan Pengaduan
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </article>

            <article class="explanation-item explanation-item--pakta">
                <div class="explanation-item-heading">
                    <span class="explanation-item-icon" aria-hidden="true">
                        <i class="bi bi-file-earmark-check"></i>
                    </span>
                    <h3>Pakta Integritas</h3>
                </div>
                <p>
                    Pakta Integritas merupakan komitmen untuk menjunjung
                    tinggi integritas, kejujuran, tanggung jawab, dan
                    transparansi dalam pelaksanaan tugas serta penyelenggaraan
                    pelayanan di lingkungan BPMSPH.
                </p>
                <a class="explanation-item-cta" href="{{ route('pakta.form') }}">
                    Akses Pakta Integritas
                    <i class="bi bi-arrow-right" aria-hidden="true"></i>
                </a>
            </article>
        </div>
    </section>

    {{-- TENTANG --}}
    <section class="home-about">
        <div class="about-content">
            <span class="home-eyebrow">TENTANG KAMI</span>
            <h2>Balai Pengujian Mutu dan Sertifikasi Produk Hewan</h2>
            <p>
                BPMSPH merupakan Unit Pelaksana Teknis di bawah Direktorat
                Jenderal Peternakan dan Kesehatan Hewan, Kementerian Pertanian.
                BPMSPH melaksanakan pengujian dan sertifikasi untuk mendukung
                mutu serta keamanan produk hewan.
            </p>
        </div>
    </section>

</div>

@endsection
