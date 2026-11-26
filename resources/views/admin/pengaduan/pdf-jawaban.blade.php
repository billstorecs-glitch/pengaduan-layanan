
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<title>Form Pengaduan dan Jawaban</title>

<style>
@page {
    margin: 35px 40px;
}

body {
    font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
    font-size: 12px;
    color: #000;
}

table {
    width: 100%;
    border-collapse: collapse;
}

td {
    vertical-align: top;
    padding: 5px;
}

.logo {
    width: 75px;
}

.header {
    text-align: center;
    line-height: 1.4;
}

.header h3,
.header h4,
.header p {
    margin: 0;
}

.garis {
    border-top: 3px solid #000;
    margin-top: 8px;
    margin-bottom: 2px;
}

.garis2 {
    border-top: 1px solid #000;
    margin-bottom: 20px;
}

.judul {
    text-align: center;
    font-weight: bold;
    font-size: 18px;
    margin-bottom: 20px;
}

.label {
    width: 150px;
    font-weight: bold;
}

.colon {
    width: 15px;
}

.kan-wrap {
    text-align: right;
}

.kan-labels {
    font-size: 10px;
    font-weight: bold;
    margin-top: 4px;
    line-height: 1.4;
}

.fmi-label {
    text-align: right;
    font-weight: bold;
    font-size: 12px;
    margin-bottom: 15px;
}

.jawaban-section {
    margin-top: 30px;
    page-break-inside: avoid;
}

.jawaban-title {
    font-size: 14px;
    font-weight: bold;
    border-bottom: 1px solid #000;
    padding-bottom: 7px;
    margin-bottom: 12px;
}

.jawaban-content {
    border: 1px solid #000;
    padding: 12px;
    min-height: 70px;
    line-height: 1.6;
    text-align: justify;
}

.tanggal-jawab {
    text-align: right;
    margin-top: 20px;
}
</style>
</head>

<body>

{{-- KOP SURAT --}}
<table>
<tr>

<td width="90">
    <img src="{{ public_path('img/logo-kementan.png') }}" class="logo">
</td>

<td class="header">
    <h3>KEMENTERIAN PERTANIAN</h3>
    <h4>DIREKTORAT JENDERAL PETERNAKAN DAN KESEHATAN HEWAN</h4>
    <h4>DIREKTORAT KESEHATAN MASYARAKAT VETERINER</h4>
    <h4>BALAI PENGUJIAN MUTU DAN SERTIFIKASI PRODUK HEWAN</h4>
    <p>Jl. Pemuda No.29A Bogor 16161</p>
    <p>Telp (0251) 8377111 Fax (0251) 8353712 Email : bpmsph@pertanian.go.id</p>
</td>

<td width="110" class="kan-wrap">
    <img src="{{ public_path('img/logo-kan.png') }}" class="logo">
    <div class="kan-labels">
        LP-315-IDN<br>
        PUP-013-IDN
    </div>
</td>

</tr>
</table>

<div class="garis"></div>
<div class="garis2"></div>

<div class="fmi-label">F-MI 02</div>

<div class="judul">
    FORM PENGADUAN LAYANAN
</div>

{{-- DATA PENGADUAN --}}
<table>

<tr>
    <td class="label">Nama</td>
    <td class="colon">:</td>
    <td>{{ $pengaduan->nama }}</td>
</tr>

<tr>
    <td class="label">Jabatan</td>
    <td class="colon">:</td>
    <td>{{ $pengaduan->jabatan }}</td>
</tr>

<tr>
    <td class="label">Instansi</td>
    <td class="colon">:</td>
    <td>{{ $pengaduan->instansi }}</td>
</tr>

<tr>
    <td class="label">Email</td>
    <td class="colon">:</td>
    <td>{{ $pengaduan->email }}</td>
</tr>

<tr>
    <td class="label">Alamat</td>
    <td class="colon">:</td>
    <td>{{ $pengaduan->alamat }}</td>
</tr>

<tr>
    <td class="label">Kategori</td>
    <td class="colon">:</td>
    <td>{{ $pengaduan->kategori }}</td>
</tr>

<tr>
    <td class="label">Isi Saran</td>
    <td class="colon">:</td>
    <td>{{ $pengaduan->saran }}</td>
</tr>

<tr>
    <td class="label">Isi Kritik</td>
    <td class="colon">:</td>
    <td>{{ $pengaduan->kritik }}</td>
</tr>

</table>

{{-- JAWABAN KEPALA BAGIAN --}}
<div class="jawaban-section">

    <div class="jawaban-title">
        JAWABAN PENGADUAN
    </div>

    <div class="jawaban-content">
        {!! nl2br(e($pengaduan->jawaban ?? 'Belum ada jawaban.')) !!}
    </div>

    <div class="tanggal-jawab">
        Bogor,
        {{ $pengaduan->dijawab_at
            ? \Carbon\Carbon::parse($pengaduan->dijawab_at)->translatedFormat('d F Y')
            : '-' }}
    </div>

</div>

{{-- TANDA TANGAN PELAPOR --}}
<div style="margin-top: 30px; text-align: right;">

    Tanda Tangan Pelapor

    <br><br>

    @if($pengaduan->signature)
        <img
            src="{{ $pengaduan->signature }}"
            style="width:170px;height:auto;">
    @endif

    <br>
    {{ $pengaduan->nama }}

</div>

</body>
</html>
