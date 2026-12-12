# ROADMAP & Rencana Arsitektur: Campus Service & Facility Management

Dokumen ini menjadi acuan arsitektur, struktur basis data, matriks hak akses, dan urutan pengerjaan bertahap untuk aplikasi web **Campus Service & Facility Management** (Fakultas Sains dan Teknologi), disusun berdasarkan [`SPEC.md`](SPEC.md) dan [`GEMINI.md`](GEMINI.md).

---

## 1. Ringkasan Arsitektur & Standar Teknis

### 1.1 Tech Stack & Infrastruktur
- **Backend Framework:** Laravel terbaru (PHP 8.x) dengan arsitektur MVC + Form Request Validation + Policy-based Authorization.
- **Frontend & Interaktivitas:** Blade Templates + Tailwind CSS (via Vite) + Alpine.js untuk komponen interaktif ringan (dropdown bahasa, modal konfirmasi, preview upload gambar, panel notifikasi).
- **Database & ORM:** Eloquent ORM dengan Migration, Factory, dan Seeder lengkap yang kompatibel untuk **MySQL** maupun **SQLite**.
- **File Storage:** Upload foto bukti kerusakan dan foto penyelesaian disimpan pada disk publik `storage/app/public/reports` dan diakses melalui `php artisan storage:link`. Validasi ketat: format `JPG`, `JPEG`, atau `PNG`, ukuran maksimal `2MB` (`2048 KB`).
- **Lokalisasi (Language Switcher):** Dukungan dwibahasa penuh **Indonesia (`id`)** dan **Inggris (`en`)** menggunakan file translasi `lang/id/*.php` dan `lang/en/*.php`, dikelola oleh middleware `SetLocale` yang membaca session serta preferensi bahasa akun (`users.preferred_locale`).

### 1.2 Standar Desain UI (Anti-Generic)
Seluruh antarmuka wajib mematuhi panduan desain pada [`GEMINI.md`](GEMINI.md):
- **Arah Estetika:** Clean, modern institutional dashboard terinspirasi Linear dan Notion (bukan template SaaS generik).
- **Tipografi (Google Fonts):**
  - `Plus Jakarta Sans` untuk seluruh teks antarmuka, label, dan heading.
  - `JetBrains Mono` untuk kode tiket laporan (contoh: `FST-2026-0001`), kode lokasi, serta angka statistik.
  - *Dilarang menggunakan font `Inter`.*
- **Palet Warna:**
  - Latar utama: `#F8FAFC` (`Slate-50`), permukaan kartu/tabel: `#FFFFFF`.
  - Garis batas (border): `1px solid #E2E8F0` sebagai pengganti drop-shadow tebal.
  - Warna aksen utama: **Deep Emerald** `#047857` (hover `#065F46`, soft tint `#ECFDF5`), dengan aksen sekunder netral Slate/Navy `#1E3A8A` bila diperlukan. *Dilarang memakai gradasi ungu/biru khas AI.*
- **Ikon & Visual:** Ikon SVG konsisten dari **Lucide Icons** (via Blade icon components). *Dilarang keras menggunakan emoji pada UI, tombol, maupun judul kartu.*
- **Tata Letak:** Variasi **Bento Grid** asimetris untuk ringkasan dashboard dan tabel data yang rapi dengan *soft pill badges* untuk status dan prioritas laporan.

### 1.3 Catatan Kesiapan Lingkungan (Prasyarat Sebelum Milestone 1)
Berdasarkan pengecekan awal workspace:
- Tersedia **PHP 8.5.7**, **Node.js v24.17.0**, dan **npm 11.13.0**.
- **Tindakan prasyarat sebelum memulai Milestone 1:**
  1. Memastikan **`composer`** terpasang dan terdaftar di `PATH` sistem.
  2. Mengaktifkan ekstensi PHP yang dibutuhkan Laravel di `php.ini`: `pdo_sqlite` (atau `pdo_mysql` jika memakai MySQL), `fileinfo` (validasi MIME upload foto), dan `gd` (pemrosesan gambar/testing upload).

---

## 2. Rancangan Skema Database & Relasi

### 2.1 Catatan Desain Lintas-DBMS (MySQL & SQLite)
Agar migrasi berjalan konsisten baik di MySQL maupun SQLite tanpa masalah perbedaan tipe `ENUM` SQL, kolom bertipe status/role/prioritas disimpan sebagai `VARCHAR(20)` di level database dan dipetakan ke **PHP Backed Enums** di layer aplikasi:
- `App\Enums\UserRole`: `admin`, `petugas`, `pelapor`
- `App\Enums\ReportPriority`: `low`, `medium`, `high`, `urgent`
- `App\Enums\ReportStatus`: `pending`, `in_progress`, `resolved`, `rejected`

### 2.2 Entity Relationship Diagram (ERD)

```mermaid
erDiagram
    users ||--o{ reports : "submits (user_id)"
    users ||--o{ reports : "handles (assigned_to)"
    categories ||--o{ reports : "categorizes"
    locations ||--o{ reports : "locates"
    reports ||--o{ report_comments : "has"
    users ||--o{ report_comments : "writes"
    reports ||--o| report_ratings : "receives"
    users ||--o{ report_ratings : "gives"
    users ||--o{ notifications : "receives (notifiable)"

    users {
        bigint id PK
        string name
        string email UK
        timestamp email_verified_at
        string password
        string role
        string identity_number
        string phone
        string unit_or_department
        string preferred_locale
        boolean is_active
        string remember_token
        timestamps created_at_updated_at
    }

    categories {
        bigint id PK
        string name_id
        string name_en
        string slug UK
        string icon
        text description
        boolean is_active
        timestamps created_at_updated_at
    }

    locations {
        bigint id PK
        string code UK
        string building
        string floor
        string room
        decimal latitude
        decimal longitude
        text description
        boolean is_active
        timestamps created_at_updated_at
    }

    reports {
        bigint id PK
        string ticket_code UK
        bigint user_id FK
        bigint assigned_to FK
        bigint category_id FK
        bigint location_id FK
        string title
        text description
        string photo_path
        string resolution_photo_path
        string priority
        string status
        text status_note
        timestamp processed_at
        timestamp resolved_at
        timestamps created_at_updated_at
    }

    report_comments {
        bigint id PK
        bigint report_id FK
        bigint user_id FK
        text body
        boolean is_status_update
        timestamps created_at_updated_at
    }

    report_ratings {
        bigint id PK
        bigint report_id FK
        bigint user_id FK
        tinyint rating
        text feedback
        timestamps created_at_updated_at
    }

    notifications {
        uuid id PK
        string type
        string notifiable_type
        bigint notifiable_id
        text data
        timestamp read_at
        timestamps created_at_updated_at
    }
```

### 2.3 Spesifikasi Lengkap Tabel

#### 1. Tabel `users`
Menyimpan seluruh pengguna aplikasi (Admin, Petugas teknisi/sarpras, dan Pelapor dari unsur mahasiswa, dosen, serta tendik).

| Kolom | Tipe Data | Constraint / Default | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` | ID unik pengguna |
| `name` | `VARCHAR(120)` | `NOT NULL` | Nama lengkap pengguna |
| `email` | `VARCHAR(150)` | `NOT NULL`, `UNIQUE` | Email institusi/pribadi untuk login |
| `email_verified_at` | `TIMESTAMP` | `NULLABLE` | Waktu verifikasi email |
| `password` | `VARCHAR(255)` | `NOT NULL` | Hash password (bcrypt) |
| `role` | `VARCHAR(20)` | `NOT NULL`, `DEFAULT 'pelapor'`, `INDEX` | Role: `admin`, `petugas`, `pelapor` |
| `identity_number` | `VARCHAR(40)` | `NULLABLE`, `INDEX` | NIM / NIP / NIDN |
| `phone` | `VARCHAR(25)` | `NULLABLE` | Nomor WhatsApp / telepon aktif |
| `unit_or_department` | `VARCHAR(120)` | `NULLABLE` | Prodi / Lab / Unit kerja |
| `preferred_locale` | `VARCHAR(5)` | `NOT NULL`, `DEFAULT 'id'` | Preferensi bahasa (`id` / `en`) |
| `is_active` | `BOOLEAN` | `NOT NULL`, `DEFAULT true` | Status aktif akun |
| `remember_token` | `VARCHAR(100)` | `NULLABLE` | Token remember me |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps Laravel |

#### 2. Tabel `categories`
Menyimpan master kategori fasilitas kampus dengan dukungan label bilingual langsung pada data master.

| Kolom | Tipe Data | Constraint / Default | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` | ID unik kategori |
| `name_id` | `VARCHAR(100)` | `NOT NULL` | Nama kategori (Bahasa Indonesia) |
| `name_en` | `VARCHAR(100)` | `NOT NULL` | Nama kategori (Bahasa Inggris) |
| `slug` | `VARCHAR(120)` | `NOT NULL`, `UNIQUE` | Slug unik untuk filter/URL |
| `icon` | `VARCHAR(50)` | `NULLABLE` | Nama ikon Lucide (mis. `monitor`, `wifi`) |
| `description` | `TEXT` | `NULLABLE` | Deskripsi cakupan kategori |
| `is_active` | `BOOLEAN` | `NOT NULL`, `DEFAULT true`, `INDEX` | Status aktif kategori pada form |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps Laravel |

**Seed awal wajib (8 kategori sesuai `SPEC.md`):** Ruang Kelas, Laboratorium, Komputer, Jaringan Internet, AC, Proyektor, Lift, Fasilitas Lainnya.

#### 3. Tabel `locations`
Menyimpan data lokasi fasilitas terstruktur berdasarkan Gedung, Lantai, dan Ruangan, dilengkapi koordinat untuk integrasi Google Maps.

| Kolom | Tipe Data | Constraint / Default | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` | ID unik lokasi |
| `code` | `VARCHAR(30)` | `NOT NULL`, `UNIQUE` | Kode ruangan (mis. `FST-A-201`) |
| `building` | `VARCHAR(100)` | `NOT NULL` | Nama gedung (mis. `Gedung A FST`) |
| `floor` | `VARCHAR(30)` | `NOT NULL` | Lantai (mis. `Lantai 2`) |
| `room` | `VARCHAR(100)` | `NOT NULL` | Nama/nomor ruangan (mis. `Lab Komputasi 1`) |
| `latitude` | `DECIMAL(10, 7)` | `NULLABLE` | Koordinat lintang untuk Google Maps |
| `longitude` | `DECIMAL(10, 7)` | `NULLABLE` | Koordinat bujur untuk Google Maps |
| `description` | `TEXT` | `NULLABLE` | Patokan tambahan lokasi |
| `is_active` | `BOOLEAN` | `NOT NULL`, `DEFAULT true` | Status aktif lokasi |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps Laravel |

- **Composite Index:** `INDEX (building, floor)` untuk mempercepat filter bertingkat berdasarkan gedung dan lantai.

#### 4. Tabel `reports`
Menyimpan seluruh pengaduan kerusakan fasilitas kampus beserta status penanganan dan bukti foto.

| Kolom | Tipe Data | Constraint / Default | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` | ID unik laporan |
| `ticket_code` | `VARCHAR(25)` | `NOT NULL`, `UNIQUE` | Kode tiket otomatis (mis. `FST-2026-0001`) |
| `user_id` | `BIGINT UNSIGNED` | `NOT NULL`, `FK -> users.id (ON DELETE CASCADE)` | Pelapor pembuat aduan |
| `assigned_to` | `BIGINT UNSIGNED` | `NULLABLE`, `FK -> users.id (ON DELETE SET NULL)` | Petugas yang ditugaskan/menangani |
| `category_id` | `BIGINT UNSIGNED` | `NOT NULL`, `FK -> categories.id (ON DELETE RESTRICT)` | Kategori fasilitas |
| `location_id` | `BIGINT UNSIGNED` | `NOT NULL`, `FK -> locations.id (ON DELETE RESTRICT)` | Lokasi fasilitas |
| `title` | `VARCHAR(160)` | `NOT NULL` | Judul singkat kerusakan |
| `description` | `TEXT` | `NOT NULL` | Kronologi/detail permasalahan |
| `photo_path` | `VARCHAR(255)` | `NOT NULL` | Path foto kerusakan (`reports/...`) |
| `resolution_photo_path` | `VARCHAR(255)` | `NULLABLE` | Path foto bukti selesai perbaikan |
| `priority` | `VARCHAR(20)` | `NOT NULL`, `DEFAULT 'medium'` | Prioritas: `low`, `medium`, `high`, `urgent` |
| `status` | `VARCHAR(20)` | `NOT NULL`, `DEFAULT 'pending'` | Status: `pending`, `in_progress`, `resolved`, `rejected` |
| `status_note` | `TEXT` | `NULLABLE` | Catatan penanganan / alasan penolakan |
| `processed_at` | `TIMESTAMP` | `NULLABLE` | Waktu mulai diproses |
| `resolved_at` | `TIMESTAMP` | `NULLABLE` | Waktu selesai/ditolak |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps Laravel |

- **Indexes:**
  - `INDEX (status, created_at)` — daftar laporan & statistik status terbaru
  - `INDEX (category_id, status)` — filter dan statistik per kategori
  - `INDEX (location_id)` — filter lokasi & peta sebaran
  - `INDEX (user_id, created_at)` — halaman Riwayat Pengaduan pelapor
  - `INDEX (assigned_to, status)` — daftar tugas petugas

#### 5. Tabel `report_comments`
Menyimpan thread diskusi/komentar antara Pelapor, Petugas, dan Admin pada halaman detail laporan, termasuk catatan otomatis perubahan status.

| Kolom | Tipe Data | Constraint / Default | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` | ID unik komentar |
| `report_id` | `BIGINT UNSIGNED` | `NOT NULL`, `FK -> reports.id (ON DELETE CASCADE)` | Laporan terkait |
| `user_id` | `BIGINT UNSIGNED` | `NOT NULL`, `FK -> users.id (ON DELETE CASCADE)` | Pengirim komentar |
| `body` | `TEXT` | `NOT NULL` | Isi pesan komentar |
| `is_status_update` | `BOOLEAN` | `NOT NULL`, `DEFAULT false` | Penanda log sistem saat status berubah |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps Laravel |

- **Index:** `INDEX (report_id, created_at)` untuk pengurutan kronologis percakapan.

#### 6. Tabel `report_ratings`
Menyimpan penilaian kepuasan dari Pelapor setelah laporan selesai (`resolved`). Dibatasi maksimal 1 rating per laporan.

| Kolom | Tipe Data | Constraint / Default | Keterangan |
| :--- | :--- | :--- | :--- |
| `id` | `BIGINT UNSIGNED` | `PRIMARY KEY`, `AUTO_INCREMENT` | ID unik rating |
| `report_id` | `BIGINT UNSIGNED` | `NOT NULL`, `UNIQUE`, `FK -> reports.id (ON DELETE CASCADE)` | 1 laporan maksimal 1 rating |
| `user_id` | `BIGINT UNSIGNED` | `NOT NULL`, `FK -> users.id (ON DELETE CASCADE)` | Pelapor pemberi rating |
| `rating` | `TINYINT UNSIGNED` | `NOT NULL` | Skor penilaian `1` sampai `5` |
| `feedback` | `TEXT` | `NULLABLE` | Ulasan singkat hasil penanganan |
| `created_at`, `updated_at` | `TIMESTAMP` | `NULLABLE` | Timestamps Laravel |

#### 7. Tabel Pendukung Laravel (`notifications`, `sessions`, `password_reset_tokens`, `cache`, `jobs`)
- **`notifications`** (Laravel Database Notifications): menyimpan notifikasi in-app (`id` UUID PK, `type`, `notifiable_type`, `notifiable_id`, `data` JSON/TEXT, `read_at`, `timestamps`) untuk pemberitahuan perubahan status laporan, komentar baru, dan laporan masuk.
- **`sessions`, `password_reset_tokens`, `cache`, `jobs`**: tabel standar bawaan Laravel untuk sesi login, reset password, dan antrean.

### 2.4 Ringkasan Relasi Eloquent
- `User`:
  - `hasMany(Report::class, 'user_id')` -> `submittedReports()`
  - `hasMany(Report::class, 'assigned_to')` -> `assignedReports()`
  - `hasMany(ReportComment::class)` -> `comments()`
  - `hasMany(ReportRating::class)` -> `ratings()`
  - `Notifiable` trait (`morphMany` ke `notifications`)
- `Category`:
  - `hasMany(Report::class)` -> `reports()`
- `Location`:
  - `hasMany(Report::class)` -> `reports()`
- `Report`:
  - `belongsTo(User::class, 'user_id')` -> `reporter()`
  - `belongsTo(User::class, 'assigned_to')` -> `assignee()`
  - `belongsTo(Category::class)` -> `category()`
  - `belongsTo(Location::class)` -> `location()`
  - `hasMany(ReportComment::class)` -> `comments()`
  - `hasOne(ReportRating::class)` -> `rating()`
- `ReportComment`:
  - `belongsTo(Report::class)` -> `report()`
  - `belongsTo(User::class)` -> `author()`
- `ReportRating`:
  - `belongsTo(Report::class)` -> `report()`
  - `belongsTo(User::class)` -> `rater()`

---

## 3. Matriks Hak Akses (Role-Based Access Control)

Aplikasi membagi pengguna ke dalam tiga role tetap: **`Admin`** (pengelola/operator fakultas), **`Petugas`** (teknisi/tim sarana prasarana), dan **`Pelapor`** (mahasiswa, dosen, tenaga kependidikan).

### 3.1 Matriks Fitur & Izin Per Role

| Modul / Fitur | Admin | Petugas | Pelapor |
| :--- | :--- | :--- | :--- |
| **Registrasi Akun Publik** | Tidak perlu (dikelola Admin) | Tidak perlu (dibuatkan Admin) | Ya (otomatis mendapat role `pelapor`) |
| **Login, Logout & Edit Profil Sendiri** | Ya | Ya | Ya |
| **Language Switcher (`id` / `en`)** | Ya | Ya | Ya |
| **Dashboard Statistik** | Statistik global seluruh kampus | Statistik antrean & tugas petugas | Ringkasan laporan pribadi |
| **Master Kategori (Lihat)** | Ya | Ya (read-only) | Ya (read-only pada form/filter) |
| **Master Kategori (Tambah/Edit/Hapus)** | Ya (tolak hapus jika masih punya laporan) | Tidak | Tidak |
| **Master Lokasi & Koordinat Peta (Lihat)** | Ya | Ya (read-only) | Ya (read-only) |
| **Master Lokasi (Tambah/Edit/Hapus)** | Ya (tolak hapus jika masih punya laporan) | Tidak | Tidak |
| **Manajemen Pengguna (CRUD & Ubah Role)** | Ya (dilarang hapus/nonaktifkan diri sendiri) | Tidak | Tidak |
| **Buat Laporan Kerusakan + Upload Foto** | Ya (input manual) | Tidak | Ya (fitur utama) |
| **Lihat Daftar & Detail Laporan** | Semua laporan | Semua laporan + filter *Tugas Saya* | Hanya laporan miliknya sendiri (*Riwayat Pengaduan*) |
| **Pencarian, Filter & Pagination Laporan** | Ya (cakupan semua laporan) | Ya (cakupan semua laporan) | Ya (cakupan laporan miliknya) |
| **Edit / Hapus Isi Laporan** | Ya (semua laporan) | Tidak | Ya, **hanya miliknya & selama status `pending`** |
| **Assign Petugas ke Laporan** | Ya (pilih petugas mana saja) | Ya (*self-claim* laporan `pending` yang belum bertuan) | Tidak |
| **Ubah Status Laporan & Upload Foto Perbaikan** | Ya (semua status valid) | Ya (semua status valid pada tugasnya/aktif) | Tidak |
| **Komentar / Diskusi pada Detail Laporan** | Ya (pada semua laporan) | Ya (pada semua laporan) | Ya, **hanya pada laporan miliknya** |
| **Hapus Komentar Pelanggaran** | Ya | Tidak | Tidak |
| **Beri Rating Penanganan (1–5 + Ulasan)** | Tidak (lihat hasil saja) | Tidak (lihat hasil saja) | Ya, **hanya laporan miliknya berstatus `resolved`, maks 1x** |
| **Notifikasi In-App** | Hanya notifikasi miliknya (laporan baru, komentar) | Hanya notifikasi miliknya (penugasan, komentar) | Hanya notifikasi miliknya (perubahan status, komentar) |
| **Lihat Peta Lokasi Fasilitas (Google Maps)** | Ya | Ya | Ya |

### 3.2 Aturan Transisi Status Laporan

```mermaid
stateDiagram-v2
    [*] --> pending : Pelapor membuat laporan
    pending --> in_progress : Admin/Petugas mulai menangani
    pending --> rejected : Admin/Petugas menolak (wajib alasan)
    in_progress --> resolved : Perbaikan selesai (+ foto opsional)
    in_progress --> rejected : Tidak dapat ditindaklanjuti (wajib alasan)
    resolved --> [*]
    rejected --> [*]
```

- **`pending` (Menunggu):** Status awal otomatis saat laporan dikirim. Pelapor masih dapat mengubah/menghapus laporannya pada tahap ini.
- **`in_progress` (Diproses):** Mengisi `processed_at` dan `assigned_to` jika belum terisi. Pelapor tidak dapat lagi mengedit isi keluhan.
- **`resolved` (Selesai):** Mengisi `resolved_at`, catatan penyelesaian (`status_note`), dan opsional `resolution_photo_path`. Membuka akses fitur **Rating Penanganan** bagi Pelapor pemilik laporan.
- **`rejected` (Ditolak):** Mengisi `resolved_at` dan wajib menyertakan alasan penolakan di `status_note`.

### 3.3 Strategi Implementasi Keamanan
1. **Route Middleware:**
   - `auth` untuk seluruh rute aplikasi internal.
   - `role:admin`, `role:admin,petugas`, `role:pelapor` menggunakan `EnsureUserHasRole` (`RoleMiddleware`) dan pengecekan `is_active`.
   - `SetLocale` dijalankan pada grup `web` agar bahasa konsisten di halaman tamu maupun terautentikasi.
2. **Laravel Policies:**
   - `CategoryPolicy`, `LocationPolicy`, `UserPolicy`, `ReportPolicy`, `ReportCommentPolicy`, `ReportRatingPolicy` untuk otorisasi granular di level model (termasuk kepemilikan `report->user_id === $user->id` dan aturan status `pending`/`resolved`).
3. **Validasi & Keamanan Input:**
   - Seluruh form memakai `FormRequest` terpisah + `@csrf` token.
   - Upload file divalidasi ekstensi dan MIME (`mimes:jpg,jpeg,png|max:2048`), disimpan dengan nama acak aman (`hashName()`) di `storage/app/public/reports`.
   - Penghapusan file foto lama dilakukan secara bersih saat laporan diperbarui fotonya atau dihapus.

---

## 4. Pembagian Pengerjaan: 5 Milestone Berurutan

Pengerjaan dilakukan **satu milestone dalam satu waktu**. Setiap milestone wajib melewati pengujian terminal (migrasi, seeder, dan feature/unit test) serta ditutup dengan checkpoint `git commit`.

---

### Milestone 1 — Fondasi Proyek, Sistem Desain UI, Autentikasi & Language Switcher (`id`/`en`)

- **Tujuan:** Menyiapkan proyek Laravel yang bersih, sistem desain visual sesuai [`GEMINI.md`](GEMINI.md), sistem autentikasi lengkap dengan 3 role, serta infrastruktur dwibahasa (`id`/`en`).
- **Ruang Lingkup & Deliverables:**
  1. Inisialisasi proyek Laravel terbaru + instalasi Tailwind CSS, Alpine.js, dan Vite.
  2. Konfigurasi `.env` (koneksi DB SQLite/MySQL) dan menjalankan `php artisan storage:link`.
  3. Pembuatan Enum (`UserRole`, `ReportStatus`, `ReportPriority`) serta migration & seeder tabel `users` (menyediakan akun demo: 1 Admin, 2 Petugas, 2 Pelapor).
  4. Implementasi Autentikasi (Login, Register dengan role otomatis `pelapor`, Logout, Edit Profil & Ganti Password).
  5. Implementasi `RoleMiddleware`, `SetLocale` middleware, route switcher bahasa `/locale/{lang}`, serta file translasi awal `lang/id/` dan `lang/en/`.
  6. Penyusunan Layout Master (Sidebar/Topbar institutional dashboard, font `Plus Jakarta Sans` & `JetBrains Mono`, palet `#F8FAFC` / `#FFFFFF` / border `#E2E8F0` / Deep Emerald `#047857`, komponen Blade untuk badge status & ikon SVG Lucide tanpa emoji).
- **Modul / File Kunci:**
  - `app/Enums/{UserRole,ReportStatus,ReportPriority}.php`
  - `app/Http/Middleware/{EnsureUserHasRole,SetLocale}.php`
  - `app/Http/Controllers/Auth/*`, `app/Http/Controllers/{ProfileController,LocaleController}.php`
  - `database/migrations/*_create_users_table.php`, `database/seeders/UserSeeder.php`
  - `resources/views/layouts/{app,guest}.blade.php`, `resources/views/components/icon.blade.php`
  - `lang/id/*.php`, `lang/en/*.php`
- **Kriteria Verifikasi (Terminal & Test):**
  - `php artisan migrate:fresh --seed` berhasil tanpa error.
  - `npm run build` selesai tanpa error asset.
  - `php artisan test` lulus untuk: registrasi pelapor, login/logout, proteksi role (pelapor ditolak ke halaman admin), dan pergantian bahasa `id` <-> `en`.
- **Checkpoint:** Commit perubahan ke Git setelah seluruh verifikasi lulus.

---

### Milestone 2 — Manajemen Data Master (Kategori, Lokasi Terstruktur & Pengguna)

- **Tujuan:** Menyediakan fondasi data master fasilitas kampus (kategori kerusakan, lokasi gedung/lantai/ruangan beserta koordinat peta, dan pengelolaan akun oleh Admin).
- **Ruang Lingkup & Deliverables:**
  1. Migration, Model, Factory, dan Seeder untuk `categories` (8 kategori wajib bilingual `name_id`/`name_en`) dan `locations` (contoh gedung/lantai/ruangan FST lengkap dengan `latitude` dan `longitude`).
  2. CRUD Master **Kategori** (khusus Admin) dengan proteksi hapus bila kategori sudah dipakai oleh laporan.
  3. CRUD Master **Lokasi** (khusus Admin) dengan struktur Gedung, Lantai, Ruangan, input koordinat `latitude`/`longitude`, dan proteksi hapus bila masih direferensikan laporan.
  4. CRUD **Manajemen Pengguna** (khusus Admin) untuk menambah Petugas/Admin/Pelapor, mengubah role, mengaktifkan/menonaktifkan akun, dengan proteksi agar Admin tidak menghapus/menonaktifkan dirinya sendiri.
  5. Policy (`CategoryPolicy`, `LocationPolicy`, `UserPolicy`), pagination standar pada tabel master, pencarian sederhana, dan label bilingual penuh di `lang/id` dan `lang/en`.
- **Modul / File Kunci:**
  - `app/Models/{Category,Location}.php`
  - `app/Policies/{CategoryPolicy,LocationPolicy,UserPolicy}.php`
  - `app/Http/Controllers/Admin/{CategoryController,LocationController,UserController}.php`
  - `app/Http/Requests/Admin/*`
  - `database/migrations/*_create_{categories,locations}_table.php`
  - `database/seeders/{CategorySeeder,LocationSeeder}.php`
  - `resources/views/admin/{categories,locations,users}/*.blade.php`
- **Kriteria Verifikasi (Terminal & Test):**
  - `php artisan migrate:fresh --seed` menghasilkan 8 kategori dan data lokasi FST secara otomatis.
  - `php artisan test` lulus untuk: CRUD kategori/lokasi/user oleh Admin, penolakan akses oleh Petugas & Pelapor (`403 Forbidden`), dan validasi integritas relasi saat hapus.
- **Checkpoint:** Commit perubahan ke Git setelah seluruh verifikasi lulus.

---

### Milestone 3 — Alur Inti Pengaduan, Upload Foto, Status, Filter, Pagination & Riwayat

- **Tujuan:** Menyelesaikan seluruh alur inti pelaporan kerusakan fasilitas kampus dari pengiriman aduan hingga penyelesaian, dilengkapi pencarian, filter, pagination, dan riwayat per pengguna.
- **Ruang Lingkup & Deliverables:**
  1. Migration, Model, Factory, dan Seeder untuk `reports` beserta generator kode tiket unik `FST-YYYY-XXXX`.
  2. Form Pelaporan Kerusakan (pilih kategori, lokasi bertingkat Gedung -> Lantai -> Ruangan, prioritas, deskripsi, dan upload bukti foto `JPG/JPEG/PNG` maks `2MB` ke `storage/app/public/reports` dengan live preview).
  3. Halaman Daftar Laporan & Detail Laporan lengkap dengan foto bukti kerusakan, informasi lokasi, badge status (`Menunggu`, `Diproses`, `Selesai`, `Ditolak`), dan informasi petugas.
  4. Otorisasi `ReportPolicy`: Pelapor hanya melihat/mengedit/menghapus miliknya saat status `pending`; Admin & Petugas melihat semua laporan; Petugas dapat *self-claim* atau ditugaskan Admin; Admin/Petugas mengubah status + mengunggah foto bukti penyelesaian (`resolution_photo_path`).
  5. **Pencarian & Filter:** kata kunci (`ticket_code`/`title`), kategori, gedung/lokasi, status, dan rentang tanggal (`date_from` – `date_to`).
  6. **Pagination** dengan `withQueryString()` agar filter tetap terjaga saat berpindah halaman.
  7. **Riwayat Pengaduan:** halaman khusus Pelapor menampilkan seluruh riwayat laporannya beserta ringkasan status; serta tab **Tugas Saya** untuk Petugas.
- **Modul / File Kunci:**
  - `app/Models/Report.php`, `app/Policies/ReportPolicy.php`
  - `app/Http/Controllers/{ReportController,ReportStatusController}.php`
  - `app/Http/Requests/{StoreReportRequest,UpdateReportRequest,UpdateReportStatusRequest}.php`
  - `database/migrations/*_create_reports_table.php`, `database/seeders/ReportSeeder.php`
  - `resources/views/reports/{index,create,edit,show,history}.blade.php`
- **Kriteria Verifikasi (Terminal & Test):**
  - `php artisan migrate:fresh --seed` dan verifikasi file upload tersimpan di `storage/app/public/reports` dan tampil via `public/storage`.
  - `php artisan test` lulus untuk: upload foto valid & penolakan file > 2MB/format terlarang, isolasi akses antar Pelapor, transisi status + alasan wajib saat `rejected`, filter multi-kriteria, dan pagination.
- **Checkpoint:** Commit perubahan ke Git setelah seluruh verifikasi lulus.

---

### Milestone 4 — Kolaborasi & Kualitas Layanan (Komentar, Notifikasi, Rating Penanganan)

- **Tujuan:** Melengkapi fitur interaksi dua arah antara Pelapor dan Petugas, sistem notifikasi real-time berbasis database, serta umpan balik kualitas layanan.
- **Ruang Lingkup & Deliverables:**
  1. Migration, Model, Policy, dan Controller untuk `report_comments`: ruang diskusi pada halaman detail laporan antara Pelapor pemilik aduan, Petugas, dan Admin, termasuk entri log otomatis saat status laporan berubah (`is_status_update = true`).
  2. Tabel `notifications` & kelas Laravel Notification (`ReportCreatedNotification`, `ReportStatusUpdatedNotification`, `ReportCommentedNotification`):
     - Notifikasi dikirim saat laporan baru masuk (ke Admin/Petugas terkait), saat status berubah (ke Pelapor), dan saat ada komentar baru (ke pihak lawan).
     - Komponen dropdown lonceng notifikasi di topbar dengan penghitung unread badge (`JetBrains Mono`), aksi *tandai sudah dibaca*, dan *tandai semua dibaca*.
  3. Migration, Model, Policy, dan Controller untuk `report_ratings`:
     - Formulir rating skor `1–5` (menggunakan ikon bintang SVG Lucide) + ulasan teks pada detail laporan **khusus Pelapor pemilik laporan** ketika status `resolved` dan belum pernah memberi rating.
     - Menampilkan ringkasan rating pada detail laporan dan profil kinerja penanganan.
- **Modul / File Kunci:**
  - `app/Models/{ReportComment,ReportRating}.php`
  - `app/Policies/{ReportCommentPolicy,ReportRatingPolicy}.php`
  - `app/Http/Controllers/{ReportCommentController,ReportRatingController,NotificationController}.php`
  - `app/Notifications/*.php`
  - `database/migrations/*_create_{report_comments,report_ratings,notifications}_table.php`
  - `resources/views/reports/partials/{comments,rating-form}.blade.php`
  - `resources/views/components/notification-dropdown.blade.php`
- **Kriteria Verifikasi (Terminal & Test):**
  - `php artisan migrate:fresh --seed` berhasil.
  - `php artisan test` lulus untuk: izin komentar (Pelapor lain ditolak), pemicu notifikasi saat status berubah & komentar baru, penandaan baca notifikasi, serta validasi rating (ditolak jika status belum `resolved` atau sudah pernah dinilai).
- **Checkpoint:** Commit perubahan ke Git setelah seluruh verifikasi lulus.

---

### Milestone 5 — Dashboard Statistik Bento Grid, Integrasi Google Maps & Modul Tutorial

- **Tujuan:** Menyempurnakan pengalaman analitik visual, pemetaan lokasi fasilitas kampus, audit menyeluruh UI & translasi, serta dokumentasi akhir sesuai [`SPEC.md`](SPEC.md).
- **Ruang Lingkup & Deliverables:**
  1. **Dashboard Statistik (Bento Grid):**
     - Desain Bento Grid asimetris (menghindari grid 4 kartu seragam) yang menampilkan ringkasan KPI (`JetBrains Mono`), rata-rata rating penanganan, dan daftar laporan terbaru.
     - Grafik interaktif menggunakan **Chart.js** (atau library chart ringan kompatibel palet Emerald/Slate): grafik **Jumlah Pengaduan per Status** dan **Jumlah Pengaduan per Kategori**, dengan tampilan adaptif sesuai role (Global untuk Admin, Operasional untuk Petugas, Ringkasan Pribadi untuk Pelapor).
  2. **Integrasi Google Maps:**
     - Peta lokasi pada halaman **Detail Laporan** (menampilkan pin titik gedung/ruangan fasilitas terkait) dan halaman **Peta Fasilitas Kampus** (menampilkan sebaran gedung/lokasi & jumlah laporan aktif).
     - Dukungan konfigurasi `GOOGLE_MAPS_API_KEY` via `.env` (Google Maps JavaScript API dengan marker interaktif) disertai fallback **Google Maps Embed iframe** berbasis koordinat `latitude`/`longitude` sehingga peta tetap tampil fungsional saat dijalankan lokal tanpa API key.
  3. **Audit Akhir UI & Bahasa (`id` / `en`):**
     - Pemeriksaan menyeluruh seluruh halaman: bebas emoji, bebas font `Inter`, bebas gradasi AI, konsistensi `Plus Jakarta Sans` + `JetBrains Mono`, dan kelengkapan seluruh key translasi `lang/id` & `lang/en`.
  4. **Penyusunan Dokumentasi Modul Tutorial (`docs/TUTORIAL.md` & `README.md`):**
     - Dokumentasi lengkap dari awal hingga akhir sesuai bagian 4 `SPEC.md`: persyaratan sistem, instalasi, perancangan skema database & relasi, langkah implementasi fitur inti hingga bonus, daftar akun demo, dan cara menjalankan aplikasi serta test suite.
- **Modul / File Kunci:**
  - `app/Http/Controllers/{DashboardController,FacilityMapController}.php`
  - `app/Services/DashboardStatsService.php`
  - `resources/views/dashboard/*.blade.php`, `resources/views/maps/index.blade.php`
  - `resources/js/charts.js`
  - `README.md`, `docs/TUTORIAL.md`
- **Kriteria Verifikasi (Terminal & Test):**
  - `php artisan migrate:fresh --seed` dan `npm run build` berjalan bersih.
  - `php artisan test` menjalankan seluruh test suite dari Milestone 1–5 dan semuanya lulus (`PASS`).
  - Pengecekan manual halaman dashboard (Admin, Petugas, Pelapor), grafik Chart.js, tampilan Google Maps, dan Language Switcher `ID`/`EN`.
- **Checkpoint:** Commit akhir ke Git setelah seluruh verifikasi dan dokumentasi selesai.
