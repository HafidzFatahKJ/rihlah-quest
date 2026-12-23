<template>
    <div class="app-content-header">
        <div class="container-fluid">
            <h1 class="mb-0 fs-3">Jadwal Mingguan</h1>
            <p class="keterangan mb-0">Jadwal hari ini otomatis tampil di Beranda.</p>
        </div>
    </div>
    <div class="app-content">
        <div class="container-fluid">
            <div class="card">
                <div class="card-header d-flex flex-wrap gap-2 align-items-center">
                    <h3 class="card-title me-auto">Data Jadwal</h3>
                    <!-- Saring tabel berdasarkan hari -->
                    <select v-model="filterHari" class="form-select" style="width: 12rem">
                        <option value="">Semua Hari</option>
                        <option v-for="h in hariSeminggu" :key="h" :value="h">{{ h }}</option>
                    </select>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#modaltambah"><i class="bi bi-plus-lg"></i> Tambah</button>
                </div>
                <div class="card-body">
                    <div id="tabel-jadwal"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Data -->
    <div class="modal fade" id="modaltambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-2"><label class="form-label" for="txtkegiatan">Kegiatan</label><input type="text" class="form-control" id="txtkegiatan" /></div>
                    <div class="mb-2">
                        <label class="form-label" for="cbohari">Hari</label>
                        <select class="form-select" id="cbohari">
                            <option v-for="h in hariSeminggu" :key="h" :value="h">{{ h }}</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-2"><label class="form-label" for="txtmulai">Jam Mulai</label><input type="time" class="form-control" id="txtmulai" /></div>
                        <div class="col-6 mb-2"><label class="form-label" for="txtselesai">Jam Selesai</label><input type="time" class="form-control" id="txtselesai" /></div>
                    </div>
                    <div class="mb-2"><label class="form-label" for="txttempat">Tempat</label><input type="text" class="form-control" id="txttempat" /></div>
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
                    <h5 class="modal-title">Edit Jadwal</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="txtidedit" />
                    <div class="mb-2"><label class="form-label" for="txtkegiatanedit">Kegiatan</label><input type="text" class="form-control" id="txtkegiatanedit" /></div>
                    <div class="mb-2">
                        <label class="form-label" for="cbohariedit">Hari</label>
                        <select class="form-select" id="cbohariedit">
                            <option v-for="h in hariSeminggu" :key="h" :value="h">{{ h }}</option>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-6 mb-2"><label class="form-label" for="txtmulaiedit">Jam Mulai</label><input type="time" class="form-control" id="txtmulaiedit" /></div>
                        <div class="col-6 mb-2"><label class="form-label" for="txtselesaiedit">Jam Selesai</label><input type="time" class="form-control" id="txtselesaiedit" /></div>
                    </div>
                    <div class="mb-2"><label class="form-label" for="txttempatedit">Tempat</label><input type="text" class="form-control" id="txttempatedit" /></div>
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

    let pengguna = ambilPengguna();
    let tablex = null;
    let filterHari = ref("");
    let hariSeminggu = ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"];

    async function ambilData() {
        let hasil = await kirimData("getjadwal", { id_pengguna: pengguna.id_pengguna });
        if (tablex == null) {
            tablex = new Tabulator('#tabel-jadwal', {
                data: hasil.data,
                layout: 'fitColumns',
                pagination: true,
                paginationSize: 10,
                placeholder: "Belum ada data",
                columns: [
                    { title: "Hari", field: "hari", width: 110 },
                    {
                        title: "Jam", field: "jam_mulai", width: 140,
                        // Gabungkan jam mulai dan jam selesai dalam satu kolom
                        formatter: (item) => item.getValue() + " - " + item.getRow().getData().jam_selesai
                    },
                    { title: "Kegiatan", field: "kegiatan", minWidth: 180 },
                    { title: "Tempat", field: "tempat", formatter: (item) => item.getValue() || "-" },
                    {
                        title: "Operasi", field: "id_jadwal", headerSort: false, hozAlign: "center", width: 170,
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

    // Mengecek isian form. Mengembalikan pesan kesalahan, atau "" jika sudah benar.
    function cekIsian(data) {
        if (data.kegiatan == "" || data.jam_mulai == "" || data.jam_selesai == "") {
            return "Kegiatan, jam mulai, dan jam selesai wajib diisi";
        }
        // Teks jam "08:00" bisa dibandingkan langsung seperti angka
        if (data.jam_selesai <= data.jam_mulai) {
            return "Jam selesai harus lebih dari jam mulai";
        }
        return "";
    }

    async function tambahdata() {
        let dataBaru = {
            id_pengguna: pengguna.id_pengguna,
            kegiatan: document.getElementById("txtkegiatan").value,
            hari: document.getElementById("cbohari").value,
            jam_mulai: document.getElementById("txtmulai").value,
            jam_selesai: document.getElementById("txtselesai").value,
            tempat: document.getElementById("txttempat").value
        };
        let pesan = cekIsian(dataBaru);
        if (pesan != "") {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: pesan });
            return;
        }
        let hasil = await kirimData("addjadwal", dataBaru);
        if (hasil.kode == "01") {
            tutupModal("modaltambah");
            ["txtkegiatan", "txtmulai", "txtselesai", "txttempat"].forEach(i => document.getElementById(i).value = "");
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status });
            ambilData();
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    async function filterdata(el) {
        let id = el.getAttribute("data-id");
        let hasil = await kirimData("get1jadwal", { id: id, id_pengguna: pengguna.id_pengguna });
        if (hasil.kode == "01") {
            let d = hasil.data[0];
            document.getElementById("txtidedit").value = d.id_jadwal;
            document.getElementById("txtkegiatanedit").value = d.kegiatan;
            document.getElementById("cbohariedit").value = d.hari;
            document.getElementById("txtmulaiedit").value = d.jam_mulai;
            document.getElementById("txtselesaiedit").value = d.jam_selesai;
            document.getElementById("txttempatedit").value = d.tempat ?? "";
            window.bootstrap.Modal.getOrCreateInstance(document.getElementById("modaledit")).show();
        }
    }

    async function updatedata() {
        let dataEdit = {
            id: document.getElementById("txtidedit").value,
            id_pengguna: pengguna.id_pengguna,
            kegiatan: document.getElementById("txtkegiatanedit").value,
            hari: document.getElementById("cbohariedit").value,
            jam_mulai: document.getElementById("txtmulaiedit").value,
            jam_selesai: document.getElementById("txtselesaiedit").value,
            tempat: document.getElementById("txttempatedit").value
        };
        let pesan = cekIsian(dataEdit);
        if (pesan != "") {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: pesan });
            return;
        }
        let hasil = await kirimData("updatejadwal", dataEdit);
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
            title: "Apakah Anda Yakin?", text: "Jadwal akan dihapus permanen!",
            icon: "warning", showCancelButton: true, confirmButtonText: "Ya, Hapus!", cancelButtonText: "Batal"
        }).then(async (result) => {
            if (result.isConfirmed) {
                let hasil = await kirimData("deletejadwal", { id: id, id_pengguna: pengguna.id_pengguna });
                if (hasil.kode == "01") {
                    window.Swal.fire("Terhapus!", hasil.status, "success");
                    ambilData();
                }
            }
        });
    }

    // Saring tabel sesuai hari yang dipilih
    watch(filterHari, (value) => {
        if (tablex) {
            if (value) {
                tablex.setFilter("hari", "=", value);
            } else {
                tablex.clearFilter();
            }
        }
    });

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
