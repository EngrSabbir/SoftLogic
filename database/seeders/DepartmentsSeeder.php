<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Company;
use App\Models\Department;


class DepartmentsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $companies = Company::all();
            foreach ($companies as $company){
                $company->departments()->createMany([
                    ['name' => 'Human Resources'],
                    ['name' => 'Finance'],
                    ['name' => 'Engineering'],
                    ['name' => 'Sales'],
                    ['name' => 'Marketing'],
                    ['name' => 'Customer Support'],
                    ['name' => 'IT'],
                    ['name' => 'Operations'],
                    ['name' => 'Legal'],
                    ['name' => 'Research and Development'],
                ]);
            }
            $departments = Department::all();
            foreach($departments as $department) {
               switch($department->name) {
                   case 'Human Resources':
                       $department->designations()->createMany([
                           ['name' => 'HR Manager'],
                           ['name' => 'Recruiter'],
                           ['name' => 'HR Coordinator'],
                       ]);
                       break;
                case 'Finance':
                    $department->designations()->createMany([
                        ['name' => 'Finance Manager'],
                        ['name' => 'Accountant'],
                        ['name' => 'Financial Analyst'],
                    ]);
                    break;
                case 'Engineering':
                    $department->designations()->createMany([
                        ['name' => 'Engineering Manager'],
                        ['name' => 'Software Engineer'],
                        ['name' => 'DevOps Engineer'],
                    ]);
                    break;
                case 'Sales':
                    $department->designations()->createMany([
                        ['name' => 'Sales Manager'],
                        ['name' => 'Sales Executive'],
                        ['name' => 'Sales Representative'],
                    ]);
                    break;
                case 'Marketing':
                    $department->designations()->createMany([
                        ['name' => 'Marketing Manager'],
                        ['name' => 'Marketing Specialist'],
                        ['name' => 'Content Creator'],
                    ]);
                    break;
                case 'Customer Support':
                    $department->designations()->createMany([
                        ['name' => 'Support Manager'],
                        ['name' => 'Support Specialist'],
                        ['name' => 'Support Coordinator'],
                    ]);
                    break;
                case 'IT':
                    $department->designations()->createMany([
                        ['name' => 'IT Manager'],
                        ['name' => 'System Administrator'],
                        ['name' => 'IT Support Specialist'],
                    ]);
                    break;
                case 'Operations':
                    $department->designations()->createMany([
                        ['name' => 'Operations Manager'],
                        ['name' => 'Operations Coordinator'],
                        ['name' => 'Logistics Specialist'],
                    ]);
                    break;
                case 'Legal':
                    $department->designations()->createMany([
                        ['name' => 'Legal Manager'],
                        ['name' => 'Lawyer'],
                        ['name' => 'Legal Consultant'],
                    ]);
                    break;
                case 'Research and Development':
                    $department->designations()->createMany([
                        ['name' => 'R&D Manager'],
                        ['name' => 'Research Scientist'],
                        ['name' => 'Product Developer'],
                    ]);
                    break;
                default:
                    break;
                }
            }
        }
    }
