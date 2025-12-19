@extends('layouts.app')

@section('content')
@if(isset($employee) && $employee)
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
        <div class="bg-gradient-to-r from-blue-600 to-indigo-600 px-8 py-8 text-white">
            <h1 class="text-3xl font-bold">{{ $employee->user->name }}</h1>
            <p class="opacity-90 mt-2">{{ $employee->occupation ?? 'Employee' }} • {{ $employee->department ?? 'General' }}</p>
        </div>
        <div class="p-8">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-xl font-bold text-gray-800">Personal Information</h2>
                <a href="{{ route('employee.edit') }}" class="px-4 py-2 bg-indigo-50 text-indigo-700 rounded-lg font-medium hover:bg-indigo-100 transition-colors">
                    Request Changes
                </a>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-y-6 gap-x-12">
                <div>
                    <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Email</span>
                    <span class="text-gray-900 text-lg">{{ $employee->user->email }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Phone</span>
                    <span class="text-gray-900 text-lg">{{ $employee->phone ?? 'Not provided' }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Date of Birth</span>
                    <span class="text-gray-900 text-lg">{{ $employee->dob }}</span>
                </div>
                <div>
                    <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Gender</span>
                    <span class="text-gray-900 text-lg capitalize">{{ $employee->gender }}</span>
                </div>
                <div class="md:col-span-2">
                    <span class="block text-xs font-bold text-gray-500 uppercase tracking-wider">Address</span>
                    <span class="text-gray-900 text-lg">{{ $employee->address ?? 'Not provided' }}</span>
                </div>
            </div>
            @if($employee->updateRequests()->where('status', 'pending')->exists())
            <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                <div class="flex items-center">
                    <svg class="h-5 w-5 text-yellow-500 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span class="text-yellow-800 font-medium">You have pending update requests waiting for admin approval.</span>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@else
    <div class="max-w-2xl mx-auto mt-10 p-6 bg-red-100 text-red-800 rounded-lg shadow">
        <h2 class="text-2xl font-bold mb-2">Employee record not found</h2>
        <p>Please contact your administrator.</p>
    </div>
@endif
@endsection
