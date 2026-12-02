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
        $admin = User::firstOrNew(['email' => 'admin@greengrocer.local']);
        $admin->forceFill([
            'name' => 'GreenGrocer Admin',
            'password' => $admin->password ?: bcrypt('password123'),
            'role' => 'admin',
            'email_verified_at' => $admin->email_verified_at ?: now(),
        ])->save();

        $this->call([
            GreenGrocerSeeder::class,
        ]);
    }
}
