@extends('layouts.home')

@section('title', 'Kontak | BPMSPH')

@section('content')

<div class="portal-contact-page">
    <header class="portal-contact-heading">
        <span class="home-eyebrow">INFORMASI RESMI</span>
        <h1>{{ $websiteContents['contact_title'] ?? 'Kontak BPMSPH' }}</h1>
        <p>{{ $websiteContents['contact_description'] ?? 'Informasi kontak Balai Pengujian Mutu dan Sertifikasi Produk Hewan.' }}</p>
    </header>

    <div class="portal-contact-list">
        <section class="portal-contact-item">
            <span class="portal-contact-icon" aria-hidden="true"><i class="bi bi-geo-alt"></i></span>
            <div>
                <h2>Alamat</h2>
                <address>
                    {!! nl2br(e($websiteContents['contact_address'] ?? '')) !!}
                </address>
            </div>
        </section>

        <section class="portal-contact-item">
            <span class="portal-contact-icon" aria-hidden="true"><i class="bi bi-telephone"></i></span>
            <div>
                <h2>Telepon</h2>
                <a href="tel:{{ preg_replace('/[^0-9+]/', '', $websiteContents['contact_phone'] ?? '') }}">{{ $websiteContents['contact_phone'] ?? '' }}</a>
            </div>
        </section>

        <section class="portal-contact-item">
            <span class="portal-contact-icon" aria-hidden="true"><i class="bi bi-envelope"></i></span>
            <div>
                <h2>Email</h2>
                <a href="mailto:{{ $websiteContents['contact_email'] ?? '' }}">{{ $websiteContents['contact_email'] ?? '' }}</a>
            </div>
        </section>
    </div>

    <p class="portal-contact-note">
        Untuk informasi layanan, silakan kunjungi halaman
        <a href="{{ route('layanan') }}">Layanan Lainnya</a>.
    </p>
</div>

@endsection