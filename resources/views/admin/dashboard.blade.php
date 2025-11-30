@extends('layouts.master')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Overview')

@section('content')
<style>
  .dashboard-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:20px;margin-bottom:28px}
  .stat-card{
    background:var(--surface);
    border-radius:16px;
    padding:26px;
    box-shadow:var(--shadow-md);
    border:1px solid rgba(11,107,58,0.08);
    border-left:6px solid var(--primary-1);
    transition:all 0.3s ease;
    position:relative;
    overflow:hidden;
  }
  .stat-card::before{
    content:'';
    position:absolute;
    top:0;
    right:0;
    width:140px;
    height:140px;
    background:radial-gradient(circle, rgba(11,107,58,0.06), transparent 70%);
    border-radius:50%;
    transform:translate(40%, -40%);
    pointer-events:none;
  }
  .stat-card:hover{
    transform:translateY(-6px);
    box-shadow:var(--shadow-lg);
    border-left-width:8px;
  }
  .stat-label{
    color:var(--muted);
    font-size:13px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:0.06em;
    margin-bottom:10px;
  }
  .stat-value{
    font-size:38px;
    font-weight:800;
    color:var(--primary-1);
    margin-bottom:8px;
    line-height:1;
    letter-spacing:-0.02em;
  }
  .stat-link{
    color:var(--primary-1);
    font-size:14px;
    font-weight:700;
    text-decoration:none;
    letter-spacing:0.01em;
    transition:all 0.2s ease;
    display:inline-flex;
    align-items:center;
    gap:4px;
  }
  .stat-link:hover{
    color:var(--primary-2);
    gap:8px;
  }
  .recent-section{
    background:var(--surface);
    border-radius:16px;
    box-shadow:var(--shadow-md);
    border:1px solid rgba(11,107,58,0.08);
    overflow:hidden;
  }
  .section-header{
    padding:22px 26px;
    border-bottom:3px solid var(--accent);
    display:flex;
    justify-content:space-between;
    align-items:center;
    background:linear-gradient(135deg,rgba(11,107,58,0.02),rgba(200,162,0,0.02));
  }
  .section-title{
    font-size:20px;
    font-weight:800;
    color:var(--primary-1);
    letter-spacing:0.01em;
  }
  .view-all{
    color:var(--primary-1);
    text-decoration:none;
    font-weight:700;
    font-size:14px;
    letter-spacing:0.02em;
    transition:all 0.2s ease;
    display:inline-flex;
    align-items:center;
    gap:4px;
  }
  .view-all:hover{
    color:var(--primary-2);
    gap:8px;
  }
  table{width:100%;border-collapse:collapse}
  thead{background:linear-gradient(135deg,#f8fafc,#f3f7f9)}
  th{
    padding:16px 24px;
    text-align:left;
    font-weight:700;
    color:var(--muted);
    font-size:12px;
    text-transform:uppercase;
    letter-spacing:0.08em;
    border-bottom:2px solid #e6e9ef;
  }
  td{
    padding:18px 24px;
    border-top:1px solid #f1f5f9;
    color:var(--text);
    font-size:14px;
  }
  tbody tr{transition:all 0.2s ease}
  tbody tr:hover{background:linear-gradient(135deg,#f8fafc,#fafbfc);transform:scale(1.01)}
  .status-badge{
    display:inline-block;
    padding:6px 14px;
    border-radius:999px;
    font-size:11px;
    font-weight:800;
    text-transform:uppercase;
    letter-spacing:0.04em;
    box-shadow:var(--shadow-sm);
  }
  .status-approved{background:rgba(11,107,58,0.12);color:var(--primary-1)}
  .status-pending{background:rgba(200,162,0,0.18);color:#92400e}
  .recent-employee{display:flex;align-items:center;gap:14px}
  .recent-employee-avatar{
    width:46px;
    height:46px;
    border-radius:50%;
    overflow:hidden;
    border:3px solid var(--accent);
    background:linear-gradient(135deg,#f3f4f6,#e6e9ef);
    color:var(--primary-1);
    font-weight:800;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:16px;
    box-shadow:var(--shadow-sm);
  }
  .recent-employee-avatar img{width:100%;height:100%;object-fit:cover}
  .recent-employee strong{display:block;font-size:15px;font-weight:700;color:var(--text);letter-spacing:0.01em}
  .recent-employee small{color:var(--muted);font-size:13px;font-weight:600;letter-spacing:0.02em}
  @media(max-width:768px){.dashboard-stats{grid-template-columns:1fr}}
</style>

<div class="dashboard-stats">
  <div class="stat-card">
    <div class="stat-label">Total Employees</div>
    <div class="stat-value">{{ isset($totalEmployees) ? $totalEmployees : 0 }}</div>
    <a href="{{ route('admin.employees') }}" class="stat-link">View all →</a>
  </div>
  
  <div class="stat-card">
    <div class="stat-label">Pending Approval</div>
    <div class="stat-value">{{ isset($pendingEmployees) ? $pendingEmployees : 0 }}</div>
    <a href="{{ route('admin.employees', ['filter' => 'pending']) }}" class="stat-link">Review now →</a>
  </div>
  
  <div class="stat-card">
    <div class="stat-label">Total Evaluators</div>
    <div class="stat-value">{{ isset($totalEvaluators) ? $totalEvaluators : 0 }}</div>
    <a href="{{ route('admin.evaluators') }}" class="stat-link">Manage →</a>
  </div>
  
  <div class="stat-card">
    <div class="stat-label">Evaluations</div>
    <div class="stat-value">{{ isset($totalEvaluations) ? $totalEvaluations : 0 }}</div>
    <a href="{{ route('admin.evaluations') }}" class="stat-link">View all →</a>
  </div>
</div>

<!-- Charts Section (placed right after counter cards) -->
<div style="margin-top:12px;display:grid;grid-template-columns:repeat(auto-fit,minmax(240px,1fr));gap:16px">
  <div class="evaluate-card hover-card" style="padding:20px">
    <h3 class="evaluate-title" style="margin-bottom:10px">Employees per Month</h3>
    <div style="width:100%;aspect-ratio:1/1;max-height:200px"><canvas id="employeesMonthlyChart"></canvas></div>
  </div>
  <div class="evaluate-card hover-card" style="padding:20px">
    <h3 class="evaluate-title" style="margin-bottom:10px">Approvals Status</h3>
    <div style="width:100%;aspect-ratio:1/1;max-height:200px"><canvas id="approvalsPieChart"></canvas></div>
  </div>
  <div class="evaluate-card hover-card" style="padding:20px">
    <h3 class="evaluate-title" style="margin-bottom:10px">Roles Distribution</h3>
    <div style="width:100%;aspect-ratio:1/1;max-height:200px"><canvas id="rolesPieChart"></canvas></div>
  </div>
  <div class="evaluate-card hover-card" style="padding:20px">
    <h3 class="evaluate-title" style="margin-bottom:10px">Evaluations per Month</h3>
    <div style="width:100%;aspect-ratio:1/1;max-height:200px"><canvas id="evaluationsMonthlyChart"></canvas></div>
  </div>
  </div>

@if(isset($recentEmployees) && $recentEmployees->count())
  <div class="recent-section" style="margin-top:20px">
    <div class="section-header">
      <h3 class="section-title">Recent Employees</h3>
      <a href="{{ route('admin.employees') }}" class="view-all">View All</a>
    </div>
    <div>
      <table>
        <thead>
          <tr>
            <th>Name</th>
            <th>Email</th>
            <th>Joined</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @foreach($recentEmployees as $emp)
            <tr>
              <td>
                <div class="recent-employee">
                  <div class="recent-employee-avatar">
                    @if($emp->profile_photo_url)
                      <img src="{{ $emp->profile_photo_url }}" alt="{{ $emp->name }} photo">
                    @else
                      {{ strtoupper(substr($emp->name, 0, 1)) }}
                    @endif
                  </div>
                  <div>
                    <strong>{{ $emp->name }}</strong>
                    <small>{{ $emp->position ?? 'Employee' }}</small>
                  </div>
                </div>
              </td>
              <td>{{ $emp->email }}</td>
              <td>{{ optional($emp->created_at)->format('Y-m-d') }}</td>
              <td>
                <span class="status-badge {{ $emp->approved ? 'status-approved' : 'status-pending' }}">
                  {{ $emp->approved ? 'Approved' : 'Pending' }}
                </span>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endif

<!-- Chart.js CDN and initialization -->
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
<script>
  document.addEventListener('DOMContentLoaded', function(){
    // Theme colors
    const green1 = getCssVar('--primary-1') || '#0b6b3a';
    const green2 = getCssVar('--primary-2') || '#0f9d58';
    const gold = getCssVar('--accent') || '#c8a200';
    const text = getCssVar('--text') || '#0b1a10';
    const border = getCssVar('--border') || '#e6e9ef';

    function getCssVar(name){
      return getComputedStyle(document.documentElement).getPropertyValue(name).trim();
    }

    const labels = @json($employeeMonthlyLabels ?? []);
    const empCounts = @json($employeeMonthlyCounts ?? []);
    const totalEmployees = {{ isset($totalEmployees) ? (int)$totalEmployees : 0 }};
    const pendingEmployees = {{ isset($pendingEmployees) ? (int)$pendingEmployees : 0 }};
    const totalEvaluators = {{ isset($totalEvaluators) ? (int)$totalEvaluators : 0 }};
    const totalEvaluations = {{ isset($totalEvaluations) ? (int)$totalEvaluations : 0 }};
    const evalLabels = @json($evaluationsMonthlyLabels ?? []);
    const evalCounts = @json($evaluationsMonthlyCounts ?? []);

    // Employees per Month - line chart
    const el1 = document.getElementById('employeesMonthlyChart');
    if(el1){
      new Chart(el1, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: 'Employees',
            data: empCounts,
            fill: true,
            backgroundColor: hexToRgba(green2, 0.15),
            borderColor: green1,
            tension: 0.35,
            pointRadius: 3,
            pointBackgroundColor: green1,
          }]
        },
        options: { ...baseOptions(), maintainAspectRatio: true, aspectRatio: 1 }
      });
    }

    // Approvals Status - doughnut
    const el2 = document.getElementById('approvalsPieChart');
    if(el2){
      const approved = Math.max(totalEmployees - pendingEmployees, 0);
      new Chart(el2, {
        type: 'doughnut',
        data: {
          labels: ['Approved','Pending'],
          datasets: [{
            data: [approved, pendingEmployees],
            backgroundColor: [green2, gold],
            borderColor: [border, border],
            borderWidth: 2,
          }]
        },
        options: {
          plugins: {legend: {position:'bottom'}},
          cutout: '60%',
          maintainAspectRatio: true,
          aspectRatio: 1,
        }
      });
    }

    // Evaluators vs Employees - bar
    const el3 = document.getElementById('rolesPieChart');
    if(el3){
      new Chart(el3, {
        type: 'pie',
        data: {
          labels: ['Employees','Evaluators'],
          datasets: [{
            data: [totalEmployees, totalEvaluators],
            backgroundColor: [green2, gold],
            borderColor: [border, border],
            borderWidth: 2,
          }]
        },
        options: { plugins:{ legend:{ position:'bottom' } }, maintainAspectRatio:true, aspectRatio:1 }
      });
    }

    // Evaluations Trend - sparkline line
    const el4 = document.getElementById('evaluationsMonthlyChart');
    if(el4){
      new Chart(el4, {
        type: 'line',
        data: {
          labels: evalLabels,
          datasets: [{
            label: 'Evaluations',
            data: evalCounts,
            fill: true,
            backgroundColor: hexToRgba(gold, 0.15),
            borderColor: gold,
            tension: 0.35,
            pointRadius: 3,
            pointBackgroundColor: gold,
          }]
        },
        options: { ...baseOptions(), maintainAspectRatio: true, aspectRatio: 1 }
      });
    }

    function baseOptions(){
      return {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: true, labels: { color: text } },
          tooltip: { enabled: true }
        },
        scales: {
          x: { grid: { color: border }, ticks: { color: text } },
          y: { grid: { color: border }, ticks: { color: text }, beginAtZero: true }
        }
      }
    }
    function hexToRgba(hex, alpha){
      const c = hex.replace('#','');
      const bigint = parseInt(c, 16);
      const r = (bigint >> 16) & 255;
      const g = (bigint >> 8) & 255;
      const b = bigint & 255;
      return `rgba(${r},${g},${b},${alpha})`;
    }
  });
</script>
@endsection