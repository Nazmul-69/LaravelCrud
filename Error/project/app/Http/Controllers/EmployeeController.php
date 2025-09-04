<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\EmployeeService;

class EmployeeController extends Controller
{
    protected $employeeService;

    public function __construct(EmployeeService $employeeService)
    {
        $this->employeeService = $employeeService;
    }

    public function index()
    {
        $employees = $this->employeeService->getAll();
        return response()->json(['employees' => $employees]);
    }

    public function show($id)
    {
        $employee = $this->employeeService->getById($id);

        if (!$employee) {
            return response()->json(['message' => 'Employee not found'], 404);
        }

        return response()->json(['employee' => $employee]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_name' => 'required|string',
            'department' => 'required|string',
        ]);

        $employee = $this->employeeService->create($request->only('employee_name', 'department'));

        return response()->json([
            'message' => 'Employee created successfully',
            'employee' => $employee,
        ], 201);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'employee_name' => 'sometimes|required|string',
            'department' => 'sometimes|required|string',
        ]);

        $employee = $this->employeeService->update($id, $request->only('employee_name', 'department'));

        if (!$employee) {
            return response()->json(['message' => 'Employee not found'], 404);
        }

        return response()->json([
            'message' => 'Employee updated successfully',
            'employee' => $employee,
        ]);
    }

    public function destroy($id)
    {
        $deleted = $this->employeeService->delete($id);

        if (!$deleted) {
            return response()->json(['message' => 'Employee not found'], 404);
        }

        return response()->json(['message' => 'Employee deleted successfully']);
    }
}
