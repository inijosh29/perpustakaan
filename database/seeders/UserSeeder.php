<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'phone' => '081234567890',
            'address' => 'Jakarta',
            'status' => 'active',
            'role_id' => 1 // pastikan role_id 1 adalah admin
        ]);
        // User biasa
        User::create([
            'username' => 'user1',
            'password' => Hash::make('user123'),
            'phone' => '081298765432',
            'address' => 'Bandung',
            'status' => 'active',
            'role_id' => 2 // pastikan role_id 2 adalah user
        ]);
    }
}
