# Profil Siswa Minahasa

Aplikasi web untuk mengelola dan menganalisis data sekolah di Kabupaten Minahasa. Mendukung impor CSV, pengelolaan data, analitik K-Means, visualisasi, dan pembuatan laporan. Tampilan admin menggunakan layout sidebar dengan tema warna kuning–hitam–putih.

## Daftar Isi
- [Teknologi](#teknologi)
- [Struktur Proyek](#struktur-proyek)
- [Instalasi & Konfigurasi](#instalasi--konfigurasi)
- [Autentikasi](#autentikasi)
- [Fitur Utama](#fitur-utama)
  - [Dashboard](#dashboard)
  - [Data Sekolah](#data-sekolah)
  - [Analitik (K-Means)](#analitik-k-means)
  - [Visualisasi](#visualisasi)
  - [Laporan](#laporan)
  - [Pengguna (RBAC Placeholder)](#pengguna-rbac-placeholder)
- [Tata Letak & Tema](#tata-letak--tema)
- [Routing & URL Rewriting](#routing--url-rewriting)
- [Skema Database](#skema-database)
- [Pengembangan & Catatan Teknis](#pengembangan--catatan-teknis)
- [Roadmap](#roadmap)

---

## Teknologi
- PHP 8+ (strict types)
- MySQL/MariaDB (PDO)
- Apache (XAMPP) dengan mod_rewrite
- Bootstrap 5, Bootstrap Icons, Chart.js

## Struktur Proyek
```
c:\xampp\htdocs\profil-siswa\
  app/
    config/         // Konfigurasi BASE_URL & DB
    controllers/    // Controller MVC
    core/           // Inti mini-framework (App, Controller, Database, Helpers)
    models/         // Model (User, School, Clusterer)
    views/          // View + layout (default/public/auth)
  assets/
    css/style.css   // Tema kuning–hitam–putih
    js/app.js
    sample/sample_sekolah.csv // Template CSV
  public/
    index.php       // Front controller
    .htaccess       // Rewrite rules
  database.sql      // Skema & contoh data admin
```

## Instalasi & Konfigurasi
1) Pasang XAMPP (Apache + MySQL) dan jalankan Apache, MySQL.
2) Salin proyek ke htdocs:
   - Ekstrak/Salin folder ini menjadi `C:\xampp\htdocs\profil-siswa`.
3) Import database:
   - Buka `http://localhost/phpmyadmin` → buat DB bila belum ada (nama: `profil_siswa`).
   - Import file `database.sql` ke DB tersebut.
4) Konfigurasi aplikasi (`app/config/config.php`):
   - `BASE_URL`: sesuaikan folder. Default sudah ke `/profil-siswa/public`.
   - `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` → sesuaikan kredensial MySQL Anda.
5) Aktifkan mod_rewrite dan `.htaccess`:
   - Di XAMPP Control Panel → Apache → Config → `httpd.conf` → pastikan `LoadModule rewrite_module modules/mod_rewrite.so` tidak dikomentari.
   - Di file konfigurasi vhost/Apache, pastikan `AllowOverride All` pada DocumentRoot agar `.htaccess` aktif.
   - `.htaccess` root proyek akan merutekan `http://localhost/profil-siswa/` ke `public/` otomatis.
6) Akses aplikasi:
   - Buka `http://localhost/profil-siswa/` (root akan diarahkan ke public & halaman awal).
   - Halaman login: `http://localhost/profil-siswa/public/Auth/login`.

## Autentikasi
- Halaman login: `Auth/login` (layout auth yang bersih).
- Setelah login, admin diarahkan ke `Dashboard/index`.
- Logout: `Auth/logout`.
- Catatan password: saat ini sistem menggunakan password plaintext (sesuai permintaan). Kolom yang dipakai `users.password_hash` namun berisi plaintext. Untuk produksi, disarankan kembali ke `password_hash/password_verify`.

## Fitur Utama
### Dashboard
- KPI ringkas:
  - Total Sekolah, Total SD/SMP/SMA, Total Guru.
  - Opsional: Total Siswa, Total Rombel (tampil N/A jika kolom tidak ada).
  - Rasio Siswa/Guru & Siswa/Rombel (ditampilkan jika kolom tersedia & bernilai).
- Grafik sederhana ilustrasi (Chart.js).

### Data Sekolah
- List, pencarian nama sekolah, filter per kecamatan.
- Upload CSV (pemisah `;`) dengan validasi CSRF.
- Preview CSV (10 baris) sebelum import.
- Template CSV dapat diunduh (lihat tombol Template pada halaman Data Sekolah) → contoh `assets/sample/sample_sekolah.csv`.
- Skema CSV saat ini (urut kolom):
  - `id_sekolah; kecamatan; nama_sekolah; jenjang; status; siswa; guru_l; guru_p`
  - Minimal wajib: `kecamatan`, `nama_sekolah` (kolom lain boleh kosong).
- Import melakukan upsert berdasarkan `id_sekolah` (jika ada), bila kosong fallback ke `(kecamatan, nama_sekolah)`.

### Analitik (K-Means)
- Pilih fitur (skema baru: `siswa`, `guru_l`, `guru_p`).
- Tentukan jumlah cluster `k` (min 2).
- Opsi skaler (placeholder UI: None/Standard/MinMax).
- Hasil:
  - Tabel anggota cluster (menampilkan detail sekolah + label C0/C1/…).
  - Deskripsi cluster otomatis (tinggi/sedang/rendah per fitur berdasarkan centroid).
  - Tabel centroid per fitur.
  - Silhouette score (riil) untuk kualitas pemisahan cluster.
  - Scatter 2 fitur pertama yang dipilih.

### Visualisasi
- Pilih 2 fitur (X/Y) dari `siswa`, `guru_l`, `guru_p` untuk scatter.
- Tabel distribusi per kecamatan dan per jenjang.

### Laporan
- Filter: Nama/Kecamatan/Jenjang/Status.
- Tabel hasil sesuai filter.
- Export CSV (delimiter `;`) sesuai filter aktif.

### Pengguna (RBAC Placeholder)
- Daftar pengguna (id, nama, email), tombol Tambah Pengguna.
- Form tambah pengguna dengan CSRF.
- Peran/role saat ini placeholder (default ditampilkan sebagai `admin`). Untuk RBAC penuh:
  - Tambahkan kolom `role` pada tabel `users`.
  - Terapkan guard berbasis role di masing-masing controller/aksi.

## Tata Letak & Tema
- Layout default (authenticated): sidebar (hitam), top bar & bottom bar (dalam konten), tema kuning–hitam–putih.
- Layout public: untuk landing page sederhana dengan CTA.
- Layout auth: untuk halaman login, tampilan minimalis tanpa sidebar.
- Gaya (tema) di `assets/css/style.css`.

## Routing & URL Rewriting
- Front controller: `public/index.php` mem-boot aplikasi, memproses parameter `?url=` dari `.htaccess`.
- Contoh route:
  - `Home/index` → Landing (public layout)
  - `Auth/login`, `Auth/logout`, `Auth/registerAdmin` (auth layout)
  - `Dashboard/index`
  - `School/index`, `School/upload`
  - `Cluster/index`
  - `Visualization/index`
  - `Reports/index`
  - `Users/index`, `Users/create`
- Root `.htaccess` akan merutekan `http://localhost/profil-siswa/` ke `public/` otomatis (tanpa perlu `/public`).

## Penjelasan Halaman
- Home (Landing): Halaman publik dengan hero, fitur ringkas, CTA ke Data/Log in.
- Auth/Login: Form login admin (gaya Sneat). Setelah masuk diarahkan ke Dashboard.
- Dashboard: KPI (Total Sekolah, Total SD/SMP/SMA dari `jenjang`, Total Siswa, Total Guru, rasio). Grafik ringkas.
- Data Sekolah: List + filter, Upload CSV `;` + Preview 10 baris, Template CSV tersedia.
- Analitik (K-Means): Pilih fitur & k → Run → hasil cluster (tabel, centroid, deskripsi), Silhouette score, scatter.
- Visualisasi: Scatter X vs Y (pilihan fitur), tabel distribusi per kecamatan & jenjang.
- Laporan: Filter (nama/kecamatan/jenjang/status), tabel hasil, Export CSV.
- Pengguna: Daftar akun dan Tambah Pengguna.

## Troubleshooting
- 404 atau tidak masuk ke halaman awal:
  - Pastikan `.htaccess` di root proyek aktif (lihat langkah mod_rewrite & AllowOverride All).
  - Akses `http://localhost/profil-siswa/` (root) atau `http://localhost/profil-siswa/public/`.
- Asset tampilan tidak maksimal:
  - Template vendor (Sneat) saat ini menggunakan file placeholder. Ganti dengan file asli vendor pada path `assets/vendor/**` dan `assets/js/**` bila ingin tampilan identik 100%.
- Login gagal:
  - Pastikan user admin ada di DB (lihat `database.sql`) atau buat via Pengguna → Tambah Pengguna.

## Skema Database
- File: `database.sql`.
- Tabel `users`:
  - `id`, `name`, `email` (unik), `password_hash` (saat ini plaintext), `created_at`.
  - Seeder: 1 admin (`admin@example.com`) dengan password default (lihat catatan di file SQL).
- Tabel `schools`:
  - `id`, `kecamatan`, `nama_sekolah`, `jumlah_sd`, `jumlah_smp`, `jumlah_sma`, `jumlah_guru`, `jumlah_negeri`, `jumlah_swasta`, `created_at`.
  - Disarankan menambah kolom opsional: `jumlah_siswa`, `jumlah_rombel` untuk KPI rasio.

## Pengembangan & Catatan Teknis
- Namespace:
  - Core: `AppCore` (App, Controller, Database, Helpers)
  - Controller: `AppControllers`
  - Model: `AppModels`
- Controller base (`app/core/Controller.php`):
  - `view($view, $data = [], $layout = 'default')` mendukung `default`, `public`, `auth`, atau tanpa layout (`null`).
  - `model($name)` untuk memanggil model.
  - `redirect($path)` utilitas redirect.
- Database (`app/core/Database.php`): koneksi singleton PDO dengan UTF8MB4.
- Security:
  - CSRF token untuk form POST (`csrf_token()` dan `check_csrf()`).
  - Password saat ini plaintext (sesuai kebutuhan uji). Untuk produksi, gunakan `password_hash()` & `password_verify()`.
- Tema & UI:
  - Sidebar hitam, primary kuning, komponen putih.
  - Bootstrap Icons digunakan untuk ikon menu.

## Roadmap
- Ekspor CSV/PDF (implementasi server-side & template PDF).
- Perhitungan grafik Elbow & Silhouette (nyata) dan PCA 2D dari matrix fitur.
- RBAC penuh (role pada `users`, guard per aksi, UI manajemen peran).
- Audit log untuk impor & perubahan data.
- Validasi & notifikasi yang lebih kaya pada upload/import.
- Pagination dan sorting server-side pada tabel data sekolah & pengguna.

---

Jika Anda mengalami masalah setup (URL, rewrite, session/CSRF), pastikan:
- `BASE_URL` sudah sesuai folder (`/profil-siswa/public`).
- mod_rewrite aktif dan `AllowOverride All`.
- Database `profil_siswa` sudah diimport.
- Coba akses route via `http://localhost/profil-siswa/public/...`.

