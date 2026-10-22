<p>Yth. {{ $pengaduan->nama }},</p>

<p>
    Terima kasih telah mengirimkan pengaduan layanan kepada BPMSPH.
    Pengaduan Anda dengan kategori <b>{{ $pengaduan->kategori }}</b>
    telah kami terima pada {{ $pengaduan->created_at->translatedFormat('d F Y') }}.
</p>

<p>
    Bukti pengaduan Anda dalam bentuk PDF terlampir pada email ini.
    Tim kami akan menindaklanjuti pengaduan Anda secepatnya.
</p>

<p>Hormat kami,<br>BPMSPH</p>