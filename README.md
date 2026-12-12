# FST Facility Desk — Campus Service & Facility Management

Platform web pelaporan kerusakan dan manajemen pemeliharaan fasilitas kampus untuk **Fakultas Sains dan Teknologi — UIN Syarif Hidayatullah Jakarta** (Jl. Ir. H. Juanda No. 95, Ciputat, Tangerang Selatan), dibangun menggunakan **Laravel 13**, **Blade**, **Tailwind CSS v4**, **Alpine.js**, dan **Chart.js**.

Aplikasi ini memfasilitasi mahasiswa, dosen, dan tenaga kependidikan dalam melaporkan kerusakan fasilitas perkuliahan maupun laboratorium beserta bukti foto, memantau status penanganan secara transparan, berdiskusi dengan teknisi, melihat pemetaan titik gedung/ruangan melalui Google Maps, serta mengevaluasi kualitas perbaikan.

---

## Fitur Utama & Bonus

1. **Autentikasi & Pemisahan Ketat 3 Role (`Middleware` + `Policy`):**
   - **Admin:** Pengelola sistem penuh, CRUD master kategori, lokasi berkoordinat GPS, manajemen akun pengguna, penugasan petugas, pemantauan analitik global kampus, dan moderasi komentar.
   - **Petugas:** Tim teknis sarana-prasarana yang mengambil tugas (*self-claim*) laporan `Menunggu`, memperbarui status pengerjaan, mengunggah foto bukti perbaikan, serta berdiskusi dengan pelapor.
   - **Pelapor:** Civitas akademika (mahasiswa/dosen/tendik) yang membuat laporan kerusakan, memantau riwayat pengaduan pribadi, berdiskusi pada tiket miliknya, dan memberikan rating `1–5` bintang setelah laporan `Selesai`.
2. **Alur Pelaporan & Upload Foto Bukti:**
   - Kode tiket unik otomatis (`FST-YYYY-XXXX`), pemilihan lokasi bertingkat (`Gedung -> Lantai -> Ruangan`), validasi upload foto `JPG/JPEG/PNG` maks `2MB` ke `storage/app/public/reports`, serta foto bukti penyelesaian perbaikan.
3. **Pencarian, Filter Multi-Kriteria & Pagination:**
   - Filter berdasarkan kata kunci kode tiket/judul, kategori, gedung, status, prioritas, dan rentang tanggal dengan `withQueryString()`.
4. **Kolaborasi, Notifikasi In-App & Rating Penanganan:**
   - Thread komentar dua arah beserta log perubahan status otomatis, notifikasi lonceng real-time berbasis database (`notifications`), dan formulir rating kepuasan penanganan.
5. **Dashboard Statistik Bento Grid & Chart.js:**
   - Tata letak Bento Grid asimetris dengan metrik monospasi (`JetBrains Mono`), indeks kepuasan bintang, grafik **Jumlah Pengaduan per Status** (Doughnut), dan **Jumlah Pengaduan per Kategori** (Stacked Horizontal Bar) yang adaptif sesuai role pengguna.
6. **Integrasi Google Maps Dual-Mode:**
   - Peta titik lokasi fasilitas pada halaman **Detail Laporan** dan direktori interaktif **Peta Fasilitas Kampus** (`/maps`), mendukung `GOOGLE_MAPS_API_KEY` (Google Maps JS API) sekaligus *fallback* otomatis ke **Google Maps Embed iframe** berbasis koordinat `latitude,longitude` tanpa memerlukan API key.
7. **Language Switcher Dwibahasa (`ID` / `EN`):**
   - Seluruh antarmuka dan pesan sistem mendukung pergantian bahasa Indonesia dan Inggris secara instan.

---

## Persyaratan Sistem

- **PHP** `>= 8.3` dengan ekstensi: `pdo_sqlite` & `sqlite3` (atau `pdo_mysql`), `fileinfo`, `gd`, `mbstring`, `openssl`
- **Composer** `2.x`
- **Node.js** `>= 20.x` & **npm**

---

## Panduan Instalasi Cepat

```bash
# 1. Salin berkas environment dan buat application key
cp .env.example .env
php artisan key:generate

# 2. Pastikan berkas database SQLite tersedia (jika memakai DB_CONNECTION=sqlite)
touch database/database.sqlite

# 3. Jalankan migrasi tabel beserta seluruh seeder data awal & akun demo
php artisan migrate:fresh --seed

# 4. Buat symbolic link penyimpanan publik untuk foto laporan
php artisan storage:link

# 5. Pasang dependensi frontend dan build aset Vite (Tailwind CSS, Alpine.js, Chart.js)
npm install
npm run build

# 6. Jalankan server lokal
php artisan serve
```

Buka `http://localhost:8000` pada peramban. Untuk mengaktifkan mode peta multi-marker Google Maps JS API (opsional), isi variabel `GOOGLE_MAPS_API_KEY` pada `.env`; apabila dikosongkan, aplikasi otomatis menggunakan mode peta koordinat tersemat (*Google Maps Embed*).

---

## Akun Demo Uji Coba

Seluruh akun demo hasil `php artisan migrate:fresh --seed` menggunakan kata sandi **`password`**:

| Peran (`Role`) | Nama Pengguna | Email Login | Password | Unit / Departemen |
| :--- | :--- | :--- | :--- | :--- |
| **Admin** | Dr. Hendra Wijaya, M.Kom. | `admin.fst@uinjkt.ac.id` | `password` | Subbagian Umum & Sarpras FST |
| **Petugas** | Rizky Pratama, A.Md.T. | `teknisi.sarpras@uinjkt.ac.id` | `password` | Teknisi Gedung FST |
| **Petugas** | Siti Nurhaliza, S.T. | `pranata.plt@uinjkt.ac.id` | `password` | Pranata Laboratorium PLT FST |
| **Pelapor** | Nadia Putri Maharani | `mahasiswa.ti@mhs.uinjkt.ac.id` | `password` | Mahasiswa Teknik Informatika (`11220910000045`) |
| **Pelapor** | Ir. Bagus Santoso, M.Sc. | `dosen.ti@uinjkt.ac.id` | `password` | Dosen Teknik Informatika (`198804122015031002`) |

---

## Pengujian Otomatis & Dokumentasi

Jalankan seluruh *feature* dan *unit test* menggunakan perintah:

```bash
php artisan test
```

Dokumentasi teknis dan panduan langkah demi langkah pembuatan aplikasi tersedia pada:
- Modul Tutorial Markdown: [`docs/TUTORIAL.md`](docs/TUTORIAL.md)
- Modul Tutorial Microsoft Word (Format FST UIN Jakarta): [`docs/MODUL_TUTORIAL_FST.docx`](docs/MODUL_TUTORIAL_FST.docx)
- Arsitektur & Roadmap Pengerjaan: [`ROADMAP.md`](ROADMAP.md)
