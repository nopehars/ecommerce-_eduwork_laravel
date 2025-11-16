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
        // penambahan check
        $user = User::whereIn('email', ['admin@example.com', 'customer@example.com'])->exists();

        if (!$user) {
            User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'), // Use bcrypt to hash the password
            'role' => 'admin',
            ]);

            User::create([
            'name' => 'Customer User',
            'email' => 'customer@example.com',
            'password' => Hash::make('password'), // Use bcrypt to hash the password
            'role' => 'customer',
        ]);
        
        }
    }


}
