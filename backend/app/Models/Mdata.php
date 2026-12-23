<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

// Model Mdata: semua perintah SQL ke database ada di sini (sama seperti praktikum).
// Tanda ? adalah "parameter binding": nilainya diisi dari array di belakangnya.
// Cara ini mencegah SQL injection (isian form yang berisi perintah SQL jahat).
// Hampir setiap query memakai "id_pengguna = ?" supaya pengguna hanya bisa
// melihat dan mengubah datanya sendiri.
class Mdata extends Model
{
    // ============================ PENGGUNA ============================

    // Mencari akun berdasarkan email (dipakai saat login dan daftar)
    public function cariEmail($email)
    {
        $dt = DB::select("SELECT * FROM pengguna WHERE email = ?", [$email]);
        return $dt;
    }

    // Menambah akun baru. Langkah dan kurma otomatis 0 (nilai default tabel)
    public function tambahPengguna($nama, $email, $password, $tunggangan)
    {
        $dt = DB::insert("INSERT INTO pengguna (nama, email, password, tunggangan) VALUES (?, ?, ?, ?)", [$nama, $email, $password, $tunggangan]);
        return $dt;
    }

    // Mengambil 1 pengguna tanpa kolom password (aman untuk dikirim ke frontend)
    public function satuPengguna($id)
    {
        $dt = DB::select("SELECT id_pengguna, nama, email, tunggangan, langkah, kurma FROM pengguna WHERE id_pengguna = ?", [$id]);
        return $dt;
    }

    // Menambah (atau mengurangi, jika angkanya minus) langkah dan kurma pengguna.
    // GREATEST(..., 0) menjaga supaya nilainya tidak pernah di bawah 0.
    public function ubahPoin($id, $langkah, $kurma)
    {
        $dt = DB::update("UPDATE pengguna SET langkah = GREATEST(langkah + ?, 0), kurma = GREATEST(kurma + ?, 0) WHERE id_pengguna = ?", [$langkah, $kurma, $id]);
        return $dt;
    }

    // ============================ KATEGORI ============================

    public function dataKategori($idPengguna)
    {
        $dt = DB::select("SELECT * FROM kategori WHERE id_pengguna = ? ORDER BY nama_kategori", [$idPengguna]);
        return $dt;
    }

    public function tambahKategori($idPengguna, $nama, $warna)
    {
        $dt = DB::insert("INSERT INTO kategori (id_pengguna, nama_kategori, warna) VALUES (?, ?, ?)", [$idPengguna, $nama, $warna]);
        return $dt;
    }

    public function filter1Kategori($id, $idPengguna)
    {
        $dt = DB::select("SELECT * FROM kategori WHERE id_kategori = ? AND id_pengguna = ?", [$id, $idPengguna]);
        return $dt;
    }

    public function editKategori($id, $idPengguna, $nama, $warna)
    {
        $dt = DB::update("UPDATE kategori SET nama_kategori = ?, warna = ? WHERE id_kategori = ? AND id_pengguna = ?", [$nama, $warna, $id, $idPengguna]);
        return $dt;
    }

    public function hapusKategori($id, $idPengguna)
    {
        // Kebiasaan yang memakai kategori ini tidak ikut terhapus, kategorinya saja dikosongkan
        DB::update("UPDATE kebiasaan SET id_kategori = NULL WHERE id_kategori = ? AND id_pengguna = ?", [$id, $idPengguna]);
        $dt = DB::delete("DELETE FROM kategori WHERE id_kategori = ? AND id_pengguna = ?", [$id, $idPengguna]);
        return $dt;
    }

    // ============================ KEBIASAAN ============================

    // Daftar kebiasaan + nama kategori (JOIN) + status sudah selesai hari ini atau belum.
    // LEFT JOIN dipakai supaya kebiasaan tanpa kategori tetap muncul.
    public function dataKebiasaan($idPengguna, $tanggal)
    {
        $dt = DB::select("SELECT k.*, c.nama_kategori, c.warna,
                (SELECT COUNT(*) FROM catatan t WHERE t.id_kebiasaan = k.id_kebiasaan AND t.tanggal = ?) AS selesai
            FROM kebiasaan k
            LEFT JOIN kategori c ON c.id_kategori = k.id_kategori
            WHERE k.id_pengguna = ?
            ORDER BY k.id_kebiasaan", [$tanggal, $idPengguna]);
        return $dt;
    }

    public function tambahKebiasaan($idPengguna, $idKategori, $nama, $tingkat, $keterangan)
    {
        $dt = DB::insert("INSERT INTO kebiasaan (id_pengguna, id_kategori, nama_kebiasaan, tingkat, keterangan) VALUES (?, ?, ?, ?, ?)", [$idPengguna, $idKategori, $nama, $tingkat, $keterangan]);
        return $dt;
    }

    public function filter1Kebiasaan($id, $idPengguna)
    {
        $dt = DB::select("SELECT * FROM kebiasaan WHERE id_kebiasaan = ? AND id_pengguna = ?", [$id, $idPengguna]);
        return $dt;
    }

    public function editKebiasaan($id, $idPengguna, $idKategori, $nama, $tingkat, $keterangan)
    {
        $dt = DB::update("UPDATE kebiasaan SET id_kategori = ?, nama_kebiasaan = ?, tingkat = ?, keterangan = ? WHERE id_kebiasaan = ? AND id_pengguna = ?", [$idKategori, $nama, $tingkat, $keterangan, $id, $idPengguna]);
        return $dt;
    }

    public function hapusKebiasaan($id, $idPengguna)
    {
        // Catatan milik kebiasaan ini dihapus dulu, baru kebiasaannya
        DB::delete("DELETE FROM catatan WHERE id_kebiasaan = ? AND id_pengguna = ?", [$id, $idPengguna]);
        $dt = DB::delete("DELETE FROM kebiasaan WHERE id_kebiasaan = ? AND id_pengguna = ?", [$id, $idPengguna]);
        return $dt;
    }

    // ============================ CATATAN (centang selesai) ============================

    // Mengecek apakah kebiasaan sudah dicentang pada tanggal tertentu
    public function cekCatatan($idKebiasaan, $tanggal)
    {
        $dt = DB::select("SELECT * FROM catatan WHERE id_kebiasaan = ? AND tanggal = ?", [$idKebiasaan, $tanggal]);
        return $dt;
    }

    public function tambahCatatan($idKebiasaan, $idPengguna, $tanggal)
    {
        $dt = DB::insert("INSERT INTO catatan (id_kebiasaan, id_pengguna, tanggal) VALUES (?, ?, ?)", [$idKebiasaan, $idPengguna, $tanggal]);
        return $dt;
    }

    public function hapusCatatan($idKebiasaan, $tanggal)
    {
        $dt = DB::delete("DELETE FROM catatan WHERE id_kebiasaan = ? AND tanggal = ?", [$idKebiasaan, $tanggal]);
        return $dt;
    }

    // ============================ JADWAL ============================

    // FIELD() mengurutkan hari sesuai urutan Senin..Minggu, bukan urutan abjad
    public function dataJadwal($idPengguna)
    {
        $dt = DB::select("SELECT * FROM jadwal WHERE id_pengguna = ?
            ORDER BY FIELD(hari, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'), jam_mulai", [$idPengguna]);
        return $dt;
    }

    // Jadwal pada satu hari saja (dipakai di Beranda untuk "jadwal hari ini")
    public function jadwalHari($idPengguna, $hari)
    {
        $dt = DB::select("SELECT * FROM jadwal WHERE id_pengguna = ? AND hari = ? ORDER BY jam_mulai", [$idPengguna, $hari]);
        return $dt;
    }

    public function tambahJadwal($idPengguna, $kegiatan, $hari, $jamMulai, $jamSelesai, $tempat)
    {
        $dt = DB::insert("INSERT INTO jadwal (id_pengguna, kegiatan, hari, jam_mulai, jam_selesai, tempat) VALUES (?, ?, ?, ?, ?, ?)", [$idPengguna, $kegiatan, $hari, $jamMulai, $jamSelesai, $tempat]);
        return $dt;
    }

    public function filter1Jadwal($id, $idPengguna)
    {
        $dt = DB::select("SELECT * FROM jadwal WHERE id_jadwal = ? AND id_pengguna = ?", [$id, $idPengguna]);
        return $dt;
    }

    public function editJadwal($id, $idPengguna, $kegiatan, $hari, $jamMulai, $jamSelesai, $tempat)
    {
        $dt = DB::update("UPDATE jadwal SET kegiatan = ?, hari = ?, jam_mulai = ?, jam_selesai = ?, tempat = ? WHERE id_jadwal = ? AND id_pengguna = ?", [$kegiatan, $hari, $jamMulai, $jamSelesai, $tempat, $id, $idPengguna]);
        return $dt;
    }

    public function hapusJadwal($id, $idPengguna)
    {
        $dt = DB::delete("DELETE FROM jadwal WHERE id_jadwal = ? AND id_pengguna = ?", [$id, $idPengguna]);
        return $dt;
    }

    // ============================ HADIAH (Pasar) ============================

    public function dataHadiah($idPengguna)
    {
        $dt = DB::select("SELECT * FROM hadiah WHERE id_pengguna = ? ORDER BY harga", [$idPengguna]);
        return $dt;
    }

    public function tambahHadiah($idPengguna, $nama, $harga)
    {
        $dt = DB::insert("INSERT INTO hadiah (id_pengguna, nama_hadiah, harga) VALUES (?, ?, ?)", [$idPengguna, $nama, $harga]);
        return $dt;
    }

    public function filter1Hadiah($id, $idPengguna)
    {
        $dt = DB::select("SELECT * FROM hadiah WHERE id_hadiah = ? AND id_pengguna = ?", [$id, $idPengguna]);
        return $dt;
    }

    public function editHadiah($id, $idPengguna, $nama, $harga)
    {
        $dt = DB::update("UPDATE hadiah SET nama_hadiah = ?, harga = ? WHERE id_hadiah = ? AND id_pengguna = ?", [$nama, $harga, $id, $idPengguna]);
        return $dt;
    }

    public function hapusHadiah($id, $idPengguna)
    {
        $dt = DB::delete("DELETE FROM hadiah WHERE id_hadiah = ? AND id_pengguna = ?", [$id, $idPengguna]);
        return $dt;
    }

    // ============================ LAPORAN ============================

    // Jumlah kebiasaan selesai per tanggal dalam 1 bulan. $bulan formatnya "2026-12".
    // LIKE '2026-12%' artinya semua tanggal yang diawali 2026-12.
    public function laporanHarian($idPengguna, $bulan)
    {
        $dt = DB::select("SELECT tanggal, COUNT(*) AS jumlah FROM catatan
            WHERE id_pengguna = ? AND tanggal LIKE ? GROUP BY tanggal ORDER BY tanggal", [$idPengguna, $bulan . '%']);
        return $dt;
    }

    // Jumlah selesai per kebiasaan dalam 1 bulan
    public function laporanKebiasaan($idPengguna, $bulan)
    {
        $dt = DB::select("SELECT k.nama_kebiasaan, k.tingkat, c.nama_kategori, COUNT(t.id_catatan) AS jumlah
            FROM kebiasaan k
            LEFT JOIN kategori c ON c.id_kategori = k.id_kategori
            LEFT JOIN catatan t ON t.id_kebiasaan = k.id_kebiasaan AND t.tanggal LIKE ?
            WHERE k.id_pengguna = ?
            GROUP BY k.id_kebiasaan, k.nama_kebiasaan, k.tingkat, c.nama_kategori
            ORDER BY jumlah DESC", [$bulan . '%', $idPengguna]);
        return $dt;
    }
}
