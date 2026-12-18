<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class EmployeeApiTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('PositionTbl', function (Blueprint $table): void {
            $table->increments('positionid');
            $table->string('position_name');
            $table->unsignedInteger('depid');
        });

        Schema::create('EmployeeTbl', function (Blueprint $table): void {
            $table->increments('empid');
            $table->string('employeename');
            $table->string('code', 25)->unique();
            $table->string('gender', 25);
            $table->unsignedInteger('positionid');
        });

        DB::table('PositionTbl')->insert([
            'positionid' => 1,
            'position_name' => 'Developer',
            'depid' => 1,
        ]);
    }

    public function test_employee_endpoints_support_crud(): void
    {
        $this->authenticate();

        $employeeData = [
            'employeename' => 'Ada Lovelace',
            'code' => 'EMP-001',
            'gender' => 'F',
            'positionid' => 1,
        ];

        $this->getJson('/api/employees')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Employees retrieved successfully.')
            ->assertJsonPath('data', []);

        $this->postJson('/api/employees', $employeeData)
            ->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Employee created successfully.')
            ->assertJsonPath('data.empid', 1)
            ->assertJsonPath('data.employeename', 'Ada Lovelace');

        $this->getJson('/api/employees/1')
            ->assertOk()
            ->assertJsonPath('message', 'Employee retrieved successfully.')
            ->assertJsonPath('data.code', 'EMP-001');

        $updatedData = array_merge($employeeData, ['employeename' => 'Ada Byron']);
        $this->putJson('/api/employees/1', $updatedData)
            ->assertOk()
            ->assertJsonPath('message', 'Employee updated successfully.')
            ->assertJsonPath('data.employeename', 'Ada Byron');

        $this->getJson('/api/employees')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.empid', 1);

        $this->deleteJson('/api/employees/1')
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('message', 'Employee deleted successfully.')
            ->assertJsonPath('data', null);
        $this->getJson('/api/employees/1')->assertNotFound();
    }

    public function test_employee_creation_validates_required_and_related_fields(): void
    {
        $this->authenticate();

        $this->postJson('/api/employees', [
            'employeename' => '',
            'code' => 'EMP-001',
            'gender' => 'F',
            'positionid' => 999,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['employeename', 'positionid']);
    }

    public function test_employee_endpoints_require_authentication(): void
    {
        $this->getJson('/api/employees')->assertUnauthorized();
    }

    private function authenticate(): void
    {
        Sanctum::actingAs(new User);
    }
}
