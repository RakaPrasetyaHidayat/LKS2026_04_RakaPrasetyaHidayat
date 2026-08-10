<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Ensure main admin exists (idempotent)
        Admin::updateOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin Master',
            'password' => Hash::make('password'),
        ]);

        // Dev/test admin for quick testing
        Admin::updateOrCreate([
            'email' => 'devadmin@example.com',
        ], [
            'name' => 'Dev Admin',
            'password' => Hash::make('Raka@123'),
        ]);
    }
}
