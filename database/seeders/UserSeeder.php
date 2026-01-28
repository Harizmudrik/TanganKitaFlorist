<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Owner
        User::firstOrCreate(
            ['email' => 'owner@tangankita.com'],
            [
                'name' => 'Owner',
                'password' => Hash::make('password'),
                'role' => 'owner',
                'phone' => '081234567890',
            ]
        );

        // Florist
        User::firstOrCreate(
            ['email' => 'florist@tangankita.com'],
            [
                'name' => 'Florist',
                'password' => Hash::make('password'),
                'role' => 'florist',
                'phone' => '081234567891',
            ]
        );

        // Customer
        User::firstOrCreate(
            ['email' => 'customer@gmail.com'],
            [
                'name' => 'Customer',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'phone' => '081234567892',
            ]
        );
    }
}
