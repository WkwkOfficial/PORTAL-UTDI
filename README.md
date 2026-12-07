# Portal Layanan Mahasiswa — Universitas Teknologi Digital Indonesia (UTDI)

Portal web terpusat yang memudahkan mahasiswa **Universitas Teknologi Digital Indonesia (UTDI)** mengakses berbagai tautan layanan kampus secara cepat dan terstruktur. Dilengkapi dengan fitur pintasan populer, pencarian instan, filter kategori layanan, tanya jawab (FAQ), informasi kontak bantuan resmi, serta dashboard admin multi-divisi untuk mengelola data layanan secara dinamis.

---

## Fitur Utama

### Halaman Publik (Mahasiswa)
- **Direktori Layanan Terkategori:** Pengelompokan tautan berdasarkan unit/divisi **Akademik**, **Perpustakaan**, dan **UPT Lab & Sertifikasi**.
- **Pintasan Prioritas & Pencarian Real-Time:** Kartu pintasan populer, chip pencarian cepat, serta pencarian dan filter instan tanpa memuat ulang halaman (mendukung shortcut `/` atau `Ctrl+K`).
- **Jadwal Tayang & Penanda Akun Khusus:** Dukungan penjadwalan tampil otomatis (`published_at` & `expired_at`) serta label peringatan *Wajib Akun Student* untuk formulir yang memerlukan email institusi (`@students.utdi.ac.id`).
- **Tanya Jawab & Kontak Bantuan Resmi:** Accordion FAQ layanan dan akses langsung (beserta salin otomatis) ke WhatsApp, Instagram, dan Email resmi kampus.
- **Desain Responsif:** Tampilan dioptimalkan untuk Desktop, Laptop, Tablet, maupun Smartphone.

### Panel Administrator (Multi-Divisi)
- **Pemisahan Akses per Divisi:**
  - **Super Admin:** Mengelola tautan layanan di seluruh divisi serta menambah, mengubah, dan menghapus akun admin tiap divisi melalui menu **Akun Divisi** (`/admin/users`).
  - **Admin Divisi:** Hanya dapat melihat, menambah, mengubah, menghapus (soft delete), dan memulihkan tautan layanan milik divisinya masing-masing (**Akademik**, **Perpustakaan**, atau **UPT Lab & Sertifikasi**). Akses ke divisi lain maupun halaman manajemen akun ditolak (`403 Forbidden`).
- **Manajemen Layanan (CRUD, Soft Delete & Jadwal Tayang):** Menambah, mengubah, mengurutkan, menjadwalkan waktu tayang (`Mulai Tayang` & `Selesai Tayang`), mengaktifkan/menonaktifkan, memindahkan layanan ke tab *Terhapus*, dan memulihkannya kembali.
- **Keamanan Akun:** Pembaruan kata sandi mandiri melalui menu **Ganti Password** (`/admin/password`) serta proteksi tab sesi admin.

---

## Teknologi yang Digunakan

- **Backend:** PHP 8.3+ & Laravel 13
- **Frontend:** Blade Templates, Tailwind CSS, Vanilla JavaScript
- **Database:** SQLite (default lokal) / MySQL / MariaDB
- **Containerization:** Docker & Docker Compose (Nginx, PHP-FPM, Supervisor)

---

## Panduan Instalasi (Lokal)

1. **Clone repositori:**
   ```bash
   git clone https://github.com/WkwkOfficial/PORTAL-UTDI.git
   cd PORTAL-UTDI
   ```

2. **Install dependensi PHP:**
   ```bash
   composer install
   ```
   *(Opsional jika ingin kompilasi aset lokal via Vite: `npm install && npm run build`.)*

3. **Konfigurasi file environment:**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   Sesuaikan pengaturan koneksi database (`DB_CONNECTION`, `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`) di dalam file `.env`. Secara default lokal memakai `DB_CONNECTION=sqlite` (`database/database.sqlite`).

4. **Jalankan migrasi database dan data awal (seeder):**
   ```bash
   php artisan migrate --seed
   ```
   *(Opsional: tambahkan `ADMIN_DEFAULT_PASSWORD=...` di `.env` sebelum menjalankan seeder jika ingin mengatur kata sandi bawaan khusus.)*

5. **Jalankan server pengembangan:**
   ```bash
   php artisan serve
   ```
   Akses portal publik di `http://127.0.0.1:8000` dan halaman login admin di `http://127.0.0.1:8000/login`.

---

## Akun Admin Bawaan (`AdminSeeder`)

Setelah menjalankan `php artisan migrate --seed` (atau `php artisan db:seed --class=AdminSeeder`), akun berikut otomatis dibuat dengan password bawaan `AdminUtdi2026!` *(atau nilai `ADMIN_DEFAULT_PASSWORD` dari `.env`)*:

| Peran / Divisi | Email Login | Hak Akses |
| :--- | :--- | :--- |
| **Super Admin** | `admin@utdi.ac.id` | Semua divisi + kelola akun divisi (`/admin/users`) |
| **Admin Akademik** | `akademik@utdi.ac.id` | Khusus divisi **Akademik** |
| **Admin Perpustakaan** | `perpus@utdi.ac.id` | Khusus divisi **Perpustakaan** |
| **Admin UPT Lab & Sertifikasi** | `uptlab@utdi.ac.id` | Khusus divisi **UPT Lab & Sertifikasi** |

Akun tambahan untuk tiap divisi dapat dibuat melalui menu **Akun Divisi** saat login sebagai **Super Admin**, atau lewat `php artisan tinker`.

---

## Menjalankan Pengujian

```bash
php artisan test tests/Feature/DivisionAccessTest.php tests/Feature/ServiceSoftDeleteTest.php tests/Unit
```

---

## Menjalankan dengan Docker

Pastikan Docker dan Docker Compose sudah terpasang di server atau perangkat Anda:

1. **Salin dan sesuaikan file environment:**
   ```bash
   cp .env.example .env
   ```

2. **Build dan jalankan container:**
   ```bash
   docker compose up -d --build
   ```

3. **Jalankan migrasi dan seeder di dalam container (jika pertama kali deploy):**
   ```bash
   docker compose exec app php artisan migrate --seed
   ```

---

## Struktur Direktori Penting

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/    # Logika halaman publik, autentikasi, layanan & akun divisi
│   │   └── Middleware/     # Middleware pembatasan akses Super Admin
│   └── Models/             # Model User (role & divisi), Category, Service, Announcement
├── database/
│   ├── migrations/         # Skema tabel layanan, kategori, pengumuman, pengguna & peran divisi
│   └── seeders/            # Data awal kategori, akun admin tiap divisi & tautan layanan UTDI
├── docker/                 # Konfigurasi Nginx dan Supervisor untuk container
├── public/                 # Aset publik, logo UTDI transparan & entrypoint Laravel
├── resources/views/        # Tampilan Blade (home, login, dashboard layanan, akun divisi & partials)
├── routes/web.php          # Definisi rute publik dan rute terproteksi admin/super-admin
├── tests/Feature/          # Feature test hak akses divisi & soft delete layanan
├── Dockerfile              # Konfigurasi image aplikasi
└── docker-compose.yml      # Orkestrasi layanan container
```

---

## Catatan Keamanan Deployment
- Pastikan nilai `APP_ENV=production` dan `APP_DEBUG=false` diterapkan saat rilis ke server kampus.
- Segera ubah kata sandi seluruh akun bawaan (**Super Admin** maupun setiap **Admin Divisi**) setelah proses `db:seed` selesai dilakukan pada lingkungan produksi, atau atur `ADMIN_DEFAULT_PASSWORD` sebelum seeding.
