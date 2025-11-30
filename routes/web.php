<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AdminController;

Route::get('/', [LandingController::class, 'index'])->name('landing');

// Authentication routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// Admin Dashboard (protected by auth + IsAdmin middleware)
Route::middleware(['auth', App\Http\Middleware\IsAdmin::class])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    // Employee management
    Route::get('/admin/employees', [App\Http\Controllers\Admin\EmployeeController::class, 'index'])->name('admin.employees');
    Route::get('/admin/employees/live', [App\Http\Controllers\Admin\EmployeeController::class, 'live'])->name('admin.employees.live');
    Route::get('/admin/employees/create', [App\Http\Controllers\Admin\EmployeeController::class, 'create'])->name('admin.employees.create');
    Route::post('/admin/employees', [App\Http\Controllers\Admin\EmployeeController::class, 'store'])->name('admin.employees.store');
    Route::get('/admin/employees/{id}/edit', [App\Http\Controllers\Admin\EmployeeController::class, 'edit'])->name('admin.employees.edit');
    Route::get('/admin/employees/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'show'])->name('admin.employees.show');
    Route::put('/admin/employees/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'update'])->name('admin.employees.update');
    Route::delete('/admin/employees/{id}', [App\Http\Controllers\Admin\EmployeeController::class, 'destroy'])->name('admin.employees.destroy');
    Route::post('/admin/employees/{id}/approve', [App\Http\Controllers\Admin\EmployeeController::class, 'approve'])->name('admin.employees.approve');
    Route::get('/admin/pending-accounts', [App\Http\Controllers\Admin\EmployeeController::class, 'pending'])->name('admin.pending');
    Route::delete('/admin/pending-accounts/{id}/reject', [App\Http\Controllers\Admin\EmployeeController::class, 'reject'])->name('admin.pending.reject');
    // Evaluations assignment
    Route::get('/admin/evaluations', [App\Http\Controllers\Admin\EvaluationController::class, 'index'])->name('admin.evaluations');
    Route::get('/admin/evaluations/create', [App\Http\Controllers\Admin\EvaluationController::class, 'create'])->name('admin.evaluations.create');
    Route::post('/admin/evaluations', [App\Http\Controllers\Admin\EvaluationController::class, 'store'])->name('admin.evaluations.store');
    Route::delete('/admin/evaluations/{id}', [App\Http\Controllers\Admin\EvaluationController::class, 'destroy'])->name('admin.evaluations.destroy');
    // Evaluator management
    Route::get('/admin/evaluators', [App\Http\Controllers\Admin\EvaluatorController::class, 'index'])->name('admin.evaluators');
    Route::get('/admin/evaluators/live', [App\Http\Controllers\Admin\EvaluatorController::class, 'live'])->name('admin.evaluators.live');
    Route::get('/admin/evaluators/create', [App\Http\Controllers\Admin\EvaluatorController::class, 'create'])->name('admin.evaluators.create');
    Route::post('/admin/evaluators', [App\Http\Controllers\Admin\EvaluatorController::class, 'store'])->name('admin.evaluators.store');
    Route::get('/admin/evaluators/{id}/edit', [App\Http\Controllers\Admin\EvaluatorController::class, 'edit'])->name('admin.evaluators.edit');
    Route::put('/admin/evaluators/{id}', [App\Http\Controllers\Admin\EvaluatorController::class, 'update'])->name('admin.evaluators.update');
    Route::delete('/admin/evaluators/{id}', [App\Http\Controllers\Admin\EvaluatorController::class, 'destroy'])->name('admin.evaluators.destroy');
});

// Employee dashboard and features (protected by auth, not admin)
Route::middleware(['auth'])->group(function () {
    Route::get('/employee/dashboard', [App\Http\Controllers\DashboardController::class, 'employeeDashboard'])->name('employee.dashboard');
    Route::get('/employee/evaluations', [App\Http\Controllers\DashboardController::class, 'employeeEvaluations'])->name('employee.evaluations');
    Route::get('/employee/profile', [App\Http\Controllers\DashboardController::class, 'employeeProfile'])->name('employee.profile');
    Route::get('/employee/notifications', [App\Http\Controllers\DashboardController::class, 'employeeNotifications'])->name('employee.notifications');
    Route::post('/employee/notifications/{id}/read', [App\Http\Controllers\DashboardController::class, 'markNotificationRead'])->name('employee.notifications.read');
});

// General dashboard for authenticated users (redirects admin -> admin dashboard)
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware('auth')->name('dashboard');

// Public evaluator link routes
Route::get('/evaluate/{token}', [App\Http\Controllers\EvaluateController::class, 'show'])->name('evaluate.show');
Route::post('/evaluate/{token}', [App\Http\Controllers\EvaluateController::class, 'submit'])->name('evaluate.submit');
