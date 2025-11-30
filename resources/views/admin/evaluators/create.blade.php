@extends('layouts.master')

@section('title','Add Evaluator')
@section('page-title','Add Evaluator')

@section('content')
  <div style="max-width:620px">
    @if(session('success'))<div style="background:#ecfccb;padding:10px;border-radius:8px;color:#064e3b">{{ session('success') }}</div>@endif
    <form method="POST" action="{{ route('admin.evaluators.store') }}">
      @csrf
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div>
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Full Name <span style="color:#ef4444">*</span></label>
          <input name="name" class="form-input" value="{{ old('name') }}" required>
        </div>
        <div>
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Email <span style="color:#ef4444">*</span></label>
          <input name="email" type="email" class="form-input" value="{{ old('email') }}" required>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
        <div>
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Position/Role</label>
          <input name="position" class="form-input" value="{{ old('position') }}" placeholder="e.g., Senior Manager">
        </div>
        <div>
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Department</label>
          <select name="department" class="form-input">
            <option value="">Select Department</option>
            <option value="Human Resources" {{ old('department') == 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
            <option value="Information Technology" {{ old('department') == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
            <option value="Finance" {{ old('department') == 'Finance' ? 'selected' : '' }}>Finance</option>
            <option value="Operations" {{ old('department') == 'Operations' ? 'selected' : '' }}>Operations</option>
            <option value="Marketing" {{ old('department') == 'Marketing' ? 'selected' : '' }}>Marketing</option>
            <option value="Academic Affairs" {{ old('department') == 'Academic Affairs' ? 'selected' : '' }}>Academic Affairs</option>
            <option value="Administration" {{ old('department') == 'Administration' ? 'selected' : '' }}>Administration</option>
            <option value="Other" {{ old('department') == 'Other' ? 'selected' : '' }}>Other</option>
          </select>
        </div>
      </div>

      <div style="margin-top:12px">
        <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Date Hired</label>
        <input name="date_hired" type="date" class="form-input" value="{{ old('date_hired') }}" style="max-width:300px">
      </div>

      <div class="muted" style="margin-top:12px;padding:10px;background:rgba(11,107,58,0.05);border-radius:8px;border-left:4px solid var(--accent)">ℹ️ Evaluator accounts do not use the login form; no password is required.</div>
      <div style="margin-top:12px"><button class="form-btn" type="submit">Create Evaluator</button></div>
    </form>
  </div>
@endsection
