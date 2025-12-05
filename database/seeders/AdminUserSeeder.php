<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@prestamos.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_SUPER_ADMIN,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create Regular Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin2@prestamos.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'created_by' => 1, // Created by super admin
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create Loan Officer
        User::create([
            'name' => 'John Loan Officer',
            'email' => 'officer@prestamos.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_LOAN_OFFICER,
            'created_by' => 1,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        // Create Viewer
        User::create([
            'name' => 'Jane Loan Official',
            'email' => 'official@prestamos.local',
            'password' => Hash::make('password'),
            'role' => User::ROLE_LOAN_OFFICIAL,
            'created_by' => 1,
            'is_active' => true,
            'email_verified_at' => now(),
        ]);
    }
}
