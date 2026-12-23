<template>
    <main class="layar-judul">
        <div class="isi">
            <h1 class="logo">Rihlah<br />Quest</h1>
            <p class="slogan">Bangun kebiasaan baik selangkah demi selangkah, seperti kafilah yang menempuh gurun.</p>
            <div class="rombongan">
                <img :src="'./img/unta.svg'" class="pixel" width="64" alt="" />
                <img :src="'./img/kuda.svg'" class="pixel" width="64" alt="" />
                <img :src="'./img/elang.svg'" class="pixel" width="64" alt="" />
            </div>

            <!-- Form MASUK (tampil jika modeDaftar = false) -->
            <div class="card" v-if="!modeDaftar">
                <div class="card-header"><h3 class="card-title">Masuk</h3></div>
                <div class="card-body">
                    <div class="mb-2"><label class="form-label" for="txtemail">Email</label><input type="email" class="form-control" id="txtemail" /></div>
                    <div class="mb-3"><label class="form-label" for="txtpassword">Password</label><input type="password" class="form-control" id="txtpassword" /></div>
                    <button type="button" class="btn btn-warning w-100" @click="masuk">Masuk</button>
                </div>
                <div class="card-footer text-center">Belum punya akun? <a href="#" @click.prevent="modeDaftar = true">Daftar</a></div>
            </div>

            <!-- Form DAFTAR (tampil jika modeDaftar = true) -->
            <div class="card" v-else>
                <div class="card-header"><h3 class="card-title">Daftar Akun Baru</h3></div>
                <div class="card-body">
                    <div class="mb-2"><label class="form-label" for="txtnamadaftar">Nama</label><input type="text" class="form-control" id="txtnamadaftar" /></div>
                    <div class="mb-2"><label class="form-label" for="txtemaildaftar">Email</label><input type="email" class="form-control" id="txtemaildaftar" /></div>
                    <div class="mb-2"><label class="form-label" for="txtpassworddaftar">Password (minimal 6 karakter)</label><input type="password" class="form-control" id="txtpassworddaftar" /></div>
                    <div class="mb-3">
                        <label class="form-label" for="cbotunggangan">Tunggangan</label>
                        <select class="form-select" id="cbotunggangan">
                            <option value="unta">Unta</option>
                            <option value="kuda">Kuda</option>
                            <option value="elang">Elang</option>
                        </select>
                    </div>
                    <button type="button" class="btn btn-warning w-100" @click="daftar">Daftar</button>
                </div>
                <div class="card-footer text-center">Sudah punya akun? <a href="#" @click.prevent="modeDaftar = false">Masuk</a></div>
            </div>
        </div>
    </main>
</template>

<script setup>
    import { ref } from 'vue';
    import { useRouter } from 'vue-router';
    import { kirimData, simpanPengguna } from '../fungsi';

    const router = useRouter();
    // false = tampilkan form Masuk, true = tampilkan form Daftar
    let modeDaftar = ref(false);

    async function masuk() {
        // Ambil isian form dengan getElementById (sama seperti praktikum)
        let email = document.getElementById("txtemail").value;
        let password = document.getElementById("txtpassword").value;
        if (email == "" || password == "") {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Email dan password wajib diisi' });
            return;
        }
        let hasil = await kirimData("masuk", { email: email, password: password });
        if (hasil.kode == "01") {
            // Simpan data pengguna ke localStorage, lalu pindah ke Beranda
            simpanPengguna(hasil.data[0]);
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status, timer: 1500, showConfirmButton: false });
            router.push('/');
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }

    async function daftar() {
        let dataBaru = {
            nama: document.getElementById("txtnamadaftar").value,
            email: document.getElementById("txtemaildaftar").value,
            password: document.getElementById("txtpassworddaftar").value,
            tunggangan: document.getElementById("cbotunggangan").value
        };
        if (dataBaru.nama == "" || dataBaru.email == "" || dataBaru.password == "") {
            window.Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Ada isian yang masih kosong' });
            return;
        }
        let hasil = await kirimData("daftar", dataBaru);
        if (hasil.kode == "01") {
            window.Swal.fire({ icon: "success", title: "Berhasil", text: hasil.status });
            modeDaftar.value = false; // kembali ke form Masuk
        } else {
            window.Swal.fire({ icon: "error", title: "Gagal", text: hasil.status });
        }
    }
</script>

<style scoped>
    .layar-judul { min-height: 100vh; background: var(--malam); background-image: radial-gradient(#fcf4e0 1px, transparent 1.6px); background-size: 90px 70px; }
    .isi { max-width: 440px; margin: 0 auto; padding: 6vh 16px 40px; text-align: center; }
    .logo { font-size: 42px !important; line-height: 1.2; color: var(--emas); text-shadow: 4px 4px 0 var(--terakota); }
    .slogan { color: var(--pasir); margin: 20px auto 12px; }
    .rombongan { display: flex; justify-content: center; align-items: flex-end; gap: 16px; margin-bottom: 14px; }
    .card { text-align: left; }
</style>
