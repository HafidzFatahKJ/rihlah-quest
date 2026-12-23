<template>
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Pasar</h1>
            <p class="keterangan mb-0">Buat hadiah untuk dirimu sendiri, lalu tukar dengan kurma. Kurma kamu: <b>{{ pengguna.kurma }}</b></p>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title me-auto">Lapak Hadiah</h3>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modaltambah"><i class="bi bi-plus-lg"></i> Tambah</button>
                </div>
                <div class="card-body">
                    <p v-if="dthadiah.length == 0">Lapak masih kosong.</p>
                    <div class="row g-3">
                        <!-- Satu kartu untuk setiap hadiah -->
                        <div class="col-sm-6 col-xl-4" v-for="h in dthadiah" :key="h.id_hadiah">
                            <div class="lapak">
                                <img :src="'./img/bintang.svg'" class="pixel" width="48" alt="" />
                                <h4 class="judul">{{ h.nama_hadiah }}</h4>
                                <p class="mb-2">{{ h.harga }} kurma</p>
                                <!-- Tombol Tukar tidak bisa diklik (disabled) jika kurma kurang -->
                                <button type="button" class="btn btn-warning btn-sm w-100 mb-2" :disabled="pengguna.kurma < h.harga" @click="tukar(h)">Tukar</button>
                                <div class="btn-group w-100">
                                    <button type="button" class="btn btn-sm btn-primary" @click="filterdata(h.id_hadiah)">Edit</button>
                                    <button type="button" class="btn btn-sm btn-danger" @click="hapus(h.id_hadiah)">Hapus</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="modaltambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Hadiah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label" for="txtnama">Nama Hadiah</label><input type="text" class="form-control" id="txtnama" /></div>
                    <div class="mb-2"><label class="form-label" for="txtharga">Harga (kurma)</label><input type="number" class="form-control" id="txtharga" min="1" /></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" @click="tambahdata">Simpan Data</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Edit Data -->
    <div class="modal fade" id="modaledit" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Hadiah</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="txtidedit" />
                    <div class="mb-2"><label class="form-label" for="txtnamaedit">Nama Hadiah</label><input type="text" class="form-control" id="txtnamaedit" /></div>
                    <div class="mb-2"><label class="form-label" for="txthargaedit">Harga (kurma)</label><input type="number" class="form-control" id="txthargaedit" min="1" /></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="button" class="btn btn-primary" @click="updatedata">Simpan</button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
    import { ref, onMounted } from 'vue';
    import { ambilPengguna, simpanPengguna, kirimData } from '../fungsi';

    let pengguna = ref(ambilPengguna());
    let dthadiah = ref([]);

    async function ambilData() {
        let hasil = await kirimData("gethadiah", { id_pengguna: pengguna.value.id_pengguna });
        dthadiah.value = hasil.data ?? [];
    }

    function tutupModal(id) {
        window.bootstrap.Modal.getOrCreateInstance(document.getElementById(id)).hide();
    }

    async function tambahdata() {
        let dataBaru = {
            id_pengguna: pengguna.value.id_pengguna,
            nama: document.getElementById("txtnama").value,
            harga: parseInt(document.getElementById("txtharga").value) // parseInt: teks "60" diubah jadi angka 60
        };
        // isNaN = "is Not a Number", benar jika harga kosong atau bukan angka
        if (dataBaru.nama == "" || isNaN(dataBaru.harga) || dataBaru.harga < 1) {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nama dan harga (minimal 1) wajib diisi' });
            return;
        }
        let hasil = await kirimData("addhadiah", dataBaru);
        if (hasil.kode == "01") {
            tutupModal("modaltambah");
            document.getElementById("txtnama").value = "";
            document.getElementById("txtharga").value = "";
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status });
            ambilData();
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    async function filterdata(id) {
        let hasil = await kirimData("get1hadiah", { id: id, id_pengguna: pengguna.value.id_pengguna });
        if (hasil.kode == "01") {
            let d = hasil.data[0];
            document.getElementById("txtidedit").value = d.id_hadiah;
            document.getElementById("txtnamaedit").value = d.nama_hadiah;
            document.getElementById("txthargaedit").value = d.harga;
            window.bootstrap.Modal.getOrCreateInstance(document.getElementById("modaledit")).show();
        }
    }

    async function updatedata() {
        let dataEdit = {
            id: document.getElementById("txtidedit").value,
            id_pengguna: pengguna.value.id_pengguna,
            nama: document.getElementById("txtnamaedit").value,
            harga: parseInt(document.getElementById("txthargaedit").value)
        };
        if (dataEdit.nama == "" || isNaN(dataEdit.harga) || dataEdit.harga < 1) {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nama dan harga (minimal 1) wajib diisi' });
            return;
        }
        let hasil = await kirimData("updatehadiah", dataEdit);
        if (hasil.kode == "01") {
            tutupModal("modaledit");
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status });
            ambilData();
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    function hapus(id) {
        window.Swal.fire({
            title: "Apakah Anda Yakin?", text: "Hadiah akan dihapus dari lapak!",
            icon: "warning", showCancelButton: true, confirmButtonText: "Ya, Hapus!", cancelButtonText: "Batal"
        }).then(async (result) => {
            if (result.isConfirmed) {
                let hasil = await kirimData("deletehadiah", { id: id, id_pengguna: pengguna.value.id_pengguna });
                if (hasil.kode == "01") {
                    window.Swal.fire("Terhapus!", hasil.status, "success");
                    ambilData();
                }
            }
        });
    }

    // Menukar kurma dengan hadiah, setelah dikonfirmasi
    function tukar(h) {
        window.Swal.fire({
            title: "Tukar Hadiah?", text: "Tukar " + h.harga + " kurma dengan " + h.nama_hadiah + "?",
            icon: "question", showCancelButton: true, confirmButtonText: "Ya, Tukar", cancelButtonText: "Batal"
        }).then(async (result) => {
            if (result.isConfirmed) {
                let hasil = await kirimData("tukarhadiah", { id: h.id_hadiah, id_pengguna: pengguna.value.id_pengguna });
                if (hasil.kode == "01") {
                    // Simpan kurma terbaru dan beri tahu Navbar
                    simpanPengguna(hasil.data[0]);
                    pengguna.value = hasil.data[0];
                    window.dispatchEvent(new Event('poinberubah'));
                    window.Swal.fire({ icon: "success", title: "Selamat menikmati!", text: hasil.status });
                } else {
                    window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
                }
            }
        });
    }

    onMounted(() => {
        ambilData();
    });
</script>

<style scoped>
    .lapak { text-align: center; padding: 14px 10px; background: #fffaf0; border: 3px solid var(--tinta); height: 100%; }
    .judul { font-size: 10px; margin: 10px 0 4px; }
</style>
