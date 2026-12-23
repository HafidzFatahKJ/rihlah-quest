<img src="docs/gambar/kepala.png" width="100%" alt="Rihlah Quest, pencatat kebiasaan bergaya game pixel dengan suasana gurun">

Aplikasi pencatat kebiasaan baik (habit tracker) bergaya game pixel, dengan suasana perjalanan kafilah di gurun pada masa Rasulullah. Setiap kebiasaan yang selesai membuat tunggangan (unta, kuda, atau elang) maju menuju oase. Tidak ada gambar manusia di aplikasi ini.

## Tampilan

<table>
  <tr>
    <td width="50%" align="center"><img src="docs/gambar/beranda.png" alt="Beranda"><br><b>Beranda</b></td>
    <td width="50%" align="center"><img src="docs/gambar/kebiasaan.png" alt="Kebiasaan"><br><b>Kebiasaan</b></td>
  </tr>
  <tr>
    <td width="50%" align="center"><img src="docs/gambar/pasar.png" alt="Pasar"><br><b>Pasar</b></td>
    <td width="50%" align="center"><img src="docs/gambar/laporan.png" alt="Laporan"><br><b>Laporan</b></td>
  </tr>
</table>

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

## Teknologi

| Bagian | Dipakai |
|---|---|
| Antarmuka | Vue 3, Vite, AdminLTE, Bootstrap |
| Backend | Laravel (PHP) |
| Database | MySQL atau MariaDB |
| Desktop | NW.js |
| Tabel dan grafik | Tabulator, Highcharts |
| PDF | html2pdf, mPDF |

Penerapannya di kode dan struktur folder dijelaskan di [catatan teknis](docs/catatan-teknis.md).

## Menjalankan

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

<details>
<summary><b>Membuat aplikasi desktop (NW.js)</b></summary>
<br>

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

</details>

## Versi baru

Project ini dilanjutkan dengan tampilan yang lebih sederhana di [hariku](https://github.com/HafidzFatahKJ/hariku).

## Catatan

Supaya mudah dipelajari, login dibuat sederhana: setelah masuk, `id_pengguna` disimpan di localStorage dan dikirim di setiap request. Server tidak memeriksa token, jadi jalankan hanya di komputer sendiri dan jangan dipasang di internet.

AdminLTE, Bootstrap, Tabulator, dan SweetAlert2 dimuat dari CDN, jadi halaman butuh internet. Highcharts gratis untuk pemakaian pribadi dan pendidikan. Pemakaian komersial butuh [lisensi](https://www.highcharts.com/license).

## Tentang

Dibuat oleh Hafidz Fatah Kamaluddin Jabbar untuk UAS Pemrograman Platform Desktop, semester 3.
