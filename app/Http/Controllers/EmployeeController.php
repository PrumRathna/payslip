<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Employees retrieved successfully.',
            'data' => Employee::query()->orderBy('empid')->get(),
        ]);
    }

    public function show(int $id): JsonResponse
    {
        return response()->json([
            'success' => true,
            'message' => 'Employee retrieved successfully.',
            'data' => Employee::query()->findOrFail($id),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'employeename' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:25', 'unique:EmployeeTbl,code'],
            'gender' => ['required', 'string', 'max:25'],
            'positionid' => ['required', 'integer', 'exists:PositionTbl,positionid'],
        ]);

        $employee = Employee::query()->create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Employee created successfully.',
            'data' => $employee,
        ], 201);
    }

    public function update(Request $request, int $id): JsonResponse
    {
        $employee = Employee::query()->findOrFail($id);
        $validated = $request->validate([
            'employeename' => ['required', 'string', 'max:255'],
            'code' => [
                'required',
                'string',
                'max:25',
                Rule::unique('EmployeeTbl', 'code')->ignore($employee->empid, 'empid'),
            ],
            'gender' => ['required', 'string', 'max:25'],
            'positionid' => ['required', 'integer', 'exists:PositionTbl,positionid'],
        ]);

        $employee->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Employee updated successfully.',
            'data' => $employee,
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        Employee::query()->findOrFail($id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Employee deleted successfully.',
            'data' => null,
        ]);
    }
}
