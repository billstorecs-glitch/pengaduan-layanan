@extends('layouts.app')

@section('title','Pengaduan Layanan')

@section('content')

<div class="proof-page dashboard-page">

@if(session('success'))

<div class="success-alert-wrapper">
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
</div>

@endif

<div class="paper-container">
<div class="paper dashboard-paper">

<div class="kop">

    <img src="{{ asset('img/logo-kementan.png') }}" alt="logo">

    <div class="kop-text">

        <h5>KEMENTERIAN PERTANIAN</h5>

        <h6>DIREKTORAT JENDERAL PETERNAKAN DAN KESEHATAN HEWAN</h6>

        <h6>DIREKTORAT KESEHATAN MASYARAKAT VETERINER</h6>

        <h6>BALAI PENGUJIAN MUTU DAN SERTIFIKASI PRODUK HEWAN</h6>

        <p>Jl. Pemuda No.29A Bogor 16161</p>

        <p>
            Telp (0251) 8377111
            Fax (0251) 8353712
            Email : bpmsph@pertanian.go.id
        </p>

    </div>

    <div class="kan-logo-block">

        <img src="{{ asset('img/logo-kan.png') }}" alt="logo">

        <div class="kan-labels">

            <p>LP-315-IDN</p>

            <p>PUP-013-IDN</p>

        </div>

    </div>

</div>

<hr class="garis1">
<hr class="garis2">

<div class="fmi-label">

    F-MI 02

</div>

<h4 class="judul">

    FORM PENGADUAN LAYANAN

</h4>

<form id="pengaduan-form"
      action="{{ route('pengaduan.store') }}"
      method="POST"
      enctype="multipart/form-data">

@csrf

<p class="mb-3">

    Mohon isi data di bawah ini dengan benar.

</p>

<div class="form-resmi">

    <div class="form-item">

        <label>Nama Lengkap</label>

        <span>:</span>

        <input
            type="text"
            name="nama"
            value="{{ old('nama') }}"
            required>

    </div>

    <div class="form-item">

        <label>Jabatan</label>

        <span>:</span>

        <input
            type="text"
            name="jabatan"
            value="{{ old('jabatan') }}"
            required>

    </div>

    <div class="form-item">

        <label>Instansi</label>

        <span>:</span>

        <input
            type="text"
            name="instansi"
            value="{{ old('instansi') }}"
            required>

    </div>

    <div class="form-item">

        <label>Email</label>

        <span>:</span>

        <input
            type="email"
            name="email"
            value="{{ old('email') }}"
            required>

    </div>

    <div class="form-item">

        <label>Kategori Pengaduan</label>

        <span>:</span>

<select
    class="kategori-select"
    name="kategori"
    id="kategoriSelect"
    required>

    <option value="">-- Pilih Kategori Pengaduan --</option>

    <option value="Pelayanan Pengujian Laboratorium" {{ old('kategori') == 'Pelayanan Pengujian Laboratorium' ? 'selected' : '' }}>
        Pelayanan Pengujian Laboratorium
    </option>

    <option value="Pelayanan Sertifikasi" {{ old('kategori') == 'Pelayanan Sertifikasi' ? 'selected' : '' }}>
        Pelayanan Sertifikasi
    </option>

    <option value="Penerimaan Sampel" {{ old('kategori') == 'Penerimaan Sampel' ? 'selected' : '' }}>
        Penerimaan Sampel
    </option>

    <option value="Hasil Pengujian" {{ old('kategori') == 'Hasil Pengujian' ? 'selected' : '' }}>
        Hasil Pengujian
    </option>

    <option value="Pembayaran/PNBP" {{ old('kategori') == 'Pembayaran/PNBP' ? 'selected' : '' }}>
        Pembayaran/PNBP
    </option>

    <option value="Website/Aplikasi" {{ old('kategori') == 'Website/Aplikasi' ? 'selected' : '' }}>
        Website/Aplikasi
    </option>

    <option value="Sarana dan Prasarana" {{ old('kategori') == 'Sarana dan Prasarana' ? 'selected' : '' }}>
        Sarana dan Prasarana
    </option>

    <option value="Pelayanan Petugas" {{ old('kategori') == 'Pelayanan Petugas' ? 'selected' : '' }}>
        Pelayanan Petugas
    </option>

    <option value="Keterlambatan Pelayanan" {{ old('kategori') == 'Keterlambatan Pelayanan' ? 'selected' : '' }}>
        Keterlambatan Pelayanan
    </option>

    <option value="Gratifikasi" {{ old('kategori') == 'Gratifikasi' ? 'selected' : '' }}>
        Gratifikasi
    </option>

    <option value="Pungutan Liar" {{ old('kategori') == 'Pungutan Liar' ? 'selected' : '' }}>
        Pungutan Liar
    </option>

    <option value="Suap/Korupsi" {{ old('kategori') == 'Suap/Korupsi' ? 'selected' : '' }}>
        Suap/Korupsi
    </option>

    <option value="Benturan Kepentingan" {{ old('kategori') == 'Benturan Kepentingan' ? 'selected' : '' }}>
        Benturan Kepentingan
    </option>

    <option value="Pelanggaran Etika Pegawai" {{ old('kategori') == 'Pelanggaran Etika Pegawai' ? 'selected' : '' }}>
        Pelanggaran Etika Pegawai
    </option>

    <option value="Perlindungan Data" {{ old('kategori') == 'Perlindungan Data' ? 'selected' : '' }}>
        Perlindungan Data
    </option>

    <option value="Whistleblowing" {{ old('kategori') == 'Whistleblowing' ? 'selected' : '' }}>
        Whistleblowing
    </option>

    <option value="Lainnya" {{ old('kategori') == 'Lainnya' ? 'selected' : '' }}>
        Lainnya
    </option>

</select>

    </div>

<div
    class="form-item"
    id="kategoriLainRow"
    style="display:none;">

        <label>Kategori Lainnya</label>

        <span>:</span>

<input
    type="text"
    id="kategoriLainInput"
    name="kategori_lainnya"
    value="{{ old('kategori_lainnya') }}"
    placeholder="Tuliskan kategori lainnya...">

    </div>

    <div class="form-item textarea">

        <label>Alamat</label>

        <span>:</span>

        <textarea
            name="alamat"
            rows="4"
            required>{{ old('alamat') }}</textarea>

    </div>
    <div class="form-item textarea">

        <label>Isi Kronologi</label>

        <span>:</span>

        <textarea
            name="kronologi"
            rows="6"
            required>{{ old('kronologi') }}</textarea>
</div>
    <div class="form-item textarea">

        <label>Isi Kritik</label>

        <span>:</span>

        <textarea
            name="kritik"
            rows="6"
            required>{{ old('kritik') }}</textarea>

    </div>

    <div class="form-item textarea">

        <label>Isi Saran</label>

        <span>:</span>

        <textarea
            name="saran"
            rows="5">{{ old('saran') }}</textarea>

    </div>

</div>

<div class="isi">

    <p>

        Saya yang bertanda tangan di bawah ini menyatakan bahwa seluruh data dan informasi
        yang saya sampaikan pada formulir pengaduan layanan ini adalah benar dan dapat
        dipertanggungjawabkan.

    </p>

    <p>

        Saya bersedia apabila pihak BPMSPH menghubungi saya untuk melakukan klarifikasi
        ataupun meminta informasi tambahan terkait pengaduan yang telah saya sampaikan.

    </p>

</div>

<div class="signature-wrapper">

    <div class="signature-box">

        @php
            use Carbon\Carbon;
            Carbon::setLocale('id');
        @endphp

        <p class="signature-date">
            Bogor, {{ Carbon::now()->translatedFormat('d F Y') }}
        </p>

        <canvas id="signature-pad"></canvas>
        <input
    type="hidden"
    name="signature"
    id="signature">
        <button
            type="button"
            class="btn-clear"
            id="clear-signature">

            Bersihkan

        </button>

        <hr>

        <p id="previewNama">

            {{ old('nama') ?: 'Nama Pelapor' }}

        </p>

    </div>

</div>

<div class="submit-area">

    <button class="btn-submit">

        <i class="bi bi-send-fill"></i>

        Kirim Pengaduan

    </button>

</div>

</form>

</div>
</div>
</div>

<script>

const inputNama=document.querySelector("input[name='nama']");
const previewNama=document.getElementById("previewNama");

inputNama.addEventListener("keyup",function(){

    previewNama.innerHTML=this.value.trim()=="" ?
    "Nama Pelapor" : this.value;

});

document.addEventListener("DOMContentLoaded",function(){

    const kategoriSelect=document.getElementById("kategoriSelect");
    const kategoriLainRow=document.getElementById("kategoriLainRow");
    const kategoriLainInput=document.getElementById("kategoriLainInput");

function updateKategori(){

    if(kategoriSelect.value==="Lainnya"){

        kategoriLainRow.style.display="grid";

        kategoriLainInput.required=true;

    }else{

        kategoriLainRow.style.display="none";

        kategoriLainInput.required=false;

        kategoriLainInput.value="";

    }

}

    kategoriSelect.addEventListener("change",updateKategori);

    updateKategori();

});

const canvas=document.getElementById("signature-pad");

const ctx=canvas.getContext("2d");

function resizeSignatureCanvas(){

    const rect=canvas.getBoundingClientRect();

    canvas.width=Math.max(280, Math.round(rect.width));

    canvas.height=180;

}

resizeSignatureCanvas();

window.addEventListener('resize',resizeSignatureCanvas);

let drawing=false;

function getPos(e){

    const rect=canvas.getBoundingClientRect();

    if(e.touches){

        return{

            x:(e.touches[0].clientX-rect.left)*(canvas.width/rect.width),

            y:(e.touches[0].clientY-rect.top)*(canvas.height/rect.height)

        };

    }

    return{

        x:e.offsetX*(canvas.width/rect.width),

        y:e.offsetY*(canvas.height/rect.height)

    };

}

function start(e){

    drawing=true;

    const pos=getPos(e);

    ctx.beginPath();

    ctx.moveTo(pos.x,pos.y);

}

function draw(e){

    if(!drawing) return;

    e.preventDefault();

    const pos=getPos(e);

    ctx.lineWidth=2;

    ctx.lineCap="round";

    ctx.strokeStyle="#000";

    ctx.lineTo(pos.x,pos.y);

    ctx.stroke();

}

function stop(){

    drawing=false;

}

canvas.addEventListener("mousedown",start);

canvas.addEventListener("mousemove",draw);

canvas.addEventListener("mouseup",stop);

canvas.addEventListener("mouseleave",stop);

canvas.addEventListener("touchstart",start);

canvas.addEventListener("touchmove",draw);

canvas.addEventListener("touchend",stop);

document.getElementById("clear-signature")
.addEventListener("click",function(){

    ctx.clearRect(0,0,canvas.width,canvas.height);

});
const form=document.querySelector("form");

form.addEventListener("submit",function(){

    document.getElementById("signature").value=
        canvas.toDataURL("image/png");

});
</script>

@endsection