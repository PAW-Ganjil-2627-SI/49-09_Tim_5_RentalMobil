<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Akun tetap untuk login saat development
        $accounts = [
            ['name' => 'Admin', 'email' => 'admin@gmail.com', 'role' => 'admin'],
            ['name' => 'Manager', 'email' => 'manager@gmail.com', 'role' => 'manager'],
            ['name' => 'Member', 'email' => 'member@gmail.com', 'role' => 'member'],
        ];

        foreach ($accounts as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                [
                    'name' => $data['name'],
                    'password' => Hash::make('password111'),
                    'role' => $data['role'],
                    'email_verified_at' => now(),
                ]
            );
        }
    }
}
