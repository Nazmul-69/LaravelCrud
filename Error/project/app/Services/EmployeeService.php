<?php

namespace App\Services;

use App\Models\Employee;

class EmployeeService
{
    // Create new employee
    public function create(array $data)
    {
        return Employee::create($data);
    }

    // Get all employees
    public function getAll()
    {
        return Employee::all();
    }

    // Get single employee by ID
    public function getById(int $id)
    {
        return Employee::find($id);
    }

    // Update employee by ID
    public function update(int $id, array $data)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            return null;
        }
        $employee->update($data);
        return $employee;
    }

    // Delete employee by ID
    public function delete(int $id)
    {
        $employee = Employee::find($id);
        if (!$employee) {
            return false;
        }
        return $employee->delete();
    }
}
