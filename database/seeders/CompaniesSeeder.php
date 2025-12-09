<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Company;
use App\Models\User;

class CompaniesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('companies')->insert([
            [
            'name' => 'Acme Corporation',
            'email' => 'info@acme.com',
            'website' => 'https://www.acme.com',
            'created_at' => now(),
            'updated_at' => now(),
            ],
            [
            'name' => 'Globex Inc.',
            'email' => 'contact@globex.com',
            'website' => 'https://www.globex.com',
            'created_at' => now(),
            'updated_at' => now(),
            ],
            [
            'name' => 'Initech',
            'email' => 'support@initech.com',
            'website' => 'https://www.initech.com',
            'created_at' => now(),
            'updated_at' => now(),
            ],
            [
            'name' => 'Umbrella Corp',
            'email' => 'admin@umbrella.com',
            'website' => 'https://www.umbrella.com',
            'created_at' => now(),
            'updated_at' => now(),
            ],
            [
            'name' => 'Stark Industries',
            'email' => 'tony@starkindustries.com',
            'website' => 'https://www.starkindustries.com',
            'created_at' => now(),
            'updated_at' => now(),
            ],
        ]);

        // Attach a real user to each company instead of assuming id 1
        $user = User::first();
        if (! $user) {
            return;
        }

        foreach (Company::all() as $company) {
            $company->users()->syncWithoutDetaching($user->id);
        }
    }
}
