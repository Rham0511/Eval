@extends('layouts.master')

@section('title','Evaluators')
@section('page-title','Evaluators Management')

@section('content')
<style>
  .filter-bar{
    background:var(--surface);
    padding:20px;
    border-radius:16px;
    margin-bottom:22px;
    border:1px solid rgba(11,107,58,0.08);
    box-shadow:var(--shadow-md);
  }
  .filter-label{
    font-weight:700;
    color:var(--primary-1);
    font-size:13px;
    margin-bottom:8px;
    display:block;
    text-transform:uppercase;
    letter-spacing:0.04em;
  }
  .filter-input{
    padding:12px 16px;
    border:2px solid var(--border);
    border-radius:10px;
    font-size:14px;
    width:100%;
    background:#fafbfc;
    transition:all 0.3s ease;
    letter-spacing:0.01em;
  }
  .filter-input:focus{
    outline:none;
    border-color:var(--primary-1);
    background:#fff;
    box-shadow:0 0 0 4px rgba(11,107,58,0.1);
  }
  .filter-btn{
    padding:12px 18px;
    border-radius:10px;
    font-weight:700;
    cursor:pointer;
    border:0;
    transition:all 0.3s ease;
    letter-spacing:0.02em;
  }
  .btn-search{
    background:linear-gradient(135deg,var(--primary-1),var(--primary-2));
    color:#fff;
    box-shadow:var(--shadow-sm);
  }
  .btn-search:hover{
    transform:translateY(-2px);
    box-shadow:var(--shadow-md);
  }
  .btn-reset{
    background:#fff;
    color:var(--muted);
    border:2px solid var(--border);
    box-shadow:var(--shadow-sm);
  }
  .btn-reset:hover{
    border-color:var(--muted);
    transform:translateY(-1px);
  }
  .eval-table{width:100%;border-collapse:collapse}
  .eval-table thead{background:linear-gradient(135deg,#f8fafc,#f3f7f9)}
  .eval-table th{
    padding:16px 16px;
    text-align:left;
    font-weight:800;
    color:var(--primary-1);
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:0.08em;
    border-bottom:3px solid var(--accent);
  }
  .eval-table td{
    padding:16px;
    border-bottom:1px solid #f1f5f9;
    font-size:14px;
  }
  .eval-table tbody tr{transition:all 0.2s ease}
  .eval-table tbody tr:hover{
    background:linear-gradient(135deg,#f8fafc,#fafbfc);
    transform:scale(1.005);
  }
  @media(max-width:968px){.filter-grid{grid-template-columns:1fr;gap:8px}}
</style>

  <!-- Search & Filter Bar -->
  <div class="filter-bar">
    <form method="GET" action="{{ route('admin.evaluators') }}" id="liveEvaluatorForm">
      <div style="display:flex;align-items:end;gap:12px">
        <div>
          <label class="filter-label">Search by Name or Email</label>
          <div style="display:flex;gap:8px">
            <input type="text" name="search" id="liveSearch" class="filter-input" placeholder="Type to search..." value="{{ request('search') }}" autocomplete="off" style="width:380px">
            <button type="button" id="clearEvalBtn" class="filter-btn btn-reset" style="text-decoration:none;white-space:nowrap">Clear</button>
          </div>
        </div>
      </div>
    </form>
  </div>

  <!-- Action Bar -->
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
    <div style="color:var(--muted);font-size:14px">
      <strong>{{ $evaluators->count() }}</strong> evaluator(s) found
    </div>
    <div>
      <a href="{{ route('admin.evaluators.create') }}" class="btn-add">+ Add Evaluator</a>
    </div>
  </div>

  @if(session('success'))
    <div style="background:linear-gradient(135deg,#ecfccb,#f0fdf4);padding:16px 20px;border-radius:12px;margin-bottom:18px;color:#064e3b;border:2px solid var(--accent);font-weight:600;box-shadow:var(--shadow-sm);letter-spacing:0.01em">
      <svg style="width:18px;height:18px;display:inline-block;vertical-align:middle;margin-right:8px" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
      </svg>
      {{ session('success') }}
    </div>
  @endif

  <!-- Evaluators Table -->
  <div style="background:var(--surface);border-radius:16px;box-shadow:var(--shadow-md);border:1px solid rgba(11,107,58,0.08);overflow:hidden">
    <table class="eval-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Position</th>
          <th>Department</th>
          <th>Date Hired</th>
          <th>Joined System</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @include('admin.evaluators.rows')
      </tbody>
    </table>
  </div>
  <script>
    (function(){
      const searchInput = document.getElementById('liveSearch');
      const clearBtn = document.getElementById('clearEvalBtn');
      const tbody = document.querySelector('table.eval-table tbody');
      const countEl = document.querySelector('div[style*="evaluator(s) found"] strong');
      let timer = null;
      function performLiveFetch() {
        const params = new URLSearchParams();
        if(searchInput.value.trim() !== '') params.append('search', searchInput.value.trim());
        fetch(`{{ route('admin.evaluators.live') }}?` + params.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
          .then(r => r.json())
          .then(data => {
            tbody.innerHTML = data.html;
            if(countEl) countEl.textContent = data.count;
          })
          .catch(err => console.error('Live search error', err));
      }
      function debounceFetch(){
        clearTimeout(timer);
        timer = setTimeout(performLiveFetch, 300);
      }
      searchInput.addEventListener('input', debounceFetch);
      clearBtn.addEventListener('click', function(e){
        e.preventDefault();
        searchInput.value = '';
        performLiveFetch();
      });
    })();
  </script>
@endsection
