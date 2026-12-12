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
                'code' => 'FST-A-101',
                'building' => 'Gedung A Dekanat FST',
                'floor' => 'Lantai 1',
                'room' => 'Lobby & Layanan Akademik',
                'latitude' => -7.0496120,
                'longitude' => 110.4408150,
                'description' => 'Pintu masuk utama Gedung A sebelah timur dekat meja informasi.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-A-201',
                'building' => 'Gedung A Dekanat FST',
                'floor' => 'Lantai 2',
                'room' => 'Ruang Sidang Utama FST',
                'latitude' => -7.0496480,
                'longitude' => 110.4408420,
                'description' => 'Sisi utara lantai 2, berseberangan dengan tangga utama.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-A-301',
                'building' => 'Gedung A Dekanat FST',
                'floor' => 'Lantai 3',
                'room' => 'Area Lift & Koridor Timur',
                'latitude' => -7.0496750,
                'longitude' => 110.4408610,
                'description' => 'Akses lift penumpang lantai 3 Gedung Dekanat.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-B-102',
                'building' => 'Gedung B Kuliah Bersama',
                'floor' => 'Lantai 1',
                'room' => 'Ruang Kuliah B-102',
                'latitude' => -7.0501240,
                'longitude' => 110.4412300,
                'description' => 'Ruang kuliah kapasitas 60 mahasiswa di sayap barat.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-B-204',
                'building' => 'Gedung B Kuliah Bersama',
                'floor' => 'Lantai 2',
                'room' => 'Ruang Kuliah B-204',
                'latitude' => -7.0501560,
                'longitude' => 110.4412580,
                'description' => 'Ruang kuliah multimedia dengan 2 unit proyektor dan AC sentral.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-B-305',
                'building' => 'Gedung B Kuliah Bersama',
                'floor' => 'Lantai 3',
                'room' => 'Ruang Seminar B-305',
                'latitude' => -7.0501890,
                'longitude' => 110.4412890,
                'description' => 'Ruang seminar di ujung lorong lantai 3.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-C-101',
                'building' => 'Gedung C Laboratorium Terpadu',
                'floor' => 'Lantai 1',
                'room' => 'Lab Fisika Dasar',
                'latitude' => -7.0507410,
                'longitude' => 110.4404120,
                'description' => 'Laboratorium praktikum dasar di sayap selatan Gedung C.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-C-201',
                'building' => 'Gedung C Laboratorium Terpadu',
                'floor' => 'Lantai 2',
                'room' => 'Lab Komputasi & Pemrograman 1',
                'latitude' => -7.0507820,
                'longitude' => 110.4404490,
                'description' => 'Berisi 40 unit PC desktop dan jaringan LAN terpusat.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-C-202',
                'building' => 'Gedung C Laboratorium Terpadu',
                'floor' => 'Lantai 2',
                'room' => 'Lab Jaringan & Keamanan Siber',
                'latitude' => -7.0508090,
                'longitude' => 110.4404710,
                'description' => 'Bersebelahan dengan Lab Komputasi 1, dilengkapi rak server.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-D-103',
                'building' => 'Gedung D Riset & Sains',
                'floor' => 'Lantai 1',
                'room' => 'Lab Kimia Analitik',
                'latitude' => -7.0512150,
                'longitude' => 110.4415600,
                'description' => 'Dilengkapi fume hood dan instalasi air laboratorium.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-D-201',
                'building' => 'Gedung D Riset & Sains',
                'floor' => 'Lantai 2',
                'room' => 'Ruang Baca & Co-Working Mahasiswa',
                'latitude' => -7.0512490,
                'longitude' => 110.4415920,
                'description' => 'Area belajar bersama dengan stopkontak lantai dan Wi-Fi FST.',
                'is_active' => true,
            ],
            [
                'code' => 'FST-D-302',
                'building' => 'Gedung D Riset & Sains',
                'floor' => 'Lantai 3',
                'room' => 'Lab Bioteknologi Terapan',
                'latitude' => -7.0512830,
                'longitude' => 110.4416240,
                'description' => 'Area steril lantai 3 Gedung D.',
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
