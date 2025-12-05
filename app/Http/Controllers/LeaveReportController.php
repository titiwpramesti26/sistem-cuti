<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaveReportController extends Controller
{
    public function index(Request $request)
    {
        $query = \App\Models\LeaveRequest::with(['user', 'leaveType']);

        if ($request->filled('start_date')) {
            $query->whereDate('start_date', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('end_date', '<=', $request->end_date);
        }

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        $leaveRequests = $query->latest()->get();
        $users = \App\Models\User::where('role', 'user')->get();

        return view('admin.reports.index', compact('leaveRequests', 'users'));
    }
}
