<template>
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Assalamu'alaikum, {{ pengguna.nama }}</h1>
            <p class="keterangan mb-0">{{ tanggalHariIni() }}</p>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <!-- Kotak ringkasan (small-box AdminLTE) -->
            <div class="row">
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-primary">
                        <div class="inner"><h3>{{ jumlahSelesai }} / {{ dtkebiasaan.length }}</h3><p>Kebiasaan selesai hari ini</p></div>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-success">
                        <div class="inner"><h3>Level {{ hitungLevel(pengguna.langkah) }}</h3><p>{{ pengguna.langkah }} langkah</p></div>
                    </div>
                </div>
                <div class="col-lg-4 col-12">
                    <div class="small-box text-bg-warning">
                        <div class="inner"><h3>{{ pengguna.kurma }}</h3><p>Kurma</p></div>
                    </div>
                </div>
            </div>

            <!-- Adegan perjalanan: tunggangan maju sesuai persen kebiasaan yang selesai -->
            <div class="adegan mb-4">
                <img :src="'./img/pohon.svg'" class="pixel pohon-kiri" width="64" alt="" />
                <img :src="'./img/pohon.svg'" class="pixel oase" width="64" alt="" />
                <img :src="'./img/kemah.svg'" class="pixel kemah" width="64" alt="" />
                <img :src="'./img/' + pengguna.tunggangan + '.svg'" class="pixel tunggangan" width="64" alt="" :style="{ left: (5 + persenSelesai * 0.7) + '%' }" />
                <p class="pesan">{{ pesanPerjalanan }}</p>
            </div>

            <div class="row">
                <!-- Daftar kebiasaan hari ini dengan tombol centang -->
                <div class="col-lg-7">
                    <div class="card mb-4">
                        <div class="card-header"><h3 class="card-title">Kebiasaan Hari Ini</h3></div>
                        <div class="card-body">
                            <p v-if="dtkebiasaan.length == 0">Belum ada kebiasaan. <RouterLink to="/kebiasaan">Tambah kebiasaan</RouterLink></p>
                            <!-- v-for: mengulang tombol untuk setiap kebiasaan -->
                            <button v-for="k in dtkebiasaan" :key="k.id_kebiasaan" type="button" class="centang" :class="{ sudah: k.selesai > 0 }" @click="centang(k)">
                                <span class="kotak"></span>
                                <span class="flex-grow-1">
                                    <b>{{ k.nama_kebiasaan }}</b><br />
                                    <small>{{ k.nama_kategori ?? 'Tanpa kategori' }} &middot; {{ hadiahTingkat(k.tingkat) }}</small>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>
                <!-- Jadwal hari ini -->
                <div class="col-lg-5">
                    <div class="card mb-4">
                        <div class="card-header"><h3 class="card-title">Jadwal Hari Ini</h3></div>
                        <div class="card-body">
                            <p v-if="dtjadwal.length == 0" class="mb-0">Tidak ada jadwal hari ini.</p>
                            <p v-for="j in dtjadwal" :key="j.id_jadwal" class="mb-1">
                                <b>{{ j.jam_mulai }} - {{ j.jam_selesai }}</b> {{ j.kegiatan }}
                            </p>
                        </div>
                    </div>
                    <div class="card card-body kutipan">
                        "Amalan yang paling dicintai Allah adalah yang terus-menerus dikerjakan walaupun sedikit." (HR. Bukhari dan Muslim)
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { ref, computed, onMounted } from 'vue';
    import { ambilPengguna, simpanPengguna, kirimData, hitungLevel, hadiahTingkat, tanggalHariIni } from '../fungsi';

    let pengguna = ref(ambilPengguna());
    let dtkebiasaan = ref([]);
    let dtjadwal = ref([]);

    // computed: nilai yang dihitung otomatis ulang setiap data berubah
    // filter: mengambil kebiasaan yang kolom "selesai"-nya lebih dari 0
    let jumlahSelesai = computed(() => dtkebiasaan.value.filter(k => k.selesai > 0).length);

    // Persen kebiasaan selesai (0 - 100). Jika belum ada kebiasaan, hasilnya 0.
    let persenSelesai = computed(() => {
        if (dtkebiasaan.value.length == 0) return 0;
        return Math.round(jumlahSelesai.value / dtkebiasaan.value.length * 100);
    });

    // Pesan di bawah adegan, berbeda tergantung kondisi (materi if-else)
    let pesanPerjalanan = computed(() => {
        if (dtkebiasaan.value.length == 0) {
            return "Belum ada kebiasaan. Kafilah beristirahat dulu.";
        } else if (persenSelesai.value == 100) {
            return "Alhamdulillah, kafilah tiba di oase! Semua kebiasaan hari ini selesai.";
        } else {
            return "Perjalanan menuju oase: " + jumlahSelesai.value + " dari " + dtkebiasaan.value.length + " kebiasaan selesai.";
        }
    });

    // Mengambil kebiasaan dan jadwal hari ini dari API
    async function ambilData() {
        let hasil = await kirimData("getberanda", { id_pengguna: pengguna.value.id_pengguna });
        if (hasil.kode == "01") {
            dtkebiasaan.value = hasil.data.kebiasaan;
            dtjadwal.value = hasil.data.jadwal;
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    // Klik kebiasaan: jika belum selesai -> centang, jika sudah -> batalkan
    async function centang(k) {
        let alamat = k.selesai > 0 ? "batalkebiasaan" : "selesaikebiasaan";
        let hasil = await kirimData(alamat, { id: k.id_kebiasaan, id_pengguna: pengguna.value.id_pengguna });
        if (hasil.kode == "01") {
            // Simpan langkah & kurma terbaru, lalu beri tahu Navbar supaya ikut diperbarui
            simpanPengguna(hasil.data[0]);
            pengguna.value = hasil.data[0];
            window.dispatchEvent(new Event('poinberubah'));
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status, timer: 1500, showConfirmButton: false });
            ambilData();
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    // onMounted: dijalankan sekali saat halaman pertama kali tampil
    onMounted(() => {
        ambilData();
    });
</script>

<style scoped>
    /* Adegan gurun: langit malam di atas, pasir di bawah */
    .adegan { position: relative; height: 230px; overflow: hidden; border: 4px solid var(--tinta); background: linear-gradient(#1e1a48 0 55%, #d9a860 55%); }
    .adegan .pixel { position: absolute; bottom: 70px; }
    .pohon-kiri { left: 1%; }
    .oase { right: 12%; }
    .kemah { right: 2%; }
    .tunggangan { transition: left 0.8s; }
    .pesan { position: absolute; left: 10px; right: 10px; bottom: 8px; margin: 0; max-width: none; padding: 8px 12px; background: var(--malam); color: var(--kertas); border: 3px solid var(--kertas); font-size: 20px; }

    /* Tombol centang kebiasaan */
    .centang { width: 100%; display: flex; align-items: center; gap: 12px; margin-bottom: 8px; padding: 8px 12px; text-align: left; background: #fffaf0; border: 3px solid var(--tinta); color: var(--tinta); font: 21px/1.1 var(--isi); cursor: pointer; }
    .centang:hover { background: #fff2cc; }
    .kotak { flex: none; width: 24px; height: 24px; border: 3px solid var(--tinta); background: var(--kertas); }
    .sudah .kotak { background: var(--hijau); }
    .sudah b { text-decoration: line-through; }
    .kutipan { border-left: 10px solid var(--hijau) !important; }
</style>
