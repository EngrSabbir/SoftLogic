<?php

use App\Livewire\Admin;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return redirect('/login');
})->name('home');
//  Admin Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Dashboard - Role-aware redirect
    Route::get('/dashboard', function () {
        $user = auth()->user();

        // Redirect employees to their dashboard
        if ($user->role === 'employee') {
            return redirect()->route('employee.dashboard');
        }

        // Return admin dashboard component
        return redirect()->route('admin.dashboard');
    })->name('dashboard');

    // Admin Dashboard
    Route::get('/admin/dashboard', Admin\Dashboard::class)
        ->middleware('authorize.role:admin')
        ->name('admin.dashboard');

    // Employee Dashboard
    Route::get('/employee/dashboard', Admin\Employee\Dashboard::class)
        ->middleware('authorize.role:employee')
        ->name('employee.dashboard');

    // Employee Profile - Can only edit own information
    Route::get('/employee/profile', Admin\Employees\Profile::class)
        ->middleware('authorize.role:employee')
        ->name('employee.profile');

    // User Management Routes (Super Admin only)
    Route::middleware('authorize.role:admin')->prefix('users')->name('users.')->group(function () {
        Route::get('/', Admin\Users\Index::class)->name('index');
        Route::get('/create', Admin\Users\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Users\Edit::class)->name('edit');
    });

    // Company Routes (Super Admin & Admin)
    Route::middleware('authorize.role:admin')->prefix('companies')->name('companies.')->group(function () {
        Route::get('/', Admin\Companies\Index::class)->name('index');
        Route::get('/create', Admin\Companies\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Companies\Edit::class)->name('edit');
    });

    // Company Context Middleware Group Starts Here
    Route::middleware(['company.context', 'admin.company.restriction'])->group(function(){
        //  Department, Designation, Employee, Contract, Payroll Routes
        Route::prefix('departments')->name('departments.')->group(function () {
            Route::get('/', Admin\Departments\Index::class)->name('index');
            Route::get('/create', Admin\Departments\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Departments\Edit::class)->name('edit');
        });

        Route::prefix('designations')->name('designations.')->group(function () {
            Route::get('/', Admin\Designations\Index::class)->name('index');
            Route::get('/create', Admin\Designations\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Designations\Edit::class)->name('edit');
        });

        Route::prefix('employees')->name('employees.')->group(function () {
            Route::get('/', Admin\Employees\Index::class)->name('index');
            Route::get('/create', Admin\Employees\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Employees\Edit::class)->name('edit');
        });

        Route::prefix('contracts')->name('contracts.')->group(function () {
            Route::get('/', Admin\Contracts\Index::class)->name('index');
            Route::get('/create', Admin\Contracts\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Contracts\Edit::class)->name('edit');
        });
        Route::prefix('payrolls')->name('payrolls.')->group(function () {
            Route::get('/', Admin\Payrolls\Index::class)->name('index');
            Route::get('/create', Admin\Payrolls\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Payrolls\Edit::class)->name('edit');
            Route::get('/{id}\show', Admin\Payrolls\Show::class)->name('show');
        });

        Route::prefix('shifts')->name('shifts.')->middleware('authorize.role:hr_admin')->group(function () {
            Route::get('/', Admin\Shifts\Index::class)->name('index');
            Route::get('/create', Admin\Shifts\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Shifts\Edit::class)->name('edit');
        });

        Route::prefix('shift-assignments')->name('shift-assignments.')->middleware('authorize.role:hr_admin')->group(function () {
            Route::get('/', Admin\ShiftAssignments\Index::class)->name('index');
            Route::get('/create', Admin\ShiftAssignments\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\ShiftAssignments\Edit::class)->name('edit');
        });

        Route::prefix('leave-types')->name('leave-types.')->middleware('authorize.role:hr_admin')->group(function () {
            Route::get('/', Admin\LeaveTypes\Index::class)->name('index');
            Route::get('/create', Admin\LeaveTypes\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\LeaveTypes\Edit::class)->name('edit');
        });

        Route::prefix('leave-requests')->name('leave-requests.')->group(function () {
            Route::get('/', Admin\LeaveRequests\Index::class)->name('index');
            Route::get('/{id}', Admin\LeaveRequests\Show::class)->name('show');
        });

        Route::prefix('leave-balances')->name('leave-balances.')->middleware('authorize.role:hr_admin')->group(function () {
            Route::get('/', Admin\LeaveBalances\Index::class)->name('index');
        });

        Route::prefix('attendances')->name('attendances.')->group(function () {
            Route::get('/', Admin\Attendances\Index::class)->name('index');
        });
    });
});


    // User Settings Routes
Route::middleware(['auth'])->group(function () {
    Route::redirect('settings', 'settings/profile');

    Volt::route('settings/profile', 'settings.profile')->name('profile.edit');
    Volt::route('settings/password', 'settings.password')->name('user-password.edit');
    Volt::route('settings/appearance', 'settings.appearance')->name('appearance.edit');

    Volt::route('settings/two-factor', 'settings.two-factor')
        ->middleware(
            when(
                Features::canManageTwoFactorAuthentication()
                    && Features::optionEnabled(Features::twoFactorAuthentication(), 'confirmPassword'),
                ['password.confirm'],
                [],
            ),
        )
        ->name('two-factor.show');
});
