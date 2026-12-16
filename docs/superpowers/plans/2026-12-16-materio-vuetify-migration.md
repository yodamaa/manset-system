# MANSET → Materio Vuetify Migration Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Ganti seluruh tampilan 60 halaman Inertia `manset-system` ke shell + komponen Materio Vuetify tanpa menyentuh backend.

**Architecture:** Port `@core`, `@layouts`, `layouts`, `assets`, `plugins` dari template Materio ke `resources/js`. Satu `VApp` global di `createInertiaApp`. Layout baru `MaterioLayout.vue` dipakai per halaman; `AuthenticatedLayout.vue` lama dipertahankan sampai batch terakhir. Migrasi per modul (8 batch), tiap batch build lulus dan aplikasi tetap jalan.

**Tech Stack:** Laravel 11, Inertia 2, Vue 3.4+, Vite 5, Vuetify 3.7.5, SCSS, Tailwind (legacy, preflight off), Vitest (logic test).

**Spec:** `docs/superpowers/specs/2026-12-16-materio-vuetify-migration-design.md`

## Global Constraints

- Template sumber: `D:\REHAN\materio-vuetify-vuejs-admin-template-free\javascript-version` (read-only, jangan dimodifikasi).
- Backend tidak berubah: route, controller, props Inertia, validasi, policy, migrasi DB.
- Tanpa `vue-router`, tanpa `pinia`, tanpa `prismjs`, tanpa `vue-flatpickr-component`.
- Vue 3 tetap di `^3.4.0`; Vuetify dipin `3.7.5`; `sass` dipin `~1.76.0`; `vite-plugin-vuetify` dipin `2.0.3`.
- Nama komponen Vue PascalCase; path alias: `@` → `resources/js`, `@core`, `@layouts`, `@images`, `@styles`, `@configured-variables`.
- Semua CRUD tetap pakai `useForm` + Ziggy `route()`; flash dari `$page.props.flash.success|error`.
- Halaman yang sudah dimigrasi tidak boleh memakai class Tailwind; halaman yang belum dimigrasi tetap pakai `AuthenticatedLayout.vue`.
- Pagination backend tetap `paginate(10)`; frontend hanya kirim `page` + filter yang sudah didukung controller.
- Verifikasi tiap task: `npm run build` sukses. Verifikasi tiap batch: `php artisan test` hijau.

## Review Focus

1. Delete flow setelah `window.confirm()` diganti `ConfirmDialog` — tombol hapus harus tetap menghapus dan batal tidak menghapus. Test `confirmStore` di Task 5; dipasang di Task 7.
2. Pagination/sort tabel tidak boleh membuang filter aktif (`search`, `category_id`, dst). Test `buildIndexQuery` di Task 5.
3. Flash message setelah redirect (`router.delete` lalu `back()`) harus muncul sebagai snackbar, bukan hilang. Smoke manual di Task 7.
4. Halaman lama setelah Tailwind preflight dimatikan tidak boleh kehilangan reset dasar (margin heading, box-sizing, gambar stretch). Smoke manual di Task 1.
5. Edit form dengan file lama: simpan tanpa upload baru tidak boleh menghapus foto/attachment. Smoke manual di Task 8.
6. Dark theme hanya diaktifkan setelah semua halaman dimigrasi; selama migrasi theme switcher disembunyikan agar halaman lama tidak setengah gelap. Diverifikasi di Task 4 (switcher tidak dirender) dan Task 14 (dirender).

---

### Task 1: Fondasi dependency + build pipeline

**Files:**
- Modify: `package.json`
- Modify: `vite.config.js`
- Modify: `jsconfig.json`
- Modify: `tailwind.config.js`
- Modify: `resources/css/app.css`
- Create: `vitest.config.js`
- Modify: `resources/views/app.blade.php`

**Interfaces:**
- Consumes: —
- Produces: alias Vite `@`, `@core`, `@layouts`, `@images`, `@styles`, `@configured-variables`; script `npm run test:js`; `.legacy-ui` scope class siap dipakai layout lama.

- [ ] **Step 1: Install dependency**

```bash
npm install vuetify@3.7.5 @iconify/vue@4.1.2 @vueuse/core @vueuse/math vue3-perfect-scrollbar webfontloader roboto-fontface @floating-ui/dom
npm install -D sass@~1.76.0 vite-plugin-vuetify@2.0.3 unplugin-auto-import unplugin-vue-components @vitejs/plugin-vue-jsx vite-svg-loader @iconify-json/ri @iconify-json/bxl @iconify/tools @iconify/utils vitest
```

- [ ] **Step 2: Ganti `vite.config.js`**

```js
import { fileURLToPath, URL } from 'node:url';
import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import vueJsx from '@vitejs/plugin-vue-jsx';
import AutoImport from 'unplugin-auto-import/vite';
import Components from 'unplugin-vue-components/vite';
import vuetify from 'vite-plugin-vuetify';
import svgLoader from 'vite-svg-loader';

export default defineConfig({
    plugins: [
        laravel({ input: 'resources/js/app.js', refresh: true }),
        vue({ template: { transformAssetUrls: { base: null, includeAbsolute: false } } }),
        vueJsx(),
        vuetify({ styles: { configFile: 'resources/js/assets/styles/variables/_vuetify.scss' } }),
        Components({ dirs: ['resources/js/@core/components', 'resources/js/components'], dts: false }),
        AutoImport({ imports: ['vue', '@vueuse/core', '@vueuse/math'], vueTemplate: true }),
        svgLoader(),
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
    build: { chunkSizeWarningLimit: 5000 },
    optimizeDeps: { exclude: ['vuetify'] },
});
```

- [ ] **Step 3: Tambah alias ke `jsconfig.json`**

Tambahkan ke `compilerOptions.paths` (pertahankan `@/*` dan `ziggy-js`):

```json
"@core/*": ["resources/js/@core/*"],
"@layouts/*": ["resources/js/@layouts/*"],
"@images/*": ["resources/js/assets/images/*"],
"@styles/*": ["resources/js/assets/styles/*"]
```

- [ ] **Step 4: Matikan Tailwind preflight**

Di `tailwind.config.js`, tambahkan sebelum `theme`:

```js
corePlugins: { preflight: false },
```

- [ ] **Step 5: `resources/css/app.css` jadi utilities-only**

```css
@tailwind base;
@tailwind components;
@tailwind utilities;

/* Reset minimal untuk halaman legacy (Tailwind preflight dimatikan agar tidak menimpa Vuetify) */
.legacy-ui *,
.legacy-ui *::before,
.legacy-ui *::after {
    box-sizing: border-box;
    border-width: 0;
    border-style: solid;
    border-color: #e2e8f0;
}

.legacy-ui h1, .legacy-ui h2, .legacy-ui h3, .legacy-ui h4, .legacy-ui p, .legacy-ui ul, .legacy-ui ol {
    margin: 0;
}

.legacy-ui img, .legacy-ui svg { display: block; vertical-align: middle; }
.legacy-ui table { border-collapse: collapse; width: 100%; }
```

- [ ] **Step 6: Tambah test runner**

`vitest.config.js`:

```js
import { defineConfig } from 'vitest/config';
import { fileURLToPath, URL } from 'node:url';

export default defineConfig({
    resolve: { alias: { '@': fileURLToPath(new URL('./resources/js', import.meta.url)) } },
    test: { environment: 'node', include: ['resources/js/**/*.test.js'] },
});
```

Di `package.json` `scripts` tambahkan `"test:js": "vitest run"`.

- [ ] **Step 7: `app.blade.php` + scope `.legacy-ui` pada layout lama**

Hapus dua baris `<link ... fonts.bunny.net ...>` di `app.blade.php`; biarkan `@routes`, `@vite`, `@inertiaHead`, `@inertia`, dan ubah `<body class="font-sans antialiased">` menjadi `<body class="antialiased">` (jangan taruh `legacy-ui` di body — reset akan bocor ke halaman Vuetify).

Tambahkan `legacy-ui` ke root element layout lama:
- `resources/js/Layouts/AuthenticatedLayout.vue`: `<div class="min-h-screen bg-slate-100">` → `<div class="legacy-ui min-h-screen bg-slate-100">`
- `resources/js/Layouts/GuestLayout.vue`: root `<div ...>` diberi tambahan class `legacy-ui`.

- [ ] **Step 8: Build + smoke legacy**

```bash
npm run build
```

Expected: build sukses. Lalu buka `/dashboard`, `/categories`, `/assets` di browser: tabel, heading, tombol masih tampil wajar (tidak ada heading bermargin ganda, gambar tidak stretch).

- [ ] **Step 9: Commit**

```bash
git add package.json package-lock.json vite.config.js vitest.config.js jsconfig.json tailwind.config.js resources/css/app.css resources/views/app.blade.php
git commit -m "chore: add Vuetify/Vitest toolchain and disable Tailwind preflight"
```

---

### Task 2: Port `@core`, `@layouts`, `layouts`, `assets`, `plugins` dari template

**Files:**
- Create: `resources/js/@core/**` (dari `src/@core`)
- Create: `resources/js/@layouts/**` (dari `src/@layouts`)
- Create: `resources/js/layouts/**` (dari `src/layouts`)
- Create: `resources/js/assets/**` (dari `src/assets`)
- Create: `resources/js/plugins/vuetify/**`, `resources/js/plugins/iconify/**`, `resources/js/plugins/webfontloader.js`
- Modify: `resources/js/plugins/iconify/build-icons.js` (ESM `require` → `createRequire`)
- Create: `resources/js/plugins/iconify/icons.css` (hasil generate)

**Interfaces:**
- Consumes: alias dari Task 1.
- Produces: `registerPlugins(app)` tersedia di `@core/utils/plugins`; kelas `VerticalNavLayout`, `VerticalNavLink`, `VerticalNavGroup`, `VerticalNavSectionTitle`; token SCSS `@core/scss/template/index.scss`, `@layouts/styles/index.scss`; `icons.css` untuk semua ikon `ri-*`.

- [ ] **Step 1: Copy folder template**

Catatan Windows/NTFS case-insensitive: proyek sudah punya `resources/js/Layouts/` (huruf besar). Jangan buat `resources/js/layouts` (huruf kecil) — folder akan bentrok dan path `@/layouts/...` akan gagal di CI Linux. Komponen shell template di-copy ke `resources/js/Layouts/components/`.

```powershell
$src='D:\REHAN\materio-vuetify-vuejs-admin-template-free\javascript-version\src'
$dst='D:\REHAN\laragon\www\manset-system\resources\js'
Copy-Item "$src\@core" "$dst\@core" -Recurse
Copy-Item "$src\@layouts" "$dst\@layouts" -Recurse
Copy-Item "$src\layouts\components" "$dst\Layouts\components" -Recurse
Copy-Item "$src\assets" "$dst\assets" -Recurse
New-Item -ItemType Directory "$dst\plugins" -Force | Out-Null
Copy-Item "$src\plugins\vuetify" "$dst\plugins\vuetify" -Recurse
Copy-Item "$src\plugins\iconify" "$dst\plugins\iconify" -Recurse
Copy-Item "$src\plugins\webfontloader.js" "$dst\plugins\webfontloader.js"
```

Jangan copy `layouts/default.vue`, `layouts/blank.vue` (router demo), `plugins/router`, `plugins/pinia.js`, `components/UpgradeToPro.vue`, `components/ErrorHeader.vue`, `pages/`, `plugins/iconify/package.json` (proyek sudah `type: module`).

- [ ] **Step 2: Verifikasi isi `resources/js/Layouts/components/`**

Harus ada 5 file: `NavItems.vue`, `Footer.vue`, `UserProfile.vue`, `NavbarThemeSwitcher.vue`, `DefaultLayoutWithVerticalNav.vue`. Jika copy gagal karena path, jalankan manual per file.

- [ ] **Step 3: Perbaiki `build-icons.js` agar jalan di ESM**

Ganti baris `import { dirname, join } from 'node:path';` dan pemakaian `require.resolve`/`__dirname`:

```js
import { createRequire } from 'node:module';
import { fileURLToPath } from 'node:url';
import { dirname, join } from 'node:path';

const require = createRequire(import.meta.url);
const __dirname = dirname(fileURLToPath(import.meta.url));
```

- [ ] **Step 4: Tambah script + generate `icons.css`**

Di `package.json`:

```json
"build:icons": "node resources/js/plugins/iconify/build-icons.js"
```

Lalu:

```bash
npm run build:icons
```

Expected: `resources/js/plugins/iconify/icons.css` terbentuk, berisi selector `.ri-*`.

- [ ] **Step 5: Build**

```bash
npm run build
```

Expected: sukses. Halaman Inertia masih memakai layout lama (belum berubah), jadi UI belum terlihat berbeda.

- [ ] **Step 6: Commit**

```bash
git add resources/js/@core resources/js/@layouts resources/js/layouts resources/js/assets resources/js/plugins package.json
git commit -m "feat: port Materio core, layouts, assets, and plugins"
```

---

### Task 3: Wiring `app.js` — satu `VApp`, plugin Vuetify, iconify, font

**Files:**
- Modify: `resources/js/app.js`

**Interfaces:**
- Consumes: `registerPlugins` (Task 2), `icons.css` (Task 2).
- Produces: aplikasi Inertia dengan Vuetify aktif; semua halaman (lama dan baru) berada di dalam satu `VApp`.

- [ ] **Step 1: Ganti isi `app.js`**

```js
import '../css/app.css';
import './bootstrap';

import { createInertiaApp } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { VApp } from 'vuetify/components';
import { registerPlugins } from '@core/utils/plugins';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

import '@core/scss/template/index.scss';
import '@layouts/styles/index.scss';

const appName = import.meta.env.VITE_APP_NAME || 'MANSET';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) =>
        resolvePageComponent(`./Pages/${name}.vue`, import.meta.glob('./Pages/**/*.vue')),
    setup({ el, App, props, plugin }) {
        const app = createApp({ render: () => h(VApp, null, { default: () => h(App, props) }) });

        registerPlugins(app);
        app.use(plugin).use(ZiggyVue).mount(el);

        return app;
    },
    progress: { color: '#8C57FF' },
});
```

- [ ] **Step 2: Build + buka halaman lama**

```bash
npm run build
```

Expected: build sukses; `/dashboard` masih tampil layout lama, tidak ada error console soal Vuetify/VApp.

- [ ] **Step 3: Commit**

```bash
git add resources/js/app.js
git commit -m "feat: register Vuetify plugins and global VApp in Inertia root"
```

---

### Task 4: `MaterioLayout.vue` + navigasi MANSET

**Files:**
- Create: `resources/js/Layouts/MaterioLayout.vue`
- Modify: `resources/js/Layouts/components/NavItems.vue` (ganti versi demo)
- Modify: `resources/js/Layouts/components/UserProfile.vue` (ganti versi demo)
- Modify: `resources/js/@layouts/components/VerticalNavLink.vue` (RouterLink → Inertia Link)
- Modify: `resources/js/@layouts/components/VerticalNavGroup.vue` (RouterLink → Inertia Link, jika ada)
- Modify: `resources/js/Layouts/components/DefaultLayoutWithVerticalNav.vue` (branding MANSET, hapus link GitHub, sembunyikan ThemeSwitcher)

**Interfaces:**
- Consumes: `VerticalNavLayout`, `VerticalNavLink`, `VerticalNavGroup`, `VerticalNavSectionTitle` (Task 2).
- Produces: `MaterioLayout.vue` default export — komponen layout tanpa props, slot default untuk isi halaman, dipakai semua Task 7–14. `NavItems.vue` mengekspor daftar menu MANSET: Dashboard, Aset, Master Data (Kategori/Lokasi/Departemen), Operasional (Penugasan/Transfer), Maintenance (Jadwal/Log), Pengadaan (Vendor/Request/PO), Laporan (Laporan/Depresiasi). `UserProfile.vue` menampilkan `$page.props.auth.user.name` + `email`, menu Profil → `route('profile.edit')`, Logout → `router.post(route('logout'))`.

- [ ] **Step 1: Patch link navigasi ke Inertia**

`VerticalNavLink.vue`: ganti `:is="item.to ? 'RouterLink' : 'a'"`, `:to="item.to"` menjadi `:is="item.to ? Link : 'a'"`, `:href="item.to || item.href"`, dan tambah `import { Link } from '@inertiajs/vue3'`. Terapkan pola sama di `VerticalNavGroup.vue` bila ia merender `RouterLink` (cek file; jika tidak ada `RouterLink`, lewati).

- [ ] **Step 2: Tulis `NavItems.vue`**

Gunakan `VerticalNavSectionTitle` + `VerticalNavLink`, dengan `to` diisi hasil `route()`. Contoh bentuk (ulangi pola untuk semua menu):

Gunakan global `route()` (disediakan `ZiggyVue`), jangan import `ziggy-js`.

```vue
<script setup>
import VerticalNavLink from '@layouts/components/VerticalNavLink.vue';
import VerticalNavSectionTitle from '@layouts/components/VerticalNavSectionTitle.vue';
</script>

<template>
  <VerticalNavLink :item="{ title: 'Dashboard', icon: 'ri-home-smile-line', to: route('dashboard') }" />
  <VerticalNavLink :item="{ title: 'Aset', icon: 'ri-archive-2-line', to: route('assets.index') }" />

  <VerticalNavSectionTitle :item="{ heading: 'Master Data' }" />
  <VerticalNavLink :item="{ title: 'Kategori', icon: 'ri-price-tag-3-line', to: route('categories.index') }" />
  <VerticalNavLink :item="{ title: 'Lokasi', icon: 'ri-map-pin-2-line', to: route('locations.index') }" />
  <VerticalNavLink :item="{ title: 'Departemen', icon: 'ri-building-2-line', to: route('departments.index') }" />

  <VerticalNavSectionTitle :item="{ heading: 'Operasional' }" />
  <VerticalNavLink :item="{ title: 'Penugasan', icon: 'ri-file-list-3-line', to: route('asset-assignments.index') }" />
  <VerticalNavLink :item="{ title: 'Transfer', icon: 'ri-arrow-left-right-line', to: route('asset-transfers.index') }" />

  <VerticalNavSectionTitle :item="{ heading: 'Maintenance' }" />
  <VerticalNavLink :item="{ title: 'Jadwal Maintenance', icon: 'ri-calendar-event-line', to: route('maintenance-schedules.index') }" />
  <VerticalNavLink :item="{ title: 'Log Maintenance', icon: 'ri-tools-line', to: route('maintenance-logs.index') }" />

  <VerticalNavSectionTitle :item="{ heading: 'Pengadaan' }" />
  <VerticalNavLink :item="{ title: 'Vendor', icon: 'ri-store-2-line', to: route('vendors.index') }" />
  <VerticalNavLink :item="{ title: 'Request Pengadaan', icon: 'ri-file-add-line', to: route('procurement-requests.index') }" />
  <VerticalNavLink :item="{ title: 'Purchase Order', icon: 'ri-shopping-bag-3-line', to: route('purchase-orders.index') }" />

  <VerticalNavSectionTitle :item="{ heading: 'Laporan' }" />
  <VerticalNavLink :item="{ title: 'Laporan', icon: 'ri-bar-chart-2-line', to: route('reports.index') }" />
  <VerticalNavLink :item="{ title: 'Depresiasi', icon: 'ri-line-chart-line', to: route('reports.depreciation') }" />
</template>
```

- [ ] **Step 3: Tulis `UserProfile.vue` nyata**

Ganti seluruh isi demo: `VMenu` dengan nama/email dari `usePage().props.auth.user`, item "Profil" memakai `<Link :href="route('profile.edit')">` (atau `VListItem` dengan `@click`), item "Logout" memakai `@click="logout"` dengan `const logout = () => router.post(route('logout'))`, dan avatar inisial nama (tanpa file avatar demo).

- [ ] **Step 4: Buat `resources/js/Layouts/MaterioLayout.vue`**

Hapus dulu `resources/js/Layouts/components/DefaultLayoutWithVerticalNav.vue` — `MaterioLayout.vue` di bawah memakai `VerticalNavLayout` langsung, tidak lewat wrapper template itu.

```vue
<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import VerticalNavLayout from '@layouts/components/VerticalNavLayout.vue';
import NavItems from '@/Layouts/components/NavItems.vue';
import Footer from '@/Layouts/components/Footer.vue';
import UserProfile from '@/Layouts/components/UserProfile.vue';
</script>

<template>
  <VerticalNavLayout>
    <template #navbar="{ toggleVerticalOverlayNavActive }">
      <div class="d-flex h-100 align-center w-100">
        <IconBtn class="ms-n3 d-lg-none" @click="toggleVerticalOverlayNavActive(true)">
          <VIcon icon="ri-menu-line" />
        </IconBtn>
        <span class="text-body-1 text-medium-emphasis">MANSET — Office Asset Management</span>
        <VSpacer />
        <UserProfile />
      </div>
    </template>

    <template #vertical-nav-header="{ toggleIsOverlayNavActive }">
      <Link :href="route('dashboard')" class="app-logo app-title-wrapper">
        <h1 class="font-weight-medium leading-normal text-xl text-uppercase mb-0">MANSET</h1>
      </Link>
      <IconBtn class="d-block d-lg-none" @click="toggleIsOverlayNavActive(false)">
        <VIcon icon="ri-close-line" />
      </IconBtn>
    </template>

    <template #vertical-nav-content>
      <NavItems />
    </template>

    <slot />

    <template #footer>
      <Footer />
    </template>
  </VerticalNavLayout>
</template>
```

Tidak ada `RouterLink`, `ThemeSwitcher`, atau `NavbarThemeSwitcher` di layout ini (theme switcher menyusul di Task 14).

- [ ] **Step 5: Build + commit**

```bash
npm run build
git add resources/js/Layouts/MaterioLayout.vue resources/js/layouts resources/js/@layouts
git commit -m "feat: add Materio shell layout with MANSET navigation"
```

Expected: build sukses. Belum ada halaman memakai layout ini.

---

### Task 5: Logic test-first — adapter pagination Inertia + confirm store

**Files:**
- Create: `resources/js/utils/inertiaTable.js`
- Create: `resources/js/utils/inertiaTable.test.js`
- Create: `resources/js/components/App/confirmStore.js`
- Create: `resources/js/components/App/confirmStore.test.js`

**Interfaces:**
- Consumes: —
- Produces:
  - `buildIndexQuery(filters: object, page?: number) -> object` — gabung filter aktif + `page`, buang nilai kosong.
  - `tablePageMeta(paginator: {current_page, last_page, per_page, total, from, to}) -> {page, itemsPerPage, pageCount, total, from, to}`.
  - `createConfirmStore() -> {state: {open, title, message}, ask({title?, message}): Promise<boolean>, accept(): void, cancel(): void}` — `state` reaktif.

- [ ] **Step 1: Tulis test yang gagal**

`resources/js/utils/inertiaTable.test.js`:

```js
import { describe, expect, it } from 'vitest';
import { buildIndexQuery, tablePageMeta } from './inertiaTable';

describe('buildIndexQuery', () => {
    it('keeps active filters when changing page', () => {
        expect(buildIndexQuery({ search: 'laptop', category_id: 2 }, 3))
            .toEqual({ search: 'laptop', category_id: 2, page: 3 });
    });

    it('drops empty and nullish filters', () => {
        expect(buildIndexQuery({ search: '', category_id: null, status: 'available' }, 1))
            .toEqual({ status: 'available' });
    });
});

describe('tablePageMeta', () => {
    it('maps laravel paginator to vuetify table meta', () => {
        expect(tablePageMeta({ current_page: 2, last_page: 5, per_page: 10, total: 47, from: 11, to: 20 }))
            .toEqual({ page: 2, itemsPerPage: 10, pageCount: 5, total: 47, from: 11, to: 20 });
    });
});
```

`resources/js/components/App/confirmStore.test.js`:

```js
import { describe, expect, it } from 'vitest';
import { createConfirmStore } from './confirmStore';

describe('confirmStore', () => {
    it('resolves true on accept', async () => {
        const store = createConfirmStore();
        const answer = store.ask({ message: 'Hapus?' });
        expect(store.state.open).toBe(true);
        store.accept();
        await expect(answer).resolves.toBe(true);
        expect(store.state.open).toBe(false);
    });

    it('resolves false on cancel', async () => {
        const store = createConfirmStore();
        const answer = store.ask({ message: 'Hapus?' });
        store.cancel();
        await expect(answer).resolves.toBe(false);
    });
});
```

- [ ] **Step 2: Jalankan test, pastikan gagal**

```bash
npm run test:js
```

Expected: FAIL — modul `./inertiaTable` dan `./confirmStore` tidak ditemukan.

- [ ] **Step 3: Implementasi `inertiaTable.js`**

```js
export function buildIndexQuery(filters = {}, page) {
    const query = {};
    Object.entries(filters).forEach(([key, value]) => {
        if (value !== '' && value !== null && value !== undefined) query[key] = value;
    });
    if (page && page > 1) query.page = page;
    return query;
}

export function tablePageMeta(paginator) {
    return {
        page: paginator?.current_page ?? 1,
        itemsPerPage: paginator?.per_page ?? 10,
        pageCount: paginator?.last_page ?? 1,
        total: paginator?.total ?? 0,
        from: paginator?.from ?? 0,
        to: paginator?.to ?? 0,
    };
}
```

- [ ] **Step 4: Implementasi `confirmStore.js`**

```js
import { reactive } from 'vue';

export function createConfirmStore() {
    const state = reactive({ open: false, title: 'Konfirmasi', message: '' });
    let resolver = null;

    const close = () => { state.open = false; resolver = null; };

    return {
        state,
        ask({ title = 'Konfirmasi', message = '' } = {}) {
            state.title = title;
            state.message = message;
            state.open = true;
            return new Promise((resolve) => { resolver = resolve; });
        },
        accept() { resolver?.(true); close(); },
        cancel() { resolver?.(false); close(); },
    };
}

export const confirmStore = createConfirmStore();
```

- [ ] **Step 5: Jalankan test, pastikan lulus**

```bash
npm run test:js
```

Expected: 4 test PASS.

- [ ] **Step 6: Commit**

```bash
git add resources/js/utils resources/js/components/App
git commit -m "feat: add table/confirm logic with tests"
```

---

### Task 6: Shared UI components

**Files:**
- Create: `resources/js/components/App/PageHeader.vue`
- Create: `resources/js/components/App/StatCard.vue`
- Create: `resources/js/components/App/FlashSnackbar.vue`
- Create: `resources/js/components/App/ConfirmDialog.vue`
- Create: `resources/js/components/App/FormCard.vue`
- Create: `resources/js/components/App/FormActions.vue`
- Create: `resources/js/components/App/DataTable.vue`
- Create: `resources/js/composables/useConfirm.js`

**Interfaces:**
- Consumes: `tablePageMeta`, `buildIndexQuery`, `confirmStore` (Task 5); layout `MaterioLayout` (Task 4).
- Produces:
  - `<PageHeader title subtitle>` slot `actions`.
  - `<StatCard label value icon color subtitle>` (string props).
  - `<FlashSnackbar />` — tanpa props, baca `$page.props.flash`.
  - `<ConfirmDialog />` — tanpa props, baca `confirmStore`.
  - `useConfirm()` → `{ ask }` (Promise<boolean>).
  - `<FormCard title>` slot default + slot `actions`.
  - `<FormActions submit-label cancel-href :processing>`.
  - `<DataTable :paginator :headers :search-value>` slot `actions` (per-row) + slot `toolbar`; emits `search` (string) dan `page` (number). Data dari `paginator.data`.
  - `<MaterioLayout>` tetap satu-satunya layout halaman baru; `PageHeader` + `FlashSnackbar` dipakai di setiap halaman.

- [ ] **Step 1: Tulis komponen kecil**

`PageHeader.vue`:

```vue
<script setup>
defineProps({ title: { type: String, required: true }, subtitle: { type: String, default: '' } });
</script>

<template>
  <div class="d-flex flex-wrap align-center justify-space-between gap-4 mb-6">
    <div>
      <h1 class="text-h4 mb-1">{{ title }}</h1>
      <p v-if="subtitle" class="text-body-2 text-medium-emphasis mb-0">{{ subtitle }}</p>
    </div>
    <div class="d-flex gap-2"><slot name="actions" /></div>
  </div>
</template>
```

`StatCard.vue`: `VCard` dengan `VCardItem` (judul, `VIcon :icon` dalam `VAvatar variant="tonal" :color`), `VCardText` berisi nilai `text-h4` dan `subtitle` `text-body-2 text-medium-emphasis`. Props: `label`, `value`, `icon`, `color` (default `'primary'`), `subtitle`.

`FlashSnackbar.vue`:

```vue
<script setup>
import { computed, ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const visible = ref(false);
const color = ref('success');
const text = ref('');

watch(() => page.props.flash, (flash) => {
    if (flash?.success) { text.value = flash.success; color.value = 'success'; visible.value = true; }
    else if (flash?.error) { text.value = flash.error; color.value = 'error'; visible.value = true; }
}, { immediate: true, deep: true });

const message = computed(() => text.value);
</script>

<template>
  <VSnackbar v-model="visible" :color="color" :timeout="3500" location="bottom right">
    {{ message }}
  </VSnackbar>
</template>
```

`ConfirmDialog.vue`: `VDialog v-model="store.state.open" max-width="420"`, judul `store.state.title`, isi `store.state.message`, tombol Batal (`@click="store.cancel"`, `variant="tonal"`) dan "Ya, lanjutkan" (`@click="store.accept"`, `color="error"`).

`composables/useConfirm.js`:

```js
import { confirmStore } from '@/components/App/confirmStore';

export function useConfirm() {
    return { ask: (options) => confirmStore.ask(options) };
}
```

`FormCard.vue`: `VCard` dengan `VCardItem` (`<h2 class="text-h6 mb-0">{{ title }}</h2>`) + `VDivider`, `VCardText` slot default. Slot `actions` di `VCardItem` (`append`).

`FormActions.vue`: props `submitLabel` (default `'Simpan'`), `cancelHref` (String, required), `processing` (Boolean). Render tombol submit `<VBtn type="submit" :loading="processing" :disabled="processing">{{ submitLabel }}</VBtn>` dan tombol batal sebagai `<Link :href="cancelHref"><VBtn variant="tonal">Batal</VBtn></Link>` (import `Link` dari `@inertiajs/vue3`).

`DataTable.vue`:

```vue
<script setup>
import { computed, ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import { tablePageMeta, buildIndexQuery } from '@/utils/inertiaTable';

const props = defineProps({
    paginator: { type: Object, required: true },
    headers: { type: Array, required: true },
    searchValue: { type: String, default: '' },
    extraQuery: { type: Object, default: () => ({}) },
});
const emit = defineEmits(['search']);

const meta = computed(() => tablePageMeta(props.paginator));
const search = ref(props.searchValue);
const loading = ref(false);

const reload = (page) => {
    router.get(window.location.pathname, buildIndexQuery({ ...props.extraQuery, search: search.value }, page), {
        preserveState: true, preserveScroll: true, replace: true,
        onStart: () => { loading.value = true; },
        onFinish: () => { loading.value = false; },
    });
};

const onSearch = () => reload(1);
let timer = null;
watch(search, () => { clearTimeout(timer); timer = setTimeout(onSearch, 350); });
</script>

<template>
  <VCard>
    <VCardText class="d-flex flex-wrap gap-4 align-center">
      <VTextField v-model="search" density="compact" hide-details placeholder="Cari..." prepend-inner-icon="ri-search-line" style="max-width: 320px" />
      <slot name="toolbar" />
    </VCardText>
    <VDivider />
    <VDataTableServer
      :headers="headers"
      :items="paginator.data"
      :items-length="meta.total"
      :items-per-page="meta.itemsPerPage"
      :page="meta.page"
      :loading="loading"
      item-value="id"
      disable-sort
      hide-default-footer
    >
      <template #item.actions="{ item }"><slot name="actions" :item="item" /></template>
      <template #no-data><div class="text-center py-6 text-medium-emphasis">Tidak ada data.</div></template>
    </VDataTableServer>
    <VDivider />
    <div class="d-flex align-center justify-space-between pa-4">
      <span class="text-body-2 text-medium-emphasis">Menampilkan {{ meta.from }}–{{ meta.to }} dari {{ meta.total }}</span>
      <VPagination :model-value="meta.page" :length="meta.pageCount" :total-visible="5" @update:model-value="reload" />
    </div>
  </VCard>
</template>
```

- [ ] **Step 2: Build**

```bash
npm run build
```

Expected: sukses, tidak ada error resolve komponen.

- [ ] **Step 3: Commit**

```bash
git add resources/js/components/App resources/js/composables
git commit -m "feat: add shared Materio UI components"
```

---

### Task 7: Pilot — Dashboard + Assets/Index pindah ke shell Materio

**Files:**
- Modify: `resources/js/Pages/Dashboard.vue`
- Modify: `resources/js/Pages/Assets/Index.vue`

**Interfaces:**
- Consumes: `MaterioLayout`, `PageHeader`, `StatCard`, `FlashSnackbar`, `DataTable`, `ConfirmDialog`, `useConfirm`.
- Produces: pola halaman index standar (dipakai semua batch berikutnya): `<MaterioLayout><Head/><PageHeader><FlashSnackbar/><DataTable>…</DataTable><ConfirmDialog/></MaterioLayout>`.

- [ ] **Step 1: Rewrite `Dashboard.vue`**

`<MaterioLayout>` + `<PageHeader title="Dashboard" subtitle="Ringkasan aset, penugasan, maintenance, dan pengadaan" />` + baris `StatCard` (Total Aset, Available, Assigned, Under Maintenance — props `label`, `value` dari `stats`), baris kedua `StatCard` (Nilai Aset Total `Rp {{ Number(stats.total_value || 0).toLocaleString('id-ID') }}`, Pengadaan Pending, Maintenance Aktif), lalu dua `VCard` untuk "Aset Terbaru" dan "Penugasan Terbaru" memakai `VList`/`VTable` sederhana dari props `recentAssets`/`recentAssignments` (nama prop mengikuti controller yang sudah ada — baca `DashboardController`), dan satu `VCard` "Maintenance Terdekat". `<FlashSnackbar />` di akhir. Tidak ada class Tailwind.

- [ ] **Step 2: Rewrite `Assets/Index.vue`**

Gunakan pola: `PageHeader` (aksi: `VBtn` → `route('assets.create')`), filter `VSelect` untuk kategori/lokasi/status/kondisi di slot `#toolbar` lewat prop `extraQuery`, `DataTable` dengan headers: Kode, Nama, Kategori, Lokasi, Status, Kondisi, Aksi. Slot `actions`: `VBtn icon="ri-pencil-line"` ke `assets.edit` + `VBtn icon="ri-delete-bin-line"` color error. Delete handler:

```js
const { ask } = useConfirm();
const destroy = async (id) => {
    if (await ask({ title: 'Hapus Aset', message: 'Aset akan dihapus. Lanjutkan?' })) {
        router.delete(route('assets.destroy', id), { preserveScroll: true });
    }
};
```

Sertakan `<ConfirmDialog />`.

- [ ] **Step 3: Smoke manual**

Buka `/dashboard` dan `/assets`: shell Materio tampil, stat card terisi, tabel aset terisi, ganti halaman pagination tetap membawa filter, cari teks memfilter, hapus aset menampilkan dialog lalu snackbar sukses.

- [ ] **Step 4: Build + test + commit**

```bash
npm run build
php artisan test
git add resources/js/Pages/Dashboard.vue resources/js/Pages/Assets/Index.vue
git commit -m "feat(ui): migrate dashboard and asset index to Materio"
```

---

### Task 8: Batch Aset — Create, Edit, Show

**Files:**
- Modify: `resources/js/Pages/Assets/Create.vue`
- Modify: `resources/js/Pages/Assets/Edit.vue`
- Modify: `resources/js/Pages/Assets/Show.vue`

**Interfaces:**
- Consumes: `MaterioLayout`, `PageHeader`, `FormCard`, `FormActions`, `FlashSnackbar`, `DataTable` (untuk riwayat assignment/transfer di Show).
- Produces: pola form standar (dipakai batch 3–6): `FormCard` + `VForm` + grid `VRow/VCol` + `FormActions`; `useForm` tetap.

- [ ] **Step 1: Rewrite `Create.vue`**

`VForm @submit.prevent="submitForm"`, seksi "Informasi Dasar" (nama, kode aset read-only dari `nextCode`, kategori `VSelect :items="categories" item-title="name" item-value="id"`, lokasi, departemen, user), "Detail" (brand, model, serial, tanggal beli `type="date"`, harga, supplier, garansi), "Kondisi & Status" (`VSelect`), "Foto & Dokumen" (`VFileInput multiple` → `form.photos`/`form.attachments`), `FormActions :cancel-href="route('assets.index')" :processing="form.processing"`. Semua error ke `:error-messages="form.errors.<field>"`.

- [ ] **Step 2: Rewrite `Edit.vue`**

Sama seperti Create + prefill dari prop `asset`. File input opsional; tampilkan daftar foto/dokumen lama (`VChip` + link) dan jangan kirim field file bila tidak ada file baru. Pastikan `form.photos`/`form.attachments` hanya di-set saat user memilih file.

- [ ] **Step 3: Rewrite `Show.vue`**

`PageHeader` dengan aksi Edit + Kembali. `VCard` detail (definisi `VRow/VCol` label-nilai), galeri foto (`VImg` dari URL storage), daftar attachment, `DataTable` riwayat assignment dan transfer (tanpa search/pagination: gunakan `VTable` biasa dari prop yang ada).

- [ ] **Step 4: Smoke manual**

Tambah aset dengan foto → tampil di index & show. Edit tanpa ganti foto → foto lama tetap ada. Edit dengan foto baru → foto berganti. Buka show → riwayat assignment/transfer tampil.

- [ ] **Step 5: Build + test + commit**

```bash
npm run build
php artisan test
git add resources/js/Pages/Assets
git commit -m "feat(ui): migrate asset create, edit, and show pages"
```

---

### Task 9: Batch Master Data — Categories, Locations, Departments

**Files:**
- Modify: `resources/js/Pages/Categories/Index.vue`, `Create.vue`, `Edit.vue`
- Modify: `resources/js/Pages/Locations/Index.vue`, `Create.vue`, `Edit.vue`
- Modify: `resources/js/Pages/Departments/Index.vue`, `Create.vue`, `Edit.vue`

**Interfaces:**
- Consumes: pola Index (Task 7) + pola Form (Task 8).
- Produces: — (halaman leaf).

- [ ] **Step 1: Convert `Categories/Index.vue`**

`DataTable` headers: Kode, Nama, Depreciation Rate (`{{ item.depreciation_rate }}%`), Jumlah Aset, Aksi. Aksi Edit + Hapus via `useConfirm`. `PageHeader` aksi "Tambah Kategori".

- [ ] **Step 2: Convert `Categories/Create.vue` + `Edit.vue`**

`FormCard` dengan `VTextField` (code, name, depreciation_rate `type="number"`, description `VTextarea`), `FormActions` cancel ke `categories.index`.

- [ ] **Step 3: Convert `Locations/*`**

Index headers: Kode, Nama, Parent, Deskripsi, Aksi. Form: code, name, `VSelect` parent (dari prop locations bila ada), description.

- [ ] **Step 4: Convert `Departments/*`**

Index headers: Kode, Nama, Lokasi, Kepala (head), Aksi. Form: code, name, `VSelect` lokasi, `VSelect` head user (bila prop tersedia), description.

- [ ] **Step 5: Smoke manual + build + test + commit**

```bash
npm run build
php artisan test
git add resources/js/Pages/Categories resources/js/Pages/Locations resources/js/Pages/Departments
git commit -m "feat(ui): migrate master data pages to Materio"
```

Expected manual: CRUD kategori/lokasi/departemen jalan, relasi tampil sebagai nama (bukan id).

---

### Task 10: Batch Operasional — Asset Assignments, Asset Transfers

**Files:**
- Modify: `resources/js/Pages/AssetAssignments/Index.vue`
- Modify: `resources/js/Pages/AssetTransfers/Index.vue`, `Create.vue`

**Interfaces:**
- Consumes: pola Index (Task 7) + Form (Task 8).
- Produces: —.

- [ ] **Step 1: Convert `AssetAssignments/Index.vue`**

`DataTable`: Aset, Pengguna, Tanggal Assign, Estimasi Kembali, Kondisi, Status, Aksi. Aksi: tombol "Kembalikan" (`VBtn color="success" variant="tonal"`) yang memanggil route return yang sudah ada (baca tombol di file lama untuk path & method), plus Hapus via `useConfirm`. Jika form return memakai modal di versi lama, pindahkan ke `VDialog` dengan `VTextarea` catatan.

- [ ] **Step 2: Convert `AssetTransfers/Index.vue`**

`DataTable`: Aset, Dari Lokasi, Ke Lokasi, Tanggal, Alasan, Status approval, Aksi. Aksi approve/reject bila ada di versi lama (pertahankan method & route).

- [ ] **Step 3: Convert `AssetTransfers/Create.vue`**

`FormCard`: `VAutocomplete` aset (item title = kode + nama), `VSelect` lokasi asal/tujuan, departemen asal/tujuan, `VTextField type="date"` tanggal, `VTextarea` alasan, `VFileInput` dokumen. Submit `useForm` yang sudah ada.

- [ ] **Step 4: Smoke + build + test + commit**

```bash
npm run build
php artisan test
git add resources/js/Pages/AssetAssignments resources/js/Pages/AssetTransfers
git commit -m "feat(ui): migrate assignment and transfer pages"
```

---

### Task 11: Batch Maintenance — Schedules, Logs

**Files:**
- Modify: `resources/js/Pages/Maintenance/Schedules/Index.vue`, `Create.vue`, `Edit.vue`
- Modify: `resources/js/Pages/Maintenance/Logs/Index.vue`, `Create.vue`, `Edit.vue`

**Interfaces:**
- Consumes: pola Index + Form.
- Produces: —.

- [ ] **Step 1: Convert `Schedules/Index.vue`**

`DataTable`: Aset, Tipe, Frekuensi, Jadwal Berikutnya, Ditugaskan, Estimasi Biaya, Status, Aksi. Status sebagai `VChip` berwarna (`active`=success, `paused`=warning, `completed`=info, `cancelled`=error).

- [ ] **Step 2: Convert `Schedules/Create.vue` + `Edit.vue`**

Form: `VAutocomplete` aset, `VSelect` schedule_type, frekuensi (value + unit), `VTextField type="date"` next date, `VSelect` assigned_to (user), estimated hours/cost, `VSelect` status, `VTextarea` catatan.

- [ ] **Step 3: Convert `Logs/*`**

Index: Aset, Jadwal, Teknisi/Vendor, Tanggal, Deskripsi Kerja, Jam, Biaya, Status, Aksi. Form: aset, schedule, vendor name, tanggal, work description, action taken, parts used, actual hours/cost, photos/documents `VFileInput`, next suggested date, status.

- [ ] **Step 4: Smoke + build + test + commit**

```bash
npm run build
php artisan test
git add resources/js/Pages/Maintenance
git commit -m "feat(ui): migrate maintenance schedule and log pages"
```

---

### Task 12: Batch Pengadaan — Vendors, Requests, Orders

**Files:**
- Modify: `resources/js/Pages/Procurement/Vendors/Index.vue`, `Create.vue`, `Edit.vue`
- Modify: `resources/js/Pages/Procurement/Requests/Index.vue`, `Create.vue`
- Modify: `resources/js/Pages/Procurement/Orders/Index.vue`

**Interfaces:**
- Consumes: pola Index + Form.
- Produces: —.

- [ ] **Step 1: Convert `Vendors/*`**

Index: Nama, Kontak, Email, Telepon, Payment Terms, Status (`VChip`), Aksi. Form: name, contact person, email, phone, address, payment terms, status.

- [ ] **Step 2: Convert `Requests/Index.vue` + `Create.vue`**

Index: No Request, Pemohon, Departemen, Kategori, Jumlah, Estimasi Harga, Prioritas (`VChip`), Status, Aksi. Create: `VSelect` kategori/departemen/prioritas, `VTextField` nama barang, jumlah, estimasi harga satuan (tampilkan total terhitung `VAlert` atau teks bantu), `VTextarea` alasan.

- [ ] **Step 3: Convert `Orders/Index.vue`**

Index: No PO, Request, Vendor, Total, Tanggal, Status, Aksi. Tampilkan total sebagai `Rp {{ Number(item.total_amount || 0).toLocaleString('id-ID') }}` mengikuti field yang ada di controller/model.

- [ ] **Step 4: Smoke + build + test + commit**

```bash
npm run build
php artisan test
git add resources/js/Pages/Procurement
git commit -m "feat(ui): migrate procurement pages"
```

---

### Task 13: Batch Laporan — Reports + Depreciation

**Files:**
- Modify: `resources/js/Pages/Reports/Index.vue`, `Assets.vue`, `Maintenance.vue`, `Depreciation.vue`
- Modify: `resources/js/Pages/Depreciation/Index.vue`
- Modify: `package.json` (hanya jika grafik dipakai)

**Interfaces:**
- Consumes: pola Index + Form.
- Produces: —.

- [ ] **Step 1: Convert `Reports/Index.vue`**

Tiga `VCard` navigasi (Aset, Maintenance, Depresiasi) dengan `VIcon` + deskripsi + `VBtn` ke route masing-masing. `PageHeader` "Laporan".

- [ ] **Step 2: Convert `Reports/Assets.vue`**

Filter `VSelect` kategori & status + `VBtn` terapkan; `DataTable` (disable search bila controller tidak mendukung `search` — cek `ReportController`). Kolom mengikuti versi lama.

- [ ] **Step 3: Convert `Reports/Maintenance.vue`**

Filter rentang tanggal (`VTextField type="date"`) + `DataTable` log maintenance. Tampilkan total biaya & jam sebagai `StatCard` di atas tabel.

- [ ] **Step 4: Convert `Reports/Depreciation.vue` + `Depreciation/Index.vue`**

Tabel perbandingan nilai awal vs book value; tombol "Hitung Depresiasi" (`POST route('depreciation.calculate')`) dengan `useConfirm` sebelum submit, lalu `FlashSnackbar` menampilkan hasil.

- [ ] **Step 5: Smoke + build + test + commit**

```bash
npm run build
php artisan test
git add resources/js/Pages/Reports resources/js/Pages/Depreciation
git commit -m "feat(ui): migrate report and depreciation pages"
```

Grafik hanya ditambahkan bila diminta setelah batch ini; kalau ya, tambah `apexcharts` + `vue3-apexcharts` lalu satu `VCard` berisi `VueApexCharts` di `Reports/Assets.vue`.

---

### Task 14: Auth, Profile, Welcome, dan pembersihan

**Files:**
- Modify: `resources/js/Pages/Auth/Login.vue`, `Register.vue`, `ForgotPassword.vue`, `ResetPassword.vue`, `VerifyEmail.vue`, `ConfirmPassword.vue`
- Modify: `resources/js/Pages/Profile/Edit.vue`, `Profile/Partials/UpdateProfileInformationForm.vue`, `UpdatePasswordForm.vue`, `DeleteUserForm.vue`
- Modify: `resources/js/Pages/Welcome.vue`
- Modify: `resources/js/Layouts/MaterioLayout.vue` (aktifkan `NavbarThemeSwitcher`)
- Delete: `resources/js/Layouts/AuthenticatedLayout.vue`, `resources/js/Layouts/GuestLayout.vue`
- Modify: `resources/js/Pages/Dashboard.vue` dan seluruh page (memastikan tidak ada import layout lama)

**Interfaces:**
- Consumes: semua komponen bersama (Task 6).
- Produces: aplikasi final, satu layout, tanpa Tailwind layout lama.

- [ ] **Step 1: Convert auth pages ke `AuthLayout.vue`**

Buat `resources/js/Layouts/AuthLayout.vue`: `<VApp>` tidak perlu (sudah global), cukup container `VRow` dua kolom (kiri branding MANSET di atas `bg-primary`, kanan `VCard` slot form) responsif, slot default. Terapkan ke enam halaman auth; form tetap `useForm` Breeze dengan `VTextField` + `VCheckbox` + `VBtn block`.

- [ ] **Step 2: Convert Profile pages**

`Profile/Edit.vue` memakai `MaterioLayout` + tiga `FormCard` (informasi profil, password, hapus akun). Partials: ganti input/button Breeze dengan `VTextField`/`VBtn`; `DeleteUserForm` pakai `VDialog` + `VTextField` password, bukan modal Breeze.

- [ ] **Step 3: Convert `Welcome.vue`**

Halaman publik sederhana: hero MANSET + `VBtn` ke `route('login')` dan `route('register')` (sesuai route yang ada), tanpa Tailwind.

- [ ] **Step 4: Aktifkan theme switcher**

Tambahkan `NavbarThemeSwitcher` (dari `resources/js/Layouts/components/NavbarThemeSwitcher.vue`) di `MaterioLayout.vue` navbar, di kiri `UserProfile`. Verifikasi mode gelap: nav, tabel, card, form, dialog terbaca.

- [ ] **Step 5: Hapus layout lama**

Pastikan `grep -rn "AuthenticatedLayout\|GuestLayout" resources/js` hanya menyisakan file layout itu sendiri, lalu hapus keduanya. Perbaiki sisa import bila ada.

- [ ] **Step 6: Verifikasi menyeluruh**

```bash
npm run build
php artisan test
grep -rn "font-semibold\|bg-white\|rounded-xl\|text-slate-\|text-gray-" resources/js/Pages
```

Expected: build & test hijau; grep tidak menemukan sisa utility Tailwind di `resources/js/Pages` (class seperti `d-flex`, `text-h4`, `mb-4` adalah utilitas Vuetify, bukan Tailwind). Jalankan smoke test semua route utama: dashboard, assets (index/create/show/edit), categories, locations, departments, asset-assignments, asset-transfers, maintenance-schedules, maintenance-logs, vendors, procurement-requests, purchase-orders, reports (4), depreciation, profile, login, register.

- [ ] **Step 7: Commit**

```bash
git add resources/js package.json package-lock.json
git commit -m "feat(ui): complete Materio migration for auth, profile, and public pages"
```
