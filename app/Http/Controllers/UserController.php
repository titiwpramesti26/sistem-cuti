<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $userId = \Illuminate\Support\Facades\Auth::id();
        $totalRequests = \App\Models\LeaveRequest::where('user_id', $userId)->count();
        $approvedRequests = \App\Models\LeaveRequest::where('user_id', $userId)->where('status', 'approved')->count();
        $pendingRequests = \App\Models\LeaveRequest::where('user_id', $userId)->where('status', 'pending')->count();

        return view('user.dashboard', compact('totalRequests', 'approvedRequests', 'pendingRequests'));
    }
}
