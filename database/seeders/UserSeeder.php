<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'), // password hashed
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Petugas
        User::create([
            'name' => 'Petugas',
            'email' => 'petugas@gmail.com',
            'password' => Hash::make('123456'), // password hashed
            'role' => 'petugas',
            'email_verified_at' => now(),
        ]);

        // User biasa
        User::create([
            'name' => 'User',
            'email' => 'user@gmail.com',
            'password' => Hash::make('123456'), // password hashed
            'role' => 'user',
            'email_verified_at' => now(),
        ]);
    }
}