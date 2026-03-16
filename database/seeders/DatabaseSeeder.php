<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Pastikan baris ini ada agar data benar-benar dibuat
        User::create([
            'name' => 'Admin RT',
            'email' => 'admin@mail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Bendahara RT',
            'email' => 'bendahara@mail.com',
            'password' => Hash::make('password123'),
            'role' => 'bendahara',
        ]);

        User::create([
            'name' => 'Warga RT',
            'email' => 'warga@mail.com',
            'password' => Hash::make('password123'),
            'role' => 'warga',
        ]);
    }
}