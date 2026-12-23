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
        User::query()->updateOrCreate(
            ['email' => 'caakaagrifarm@gmail.com'],
            [
                'name' => 'CaaKaAgriFarm Admin',
                'email' => 'caakaagrifarm@gmail.com',
                'password' => Hash::make('535251'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        if (app()->environment(['local', 'testing'])) {
            $this->call(TestingDataSeeder::class);
        }
    }
}
