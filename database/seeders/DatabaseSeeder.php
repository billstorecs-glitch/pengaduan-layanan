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
    }
}
