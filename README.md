# Portal Layanan Mahasiswa — Universitas Teknologi Digital Indonesia (UTDI)

Portal web terpusat yang memudahkan mahasiswa **Universitas Teknologi Digital Indonesia (UTDI)** mengakses berbagai tautan layanan kampus secara cepat dan terstruktur. Dilengkapi dengan fitur pintasan populer, pencarian instan, filter kategori layanan, tanya jawab (FAQ), informasi kontak bantuan resmi, serta dashboard admin multi-divisi untuk mengelola data layanan secara dinamis.

Repositori ini adalah **backend Laravel 12 REST API** (JSON + Sanctum). Seluruh antarmuka pengguna — portal publik dan panel admin — dijalankan oleh aplikasi Nuxt 4 di folder sibling `../PORTAL-UTDI-WEB`.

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
- **Keamanan Akun:** Pembaruan kata sandi mandiri melalui menu **Ganti Password** (`/admin/password`).

---

## Teknologi yang Digunakan

- **Backend (repo ini):** PHP 8.3+ (target server PHP 8.5) & Laravel 12 (REST API JSON + Laravel Sanctum)
- **Frontend (folder sibling `../PORTAL-UTDI-WEB`):** Nuxt 4 + Vue 3 + Nuxt UI v4 + Tailwind CSS 4 (portal publik & panel admin SSR)
- **Database:** SQLite (default lokal) / MariaDB 10.11.16 (produksi)
- **Containerization:** Docker & Docker Compose (Nginx Gateway, PHP-FPM/Laravel, Node/Nuxt SSR, MariaDB)
- **Dokumentasi API:** [`docs/API.md`](docs/API.md)

---

## Panduan Instalasi (Lokal)

### 1. Backend Laravel (repo ini)

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Sesuaikan koneksi database di `.env` bila perlu. Untuk lokal cepat gunakan SQLite:

```bash
# .env
DB_CONNECTION=sqlite
FRONTEND_URL=http://localhost:3000
```

Lalu jalankan migrasi dan seeder:

```bash
php artisan migrate --seed
```

*(Opsional: atur `ADMIN_DEFAULT_PASSWORD=...` di `.env` sebelum seeding untuk mengganti password bawaan akun admin.)*

Jalankan API:

```bash
php artisan serve
```

API tersedia di `http://127.0.0.1:8000/api/v1/*`. Akses langsung ke `/`, `/login`, dan `/admin/*` pada domain backend akan diarahkan ke `FRONTEND_URL`.

### 2. Frontend Nuxt (folder sibling)

```bash
cd ../PORTAL-UTDI-WEB
npm install
npm run dev
```

Atur `.env` frontend bila backend tidak berada di `http://127.0.0.1:8000`:

```bash
NUXT_API_INTERNAL_BASE=http://127.0.0.1:8000/api
NUXT_PUBLIC_API_BASE=/api
```

Akses portal publik di `http://localhost:3000` dan login admin di `http://localhost:3000/login`.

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
php artisan test
```

Test mencakup API portal publik, autentikasi Sanctum, manajemen layanan & akun admin, pembatasan akses per divisi, soft delete & restore, serta seeder.

---

## Menjalankan dengan Docker

Pastikan Docker dan Docker Compose sudah terpasang, serta folder frontend `../PORTAL-UTDI-WEB` berada di sibling direktori proyek ini.

1. **Salin dan sesuaikan file environment Docker:**
   ```bash
   cp .env.docker.example .env.docker
   ```
   Isi `APP_KEY` (dapat dibuat dengan `php artisan key:generate --show`) serta seluruh password database dan `ADMIN_DEFAULT_PASSWORD`.

2. **Build dan jalankan seluruh service (`gateway`, `app`, `web`, `db`):**
   ```bash
   docker compose up -d --build
   ```
   Gateway Nginx berjalan di port `${GATEWAY_PORT:-80}`. Gateway meneruskan `/api/*`, `/sanctum/*`, dan `/up` ke Laravel, sedangkan seluruh rute halaman (publik maupun `/login`, `/admin/*`) diteruskan ke Nuxt SSR. Verifikasi kesehatan: `http://localhost/up`, `http://localhost/health`, dan `http://localhost/api/v1/portal`.

   Jika port 80 host sudah terpakai:
   ```bash
   GATEWAY_PORT=8080 docker compose up -d --build
   ```
   Pastikan `SANCTUM_STATEFUL_DOMAINS` di `.env.docker` memuat host dan port yang digunakan.

3. **Jalankan migrasi dan seeder di dalam container (jika pertama kali deploy):**
   ```bash
   docker compose exec app php artisan migrate --seed
   ```

---

## Struktur Direktori Penting

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/V1/   # Controller REST API (portal, auth, admin layanan & akun)
│   │   ├── Requests/Api/         # Validasi request API
│   │   └── Resources/            # Transformasi resource JSON
│   ├── Models/                   # Model User (role & divisi), Category, Service, Announcement
│   ├── Policies/                 # Otorisasi manajemen layanan & akun admin
│   └── Services/                 # PortalPayload (payload portal publik)
├── database/
│   ├── migrations/               # Skema tabel layanan, kategori, pengumuman, pengguna & peran divisi
│   └── seeders/                  # Data awal kategori, akun admin tiap divisi & tautan layanan UTDI
├── docker/                       # Konfigurasi Nginx gateway/app dan Supervisor container
├── docs/API.md                   # Dokumentasi endpoint REST API
├── routes/api.php                # Definisi endpoint API v1
├── routes/web.php                # Redirect domain backend ke frontend Nuxt
├── tests/Feature/                # Feature test API, hak akses divisi, soft delete & seeder
├── Dockerfile                    # Konfigurasi image Laravel API (PHP 8.5 FPM)
└── docker-compose.yml            # Orkestrasi layanan gateway, web, app & db
```

Frontend Nuxt berada di repositori/folder terpisah `../PORTAL-UTDI-WEB` dengan halaman publik (`/`) serta panel admin (`/login`, `/admin/services`, `/admin/users`, `/admin/password`).

---

## Catatan Keamanan Deployment
- Pastikan nilai `APP_ENV=production` dan `APP_DEBUG=false` diterapkan saat rilis ke server kampus.
- Atur `FRONTEND_URL` serta `SANCTUM_STATEFUL_DOMAINS` sesuai domain publik yang digunakan.
- Segera ubah kata sandi seluruh akun bawaan (**Super Admin** maupun setiap **Admin Divisi**) setelah proses `db:seed` selesai dilakukan pada lingkungan produksi, atau atur `ADMIN_DEFAULT_PASSWORD` sebelum seeding.
