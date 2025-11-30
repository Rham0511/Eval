@extends('layouts.master')

@section('title','Assign Evaluation')
@section('page-title','Assign Evaluator')

@section('content')
  <div class="evaluate-wrap">
    @if(session('success'))
      <div style="background:#ecfccb;padding:10px;border-radius:8px;color:#064e3b;border:1px solid #c8a200">{{ session('success') }}</div>
    @endif
    @if(session('error'))
      <div style="background:#fee2e2;padding:10px;border-radius:8px;color:#991b1b;border:1px solid #e6e9ef">{{ session('error') }}</div>
    @endif

    @if($employees->isEmpty())
      <div class="evaluate-card" style="border-left:6px solid #c8a200">
        <div class="evaluate-header">
          <h2 class="evaluate-title">No Approved Employees</h2>
        </div>
        <p class="evaluate-sub">Approve employees first in the <a href="{{ route('admin.employees') }}" style="color:#0b6b3a;font-weight:700">Employees</a> page.</p>
      </div>
    @else
      <div class="evaluate-card">
        <div class="evaluate-header">
          <div>
            <h2 class="evaluate-title">Assign Evaluator and Employee</h2>
            <div class="evaluate-sub">Generate a unique evaluation link for the selected employee.</div>
          </div>
          <div style="display:flex;align-items:center;gap:8px">
            <span style="background:#c8a200;color:#0b1a10;padding:6px 10px;border-radius:999px;font-weight:700">Admin Action</span>
          </div>
        </div>

        <form method="POST" action="{{ route('admin.evaluations.store') }}">
          @csrf

          <label style="font-weight:700;color:#0b6b3a">Evaluator</label>
          <select name="evaluator_id" class="form-input">
            @foreach($evaluators as $u)
              <option value="{{ $u->id }}">{{ $u->name }} — {{ $u->email }}</option>
            @endforeach
          </select>

          <label style="margin-top:8px;font-weight:700;color:#0b6b3a">Employee</label>
          <select name="employee_id" class="form-input">
            @foreach($employees as $u)
              <option value="{{ $u->id }}">{{ $u->name }} — {{ $u->email }}</option>
            @endforeach
          </select>

          <div class="submit-row">
            <button class="form-btn" type="submit">Generate Evaluation Link</button>
          </div>
          <div class="small-note">Links are time-bound and associated with the selected evaluator.</div>
        </form>
      </div>
    @endif
  </div>
@endsection
