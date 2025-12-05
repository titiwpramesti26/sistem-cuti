<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // User
        User::create([
            'name' => 'Karyawan',
            'email' => 'user@example.com',
            'password' => bcrypt('password'),
            'role' => 'user',
        ]);

        // Leave Types
        \App\Models\LeaveType::create(['name' => 'Cuti Tahunan', 'days_allowance' => 12]);
        \App\Models\LeaveType::create(['name' => 'Cuti Sakit', 'days_allowance' => 5]);
        \App\Models\LeaveType::create(['name' => 'Cuti Melahirkan', 'days_allowance' => 90]);
    }
}
