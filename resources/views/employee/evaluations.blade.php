@extends('layouts.employee')

@section('title', 'My Evaluations')
@section('page-title', 'My Evaluations')

@section('content')
<style>
  .evaluations-section{background:var(--surface,#fff);border-radius:12px;box-shadow:0 10px 30px rgba(11,107,58,0.08);border:1px solid var(--border,#e5e7eb);overflow:hidden}
  .section-header{padding:18px 20px;border-bottom:3px solid var(--accent,#c8a200);display:flex;justify-content:space-between;align-items:center}
  .section-title{font-size:18px;font-weight:700;color:var(--primary-1,#0b6b3a)}
  table{width:100%;border-collapse:collapse}
  thead{background:#f8fafc}
  th{padding:14px 18px;text-align:left;font-weight:600;color:var(--muted,#6b7280);font-size:13px;text-transform:uppercase;letter-spacing:.5px}
  td{padding:14px 18px;border-top:1px solid #f1f5f9}
  tbody tr:hover{background:#f8fafc}
  .status-badge{display:inline-block;padding:5px 10px;border-radius:20px;font-size:11px;font-weight:700;text-transform:uppercase}
  .status-completed{background:rgba(11,107,58,0.1);color:var(--primary-1,#0b6b3a)}
  .pagination-wrapper{padding:18px 20px}
</style>

<div class="evaluations-section">
  <div class="section-header">
    <h3 class="section-title">All My Evaluations</h3>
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
        @forelse($evaluations as $eval)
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
          <td colspan="4" style="text-align:center;color:#6b7280;padding:40px">No evaluations found.</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
  @if($evaluations->hasPages())
  <div class="pagination-wrapper">
    {{ $evaluations->links() }}
  </div>
  @endif
</div>
@endsection
