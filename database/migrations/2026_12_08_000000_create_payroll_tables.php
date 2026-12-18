<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('DepartmentTbl', function (Blueprint $table) {
            $table->increments('depid');
            $table->string('department_name')->unique();
        });

        Schema::create('PositionTbl', function (Blueprint $table) {
            $table->increments('positionid');
            $table->string('position_name');
            $table->unsignedInteger('depid');
            $table->foreign('depid')->references('depid')->on('DepartmentTbl')->restrictOnDelete();
            $table->unique(['depid', 'position_name']);
        });

        Schema::create('EmployeeTbl', function (Blueprint $table) {
            $table->increments('empid');
            $table->string('employeename');
            $table->string('code', 25)->unique();
            $table->string('gender', 25);
            $table->unsignedInteger('positionid');
            $table->foreign('positionid')->references('positionid')->on('PositionTbl')->restrictOnDelete();
        });

        Schema::create('SalaryTbl', function (Blueprint $table) {
            $table->increments('salaryid');
            $table->unsignedInteger('empid');
            $table->date('pay_period');
            $table->decimal('salary_amount', 10, 2);
            $table->decimal('allowances', 10, 2)->default(0);
            $table->foreign('empid')->references('empid')->on('EmployeeTbl')->restrictOnDelete();
            $table->unique(['empid', 'pay_period']);
        });

        Schema::create('DeductionTbl', function (Blueprint $table) {
            $table->increments('deductionid');
            $table->unsignedInteger('salaryid');
            $table->string('deduction_name');
            $table->decimal('deduction_amount', 10, 2);
            $table->foreign('salaryid')->references('salaryid')->on('SalaryTbl')->cascadeOnDelete();
            $table->unique(['salaryid', 'deduction_name']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('DeductionTbl');
        Schema::dropIfExists('SalaryTbl');
        Schema::dropIfExists('EmployeeTbl');
        Schema::dropIfExists('PositionTbl');
        Schema::dropIfExists('DepartmentTbl');
    }
};
