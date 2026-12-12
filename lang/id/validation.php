<?php

return [
    'required' => 'Kolom :attribute wajib diisi.',
    'email' => 'Format :attribute harus berupa alamat email yang valid.',
    'unique' => ':attribute sudah terdaftar pada akun lain.',
    'confirmed' => 'Konfirmasi :attribute tidak cocok.',
    'current_password' => 'Kata sandi saat ini tidak sesuai.',
    'in' => 'Pilihan :attribute tidak valid.',
    'string' => 'Kolom :attribute harus berupa teks.',
    'max' => [
        'string' => 'Kolom :attribute tidak boleh lebih dari :max karakter.',
    ],
    'min' => [
        'string' => 'Kolom :attribute minimal terdiri dari :min karakter.',
    ],
    'password' => [
        'letters' => 'Kolom :attribute harus mengandung huruf.',
        'mixed' => 'Kolom :attribute harus mengandung huruf besar dan kecil.',
        'numbers' => 'Kolom :attribute harus mengandung angka.',
    ],
    'attributes' => [
        'name' => 'nama lengkap',
        'email' => 'alamat email',
        'password' => 'kata sandi',
        'current_password' => 'kata sandi saat ini',
        'identity_number' => 'nomor identitas',
        'phone' => 'nomor telepon',
        'unit_or_department' => 'program studi / unit kerja',
        'preferred_locale' => 'bahasa pilihan',
    ],
];
