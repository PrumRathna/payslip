<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('SalaryTbl', function (Blueprint $table) {
            $table->dropForeign(['empid']);
        });

        Schema::table('SalaryTbl', function (Blueprint $table) {
            $table->dropUnique(['empid', 'pay_period']);
            $table->renameColumn('salary_amount', 'basic_salary');
            $table->renameColumn('allowances', 'allowance');
            $table->boolean('status')->default(true);
            $table->dateTime('create_at')->nullable();
        });

        DB::table('SalaryTbl')->whereNull('create_at')->update(['create_at' => now()]);

        Schema::table('SalaryTbl', function (Blueprint $table) {
            $table->dropColumn('pay_period');
            $table->foreign('empid')->references('empid')->on('EmployeeTbl')->restrictOnDelete();
        });

        Schema::table('DeductionTbl', function (Blueprint $table) {
            $table->unsignedInteger('empid')->nullable();
            $table->double('tax')->default(0);
            $table->double('other_deduction')->default(0);
            $table->string('type')->nullable();
            $table->dateTime('create_at')->nullable();
        });

        DB::statement(
            "UPDATE DeductionTbl AS d
            INNER JOIN SalaryTbl AS s ON d.salaryid = s.salaryid
            SET d.empid = s.empid,
                d.tax = CASE WHEN d.deduction_name = 'Income tax' THEN d.deduction_amount ELSE 0 END,
                d.other_deduction = CASE WHEN d.deduction_name = 'Income tax' THEN 0 ELSE d.deduction_amount END,
                d.type = d.deduction_name,
                d.create_at = NOW()"
        );

        Schema::table('DeductionTbl', function (Blueprint $table) {
            $table->dropForeign(['salaryid']);
            $table->dropUnique(['salaryid', 'deduction_name']);
            $table->dropColumn(['salaryid', 'deduction_name', 'deduction_amount']);
            $table->foreign('empid')->references('empid')->on('EmployeeTbl')->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('DeductionTbl', function (Blueprint $table) {
            $table->dropForeign(['empid']);
            $table->unsignedInteger('salaryid')->nullable();
            $table->string('deduction_name')->nullable();
            $table->decimal('deduction_amount', 10, 2)->default(0);
        });

        DB::statement(
            "UPDATE DeductionTbl AS d
            INNER JOIN SalaryTbl AS s ON d.empid = s.empid
            SET d.salaryid = s.salaryid,
                d.deduction_name = d.type,
                d.deduction_amount = d.tax + d.other_deduction"
        );

        Schema::table('DeductionTbl', function (Blueprint $table) {
            $table->foreign('salaryid')->references('salaryid')->on('SalaryTbl')->cascadeOnDelete();
            $table->unique(['salaryid', 'deduction_name']);
            $table->dropColumn(['empid', 'tax', 'other_deduction', 'type', 'create_at']);
        });

        Schema::table('SalaryTbl', function (Blueprint $table) {
            $table->date('pay_period')->nullable();
            $table->renameColumn('basic_salary', 'salary_amount');
            $table->renameColumn('allowance', 'allowances');
            $table->dropColumn(['status', 'create_at']);
        });

        DB::table('SalaryTbl')->whereNull('pay_period')->update(['pay_period' => now()->toDateString()]);

        Schema::table('SalaryTbl', function (Blueprint $table) {
            $table->unique(['empid', 'pay_period']);
        });
    }
};
