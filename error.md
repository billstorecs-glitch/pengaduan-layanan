# Investigasi login kembali ke halaman login

## Gejala

Di hosting, username dan password yang dianggap benar dikirim, tetapi pengguna
akhirnya kembali ke halaman login dan tidak melihat dashboard.

## Kesimpulan sementara

Gambar yang diberikan memperlihatkan redirect berurutan dari
`/public/admin/login` ke `/public/admin/dashboard`, lalu dari dashboard kembali
ke `/public/admin/login`. Ini menunjukkan proses login melewati redirect menuju
dashboard, tetapi request dashboard tidak mengenali pengguna sebagai
terautentikasi.

Jika proses autentikasi berhasil tetapi session tidak bertahan, `AuthController`
akan mengarahkan pengguna ke dashboard. Middleware `auth` pada dashboard akan
menganggapnya belum login dan mengarahkannya kembali ke halaman login. Pola ini
sesuai dengan bukti pada gambar dan lebih mengarah ke session/cookie daripada
password yang salah. Penyebab pastinya belum dapat dipastikan tanpa memeriksa
cookie pada browser serta konfigurasi dan log hosting.

Jika role akun tidak sesuai, middleware `role` pada rute dashboard semestinya
menghasilkan respons 403, bukan redirect berulang ke login. Jadi role bukan
dugaan utama untuk pola redirect yang terlihat.

## Temuan kode

- `routes/web.php` mendaftarkan GET `/admin/login` dan POST `/admin/login` ke
  `AuthController`, bukan ke `AdminAuthController`.
- `AuthController::login()` memvalidasi kredensial, menjalankan
  `Auth::attempt()`, meregenerasi session, lalu mengarahkan pengguna berdasarkan
  role. Role yang tidak diizinkan akan di-logout dan menampilkan pesan error di
  halaman login.
- Dashboard dilindungi middleware `auth` dan `role`. Role
  `super_admin`/`admin_pengaduan`/`kepala` menuju dashboard pengaduan, sedangkan
  `admin_pakta` menuju dashboard pakta.
- `resources/views/login.blade.php` menampilkan error validasi/autentikasi yang
  dikirim kembali oleh controller. Jika pesan seperti “Akun ini tidak memiliki
  akses...” terlihat, masalahnya kemungkinan role akun, bukan cookie session.
- Konfigurasi session memakai `SESSION_DRIVER` dari environment; nilai fallback
  aplikasi adalah `database`. Cookie juga dapat dipengaruhi oleh
  `SESSION_DOMAIN`, `SESSION_SECURE_COOKIE`, `SESSION_PATH`, dan
  `SESSION_SAME_SITE`.
- Migrasi dasar membuat tabel `sessions`, tetapi belum dipastikan migrasi ini
  telah dijalankan pada database hosting.
- `AdminAuthController` merupakan implementasi login terpisah, tetapi tidak
  dipakai oleh rute login yang terdaftar saat ini. Dengan route lokal yang
  diperiksa, kedua controller tidak sedang saling mengambil rute login.
- `php artisan route:list` lokal menampilkan rute login dan dashboard yang
  diharapkan. Ini tidak membuktikan route cache atau konfigurasi produksi sama
  dengan lokal.
- URL pada gambar menggunakan awalan `/public`. Ini menunjukkan aplikasi
  diakses melalui direktori `public` pada URL, tetapi belum cukup untuk
  menyimpulkan bahwa hal tersebut penyebab redirect. Cookie dengan path `/`
  seharusnya mencakup path tersebut; yang perlu dicocokkan adalah atribut cookie
  yang benar-benar dikirim oleh hosting.

## Analisis konfigurasi `.env` hosting yang dibagikan

Nilai rahasia dari konfigurasi yang dibagikan sengaja tidak disalin ke laporan
ini.

- `APP_URL` menunjuk ke host HTTPS yang sama dengan URL pada screenshot. Ini
  tampak konsisten.
- `SESSION_SECURE_COOKIE=true` cocok untuk situs HTTPS. Jika ada proxy hosting,
  pastikan Laravel menerima informasi HTTPS dari proxy dengan benar; namun
  karena POST login sudah mengarahkan ke dashboard, pengaturan ini bukan
  tersangka utama tanpa melihat header `Set-Cookie`.
- `SESSION_DOMAIN=null` tidak menetapkan domain cookie secara eksplisit; browser
  seharusnya menyimpannya sebagai cookie host-only untuk host yang merespons.
  Ini cocok bila login dan dashboard tetap di `pepi.bpmsph.org`. Jangan set
  domain berbeda tanpa kebutuhan subdomain yang terbukti.
- `SESSION_PATH=/` mencakup URL yang memiliki awalan `/public`, jadi path ini
  tampak benar.
- `SESSION_SAME_SITE=lax` sesuai untuk alur login biasa dalam host yang sama.
- `SESSION_COOKIE` hanya memberi nama cookie khusus; nama itu sendiri tidak
  menjelaskan redirect.
- `SESSION_DRIVER=database` menjadikan tabel `sessions`, koneksi database, dan
  izin tulis aplikasi sebagai pemeriksaan paling penting berikutnya. Pastikan
  migrasi tabel `sessions` telah berjalan di database hosting dan request login
  berhasil menyimpan session baru.
- `DB_CONNECTION=mysql` secara konfigurasi sesuai dengan penggunaan session
  database. Nilai kredensial yang dikirim tidak diverifikasi terhadap server,
  privilege akun database, atau koneksi hosting.
- `APP_KEY` terisi, tetapi belum diketahui apakah nilainya konsisten di semua
  proses/server hosting. Jika hosting menjalankan beberapa worker/server,
  semuanya harus memakai konfigurasi key yang sama agar cookie dapat dibaca
  konsisten.
- `APP_ENV=production` dan `APP_DEBUG=false` sesuai untuk produksi dan tidak
  mengungkap penyebab redirect.

**Penilaian:** dari nilai yang dibagikan, `SESSION_DOMAIN`, `SESSION_PATH`,
`SESSION_SECURE_COOKIE`, dan `SESSION_SAME_SITE` tidak tampak jelas salah untuk
host HTTPS yang ditunjukkan. Fokus diagnosis paling kuat tetap pada session
database: tabel tidak tersedia, insert/update ditolak, konfigurasi cache
berbeda antar proses, atau cookie session yang dikirim setelah login tidak
diterima kembali. Perlu bukti dari Network dan log hosting untuk memilih
penyebab pastinya.

### Langkah pemeriksaan berdasarkan konfigurasi ini

1. Di DevTools > Network, buka respons POST `/public/admin/login`. Pastikan ada
   `Set-Cookie` untuk nama cookie session yang telah dikonfigurasi. Lalu buka
   request `/public/admin/dashboard` dan pastikan cookie yang sama dikirim.
   Jangan menyalin nilainya.
2. Pastikan tabel `sessions` ada pada database yang benar-benar dipakai aplikasi
   hosting, dan user database memiliki izin baca/tulis. Cari error SQL terkait
   session pada log hosting tepat pada waktu login.
3. Pastikan semua instance PHP/worker memakai konfigurasi produksi yang sama.
   Jika ada config cache, pastikan ia dibangun ulang setelah perubahan `.env`
   melalui proses deployment yang aman.
4. Jika cookie tidak dikirim balik, periksa alasan penolakan cookie di DevTools,
   host/domain aktual, HTTPS/proxy, serta apakah ada perpindahan host antara
   halaman login dan dashboard.

## Pemeriksaan yang disarankan di hosting

1. Periksa tab Network browser saat login: pastikan respons POST login
   mengirim `Set-Cookie` untuk session, lalu permintaan ke dashboard
   mengirimkan cookie session yang sama. Pada tab Application > Cookies,
   periksa domain, path, `Secure`, dan `SameSite`; jangan menyalin atau
   membagikan nilai cookie.
2. Pastikan konfigurasi environment session cocok dengan domain publik dan
   HTTPS yang benar. Jangan menyalin nilai `SESSION_DOMAIN` dari localhost atau
   domain lain. Jika aplikasi di belakang reverse proxy/load balancer, pastikan
   Laravel mengenali request HTTPS dari proxy.
3. Pastikan `SESSION_DRIVER` mengarah ke penyimpanan yang tersedia. Jika memakai
   driver `database`, pastikan tabel `sessions` ada dan koneksi database
   aplikasi dapat menulis ke sana. Jika memakai driver `file`, pastikan
   `storage/framework/sessions` dapat ditulis oleh user proses PHP.
4. Setelah perubahan environment di hosting, pastikan konfigurasi Laravel yang
   ter-cache sudah diperbarui melalui prosedur deployment hosting.
5. Periksa pesan yang tampil setelah login dan log Laravel hosting pada waktu
   kejadian. Jangan membagikan isi `.env`, password, `APP_KEY`, atau nilai
   cookie/session.
6. Konfirmasi hosting mengarahkan document root ke folder `public` aplikasi
   sesuai pengaturan deployment Laravel. Awalan `/public` pada URL layak
   dirapikan di konfigurasi web server, tetapi belum terbukti sebagai penyebab
   session hilang.

## Batas pemeriksaan

- File `.env` pada workspace tidak dibaca atau diubah. Analisis konfigurasi
  hosting di atas hanya berdasarkan teks yang dibagikan; nilai rahasia,
  konektivitas database, dan konfigurasi runtime hosting tidak diverifikasi.
- Hanya 30 baris terakhir `storage/logs/laravel.log` lokal yang diperiksa.
  Potongan tersebut hanya menunjukkan bagian akhir stack trace, tanpa pesan
  exception awal yang dapat memastikan penyebab login. Stack trace juga
  menyebut salinan lokal dengan nama direktori `pengaduan-layanan 2`, sehingga
  tidak dianggap sebagai bukti kondisi hosting.
- Tidak ada akses ke log, database, konfigurasi, atau sesi browser hosting.

## Peringatan keamanan

Konfigurasi yang dibagikan memuat kredensial produksi (termasuk kredensial
database dan SMTP) serta `APP_KEY`. Anggap semuanya telah terekspos: ganti
password database dan kredensial SMTP melalui penyedia terkait, perbarui
konfigurasi hosting secara aman, lalu lakukan prosedur rotasi `APP_KEY` Laravel
dengan perencanaan karena rotasi key dapat membuat sesi/cookie lama tidak dapat
dibaca. Jangan mengirim nilai baru melalui chat atau memasukkannya ke laporan
ini.

## Perubahan yang dilakukan
    
Tidak ada perubahan pada kode aplikasi maupun file `.env`. Hanya dokumen
investigasi ini yang diperbarui.
