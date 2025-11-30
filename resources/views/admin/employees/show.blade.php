@extends('layouts.master')

@section('title', 'Employee Profile')
@section('page-title', 'Employee Profile')

@section('content')
<style>
  .profile-card{background:#fff;border:1px solid var(--border);border-radius:12px;box-shadow:0 10px 30px rgba(11,107,58,0.08);padding:20px;max-width:860px}
  .profile-header{display:flex;align-items:center;gap:16px;margin-bottom:16px}
  .avatar{width:64px;height:64px;border-radius:50%;background:#f3f4f6;border:2px solid #c8a200;display:flex;align-items:center;justify-content:center;font-weight:800;color:#0b6b3a}
  .field{display:flex;margin-bottom:8px}
  .field label{width:160px;color:var(--muted);font-weight:600}
  .field .value{flex:1}
  .btn-approve{background:linear-gradient(90deg,var(--primary-1),var(--primary-2));color:#fff;padding:10px 16px;border:0;border-radius:8px;font-weight:600;cursor:pointer}
  .btn-reject{background:#fff;color:#b91c1c;border:1px solid #dc2626;padding:10px 16px;border-radius:8px;font-weight:600;cursor:pointer}
  .btn-back{background:#fff;color:var(--primary-1);border:1px solid var(--accent);padding:10px 16px;border-radius:8px;font-weight:600;text-decoration:none}
</style>

<div class="profile-card">
  <div class="profile-header">
    <div class="avatar">{{ strtoupper(substr($employee->name,0,1)) }}</div>
    <div>
      <div style="font-size:20px;font-weight:800;color:var(--primary-1)">{{ $employee->name }}</div>
      <div style="color:var(--muted)">{{ $employee->email }}</div>
    </div>
  </div>

  <div class="field"><label>Position</label><div class="value">{{ $employee->position ?? '—' }}</div></div>
  <div class="field"><label>Department</label><div class="value">{{ $employee->department ?? '—' }}</div></div>
  <div class="field"><label>Date Hired</label><div class="value">{{ $employee->date_hired ? $employee->date_hired->format('M d, Y') : '—' }}</div></div>
  <div class="field"><label>Status</label><div class="value">{{ $employee->approved ? 'Approved' : 'Pending' }}</div></div>

  <div style="display:flex;gap:12px;margin-top:16px">
    <a href="{{ route('admin.pending') }}" class="btn-back">Back to Pending</a>
    @if(!$employee->approved)
      <form method="POST" action="{{ route('admin.employees.approve', $employee->id) }}" onsubmit="return confirm('Approve this account?');" style="display:inline">
        @csrf
        <button type="submit" class="btn-approve">Approve</button>
      </form>
      <form method="POST" action="{{ route('admin.pending.reject', $employee->id) }}" onsubmit="return confirm('Reject (delete) this pending account?');" style="display:inline">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-reject">Reject</button>
      </form>
    @endif
  </div>
</div>
@endsection