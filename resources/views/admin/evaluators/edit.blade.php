@extends('layouts.master')

@section('title','Edit Evaluator')
@section('page-title','Edit Evaluator')

@section('content')
  <div style="max-width:760px">
    @if($errors->any())
      <div style="background:#fee2e2;padding:10px;border-radius:8px;margin-bottom:12px;color:#991b1b;border:1px solid #f87171">
        <ul style="margin:0;padding-left:18px">
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div style="background:#fff;padding:18px;border-radius:12px;box-shadow:0 10px 30px rgba(11,107,58,0.08);border:1px solid var(--border)">
      <form method="POST" action="{{ route('admin.evaluators.update', $evaluator->id) }}">
        @csrf
        @method('PUT')
        
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px">
          <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Full Name <span style="color:#ef4444">*</span></label>
            <input name="name" class="form-input" value="{{ old('name', $evaluator->name) }}" required>
          </div>
          <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Email <span style="color:#ef4444">*</span></label>
            <input name="email" type="email" class="form-input" value="{{ old('email', $evaluator->email) }}" required>
          </div>
        </div>

        <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:12px">
          <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Position/Role</label>
            <input name="position" class="form-input" value="{{ old('position', $evaluator->position) }}" placeholder="e.g., Senior Manager">
          </div>
          <div>
            <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Department</label>
            <select name="department" class="form-input">
              <option value="">Select Department</option>
              <option value="Human Resources" {{ old('department', $evaluator->department) == 'Human Resources' ? 'selected' : '' }}>Human Resources</option>
              <option value="Information Technology" {{ old('department', $evaluator->department) == 'Information Technology' ? 'selected' : '' }}>Information Technology</option>
              <option value="Finance" {{ old('department', $evaluator->department) == 'Finance' ? 'selected' : '' }}>Finance</option>
              <option value="Operations" {{ old('department', $evaluator->department) == 'Operations' ? 'selected' : '' }}>Operations</option>
              <option value="Marketing" {{ old('department', $evaluator->department) == 'Marketing' ? 'selected' : '' }}>Marketing</option>
              <option value="Academic Affairs" {{ old('department', $evaluator->department) == 'Academic Affairs' ? 'selected' : '' }}>Academic Affairs</option>
              <option value="Administration" {{ old('department', $evaluator->department) == 'Administration' ? 'selected' : '' }}>Administration</option>
              <option value="Other" {{ old('department', $evaluator->department) == 'Other' ? 'selected' : '' }}>Other</option>
            </select>
          </div>
        </div>

        <div style="margin-top:12px">
          <label style="display:block;margin-bottom:8px;font-weight:600;color:var(--primary-1)">Date Hired</label>
          <input name="date_hired" type="date" class="form-input" value="{{ old('date_hired', $evaluator->date_hired ? $evaluator->date_hired->format('Y-m-d') : '') }}" style="max-width:300px">
        </div>

        <div class="muted" style="margin-top:12px;padding:10px;background:rgba(11,107,58,0.05);border-radius:8px;border-left:4px solid var(--accent)">ℹ️ Evaluator accounts do not use the login form; no password is required.</div>
        
        <div style="margin-top:12px;display:flex;gap:10px">
          <button class="form-btn" type="submit">Update Evaluator</button>
          <a href="{{ route('admin.evaluators') }}" class="btn-cancel">Cancel</a>
        </div>
      </form>
    </div>
  </div>
@endsection
