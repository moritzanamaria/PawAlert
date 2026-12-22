import react from '@vitejs/plugin-react'
import { defineConfig } from 'vite'

// https://vite.dev/config/
export default defineConfig({
  plugins: [react()],
  server: {
    watch: {
      // Docker on Windows does not pass file change events into the container,
      // so Vite checks for changes itself when this is turned on in docker-compose.yml.
      usePolling: process.env.VITE_USE_POLLING === 'true',
    },
  },
})
