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
        User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'avatar_path' => 'avatars/default.png'
        ]);

        User::create([
            'name' => 'user',
            'email' => 'user@testing.com',
            'password' => Hash::make('user123'),
            'role' => 'user',
            'avatar_path' => 'avatars/default.png'
        ]);
    }
}
