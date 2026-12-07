
@extends('layouts.app')

@section('title', 'Pengaduan Layanan')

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

                        <div class="searchable-select" id="kategoriDropdown">

                            <input
                                type="hidden"
                                name="kategori"
                                id="kategoriValue"
                                value="{{ old('kategori') }}">

                            <button
                                type="button"
                                class="searchable-select__trigger"
                                id="kategoriTrigger">

                                <span id="kategoriSelected">
                                    {{ old('kategori') ?: 'Pilih kategori...' }}
                                </span>

                                <span class="searchable-select__arrow">▾</span>
                            </button>

                            <div
                                class="searchable-select__panel"
                                id="kategoriPanel"
                                hidden>

                                <input
                                    type="search"
                                    id="kategoriSearch"
                                    class="searchable-select__search"
                                    placeholder="Cari kategori..."
                                    autocomplete="off">

                                <div
                                    class="searchable-select__options"
                                    id="kategoriOptions">

                                    @foreach($kategoriOptions as $kategoriOption)
                                        <button
                                            type="button"
                                            class="searchable-select__option"
                                            data-value="{{ $kategoriOption->name }}">
                                            {{ $kategoriOption->name }}
                                        </button>
                                    @endforeach

                                </div>

                                <p
                                    class="searchable-select__empty"
                                    id="kategoriEmpty"
                                    hidden>
                                    Kategori tidak ditemukan.
                                </p>

                            </div>

                            @error('kategori')
                                <p class="searchable-select__error">
                                    {{ $message }}
                                </p>
                            @enderror

                        </div>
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
                    <button class="btn-submit" type="submit">
                        <i class="bi bi-send-fill"></i>
                        Kirim Pengaduan
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // Preview nama pelapor
    const inputNama = document.querySelector("input[name='nama']");
    const previewNama = document.getElementById("previewNama");

    if (inputNama && previewNama) {
        inputNama.addEventListener("input", function () {
            previewNama.textContent = this.value.trim() || "Nama Pelapor";
        });
    }

    // Dropdown kategori
    const dropdown = document.getElementById("kategoriDropdown");
    const trigger = document.getElementById("kategoriTrigger");
    const panel = document.getElementById("kategoriPanel");
    const search = document.getElementById("kategoriSearch");
    const hiddenInput = document.getElementById("kategoriValue");
    const selectedText = document.getElementById("kategoriSelected");
    const optionsBox = document.getElementById("kategoriOptions");
    const emptyMessage = document.getElementById("kategoriEmpty");

    if (dropdown && trigger && panel && search && hiddenInput && selectedText && optionsBox) {

        const options = Array.from(
            optionsBox.querySelectorAll(".searchable-select__option")
        );

        // Urutkan pilihan berdasarkan abjad
        options.sort((a, b) =>
            a.textContent.trim().localeCompare(b.textContent.trim(), "id")
        );

        options.forEach(option => optionsBox.appendChild(option));

        // Buka dropdown
        trigger.addEventListener("click", function () {
            panel.hidden = !panel.hidden;

            if (!panel.hidden) {
                search.value = "";
                filterOptions();
                search.focus();
            }
        });

        // Filter pilihan berdasarkan pencarian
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

        search.addEventListener("input", filterOptions);

        // Pilih kategori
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

        // Tutup dropdown jika klik di luar
        document.addEventListener("click", function (event) {
            if (!dropdown.contains(event.target)) {
                panel.hidden = true;
            }
        });

        // Pulihkan pilihan jika validasi gagal
        if (hiddenInput.value) {
            selectedText.textContent = hiddenInput.value;
        }

        // Cegah pengiriman jika kategori belum dipilih
        document.getElementById("pengaduan-form").addEventListener("submit", function (event) {
            if (!hiddenInput.value) {
                event.preventDefault();
                trigger.focus();
                panel.hidden = false;
                search.focus();
            }
        });
    }

    // Tanda tangan
    const canvas = document.getElementById("signature-pad");
    const clearButton = document.getElementById("clear-signature");
    const form = document.getElementById("pengaduan-form");

    if (!canvas) return;

    const ctx = canvas.getContext("2d");

    function resizeSignatureCanvas() {
        const rect = canvas.getBoundingClientRect();

        canvas.width = Math.max(280, Math.round(rect.width));
        canvas.height = 180;
    }

    resizeSignatureCanvas();

    window.addEventListener("resize", resizeSignatureCanvas);

    let drawing = false;

    function getPos(e) {
        const rect = canvas.getBoundingClientRect();

        if (e.touches) {
            return {
                x: (e.touches[0].clientX - rect.left) * (canvas.width / rect.width),
                y: (e.touches[0].clientY - rect.top) * (canvas.height / rect.height)
            };
        }

        return {
            x: e.offsetX * (canvas.width / rect.width),
            y: e.offsetY * (canvas.height / rect.height)
        };
    }

    function start(e) {
        drawing = true;

        const pos = getPos(e);

        ctx.beginPath();
        ctx.moveTo(pos.x, pos.y);
    }

    function draw(e) {
        if (!drawing) return;

        e.preventDefault();

        const pos = getPos(e);

        ctx.lineWidth = 2;
        ctx.lineCap = "round";
        ctx.strokeStyle = "#000";

        ctx.lineTo(pos.x, pos.y);
        ctx.stroke();
    }

    function stop() {
        drawing = false;
    }

    canvas.addEventListener("mousedown", start);
    canvas.addEventListener("mousemove", draw);
    canvas.addEventListener("mouseup", stop);
    canvas.addEventListener("mouseleave", stop);

    canvas.addEventListener("touchstart", start, { passive: true });
    canvas.addEventListener("touchmove", draw, { passive: false });
    canvas.addEventListener("touchend", stop);

    if (clearButton) {
        clearButton.addEventListener("click", function () {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
        });
    }

    if (form) {
        form.addEventListener("submit", function () {
            document.getElementById("signature").value =
                canvas.toDataURL("image/png");
        });
    }

});
</script>

@endsection
