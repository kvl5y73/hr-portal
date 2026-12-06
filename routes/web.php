<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\EmployeeDashboardController;
use App\Http\Controllers\LeaveRequestController;

use App\Http\Controllers\Hr\DashboardController as HrDashboardController;
use App\Http\Controllers\Hr\LeaveRequestController as HrLeaveRequestController;


Route::view('/', 'welcome')
    ->name('home');


Route::get('/dashboard', [EmployeeDashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');


/*
|--------------------------------------------------------------------------
| Employee Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'employee'])->group(function () {

    Route::get('/leave', [LeaveRequestController::class, 'index'])
        ->name('leave.index');

    Route::get('/leave/create', [LeaveRequestController::class, 'create'])
        ->name('leave.create');

    Route::post('/leave', [LeaveRequestController::class, 'store'])
        ->name('leave.store');
});


/*
|--------------------------------------------------------------------------
| HR Routes
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'hr'])->group(function () {

    Route::get('/hr/dashboard', [HrDashboardController::class, 'index'])
        ->name('hr.dashboard');

    Route::patch(
        '/hr/leave/{leaveRequest}/approve',
        [HrLeaveRequestController::class, 'approve']
    )->name('hr.leave.approve');

    Route::patch(
        '/hr/leave/{leaveRequest}/reject',
        [HrLeaveRequestController::class, 'reject']
    )->name('hr.leave.reject');
});


require __DIR__.'/settings.php';