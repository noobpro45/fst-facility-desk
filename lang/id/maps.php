<?php

return [
    'title' => 'Peta Fasilitas Kampus',
    'subtitle' => 'Pemetaan titik gedung dan ruangan Fakultas Sains dan Teknologi — UIN Syarif Hidayatullah Jakarta beserta pemantauan jumlah laporan aktif.',

    'mode_js_api' => 'Google Maps JS API Aktif',
    'mode_embed_fallback' => 'Mode Peta Koordinat Tersemat',

    'summary' => [
        'total_locations' => 'Titik ruangan terdaftar',
        'buildings' => 'Gedung kampus',
        'locations_with_active' => 'Titik dengan laporan aktif',
        'active_reports' => 'Total laporan aktif',
    ],

    'filters' => [
        'search_placeholder' => 'Cari kode ruang, nama ruangan, atau gedung...',
        'all_buildings' => 'Semua Gedung',
        'only_active' => 'Hanya laporan aktif',
        'reset' => 'Atur ulang filter',
    ],

    'directory' => [
        'heading' => 'Direktori Titik Gedung & Ruangan',
        'active' => ':count laporan aktif',
        'active_short' => 'aktif',
        'clear' => '0 aktif',
        'total_reports' => ':count riwayat laporan',
        'no_coordinates' => 'Koordinat belum diisi',
        'empty' => 'Tidak ada titik fasilitas yang cocok dengan pencarian Anda.',
    ],

    'viewport' => [
        'selected_point' => 'Titik Fasilitas Terpilih',
        'coordinates' => 'Koordinat GPS',
        'active_issues' => 'Laporan Aktif di Ruangan Ini',
        'my_active_issues' => 'Laporan Aktif Anda di Ruangan Ini',
        'no_active_issues' => 'Tidak ada laporan kerusakan aktif pada ruangan ini.',
        'open_external' => 'Buka di Google Maps',
        'filter_reports' => 'Lihat Laporan Gedung Ini',
        'report_here' => 'Laporkan Kerusakan',
        'no_coordinates_title' => 'Koordinat lokasi belum tersedia',
        'no_coordinates_hint' => 'Administrator dapat melengkapi koordinat latitude dan longitude melalui menu Master Lokasi.',
    ],
];
