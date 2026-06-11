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
        User::create([
                    'name' => 'Admin Manager',
                    'email' => 'imtiaz@revenueexchangeworld.com',
                    'password' => Hash::make('imtiaz@2026'),
                    'role' => 'admin',
                ]);
    }
}
