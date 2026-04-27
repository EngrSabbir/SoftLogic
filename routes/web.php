<?php

use App\Livewire\Admin;
use App\Http\Controllers\AttendanceController;
use Illuminate\Support\Facades\Route;
use Laravel\Fortify\Features;
use Livewire\Volt\Volt;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
})->name('home');
//  Admin Routes
Route::middleware(['auth', 'verified'])->group(function () {
    // Company Routes
    Route::prefix('companies')->name('companies.')->group(function () {
        Route::get('/', Admin\Companies\Index::class)->name('index');
        Route::get('/create', Admin\Companies\Create::class)->name('create');
        Route::get('/{id}/edit', Admin\Companies\Edit::class)->name('edit');
    });
    // Company Context Middleware Group Starts Here
    Route::middleware('company.context')->group(function(){
        Route::get('/dashboard', Admin\Dashboard::class)->name('dashboard');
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
        // Attendance routes
        Route::prefix('attendance')->name('attendance.')->group(function () {
            Route::get('/', [AttendanceController::class, 'index'])->name('index');
        });
        Route::prefix('payrolls')->name('payrolls.')->group(function () {
            Route::get('/', Admin\Payrolls\Index::class)->name('index');
            Route::get('/{id}/show', Admin\Payrolls\Show::class)->name('show');
        });

        Route::prefix('leaves')->name('leaves.')->group(function () {
            Route::get('/', Admin\Leaves\Index::class)->name('index');
            Route::get('/export/csv', [\App\Http\Controllers\LeaveReportController::class, 'exportCsv'])->name('export.csv');
            Route::get('/export/pdf', [\App\Http\Controllers\LeaveReportController::class, 'exportPdf'])->name('export.pdf');
        });

        Route::prefix('shifts')->name('shifts.')->group(function () {
            Route::get('/', Admin\Shifts\Index::class)->name('index');
            Route::get('/create', Admin\Shifts\Create::class)->name('create');
            Route::get('/{id}/edit', Admin\Shifts\Edit::class)->name('edit');
            Route::get('/my-shifts', Admin\Shifts\MyShifts::class)->name('my-shifts');

            // Shift Templates
            Route::prefix('templates')->name('templates.')->group(function () {
                Route::get('/', Admin\Shifts\Templates\Index::class)->name('index');
                Route::get('/create', Admin\Shifts\Templates\Create::class)->name('create');
                Route::get('/{id}/edit', Admin\Shifts\Templates\Edit::class)->name('edit');
            });

            // Shift Swaps
            Route::prefix('swaps')->name('swaps.')->group(function () {
                Route::get('/', Admin\Shifts\Swaps\Index::class)->name('index');
                Route::get('/{id}/request', Admin\Shifts\Swaps\Request::class)->name('request');
            });
        });
    });

    // Attendance Actions (Outside company context to avoid session middleware issues for employees)
    Route::middleware(['auth', 'verified'])->prefix('attendance')->name('attendance.')->group(function () {
        Route::post('/check-in', [AttendanceController::class, 'checkIn'])->name('checkin');
        Route::post('/check-out', [AttendanceController::class, 'checkOut'])->name('checkout');
    });
});

// User Management Routes
require __DIR__.'/usermanagement.php';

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
