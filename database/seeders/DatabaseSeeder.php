<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Bidang;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Admin
        User::firstOrCreate(
            ['email' => 'admin@karirkampus.test'],
            [
                'name' => 'Admin KarirKampus',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
            ]
        );

        // Membuat kategori bidang pekerjaan
        $bidangs = [
            'Teknologi Informasi',
            'Administrasi',
            'Marketing',
            'Keuangan',
            'Desain Grafis',
            'Human Resources',
            'Teknik Industri',
            'Pendidikan',
        ];

        foreach ($bidangs as $nama) {
            Bidang::firstOrCreate([
                'nama_bidang' => $nama,
            ]);
        }
    }
}
