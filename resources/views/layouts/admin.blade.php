<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin') - Employee Evaluation</title>
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
  <style>
    .admin-wrapper{display:flex;min-height:100vh}
    .brand-bar{background:linear-gradient(90deg, #0b6b3a, #0f9d58);color:#fff;border-bottom:4px solid #c8a200}
    .brand-bar .container{max-width:1100px;margin:0 auto;padding:10px 20px;display:flex;justify-content:space-between;align-items:center}
    .brand-title{font-weight:800;letter-spacing:.2px}
    .brand-sub{opacity:.9}
    .admin-main{flex:1;padding:28px;background:#f8fafc}
  </style>
</head>
<body>
  <div class="brand-bar">
    <div class="container">
      <div>
        <div class="brand-title">Employee Job Evaluation Tool</div>
        <div class="brand-sub">Mindoro State University</div>
      </div>
      <div>
        <span style="background:#c8a200;color:#0b1a10;padding:6px 10px;border-radius:999px;font-weight:700">Admin Panel</span>
      </div>
    </div>
  </div>
  <div class="admin-wrapper">
    <aside class="admin-sidebar">
      <div>
        <h2>EvalTool Admin</h2>
        <nav class="admin-nav">
          <a href="{{ route('admin.dashboard') }}" @if(request()->routeIs('admin.dashboard')) class="active" @endif>Dashboard</a>
          <a href="{{ route('admin.employees') }}" @if(request()->routeIs('admin.employees')||request()->routeIs('admin.employees.create')) class="active" @endif>
            Employees
            @if(isset($pendingEmployees) && $pendingEmployees > 0)
              <span class="badge">{{ $pendingEmployees }}</span>
            @endif
          </a>
          <a href="{{ route('admin.evaluators') }}" @if(request()->routeIs('admin.evaluators')||request()->routeIs('admin.evaluators.create')) class="active" @endif>Evaluators</a>
          <a href="{{ route('admin.evaluations') }}" @if(request()->routeIs('admin.evaluations')) class="active" @endif>Evaluations</a>
          <a href="#" @if(request()->routeIs('admin.reports')) class="active" @endif>Reports</a>
        </nav>

        {{-- Pending accounts quick card removed per request --}}
      </div>
      <div>
        <a href="/logout" class="btn btn-secondary" style="display:block;text-align:center">Logout</a>
      </div>
    </aside>

    <main class="admin-main">
      <header style="margin-bottom:18px">
        <h1 style="margin:0;font-size:22px;color:#0b6b3a;border-left:6px solid #c8a200;padding-left:10px">@yield('page-title')</h1>
      </header>

      <section>
        @yield('content')
      </section>
    </main>
  </div>

  @yield('scripts')
</body>
</html>
