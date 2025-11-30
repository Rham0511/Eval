@extends('layouts.master')

@section('title', 'Employees')
@section('page-title', 'Employees Management')

@section('content')
<style>
  .filter-bar{background:var(--surface);padding:16px;border-radius:12px;margin-bottom:18px;border:1px solid var(--border);box-shadow:0 4px 12px rgba(11,107,58,0.06)}

  .filter-label{font-weight:600;color:var(--primary-1);font-size:13px;margin-bottom:6px;display:block}
  .filter-input{padding:10px 12px;border:1px solid var(--border);border-radius:8px;font-size:14px;width:100%}
  .filter-btn{padding:10px 16px;border-radius:8px;font-weight:600;cursor:pointer;border:0}
  .btn-search{background:linear-gradient(90deg,var(--primary-1),var(--primary-2));color:#fff}
  .btn-reset{background:#fff;color:var(--muted);border:1px solid var(--border)}
  .emp-table{width:100%;border-collapse:collapse}
  .emp-table thead{background:#f8fafc}
  .emp-table th{padding:14px 12px;text-align:left;font-weight:700;color:var(--primary-1);font-size:13px;text-transform:uppercase;letter-spacing:.5px;border-bottom:2px solid var(--accent)}
  .emp-table td{padding:12px;border-bottom:1px solid #f3f4f6;font-size:14px}
  .emp-table tbody tr:hover{background:#f8fafc}
  .status-badge{display:inline-block;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:700}
  .status-approved{background:rgba(11,107,58,0.1);color:var(--primary-1)}
  .status-pending{background:rgba(200,162,0,0.15);color:#92400e}
  @media(max-width:968px){.filter-grid{grid-template-columns:1fr;gap:8px}}
</style>

  <!-- Search & Filter Bar -->
  <div class="filter-bar">
    <form method="GET" action="{{ route('admin.employees') }}" id="liveEmployeeForm">
      <div style="display:flex;align-items:end;gap:12px">
        <div>
          <label class="filter-label">Search by Name or Email</label>
          <div style="display:flex;gap:8px">
            <input type="text" name="search" id="liveEmpSearch" class="filter-input" placeholder="Type to search..." value="{{ request('search') }}" autocomplete="off" style="width:380px">
            <button type="button" id="clearEmpBtn" class="filter-btn btn-reset" style="text-decoration:none;white-space:nowrap">Clear</button>
          </div>
        </div>
      </div>
    </form>
  </div>

  <!-- Action Bar -->
  <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px">
    <div style="color:var(--muted);font-size:14px">
      <strong>{{ $employees->count() }}</strong> employee(s) found
    </div>
    <div>
      <a href="{{ route('admin.employees.create') }}" class="btn-add">+ Add Employee</a>
    </div>
  </div>

  @if(session('success'))
    <div style="background:#ecfccb;padding:12px;border-radius:8px;margin-bottom:12px;color:#064e3b;border:1px solid var(--accent)">{{ session('success') }}</div>
  @endif

  <!-- Employee Table -->
  <div style="background:#fff;padding:12px;border-radius:12px;box-shadow:0 10px 30px rgba(11,107,58,0.08);border:1px solid var(--border);overflow-x:auto">
    <table class="emp-table">
      <thead>
        <tr>
          <th>Name</th>
          <th>Email</th>
          <th>Position</th>
          <th>Department</th>
          <th>Date Hired</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        @include('admin.employees.rows')
      </tbody>
    </table>
  </div>
  <script>
    (function(){
      const searchInput = document.getElementById('liveEmpSearch');
      const clearBtn = document.getElementById('clearEmpBtn');
      const tbody = document.querySelector('table.emp-table tbody');
      const countEl = document.querySelector('div[style*="employee(s) found"] strong');
      let timer = null;
      function performLiveFetch() {
        const params = new URLSearchParams();
        if(searchInput.value.trim() !== '') params.append('search', searchInput.value.trim());
        fetch(`{{ route('admin.employees.live') }}?` + params.toString(), { 
          headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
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
