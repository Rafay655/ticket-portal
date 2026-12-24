<?php

namespace App\Services;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class EmployeeUserSync
{
    // Identity keys, roles and authentication credentials are managed separately.
    private const SHARED_FIELDS = [
        'name', 'email', 'secondary_email', 'mobile', 'department_id',
        'designation_id', 'grade', 'region_ids', 'sub_region_id', 'image',
        'gender', 'dob', 'status',
    ];

    public function saveUser(User $user, array $fields): void
    {
        DB::transaction(function () use ($user, $fields) {
            $user->save();
            $employee = Employee::where('user_id', $user->id)->first();
            if ($employee) {
                $this->mirror($user, $employee, $fields);
            }
        });
    }

    public function saveEmployee(Employee $employee, array $fields): void
    {
        DB::transaction(function () use ($employee, $fields) {
            $employee->save();
            $user = User::find($employee->user_id);
            if ($user) {
                $this->mirror($employee, $user, $fields);
            }
        });
    }

    private function mirror($source, $target, array $fields): void
    {
        $columns = array_intersect(
            self::SHARED_FIELDS,
            $fields,
            Schema::getColumnListing($source->getTable()),
            Schema::getColumnListing($target->getTable())
        );
        foreach ($columns as $column) {
            $target->setAttribute($column, $source->getAttribute($column));
        }
        if ($columns) {
            $target->save();
        }
    }
}
