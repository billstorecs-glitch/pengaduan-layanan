@extends('layouts.home')

@section('title', 'Kontak | BPMSPH')

@section('content')

<div class="portal-contact-page">
    <header class="portal-contact-heading">
        <span class="home-eyebrow">INFORMASI RESMI</span>
        <h1>Kontak BPMSPH</h1>
        <p>Informasi kontak Balai Pengujian Mutu dan Sertifikasi Produk Hewan.</p>
    </header>

    <div class="portal-contact-list">
        <section class="portal-contact-item">
            <span class="portal-contact-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
            <div>
                <h2>Alamat</h2>
                <address>
                    Balai Pengujian Mutu dan Sertifikasi Produk Hewan<br>
                    Jl. Pemuda No. 29A, Tanah Sareal, Kota Bogor,<br>
                    Jawa Barat 16161
                </address>
            </div>
        </section>

        <section class="portal-contact-item">
            <span class="portal-contact-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
            <div>
                <h2>Telepon</h2>
                <a href="tel:+622518338902">(0251) 8338902</a>
            </div>
        </section>

        <section class="portal-contact-item">
            <span class="portal-contact-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
            <div>
                <h2>Email</h2>
                <a href="mailto:bpmsph@pertanian.go.id">bpmsph@pertanian.go.id</a>
            </div>
        </section>
    </div>

    <p class="portal-contact-note">
        Untuk informasi layanan, silakan kunjungi halaman
        <a href="{{ route('layanan') }}">Layanan Lainnya</a>.
    </p>
</div>

@endsection