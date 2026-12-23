<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Mdata;
use \Mpdf\Mpdf as PDF;

// Controller Utama: menerima request dari Vue, memanggil Mdata, lalu membalas JSON.
// Format balasan selalu: kode "01" = berhasil, kode "00" = gagal, status = pesan, data = isi.
class Utama extends Controller
{
    // Mengecek apakah API sudah berjalan (dibuka di browser: localhost:8000/api/cekstatus)
    public function statusAPI()
    {
        $respon = ["kode" => "01", "status" => "API Rihlah Quest berjalan dengan baik"];
        return response()->json($respon, 200);
    }

    // Menentukan hadiah dari tingkat kesulitan kebiasaan (materi switch-case).
    // Hasilnya array: [langkah, kurma]
    private function hitungHadiah($tingkat)
    {
        switch ($tingkat) {
            case "mudah":
                return [10, 5];
            case "sulit":
                return [30, 15];
            default: // "sedang"
                return [20, 10];
        }
    }

    // ============================ AKUN ============================

    public function daftar(Request $xyz)
    {
        $mx = new Mdata();
        $nama = $xyz->input("nama");
        $email = $xyz->input("email");
        $password = $xyz->input("password");
        $tunggangan = $xyz->input("tunggangan");

        // Cek isian kosong
        if ($nama == "" || $email == "" || $password == "") {
            return response()->json(["kode" => "00", "status" => "Nama, email, dan password wajib diisi"], 200);
        }
        // Cek panjang password minimal 6 karakter
        if (strlen($password) < 6) {
            return response()->json(["kode" => "00", "status" => "Password minimal 6 karakter"], 200);
        }
        // Cek email sudah dipakai atau belum
        if (count($mx->cariEmail($email)) > 0) {
            return response()->json(["kode" => "00", "status" => "Email sudah terdaftar"], 200);
        }

        // Hash::make mengacak password supaya tidak tersimpan sebagai teks asli di database
        $proses = $mx->tambahPengguna($nama, $email, Hash::make($password), $tunggangan);
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Pendaftaran berhasil, silakan masuk"];
        } else {
            $respon = ["kode" => "00", "status" => "Pendaftaran gagal"];
        }
        return response()->json($respon, 200);
    }

    public function masuk(Request $xyz)
    {
        $mx = new Mdata();
        $email = $xyz->input("email");
        $password = $xyz->input("password");
        $dt = $mx->cariEmail($email);

        // Hash::check membandingkan password yang diketik dengan hash di database
        if (count($dt) > 0 && Hash::check($password, $dt[0]->password)) {
            $respon = ["kode" => "01", "status" => "Selamat datang, " . $dt[0]->nama, "data" => $mx->satuPengguna($dt[0]->id_pengguna)];
        } else {
            $respon = ["kode" => "00", "status" => "Email atau password salah"];
        }
        return response()->json($respon, 200);
    }

    // Mengambil data pengguna terbaru (langkah dan kurma) untuk ditampilkan di navbar
    public function get1Pengguna(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->satuPengguna($xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Data Pengguna Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Data Pengguna Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    // ============================ BERANDA ============================

    // Data beranda: kebiasaan hari ini dan jadwal hari ini
    public function getBeranda(Request $xyz)
    {
        $mx = new Mdata();
        $idPengguna = $xyz->input("id_pengguna");
        $namaHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
        $hariIni = $namaHari[date("w")]; // date("w") = 0 (Minggu) sampai 6 (Sabtu)

        $respon = [
            "kode" => "01",
            "status" => "Data Beranda",
            "data" => [
                "kebiasaan" => $mx->dataKebiasaan($idPengguna, date("Y-m-d")),
                "jadwal" => $mx->jadwalHari($idPengguna, $hariIni),
            ],
        ];
        return response()->json($respon, 200);
    }

    // ============================ KATEGORI ============================

    public function getKategori(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->dataKategori($xyz->input("id_pengguna"));
        $respon = ["kode" => "01", "status" => "Data Kategori", "data" => $dt];
        return response()->json($respon, 200);
    }

    public function addKategori(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->tambahKategori($xyz->input("id_pengguna"), $xyz->input("nama"), $xyz->input("warna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Kategori Berhasil di Tambahkan"];
        } else {
            $respon = ["kode" => "00", "status" => "Kategori Gagal di Tambahkan"];
        }
        return response()->json($respon, 200);
    }

    public function get1Kategori(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->filter1Kategori($xyz->input("id"), $xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Kategori Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Kategori Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    public function updateKategori(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->editKategori($xyz->input("id"), $xyz->input("id_pengguna"), $xyz->input("nama"), $xyz->input("warna"));
        // DB::update mengembalikan jumlah baris yang berubah. 0 berarti tidak ada perubahan.
        if ($proses >= 0) {
            $respon = ["kode" => "01", "status" => "Kategori Berhasil di Simpan"];
        } else {
            $respon = ["kode" => "00", "status" => "Kategori Gagal di Simpan"];
        }
        return response()->json($respon, 200);
    }

    public function deleteKategori(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->hapusKategori($xyz->input("id"), $xyz->input("id_pengguna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Kategori Berhasil di Hapus"];
        } else {
            $respon = ["kode" => "00", "status" => "Kategori Gagal di Hapus"];
        }
        return response()->json($respon, 200);
    }

    // ============================ KEBIASAAN ============================

    public function getKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->dataKebiasaan($xyz->input("id_pengguna"), date("Y-m-d"));
        $respon = ["kode" => "01", "status" => "Data Kebiasaan", "data" => $dt];
        return response()->json($respon, 200);
    }

    public function addKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->tambahKebiasaan(
            $xyz->input("id_pengguna"),
            $xyz->input("id_kategori") ?: null, // "" (tidak memilih kategori) disimpan sebagai NULL
            $xyz->input("nama"),
            $xyz->input("tingkat"),
            $xyz->input("keterangan")
        );
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Kebiasaan Berhasil di Tambahkan"];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan Gagal di Tambahkan"];
        }
        return response()->json($respon, 200);
    }

    public function get1Kebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->filter1Kebiasaan($xyz->input("id"), $xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Kebiasaan Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    public function updateKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->editKebiasaan(
            $xyz->input("id"),
            $xyz->input("id_pengguna"),
            $xyz->input("id_kategori") ?: null,
            $xyz->input("nama"),
            $xyz->input("tingkat"),
            $xyz->input("keterangan")
        );
        if ($proses >= 0) {
            $respon = ["kode" => "01", "status" => "Kebiasaan Berhasil di Simpan"];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan Gagal di Simpan"];
        }
        return response()->json($respon, 200);
    }

    public function deleteKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->hapusKebiasaan($xyz->input("id"), $xyz->input("id_pengguna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Kebiasaan Berhasil di Hapus"];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan Gagal di Hapus"];
        }
        return response()->json($respon, 200);
    }

    // Mencentang kebiasaan "selesai" untuk hari ini, lalu memberi langkah dan kurma
    public function selesaiKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $id = $xyz->input("id");
        $idPengguna = $xyz->input("id_pengguna");
        $hariIni = date("Y-m-d");

        // 1. Pastikan kebiasaan ini memang milik pengguna tersebut
        $kebiasaan = $mx->filter1Kebiasaan($id, $idPengguna);
        if (count($kebiasaan) == 0) {
            return response()->json(["kode" => "00", "status" => "Kebiasaan Tidak Ditemukan"], 200);
        }
        // 2. Satu kebiasaan hanya boleh dicentang sekali sehari
        if (count($mx->cekCatatan($id, $hariIni)) > 0) {
            return response()->json(["kode" => "00", "status" => "Kebiasaan ini sudah selesai hari ini"], 200);
        }
        // 3. Simpan catatan, lalu tambahkan poin sesuai tingkat kesulitan
        $mx->tambahCatatan($id, $idPengguna, $hariIni);
        $hadiah = $this->hitungHadiah($kebiasaan[0]->tingkat);
        $mx->ubahPoin($idPengguna, $hadiah[0], $hadiah[1]);

        $respon = [
            "kode" => "01",
            "status" => "Alhamdulillah! +" . $hadiah[0] . " langkah, +" . $hadiah[1] . " kurma",
            "data" => $mx->satuPengguna($idPengguna), // data terbaru untuk navbar
        ];
        return response()->json($respon, 200);
    }

    // Membatalkan centang hari ini, poinnya ditarik kembali
    public function batalKebiasaan(Request $xyz)
    {
        $mx = new Mdata();
        $id = $xyz->input("id");
        $idPengguna = $xyz->input("id_pengguna");

        $kebiasaan = $mx->filter1Kebiasaan($id, $idPengguna);
        if (count($kebiasaan) == 0) {
            return response()->json(["kode" => "00", "status" => "Kebiasaan Tidak Ditemukan"], 200);
        }
        $proses = $mx->hapusCatatan($id, date("Y-m-d"));
        if ($proses == "1") {
            $hadiah = $this->hitungHadiah($kebiasaan[0]->tingkat);
            $mx->ubahPoin($idPengguna, -$hadiah[0], -$hadiah[1]); // angka minus = dikurangi
            $respon = ["kode" => "01", "status" => "Centang dibatalkan", "data" => $mx->satuPengguna($idPengguna)];
        } else {
            $respon = ["kode" => "00", "status" => "Kebiasaan ini belum dicentang hari ini"];
        }
        return response()->json($respon, 200);
    }

    // ============================ JADWAL ============================

    public function getJadwal(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->dataJadwal($xyz->input("id_pengguna"));
        $respon = ["kode" => "01", "status" => "Data Jadwal", "data" => $dt];
        return response()->json($respon, 200);
    }

    public function addJadwal(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->tambahJadwal($xyz->input("id_pengguna"), $xyz->input("kegiatan"), $xyz->input("hari"),
            $xyz->input("jam_mulai"), $xyz->input("jam_selesai"), $xyz->input("tempat"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Jadwal Berhasil di Tambahkan"];
        } else {
            $respon = ["kode" => "00", "status" => "Jadwal Gagal di Tambahkan"];
        }
        return response()->json($respon, 200);
    }

    public function get1Jadwal(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->filter1Jadwal($xyz->input("id"), $xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Jadwal Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Jadwal Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    public function updateJadwal(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->editJadwal($xyz->input("id"), $xyz->input("id_pengguna"), $xyz->input("kegiatan"), $xyz->input("hari"),
            $xyz->input("jam_mulai"), $xyz->input("jam_selesai"), $xyz->input("tempat"));
        if ($proses >= 0) {
            $respon = ["kode" => "01", "status" => "Jadwal Berhasil di Simpan"];
        } else {
            $respon = ["kode" => "00", "status" => "Jadwal Gagal di Simpan"];
        }
        return response()->json($respon, 200);
    }

    public function deleteJadwal(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->hapusJadwal($xyz->input("id"), $xyz->input("id_pengguna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Jadwal Berhasil di Hapus"];
        } else {
            $respon = ["kode" => "00", "status" => "Jadwal Gagal di Hapus"];
        }
        return response()->json($respon, 200);
    }

    // ============================ HADIAH (Pasar) ============================

    public function getHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->dataHadiah($xyz->input("id_pengguna"));
        $respon = ["kode" => "01", "status" => "Data Hadiah", "data" => $dt];
        return response()->json($respon, 200);
    }

    public function addHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->tambahHadiah($xyz->input("id_pengguna"), $xyz->input("nama"), $xyz->input("harga"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Hadiah Berhasil di Tambahkan"];
        } else {
            $respon = ["kode" => "00", "status" => "Hadiah Gagal di Tambahkan"];
        }
        return response()->json($respon, 200);
    }

    public function get1Hadiah(Request $xyz)
    {
        $mx = new Mdata();
        $dt = $mx->filter1Hadiah($xyz->input("id"), $xyz->input("id_pengguna"));
        if (count($dt) > 0) {
            $respon = ["kode" => "01", "status" => "Hadiah Ditemukan", "data" => $dt];
        } else {
            $respon = ["kode" => "00", "status" => "Hadiah Tidak Ditemukan"];
        }
        return response()->json($respon, 200);
    }

    public function updateHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->editHadiah($xyz->input("id"), $xyz->input("id_pengguna"), $xyz->input("nama"), $xyz->input("harga"));
        if ($proses >= 0) {
            $respon = ["kode" => "01", "status" => "Hadiah Berhasil di Simpan"];
        } else {
            $respon = ["kode" => "00", "status" => "Hadiah Gagal di Simpan"];
        }
        return response()->json($respon, 200);
    }

    public function deleteHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $proses = $mx->hapusHadiah($xyz->input("id"), $xyz->input("id_pengguna"));
        if ($proses == "1") {
            $respon = ["kode" => "01", "status" => "Hadiah Berhasil di Hapus"];
        } else {
            $respon = ["kode" => "00", "status" => "Hadiah Gagal di Hapus"];
        }
        return response()->json($respon, 200);
    }

    // Menukar kurma dengan hadiah
    public function tukarHadiah(Request $xyz)
    {
        $mx = new Mdata();
        $idPengguna = $xyz->input("id_pengguna");
        $hadiah = $mx->filter1Hadiah($xyz->input("id"), $idPengguna);
        $pengguna = $mx->satuPengguna($idPengguna);

        if (count($hadiah) == 0 || count($pengguna) == 0) {
            return response()->json(["kode" => "00", "status" => "Hadiah Tidak Ditemukan"], 200);
        }
        // Kurma harus cukup untuk membayar harga hadiah
        if ($pengguna[0]->kurma < $hadiah[0]->harga) {
            return response()->json(["kode" => "00", "status" => "Kurma belum cukup"], 200);
        }
        $mx->ubahPoin($idPengguna, 0, -$hadiah[0]->harga);
        $respon = ["kode" => "01", "status" => $hadiah[0]->nama_hadiah . " berhasil ditukar", "data" => $mx->satuPengguna($idPengguna)];
        return response()->json($respon, 200);
    }

    // ============================ LAPORAN ============================

    public function getLaporan(Request $xyz)
    {
        $mx = new Mdata();
        $idPengguna = $xyz->input("id_pengguna");
        $bulan = $xyz->input("bulan"); // contoh "2026-12"
        $respon = [
            "kode" => "01",
            "status" => "Laporan Bulanan",
            "data" => [
                "harian" => $mx->laporanHarian($idPengguna, $bulan),
                "kebiasaan" => $mx->laporanKebiasaan($idPengguna, $bulan),
            ],
        ];
        return response()->json($respon, 200);
    }

    // Membuat PDF di server dengan mPDF (sama seperti cetakPelanggan di praktikum 13).
    // Dibuka dari Vue: localhost:8000/api/laporan/cetak?id_pengguna=1&bulan=2026-12
    public function cetakLaporan(Request $xyz)
    {
        $mx = new Mdata();
        $idPengguna = $xyz->input("id_pengguna");
        $bulan = $xyz->input("bulan");
        $pengguna = $mx->satuPengguna($idPengguna);
        if (count($pengguna) == 0) {
            return response()->json(["kode" => "00", "status" => "Pengguna Tidak Ditemukan"], 200);
        }

        $mpdf = new PDF(["mode" => "utf-8", "format" => "A4", "orientation" => "P", "tempDir" => storage_path("app/mpdf")]);
        $mpdf->setFooter("hal {PAGENO}");
        $mpdf->SetAuthor("Rihlah Quest");
        $mpdf->WriteHTML(view("cetaklaporan", [
            "pengguna" => $pengguna[0],
            "bulan" => $bulan,
            "dtkebiasaan" => $mx->laporanKebiasaan($idPengguna, $bulan),
            "dtharian" => $mx->laporanHarian($idPengguna, $bulan),
        ]));
        $mpdf->Output("Laporan_Rihlah_" . $bulan . ".pdf", "D"); // "D" = langsung diunduh
    }
}
