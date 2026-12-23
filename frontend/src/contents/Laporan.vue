<template>
    <div class="app-content-header">
        <div class="container-fluid d-flex flex-wrap gap-2 align-items-end">
            <div class="me-auto">
                <h1 class="mb-0 fs-3">Laporan Perjalanan</h1>
                <p class="keterangan mb-0">Rekap kebiasaan yang selesai dalam satu bulan.</p>
            </div>
            <!-- Pilih bulan. @change: saat bulan diganti, data diambil ulang -->
            <input type="month" class="form-control" style="width: 13rem" v-model="bulan" @change="ambilData" />
            <button type="button" class="btn btn-info" @click="cetakClient"><i class="bi bi-file-earmark-pdf"></i> PDF Client</button>
            <button type="button" class="btn btn-warning" @click="cetakServer"><i class="bi bi-printer"></i> PDF Server</button>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-lg-6 col-12">
                    <div class="small-box text-bg-primary">
                        <div class="inner"><h3>{{ totalSelesai }}</h3><p>Total kebiasaan selesai</p></div>
                    </div>
                </div>
                <div class="col-lg-6 col-12">
                    <div class="small-box text-bg-success">
                        <div class="inner"><h3>{{ dtharian.length }}</h3><p>Hari aktif</p></div>
                    </div>
                </div>
            </div>

            <!-- Grafik Highcharts digambar di dalam div ini -->
            <div class="card mb-4">
                <div class="card-header"><h3 class="card-title">Kebiasaan Selesai per Tanggal</h3></div>
                <div class="card-body"><div id="grafik" style="height: 320px"></div></div>
            </div>

            <div class="card mb-4">
                <div class="card-header"><h3 class="card-title">Rekap per Kebiasaan</h3></div>
                <div class="card-body table-responsive">
                    <table class="table mb-0">
                        <thead>
                            <tr><th>No</th><th>Kebiasaan</th><th>Kategori</th><th>Tingkat</th><th>Selesai</th></tr>
                        </thead>
                        <tbody>
                            <!-- index dimulai dari 0, jadi ditambah 1 untuk nomor urut -->
                            <tr v-for="(k, index) in dtkebiasaan" :key="index">
                                <td>{{ index + 1 }}</td>
                                <td>{{ k.nama_kebiasaan }}</td>
                                <td>{{ k.nama_kategori ?? '-' }}</td>
                                <td>{{ k.tingkat }}</td>
                                <td>{{ k.jumlah }} kali</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Tempat isi PDF client (disembunyikan, hanya dipakai html2pdf) -->
        <div hidden>
            <div id="blokcetak" v-html="kontencetak" style="color: #000; background-color: #fff;"></div>
        </div>
    </div>
</template>

<script setup>
    import { ref, computed, onMounted, nextTick } from 'vue';
    import { ambilPengguna, kirimData, bulanIni, urlAPI } from '../fungsi';

    let pengguna = ambilPengguna();
    let bulan = ref(bulanIni());      // bulan yang dipilih, contoh "2026-12"
    let dtharian = ref([]);           // [{tanggal, jumlah}, ...]
    let dtkebiasaan = ref([]);        // [{nama_kebiasaan, jumlah, ...}, ...]
    let kontencetak = ref("");

    // Menjumlahkan semua angka "jumlah" dengan perulangan for (materi teori 5)
    let totalSelesai = computed(() => {
        let total = 0;
        for (let h of dtharian.value) {
            total = total + h.jumlah;
        }
        return total;
    });

    async function ambilData() {
        let hasil = await kirimData("getlaporan", { id_pengguna: pengguna.id_pengguna, bulan: bulan.value });
        if (hasil.kode == "01") {
            dtharian.value = hasil.data.harian;
            dtkebiasaan.value = hasil.data.kebiasaan;
            gambarGrafik();
        }
    }

    // Menggambar grafik kolom dengan Highcharts (materi teori 6: library JS)
    function gambarGrafik() {
        // Jumlah hari dalam bulan itu. new Date(tahun, bulan, 0) = tanggal terakhir bulan tersebut
        let tahun = parseInt(bulan.value.substring(0, 4));
        let bln = parseInt(bulan.value.substring(5, 7));
        let jumlahHari = new Date(tahun, bln, 0).getDate();

        // Siapkan label tanggal 1..akhir bulan dan nilainya (awalnya 0 semua)
        let label = [];
        let nilai = [];
        for (let i = 1; i <= jumlahHari; i++) {
            label.push(i);
            nilai.push(0);
        }
        // Isi nilai sesuai data dari database. "2026-12-05" -> tanggal 5 -> posisi ke-4 (index mulai 0)
        for (let h of dtharian.value) {
            let tgl = parseInt(h.tanggal.substring(8, 10));
            nilai[tgl - 1] = h.jumlah;
        }

        Highcharts.chart('grafik', {
            chart: { type: 'column', backgroundColor: 'transparent' },
            title: { text: null },
            palette: { colorScheme: 'light' },   // tidak ikut mode gelap Windows
            credits: { enabled: false },
            xAxis: { categories: label, title: { text: 'Tanggal' } },
            yAxis: { title: { text: 'Kebiasaan selesai' }, allowDecimals: false },
            series: [{ name: 'Selesai', data: nilai, color: '#2c7c5c' }]
        });
    }

    // PDF Client: dibuat di browser dengan html2pdf (sama seperti cetakDinamis di praktikum)
    async function cetakClient() {
        let isi = `<h2 style="text-align: center;">Laporan Perjalanan Rihlah Quest</h2>
        <p>Nama: ${pengguna.nama}<br>Bulan: ${bulan.value}<br>Total selesai: ${totalSelesai.value} kebiasaan</p>
        <table class="tabelku" style="border-collapse: collapse; width: 100%">
            <tr>
                <td class="tabelku warna">No</td>
                <td class="tabelku warna">Kebiasaan</td>
                <td class="tabelku warna">Kategori</td>
                <td class="tabelku warna">Tingkat</td>
                <td class="tabelku warna">Selesai</td>
            </tr>`;
        let no = 1;
        for (let k of dtkebiasaan.value) {
            isi += `<tr>
                <td class="tabelku">${no}</td>
                <td class="tabelku">${k.nama_kebiasaan}</td>
                <td class="tabelku">${k.nama_kategori ?? '-'}</td>
                <td class="tabelku">${k.tingkat}</td>
                <td class="tabelku">${k.jumlah} kali</td>
            </tr>`;
            no++;
        }
        isi += `</table>`;
        let el = document.getElementById("blokcetak");
        kontencetak.value = isi;
        await nextTick(); // tunggu v-html selesai ditampilkan sebelum diambil html2pdf
        html2pdf().set({
            margin: 1,
            html2canvas: { scale: 2 },
            jsPDF: { unit: "cm", format: "a4", orientation: "P" }
        }).from(el).save("laporan_" + bulan.value + ".pdf");
    }

    // PDF Server: dibuat Laravel dengan mPDF, dibuka di jendela baru (sama seperti cetakOnline)
    function cetakServer() {
        window.open(urlAPI + "laporan/cetak?id_pengguna=" + pengguna.id_pengguna + "&bulan=" + bulan.value);
    }

    onMounted(() => {
        ambilData();
    });
</script>

<style>
    .tabelku { border: 1px solid; padding: 5px; }
    .warna { background-color: #5a3418; color: white; }
</style>
