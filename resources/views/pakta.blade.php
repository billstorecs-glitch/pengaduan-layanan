<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Pakta Integritas</title>

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Pakta Integritas</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="{{ asset('css/bpmsph-theme.css') }}?v={{ filemtime(public_path('css/bpmsph-theme.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/pakta.css') }}?v={{ filemtime(public_path('css/pakta.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/searchable-select.css') }}?v={{ filemtime(public_path('css/searchable-select.css')) }}">
    <link rel="stylesheet" href="{{ asset('css/bpmsph-navigation.css') }}?v={{ filemtime(public_path('css/bpmsph-navigation.css')) }}">

</head>

<body class="bpmsph-public-theme bpmsph-pakta">

@include('layouts.bpmsph-navbar', [
    'themeName' => 'pakta',
    'serviceName' => 'Pakta Integritas',
    'navigationItems' => [
        ['label' => 'Beranda', 'url' => route('home'), 'icon' => 'bi bi-house-door', 'active' => false],
        ['label' => 'Dashboard', 'url' => route('pakta.dashboard'), 'icon' => 'bi bi-speedometer2', 'active' => request()->routeIs('pakta.dashboard')],
        ['label' => 'Pakta Integritas', 'url' => route('pakta.form'), 'icon' => 'bi bi-file-earmark-text', 'active' => request()->routeIs('pakta.form')],
    ],
])

<div class="paper-container dashboard-page">

    <div class="paper dashboard-paper">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif

    <div class="kop">

        {{-- Ganti dengan logo Kementan --}}
        <img src="{{ asset('img/logo-kementan.png') }}" alt="logo">

        <div class="kop-text">

            <h5>KEMENTERIAN PERTANIAN</h5>

            <h6>DIREKTORAT JENDERAL PETERNAKAN DAN KESEHATAN HEWAN</h6>
            <h6>DIREKTORAT KESEHATAN MASYARAKAT VETERINER</h6>

            <h6>BALAI PENGUJIAN MUTU DAN SERTIFIKASI PRODUK HEWAN</h6>

            <p>Jl. PEMUDA NOMOR 29 A BOGOR 16161</p>
            <p>Telp: (0251) 8377111, 8353712 Fax: (0251) 8353712 E-mail: bpmsph@pertanian.go.id</p>

        </div>

        {{-- Logo BPMSPH --}}
        <div class="kan-logo-block">
            <img src="{{ asset('img/logo-kan.png') }}" alt="logo">
            <div class="kan-labels">
                <p>LP-315-IDN</p>
                <p>PUP-013-IDN</p>
            </div>
                <!-- paper content (no pan buttons) -->
            </div>

    </div>

    <hr class="garis1">
    <hr class="garis2">
    <div class="fmi-label">F-MI 01</div>

    <h4 class="judul">

        PAKTA INTEGRITAS

    </h4>


    <form id="pakta-form" action="{{ route('pakta.store') }}" method="POST">

        @csrf

        <p class="mb-3">
            Saya yang bertanda tangan di bawah ini:
        </p>
        <table>

            <tr>

                <td width="180">

                    Nama Lengkap

                </td>

                <td>

                    :

                </td>

                <td>

                    <input
                        type="text"
                        class="form-control"
                        id="nama"
                        name="nama"
                        required>

                </td>

            </tr>

            <tr>

                <td>

                    Jabatan

                </td>

                <td>

                    :

                </td>

                <td>

                    <input
                        type="text"
                        class="form-control"
                        name="jabatan"
                        required>

                </td>

            </tr>

            <tr>

                <td>

                    Instansi

                </td>

                <td>

                    :

                </td>

                <td>

                    <input
                        type="text"
                        class="form-control"
                        name="instansi"
                        required>

                </td>

            </tr>


            <tr>

                <td>

                    Email

                </td>

                <td>

                    :

                </td>

                <td>

                    <input
                        type="email"
                        class="form-control"
                        name="email"
                        required>

                </td>

            </tr>

            <tr>

                <td>

                    Kepentingan dengan BPMSPH

                </td>

                <td>

                    :

                </td>

                <td>

                   
<div class="searchable-select" id="kepentinganDropdown">

    <input
        type="hidden"
        name="kepentingan"
        id="kepentinganValue"
        value="{{ old('kepentingan') }}">

    <button
        type="button"
        class="searchable-select__trigger"
        id="kepentinganTrigger">

        <span id="kepentinganSelected">
            {{ old('kepentingan') ?: 'Pilih kepentingan...' }}
        </span>

        <span class="searchable-select__arrow">▾</span>
    </button>

    <div
        class="searchable-select__panel"
        id="kepentinganPanel"
        hidden>

        <input
            type="search"
            id="kepentinganSearch"
            class="searchable-select__search"
            placeholder="Cari kepentingan..."
            autocomplete="off">

        <div
            class="searchable-select__options"
            id="kepentinganOptions">

            @foreach($kepentinganOptions as $kepentinganOption)
                <button
                    type="button"
                    class="searchable-select__option"
                    data-value="{{ $kepentinganOption->name }}">
                    {{ $kepentinganOption->name }}
                </button>
            @endforeach

        </div>

        <p
            class="searchable-select__empty"
            id="kepentinganEmpty"
            hidden>
            Data tidak ditemukan.
        </p>

    </div>

    @error('kepentingan')
        <p class="searchable-select__error">{{ $message }}</p>
    @enderror

</div>

                </td>

            </tr>

            <tr>

                <td>

                    Alamat

                </td>

                <td>

                    :

                </td>

                <td>

                    <textarea
                        rows="3"
                        class="form-control"
                        name="alamat"
                        required></textarea>

                </td>

            </tr>

        </table>

                <div class="isi">

            <p>                                  
 
                Saya yang bertanda tangan di bawah ini menyatakan dengan
                sesungguhnya bahwa saya bersedia melaksanakan seluruh
                ketentuan yang berlaku pada Balai Pengujian Mutu dan
                Sertifikasi Produk Hewan (BPMSPH) serta berkomitmen
                menjaga integritas dalam setiap pelaksanaan tugas.

            </p>

            <p>

                Dengan ini saya menyatakan bahwa saya:

            </p>

            <ol>

        <li>Berperan secara pro aktif dalam upaya pencegahan dan pemberantasan Korupsi, Kolusi dan Nepotisme (KKN) serta tidak melibatkan diri dalam perbuatan tercela;</li>
        <li>Tidak melakukan pemberian atau menerima secara langsung dan/atau tidak langsung berupa suap, hadiah, bantuan, atau bentuk lainnya yang tidak sesuai dengan ketentuan yang berlaku serta melaporkan pemberian permintaan tersebut apabila ada yang menerimanya;</li>
        <li>Bersikap transparan, jujur, objektif dan akuntabel dalam melaksanakan kegiatan BPMSPH;</li>
        <li>Menghindari benturan kepentingan (conflict of interest) dalam pelaksanaan kegiatan BPMSPH;</li>
        <li>Memberi contoh dalam kepatuhan terhadap peraturan perundang-undangan dalam melaksanakan kegiatan BPMSPH;</li>
        <li>Akan menyampaikan informasi penyimpangan integritas serta turut menjaga kerahasiaan atas pelanggaran peraturan yang dilaporkannya;</li>
        <li>Bila saya melanggar hal-hal tersebut di atas, saya siap menghadapi konsekuensi berdasarkan ketentuan dan perundang-undangan yang berlaku.</li>
            </ol>

        </div>

        <div class="signature-area">

            <div class="ttd">

@php
    use Carbon\Carbon;
    Carbon::setLocale('id');
@endphp

<p>

    Bogor,
    {{ Carbon::now()->translatedFormat('d F Y') }}

</p>

                <p>

                    Yang Membuat Pernyataan,

                </p>

                <canvas id="signature"></canvas>

                <input
                    type="hidden"
                    name="signature"
                    id="signature_input">

                <div class="mt-2">

                    <button
                        type="button"
                        class="btn btn-outline-dark btn-sm"
                        onclick="signaturePad.clear()">

                        Bersihkan

                    </button>

                </div>

                <br>

                <hr>

                <p
                    id="previewNama"
                    style="font-weight:bold;margin-top:-10px">

                    Nama Lengkap

                </p>

            </div>

        </div>

        <div class="text-center mt-5">

            <button
                class="btn btn-black px-5">

                Kirim Pakta Integritas

            </button>

        </div>

    </form>
    </div>
</div>
</main>
</div>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.2.0/dist/signature_pad.umd.min.js"></script>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.2.0/dist/signature_pad.umd.min.js"></script>
<script>
document.addEventListener("DOMContentLoaded", function () {

    // DROPDOWN KEPENTINGAN
    const dropdown = document.getElementById("kepentinganDropdown");
    const trigger = document.getElementById("kepentinganTrigger");
    const panel = document.getElementById("kepentinganPanel");
    const search = document.getElementById("kepentinganSearch");
    const hiddenInput = document.getElementById("kepentinganValue");
    const selectedText = document.getElementById("kepentinganSelected");
    const optionsBox = document.getElementById("kepentinganOptions");
    const emptyMessage = document.getElementById("kepentinganEmpty");

    if (dropdown && trigger && panel && search && hiddenInput && selectedText && optionsBox) {

        const options = Array.from(
            optionsBox.querySelectorAll(".searchable-select__option")
        );

        // Urutkan A-Z
        options.sort((a, b) =>
            a.textContent.trim().localeCompare(b.textContent.trim(), "id")
        );

        options.forEach(option => optionsBox.appendChild(option));

        // Filter pilihan
        function filterOptions() {
            const keyword = search.value.trim().toLocaleLowerCase("id");
            let found = 0;

            options.forEach(option => {
                const cocok = option.textContent
                    .trim()
                    .toLocaleLowerCase("id")
                    .includes(keyword);

                option.hidden = !cocok;

                if (cocok) found++;
            });

            emptyMessage.hidden = found > 0;
        }

        // Buka dropdown
        trigger.addEventListener("click", function () {
            panel.hidden = !panel.hidden;

            if (!panel.hidden) {
                search.value = "";
                filterOptions();
                search.focus();
            }
        });

        search.addEventListener("input", filterOptions);

        // Pilih kepentingan
        options.forEach(option => {
            option.addEventListener("click", function () {
                const value = this.dataset.value;

                hiddenInput.value = value;
                selectedText.textContent = value;

                panel.hidden = true;
                search.value = "";
                filterOptions();
            });
        });

        // Tutup saat klik di luar
        document.addEventListener("click", function (event) {
            if (!dropdown.contains(event.target)) {
                panel.hidden = true;
            }
        });

        // Pulihkan pilihan lama
        if (hiddenInput.value) {
            selectedText.textContent = hiddenInput.value;
        }

        // Wajib memilih kepentingan
        const paktaForm = dropdown.closest("form");

        if (paktaForm) {
            paktaForm.addEventListener("submit", function (event) {
                if (!hiddenInput.value) {
                    event.preventDefault();
                    panel.hidden = false;
                    search.focus();
                }
            });
        }
    }

    // TANDA TANGAN
    const canvas = document.getElementById("signature");

    if (!canvas) return;

    function resizeCanvas() {
        const ratio = Math.max(window.devicePixelRatio || 1, 1);

        canvas.width = canvas.offsetWidth * ratio;
        canvas.height = canvas.offsetHeight * ratio;

        canvas.getContext("2d").scale(ratio, ratio);
    }

    resizeCanvas();

    const signaturePad = new SignaturePad(canvas);

    window.addEventListener("resize", resizeCanvas);

    const paktaForm = canvas.closest("form");

    paktaForm.addEventListener("submit", function (event) {

        if (signaturePad.isEmpty()) {
            alert("Silakan tanda tangan terlebih dahulu.");
            event.preventDefault();
            return;
        }

        document.getElementById("signature_input").value =
            signaturePad.toDataURL();

    });

});
</script>
<script>
const inputNama = document.getElementById("nama");
const previewNama = document.getElementById("previewNama");

inputNama.addEventListener("input", function () {

    if (this.value.trim() === "") {

        previewNama.textContent = "Nama Lengkap";

    } else {

        previewNama.textContent = this.value;

    }

});
</script>
<script src="{{ asset('js/searchable-select.js') }}?v={{ filemtime(public_path('js/searchable-select.js')) }}"></script>
</body>

</html>