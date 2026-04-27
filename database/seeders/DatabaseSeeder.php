<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create super admin user
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );

        $this->call([
            CompaniesSeeder::class,
            DepartmentsSeeder::class,
            EmployeesSeeder::class,
            ContractsSeeder::class,
            ShiftsSeeder::class,
        ]);

        // Assign super admin to all companies
        $companies = Company::all();
        if ($companies->isNotEmpty()) {
            $superAdmin->companies()->syncWithoutDetaching($companies->pluck('id')->toArray());
        }
    }
}
