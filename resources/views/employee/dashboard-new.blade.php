@extends('layouts.master')

@section('title', 'Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
<style>
  .dashboard-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:24px}
  .stat-card{background:var(--surface,#fff);border-radius:12px;padding:20px;box-shadow:0 10px 30px rgba(11,107,58,0.08);border:1px solid var(--border,#e5e7eb);border-left:6px solid var(--primary-1,#0b6b3a)}
  .stat-label{color:var(--muted,#6b7280);font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px}
  .stat-value{font-size:32px;font-weight:800;color:var(--primary-1,#0b6b3a);margin-bottom:4px}
  .recent-section{background:var(--surface,#fff);border-radius:12px;box-shadow:0 10px 30px rgba(11,107,58,0.08);border:1px solid var(--border,#e5e7eb);overflow:hidden}
  .section-header{padding:18px 20px;border-bottom:3px solid var(--accent,#c8a200);display:flex;justify-content:space-between;align-items:center}
  .section-title{font-size:18px;font-weight:700;color:var(--primary-1,#0b6b3a)}
  .view-all{color:var(--primary-1,#0b6b3a);text-decoration:none;font-weight:600;font-size:14px}
  .view-all:hover{text-decoration:underline}
  table{width:100%;border-collapse:collapse}
  thead{background:#f8fafc}
  th{padding:14px 18px;text-align:left;font-weight:600;color:var(--muted,#6b7280);font-size:13px;text-transform:uppercase;letter-spacing:.5px}
  td{padding:14px 18px;border-top:1px solid #f1f5f9}
  tbody tr:hover{background:#f8fafc}
  .status-badge{display:inline-block;padding:5px 10px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase}
  .status-completed{background:rgba(11,107,58,0.1);color:var(--primary-1,#0b6b3a)}
  .status-pending{background:rgba(200,162,0,0.15);color:#92400e}
  @media(max-width:768px){.dashboard-stats{grid-template-columns:1fr}}
</style>

<div class="dashboard-stats">
  <div class="stat-card">
    <div class="stat-label">Total Evaluations</div>
    <div class="stat-value">{{ $evaluationsCount ?? 0 }}</div>
  </div>
  <div class="stat-card">
    <div class="stat-label">Average Score</div>
    <div class="stat-value">{{ $avgScore ?? 'N/A' }}</div>
  </div>
</div>

<div class="recent-section">
  <div class="section-header">
    <h3 class="section-title">Recent Evaluations</h3>
    <a href="#" class="view-all">View All</a>
  </div>
  <div>
    <table>
      <thead>
        <tr>
          <th>Date</th>
          <th>Evaluator</th>
          <th>Score</th>
          <th>Status</th>
        </tr>
      </thead>
      <tbody>
        @forelse($recentEvaluations ?? [] as $eval)
        <tr>
          <td>{{ optional($eval->created_at)->format('Y-m-d') }}</td>
          <td>{{ $eval->evaluator->name ?? 'N/A' }}</td>
          <td>{{ $eval->score ?? '-' }}</td>
          <td>
            <span class="status-badge status-completed">Completed</span>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="4" style="text-align:center;color:#6b7280">No recent evaluations found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</div>
@endsection
