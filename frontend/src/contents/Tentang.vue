<template>
    <div class="app-content-header">
        <div class="container-fluid"><h1 class="mb-0 fs-3">Tentang Rihlah Quest</h1></div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-7">
                    <div class="card mb-4">
                        <div class="card-header"><h3 class="card-title">Cara Bermain</h3></div>
                        <div class="card-body">
                            <p><b>Rihlah</b> artinya perjalanan. Setiap kebiasaan baik yang selesai membuat kafilahmu maju menuju oase.</p>
                            <ul>
                                <li>Centang kebiasaan di Beranda untuk mendapat <b>langkah</b> dan <b>kurma</b>.</li>
                                <li>Setiap 100 langkah, level naik 1.</li>
                                <li>Kurma bisa ditukar dengan hadiah buatanmu sendiri di <b>Pasar</b>.</li>
                                <li>Lihat perkembanganmu setiap bulan di <b>Laporan</b>.</li>
                            </ul>
                            <p class="mb-0">"Amalan yang paling dicintai Allah adalah yang terus-menerus dikerjakan walaupun sedikit." (HR. Bukhari dan Muslim)</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card mb-4">
                        <div class="card-header"><h3 class="card-title">Identitas</h3></div>
                        <div class="card-body">
                            <p class="mb-1">Nama: Hafidz Fatah Kamaluddin Jabbar</p>
                            <p class="mb-1">Kelas: IF-B Semester 3</p>
                            <p class="mb-1">Mata Kuliah: Pemrograman Platform Desktop</p>
                            <p class="mb-0">Dosen: Moh. Anshori Aris Widya, M.Kom</p>
                        </div>
                    </div>
                    <div class="card">
                        <div class="card-header"><h3 class="card-title">Status API</h3></div>
                        <div class="card-body"><p class="mb-0">{{ statusAPI }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { ref, onMounted } from 'vue';
    import { urlAPI } from '../fungsi';

    let statusAPI = ref("Memeriksa...");

    // Contoh fetch dengan method GET (materi teori 9)
    async function cekStatus() {
        try {
            let respon = await fetch(urlAPI + "cekstatus");
            let hasil = await respon.json();
            statusAPI.value = hasil.status;
        } catch (error) {
            statusAPI.value = "API tidak terhubung. Nyalakan backend Laravel dulu.";
        }
    }

    onMounted(() => {
        cekStatus();
    });
</script>
