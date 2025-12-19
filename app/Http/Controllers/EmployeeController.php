<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\EmployeeUpdateRequest;

class EmployeeController extends Controller
{
    public function show()
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return view('employees.index', ['employee' => null, 'error' => 'Employee record not found.']);
        }
        return view('employees.index', compact('employee'));
    }

    public function edit()
    {
        $employee = Auth::user()->employee;
        if (!$employee) {
            return redirect()->route('employee.dashboard')->with('error', 'Employee record not found.');
        }
        return view('employees.edit', compact('employee'));
    }

    public function update(Request $request)
    {
        $employee = Auth::user()->employee;

        // Employees can only edit personal/basic details
        $validated = $request->validate([
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'dob' => 'required|date|before:today',
        ], [
            'address.required' => 'Address is required.',
            'address.string' => 'Address must be a string.',
            'address.max' => 'Address is too long.',
            'phone.required' => 'Phone number is required.',
            'phone.string' => 'Phone number must be a string.',
            'phone.max' => 'Phone number is too long.',
            'dob.required' => 'Date of birth is required.',
            'dob.date' => 'Date of birth must be a valid date.',
            'dob.before' => 'Date of birth must be before today.',
        ]);

        // Create a request instead of updating directly
        EmployeeUpdateRequest::create([
            'employee_id' => $employee->id,
            'requested_changes' => $validated,
            'status' => 'pending',
        ]);

        return redirect()->route('employee.dashboard')->with('success', 'Update request submitted for approval.');
    }
}
