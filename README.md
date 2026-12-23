# Rihlah Quest

Aplikasi pencatat kebiasaan baik (habit tracker) bergaya game pixel, dengan suasana perjalanan kafilah di gurun pada masa Rasulullah. Setiap kebiasaan yang selesai membuat tunggangan (unta, kuda, atau elang) maju menuju oase. Tidak ada gambar manusia di aplikasi ini.

![Beranda Rihlah Quest](docs/gambar/beranda.png)

## Fitur

| Menu | Isi |
|---|---|
| Masuk / Daftar | Login. Data pengguna disimpan di localStorage. |
| Beranda | Ringkasan, adegan perjalanan, centang kebiasaan hari ini, jadwal hari ini. |
| Kebiasaan | CRUD (tambah, lihat, edit, hapus) dengan Tabulator, modal Bootstrap, SweetAlert2. |
| Kategori | CRUD kategori kebiasaan. |
| Jadwal | CRUD jadwal mingguan. |
| Pasar | CRUD hadiah, lalu tukar hadiah dengan kurma. |
| Laporan | Grafik Highcharts, PDF client (html2pdf), PDF server (mPDF). |
| Tentang | Identitas dan cek status API. |

Aturan permainan: kebiasaan mudah memberi +10 langkah dan +5 kurma, sedang +20 dan +10, sulit +30 dan +15. Setiap 100 langkah, level naik 1.

## Tampilan

| Kebiasaan | Jadwal |
|---|---|
| ![Kebiasaan](docs/gambar/kebiasaan.png) | ![Jadwal](docs/gambar/jadwal.png) |
| **Pasar** | **Laporan** |
| ![Pasar](docs/gambar/pasar.png) | ![Laporan](docs/gambar/laporan.png) |

## Teknologi dan penerapannya

| Bagian | Dipakai di |
|---|---|
| Vue 3 + Vite, vue-router (hash) | `frontend/src` |
| Variabel, fungsi, if/switch, array, perulangan | `fungsi.js`, `Beranda.vue`, `Laporan.vue`, `Utama.php` |
| Library JS: CDN (AdminLTE, Bootstrap, Tabulator, SweetAlert2) dan file (Highcharts, html2pdf) | `index.html` |
| Offline Storage (localStorage) | `fungsi.js` (simpanPengguna, ambilPengguna) |
| API Laravel: controller `Utama`, model `Mdata`, respons `kode`/`status`/`data` | `backend/app` |
| Client Handler (fetch GET/POST) | `fungsi.js` (kirimData), `Tentang.vue` |
| PDF server mPDF | `Utama.php` (cetakLaporan), `cetaklaporan.blade.php` |
| Aplikasi desktop NW.js | `buat-desktop.bat`, `frontend/nw-package.json` |

## Struktur folder penting

```
backend/
  app/Http/Controllers/Utama.php   -> menerima request, membalas JSON
  app/Models/Mdata.php             -> semua query SQL
  routes/api.php                   -> daftar alamat API
  resources/views/cetaklaporan.blade.php -> tampilan PDF mPDF
  database/rihlah_quest.sql        -> database + data contoh
frontend/
  index.html                       -> memuat library CDN dan plugin
  src/fungsi.js                    -> fungsi bantu (localStorage, fetch, level)
  src/router.js                    -> daftar halaman
  src/Home.vue, src/components/    -> Navbar, Sidebar, Footer
  src/contents/                    -> isi setiap halaman
  public/img/                      -> gambar pixel (unta, kuda, kurma, dll)
```

## Cara menjalankan

1. Nyalakan MySQL/MariaDB (misalnya dari XAMPP).
2. Import file `backend/database/rihlah_quest.sql` lewat phpMyAdmin. File ini membuat database `rihlah_quest`.
3. Pertama kali saja, pasang paket:

```powershell
cd backend
composer install
copy .env.example .env
php artisan key:generate
cd ..\frontend
npm install
```

4. Klik dua kali `jalankan.bat`. Backend berjalan di http://localhost:8000 dan frontend di http://localhost:5173.

Akun contoh: email `musafir@rihlah.test`, password `password`.

## Aplikasi desktop (NW.js)

Unduh [NW.js](https://nwjs.io) versi Windows x64, lalu ekstrak isinya ke folder `nwjs` di sebelah `buat-desktop.bat`. Lokasi lain bisa diberikan langsung: `buat-desktop.bat "C:\lokasi\nwjs"`.

Klik dua kali `buat-desktop.bat`. Langkahnya:

1. `npm run build` untuk membuat folder `frontend/dist`.
2. Menyalin NW.js ke folder `RihlahQuest-Desktop`.
3. Menyalin folder `dist` dan manifest `package.json` (dari `frontend/nw-package.json`) ke dalamnya.
4. Membungkusnya menjadi `RihlahQuest-Desktop.zip` sebagai versi portable.

Hasil akhirnya:

```
RihlahQuest-Desktop/
  nw.exe          <- buka ini untuk menjalankan aplikasi
  package.json    <- manifest NW.js (name, version, main, window)
  dist/           <- hasil build Vue (index.html, assets, img, plugin)
  ...file NW.js lainnya
```

Isi manifest `package.json`: key wajib `name`, `version`, `main` (menunjuk `dist/index.html`) dan key opsional `window` (judul, ukuran 1600x900, posisi tengah, bisa diubah ukurannya).

Aplikasi desktop tetap mengambil data dari `http://localhost:8000/api/`, jadi backend Laravel dan MySQL harus dinyalakan dulu (`jalankan.bat`).

## Versi baru

Project ini dilanjutkan dengan tampilan yang lebih sederhana di [hariku](https://github.com/HafidzFatahKJ/hariku).

## Catatan

Supaya mudah dipelajari, login dibuat sederhana: setelah masuk, `id_pengguna` disimpan di localStorage dan dikirim di setiap request. Server tidak memeriksa token, jadi jalankan hanya di komputer sendiri dan jangan dipasang di internet.

AdminLTE, Bootstrap, Tabulator, dan SweetAlert2 dimuat dari CDN, jadi halaman butuh internet. Highcharts gratis untuk pemakaian pribadi dan pendidikan. Pemakaian komersial butuh [lisensi](https://www.highcharts.com/license).

## Tentang

Dibuat oleh Hafidz Fatah Kamaluddin Jabbar untuk UAS Pemrograman Platform Desktop, semester 3.
