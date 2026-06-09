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
        User::updateOrCreate([
            'name' => 'Admin Laundry',
            'email' => 'admin@laundry.com',
            'password' => Hash::make('asek'),
            'role' => 'admin',
        ]);

        // Customer
        User::updateOrCreate([
            'name' => 'Customer',
            'email' => 'customer@gmail.com',
            'password' => Hash::make('wow'),
            'role' => 'customer',
        ]);
    }
}
