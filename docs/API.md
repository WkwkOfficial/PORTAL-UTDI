# API Portal UTDI

Base URL: `/api/v1`

Semua respons berformat JSON. Autentikasi admin menggunakan **Laravel Sanctum** (cookie sesi SPA untuk frontend Nuxt + bearer token untuk klien lain).

## Autentikasi SPA (Nuxt)

1. `GET /sanctum/csrf-cookie` untuk memperoleh cookie sesi dan `XSRF-TOKEN`.
2. Kirim header `X-XSRF-TOKEN` (nilai cookie `XSRF-TOKEN` yang sudah di-decode) pada setiap request `POST`, `PUT`, `PATCH`, `DELETE`.
3. `POST /api/v1/auth/login` dengan `credentials: include` akan membuat sesi web sekaligus mengembalikan bearer token.
4. Domain frontend harus terdaftar di `SANCTUM_STATEFUL_DOMAINS`.

## Publik

| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/portal` | Payload lengkap portal: kategori, kartu layanan, pengumuman, dan meta. |
| GET | `/categories` | Daftar kategori/divisi. |
| GET | `/services` | Daftar layanan aktif; query opsional `q` dan `category` (slug). |
| GET | `/announcements` | Daftar pengumuman aktif. |

## Autentikasi

| Method | Endpoint | Auth | Keterangan |
| :--- | :--- | :--- | :--- |
| POST | `/auth/login` | Publik (rate limit) | Body: `email`, `password`, opsional `remember`, `device_name`. Mengembalikan `{message, data: {user, token, token_type}}`. |
| GET | `/auth/me` | Sanctum | Profil admin yang sedang login (`{data: User}`). |
| POST | `/auth/logout` | Sanctum | Menghapus token aktif dan sesi web. |
| PUT | `/auth/password` | Sanctum | Body: `current_password`, `password`, `password_confirmation`. |

### Objek User

```json
{
  "id": 1,
  "name": "Super Admin UTDI",
  "email": "admin@utdi.ac.id",
  "role": "super_admin",
  "category_id": null,
  "category": null,
  "division_label": "Semua Divisi (Super Admin)"
}
```

Nilai `role`: `super_admin` atau `division_admin`.

## Admin — Layanan

Super Admin mengelola seluruh divisi. Admin Divisi hanya dapat mengakses layanan pada `category_id` miliknya; akses ke divisi lain menghasilkan `403`.

| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/admin/meta` | Data referensi: `categories`, `existing_card_titles`, `existing_card_subtitles`, `link_types`. |
| GET | `/admin/services` | Daftar layanan. Query: `status=active\|trashed`, `q`, `category_id` (khusus Super Admin). Respons menyertakan `meta.status` dan `meta.trashed_count`. |
| POST | `/admin/services` | Buat layanan (201). |
| GET | `/admin/services/{service}` | Detail layanan. |
| PUT | `/admin/services/{service}` | Perbarui layanan. |
| DELETE | `/admin/services/{service}` | Soft delete layanan. |
| POST | `/admin/services/{service}/restore` | Pulihkan layanan terhapus. |

### Payload Layanan

```json
{
  "category_id": 1,
  "card_title": "Pedoman Akademik",
  "card_subtitle": "Informasi akademik",
  "card_icon": "book-open",
  "card_col_span": 1,
  "name": "Portal KRS",
  "description": "Isi KRS",
  "url": "https://example.com/krs",
  "link_type": "web",
  "keywords": "krs jadwal",
  "sort_order": 1,
  "published_at": null,
  "expired_at": null,
  "is_active": true,
  "is_student_only": false
}
```

`link_type`: `web`, `form`, `sheet`, `drive-folder`, `drive-file`, `whatsapp`, `email`, `instagram`.
`card_icon`: `book-open`, `calendar`, `clipboard-check`, `library`, `upload`, `cpu`, `shield-check`, `award`.

## Admin — Akun (Khusus Super Admin)

Admin Divisi mendapat `403` untuk seluruh endpoint berikut.

| Method | Endpoint | Keterangan |
| :--- | :--- | :--- |
| GET | `/admin/users` | Daftar akun. Query: `q`, `division=super_admin\|{category_id}`. |
| GET | `/admin/users/meta` | Data referensi kategori dan peran. |
| POST | `/admin/users` | Buat akun. Wajib: `name`, `email`, `role`, `password`, `password_confirmation`; `category_id` wajib untuk `division_admin`. |
| GET | `/admin/users/{user}` | Detail akun. |
| PUT | `/admin/users/{user}` | Perbarui akun; `password` opsional (min. 8 karakter + konfirmasi). Super Admin tidak dapat menurunkan perannya sendiri. |
| DELETE | `/admin/users/{user}` | Hapus akun. Super Admin tidak dapat menghapus akunnya sendiri (422). |

## Format Error

- `401 Unauthorized`: belum login / sesi tidak valid.
- `403 Forbidden`: tidak memiliki hak akses (divisi lain atau bukan Super Admin).
- `422 Unprocessable Entity`: validasi gagal, format `{message, errors: {field: [pesan]}}`.
- `429 Too Many Requests`: login melebihi batas percobaan.
