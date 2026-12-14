<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('ADMIN_SEED_PASSWORD');

        if (empty($password)) {
            throw new RuntimeException(
                'ADMIN_SEED_PASSWORD is not set. Set it in .env (a strong, unique password) before running this seeder — never commit a real password into a seeder file.'
            );
        }

        $admin = User::updateOrCreate(
            ['email' => env('ADMIN_SEED_EMAIL', 'universalhr2@gmail.com')],
            [
                'name' => 'Admin',
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );

        $admin->assignRole('admin');
    }
}
