<template>
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Kategori</h1>
            <p class="keterangan mb-0">Kelompokkan kebiasaan, misalnya Ibadah, Belajar, Kesehatan.</p>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex align-items-center">
                    <h3 class="card-title me-auto">Data Kategori</h3>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modaltambah"><i class="bi bi-plus-lg"></i> Tambah</button>
                </div>
                <div class="card-body">
                    <div id="tabel-kategori"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="modaltambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label" for="txtnama">Nama Kategori</label><input type="text" class="form-control" id="txtnama" /></div>
                    <div class="mb-2"><label class="form-label" for="txtwarna">Warna</label><input type="color" class="form-control form-control-color" id="txtwarna" value="#2c7c5c" /></div>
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
                    <h5 class="modal-title">Edit Kategori</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="txtidedit" />
                    <div class="mb-2"><label class="form-label" for="txtnamaedit">Nama Kategori</label><input type="text" class="form-control" id="txtnamaedit" /></div>
                    <div class="mb-2"><label class="form-label" for="txtwarnaedit">Warna</label><input type="color" class="form-control form-control-color" id="txtwarnaedit" /></div>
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
    import { onMounted, onUnmounted } from 'vue';
    import { ambilPengguna, kirimData } from '../fungsi';

    let pengguna = ambilPengguna();
    let tablex = null;

    async function ambilData() {
        let hasil = await kirimData("getkategori", { id_pengguna: pengguna.id_pengguna });
        if (tablex == null) {
            tablex = new Tabulator('#tabel-kategori', {
                data: hasil.data,
                layout: 'fitColumns',
                pagination: true,
                paginationSize: 10,
                placeholder: "Belum ada data",
                columns: [
                    { title: "No", formatter: "rownum", width: 70, hozAlign: "center", headerSort: false },
                    { title: "Nama Kategori", field: "nama_kategori" },
                    {
                        title: "Warna", field: "warna",
                        // Menampilkan kotak kecil berwarna sesuai kode warna
                        formatter: (item) => `<span style="display:inline-block;width:18px;height:18px;border:2px solid #2a1810;background:${item.getValue()}"></span> ${item.getValue()}`
                    },
                    {
                        title: "Operasi", field: "id_kategori", headerSort: false, hozAlign: "center", width: 170,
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
            tablex.replaceData(hasil.data);
        }
    }

    function tutupModal(id) {
        window.bootstrap.Modal.getOrCreateInstance(document.getElementById(id)).hide();
    }

    async function tambahdata() {
        let dataBaru = {
            id_pengguna: pengguna.id_pengguna,
            nama: document.getElementById("txtnama").value,
            warna: document.getElementById("txtwarna").value
        };
        if (dataBaru.nama == "") {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nama kategori masih kosong' });
            return;
        }
        let hasil = await kirimData("addkategori", dataBaru);
        if (hasil.kode == "01") {
            tutupModal("modaltambah");
            document.getElementById("txtnama").value = "";
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status });
            ambilData();
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    async function filterdata(el) {
        let id = el.getAttribute("data-id");
        let hasil = await kirimData("get1kategori", { id: id, id_pengguna: pengguna.id_pengguna });
        if (hasil.kode == "01") {
            let d = hasil.data[0];
            document.getElementById("txtidedit").value = d.id_kategori;
            document.getElementById("txtnamaedit").value = d.nama_kategori;
            document.getElementById("txtwarnaedit").value = d.warna;
            window.bootstrap.Modal.getOrCreateInstance(document.getElementById("modaledit")).show();
        }
    }

    async function updatedata() {
        let dataEdit = {
            id: document.getElementById("txtidedit").value,
            id_pengguna: pengguna.id_pengguna,
            nama: document.getElementById("txtnamaedit").value,
            warna: document.getElementById("txtwarnaedit").value
        };
        if (dataEdit.nama == "") {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Nama kategori masih kosong' });
            return;
        }
        let hasil = await kirimData("updatekategori", dataEdit);
        if (hasil.kode == "01") {
            tutupModal("modaledit");
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status });
            ambilData();
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    async function hapus(el) {
        let id = el.getAttribute("data-id");
        window.Swal.fire({
            title: "Apakah Anda Yakin?", text: "Kategori akan dihapus. Kebiasaannya tetap ada, hanya tanpa kategori.",
            icon: "warning", showCancelButton: true, confirmButtonText: "Ya, Hapus!", cancelButtonText: "Batal"
        }).then(async (result) => {
            if (result.isConfirmed) {
                let hasil = await kirimData("deletekategori", { id: id, id_pengguna: pengguna.id_pengguna });
                if (hasil.kode == "01") {
                    window.Swal.fire("Terhapus!", hasil.status, "success");
                    ambilData();
                }
            }
        });
    }

    window.filterdata = filterdata;
    window.hapus = hapus;

    onMounted(() => {
        ambilData();
    });

    onUnmounted(() => {
        delete window.filterdata;
        delete window.hapus;
    });
</script>
