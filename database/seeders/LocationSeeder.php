<?php

namespace Database\Seeders;

use App\Models\Location;
use Illuminate\Database\Seeder;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        $locations = [
            [
                'code' => 'FST-U-101',
                'building' => 'Gedung Utama FST',
                'floor' => 'Lantai 1',
                'room' => 'Lobby & Lift Utama FST',
                'latitude' => -6.3061000,
                'longitude' => 106.7528000,
                'description' => 'Pintu masuk utama Gedung FST UIN Syarif Hidayatullah Jakarta, dekat meja informasi dan akses lift utama.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-U-201',
                'building' => 'Gedung Utama FST',
                'floor' => 'Lantai 2',
                'room' => 'Ruang Teater FST',
                'latitude' => -6.3061250,
                'longitude' => 106.7528250,
                'description' => 'Ruang teater utama Fakultas Sains dan Teknologi untuk seminar, kuliah umum, dan kegiatan akademik.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-U-204',
                'building' => 'Gedung Utama FST',
                'floor' => 'Lantai 2',
                'room' => 'Ruang Kuliah FST-204',
                'latitude' => -6.3061480,
                'longitude' => 106.7528450,
                'description' => 'Ruang kuliah multimedia lantai 2 dengan proyektor dan pendingin ruangan.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-U-3015',
                'building' => 'Gedung Utama FST',
                'floor' => 'Lantai 3',
                'room' => 'Ruang Kuliah FST-3015',
                'latitude' => -6.3061720,
                'longitude' => 106.7528650,
                'description' => 'Ruang perkuliahan reguler lantai 3 Gedung Utama FST kapasitas 50 mahasiswa.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-U-302',
                'building' => 'Gedung Utama FST',
                'floor' => 'Lantai 3',
                'room' => 'Ruang Prodi Teknik Informatika',
                'latitude' => -6.3061900,
                'longitude' => 106.7528820,
                'description' => 'Ruang layanan administrasi dan akademik Program Studi Teknik Informatika FST.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-U-401',
                'building' => 'Gedung Utama FST',
                'floor' => 'Lantai 4',
                'room' => 'Ruang Sidang & Aula Madya FST',
                'latitude' => -6.3062150,
                'longitude' => 106.7529050,
                'description' => 'Ruang sidang senat fakultas dan Aula Madya di lantai 4 Gedung Utama FST.',
                'is_active' => true,
            ],
            [
                'code' => 'PLT-201',
                'building' => 'Gedung Pusat Laboratorium Terpadu (PLT)',
                'floor' => 'Lantai 2',
                'room' => 'Lab Komputasi & Pemrograman TI',
                'latitude' => -6.3064000,
                'longitude' => 106.7534000,
                'description' => 'Laboratorium praktikum pemrograman, basis data, dan komputasi Program Studi Teknik Informatika.',
                'is_active' => true,
            ],
            [
                'code' => 'PLT-301',
                'building' => 'Gedung Pusat Laboratorium Terpadu (PLT)',
                'floor' => 'Lantai 3',
                'room' => 'Lab Jaringan Komputer & Keamanan Siber',
                'latitude' => -6.3064250,
                'longitude' => 106.7534250,
                'description' => 'Laboratorium jaringan komputer dengan perangkat router, switch, dan rak server praktikum.',
                'is_active' => true,
            ],
            [
                'code' => 'PLT-302',
                'building' => 'Gedung Pusat Laboratorium Terpadu (PLT)',
                'floor' => 'Lantai 3',
                'room' => 'Lab Sistem Informasi',
                'latitude' => -6.3064480,
                'longitude' => 106.7534450,
                'description' => 'Laboratorium pengembangan perangkat lunak dan tata kelola sistem informasi di Gedung PLT.',
                'is_active' => true,
            ],
            [
                'code' => 'PLT-401',
                'building' => 'Gedung Pusat Laboratorium Terpadu (PLT)',
                'floor' => 'Lantai 4',
                'room' => 'Lab Fisika Lanjutan & Kimia Dasar',
                'latitude' => -6.3064720,
                'longitude' => 106.7534700,
                'description' => 'Laboratorium eksperimen fisika lanjutan dan praktikum kimia dasar lengkap dengan fume hood.',
                'is_active' => true,
            ],
        ];

        foreach ($locations as $location) {
            Location::updateOrCreate(
                ['code' => $location['code']],
                $location
            );
        }
    }
}
