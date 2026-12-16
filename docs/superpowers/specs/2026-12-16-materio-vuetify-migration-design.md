# Migrasi UI MANSET ke Materio Vuetify — Design

**Tanggal**: 2026-12-16
**Status**: menunggu approval
**Sumber template**: `D:\REHAN\materio-vuetify-vuejs-admin-template-free\javascript-version` (Materio v2.3.0, Vuetify 3.7.5)

## 1. Intent

Ganti seluruh tampilan `manset-system` (Laravel 11 + Inertia 2 + Vue 3 + Tailwind/Breeze, 60 halaman) ke tema dan komponen Materio Vuetify, tanpa mengubah backend, data, maupun alur bisnis.

Alasan: tampilan Breeze saat ini generik; Materio memberi shell admin (vertical nav, topbar, tema light/dark, komponen tabel/form Vuetify) yang siap pakai.

## 2. Goals

- Shell Materio aktif: sidebar vertikal, topbar, footer, theme switcher light/dark, navigasi MANSET lengkap (Dashboard, Aset, Master Data, Operasional, Pengadaan, Laporan).
- Semua 60 halaman Inertia memakai komponen Vuetify (VCard, VDataTable, VTextField, VSelect, VBtn, VDialog, VSnackbar) di atas layout Materio.
- Backend, route, controller, props Inertia, otorisasi, dan test PHP tetap identik.
- Migrasi bertahap: setiap batch dirilis dalam kondisi aplikasi tetap jalan penuh.

## 3. Non-goals

- Tidak pindah ke SPA + vue-router + Laravel API. Inertia dipertahankan.
- Tidak mengubah skema DB, controller, request validation, atau seeder.
- Tidak menambah fitur baru; hanya presentasi.
- Halaman demo template (typography, cards, tables, form-layouts, dll.) tidak diporting.
- Hapus Tailwind sepenuhnya bukan target fase ini (dibersihkan hanya jika aman di akhir).

## 4. Anti-goals

- Halaman lama rusak di tengah migrasi (harus tetap terpakai).
- Dua layout yang saling menyimpang (shell Materio vs `AuthenticatedLayout.vue` lama).
- Regresi fungsi CRUD: filter, pagination, upload file, konfirmasi hapus, flash message.

## 5. Constraints

- Vite 5, `laravel-vite-plugin`, entri `resources/js/app.js`; build produksi harus lulus.
- Ziggy `route()` sudah tersedia dan dipakai luas — dipertahankan.
- Tidak ada SSR.
- Tailwind dipakai 60 halaman lama → harus coexist selama migrasi.
- Template memakai SCSS, auto-import (`unplugin-auto-import`, `unplugin-vue-components`), iconify (`ri`, `bxl`), `vite-svg-loader`, `vite-plugin-vuetify`.

## 6. Approaches

Dipilih di diskusi: **A — Inertia + Vuetify, bertahap (via shell dulu)**.

| Opsi | Isi | Trade-off |
|---|---|---|
| **A. Inertia + Vuetify bertahap (dipilih)** | Backend tetap; port `@core`, `@layouts`, `layouts`, styles, plugin Vuetify ke `resources/js`; shell baru dipakai halaman per halaman | Kerja UI besar (60 halaman) tapi terkontrol, aplikasi tetap hidup, rollback per halaman |
| B. Full SPA + Laravel API | Materio jalan apa adanya dengan vue-router; Laravel jadi API + token auth | Template paling utuh, tapi semua CRUD jadi endpoint, auth ditulis ulang, Inertia dibuang → risiko & biaya jauh lebih besar |
| C. Skin saja (Tailwind diwarnai Materio) | Tetap Breeze/Tailwind, tiru warna & spacing Materio | Murah, tapi bukan Materio: tidak dapat VDataTable, VDialog, tema, shell |

A dipilih: memberi hasil visual Materio penuh dengan risiko backend nol dan rilis bertahap. C terlalu dangkal, B membongkar backend yang sudah lulus test.

## 7. Keputusan teknis (dibuat builder, bisa dikoreksi)

1. **Tanpa vue-router dan tanpa pinia.** Template tidak butuh store; `ThemeSwitcher` hanya `useTheme()` Vuetify + `useCycleList` (@vueuse/math). `VerticalNavLink` dipatch: `RouterLink` → `Link` Inertia (`:to` → `:href`). `RouterView` → `<slot />`/Inertia page.
2. **Struktur folder** (meniru template, prefix `resources/js`):
   - `@core/` ← `src/@core` (komponen ThemeSwitcher/MoreBtn/cards, scss, utils)
   - `@layouts/` ← `src/@layouts` (VerticalNav*\*, TransitionExpand, styles)
   - `layouts/` ← `src/layouts` (`DefaultLayoutWithVerticalNav.vue`, Footer, UserProfile, NavbarThemeSwitcher, NavItems)
   - `assets/` ← `src/assets` (logo, avatar, `styles/variables/_vuetify.scss`, `_template.scss`)
   - `plugins/` ← `vuetify/`, `iconify/`, `webfontloader.js` (tanpa `router/`, tanpa `pinia.js`)
3. **Alias Vite + jsconfig**: `@` → `resources/js`, `@core`, `@layouts`, `@images`, `@styles`, `@configured-variables`.
4. **`app.js`**: `createInertiaApp` → `createApp({ render: () => h(VApp, null, { default: () => h(App, props) }) })`, daftarkan plugin (Vuetify, Inertia, Ziggy, auto-import) sebelum `mount`. `VApp` global supaya halaman lama & baru sama-sama valid.
5. **Layout baru**: `resources/js/Layouts/MaterioLayout.vue` membungkus `DefaultLayoutWithVerticalNav`, berisi nav MANSET (grup: Master Data, Operasional, Pengadaan, Laporan), branding "MANSET", `UserProfile` nyata (nama/email dari `$page.props.auth.user`, menu Profile → `profile.edit`, Logout → `router.post(route('logout'))`).
   `AuthenticatedLayout.vue` lama **tidak dihapus** sampai batch terakhir — halaman yang belum dimigrasi tetap memakainya.
6. **Tailwind coexistence**: `corePlugins: { preflight: false }` di `tailwind.config.js`; reset minimum (box-sizing, margin 0, media display block) dipasang **scoped** pada wrapper `.legacy-ui` di `AuthenticatedLayout.vue` + `GuestLayout.vue`. Alasan: preflight global Tailwind menimpa style Vuetify (button/input), sedangkan halaman lama butuh reset dasar. Urutan import CSS: Vuetify SCSS dulu, lalu `app.css`.
7. **Shared components** dibuat di Fase 1–2 lalu dipakai semua batch:
   - `Components/App/PageHeader.vue` — judul, subtitle, slot aksi
   - `Components/App/StatCard.vue` — kartu statistik dashboard
   - `Components/App/DataTable.vue` — `VDataTableServer` + adapter paginator Inertia (`data`/`total`/`links` → `router.get` dengan `preserveState`, `preserveScroll`, `replace`)
   - `Components/App/FlashSnackbar.vue` — `$page.props.flash.success|error` → `VSnackbar`
   - `Components/App/ConfirmDialog.vue` + `composables/useConfirm.js` — pengganti `window.confirm()` di 20+ halaman
   - `Components/App/FormCard.vue` + `FormActions.vue` — kerangka form Create/Edit, submit `useForm` tetap
8. **Form**: tetap pakai `useForm` Inertia. Error ke `:error-messages="form.errors.x"`; file upload ke `VFileInput` + preview; tanggal ke `VTextField type="date"` (bukan flatpickr, agar dependensi minimal).
9. **Tabel**: `VDataTableServer`, sort & items-per-page diteruskan ke query string (controller sudah paginate; parameter tambahan diabaikan bila belum didukung, tidak memecah halaman).
10. **Tema**: palette Materio default (`primary` indigo `#666CFF`, tema light + dark). Branding MANSET via logo/title di nav header. Warna khusus MANSET bisa ditambahkan nanti lewat `plugins/vuetify/theme.js`.
11. **Font**: `webfontloader` dengan Inter (bawaan template). Link Figtree di `app.blade.php` dihapus agar tidak dobel.
12. **Komponen template yang dibuang**: `UpgradeToPro.vue` (upsell), `ErrorHeader.vue` demo, halaman `pages/*` demo, `components.d.ts`/`auto-imports.d.ts` (digenerate ulang), seluruh konfigurasi ESLint/stylelint template (proyek tidak memakainya).

## 8. Dependency yang ditambah (package.json)

Runtime: `vuetify@3.7.5`, `@iconify/vue@4.1.2`, `@iconify-json/ri`, `@iconify-json/bxl`, `@vueuse/core`, `@vueuse/math`, `vue3-perfect-scrollbar`, `webfontloader`, `roboto-fontface`, `@floating-ui/dom`.
Dev: `sass@~1.76.0`, `vite-plugin-vuetify@2.0.3`, `unplugin-auto-import`, `unplugin-vue-components`, `@vitejs/plugin-vue-jsx`, `vite-svg-loader`.
Ditunda sampai Batch 7 (laporan butuh grafik): `apexcharts`, `vue3-apexcharts`.
Tidak dipakai: `vue-router`, `pinia`, `prismjs`, `vue-flatpickr-component`.

## 9. Rencana batch (setiap batch = 1 PR/commit, build lulus)

| Batch | Scope | Exit criteria |
|---|---|---|
| 0. Fondasi | dependency, alias, salin `@core`/`@layouts`/`layouts`/`assets`/`plugins`, `app.js`, `MaterioLayout.vue`, patch Link, `VApp` global, Tailwind preflight off + `.legacy-ui` | Halaman lama tampil sama seperti sebelumnya; `npm run build` lulus; belum ada halaman baru |
| 1. Shell + pilot | Aktifkan `MaterioLayout` untuk Dashboard + Assets/Index; buat `PageHeader`, `StatCard`, `DataTable`, `FlashSnackbar`, `ConfirmDialog` | Dashboard & daftar aset tampil Materio, filter/pagination/delete tetap jalan; halaman lain masih layout lama |
| 2. Aset | Assets Index/Create/Edit/Show | CRUD aset lengkap lewat komponen Vuetify, upload foto/attachment jalan |
| 3. Master data | Categories, Locations, Departments (9 halaman) | CRUD ketiganya jalan |
| 4. Operasional | AssetAssignments/Index, AssetTransfers/Index+Create | Workflow assign/return/transfer jalan |
| 5. Maintenance | Schedules (3), Logs (3) | CRUD jadwal & log jalan |
| 6. Pengadaan | Vendors (3), Requests (2), Orders (1) | CRUD vendor, request, PO jalan |
| 7. Laporan | Reports Index/Assets/Maintenance/Depreciation, Depreciation Index (+ grafik apex jika perlu) | Filter & total laporan sama |
| 8. Auth & sisa | Login, Register, Forgot/Reset/Verify/Confirm, Profile (4), Welcome, error page | Semua halaman Materio; `AuthenticatedLayout`/`GuestLayout` lama dihapus; Tailwind sisa dievaluasi |

Definisi selesai per halaman: props & aksi identik dengan versi lama, tanpa class Tailwind, tidak ada `window.confirm`, flash tampil sebagai snackbar, `npm run build` lulus, `php artisan test` tetap hijau.

## 10. Risiko & mitigasi

| Risiko | Mitigasi |
|---|---|
| Preflight Tailwind merusak widget Vuetify | preflight off; reset scoped `.legacy-ui`; cek visual tiap batch |
| `VApp`/layout dobel menyebabkan error Vuetify | satu `VApp` di root `createInertiaApp`; layout hanya membungkus `VerticalNavLayout` |
| Auto-import salah resolve komponen Vuetify | `Components({ dirs: ['resources/js/@core/components','resources/js/components'], resolvers vuetify })`; build memverifikasi |
| Pagination/sort VDataTableServer tidak cocok paginator Laravel | adapter `DataTable.vue`: map `page`/`itemsPerPage`/`sortBy` ke query, jaga `preserveState` |
| SCSS template tidak tercompile (alias/`@use` path) | alias `@configured-variables` & `@core` disamakan dengan template; verifikasi di Batch 0 |
| Halaman lama regresi akibat reset | `.legacy-ui` dipertahankan sampai Batch 8; uji manual halaman yang belum dimigrasi di Batch 0 |

## 11. Yang diserahkan ke builder

- Detail markup tiap halaman (susunan card, kolom tabel, label).
- Pemetaan ikon `ri-*` untuk menu.
- Komposisi stat card Dashboard dan laporan.
- Urutan kerja internal dalam satu batch serta pemecahan commit.
