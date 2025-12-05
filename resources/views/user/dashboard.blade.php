<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('User Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
                        <div class="bg-blue-100 p-4 rounded shadow">
                            <h3 class="text-lg font-bold text-blue-800">Total Requests</h3>
                            <p class="text-2xl font-bold">{{ $totalRequests }}</p>
                        </div>
                        <div class="bg-green-100 p-4 rounded shadow">
                            <h3 class="text-lg font-bold text-green-800">Approved</h3>
                            <p class="text-2xl font-bold">{{ $approvedRequests }}</p>
                        </div>
                        <div class="bg-yellow-100 p-4 rounded shadow">
                            <h3 class="text-lg font-bold text-yellow-800">Pending</h3>
                            <p class="text-2xl font-bold">{{ $pendingRequests }}</p>
                        </div>
                    </div>

                    <div class="flex space-x-4">
                        <a href="{{ route('user.leave-requests.create') }}" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700" style="background-color: #16a34a; color: white;">Ajukan Cuti</a>
                        <a href="{{ route('user.leave-requests.index') }}" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600" style="background-color: #3b82f6; color: white;">Riwayat Saya</a>
                        @if(Auth::user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="bg-gray-800 text-white px-4 py-2 rounded hover:bg-gray-700">Go to Admin Dashboard</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
