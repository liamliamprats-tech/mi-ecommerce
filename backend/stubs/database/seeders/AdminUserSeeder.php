<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = env('DEV_ADMIN_PASSWORD', 'password123');

        if (!User::where('email', 'admin@mi-ecommerce.test')->exists()) {
            User::create([
                'first_name' => 'Admin',
                'last_name' => 'User',
                'email' => 'admin@mi-ecommerce.test',
                'password' => Hash::make($password),
                'role' => 'admin',
            ]);
        }
    }
}
