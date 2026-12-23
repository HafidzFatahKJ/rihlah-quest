// fungsi.js berisi fungsi-fungsi kecil yang dipakai di banyak halaman
// (sama seperti fungsi.js di praktikum yang berisi getZodiak, getShio, dll).

// Alamat dasar API Laravel. Semua halaman memakai variabel ini.
export const urlAPI = "http://localhost:8000/api/";

// ===================== SESI LOGIN (Offline Storage / localStorage) =====================
// Materi teori 7: localStorage menyimpan data di browser, tidak hilang walau aplikasi ditutup.

// Menyimpan data pengguna setelah berhasil masuk. Objek diubah jadi teks dengan JSON.stringify
export function simpanPengguna(pengguna) {
    localStorage.setItem("pengguna", JSON.stringify(pengguna));
}

// Mengambil data pengguna. Teks diubah lagi jadi objek dengan JSON.parse.
// Jika belum login, hasilnya null.
export function ambilPengguna() {
    let teks = localStorage.getItem("pengguna");
    if (teks == null) {
        return null;
    }
    return JSON.parse(teks);
}

// Menghapus data pengguna (dipakai saat keluar / logout)
export function hapusPengguna() {
    localStorage.removeItem("pengguna");
}

// ===================== CLIENT HANDLER (fetch ke API) =====================
// Materi teori 9: mengirim data ke API dengan method POST dalam bentuk JSON.
// Contoh: let hasil = await kirimData("getkebiasaan", {id_pengguna: 1});
export async function kirimData(alamat, data) {
    try {
        let respon = await fetch(urlAPI + alamat, {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify(data)
        });
        if (!respon.ok) throw new Error(`HTTP error! Status: ${respon.status}`);
        return await respon.json();
    } catch (error) {
        console.error("Gagal menghubungi server:", error);
        // Balasan tiruan supaya halaman tetap bisa menampilkan pesan gagal
        return { kode: "00", status: "Server tidak merespons. Pastikan backend Laravel dan MySQL sudah dinyalakan." };
    }
}

// ===================== PERHITUNGAN PERMAINAN =====================

// Level naik setiap 100 langkah. Math.floor membulatkan ke bawah.
// Contoh: 0-99 langkah = level 1, 100-199 = level 2, 1450 = level 15.
export function hitungLevel(langkah) {
    return Math.floor(langkah / 100) + 1;
}

// Sisa langkah di level sekarang (0 sampai 99), dipakai untuk lebar bar
export function sisaLangkah(langkah) {
    return langkah % 100;
}

// Hadiah per tingkat kesulitan (harus sama dengan fungsi hitungHadiah di Laravel)
export function hadiahTingkat(tingkat) {
    if (tingkat == "mudah") return "+10 langkah, +5 kurma";
    if (tingkat == "sulit") return "+30 langkah, +15 kurma";
    return "+20 langkah, +10 kurma";
}

// ===================== TANGGAL =====================

export const daftarHari = ["Minggu", "Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu"];
export const daftarBulan = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

// Contoh hasil: "Sabtu, 19 Desember 2026"
export function tanggalHariIni() {
    let d = new Date();
    return daftarHari[d.getDay()] + ", " + d.getDate() + " " + daftarBulan[d.getMonth()] + " " + d.getFullYear();
}

// Contoh hasil: "2026-12". padStart(2, "0") mengubah 9 menjadi "09"
export function bulanIni() {
    let d = new Date();
    return d.getFullYear() + "-" + String(d.getMonth() + 1).padStart(2, "0");
}
