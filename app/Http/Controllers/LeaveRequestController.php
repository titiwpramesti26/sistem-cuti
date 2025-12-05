<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leaveRequests = \App\Models\LeaveRequest::where('user_id', \Illuminate\Support\Facades\Auth::id())->latest()->get();
        return view('user.leave_requests.index', compact('leaveRequests'));
    }

    public function create()
    {
        $leaveTypes = \App\Models\LeaveType::all();
        return view('user.leave_requests.create', compact('leaveTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('proof')) {
            $path = $request->file('proof')->store('proofs', 'public');
        }

        \App\Models\LeaveRequest::create([
            'user_id' => \Illuminate\Support\Facades\Auth::id(),
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'proof_path' => $path,
            'status' => 'pending',
        ]);

        return redirect()->route('user.leave-requests.index')->with('success', 'Leave request submitted successfully.');
    }

    public function show(\App\Models\LeaveRequest $leaveRequest)
    {
        // Check ownership
        if ($leaveRequest->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }
        return view('user.leave_requests.show', compact('leaveRequest'));
    }

    public function edit(\App\Models\LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        if ($leaveRequest->status !== 'pending') {
            return redirect()->route('user.leave-requests.index')->with('error', 'Cannot edit a request that is not pending.');
        }

        $leaveTypes = \App\Models\LeaveType::all();
        return view('user.leave_requests.edit', compact('leaveRequest', 'leaveTypes'));
    }

    public function update(Request $request, \App\Models\LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        if ($leaveRequest->status !== 'pending') {
            return redirect()->route('user.leave-requests.index')->with('error', 'Cannot update a request that is not pending.');
        }

        $request->validate([
            'leave_type_id' => 'required|exists:leave_types,id',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string',
            'proof' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $path = $leaveRequest->proof_path;
        if ($request->hasFile('proof')) {
            // Delete old proof if exists
            if ($path && \Illuminate\Support\Facades\Storage::disk('public')->exists($path)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($path);
            }
            $path = $request->file('proof')->store('proofs', 'public');
        }

        $leaveRequest->update([
            'leave_type_id' => $request->leave_type_id,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'reason' => $request->reason,
            'proof_path' => $path,
        ]);

        return redirect()->route('user.leave-requests.index')->with('success', 'Leave request updated successfully.');
    }

    public function destroy(\App\Models\LeaveRequest $leaveRequest)
    {
        if ($leaveRequest->user_id !== \Illuminate\Support\Facades\Auth::id()) {
            abort(403);
        }

        if ($leaveRequest->status !== 'pending') {
            return redirect()->route('user.leave-requests.index')->with('error', 'Cannot delete a request that is not pending.');
        }

        if ($leaveRequest->proof_path && \Illuminate\Support\Facades\Storage::disk('public')->exists($leaveRequest->proof_path)) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($leaveRequest->proof_path);
        }

        $leaveRequest->delete();

        return redirect()->route('user.leave-requests.index')->with('success', 'Leave request deleted successfully.');
    }
}
