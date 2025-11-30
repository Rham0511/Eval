@extends('layouts.master')

@section('title','Add Employee')
@section('page-title','Add Employee')

@section('content')
  @if($errors->any())
    <div style="background:#fee2e2;padding:10px;border-radius:8px;margin-bottom:12px;color:#991b1b">
      <ul style="margin:0;padding-left:18px">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div style="background:#fff;padding:18px;border-radius:12px;box-shadow:0 10px 30px rgba(2,6,23,0.06);max-width:560px">
    <form method="POST" action="{{ route('admin.employees.store') }}">
      @csrf
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
        <div>
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Full Name <span style="color:#ef4444">*</span></label>
          <input type="text" name="name" class="form-input" value="{{ old('name') }}" required>
        </div>
        <div>
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Email <span style="color:#ef4444">*</span></label>
          <input type="email" name="email" class="form-input" value="{{ old('email') }}" required>
        </div>
      </div>

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
        <div>
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Position</label>
          <input type="text" name="position" class="form-input" value="{{ old('position') }}" placeholder="e.g., Software Developer">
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

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
        <div>
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Date Hired</label>
          <input type="date" name="date_hired" class="form-input" value="{{ old('date_hired') }}">
        </div>
        <div>
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Password <span style="color:#ef4444">*</span></label>
          <input type="password" name="password" class="form-input" required placeholder="Minimum 6 characters">
        </div>
      </div>

      <div style="margin-top:14px;display:flex;gap:10px">
        <button type="submit" class="form-btn">Create Employee</button>
        <a href="{{ route('admin.employees') }}" class="btn-cancel">Cancel</a>
      </div>
    </form>
  </div>
@endsection
