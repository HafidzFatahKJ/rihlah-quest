<template>
    <aside class="app-sidebar shadow" data-bs-theme="dark">
        <div class="sidebar-brand">
            <RouterLink to="/" class="brand-link">
                <img :src="'./img/lentera.svg'" class="pixel" width="28" alt="" />
                <span class="brand-text">Rihlah Quest</span>
            </RouterLink>
        </div>
        <div class="sidebar-wrapper">
            <nav class="mt-2" aria-label="Menu utama">
                <ul class="nav sidebar-menu flex-column">
                    <!-- Setiap menu: class "active" dipasang jika alamat halaman sama dengan tujuan menu -->
                    <li class="nav-item">
                        <RouterLink to="/" class="nav-link" :class="{ active: route.path === '/' }">
                            <i class="nav-icon bi bi-house-door"></i><p>Beranda</p>
                        </RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink to="/kebiasaan" class="nav-link" :class="{ active: route.path === '/kebiasaan' }">
                            <i class="nav-icon bi bi-check2-square"></i><p>Kebiasaan</p>
                        </RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink to="/kategori" class="nav-link" :class="{ active: route.path === '/kategori' }">
                            <i class="nav-icon bi bi-tags"></i><p>Kategori</p>
                        </RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink to="/jadwal" class="nav-link" :class="{ active: route.path === '/jadwal' }">
                            <i class="nav-icon bi bi-calendar-week"></i><p>Jadwal</p>
                        </RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink to="/pasar" class="nav-link" :class="{ active: route.path === '/pasar' }">
                            <i class="nav-icon bi bi-shop"></i><p>Pasar</p>
                        </RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink to="/laporan" class="nav-link" :class="{ active: route.path === '/laporan' }">
                            <i class="nav-icon bi bi-bar-chart"></i><p>Laporan</p>
                        </RouterLink>
                    </li>
                    <li class="nav-item">
                        <RouterLink to="/tentang" class="nav-link" :class="{ active: route.path === '/tentang' }">
                            <i class="nav-icon bi bi-info-circle"></i><p>Tentang</p>
                        </RouterLink>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>
</template>

<script setup>
    import { useRoute } from 'vue-router';
    // route berisi alamat halaman yang sedang dibuka (dipakai untuk menandai menu aktif)
    const route = useRoute();
</script>
