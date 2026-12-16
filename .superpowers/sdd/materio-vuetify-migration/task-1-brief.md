# Task 1: Fondasi dependency + build pipeline

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Setup dependency Vuetify, Vitest, alias Vite, matikan Tailwind preflight, dan pasang `.legacy-ui` scope di layout lama.

**Architecture:** Modifikasi konfigurasi build tanpa mengubah fungsionalitas; siapkan coexistence Tailwind legacy + Vuetify baru.

**Tech Stack:** Laravel 11, Vite 5, Tailwind, Vuetify 3.7.5, Vitest.

**Spec:** `docs/superpowers/specs/2026-12-16-materio-vuetify-migration-design.md`

## Global Constraints

- Template sumber: `D:\REHAN\materio-vuetify-vuejs-admin-template-free\javascript-version` (read-only).
- Backend tidak berubah.
- Vuetify 3.7.5, sass ~1.76.0, vite-plugin-vuetify 2.0.3.
- Aliases: `@`, `@core`, `@layouts`, `@images`, `@styles`, `@configured-variables`.
- Halaman belum dimigrasi tetap pakai AuthenticatedLayout (dibungkus `.legacy-ui`).

---

### Task 1 Details (from Plan)

**Files:**
- Modify: `package.json`
- Modify: `vite.config.js`
- Modify: `jsconfig.json`
- Modify: `tailwind.config.js`
- Modify: `resources/css/app.css`
- Create: `vitest.config.js`
- Modify: `resources/views/app.blade.php`
- Modify: `resources/js/Layouts/AuthenticatedLayout.vue`
- Modify: `resources/js/Layouts/GuestLayout.vue`

- [ ] **Step 1: Install dependency** (sudah selesai di worktree via `npm install`).
- [ ] **Step 2: Ganti `vite.config.js`** dengan konfigurasi plugin Vuetify, auto-import, svgLoader, dan resolve aliases.
- [ ] **Step 3: Tambah alias ke `jsconfig.json`** (`@core/*`, `@layouts/*`, `@images/*`, `@styles/*`).
- [ ] **Step 4: Matikan Tailwind preflight** (`corePlugins: { preflight: false }`).
- [ ] **Step 5: `resources/css/app.css` jadi utilities-only** + tambah rule `.legacy-ui` reset minimal.
- [ ] **Step 6: Tambah test runner** `vitest.config.js` + script `"test:js": "vitest run"` di `package.json`.
- [ ] **Step 7: `app.blade.php` & Layout lama** — hapus font Figtree, body tetap `antialiased`, tambah class `legacy-ui` ke root div `AuthenticatedLayout.vue` dan `GuestLayout.vue`.
- [ ] **Step 8: Build + smoke legacy** (`npm run build`, pastikan `/dashboard` aman).
- [ ] **Step 9: Commit**
