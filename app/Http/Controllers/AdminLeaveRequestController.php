<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminLeaveRequestController extends Controller
{
    public function index()
    {
        $leaveRequests = \App\Models\LeaveRequest::with(['user', 'leaveType'])->latest()->get();
        return view('admin.leave_requests.index', compact('leaveRequests'));
    }

    public function create()
    {
        $users = \App\Models\User::where('role', 'user')->get();
        $leaveTypes = \App\Models\LeaveType::all();
        return view('admin.leave_requests.create', compact('users', 'leaveTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'status' => 'required|in:pending,approved,rejected',
        ]);

        \App\Models\LeaveRequest::create($request->all());

        return redirect()->route('admin.leave-requests.index')->with('success', 'Leave request created successfully.');
    }

    public function edit(\App\Models\LeaveRequest $leaveRequest)
    {
        $users = \App\Models\User::where('role', 'user')->get();
        $leaveTypes = \App\Models\LeaveType::all();
        return view('admin.leave_requests.edit', compact('leaveRequest', 'users', 'leaveTypes'));
    }

    public function update(Request $request, \App\Models\LeaveRequest $leaveRequest)
    {
        $request->validate([
            'leave_type_id' => 'exists:leave_types,id',
            'start_date' => 'date',
            'end_date' => 'date|after_or_equal:start_date',
            'reason' => 'string',
            'status' => 'in:pending,approved,rejected',
        ]);

        $leaveRequest->update($request->all());

        return redirect()->route('admin.leave-requests.index')->with('success', 'Leave request updated successfully.');
    }

    public function destroy(\App\Models\LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->proof_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($leaveRequest->proof_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($leaveRequest->proof_path);
        }
        $leaveRequest->delete();
        return redirect()->route('admin.leave-requests.index')->with('success', 'Leave request deleted successfully.');
    }
}
