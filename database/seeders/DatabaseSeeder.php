<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => config('seeding.admin_email')],

            [
                'name' => 'Admin',
                'password' => Hash::make(config('seeding.admin_password')),
                'role' => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => config('seeding.user_email')],
            
            [
                'name' => 'User',
                'password' => Hash::make(config('seeding.user_password')),
                'role' => 'user',
            ]
        );
    }
}
