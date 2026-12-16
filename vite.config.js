import { defineConfig } from 'vite'
import laravel from 'laravel-vite-plugin'
import vue from '@vitejs/plugin-vue'
import vueJsx from '@vitejs/plugin-vue-jsx'
import vuetify from 'vite-plugin-vuetify'
import svgLoader from 'vite-svg-loader'
import AutoImport from 'unplugin-auto-import/vite'
import Components from 'unplugin-vue-components/vite'
import { fileURLToPath } from 'node:url'

export default defineConfig({
  plugins: [
    laravel({
      input: ['resources/css/app.css', 'resources/js/app.js'],
      refresh: true,
    }),
    vue({
      template: {
        transformAssetUrls: {
          base: null,
          includeAbsolute: false,
        },
      },
    }),
    vueJsx(),
    vuetify({
      styles: {
        configFile: 'resources/js/assets/styles/variables/_vuetify.scss',
      },
    }),
    svgLoader(),
    AutoImport({
      include: [/\.[tj]sx?$/, /\.vue$/, /\.vue\?vue/],
      exclude: [/node_modules/, /\.git/, /vendor/],
      imports: [
        'vue',
        '@vueuse/core',
        '@vueuse/math',
        'pinia',
      ],
      vueTemplate: true,
    }),
    Components({
      dirs: ['resources/js/@core/components', 'resources/js/components'],
      dts: true,
      resolvers: [
        (componentName) => {
          if (componentName.startsWith('V'))
            return { name: componentName, from: 'vuetify/components' }
        },
      ],
    }),
  ],
  resolve: {
    alias: {
      '@': fileURLToPath(new URL('./resources/js', import.meta.url)),
      '@core': fileURLToPath(new URL('./resources/js/@core', import.meta.url)),
      '@layouts': fileURLToPath(new URL('./resources/js/@layouts', import.meta.url)),
      '@images': fileURLToPath(new URL('./resources/js/assets/images', import.meta.url)),
      '@styles': fileURLToPath(new URL('./resources/js/assets/styles', import.meta.url)),
      '@configured-variables': fileURLToPath(new URL('./resources/js/assets/styles/variables/_template.scss', import.meta.url)),
    },
  },
  optimizeDeps: {
    exclude: ['vuetify'],
    entries: ['./resources/js/**/*.vue'],
  },
})
