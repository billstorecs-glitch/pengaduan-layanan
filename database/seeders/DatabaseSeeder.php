<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Super Administrator',
                'email' => 'admin@pengaduan.com',
                'password' => 'Admin321',
                'role' => User::ROLE_SUPER_ADMIN,
                'bagian' => 'Administrator',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['username' => 'admin_pengaduan'],
            [
                'name' => 'Admin Pengaduan',
                'email' => 'admin.pengaduan@pengaduan.com',
                'password' => 'Admin321',
                'role' => User::ROLE_PENGADUAN_ADMIN,
                'bagian' => 'Pengaduan',
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['username' => 'admin_pakta'],
            [
                'name' => 'Admin Pakta',
                'email' => 'admin.pakta@pengaduan.com',
                'password' => 'Admin321',
                'role' => User::ROLE_PAKTA_ADMIN,
                'bagian' => 'Pakta Integritas',
                'email_verified_at' => now(),
            ]
        );
    }
}
