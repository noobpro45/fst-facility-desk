<?php

return [
    'page_title' => 'Ringkasan Layanan Fasilitas',
    'greeting' => 'Selamat bertugas, :name',
    'greeting_reporter' => 'Halo, :name',

    'scope_badge' => [
        'global' => 'Analitik Global Kampus',
        'operational' => 'Meja Tugas & Antrean Petugas',
        'personal' => 'Ringkasan Laporan Pribadi',
    ],

    'scope_description' => [
        'global' => 'Pantau seluruh pengaduan fasilitas Fakultas Sains dan Teknologi, distribusi beban kategori, serta indeks kepuasan layanan.',
        'operational' => 'Fokus pada antrean tiket yang belum bertuan dan penyelesaian laporan kerusakan yang ditugaskan kepada Anda.',
        'personal' => 'Lacak perkembangan laporan kerusakan yang Anda kirimkan dan berikan penilaian setelah perbaikan tuntas.',
    ],

    'actions' => [
        'create_report' => 'Buat Laporan Baru',
        'view_all_reports' => 'Kelola Semua Laporan',
        'view_my_tasks' => 'Buka Tugas Saya',
        'view_my_history' => 'Riwayat Pengaduan',
        'open_facility_map' => 'Peta Fasilitas Kampus',
        'operations_desk' => 'Meja Operasional',
        'admin_overview' => 'Direktori Akun',
    ],

    'kpi' => [
        'total_reports' => 'Total pengaduan',
        'my_submissions' => 'Laporan saya',
        'scoped_queue' => 'Cakupan antrean',
        'pending' => 'Menunggu verifikasi',
        'unassigned_queue' => 'Antrean belum bertuan',
        'in_progress' => 'Sedang diproses',
        'my_active_tasks' => 'Tugas aktif saya',
        'resolved' => 'Selesai diperbaiki',
        'my_resolved' => 'Selesai saya tangani',
        'rejected' => 'Ditolak',
        'resolution_rate' => 'Rasio penyelesaian',
    ],

    'rating_card' => [
        'title_global' => 'Indeks Kepuasan Penanganan',
        'title_operational' => 'Kualitas Penanganan Tugas Anda',
        'title_personal' => 'Penilaian Layanan dari Anda',
        'out_of' => 'dari 5.0',
        'based_on' => 'Berdasarkan :count ulasan pelapor',
        'empty' => 'Belum ada ulasan penanganan pada cakupan ini.',
        'latest_feedback' => 'Ulasan terbaru',
        'awaiting_rating_notice' => ':count laporan selesai menunggu penilaian Anda.',
        'unassigned_notice' => ':count laporan menunggu pengambilan petugas.',
    ],

    'charts' => [
        'status_title' => 'Jumlah Pengaduan per Status',
        'status_subtitle' => 'Proporsi tiket berdasarkan tahapan penanganan saat ini.',
        'status_total_label' => 'Total tiket',
        'category_title' => 'Jumlah Pengaduan per Kategori',
        'category_subtitle' => 'Perbandingan tiket aktif dan selesai di setiap kategori fasilitas.',
        'series_active' => 'Aktif (Menunggu & Diproses)',
        'series_completed' => 'Selesai / Ditutup',
        'empty_status' => 'Belum ada data laporan',
    ],

    'recent_reports' => [
        'title_global' => 'Laporan Kerusakan Terbaru',
        'title_operational' => 'Antrean & Tugas Terbaru',
        'title_personal' => 'Pengaduan Terbaru Anda',
        'view_all' => 'Lihat semua',
        'col_ticket' => 'Tiket & Keluhan',
        'col_location' => 'Lokasi & Kategori',
        'col_status' => 'Status',
        'col_priority' => 'Prioritas',
        'empty_title' => 'Belum ada laporan tercatat',
        'empty_hint_reporter' => 'Gunakan tombol Buat Laporan Baru untuk melaporkan kerusakan fasilitas di sekitar Anda.',
        'empty_hint_staff' => 'Tidak ada antrean tiket baru maupun tugas aktif pada cakupan Anda saat ini.',
    ],

    'hotspots' => [
        'title' => 'Sebaran Gedung & Peta Fasilitas',
        'subtitle' => 'Ringkasan laporan aktif per gedung perkuliahan dan laboratorium.',
        'open_map' => 'Buka peta',
        'rooms_count' => ':count ruang terdaftar',
        'active_badge' => ':count aktif',
        'clear_badge' => 'Terkendali',
        'total_caption' => ':count total laporan',
    ],

    'role_panel_heading' => 'Cakupan akses akun Anda',
    'quick_actions_heading' => 'Pintasan ruang kerja',
    'action_edit_profile' => 'Kelola profil & kata sandi',
    'action_operations_desk' => 'Buka meja operasional petugas',
    'action_admin_overview' => 'Buka direktori akun & sistem',

    'metrics_total_accounts' => 'Total akun terdaftar',
    'metrics_admins' => 'Administrator',
    'metrics_staff' => 'Petugas sarpras',
    'metrics_reporters' => 'Pelapor civitas',

    'identity_card_title' => 'Identitas civitas terdaftar',
    'field_role' => 'Peran sistem',
    'field_identity' => 'Nomor identitas',
    'field_unit' => 'Unit / program studi',
    'field_phone' => 'Kontak aktif',
    'field_locale' => 'Bahasa pilihan',
    'not_filled' => 'Belum dilengkapi',

    'col_name' => 'Nama pengguna',
    'col_identity' => 'Identitas',
    'col_unit' => 'Unit / Prodi',
    'col_role' => 'Peran',
    'col_status' => 'Status',

    'admin_overview_title' => 'Direktori Akun & Kesiapan Sistem',
    'admin_overview_subtitle' => 'Halaman khusus Administrator untuk memverifikasi akun terdaftar dan pemisahan hak akses.',
    'operations_desk_title' => 'Meja Operasional Sarana & Prasarana',
    'operations_desk_subtitle' => 'Area kerja bersama Administrator dan Petugas Sarpras untuk koordinasi tim teknis lapangan.',
    'operations_roster_title' => 'Personel aktif tim fasilitas FST',
];
