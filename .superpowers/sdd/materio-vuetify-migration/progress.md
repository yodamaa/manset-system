# SDD ledger — plan: docs/superpowers/plans/2026-12-16-materio-vuetify-migration.md

Workspace: `.superpowers/sdd/materio-vuetify-migration/`
Worktree: `C:\Users\Lenovo\.local\share\opencode\worktree\42e15e\materio-ui` (branch `feature/materio-ui`, base `355e7df`)

## Pre-flight scan (2026-12-16)

| Pair / task | Shared file or interface | Produces → consumes | Finding |
|---|---|---|---|
| Task 1 ↔ Task 3 | `app.js` imports SCSS/plugins added in Task 2-3; aliases from Task 1 | aliases+`app.css` → `app.js` imports | Clean |
| Task 2 ↔ Task 4 | `resources/js/Layouts/components/*` | Task 2 copies → Task 4 modifies | **Conflict: `resources/js/Layouts` (PascalCase) pre-exists; NTFS case-insensitive, lowercase `resources/js/layouts` merge would break Linux CI.** Ruling: copy template `src/layouts/components` → `resources/js/Layouts/components`; do NOT create lowercase `layouts`. Plan updated. |
| Task 3 ↔ Task 4 | `MaterioLayout.vue` uses `VerticalNavLayout`, `registerPlugins` | Task 3 wires VApp+plugins; Task 4 adds layout | Clean |
| Task 4 ↔ Task 7 | `MaterioLayout` interface (default slot, no props) | Task 4 produces → Task 7+ consumes | Clean |
| Task 5 ↔ Task 6 | `buildIndexQuery`, `tablePageMeta`, `confirmStore` | Task 5 produces → Task 6/7 consume | Clean (signatures match) |
| Task 6 ↔ Task 7 | shared components | Task 6 produces → Task 7 pattern | Clean |
| Task 7 ↔ Task 8–13 | pola Index/Form | pattern reuse | Clean |
| Task 1 ↔ Task 14 | layout lama dihapus Task 14, dimodifikasi Task 1 (`.legacy-ui`) | sequential | Clean |
| Task 1 self | `.legacy-ui` scope | body vs wrapper | **Fix: class di root layout lama, bukan `<body>` (plan sudah diperbaiki di self-review)** |
| Task 2 self | `build-icons.js` `require` di ESM | — | **Fix: `createRequire` (di plan)** |
| Task 4 self | `route()` tanpa import `ziggy-js` | ZiggyVue global | **Fix: pakai global `route()` (di plan)** |
| Task 6 self | `FormActions` tombol batal | — | **Fix: `<Link :href>` membungkus `VBtn` (di plan)** |
| Task 14 self | grep Tailwind | — | **Fix: grep pola spesifik, bukan `class="` (di plan)** |

## Rulings

- **Ruling (test env): `php artisan test` dijalankan dengan `.env.testing` sqlite `:memory:`** — fitur test pakai `RefreshDatabase`; menjalankan terhadap MySQL `manset_system` (dev DB user) akan menghapus data. `.env.testing` dibuat di worktree, tidak di-commit ke repo main. Biaya salah: kalau sqlite gagal di migrasi, fallback ke DB MySQL terpisah `manset_system_test` (butuh izin user).
- **Ruling (workspace manual): tidak ada `bash` di lingkungan Windows; skrip `sdd-workspace`/`task-brief`/`review-package` tidak bisa dijalankan** — ledger, brief, dan review package dibuat manual di workspace ini mengikuti konvensi namanya. Brief = header plan + teks task; review package = `git log`/`diff --stat`/`diff -U10` range BASE..HEAD ditulis ke file.
- **Ruling (folder shell): komponen shell template masuk `resources/js/Layouts/components/`**, bukan folder `layouts` baru. Lihat pre-flight.

## Baseline

- npm install: 146 packages OK (worktree).
- composer install: berjalan.
- Baseline test: belum dijalankan (menunggu vendor).

## Task status

- Task 1: pending
- Task 2: pending
- Task 3: pending
- Task 4: pending
- Task 5: pending
- Task 6: pending
- Task 7: pending
- Task 8: pending
- Task 9: pending
- Task 10: pending
- Task 11: pending
- Task 12: pending
- Task 13: pending
- Task 14: pending
