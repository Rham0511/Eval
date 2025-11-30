@extends('layouts.employee')

@section('title', 'Dashboard')
@section('page-title', 'My Dashboard')

@section('content')
@php($currentUser = auth()->user())
<style>
  .dashboard-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;margin-bottom:24px}
  .stat-card{background:var(--surface,#fff);border-radius:12px;padding:20px;box-shadow:0 10px 30px rgba(11,107,58,0.08);border:1px solid var(--border,#e5e7eb);border-left:6px solid var(--primary-1,#0b6b3a)}
  .stat-label{color:var(--muted,#6b7280);font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:.5px;margin-bottom:8px}
  .stat-value{font-size:32px;font-weight:800;color:var(--primary-1,#0b6b3a);margin-bottom:4px}
  .recent-section{background:var(--surface,#fff);border-radius:12px;box-shadow:0 10px 30px rgba(11,107,58,0.08);border:1px solid var(--border,#e5e7eb);overflow:hidden;margin-bottom:24px}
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
  .notification-alert{background:#fef3c7;border-left:6px solid #f59e0b;padding:16px 20px;border-radius:8px;margin-bottom:16px;display:flex;align-items:flex-start;gap:12px}
  .notification-icon{width:24px;height:24px;flex-shrink:0;color:#f59e0b}
  .notification-content{flex:1}
  .notification-title{font-weight:700;color:#92400e;margin-bottom:4px}
  .notification-message{color:#78350f;font-size:14px;line-height:1.5}
  .notification-time{font-size:12px;color:#a16207;margin-top:4px}
  .alert-needs_improvement{background:#fee2e2;border-left-color:#dc2626}
  .alert-needs_improvement .notification-icon{color:#dc2626}
  .alert-needs_improvement .notification-title{color:#7f1d1d}
  .alert-needs_improvement .notification-message{color:#991b1b}
  .alert-needs_improvement .notification-time{color:#b91c1c}
  .alert-excellent_performance{background:#dcfce7;border-left-color:#16a34a}
  .alert-excellent_performance .notification-icon{color:#16a34a}
  .alert-excellent_performance .notification-title{color:#14532d}
  .alert-excellent_performance .notification-message{color:#166534}
  .alert-very_good_performance{background:#dbeafe;border-left-color:#2563eb}
  .alert-very_good_performance .notification-icon{color:#2563eb}
  .alert-very_good_performance .notification-title{color:#1e3a8a}
  .alert-very_good_performance .notification-message{color:#1e40af}
  .identity-card{display:flex;align-items:center;gap:18px;background:var(--surface,#fff);border-radius:16px;border:1px solid var(--border,#e5e7eb);padding:20px 24px;margin-bottom:22px;box-shadow:0 10px 30px rgba(11,107,58,0.08)}
  .identity-avatar{width:78px;height:78px;border-radius:50%;border:3px solid var(--accent,#c8a200);overflow:hidden;background:#e2e8f0;display:flex;align-items:center;justify-content:center;font-size:28px;font-weight:800;color:var(--primary-1,#0b6b3a)}
  .identity-avatar img{width:100%;height:100%;object-fit:cover}
  .identity-meta{flex:1}
  .identity-meta h3{margin:0;font-size:22px;color:var(--primary-1,#0b6b3a)}
  .identity-meta p{margin:4px 0 0;color:var(--muted,#6b7280)}
  .identity-chip{display:inline-flex;align-items:center;padding:6px 12px;border-radius:20px;background:rgba(11,107,58,0.08);color:var(--primary-1,#0b6b3a);font-size:12px;font-weight:700;margin-right:8px;margin-top:10px}
  .identity-link{color:var(--primary-1,#0b6b3a);font-weight:700;text-decoration:none}
  .identity-link:hover{text-decoration:underline}
  @media(max-width:768px){.dashboard-stats{grid-template-columns:1fr}}
</style>

@if($currentUser)
  <div class="identity-card">
    <div class="identity-avatar">
      @if($currentUser->profile_photo_url)
        <img src="{{ $currentUser->profile_photo_url }}" alt="{{ $currentUser->name }} avatar">
      @else
        {{ strtoupper(substr($currentUser->name, 0, 1)) }}
      @endif
    </div>
    <div class="identity-meta">
      <h3>{{ $currentUser->name }}</h3>
      <p>{{ $currentUser->position ?? 'Employee' }} • {{ $currentUser->department ?? 'Mindoro State University' }}</p>
      <div>
        <span class="identity-chip">Member since {{ optional($currentUser->created_at)->format('Y') }}</span>
        <a href="{{ route('employee.profile') }}" class="identity-link">View full profile →</a>
      </div>
    </div>
  </div>
@endif

@if(isset($notifications) && $notifications->count() > 0)
<div class="recent-section">
  <div class="section-header">
    <h3 class="section-title">🔔 Notifications & Alerts 
      @if($unreadNotifications > 0)
        <span style="background:#dc2626;color:#fff;padding:2px 8px;border-radius:12px;font-size:11px;margin-left:8px">{{ $unreadNotifications }} new</span>
      @endif
    </h3>
  </div>
  <div style="padding:20px">
    @foreach($notifications as $notification)
    <div class="notification-alert alert-{{ $notification->type }}">
      <svg class="notification-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        @if(in_array($notification->type, ['needs_improvement', 'satisfactory_performance']))
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        @elseif(in_array($notification->type, ['excellent_performance', 'very_good_performance']))
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        @else
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        @endif
      </svg>
      <div class="notification-content">
        <div class="notification-title">{{ $notification->title }}</div>
        <div class="notification-message">{{ $notification->message }}</div>
        <div class="notification-time">{{ $notification->created_at->diffForHumans() }}</div>
      </div>
    </div>
    @endforeach
  </div>
</div>
@endif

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
