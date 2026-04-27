<?php

namespace Database\Seeders;

use App\Models\Shift;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class ShiftsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get or create a company
        $company = Company::first() ?? Company::create([
            'name' => 'Demo Company',
            'email' => 'demo@company.com',
            'phone' => '1234567890',
            'address' => '123 Main St',
            'city' => 'New York',
            'state' => 'NY',
            'zip_code' => '10001',
        ]);

        // Get or create a department
        $department = Department::where('company_id', $company->id)->first() ?? Department::create([
            'company_id' => $company->id,
            'name' => 'Sales',
            'description' => 'Sales Department',
        ]);

        // Get or create users/employees
        $user = User::first() ?? User::create([
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => bcrypt('password'),
            'company_id' => $company->id,
        ]);

        // Get employees or create demo employees
        $employees = Employee::whereHas('designation', function($q) use ($department) {
            $q->where('department_id', $department->id);
        })->take(5)->get();

        if ($employees->count() < 5) {
            for ($i = $employees->count(); $i < 5; $i++) {
                // Get or create a designation
                $designation = $department->designations()->first();
                if (!$designation) {
                    $designation = $department->designations()->create([
                        'name' => 'Shift Worker',
                        'description' => 'Shift Worker Position',
                    ]);
                }

                $employee = Employee::create([
                    'name' => "Employee Shift " . ($i + 1),
                    'email' => "employee.shift." . ($i + 1) . "@example.com",
                    'phone' => "555-000" . ($i + 1),
                    'address' => "123 Street " . ($i + 1),
                    'designation_id' => $designation->id,
                ]);
                $employees->push($employee);
            }
        }

        // Create 5 shifts with different dates and times
        $shiftData = [
            [
                'shift_date' => Carbon::now()->addDays(1),
                'start_time' => '08:00',
                'end_time' => '16:00',
                'shift_type' => 'morning',
                'status' => 'published',
                'notes' => 'Morning shift - Standard schedule',
            ],
            [
                'shift_date' => Carbon::now()->addDays(2),
                'start_time' => '16:00',
                'end_time' => '00:00',
                'shift_type' => 'evening',
                'status' => 'published',
                'notes' => 'Evening shift - Customer support',
            ],
            [
                'shift_date' => Carbon::now()->addDays(3),
                'start_time' => '00:00',
                'end_time' => '08:00',
                'shift_type' => 'night',
                'status' => 'draft',
                'notes' => 'Night shift - Security coverage',
            ],
            [
                'shift_date' => Carbon::now()->addDays(4),
                'start_time' => '09:00',
                'end_time' => '17:00',
                'shift_type' => 'custom',
                'status' => 'published',
                'notes' => 'Custom shift - Project deadline',
            ],
            [
                'shift_date' => Carbon::now()->addDays(5),
                'start_time' => '06:00',
                'end_time' => '14:00',
                'shift_type' => 'morning',
                'status' => 'published',
                'notes' => 'Early morning shift - Preparation work',
            ],
        ];

        // Create shifts for each employee
        foreach ($employees->take(5) as $index => $employee) {
            $data = $shiftData[$index];

            Shift::create([
                'company_id' => $company->id,
                'department_id' => $department->id,
                'employee_id' => $employee->id,
                'created_by' => $user->id,
                'shift_date' => $data['shift_date'],
                'start_time' => $data['start_time'],
                'end_time' => $data['end_time'],
                'shift_type' => $data['shift_type'],
                'status' => $data['status'],
                'notes' => $data['notes'],
            ]);
        }

        $this->command->info('5 shifts seeded successfully!');
    }
}
