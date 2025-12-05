<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Leave Request') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('user.leave-requests.update', $leaveRequest->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PATCH')
                        <div class="mb-4">
                            <label for="leave_type_id" class="block text-gray-700 text-sm font-bold mb-2">Leave Type:</label>
                            <select name="leave_type_id" id="leave_type_id" class="shadow border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                                @foreach($leaveTypes as $type)
                                    <option value="{{ $type->id }}" {{ $leaveRequest->leave_type_id == $type->id ? 'selected' : '' }}>{{ $type->name }} ({{ $type->days_allowance }} days)</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-4">
                            <label for="start_date" class="block text-gray-700 text-sm font-bold mb-2">Start Date:</label>
                            <input type="date" name="start_date" id="start_date" value="{{ $leaveRequest->start_date }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                        <div class="mb-4">
                            <label for="end_date" class="block text-gray-700 text-sm font-bold mb-2">End Date:</label>
                            <input type="date" name="end_date" id="end_date" value="{{ $leaveRequest->end_date }}" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>
                        </div>
                        <div class="mb-4">
                            <label for="reason" class="block text-gray-700 text-sm font-bold mb-2">Reason:</label>
                            <textarea name="reason" id="reason" rows="3" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" required>{{ $leaveRequest->reason }}</textarea>
                        </div>
                        <div class="mb-4">
                            <label for="proof" class="block text-gray-700 text-sm font-bold mb-2">Proof (Optional):</label>
                            @if($leaveRequest->proof_path)
                                <div class="mb-2">
                                    <a href="{{ asset('storage/' . $leaveRequest->proof_path) }}" target="_blank" class="text-blue-500 hover:underline">View Current Proof</a>
                                </div>
                            @endif
                            <input type="file" name="proof" id="proof" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
                        </div>
                        <div class="flex items-center justify-between">
                            <button type="submit" class="bg-brand-dark hover:bg-blue-800 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">
                                Update Request
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
