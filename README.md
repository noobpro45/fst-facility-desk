<div align="center">

# FST Facility Desk — Campus Service & Facility Management

**Fakultas Sains dan Teknologi — UIN Syarif Hidayatullah Jakarta**

Aplikasi web terpadu untuk pelaporan, pemantauan, dan pemeliharaan fasilitas kampus dengan antarmuka modern bergaya *institutional dashboard* serta dukungan dwibahasa (`ID` / `EN`).

[![Laravel](https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.4+-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net)
[![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white)](https://tailwindcss.com)
[![Alpine.js](https://img.shields.io/badge/Alpine.js-3.x-8BC0D0?style=for-the-badge&logo=alpinedotjs&logoColor=white)](https://alpinejs.dev)
[![Chart.js](https://img.shields.io/badge/Chart.js-4.x-FF6384?style=for-the-badge&logo=chartdotjs&logoColor=white)](https://www.chartjs.org)
[![SQLite](https://img.shields.io/badge/SQLite-3-003B57?style=for-the-badge&logo=sqlite&logoColor=white)](https://www.sqlite.org)

</div>

---

## Galeri Preview Antarmuka

| Dashboard Bento Grid | Peta Fasilitas Kampus |
| :---: | :---: |
| ![Dashboard Bento Grid](docs/screenshots/admin-dashboard.png) | ![Peta Fasilitas Kampus](docs/screenshots/admin-peta.png) |
| **Daftar Laporan** | **Halaman Login** |
| ![Daftar Laporan](docs/screenshots/petugas-laporan.png) | ![Halaman Login](docs/screenshots/login-id.png) |

---

## Fitur Utama Berdasarkan Role

### 1. Admin
- **Dashboard Bento Grid & Analitik:** Ringkasan metrik laporan, grafik tren/distribusi berbasis Chart.js, dan pemantauan status fasilitas secara menyeluruh.
- **Manajemen Data Master:** Pengelolaan kategori kerusakan, lokasi/gedung fasilitas, serta peta fasilitas kampus interaktif.
- **Manajemen Pengguna:** Pengaturan akun dan hak akses untuk role `admin`, `petugas`, dan `pelapor`.

### 2. Petugas
- **Daftar & Penanganan Laporan:** Melihat daftar tiket laporan masuk, memfilter berdasarkan status/prioritas, dan memperbarui progres perbaikan.
- **Notifikasi Real-time:** Menerima pemberitahuan laporan baru dan pembaruan tugas yang perlu segera ditindaklanjuti.
- **Dokumentasi Tindak Lanjut:** Mencatat catatan penanganan dan memperbarui status penyelesaian laporan.

### 3. Pelapor
- **Buat Laporan Kerusakan:** Formulir pelaporan cepat lengkap dengan pemilihan lokasi, kategori fasilitas, tingkat urgensi, dan unggah foto kerusakan.
- **Riwayat & Pelacakan Tiket:** Memantau status laporan (`Pending`, `In Progress`, `Resolved`, dll.) menggunakan kode tiket unik.
- **Detail Laporan:** Melihat kronologi penanganan dan informasi tindak lanjut dari petugas.

---

## Diagram Relasi Database

```mermaid
erDiagram
    USERS ||--o{ REPORTS : "submits (pelapor)"
    USERS ||--o{ REPORTS : "handles (petugas)"
    CATEGORIES ||--o{ REPORTS : "classifies"
    LOCATIONS ||--o{ REPORTS : "locates"
    REPORTS ||--o{ REPORT_LOGS : "tracks"
    USERS ||--o{ REPORT_LOGS : "records"

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        enum role "admin | petugas | pelapor"
        timestamp created_at
    }

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        string description
    }

    LOCATIONS {
        bigint id PK
        string name
        string building
        string floor
        decimal latitude
        decimal longitude
    }

    REPORTS {
        bigint id PK
        string ticket_code UK
        bigint user_id FK
        bigint assigned_to FK
        bigint category_id FK
        bigint location_id FK
        string title
        text description
        string photo_path
        enum status "pending | in_progress | resolved | rejected"
        timestamp created_at
    }

    REPORT_LOGS {
        bigint id PK
        bigint report_id FK
        bigint user_id FK
        string status
        text note
        timestamp created_at
    }
```

---

## Panduan Instalasi Cepat

Pastikan **PHP 8.4+**, **Composer**, dan **Node.js / npm** sudah terpasang di sistem Anda.

```bash
# 1. Clone repositori
git clone https://github.com/noobpro45/fst-facility-desk.git
cd fst-facility-desk

# 2. Instal dependensi PHP & JavaScript
composer install
npm install

# 3. Konfigurasi environment
cp .env.example .env
php artisan key:generate

# 4. Siapkan database SQLite (atau sesuaikan DB_* di .env) & jalankan migrasi + seeder
php artisan migrate --seed

# 5. Buat symbolic link untuk storage foto laporan
php artisan storage:link

# 6. Build aset frontend & jalankan server lokal
npm run build
php artisan serve
```

Aplikasi dapat diakses melalui `http://127.0.0.1:8000`.

---

## Akun Demo

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| **Admin** | `admin@uinjkt.ac.id` | `password` | Dashboard analitik, master data, peta fasilitas, manajemen pengguna |
| **Petugas** | `petugas@uinjkt.ac.id` | `password` | Daftar laporan masuk, update status perbaikan, notifikasi |
| **Pelapor** | `pelapor@uinjkt.ac.id` | `password` | Buat laporan kerusakan, pantau riwayat & detail tiket |

---

<div align="center">
<sub>Dikembangkan untuk Fakultas Sains dan Teknologi — UIN Syarif Hidayatullah Jakarta</sub>
</div>
