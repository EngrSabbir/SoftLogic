<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    // Mass assignable attributes
    protected $fillable = [
        'user_id',
        'designation_id',
        'name',
        'email',
        'phone',
        'designation_id',
        'address',
    ];

    // get the user associated with the employee
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // get the designation of the employee
    public function designation() : BelongsTo
    {
        return $this->belongsTo(Designation::class);
    }

    // get the department of the employee through designation
    public function department()
    {
        return $this->hasOneThrough(
            Department::class,
            Designation::class,
            'id',              // primary key on designations
            'id',              // primary key on departments
            'designation_id',  // foreign key on employees
            'department_id'    // foreign key on designations
        );
    }

    // get the company of the employee through designation and department
    public function company()
    {
        return $this->hasOneThrough(
            Company::class,
            Department::class,
            'id',              // primary key on departments
            'id',              // primary key on companies
            'department_id',   // foreign key on designations (intermediate)
            'company_id'       // foreign key on departments
        )->through(Designation::class);
    }
    // scope to filter employees by company
    public function scopeInCompany($query) : mixed
    {
        return $query->whereHas('designation', function ($q) {
            $q->inCompany();
        });
    }
    // search employee by name
    public function scopeSearchByName($query, $name) : mixed
    {
        return $query->where('name', 'like', '%' . $name . '%');
    }
    // if the salaries of the employee
    public function salaries() : HasMany
    {
        return $this->hasMany(Salary::class);
    }
    //  if the payments of the employee
    public function payments() : HasMany
    {
        return $this->hasMany(Payment::class);
    }
        // if the contracts of the employee
    public function contracts() : HasMany
    {
        return $this->hasMany(Contract::class);
    }

        //  if The contract is active on given date range
    public function getActiveContract($start_date= null, $end_date= null) : contract|null
    {
       $start_date = $start_date ?? now();
       $end_date = $end_date ?? now();
         return $this->contracts()
              ->where('start_date', '<=', $start_date)
              ->where('end_date', '>=', $end_date)
              ->first();

    }

    // Get shift assignments for this employee
    public function shiftAssignments(): HasMany
    {
        return $this->hasMany(ShiftAssignment::class);
    }

    // Get leave requests for this employee
    public function leaveRequests(): HasMany
    {
        return $this->hasMany(LeaveRequest::class);
    }

    // Get leave balances for this employee
    public function leaveBalances(): HasMany
    {
        return $this->hasMany(LeaveBalance::class);
    }

    // Get check-in/check-out records for this employee
    public function checkInOuts(): HasMany
    {
        return $this->hasMany(CheckInOut::class);
    }

    // Get today's check-in/check-out record
    public function todayCheckInOut()
    {
        return $this->checkInOuts()->today()->first();
    }
}
