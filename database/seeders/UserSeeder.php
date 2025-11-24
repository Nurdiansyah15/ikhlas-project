<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('users')->insert([
            [
                'username'      => 'Super Admin',
                'email'     => 'admin@example.com',
                'password'  => Hash::make('password123'),
                'is_active'    => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'username'      => 'Test User',
                'email'     => 'user@example.com',
                'password'  => Hash::make('password123'),
                'is_active'    => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
