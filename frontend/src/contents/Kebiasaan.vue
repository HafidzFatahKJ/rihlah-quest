<template>
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Kebiasaan</h1>
            <p class="keterangan mb-0">Hadiah: mudah +10 langkah, sedang +20 langkah, sulit +30 langkah.</p>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex flex-wrap gap-2 align-items-center">
                    <h3 class="card-title me-auto">Data Kebiasaan</h3>
                    <div class="input-group" style="width: 16rem">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input v-model="kataKunci" type="search" class="form-control" placeholder="Cari kebiasaan..." />
                    </div>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modaltambah"><i class="bi bi-plus-lg"></i> Tambah</button>
                </div>
                <div class="card-body">
                    <div id="tabel-kebiasaan"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="modaltambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kebiasaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label" for="txtnama">Nama Kebiasaan</label><input type="text" class="form-control" id="txtnama" /></div>
                    <div class="mb-2">
                        <label class="form-label" for="cbokategori">Kategori</label>
                        <select class="form-select" id="cbokategori">
                            <option value="">-- Tanpa Kategori --</option>
                            <!-- Pilihan kategori diambil dari database -->
                            <option v-for="c in dtkategori" :key="c.id_kategori" :value="c.id_kategori">{{ c.nama_kategori }}</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="cbotingkat">Tingkat Kesulitan</label>
                        <select class="form-select" id="cbotingkat">
                            <option value="mudah">Mudah</option>
                            <option value="sedang" selected>Sedang</option>
                            <option value="sulit">Sulit</option>
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label" for="txtketerangan">Keterangan</label><textarea class="form-control" id="txtketerangan"></textarea></div>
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
                    <h5 class="modal-title">Edit Kebiasaan</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="txtidedit" />
                    <div class="mb-2"><label class="form-label" for="txtnamaedit">Nama Kebiasaan</label><input type="text" class="form-control" id="txtnamaedit" /></div>
                    <div class="mb-2">
                        <label class="form-label" for="cbokategoriedit">Kategori</label>
                        <select class="form-select" id="cbokategoriedit">
                            <option value="">-- Tanpa Kategori --</option>
                            <option v-for="c in dtkategori" :key="c.id_kategori" :value="c.id_kategori">{{ c.nama_kategori }}</option>
                        </select>
                    </div>
                    <div class="mb-2">
                        <label class="form-label" for="cbotingkatedit">Tingkat Kesulitan</label>
                        <select class="form-select" id="cbotingkatedit">
                            <option value="mudah">Mudah</option>
                            <option value="sedang">Sedang</option>
                            <option value="sulit">Sulit</option>
                        </select>
                    </div>
                    <div class="mb-2"><label class="form-label" for="txtketeranganedit">Keterangan</label><textarea class="form-control" id="txtketeranganedit"></textarea></div>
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
    import { ref, onMounted, onUnmounted, watch } from 'vue';
    import { ambilPengguna, kirimData } from '../fungsi';

    let pengguna = ambilPengguna();   // pengguna yang sedang login
    let tablex = null;                // objek tabel Tabulator
    let kataKunci = ref("");          // isi kotak pencarian
    let dtkategori = ref([]);         // pilihan kategori untuk <select>

    // Mengambil data kebiasaan lalu menampilkannya di tabel
    async function ambilData() {
        let hasil = await kirimData("getkebiasaan", { id_pengguna: pengguna.id_pengguna });
        if (tablex == null) {
            // Tabel dibuat sekali saja saat pertama kali
            tablex = new Tabulator('#tabel-kebiasaan', {
                data: hasil.data,
                layout: 'fitColumns',
                pagination: true,
                paginationSize: 10,
                paginationSizeSelector: [10, 25, 50],
                placeholder: "Belum ada data",
                columns: [
                    { title: "No", formatter: "rownum", width: 70, hozAlign: "center", headerSort: false },
                    { title: "Kebiasaan", field: "nama_kebiasaan", minWidth: 200 },
                    { title: "Kategori", field: "nama_kategori", formatter: (item) => item.getValue() ?? "-" },
                    {
                        title: "Tingkat", field: "tingkat",
                        // Mengubah "mudah" menjadi "Mudah" (huruf pertama besar)
                        formatter: (item) => item.getValue().charAt(0).toUpperCase() + item.getValue().slice(1)
                    },
                    { title: "Keterangan", field: "keterangan", formatter: (item) => item.getValue() ?? "-" },
                    {
                        title: "Operasi", field: "id_kebiasaan", headerSort: false, hozAlign: "center", width: 170,
                        // Tombol Edit dan Hapus. data-id menyimpan id kebiasaan pada baris itu.
                        formatter: (item) => {
                            let id = item.getValue();
                            return `<div class="btn-group" role="group">
                                <button type="button" class="btn btn-sm btn-primary" data-id="${id}" onclick="filterdata(this)">Edit</button>
                                <button type="button" class="btn btn-sm btn-danger" data-id="${id}" onclick="hapus(this)">Hapus</button>
                            </div>`;
                        }
                    }
                ]
            });
        } else {
            // Jika tabel sudah ada, cukup ganti isinya
            tablex.replaceData(hasil.data);
        }
    }

    // Mengambil daftar kategori untuk pilihan di form
    async function ambilKategori() {
        let hasil = await kirimData("getkategori", { id_pengguna: pengguna.id_pengguna });
        dtkategori.value = hasil.data ?? [];
    }

    function tutupModal(id) {
        window.bootstrap.Modal.getOrCreateInstance(document.getElementById(id)).hide();
    }

    async function tambahdata() {
        let dataBaru = {
            id_pengguna: pengguna.id_pengguna,
            nama: document.getElementById("txtnama").value,
            id_kategori: document.getElementById("cbokategori").value,
            tingkat: document.getElementById("cbotingkat").value,
            keterangan: document.getElementById("txtketerangan").value
        };
        if (dataBaru.nama == "") {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nama kebiasaan masih kosong' });
            return;
        }
        let hasil = await kirimData("addkebiasaan", dataBaru);
        if (hasil.kode == "01") {
            tutupModal("modaltambah");
            // Kosongkan form supaya siap dipakai lagi
            document.getElementById("txtnama").value = "";
            document.getElementById("txtketerangan").value = "";
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status });
            ambilData();
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    // Dipanggil tombol Edit: ambil 1 data, isi ke form edit, lalu tampilkan modal edit
    async function filterdata(el) {
        let id = el.getAttribute("data-id");
        let hasil = await kirimData("get1kebiasaan", { id: id, id_pengguna: pengguna.id_pengguna });
        if (hasil.kode == "01") {
            let d = hasil.data[0];
            document.getElementById("txtidedit").value = d.id_kebiasaan;
            document.getElementById("txtnamaedit").value = d.nama_kebiasaan;
            document.getElementById("cbokategoriedit").value = d.id_kategori ?? "";
            document.getElementById("cbotingkatedit").value = d.tingkat;
            document.getElementById("txtketeranganedit").value = d.keterangan ?? "";
            window.bootstrap.Modal.getOrCreateInstance(document.getElementById("modaledit")).show();
        }
    }

    async function updatedata() {
        let dataEdit = {
            id: document.getElementById("txtidedit").value,
            id_pengguna: pengguna.id_pengguna,
            nama: document.getElementById("txtnamaedit").value,
            id_kategori: document.getElementById("cbokategoriedit").value,
            tingkat: document.getElementById("cbotingkatedit").value,
            keterangan: document.getElementById("txtketeranganedit").value
        };
        if (dataEdit.nama == "") {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nama kebiasaan masih kosong' });
            return;
        }
        let hasil = await kirimData("updatekebiasaan", dataEdit);
        if (hasil.kode == "01") {
            tutupModal("modaledit");
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status });
            ambilData();
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    // Dipanggil tombol Hapus: minta konfirmasi dulu, baru hapus
    async function hapus(el) {
        let id = el.getAttribute("data-id");
        window.Swal.fire({
            title: "Apakah Anda Yakin?", text: "Kebiasaan dan riwayat centangnya akan dihapus permanen!",
            icon: "warning", showCancelButton: true, confirmButtonText: "Ya, Hapus!", cancelButtonText: "Batal"
        }).then(async (result) => {
            if (result.isConfirmed) {
                let hasil = await kirimData("deletekebiasaan", { id: id, id_pengguna: pengguna.id_pengguna });
                if (hasil.kode == "01") {
                    window.Swal.fire("Terhapus!", hasil.status, "success");
                    ambilData();
                }
            }
        });
    }

    // Setiap isi kotak pencarian berubah, tabel disaring berdasarkan nama kebiasaan
    watch(kataKunci, (value) => {
        if (tablex) {
            if (value) {
                tablex.setFilter("nama_kebiasaan", "like", value);
            } else {
                tablex.clearFilter();
            }
        }
    });

    // Tombol Edit/Hapus dibuat Tabulator sebagai HTML biasa (onclick),
    // jadi fungsinya harus dipasang ke window supaya bisa dipanggil
    window.filterdata = filterdata;
    window.hapus = hapus;

    onMounted(() => {
        ambilKategori();
        ambilData();
    });

    // Saat pindah halaman, hapus lagi fungsi dari window
    onUnmounted(() => {
        delete window.filterdata;
        delete window.hapus;
    });
</script>
