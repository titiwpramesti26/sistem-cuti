<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
                        <div class="bg-blue-100 p-4 rounded shadow">
                            <h3 class="text-lg font-bold text-blue-800">Total Requests</h3>
                            <p class="text-2xl font-bold">{{ $totalRequests }}</p>
                        </div>
                        <div class="bg-yellow-100 p-4 rounded shadow">
                            <h3 class="text-lg font-bold text-yellow-800">Pending</h3>
                            <p class="text-2xl font-bold">{{ $pendingRequests }}</p>
                        </div>
                        <div class="bg-green-100 p-4 rounded shadow">
                            <h3 class="text-lg font-bold text-green-800">Approved</h3>
                            <p class="text-2xl font-bold">{{ $approvedRequests }}</p>
                        </div>
                        <div class="bg-red-100 p-4 rounded shadow">
                            <h3 class="text-lg font-bold text-red-800">Rejected</h3>
                            <p class="text-2xl font-bold">{{ $rejectedRequests }}</p>
                        </div>
                    </div>
                    
                    <div class="flex space-x-4">
                        <a href="{{ route('admin.leave-types.index') }}" class="bg-brand-dark text-white px-4 py-2 rounded hover:bg-blue-800">Manage Leave Types</a>
                        <a href="{{ route('admin.leave-requests.index') }}" class="bg-brand-light text-white px-4 py-2 rounded hover:bg-blue-500">Manage Requests</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
