<template>
    <div class="app-wrapper">
        <Navbar />
        <Sidebar />
        <main class="app-main">
            <!-- Halaman yang dipilih dari menu tampil di sini -->
            <RouterView />
        </main>
        <Footer />
    </div>
</template>

<script setup>
    import Navbar from './components/Navbar.vue';
    import Sidebar from './components/Sidebar.vue';
    import Footer from './components/Footer.vue';
</script>
