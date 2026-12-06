<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    // Show the logged-in employee's requests
    public function index()
    {
        $requests = auth()
            ->user()
            ->leaveRequests()
            ->latest()
            ->get();

        return view('leave.index', compact('requests'));
    }


    // Show the request form
    public function create()
    {
        return view('leave.create');
    }


    // Save a new request
    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => [
                'required',
                'in:holiday,day_off',
            ],

            'start_date' => [
                'required',
                'date',
            ],

            'end_date' => [
                'required',
                'date',
                'after_or_equal:start_date',
            ],

            'reason' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        auth()
            ->user()
            ->leaveRequests()
            ->create($validated);

        return redirect()
            ->route('leave.index')
            ->with(
                'success',
                'Your request has been sent to HR.'
            );
    }
    
}