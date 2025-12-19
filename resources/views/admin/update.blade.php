@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Pending Update Requests</h1>
        <a href="{{ route('admin.dashboard') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">Back to Dashboard</a>
    </div>

    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border border-gray-100">
        <div class="p-6 bg-white border-b border-gray-200">
            @if($updates->isEmpty())
                <p class="text-gray-500 text-center py-8">No pending updates found.</p>
            @else
                <div class="space-y-6">
                    @foreach($updates as $update)
                    <div class="border rounded-lg p-4 bg-gray-50">
                        <div class="flex justify-between items-start mb-4">
                            <div>
                                <h3 class="font-bold text-lg text-gray-800">{{ $update->employee->user->name }}</h3>
                                <p class="text-sm text-gray-500">Requested on {{ $update->created_at->format('M d, Y') }}</p>
                            </div>
                            <div class="flex space-x-2">
                                <form action="{{ route('admin.approve', $update->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-green-600 text-white rounded hover:bg-green-700 text-sm">Approve</button>
                                </form>
                                <form action="{{ route('admin.reject', $update->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 text-sm">Reject</button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="bg-white p-3 rounded border">
                            <h4 class="text-xs font-bold text-gray-500 uppercase mb-2">Requested Changes</h4>
                            <ul class="text-sm space-y-1">
                                @foreach($update->requested_changes as $key => $value)
                                    <li class="flex">
                                        <span class="font-medium w-32 text-gray-700">{{ ucfirst($key) }}:</span>
                                        <span class="text-gray-900">{{ $value }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
