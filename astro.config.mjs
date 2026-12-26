import tailwindcss from '@tailwindcss/vite';
import { defineConfig } from 'astro/config';

// BASE_PATH lets the site sit under a folder, for example /labs/blade-block/
export default defineConfig({
  base: process.env.BASE_PATH || '/',
  trailingSlash: 'always',
  vite: { plugins: [tailwindcss()] },
});
