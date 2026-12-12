<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Seed demo accounts for Admin (1), Petugas (2), and Pelapor (2).
     */
    public function run(): void
    {
        $defaultPassword = Hash::make('password');

        $accounts = [
            [
                'email' => 'admin@fst.ac.id',
                'name' => 'Dr. Hendra Wijaya, M.Kom.',
                'role' => UserRole::Admin,
                'identity_number' => '198405122010121003',
                'phone' => '081225001001',
                'unit_or_department' => 'Subbagian Umum & Sarpras FST',
                'preferred_locale' => 'id',
            ],
            [
                'email' => 'petugas1@fst.ac.id',
                'name' => 'Rizky Pratama, A.Md.T.',
                'role' => UserRole::Petugas,
                'identity_number' => '199208192019031007',
                'phone' => '081225002001',
                'unit_or_department' => 'Unit Jaringan & Laboratorium Komputasi',
                'preferred_locale' => 'id',
            ],
            [
                'email' => 'petugas2@fst.ac.id',
                'name' => 'Siti Nurhaliza, S.T.',
                'role' => UserRole::Petugas,
                'identity_number' => '199503042021042002',
                'phone' => '081225002002',
                'unit_or_department' => 'Unit Pemeliharaan Gedung & Utilitas',
                'preferred_locale' => 'id',
            ],
            [
                'email' => 'mahasiswa@fst.ac.id',
                'name' => 'Nadia Putri Maharani',
                'role' => UserRole::Pelapor,
                'identity_number' => '24060123130042',
                'phone' => '081390112233',
                'unit_or_department' => 'S1 Informatika',
                'preferred_locale' => 'id',
            ],
            [
                'email' => 'dosen@fst.ac.id',
                'name' => 'Ir. Bagus Santoso, M.Sc.',
                'role' => UserRole::Pelapor,
                'identity_number' => '0014098802',
                'phone' => '081127889900',
                'unit_or_department' => 'Departemen Fisika',
                'preferred_locale' => 'en',
            ],
        ];

        foreach ($accounts as $account) {
            User::updateOrCreate(
                ['email' => $account['email']],
                array_merge($account, [
                    'password' => $defaultPassword,
                    'email_verified_at' => now(),
                    'is_active' => true,
                ])
            );
        }
    }
}
