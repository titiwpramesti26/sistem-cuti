<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Leave Request Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="mb-4">
                        <h3 class="text-lg font-bold">Leave Type</h3>
                        <p>{{ $leaveRequest->leaveType->name }}</p>
                    </div>
                    <div class="mb-4">
                        <h3 class="text-lg font-bold">Dates</h3>
                        <p>{{ $leaveRequest->start_date }} to {{ $leaveRequest->end_date }}</p>
                    </div>
                    <div class="mb-4">
                        <h3 class="text-lg font-bold">Reason</h3>
                        <p>{{ $leaveRequest->reason }}</p>
                    </div>
                    <div class="mb-4">
                        <h3 class="text-lg font-bold">Status</h3>
                        <p class="capitalize">{{ $leaveRequest->status }}</p>
                    </div>
                    @if($leaveRequest->proof_path)
                        <div class="mb-4">
                            <h3 class="text-lg font-bold">Proof</h3>
                            <a href="{{ asset('storage/' . $leaveRequest->proof_path) }}" target="_blank" class="text-blue-500 hover:underline">View Proof</a>
                        </div>
                    @endif
                    
                    <div class="mt-6">
                        <a href="{{ route('user.leave-requests.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Back to List
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
