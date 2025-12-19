<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminEmployeeController;
use App\Http\Controllers\EmployeeController;
use App\Http\Middleware\EnsureUserIsAdmin;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin Routes
Route::middleware(['auth', EnsureUserIsAdmin::class])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminEmployeeController::class, 'index'])->name('dashboard');
    Route::get('/create', [AdminEmployeeController::class, 'create'])->name('create');
    Route::post('/store', [AdminEmployeeController::class, 'store'])->name('store');
    Route::get('/edit/{employee}', [AdminEmployeeController::class, 'edit'])->name('edit');
    Route::put('/update/{employee}', [AdminEmployeeController::class, 'update'])->name('update');
    Route::delete('/delete/{employee}', [AdminEmployeeController::class, 'destroy'])->name('delete');
    
    // Approval Workflow
    Route::get('/updates', [AdminEmployeeController::class, 'pendingUpdates'])->name('updates');
    Route::post('/updates/{updateRequest}/approve', [AdminEmployeeController::class, 'approveUpdate'])->name('approve');
    Route::post('/updates/{updateRequest}/reject', [AdminEmployeeController::class, 'rejectUpdate'])->name('reject');
});

// Employee Routes
Route::middleware(['auth'])->prefix('employee')->name('employee.')->group(function () {
    Route::get('/dashboard', [EmployeeController::class, 'show'])->name('dashboard');
    Route::get('/edit', [EmployeeController::class, 'edit'])->name('edit');
    Route::post('/update', [EmployeeController::class, 'update'])->name('update');
});
