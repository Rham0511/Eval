<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Evaluation;

class AdminController extends Controller
{
    public function index()
    {
        // Total employees (all roles counted or only employees?)
        $totalEmployees = User::where('role', 'employee')->count();

        // Pending approvals for employees
        $pendingEmployees = User::where('role', 'employee')->where('approved', false)->count();

        // Total evaluators
        $totalEvaluators = User::where('role', 'evaluator')->count();

        // Total evaluations (records created in evaluations table)
        $totalEvaluations = class_exists(Evaluation::class) ? Evaluation::count() : 0;

        // show recent employees for quick admin view
        $recentEmployees = User::where('role', 'employee')->orderBy('created_at', 'desc')->take(6)->get();

        // Build last 12 months employee registration counts
        $months = [];
        $counts = [];
        for ($i = 11; $i >= 0; $i--) {
            $monthStart = now()->startOfMonth()->subMonths($i);
            $monthEnd = (clone $monthStart)->endOfMonth();
            $months[] = $monthStart->format('M Y');
            $counts[] = User::where('role', 'employee')
                ->whereBetween('created_at', [$monthStart, $monthEnd])
                ->count();
        }

        $employeeMonthlyLabels = $months;
        $employeeMonthlyCounts = $counts;

        // Build last 12 months evaluations created counts
        $evalMonths = [];
        $evalCounts = [];
        for ($i = 11; $i >= 0; $i--) {
            $mStart = now()->startOfMonth()->subMonths($i);
            $mEnd = (clone $mStart)->endOfMonth();
            $evalMonths[] = $mStart->format('M Y');
            $evalCounts[] = class_exists(Evaluation::class)
                ? Evaluation::whereBetween('created_at', [$mStart, $mEnd])->count()
                : 0;
        }
        $evaluationsMonthlyLabels = $evalMonths;
        $evaluationsMonthlyCounts = $evalCounts;

        return view('admin.dashboard', compact(
            'totalEmployees',
            'pendingEmployees',
            'totalEvaluators',
            'totalEvaluations',
            'recentEmployees',
            'employeeMonthlyLabels',
            'employeeMonthlyCounts'
            ,
            'evaluationsMonthlyLabels',
            'evaluationsMonthlyCounts'
        ));
    }
}
