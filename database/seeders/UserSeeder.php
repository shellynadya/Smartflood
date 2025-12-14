<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
        // Create Admin
        User::create([
            'name' => 'Admin SmartFlood',
            'email' => 'admin@smartflood.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // Create User
        User::create([
            'name' => 'User Test',
            'email' => 'user@smartflood.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
        ]);
    }
}
