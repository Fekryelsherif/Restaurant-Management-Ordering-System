<?php
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        if (!$email || !$password) {
            return;
        }
        User::updateOrCreate(
            ['email' => $email],
            [
                'fname' => env('ADMIN_FIRST_NAME', 'Admin'),
                'lname' => env('ADMIN_LAST_NAME', 'User'),
                'phone' => env('ADMIN_PHONE', '01000000001'),
                'role' => 'admin',
                'password' => Hash::make($password),
            ]
        );
    }
}
