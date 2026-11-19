<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@eventkita.test'],
            [
                'nama' => 'Admin EventKita',
                'nim' => '102022500001',
                'prodi' => 'S1 Sistem Informasi',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@eventkita.test'],
            [
                'nama' => 'Pengunjung Biasa',
                'nim' => '102022500002',
                'prodi' => 'S1 Sistem Informasi',
                'password' => Hash::make('user123'),
                'role' => 'user',
            ]
        );
        User::updateOrCreate(
            ['email' => 'admintiket@eventkita.test'],
            [
                'nama' => 'Admin Tiket',
                'nim' => '102022500003',
                'prodi' => 'S1 Sistem Informasi',
                'password' => Hash::make('admintiket'),
                'role' => 'admin',
            ]
        );
    }
}