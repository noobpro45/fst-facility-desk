<?php

namespace Database\Seeders;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Models\Category;
use App\Models\Location;
use App\Models\Report;
use App\Models\ReportComment;
use App\Models\ReportRating;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class ReportSeeder extends Seeder
{
    public function run(): void
    {
        $this->ensureSamplePhotosExist();

        $mahasiswa = User::where('email', 'mahasiswa.ti@mhs.uinjkt.ac.id')->first();
        $dosen = User::where('email', 'dosen.ti@uinjkt.ac.id')->first();
        $petugas1 = User::where('email', 'teknisi.sarpras@uinjkt.ac.id')->first();
        $petugas2 = User::where('email', 'pranata.plt@uinjkt.ac.id')->first();

        if (! $mahasiswa || ! $dosen || ! $petugas1 || ! $petugas2) {
            return;
        }

        $categories = Category::all()->keyBy('slug');
        $locations = Location::all()->keyBy('code');

        if ($categories->isEmpty() || $locations->isEmpty()) {
            return;
        }

        $samples = [
            [
                'ticket_code' => 'FST-2026-0001',
                'user_id' => $mahasiswa->id,
                'assigned_to' => $petugas1->id,
                'category_id' => $categories->get('proyektor')?->id ?? $categories->first()->id,
                'location_id' => $locations->get('FST-U-201')?->id ?? $locations->first()->id,
                'title' => 'Proyektor utama Ruang Teater FST berkedip dan tidak menangkap sinyal HDMI',
                'description' => 'Saat kuliah umum berlangsung di Ruang Teater FST, proyektor utama sering mati mendadak dan menampilkan pesan No Signal meskipun kabel HDMI sudah diganti.',
                'photo_path' => 'reports/sample-projector.png',
                'resolution_photo_path' => 'reports/sample-resolved.png',
                'priority' => ReportPriority::High,
                'status' => ReportStatus::Resolved,
                'status_note' => 'Kabel HDMI podium dan port konektor telah diganti baru. Proyektor Ruang Teater FST sudah diuji coba selama 30 menit.',
                'processed_at' => now()->subDays(5),
                'resolved_at' => now()->subDays(4),
                'created_at' => now()->subDays(6),
            ],
            [
                'ticket_code' => 'FST-2026-0002',
                'user_id' => $dosen->id,
                'assigned_to' => $petugas1->id,
                'category_id' => $categories->get('ac')?->id ?? $categories->first()->id,
                'location_id' => $locations->get('FST-U-3015')?->id ?? $locations->first()->id,
                'title' => 'AC Ruang Kuliah FST-3015 meneteskan air dan kurang dingin',
                'description' => 'Unit AC indoor sebelah barat di Ruang Kuliah FST-3015 mengeluarkan tetesan air cukup deras ketika suhu disetel di bawah 22 derajat Celsius.',
                'photo_path' => 'reports/sample-ac.png',
                'resolution_photo_path' => null,
                'priority' => ReportPriority::Urgent,
                'status' => ReportStatus::InProgress,
                'status_note' => 'Saluran pembuangan kondensat sedang dibersihkan dan dilakukan pengecekan tekanan freon oleh teknisi gedung.',
                'processed_at' => now()->subHours(6),
                'resolved_at' => null,
                'created_at' => now()->subDays(2),
            ],
            [
                'ticket_code' => 'FST-2026-0003',
                'user_id' => $mahasiswa->id,
                'assigned_to' => $petugas2->id,
                'category_id' => $categories->get('jaringan-internet')?->id ?? $categories->first()->id,
                'location_id' => $locations->get('PLT-301')?->id ?? $locations->first()->id,
                'title' => 'Koneksi LAN pada baris meja C Lab Jaringan Komputer & Keamanan Siber terputus',
                'description' => 'Delapan unit workstation di baris C Gedung PLT lantai 3 tidak mendapatkan IP dari switch lokal, lampu indikator port mati.',
                'photo_path' => 'reports/sample-network.png',
                'resolution_photo_path' => null,
                'priority' => ReportPriority::High,
                'status' => ReportStatus::InProgress,
                'status_note' => 'Switch rak lantai 3 Gedung PLT sedang diperiksa oleh pranata lab, sementara praktikan dialihkan ke port cadangan.',
                'processed_at' => now()->subHours(3),
                'resolved_at' => null,
                'created_at' => now()->subDay(),
            ],
            [
                'ticket_code' => 'FST-2026-0004',
                'user_id' => $mahasiswa->id,
                'assigned_to' => null,
                'category_id' => $categories->get('jaringan-internet')?->id ?? $categories->first()->id,
                'location_id' => $locations->get('PLT-201')?->id ?? $locations->first()->id,
                'title' => 'Akses Wi-Fi Lab Komputasi & Pemrograman TI sering terputus saat praktikum',
                'description' => 'Saat kelas praktikum Struktur Data berlangsung di Gedung PLT lantai 2, koneksi Wi-Fi kampus tidak stabil dan gagal terhubung ke repositori lokal.',
                'photo_path' => 'reports/sample-pc.png',
                'resolution_photo_path' => null,
                'priority' => ReportPriority::Medium,
                'status' => ReportStatus::Pending,
                'status_note' => null,
                'processed_at' => null,
                'resolved_at' => null,
                'created_at' => now()->subHours(10),
            ],
            [
                'ticket_code' => 'FST-2026-0005',
                'user_id' => $dosen->id,
                'assigned_to' => null,
                'category_id' => $categories->get('ruang-kelas')?->id ?? $categories->first()->id,
                'location_id' => $locations->get('FST-U-204')?->id ?? $locations->first()->id,
                'title' => 'Engsel pintu depan Ruang Kuliah FST-204 longgar dan berbunyi keras',
                'description' => 'Pintu utama sulit ditutup rapat sehingga suara dari koridor lantai 2 Gedung Utama FST masuk ke ruang kelas selama perkuliahan.',
                'photo_path' => 'reports/sample-door.png',
                'resolution_photo_path' => null,
                'priority' => ReportPriority::Low,
                'status' => ReportStatus::Pending,
                'status_note' => null,
                'processed_at' => null,
                'resolved_at' => null,
                'created_at' => now()->subHours(5),
            ],
            [
                'ticket_code' => 'FST-2026-0006',
                'user_id' => $mahasiswa->id,
                'assigned_to' => $petugas1->id,
                'category_id' => $categories->get('lift')?->id ?? $categories->first()->id,
                'location_id' => $locations->get('FST-U-101')?->id ?? $locations->first()->id,
                'title' => 'Panel tombol panggil lift Gedung Utama FST tidak merespons saat ditekan',
                'description' => 'Indikator lampu panel lift sisi kanan di Lobby Utama Gedung FST mati, sehingga pengguna hanya dapat memakai lift sisi kiri.',
                'photo_path' => 'reports/sample-elevator.png',
                'resolution_photo_path' => 'reports/sample-resolved.png',
                'priority' => ReportPriority::High,
                'status' => ReportStatus::Resolved,
                'status_note' => 'Modul saklar panel lift Gedung Utama FST sudah diganti dan berfungsi normal kembali.',
                'processed_at' => now()->subDays(8),
                'resolved_at' => now()->subDays(7),
                'created_at' => now()->subDays(9),
            ],
            [
                'ticket_code' => 'FST-2026-0007',
                'user_id' => $dosen->id,
                'assigned_to' => $petugas2->id,
                'category_id' => $categories->get('laboratorium')?->id ?? $categories->first()->id,
                'location_id' => $locations->get('PLT-401')?->id ?? $locations->first()->id,
                'title' => 'Keran wastafel darurat Lab Fisika Lanjutan & Kimia Dasar bocor pada sambungan pipa',
                'description' => 'Terdapat rembesan air terus-menerus di bawah bak cuci sisi selatan ruang praktikum Gedung PLT lantai 4.',
                'photo_path' => 'reports/sample-lab.png',
                'resolution_photo_path' => 'reports/sample-resolved.png',
                'priority' => ReportPriority::Urgent,
                'status' => ReportStatus::Resolved,
                'status_note' => 'Seal karet dan katup pengaman telah diganti, tekanan air sudah normal tanpa kebocoran.',
                'processed_at' => now()->subDays(3),
                'resolved_at' => now()->subDays(2),
                'created_at' => now()->subDays(4),
            ],
            [
                'ticket_code' => 'FST-2026-0008',
                'user_id' => $mahasiswa->id,
                'assigned_to' => $petugas1->id,
                'category_id' => $categories->get('fasilitas-lainnya')?->id ?? $categories->first()->id,
                'location_id' => $locations->get('FST-U-401')?->id ?? $locations->first()->id,
                'title' => 'Permintaan pemasangan dispenser air minum pribadi di Ruang Sidang & Aula Madya FST',
                'description' => 'Mohon penambahan dispenser air galon di pojok Ruang Sidang & Aula Madya FST lantai 4.',
                'photo_path' => 'reports/sample-other.png',
                'resolution_photo_path' => null,
                'priority' => ReportPriority::Low,
                'status' => ReportStatus::Rejected,
                'status_note' => 'Pengajuan pengadaan barang baru di luar kategori perbaikan kerusakan fasilitas. Silakan ajukan melalui Subbagian Umum FST.',
                'processed_at' => null,
                'resolved_at' => now()->subDays(3),
                'created_at' => now()->subDays(5),
            ],
        ];

        foreach ($samples as $sample) {
            Report::updateOrCreate(
                ['ticket_code' => $sample['ticket_code']],
                $sample
            );
        }

        $resolvedReport = Report::where('ticket_code', 'FST-2026-0001')->first();
        if ($resolvedReport && $resolvedReport->comments()->doesntExist()) {
            ReportComment::create([
                'report_id' => $resolvedReport->id,
                'user_id' => $petugas1->id,
                'body' => "Status laporan diperbarui menjadi Diproses.\nSedang dilakukan pengecekan kabel HDMI dan port proyektor di Ruang Teater FST.",
                'is_status_update' => true,
                'created_at' => now()->subDays(5),
                'updated_at' => now()->subDays(5),
            ]);

            ReportComment::create([
                'report_id' => $resolvedReport->id,
                'user_id' => $mahasiswa->id,
                'body' => 'Terima kasih Pak, jadwal kuliah umum berikutnya di Ruang Teater FST mulai pukul 13.00 WIB.',
                'is_status_update' => false,
                'created_at' => now()->subDays(5)->addHour(),
                'updated_at' => now()->subDays(5)->addHour(),
            ]);

            ReportComment::create([
                'report_id' => $resolvedReport->id,
                'user_id' => $petugas1->id,
                'body' => "Status laporan diperbarui menjadi Selesai.\nKabel HDMI dinding dan port konektor telah diganti baru.",
                'is_status_update' => true,
                'created_at' => now()->subDays(4),
                'updated_at' => now()->subDays(4),
            ]);

            ReportRating::updateOrCreate(
                ['report_id' => $resolvedReport->id],
                [
                    'user_id' => $mahasiswa->id,
                    'rating' => 5,
                    'feedback' => 'Penanganan sangat cepat, proyektor kembali jernih sebelum kelas siang dimulai.',
                ]
            );
        }

        $secondResolvedReport = Report::where('ticket_code', 'FST-2026-0007')->first();
        if ($secondResolvedReport) {
            ReportRating::updateOrCreate(
                ['report_id' => $secondResolvedReport->id],
                [
                    'user_id' => $dosen->id,
                    'rating' => 4,
                    'feedback' => 'Kebocoran pipa wastafel laboratorium sudah teratasi dengan rapi oleh tim utilitas.',
                ]
            );
        }
    }

    private function ensureSamplePhotosExist(): void
    {
        $disk = Storage::disk('public');
        $files = [
            'reports/sample-projector.png' => ['PROYEKTOR TEATER FST', [248, 250, 252], [4, 120, 87]],
            'reports/sample-ac.png' => ['UNIT AC FST-3015', [248, 250, 252], [30, 58, 138]],
            'reports/sample-network.png' => ['SWITCH LAN PLT-301', [248, 250, 252], [4, 120, 87]],
            'reports/sample-pc.png' => ['WIFI LAB TI PLT-201', [248, 250, 252], [51, 65, 85]],
            'reports/sample-door.png' => ['PINTU FST-204', [248, 250, 252], [180, 83, 9]],
            'reports/sample-elevator.png' => ['PANEL LIFT FST-U-101', [248, 250, 252], [30, 58, 138]],
            'reports/sample-lab.png' => ['PIPA LAB PLT-401', [248, 250, 252], [190, 18, 60]],
            'reports/sample-other.png' => ['AULA MADYA FST-U-401', [248, 250, 252], [71, 85, 105]],
            'reports/sample-resolved.png' => ['SELESAI DIPERBAIKI', [236, 253, 245], [4, 120, 87]],
        ];

        // Minimal 1x1 transparent PNG fallback when GD is unavailable
        $fallbackPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        foreach ($files as $path => [$label, $bg, $accent]) {
            if ($disk->exists($path)) {
                continue;
            }

            if (function_exists('imagecreatetruecolor')) {
                $img = imagecreatetruecolor(800, 500);
                $bgColor = imagecolorallocate($img, $bg[0], $bg[1], $bg[2]);
                $accentColor = imagecolorallocate($img, $accent[0], $accent[1], $accent[2]);
                $borderColor = imagecolorallocate($img, 226, 232, 240);
                $textColor = imagecolorallocate($img, 15, 23, 42);
                $mutedColor = imagecolorallocate($img, 100, 116, 139);

                imagefilledrectangle($img, 0, 0, 800, 500, $bgColor);
                imagerectangle($img, 24, 24, 775, 475, $borderColor);
                imagefilledrectangle($img, 24, 24, 775, 84, $accentColor);
                imagestring($img, 5, 48, 46, 'FST FACILITY DESK // BUKTI DOKUMENTASI', imagecolorallocate($img, 255, 255, 255));
                imagestring($img, 5, 48, 220, $label, $textColor);
                imagestring($img, 3, 48, 255, 'Sampel dokumentasi fasilitas FST UIN Syarif Hidayatullah Jakarta', $mutedColor);

                ob_start();
                imagepng($img);
                $binary = (string) ob_get_clean();
                imagedestroy($img);

                $disk->put($path, $binary);
            } else {
                $disk->put($path, $fallbackPng);
            }
        }
    }
}
