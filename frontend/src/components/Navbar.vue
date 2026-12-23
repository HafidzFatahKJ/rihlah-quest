<template>
    <nav class="app-header navbar navbar-expand">
        <div class="container-fluid">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <!-- Tombol garis tiga untuk membuka/menutup menu samping (fitur AdminLTE) -->
                    <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Menu"><i class="bi bi-list"></i></a>
                </li>
            </ul>
            <ul class="navbar-nav ms-auto align-items-center">
                <!-- Level dan bar langkah -->
                <li class="nav-item me-3 d-flex align-items-center gap-2" title="Langkah menuju level berikutnya">
                    <span class="lv">Lv {{ hitungLevel(pengguna.langkah) }}</span>
                    <div class="batang-pixel bar-nav"><div :style="{ width: sisaLangkah(pengguna.langkah) + '%' }"></div></div>
                </li>
                <!-- Jumlah kurma -->
                <li class="nav-item me-3 d-flex align-items-center gap-1" title="Kurma">
                    <img :src="'./img/kurma.svg'" class="pixel" width="20" alt="" /> {{ pengguna.kurma }}
                </li>
                <!-- Nama, gambar tunggangan, dan tombol keluar -->
                <li class="nav-item d-flex align-items-center gap-2">
                    <img :src="'./img/' + pengguna.tunggangan + '.svg'" class="pixel" width="32" alt="" />
                    <span class="d-none d-md-inline">{{ pengguna.nama }}</span>
                    <button type="button" class="btn btn-sm btn-danger ms-2" @click="keluar">Keluar</button>
                </li>
            </ul>
        </div>
    </nav>
</template>

<script setup>
    import { ref, onMounted, onUnmounted } from 'vue';
    import { useRouter } from 'vue-router';
    import { ambilPengguna, hapusPengguna, hitungLevel, sisaLangkah } from '../fungsi';

    const router = useRouter();
    // Data pengguna diambil dari localStorage (disimpan saat login)
    let pengguna = ref(ambilPengguna() ?? { nama: '', tunggangan: 'unta', langkah: 0, kurma: 0 });

    // Halaman lain mengirim event "poinberubah" setelah langkah/kurma berubah,
    // lalu fungsi ini membaca ulang localStorage supaya angka di navbar ikut berubah.
    function perbarui() {
        pengguna.value = ambilPengguna() ?? pengguna.value;
    }

    // Keluar: hapus sesi di localStorage lalu kembali ke halaman Masuk
    function keluar() {
        window.Swal.fire({
            title: "Keluar?", text: "Kamu akan kembali ke halaman masuk.",
            icon: "question", showCancelButton: true, confirmButtonText: "Ya, Keluar", cancelButtonText: "Batal"
        }).then((result) => {
            if (result.isConfirmed) {
                hapusPengguna();
                router.push('/masuk');
            }
        });
    }

    onMounted(() => { window.addEventListener('poinberubah', perbarui); });
    onUnmounted(() => { window.removeEventListener('poinberubah', perbarui); });
</script>

<style scoped>
    .lv { font: 10px var(--judul); }
    .bar-nav { width: 90px; height: 14px; }
</style>
