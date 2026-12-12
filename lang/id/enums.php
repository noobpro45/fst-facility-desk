<?php

return [
    'role' => [
        'admin' => 'Administrator',
        'petugas' => 'Petugas Sarpras',
        'pelapor' => 'Pelapor Civitas',
    ],
    'role_desc' => [
        'admin' => 'Mengelola data master fasilitas, akun petugas, dan pengawasan layanan fakultas.',
        'petugas' => 'Memverifikasi laporan masuk, menjalankan perbaikan lapangan, dan memperbarui status penanganan.',
        'pelapor' => 'Mengirim laporan kerusakan fasilitas kampus dan memantau tindak lanjut perbaikan.',
    ],
    'status' => [
        'pending' => 'Menunggu',
        'in_progress' => 'Diproses',
        'resolved' => 'Selesai',
        'rejected' => 'Ditolak',
    ],
    'priority' => [
        'low' => 'Rendah',
        'medium' => 'Sedang',
        'high' => 'Tinggi',
        'urgent' => 'Mendesak',
    ],
];
