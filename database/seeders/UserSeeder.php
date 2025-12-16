<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Cashier account
        User::updateOrCreate(
            ['username' => 'cashier1'],
            [
                'name' => 'Cashier',
                'password' => Hash::make('password123'),
                'role' => 'cashier',
            ]
        );
    }
}
