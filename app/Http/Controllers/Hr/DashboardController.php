<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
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
