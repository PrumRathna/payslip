<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PayrollSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            DB::table('DepartmentTbl')->upsert([
                ['depid' => 1, 'department_name' => 'IT'],
                ['depid' => 2, 'department_name' => 'Account'],
                ['depid' => 3, 'department_name' => 'HR'],
                ['depid' => 4, 'department_name' => 'Sales'],
                ['depid' => 5, 'department_name' => 'Operations'],
            ], ['depid'], ['department_name']);

            DB::table('PositionTbl')->upsert([
                ['positionid' => 1, 'position_name' => 'IT Support', 'depid' => 1],
                ['positionid' => 2, 'position_name' => 'Web Developer', 'depid' => 1],
                ['positionid' => 3, 'position_name' => 'Accounting Payable', 'depid' => 2],
                ['positionid' => 4, 'position_name' => 'Tax Officer', 'depid' => 2],
                ['positionid' => 5, 'position_name' => 'HR Assistant', 'depid' => 3],
            ], ['positionid'], ['position_name', 'depid']);

            DB::table('EmployeeTbl')->upsert([
                ['empid' => 1, 'employeename' => 'Nita', 'code' => '001', 'gender' => 'F', 'positionid' => 2],
                ['empid' => 2, 'employeename' => 'Dara', 'code' => '002', 'gender' => 'M', 'positionid' => 1],
                ['empid' => 3, 'employeename' => 'Sovan', 'code' => '003', 'gender' => 'M', 'positionid' => 1],
                ['empid' => 4, 'employeename' => 'Nara', 'code' => '004', 'gender' => 'F', 'positionid' => 3],
                ['empid' => 5, 'employeename' => 'Lina', 'code' => '005', 'gender' => 'F', 'positionid' => 2],
            ], ['empid'], ['employeename', 'code', 'gender', 'positionid']);

            DB::table('SalaryTbl')->upsert([
                ['salaryid' => 1, 'empid' => 1, 'basic_salary' => 4800.00, 'allowance' => 300.00, 'status' => true, 'create_at' => now()],
                ['salaryid' => 2, 'empid' => 2, 'basic_salary' => 3700.00, 'allowance' => 100.00, 'status' => true, 'create_at' => now()],
                ['salaryid' => 3, 'empid' => 3, 'basic_salary' => 3900.00, 'allowance' => 150.00, 'status' => true, 'create_at' => now()],
                ['salaryid' => 4, 'empid' => 4, 'basic_salary' => 4300.00, 'allowance' => 200.00, 'status' => true, 'create_at' => now()],
                ['salaryid' => 5, 'empid' => 5, 'basic_salary' => 5000.00, 'allowance' => 250.00, 'status' => true, 'create_at' => now()],
            ], ['salaryid'], ['empid', 'basic_salary', 'allowance', 'status', 'create_at']);

            DB::table('DeductionTbl')->upsert([
                ['deductionid' => 1, 'empid' => 1, 'tax' => 480.00, 'other_deduction' => 0, 'type' => 'Income tax', 'create_at' => now()],
                ['deductionid' => 2, 'empid' => 2, 'tax' => 0, 'other_deduction' => 185.00, 'type' => 'Pension', 'create_at' => now()],
                ['deductionid' => 3, 'empid' => 3, 'tax' => 0, 'other_deduction' => 78.00, 'type' => 'Health insurance', 'create_at' => now()],
                ['deductionid' => 4, 'empid' => 4, 'tax' => 430.00, 'other_deduction' => 0, 'type' => 'Income tax', 'create_at' => now()],
                ['deductionid' => 5, 'empid' => 5, 'tax' => 0, 'other_deduction' => 250.00, 'type' => 'Pension', 'create_at' => now()],
            ], ['deductionid'], ['empid', 'tax', 'other_deduction', 'type', 'create_at']);
        });
    }
}
