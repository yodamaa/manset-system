# Dokumen Persyaratan Produk (PRD)
## Sistem Manajemen Aset Kantor

---

## 1. Ikhtisar Proyek

### 1.1 Nama Produk
**Sistem Manajemen Aset Kantor**

### 1.2 Tujuan
Aplikasi web untuk mengelola aset kantor secara terpusat. Pelacakan lokasi, kondisi, perawatan, dan siklus hidup aset dari pengadaan sampai pembuangan.

### 1.3 Stack Teknis
- **Backend**: Laravel 11.x
- **Frontend**: Vue.js 3 dengan Inertia.js
- **Database**: MySQL 8.0
- **Framework UI**: Tailwind CSS
- **Tambahan**: Ziggy (helper route), Spatie Permissions

---

## 2. Peran Pengguna & Hak Akses

### 2.1 Super Admin
- Akses penuh ke semua modul
- Kelola pengguna dan peran
- Konfigurasi sistem
- Lihat semua laporan dan analitik

### 2.2 Admin
- Kelola aset (CRUD)
- Setujui permintaan aset
- Kelola departemen dan lokasi
- Buat laporan
- Kelola jadwal perawatan

### 2.3 Manager
- Lihat aset di departemen sendiri
- Ajukan permintaan aset baru
- Setujui penugasan aset untuk tim
- Lihat laporan departemen

### 2.4 Karyawan
- Lihat aset yang ditugaskan
- Ajukan penugasan aset
- Laporkan masalah aset
- Lihat riwayat aset pribadi

---

## 3. Fitur Utama

### 3.1 Manajemen Aset

#### 3.1.1 Pendaftaran Aset
- **Kolom Input**:
  - Kode Aset (otomatis, unik)
  - Nama Aset
  - Kategori (dropdown: Komputer, Furnitur, Kendaraan, Peralatan, dll.)
  - Merek/Pabrikan
  - Model/Tipe
  - Nomor Seri
  - Tanggal Pembelian
  - Harga Pembelian
  - Pemasok
  - Masa Garansi
  - Tanggal Kadaluarsa Garansi
  - Kondisi (Baru, Baik, Cukup, Rusak, Rusak Parah)
  - Status (Tersedia, Ditugaskan, Dalam Perawatan, Dipensiunkan)
  - Lokasi/Departemen
  - Deskripsi
  - Foto (unggah banyak)
  - Lampiran (faktur, dokumen garansi, manual)

#### 3.1.2 Daftar Aset
- Tabel dengan filter: kategori, status, lokasi, kondisi
- Pencarian: kode aset, nama, nomor seri
- Kolom dapat diurutkan
- Aksi massal: ekspor, cetak QR code, pembaruan massal
- Paginasi
- Modal tampilan cepat

#### 3.1.3 Detail Aset
- Informasi aset lengkap
- Riwayat penugasan
- Riwayat perawatan
- Perhitungan depresiasi
- QR code untuk aset
- Tombol aksi: Edit, Hapus, Tugaskan, Perawatan, Transfer

#### 3.1.4 Penugasan Aset
- Tugaskan ke karyawan
- Tanggal penugasan
- Tanggal perkiraan pengembalian
- Kondisi saat penugasan
- Catatan
- Tanda tangan/persetujuan digital
- Kirim notifikasi ke karyawan

#### 3.1.5 Transfer Aset
- Transfer antar lokasi/departemen
- Alasan transfer
- Alur persetujuan
- Pembuatan dokumen transfer
- Perbarui lokasi aset secara otomatis

#### 3.1.6 Pensiun/Pembuangan Aset
- Alasan pensiun (Akhir Masa Pakai, Rusak Tidak Dapat Diperbaiki, Hilang, Dijual)
- Tanggal pembuangan
- Metode pembuangan
- Nilai pembuangan
- Persetujuan diperlukan
- Arsipkan catatan aset

### 3.2 Manajemen Kategori
- CRUD kategori dan subkategori
- Kode kategori
- Tingkat depresiasi per kategori
- Kolom kustom per kategori

### 3.3 Manajemen Lokasi & Departemen
- CRUD lokasi (Gedung, Lantai, Ruang)
- CRUD departemen
- Hubungkan departemen ke lokasi
- Struktur hierarkis

### 3.4 Manajemen Perawatan

#### 3.4.1 Jadwal Perawatan
- Perawatan terjadwal (berulang)
- Kalender perawatan preventif
- Jenis perawatan: Pembersihan, Inspeksi, Perbaikan, Peningkatan
- Tugaskan teknisi
- Kirim notifikasi pengingat

#### 3.4.2 Log Perawatan
- Catat perawatan aktual
- Tanggal perawatan
- Teknisi
- Deskripsi pekerjaan
- Suku cadang yang digunakan
- Biaya
- Tanggal perawatan berikutnya
- Foto sebelum/sesudah
- Status perawatan: Dijadwalkan, Sedang Berjalan, Selesai, Dibatalkan

#### 3.4.3 Pelaporan Masalah
- Karyawan melaporkan masalah aset
- Kategori masalah: Perangkat Keras, Perangkat Lunak, Kerusakan Fisik
- Prioritas: Rendah, Sedang, Tinggi, Kritis
- Deskripsi dan foto
- Buat tiket perawatan otomatis
- Lacak waktu penyelesaian

### 3.5 Pengadaan & Permintaan

#### 3.5.1 Permintaan Aset
- Karyawan mengajukan aset baru
- Alasan permintaan
- Spesifikasi yang diinginkan
- Estimasi anggaran
- Alur persetujuan (Manager → Admin → Super Admin)
- Pelacakan status

#### 3.5.2 Purchase Order (PO)
- Buat PO dari permintaan yang disetujui
- Pemilihan vendor
- Pembuatan nomor PO
- Detail item dan kuantitas
- Perkiraan tanggal pengiriman
- Lacak status PO: Draf, Terkirim, Diakui, Diterima, Selesai

#### 3.5.3 Penerimaan Aset
- Terima aset yang dibeli
- Cocokkan dengan PO
- Pemeriksaan kualitas
- Buat catatan aset otomatis
- Perbarui inventaris

### 3.6 Manajemen Depresiasi
- Perhitungan depresiasi otomatis
- Metode: Garis Lurus, Saldo Menurun
- Jadwal depresiasi bulanan
- Nilai buku saat ini
- Nilai sisa
- Laporan depresiasi

### 3.7 Laporan & Analitik

#### 3.7.1 Laporan Standar
- Laporan Inventaris Aset (per kategori, lokasi, status)
- Laporan Penugasan Aset
- Laporan Biaya Perawatan
- Laporan Depresiasi
- Laporan Pemanfaatan Aset
- Laporan Aset Dipensiunkan
- Ringkasan Nilai Aset

#### 3.7.2 Opsi Ekspor
- PDF
- Excel
- CSV

#### 3.7.3 Analitik Dashboard
- Jumlah total aset per status
- Total nilai aset
- Biaya perawatan (bulanan/tahunan)
- Aset mendekati kadaluarsa garansi
- Perawatan terlambat
- Distribusi aset per kategori (grafik)
- Tren nilai aset (grafik)
- Timeline aktivitas terbaru

### 3.8 Integrasi QR Code
- Buat QR code otomatis per aset
- QR code berisi: kode aset, nama, lokasi
- Cetak label QR
- Pindai QR untuk melihat detail aset (ramah seluler)
- Pembuatan QR massal

### 3.9 Notifikasi
- Notifikasi email:
  - Aset ditugaskan kepada Anda
  - Perawatan jatuh tempo
  - Garansi mendekati kadaluarsa
  - Pembaruan status permintaan
  - Notifikasi transfer aset
- Pusat notifikasi dalam aplikasi
- Preferensi notifikasi per pengguna

### 3.10 Jejak Audit
- Catat semua aksi: buat, ubah, hapus, tugaskan, transfer
- Lacak pengguna, waktu, perubahan
- Lihat riwayat audit per aset
- Log audit seluruh sistem

---

## 4. Persyaratan Antarmuka Pengguna

### 4.1 Tata Letak
- Navigasi sidebar responsif
- Navbar atas dengan menu pengguna dan notifikasi
- Navigasi breadcrumb
- Responsif seluler (tabel berubah menjadi kartu)

### 4.2 Struktur Halaman

#### Dashboard
- `/dashboard` - Analitik dan statistik cepat

#### Aset
- `/assets` - Daftar aset
- `/assets/create` - Tambah aset baru
- `/assets/{id}` - Detail aset
- `/assets/{id}/edit` - Ubah aset
- `/assets/{id}/assign` - Tugaskan aset
- `/assets/{id}/transfer` - Transfer aset
- `/assets/{id}/maintenance` - Log perawatan

#### Kategori
- `/categories` - Manajemen kategori

#### Lokasi
- `/locations` - Manajemen lokasi

#### Departemen
- `/departments` - Manajemen departemen

#### Perawatan
- `/maintenance` - Daftar perawatan
- `/maintenance/schedule` - Jadwal perawatan
- `/maintenance/{id}` - Detail perawatan
- `/issues` - Laporan masalah

#### Permintaan
- `/requests` - Daftar permintaan aset
- `/requests/create` - Permintaan baru
- `/requests/{id}` - Detail permintaan

#### Pengadaan
- `/procurement/purchase-orders` - Daftar PO
- `/procurement/purchase-orders/create` - Buat PO
- `/procurement/vendors` - Manajemen vendor

#### Laporan
- `/reports` - Pemilihan laporan
- `/reports/inventory` - Laporan inventaris
- `/reports/depreciation` - Laporan depresiasi
- `/reports/maintenance` - Laporan perawatan

#### Pengaturan
- `/settings/users` - Manajemen pengguna
- `/settings/roles` - Manajemen peran
- `/settings/profile` - Profil pengguna
- `/settings/system` - Pengaturan sistem

### 4.3 Komponen UI
- DataTables dengan paginasi sisi server
- Formulir modal
- Dialog konfirmasi
- Notifikasi toast
- Status pemuatan
- Status kosong
- Umpan balik validasi formulir
- Pratinjau unggahan file
- Pemilih tanggal
- Dropdown pilihan (dapat dicari)
- Pilihan ganda
- Editor teks kaya (untuk deskripsi)

---

## 5. Persyaratan Teknis

### 5.1 Skema Database

#### Tabel
- `users` - Pengguna sistem
- `roles` - Peran pengguna
- `permissions` - Izin sistem
- `role_has_permissions` - Pivot izin peran
- `model_has_roles` - Pivot peran pengguna
- `assets` - Tabel aset utama
- `categories` - Kategori aset
- `locations` - Lokasi
- `departments` - Departemen
- `asset_assignments` - Riwayat penugasan aset
- `asset_transfers` - Catatan transfer
- `maintenance_schedules` - Jadwal perawatan
- `maintenance_logs` - Catatan perawatan aktual
- `issues` - Laporan masalah
- `asset_requests` - Permintaan aset
- `purchase_orders` - Purchase order
- `purchase_order_items` - Item baris PO
- `vendors` - Data pemasok/vendor
- `depreciation_schedules` - Catatan depresiasi
- `notifications` - Notifikasi dalam aplikasi
- `audit_logs` - Jejak audit sistem
- `settings` - Konfigurasi sistem

### 5.2 Persyaratan Backend
- Arsitektur API RESTful (ditangani Inertia)
- Validasi permintaan (Form Requests)
- Otorisasi (Policies)
- Penanganan unggahan file (lokal/S3)
- Optimasi gambar
- Pembuatan QR code (SimpleSoftwareIO/simple-qrcode)
- Ekspor Excel (Maatwebsite/Laravel-Excel)
- Pembuatan PDF (barryvdh/laravel-dompdf)
- Antrean pekerjaan (email, laporan)
- Penjadwalan tugas (perhitungan depresiasi, pengingat perawatan)
- Otomasi backup database

### 5.3 Persyaratan Frontend
- Vue 3 Composition API
- Inertia.js untuk perilaku SPA
- Penanganan formulir dengan useForm
- Validasi sisi klien
- Komponen yang dapat digunakan ulang
- Manajemen state (props/provide-inject)
- Lazy loading
- Lazy loading gambar
- Responsif mobile-first
- Aksesibilitas (label ARIA)

### 5.4 Keamanan
- Autentikasi (Laravel Breeze/Jetstream)
- Perlindungan CSRF
- Pencegahan XSS
- Pencegahan injeksi SQL (Eloquent)
- Pembatasan laju
- Sanitasi input
- Validasi unggahan file
- Kontrol akses berbasis peran
- Hashing kata sandi aman
- Manajemen sesi

### 5.5 Performa
- Pengindeksan database
- Optimasi kueri (eager loading)
- Caching (config, routes, views)
- Kompilasi aset (Vite)
- Optimasi gambar
- Lazy loading gambar
- Paginasi
- Kompresi respons API

---

## 6. Persyaratan Non-Fungsional

### 6.1 Performa
- Waktu muat halaman < 2 detik
- Respons API < 500ms
- Mendukung 100 pengguna bersamaan
- Kueri database dioptimalkan

### 6.2 Skalabilitas
- Menangani 10.000+ aset
- Mendukung banyak lokasi
- Siap untuk deployment cloud

### 6.3 Ketersediaan
- Uptime 99%
- Backup otomatis (harian)
- Logging kesalahan dan pemantauan

### 6.4 Kemudahan Penggunaan
- Navigasi intuitif
- Pelatihan minimal
- UI/UX konsisten
- Ramah seluler

### 6.5 Dukungan Browser
- Chrome (2 versi terbaru)
- Firefox (2 versi terbaru)
- Safari (2 versi terbaru)
- Edge (2 versi terbaru)

---

## 7. Fase Pengembangan

### Fase 1: Fondasi (Minggu 1-2)
- Setup proyek (Laravel + Inertia + Vue)
- Desain database dan migrasi
- Sistem autentikasi
- Setup peran dan izin
- Tata letak dan navigasi dasar

### Fase 2: Manajemen Aset Inti (Minggu 3-4)
- CRUD aset
- Manajemen kategori
- Manajemen lokasi/departemen
- Penugasan aset
- Transfer aset
- Unggah file

### Fase 3: Modul Perawatan (Minggu 5)
- Penjadwalan perawatan
- Log perawatan
- Pelaporan masalah
- Notifikasi

### Fase 4: Pengadaan (Minggu 6)
- Permintaan aset
- Alur persetujuan
- Purchase order
- Manajemen vendor

### Fase 5: Fitur Lanjutan (Minggu 7-8)
- Perhitungan depresiasi
- Pembuatan QR code
- Laporan dan analitik
- Widget dashboard
- Jejak audit

### Fase 6: Pengujian & Deployment (Minggu 9-10)
- Unit testing
- Feature testing
- UAT
- Perbaikan bug
- Dokumentasi
- Deployment

---

## 8. Metrik Keberhasilan

### 8.1 Metrik Bisnis
- Kurangi waktu pelacakan aset sebesar 70%
- Visibilitas aset 100%
- Kurangi biaya perawatan sebesar 20%
- Hilangkan dokumen manual

### 8.2 Metrik Teknis
- Cakupan pengujian 95%
- Tingkat kesalahan < 1%
- Waktu muat halaman < 2 detik
- Uptime 99%

### 8.3 Metrik Pengguna
- Tingkat adopsi pengguna > 90%
- Skor kepuasan pengguna > 4/5
- Pengurangan tiket dukungan sebesar 50%

---

## 9. Risiko & Mitigasi

| Risiko | Dampak | Mitigasi |
|--------|--------|----------|
| Kehilangan data | Tinggi | Backup otomatis, replikasi database |
| Pelanggaran keamanan | Tinggi | Audit keamanan, pengujian penetrasi |
| Adopsi pengguna rendah | Sedang | Pelatihan pengguna, UI/UX intuitif |
| Masalah performa | Sedang | Load testing, optimasi |
| Scope creep | Sedang | Manajemen perubahan yang ketat |
| Ketergantungan pihak ketiga | Rendah | Pembaruan berkala, opsi cadangan |

---

## 10. Peningkatan Masa Depan (Pasca-Launch)

- Aplikasi seluler (React Native/Flutter)
- Pemindaian barcode
- Integrasi sensor IoT
- Prediksi perawatan berbasis AI
- Manajemen sewa aset
- Dukungan multi-bahasa
- Dukungan multi-mata uang
- API untuk integrasi pihak ketiga
- Analitik lanjutan (alat BI)
- Pelacakan asuransi aset
- Manajemen kontrak
- Pelacakan kepatuhan
- Sistem pemesanan aset (ruang rapat, kendaraan)

---

## 11. Glosarium

- **Aset**: Barang milik perusahaan yang perlu dilacak
- **Kode Aset**: Pengenal unik untuk setiap aset
- **Penugasan**: Proses memberikan aset kepada karyawan
- **Transfer**: Perpindahan aset antar lokasi/departemen
- **Depresiasi**: Penurunan nilai aset seiring waktu
- **Perawatan**: Perawatan berkala atau perbaikan aset
- **Pengadaan**: Proses pengadaan aset baru
- **Pembuangan**: Proses penghapusan/pensiun aset
- **Nilai Buku**: Nilai aset setelah depresiasi
- **Nilai Sisa**: Nilai sisa aset di akhir masa manfaat

---

## 12. Lampiran

### 12.1 Dokumen Referensi
- Laravel Documentation: https://laravel.com/docs
- Inertia.js Documentation: https://inertiajs.com
- Vue 3 Documentation: https://vuejs.org
- Tailwind CSS: https://tailwindcss.com

### 12.2 Kontak
- Product Owner: [Nama]
- Tech Lead: [Nama]
- Project Manager: [Nama]

---

**Versi Dokumen**: 1.0  
**Terakhir Diperbarui**: 2026-12-08  
**Status**: Draf