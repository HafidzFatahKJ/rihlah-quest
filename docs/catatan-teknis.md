# Catatan teknis

## Penerapan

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

## Struktur folder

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
