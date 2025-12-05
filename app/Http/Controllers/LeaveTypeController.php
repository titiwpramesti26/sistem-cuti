<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaveTypeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $leaveTypes = \App\Models\LeaveType::all();
        return view('admin.leave_types.index', compact('leaveTypes'));
    }

    public function create()
    {
        return view('admin.leave_types.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'days_allowance' => 'required|integer|min:1',
        ]);

        \App\Models\LeaveType::create($request->all());

        return redirect()->route('admin.leave-types.index')->with('success', 'Leave Type created successfully.');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(\App\Models\LeaveType $leaveType)
    {
        return view('admin.leave_types.edit', compact('leaveType'));
    }

    public function update(Request $request, \App\Models\LeaveType $leaveType)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'days_allowance' => 'required|integer|min:1',
        ]);

        $leaveType->update($request->all());

        return redirect()->route('admin.leave-types.index')->with('success', 'Leave Type updated successfully.');
    }

    public function destroy(\App\Models\LeaveType $leaveType)
    {
        $leaveType->delete();
        return redirect()->route('admin.leave-types.index')->with('success', 'Leave Type deleted successfully.');
    }
}
