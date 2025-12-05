<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $totalRequests = \App\Models\LeaveRequest::count();
        $pendingRequests = \App\Models\LeaveRequest::where('status', 'pending')->count();
        $approvedRequests = \App\Models\LeaveRequest::where('status', 'approved')->count();
        $rejectedRequests = \App\Models\LeaveRequest::where('status', 'rejected')->count();

        return view('admin.dashboard', compact('totalRequests', 'pendingRequests', 'approvedRequests', 'rejectedRequests'));
    }
}
