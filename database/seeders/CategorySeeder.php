<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'slug' => 'ruang-kelas',
                'name_id' => 'Ruang Kelas',
                'name_en' => 'Classroom',
                'icon' => 'door-open',
                'description' => 'Meja, kursi, papan tulis, pencahayaan, pintu, dan perlengkapan ruang kuliah.',
                'is_active' => true,
            ],
            [
                'slug' => 'laboratorium',
                'name_id' => 'Laboratorium',
                'name_en' => 'Laboratory',
                'icon' => 'flask-conical',
                'description' => 'Meja praktikum, peralatan laboratorium, instalasi gas/air, dan perlengkapan keselamatan.',
                'is_active' => true,
            ],
            [
                'slug' => 'komputer',
                'name_id' => 'Komputer',
                'name_en' => 'Computer',
                'icon' => 'monitor',
                'description' => 'Perangkat PC, monitor, keyboard, mouse, dan sistem operasi di lab atau ruang layanan.',
                'is_active' => true,
            ],
            [
                'slug' => 'jaringan-internet',
                'name_id' => 'Jaringan Internet',
                'name_en' => 'Internet Network',
                'icon' => 'wifi',
                'description' => 'Koneksi Wi-Fi kampus, access point, port LAN, router, dan gangguan akses jaringan.',
                'is_active' => true,
            ],
            [
                'slug' => 'ac',
                'name_id' => 'AC',
                'name_en' => 'Air Conditioning',
                'icon' => 'wind',
                'description' => 'Pendingin ruangan, unit indoor/outdoor, kebocoran pipa AC, dan remote kontrol.',
                'is_active' => true,
            ],
            [
                'slug' => 'proyektor',
                'name_id' => 'Proyektor',
                'name_en' => 'Projector',
                'icon' => 'projector',
                'description' => 'Unit proyektor LCD, kabel HDMI/VGA, layar proyektor, dan perangkat audio ruang.',
                'is_active' => true,
            ],
            [
                'slug' => 'lift',
                'name_id' => 'Lift',
                'name_en' => 'Elevator',
                'icon' => 'arrow-up-down',
                'description' => 'Lift penumpang dan barang pada gedung bertingkat termasuk tombol panel dan pintu.',
                'is_active' => true,
            ],
            [
                'slug' => 'fasilitas-lainnya',
                'name_id' => 'Fasilitas Lainnya',
                'name_en' => 'Other Facilities',
                'icon' => 'wrench',
                'description' => 'Sanitasi, toilet, kelistrikan umum, koridor, area parkir, dan fasilitas pendukung lainnya.',
                'is_active' => true,
            ],
        ];

        foreach ($categories as $category) {
            Category::updateOrCreate(
                ['slug' => $category['slug']],
                $category
            );
        }
    }
}
