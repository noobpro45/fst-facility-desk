# Project Rules: Campus Service & Facility Management

## Tech Stack & Architecture
- Framework: Laravel terbaru dengan Blade + Tailwind CSS (atau Alpine.js untuk interaktivitas ringan).
- Database: MySQL / SQLite menggunakan Eloquent ORM dan Migration + Seeder lengkap.
- Storage: Simpan upload foto kerusakan (JPG, JPEG, PNG, maks 2MB) di `storage/app/public/reports` dengan `php artisan storage:link`.

## Workflow & Coding Standards
- JANGAN pernah mengerjakan semua fitur sekaligus dalam satu langkah. Kerjakan bertahap sesuai `ROADMAP.md`.
- Selalu jalankan migrasi, seeder, atau test lewat terminal setelah membuat fitur baru untuk memastikan tidak ada error.
- Gunakan pemisahan hak akses (Middleware/Policy) yang ketat untuk 3 role: `admin`, `petugas`, dan `pelapor`.
- Semua teks antarmuka wajib mendukung Language Switcher (`id` dan `en`) menggunakan file translasi `lang/id` dan `lang/en`.
- Setelah setiap milestone selesai dan teruji, ingatkan user untuk melakukan `git commit`.

## UI & Visual Design Rules (Anti-Generic)
- **Aesthetic Direction:** Clean, modern institutional dashboard terinspirasi Linear dan Notion, bukan template SaaS generik.
- **Typography:** Gunakan font `Plus Jakarta Sans` untuk teks UI/heading dan `JetBrains Mono` untuk kode tiket laporan atau angka statistik via Google Fonts. Dilarang memakai font default `Inter`.
- **Color Palette:** Dominan latar terang bersih `#F8FAFC` / Slate-50 dan putih `#FFFFFF` dengan garis batas tipis `1px solid #E2E8F0` alih-alih drop-shadow tebal. Gunakan warna aksen utama Deep Emerald `#047857` atau Navy `#1E3A8A`—dilarang memakai gradasi ungu/biru khas AI.
- **Icons & Visuals:** Wajib memakai ikon SVG konsisten dari Lucide Icons atau Heroicons. Dilarang keras memakai emoji di dalam UI, tombol, maupun judul kartu.
- **Layout:** Hindari grid 4 kartu statistik yang seragam dan membosankan; gunakan variasi bento grid atau tabel data yang rapi dengan soft pill badges untuk status laporan.