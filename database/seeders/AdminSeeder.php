<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
        'fname' => 'Admin',
        'lname' => 'System',
        'email' => 'admin@restaurant.com',
        'phone' => '01000000000',
        'role' => 'admin',
        'password' => Hash::make('password')
    ]);
    }
}