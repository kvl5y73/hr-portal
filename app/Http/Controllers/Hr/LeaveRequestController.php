<?php

namespace App\Http\Controllers\Hr;

use App\Http\Controllers\Controller;
use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function approve(LeaveRequest $leaveRequest): RedirectResponse
    {
        $leaveRequest->update([
            'status' => 'approved',
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        return back()->with(
            'success',
            'Leave request approved.'
        );
    }

    public function reject(
        Request $request,
        LeaveRequest $leaveRequest
    ): RedirectResponse {
        $validated = $request->validate([
            'hr_comment' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $leaveRequest->update([
            'status' => 'rejected',

            'reviewed_by' => auth()->id(),

            'reviewed_at' => now(),

            'hr_comment' => $validated['hr_comment'] ?? null,
        ]);

        return back()->with(
            'success',
            'Leave request rejected.'
        );
    }
}
