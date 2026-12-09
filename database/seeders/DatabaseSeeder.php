<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin Account
        $admin = User::firstOrNew(['email' => 'admin@greengrocer.local']);
        $admin->forceFill([
            'name' => 'GreenGrocer Admin',
            'password' => $admin->password ?: bcrypt('password123'),
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => $admin->email_verified_at ?: now(),
        ])->save();

        // 2. Standard User Account
        $user = User::firstOrNew(['email' => 'user@greengrocer.local']);
        $user->forceFill([
            'name' => 'GreenGrocer User',
            'password' => $user->password ?: bcrypt('password123'),
            'role' => User::ROLE_USER,
            'email_verified_at' => $user->email_verified_at ?: now(),
        ])->save();

        $this->call([
            GreenGrocerSeeder::class,
        ]);
    }
}
