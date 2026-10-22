@extends('layouts.app')

@section('title', 'Kontak')

@section('content')

<div class="kontak-page">

    <div class="page-header">

        <h1>Hubungi Kami</h1>

        <p>
            Jika Anda memiliki pertanyaan atau membutuhkan informasi,
            silakan hubungi BPMSPH melalui kontak berikut.
        </p>

    </div>

    <div class="kontak-grid">

        <div class="kontak-info">

            <div class="info-item">

                <i class="bi bi-geo-alt-fill"></i>

                <div>

                    <h5>Alamat</h5>

                    <p>
                        Balai Pengujian Mutu dan Sertifikasi Produk Hewan
                        <br>
                        Jl. Pemuda No. 29A,
                        Tanah Sareal,
                        Kota Bogor,
                        Jawa Barat 16161
                    </p>

                </div>

            </div>

            <div class="info-item">

                <i class="bi bi-telephone-fill"></i>

                <div>

                    <h5>Telepon</h5>

                    <p>

                        (0251) 8338902

                    </p>

                </div>

            </div>

            <div class="info-item">

                <i class="bi bi-envelope-fill"></i>

                <div>

                    <h5>Email</h5>

                    <p>

                        bpmsph@pertanian.go.id

                    </p>

                </div>

            </div>

            <div class="info-item">

                <i class="bi bi-clock-fill"></i>

                <div>

                    <h5>Jam Operasional</h5>

                    <p>

                        Senin - Jumat
                        <br>
                        08.00 - 16.00 WIB

                    </p>

                </div>

            </div>

        </div>

        <div class="map-card">

            <iframe
                src="https://www.google.com/maps?q=Balai+Pengujian+Mutu+dan+Sertifikasi+Produk+Hewan+Bogor&output=embed"
                loading="lazy"
                allowfullscreen>
            </iframe>

        </div>

    </div>

</div>

@endsection