<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin SMKN 1 MAJA',
            'email' => 'admin@maja.com',
            'password' => Hash::make('admin123'), // Ini passwordnya
            'role' => 'admin',
        ]);
    }
}