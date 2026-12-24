<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use App\Services\EmployeeUserSync;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class EmployeeUserSyncTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.url' => null,
            'database.connections.sqlite.database' => ':memory:',
        ]);
        foreach (['users', 'employees'] as $table) {
            Schema::create($table, function (Blueprint $blueprint) use ($table) {
                $blueprint->id();
                if ($table === 'employees') {
                    $blueprint->unsignedBigInteger('user_id');
                }
                $blueprint->string('name')->nullable();
                $blueprint->string('mobile')->nullable();
                $blueprint->string('email')->nullable();
                $blueprint->text('region_ids')->nullable();
                $blueprint->timestamps();
            });
        }
    }

    public function test_changes_sync_in_both_directions_without_overwriting_other_fields(): void
    {
        $user = User::create(['name' => 'Test', 'email' => 'user@example.com', 'mobile' => '0300']);
        $employee = Employee::create(['user_id' => $user->id, 'name' => 'Test', 'email' => 'employee@example.com', 'mobile' => '0300']);
        $sync = app(EmployeeUserSync::class);

        $user->mobile = '0311';
        $sync->saveUser($user, ['mobile']);
        $this->assertSame('0311', $employee->fresh()->mobile);
        $this->assertSame('employee@example.com', $employee->fresh()->email);

        $employee->refresh()->mobile = null;
        $employee->region_ids = [2, 3];
        $sync->saveEmployee($employee, ['mobile', 'region_ids']);
        $this->assertNull($user->fresh()->mobile);
        $this->assertSame([2, 3], $user->fresh()->region_ids);
        $this->assertSame('user@example.com', $user->fresh()->email);
    }

    public function test_user_without_employee_can_still_be_updated(): void
    {
        $user = User::create(['name' => 'Admin']);
        $user->mobile = '0300';
        app(EmployeeUserSync::class)->saveUser($user, ['mobile']);
        $this->assertSame('0300', $user->fresh()->mobile);
    }
}
