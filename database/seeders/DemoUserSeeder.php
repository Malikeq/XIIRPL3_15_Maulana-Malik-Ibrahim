<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Demo User Account
        User::updateOrCreate(
            ['email' => 'user@footticket.com'],
            [
                'name' => 'Demo User',
                'password' => Hash::make('password'),
                'role' => 'user',
                'phone' => '081234567890',
                'email_verified_at' => now(),
            ]
        );

        // Demo Admin Account
        User::updateOrCreate(
            ['email' => 'admin@footticket.com'],
            [
                'name' => 'Demo Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567891',
                'email_verified_at' => now(),
            ]
        );

        // Demo Staff/Petugas Account
        User::updateOrCreate(
            ['email' => 'petugas@footticket.com'],
            [
                'name' => 'Demo Petugas',
                'password' => Hash::make('password'),
                'role' => 'petugas',
                'phone' => '081234567892',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info('Demo accounts created successfully!');
        $this->command->info('');
        $this->command->info('Demo Accounts:');
        $this->command->info('User:     user@footticket.com / password');
        $this->command->info('Admin:    admin@footticket.com / password');
        $this->command->info('Petugas:  petugas@footticket.com / password');
    }
}
