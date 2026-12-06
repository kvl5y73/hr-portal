<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $requests = LeaveRequest::with([
            'user',
            'reviewer',
        ])
            ->latest()
            ->get();

        $pendingCount = LeaveRequest::where('status', 'pending')->count();

        $approvedCount = LeaveRequest::where('status', 'approved')->count();

        $rejectedCount = LeaveRequest::where('status', 'rejected')->count();

        $employeeCount = User::where('role', 'employee')->count();

        return view('hr.dashboard', compact(
            'requests',
            'pendingCount',
            'approvedCount',
            'rejectedCount',
            'employeeCount'
        ));
    }
}