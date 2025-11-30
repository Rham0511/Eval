@extends('layouts.employee')

@section('title', 'Profile')
@section('page-title', 'My Profile')

@section('content')
<style>
  .profile-section{
    background:var(--surface,#fff);
    border-radius:20px;
    box-shadow:var(--shadow-lg);
    border:1px solid rgba(11,107,58,0.08);
    padding:40px;
    max-width:680px;
    position:relative;
    overflow:hidden;
  }
  .profile-section::before{
    content:'';
    position:absolute;
    top:0;
    right:0;
    width:200px;
    height:200px;
    background:radial-gradient(circle, rgba(11,107,58,0.06), transparent 70%);
    border-radius:50%;
    transform:translate(40%, -40%);
    pointer-events:none;
  }
  .profile-header{text-align:center;margin-bottom:36px;position:relative;z-index:1}
  .profile-avatar{
    width:140px;
    height:140px;
    border-radius:50%;
    background:linear-gradient(135deg,var(--primary-1,#0b6b3a),var(--primary-2,#0f9d58));
    color:#fff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:48px;
    font-weight:800;
    margin:0 auto 20px;
    border:5px solid rgba(200,162,0,0.4);
    overflow:hidden;
    box-shadow:var(--shadow-md);
  }
  .profile-avatar img{width:100%;height:100%;object-fit:cover}
  .profile-name{
    font-size:28px;
    font-weight:800;
    color:var(--primary-1,#0b6b3a);
    margin-bottom:6px;
    letter-spacing:0.01em;
  }
  .profile-email{
    color:var(--muted,#6b7280);
    font-size:15px;
    font-weight:600;
    letter-spacing:0.02em;
  }
  .profile-field{margin-bottom:24px;position:relative;z-index:1}
  .profile-label{
    font-size:12px;
    font-weight:700;
    color:var(--muted,#6b7280);
    text-transform:uppercase;
    letter-spacing:0.08em;
    margin-bottom:8px;
  }
  .profile-value{
    font-size:17px;
    color:var(--primary-1,#0b6b3a);
    font-weight:700;
    letter-spacing:0.01em;
  }
  .status-badge{
    display:inline-block;
    padding:7px 16px;
    border-radius:999px;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.04em;
    box-shadow:var(--shadow-sm);
  }
  .status-approved{background:rgba(11,107,58,0.14);color:var(--primary-1,#0b6b3a)}
  .status-pending{background:rgba(200,162,0,0.2);color:#92400e}
</style>

<div class="profile-section">
  <div class="profile-header">
    <div class="profile-avatar">
      @if($user->profile_photo_url)
        <img src="{{ $user->profile_photo_url }}" alt="{{ $user->name }} profile photo">
      @else
        {{ strtoupper(substr($user->name, 0, 1)) }}
      @endif
    </div>
    <div class="profile-name">{{ $user->name }}</div>
    <div class="profile-email">{{ $user->email }}</div>
  </div>

  <div class="profile-field">
    <div class="profile-label">Account Status</div>
    <div class="profile-value">
      <span class="status-badge {{ $user->approved ? 'status-approved' : 'status-pending' }}">
        {{ $user->approved ? 'Approved' : 'Pending Approval' }}
      </span>
    </div>
  </div>

  <div class="profile-field">
    <div class="profile-label">Role</div>
    <div class="profile-value">{{ ucfirst($user->role ?? 'Employee') }}</div>
  </div>

  <div class="profile-field">
    <div class="profile-label">Position</div>
    <div class="profile-value">{{ $user->position ?? '—' }}</div>
  </div>

  <div class="profile-field">
    <div class="profile-label">Department</div>
    <div class="profile-value">{{ $user->department ?? '—' }}</div>
  </div>

  <div class="profile-field">
    <div class="profile-label">Date Hired</div>
    <div class="profile-value">{{ optional($user->date_hired)->format('F d, Y') ?? '—' }}</div>
  </div>

  <div class="profile-field">
    <div class="profile-label">Member Since</div>
    <div class="profile-value">{{ optional($user->created_at)->format('F d, Y') }}</div>
  </div>
</div>
@endsection
