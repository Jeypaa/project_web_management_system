<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Create admin user
        User::firstOrCreate([
            'email' => 'admin@restaurant.com',
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create kitchen user
        User::firstOrCreate([
            'email' => 'kitchen@restaurant.com',
        ], [
            'name' => 'Kitchen User',
            'password' => Hash::make('password'),
            'role' => 'kitchen',
        ]);

        // Create cashier user
        User::firstOrCreate([
            'email' => 'cashier@restaurant.com',
        ], [
            'name' => 'Cashier User',
            'password' => Hash::make('password'),
            'role' => 'cashier',
        ]);

        // Create owner user
        User::firstOrCreate([
            'email' => 'owner@restaurant.com',
        ], [
            'name' => 'Owner User',
            'password' => Hash::make('password'),
            'role' => 'owner',
        ]);
    }
}