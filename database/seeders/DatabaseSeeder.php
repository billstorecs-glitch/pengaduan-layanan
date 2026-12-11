
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Super Administrator',
                'email' => 'admin@pengaduan.com',
                'password' => 'GantiPassword123!',
                'role' => User::ROLE_SUPER_ADMIN,
                'bagian' => 'Administrator',
                'email_verified_at' => now(),
            ]
        );
    }
}
