<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Employee;
use App\Models\EmployeeUpdateRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AdminEmployeeController extends Controller
{
    public function index()
    {
        $employees = Employee::with('user')->get();
        return view('admin.dashboard', compact('employees'));
    }

    public function create()
    {
        return view('admin.create');
    }

    

// public function store(Request $request)
// {
//     $validated = $request->validate([
//         'name' => 'required|regex:/^[A-Za-z ]+$/|max:255',
//         'email' => 'required|email|unique:users,email',
//         'password' => 'required|string|min:6',
//         'dob' => 'required|date|before:today',
//         'gender' => 'required|in:male,female,other',
//         'address' => 'required|string|max:255',
//         'phone' => 'required|digits_between:10,15',
//         'occupation' => 'nullable|regex:/^[A-Za-z ]+$/|max:100',
//         'department' => 'nullable|regex:/^[A-Za-z ]+$/|max:100',
//         'salary' => 'required|numeric|min:0',
//         'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
//     ], [
//         'name.required' => 'Name is required.',
//         'name.regex' => 'Name must contain only alphabets.',
        
//         'email.required' => 'Email is required.',
//         'email.email' => 'Enter a valid email address.',
//         'email.unique' => 'This email already exists.',

//         'password.required' => 'Password is required.',
//         'password.min' => 'Password must be at least 6 characters.',

//         'dob.required' => 'Date of birth is required.',
//         'dob.date' => 'Enter a valid date.',
//         'dob.before' => 'Date of birth must be before today.',

//         'gender.required' => 'Gender is required.',
//         'gender.in' => 'Select male, female or other.',

//         'address.required' => 'Address is required.',

//         'phone.required' => 'Phone number is required.',
//         'phone.digits_between' => 'Phone number must be 10 to 15 digits.',

//         'salary.required' => 'Salary is required.',
//         'salary.numeric' => 'Salary must be a number.',
//         'salary.min' => 'Salary cannot be negative.',

//         'resume.mimes' => 'Resume must be PDF, DOC, or DOCX.',
//         'resume.max' => 'Resume file size must be below 2MB.'
//     ]);



//         DB::transaction(function () use ($validated, $request) {
//             $user = User::create([
//                 'name' => $validated['name'],
//                 'email' => $validated['email'],
//                 'password' => Hash::make($validated['password']),
//                 'role' => 'employee',
//             ]);

//             $resumePath = null;
//             if ($request->hasFile('resume')) {
//                 $resumePath = $request->file('resume')->store('resumes');
//             }

//             Employee::create([
//                 'user_id' => $user->id,
//                 'dob' => $validated['dob'],
//                 'gender' => $validated['gender'],
//                 'address' => $validated['address'],
//                 'phone' => $validated['phone'],
//                 'occupation' => $validated['occupation'],
//                 'department' => $validated['department'],
//                 'salary' => $validated['salary'],
//                 'resume_path' => $resumePath,
//             ]);
//         });

//         return redirect()->route('admin.dashboard')->with('success', 'Employee registered successfully.');
//     }

public function store(Request $request)
{
    // Validate input
    $validated = $request->validate([
        'name' => ['required','string','max:255','regex:/^[\pL\s]+$/u'],
        'email' => 'required|email|unique:users,email',
        'password' => 'required|string|min:6',
        'dob' => 'required|date|before:today',
        'gender' => 'required|in:male,female,other',
        'address' => 'required|string|max:255',
        'phone' => 'required|digits_between:10,15',
        'occupation' => ['nullable','string','max:100','regex:/^[\pL\s]+$/u'],
        'department' => ['nullable','string','max:100','regex:/^[\pL\s]+$/u'],
        'salary' => 'required|numeric|min:0',
        'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
    ]);

    try {
        DB::transaction(function () use ($validated, $request) {

            // Create user
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => 'employee',
            ]);

            // Handle resume file
            $resumePath = null;
            if ($request->hasFile('resume')) {
                $resumePath = $request->file('resume')->store('resumes');
            }

            // Create employee
            Employee::create([
                'user_id' => $user->id,
                'dob' => $validated['dob'],
                'gender' => $validated['gender'],
                'address' => $validated['address'],
                'phone' => $validated['phone'],
                'occupation' => $validated['occupation'],
                'department' => $validated['department'],
                'salary' => $validated['salary'],
                'resume_path' => $resumePath,
            ]);
        });
        logActivity("Admin created a new employee");

        return redirect()->route('admin.dashboard')->with('success', 'Employee registered successfully.');

    } catch (\Exception $e) {
        // Catch any DB or file storage errors
        return back()->withInput()->withErrors(['error' => 'Registration failed: '.$e->getMessage()]);
    }
}

    public function edit(Employee $employee)
    {
        return view('admin.edit', compact('employee'));
    }

    public function update(Request $request, Employee $employee)
    {
        // Admin can update everything
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $employee->user_id,
            'dob' => 'required|date|before:today',
            'gender' => 'required|in:male,female,other',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'occupation' => 'nullable|string|max:100',
            'department' => 'nullable|string|max:100',
            'salary' => 'required|numeric|min:0',
        ], [
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be valid.',
            'email.unique' => 'Email already exists.',
            'dob.required' => 'Date of birth is required.',
            'dob.date' => 'Date of birth must be a valid date.',
            'dob.before' => 'Date of birth must be before today.',
            'gender.required' => 'Gender is required.',
            'gender.in' => 'Gender must be male, female, or other.',
            'address.required' => 'Address is required.',
            'phone.required' => 'Phone number is required.',
            'salary.required' => 'Salary is required.',
            'salary.numeric' => 'Salary must be a number.',
            'salary.min' => 'Salary must be at least 0.',
        ]);

        $employee->user->update([
            'name' => $validated['name'],
            'email' => $validated['email'],
        ]);

        $employee->update($request->except(['name', 'email', 'password'])); // Update other fields

        logActivity("Admin updated employee: " . $employee->user->email);

        return redirect()->route('admin.dashboard')->with('success', 'Employee details updated.');
    }

    public function destroy(Employee $employee)
    {
        logActivity("Admin deleted employee: " . $employee->user->email);
        $employee->user->delete(); // Cascades to employee
        return redirect()->route('admin.dashboard')->with('success', 'Employee deleted.');
    }

    // Approval Workflow
    public function pendingUpdates()
    {
        $updates = EmployeeUpdateRequest::with('employee.user')->where('status', 'pending')->get();
        return view('admin.updates', compact('updates'));
    }

    public function approveUpdate(EmployeeUpdateRequest $updateRequest)
    {
        $employee = $updateRequest->employee;
        $employee->update($updateRequest->requested_changes);
        $updateRequest->update(['status' => 'approved']);
        return back()->with('success', 'Update approved and applied.');
    }

    public function rejectUpdate(EmployeeUpdateRequest $updateRequest)
    {
        $updateRequest->update(['status' => 'rejected']);
        return back()->with('success', 'Update rejected.');
    }
}
