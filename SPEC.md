# Spesifikasi Proyek: Aplikasi Web Campus Service & Facility Management

## 1. Gambaran Umum
Platform web untuk Fakultas Sains dan Teknologi yang digunakan oleh mahasiswa, dosen, dan tenaga kependidikan untuk melaporkan kerusakan atau permasalahan fasilitas kampus (ruang kelas, laboratorium, jaringan internet, komputer, proyektor, dll.) serta memantau proses penanganannya secara online, dilengkapi dashboard bagi pengelola.

## 2. Fitur Utama (Wajib)
- **Autentikasi & Hak Akses:** Fitur Login dan Register dengan pengelolaan 3 role pengguna: **Admin**, **Petugas**, dan **Pelapor**.
- **Form Pelaporan Kerusakan:** Input pengaduan kerusakan fasilitas kampus oleh pengguna.
- **Upload Bukti Foto:** Unggah foto kerusakan dengan format **JPG, JPEG, atau PNG** dan menyimpannya ke server.
- **CRUD Data:** Create, Read, Update, dan Delete untuk data master fasilitas maupun data laporan pengaduan.
- **Kategori Pengaduan:** Ruang Kelas, Laboratorium, Komputer, Jaringan Internet, AC, Proyektor, Lift, dan fasilitas lainnya.
- **Informasi Lokasi Fasilitas:** Terstruktur berdasarkan **Gedung**, **Lantai**, dan **Ruangan**.
- **Status Penanganan Laporan:** Alur status terdiri dari **Menunggu**, **Diproses**, **Selesai**, atau **Ditolak**.
- **Pencarian & Filter Laporan:** Pencarian daftar laporan berdasarkan kategori, lokasi, atau tanggal.
- **Language Switcher:** Dukungan pergantian bahasa antarmuka **Indonesia / Inggris (ID/EN)**.

## 3. Fitur Tambahan (Bonus Nilai)
- **Dashboard Statistik:** Grafik/ringkasan jumlah pengaduan berdasarkan kategori dan status.
- **Notifikasi:** Pemberitahuan ketika status laporan berubah.
- **Komentar / Komunikasi:** Ruang diskusi atau komentar antara Pelapor dan Petugas pada detail laporan.
- **Riwayat Pengaduan:** Daftar riwayat pengaduan berdasarkan masing-masing pengguna.
- **Pagination:** Penomoran halaman untuk menampilkan daftar pengaduan.
- **Integrasi Google Maps:** Peta untuk menunjukkan lokasi fasilitas kampus.
- **Rating Penanganan:** Fitur penilaian/rating dari pelapor terhadap hasil penanganan pengaduan yang sudah selesai.

## 4. Keluaran Akhir yang Dibutuhkan
- Kode sumber aplikasi lengkap beserta database dan file pendukung yang siap dijalankan.
- Bahan dokumentasi untuk disusun menjadi Modul Tutorial pembuatan aplikasi dari awal hingga akhir (instalasi, perancangan database, coding fitur, dan cara menjalankan).