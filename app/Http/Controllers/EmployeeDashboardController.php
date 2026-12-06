<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class EmployeeDashboardController extends Controller
{
    public function index(): View|RedirectResponse
    {
        if (auth()->user()->role === 'hr') {
            return redirect()->route('hr.dashboard');
        }

        $requests = auth()
            ->user()
            ->leaveRequests()
            ->latest()
            ->get();

        $pendingCount = auth()
            ->user()
            ->leaveRequests()
            ->where('status', 'pending')
            ->count();

        $approvedCount = auth()
            ->user()
            ->leaveRequests()
            ->where('status', 'approved')
            ->count();

        $rejectedCount = auth()
            ->user()
            ->leaveRequests()
            ->where('status', 'rejected')
            ->count();

        return view('dashboard', compact(
            'requests',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }
}
