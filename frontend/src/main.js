import { createApp } from 'vue';
import '@fontsource/press-start-2p'; // font pixel untuk judul
import '@fontsource/vt323';          // font pixel untuk isi teks
import './tema.css';                  // tampilan tema gurun pixel
import App from './App.vue';
import router from './router';

const app = createApp(App);
app.use(router);
app.mount('#app');
