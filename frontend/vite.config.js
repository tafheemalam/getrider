import react from '@vitejs/plugin-react'
import tailwindcss from '@tailwindcss/vite'
import { defineConfig, loadEnv } from 'vite'

// The production build is written into the Laravel app (backend/public/site),
// which serves it with server-rendered SEO tags and the initial content.
export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '')
  const backend = env.VITE_BACKEND_URL || 'http://127.0.0.1:8000'
  // Set by docker-compose.yml. Windows bind mounts don't deliver file-change
  // events into the Linux container, so HMR needs polling there.
  const inDocker = env.VITE_DOCKER === '1'

  return {
    plugins: [react(), tailwindcss()],
    base: mode === 'production' ? '/site/' : '/',
    build: {
      outDir: '../backend/public/site',
      emptyOutDir: true,
      manifest: true,
      cssCodeSplit: true,
      sourcemap: false,
    },
    server: {
      port: 5173,
      host: inDocker ? true : 'localhost',
      watch: inDocker ? { usePolling: true, interval: 300 } : undefined,
      // During development, API calls and uploaded images go to Laravel.
      proxy: {
        '/api': { target: backend, changeOrigin: true },
        '/storage': { target: backend, changeOrigin: true },
        '/images': { target: backend, changeOrigin: true },
      },
    },
  }
})
