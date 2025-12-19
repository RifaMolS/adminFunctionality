@extends('layouts.app')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="px-8 py-6 border-b border-gray-100 bg-gray-50 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Request Profile Update</h2>
                <p class="text-gray-500 text-sm mt-1">Changes require admin approval.</p>
            </div>
            <a href="{{ route('employee.dashboard') }}" class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">Cancel</a>
        </div>
        
        <form action="{{ route('employee.update') }}" method="POST" class="p-8 space-y-6">
            @csrf
            
            <!-- Only Personal/Basic Details Editable -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                <input type="text" name="phone" value="{{ $employee->phone }}" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm p-2.5 border">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Address</label>
                <textarea name="address" rows="3" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm p-2.5 border">{{ $employee->address }}</textarea>
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Date of Birth</label>
                <input type="date" name="dob" value="{{ $employee->dob }}" class="w-full rounded-lg border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 shadow-sm p-2.5 border">
            </div>

            <div class="bg-blue-50 p-4 rounded-lg text-sm text-blue-700">
                Note: Other details like Name, Email, Occupation, and Salary cannot be edited directly. Please contact admin for those changes.
            </div>

            <div class="flex justify-end pt-4">
                <button type="submit" class="px-6 py-3 bg-indigo-600 text-white font-medium rounded-lg shadow-lg hover:bg-indigo-700 focus:ring-4 focus:ring-indigo-300 transition-all transform hover:-translate-y-0.5">
                    Submit for Approval
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
