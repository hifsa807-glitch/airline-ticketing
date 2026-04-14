<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Assign roles to existing users
        $admin = User::where('email', 'admin@gmail.com')->first();
        $staff = User::where('email', 'ali@gmail.com')->first();

        if ($admin) {
            $admin->assignRole('admin');
        }

        if ($staff) {
            $staff->assignRole('staff'); // ya 'user' agar passenger role hai
        }

        // Optional: Create a new passenger user
        $passenger = User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'Passenger',
                'password' => bcrypt('12345678'),
            ]
        );
        $passenger->assignRole('user');
    }
}