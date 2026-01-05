<?php
// database/seeders/AdminUserSeeder.php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@qrattendance.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create sample lecturer
        $lecturer = User::create([
            'name' => 'Prabhagya',
            'email' => 'lecturer@qrattendance.com',
            'password' => Hash::make('password'),
            'role' => 'lecturer',
        ]);

        // Create sample student
        User::create([
            'name' => 'Student ',
            'email' => 'student@qrattendance.com',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}