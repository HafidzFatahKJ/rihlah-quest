import { defineConfig } from 'vite'
import vue from '@vitejs/plugin-vue'

export default defineConfig({
  // base './' supaya hasil build bisa dibuka NW.js dari file lokal
  base: './',
  plugins: [vue()],
  server: { port: 5173 },
})
