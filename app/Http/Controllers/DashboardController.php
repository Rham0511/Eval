<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Evaluation;

class DashboardController extends Controller {

    // Employee dashboard route
    public function employeeDashboard()
    {
        $user = Auth::user();
        $evaluationsCount = 0;
        $avgScore = null;
        $recentEvaluations = [];
        $notifications = [];
        $unreadNotifications = 0;
        try {
            $evaluationsCount = \App\Models\Evaluation::where('employee_id', $user->id)->count();
            $avgScore = \App\Models\Evaluation::where('employee_id', $user->id)->avg('score');
            if ($avgScore !== null) {
                $avgScore = round($avgScore, 1);
            }
            $recentEvaluations = \App\Models\Evaluation::where('employee_id', $user->id)
                ->with('evaluator')
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
            $notifications = \App\Models\EmployeeNotification::where('employee_id', $user->id)
                ->where('is_read', false)
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
            $unreadNotifications = \App\Models\EmployeeNotification::where('employee_id', $user->id)
                ->where('is_read', false)
                ->count();
        } catch (\Throwable $e) {}
        return view('employee.dashboard', compact('evaluationsCount', 'avgScore', 'recentEvaluations', 'notifications', 'unreadNotifications'));
    }

    // Employee evaluations list
    public function employeeEvaluations()
    {
        $user = Auth::user();
        $evaluations = \App\Models\Evaluation::where('employee_id', $user->id)
            ->with('evaluator')
            ->orderByDesc('created_at')
            ->paginate(10);
        return view('employee.evaluations', compact('evaluations'));
    }

    // Employee profile page
    public function employeeProfile()
    {
        $user = Auth::user();
        return view('employee.profile', compact('user'));
    }

    // Employee notifications page
    public function employeeNotifications()
    {
        $user = Auth::user();
        $notifications = \App\Models\EmployeeNotification::where('employee_id', $user->id)
            ->orderByDesc('created_at')
            ->paginate(15);
        return view('employee.notifications', compact('notifications'));
    }

    // Mark notification as read
    public function markNotificationRead($id)
    {
        $notification = \App\Models\EmployeeNotification::where('id', $id)
            ->where('employee_id', Auth::id())
            ->firstOrFail();
        
        $notification->is_read = true;
        $notification->read_at = now();
        $notification->save();

        return redirect()->back()->with('success', 'Notification marked as read');
    }

    public function index()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // If admin, redirect to admin dashboard
        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // For employee, show basic stats
        $evaluationsCount = 0;
        $avgScore = null;
        try {
            $evaluationsCount = Evaluation::where('employee_id', $user->id)->count();
            $avgScore = Evaluation::where('employee_id', $user->id)->avg('score');
            if ($avgScore !== null) {
                $avgScore = round($avgScore, 1);
            }
        } catch (\Throwable $e) {
            // If evaluations table doesn't match or missing, ignore and show defaults
        }

        return view('employee.dashboard', compact('evaluationsCount', 'avgScore'));
    }
}
