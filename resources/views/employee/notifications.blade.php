@extends('layouts.employee')

@section('title', 'Notifications')
@section('page-title', 'Notifications & Alerts')

@section('content')
<style>
  .notifications-section{background:var(--surface,#fff);border-radius:12px;box-shadow:0 10px 30px rgba(11,107,58,0.08);border:1px solid var(--border,#e5e7eb);overflow:hidden}
  .section-header{padding:18px 20px;border-bottom:3px solid var(--accent,#c8a200)}
  .section-title{font-size:18px;font-weight:700;color:var(--primary-1,#0b6b3a)}
  .notification-item{padding:20px;border-bottom:1px solid #f1f5f9;display:flex;align-items:flex-start;gap:16px;transition:background .2s}
  .notification-item:hover{background:#f8fafc}
  .notification-item.unread{background:#fef3c7}
  .notification-icon{width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0}
  .icon-needs_improvement,.icon-satisfactory_performance{background:#fee2e2;color:#dc2626}
  .icon-excellent_performance{background:#dcfce7;color:#16a34a}
  .icon-very_good_performance{background:#dbeafe;color:#2563eb}
  .icon-good_performance{background:#fef3c7;color:#f59e0b}
  .icon-info{background:#dbeafe;color:#2563eb}
  .notification-content{flex:1}
  .notification-title{font-weight:700;color:var(--primary-1,#0b6b3a);margin-bottom:6px;font-size:16px}
  .notification-message{color:#6b7280;font-size:14px;line-height:1.6;margin-bottom:8px}
  .notification-meta{display:flex;gap:12px;font-size:12px;color:#9ca3af}
  .notification-actions{display:flex;gap:8px;align-items:center}
  .btn-mark-read{background:var(--primary-1,#0b6b3a);color:#fff;border:none;padding:6px 12px;border-radius:6px;font-size:12px;font-weight:600;cursor:pointer}
  .btn-mark-read:hover{background:#0a5c30}
  .empty-state{text-align:center;padding:60px 20px;color:#6b7280}
  .empty-icon{width:64px;height:64px;margin:0 auto 16px;opacity:.3}
  .pagination-wrapper{padding:18px 20px}
</style>

<div class="notifications-section">
  <div class="section-header">
    <h3 class="section-title">🔔 All Notifications</h3>
  </div>
  <div>
    @forelse($notifications as $notification)
    <div class="notification-item {{ !$notification->is_read ? 'unread' : '' }}">
      <div class="notification-icon icon-{{ $notification->type }}">
        @if(in_array($notification->type, ['needs_improvement', 'satisfactory_performance']))
        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
        @elseif(in_array($notification->type, ['excellent_performance', 'very_good_performance']))
        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        @else
        <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        @endif
      </div>
      <div class="notification-content">
        <div class="notification-title">{{ $notification->title }}</div>
        <div class="notification-message">{{ $notification->message }}</div>
        <div class="notification-meta">
          <span>{{ $notification->created_at->diffForHumans() }}</span>
          @if(!$notification->is_read)
          <span style="color:#dc2626;font-weight:600">● Unread</span>
          @endif
        </div>
      </div>
      @if(!$notification->is_read)
      <div class="notification-actions">
        <form action="{{ route('employee.notifications.read', $notification->id) }}" method="POST">
          @csrf
          <button type="submit" class="btn-mark-read">Mark as Read</button>
        </form>
      </div>
      @endif
    </div>
    @empty
    <div class="empty-state">
      <svg class="empty-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
      </svg>
      <p style="font-size:16px;font-weight:600;margin-bottom:4px">No notifications yet</p>
      <p style="font-size:14px">You'll see notifications here when there are updates</p>
    </div>
    @endforelse
  </div>
  @if($notifications->hasPages())
  <div class="pagination-wrapper">
    {{ $notifications->links() }}
  </div>
  @endif
</div>
@endsection
