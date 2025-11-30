<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Admin') - Employee Evaluation</title>
  <link rel="icon" type="image/png" href="{{ asset('images/minsu-logo.png') }}">
  <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
</head>
<body class="master-layout">
  <!-- Top Bar -->
  <header class="topbar">
    @php($currentUser = auth()->user())
    <div class="topbar-content">
      <div class="topbar-logo">
        <img src="{{ asset('images/minsu-logo.png') }}" alt="MINSU Logo" width="40" height="40" style="border-radius:50%;object-fit:cover;border:2px solid #c8a200">
        <div class="topbar-branding">
          <div class="topbar-title">Employee Job Evaluation Tool</div>
          <div class="topbar-subtitle">Mindoro State University</div>
        </div>
      </div>
      <div class="topbar-actions">
        @if($currentUser)
          <div class="topbar-user">
            @if($currentUser->profile_photo_url)
              <img src="{{ $currentUser->profile_photo_url }}" alt="{{ $currentUser->name }} avatar">
            @else
              <div class="topbar-user-avatar">{{ strtoupper(substr($currentUser->name, 0, 1)) }}</div>
            @endif
            <div>
              <span>{{ $currentUser->name }}</span>
              <small>{{ ucfirst($currentUser->role ?? 'Admin') }}</small>
            </div>
          </div>
        @endif
        <a href="/logout" class="topbar-logout">Logout</a>
      </div>
    </div>
  </header>

  <div class="master-wrapper">
    <!-- Sidebar -->
    <aside class="unified-sidebar">
      <nav class="sidebar-nav">
        <a href="{{ route('admin.dashboard') }}" class="sidebar-item @if(request()->routeIs('admin.dashboard')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">Dashboard</span>
        </a>

        <a href="{{ route('admin.employees') }}" class="sidebar-item @if(request()->routeIs('admin.employees*') || request()->routeIs('admin.add-employee')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M23 21V19C22.9993 18.1137 22.7044 17.2528 22.1614 16.5523C21.6184 15.8519 20.8581 15.3516 20 15.13" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16 3.13C16.8604 3.35031 17.623 3.85071 18.1676 4.55232C18.7122 5.25392 19.0078 6.11683 19.0078 7.005C19.0078 7.89318 18.7122 8.75608 18.1676 9.45769C17.623 10.1593 16.8604 10.6597 16 10.88" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">Employees</span>
        </a>

        <a href="{{ route('admin.pending') }}" class="sidebar-item @if(request()->routeIs('admin.pending')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M12 12C13.6569 12 15 10.6569 15 9C15 7.34315 13.6569 6 12 6C10.3431 6 9 7.34315 9 9C9 10.6569 10.3431 12 12 12Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M19 21V19C19 17.9391 18.5786 16.9217 17.8284 16.1716C17.0783 15.4214 16.0609 15 15 15H9C7.93913 15 6.92172 15.4214 6.17157 16.1716C5.42143 16.9217 5 17.9391 5 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M4 4H20V8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M4 8V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">Pending Accounts</span>
          @if(isset($pendingEmployees) && $pendingEmployees > 0)
            <span class="sidebar-badge">{{ $pendingEmployees }}</span>
          @endif
        </a>

        <a href="{{ route('admin.evaluators') }}" class="sidebar-item @if(request()->routeIs('admin.evaluators*')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16 21V5C16 4.46957 15.7893 3.96086 15.4142 3.58579C15.0391 3.21071 14.5304 3 14 3H10C9.46957 3 8.96086 3.21071 8.58579 3.58579C8.21071 3.96086 8 4.46957 8 5V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16 7H20C20.5304 7 21.0391 7.21071 21.4142 7.58579C21.7893 7.96086 22 8.46957 22 9V19C22 19.5304 21.7893 20.0391 21.4142 20.4142C21.0391 20.7893 20.5304 21 20 21H16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M8 7H4C3.46957 7 2.96086 7.21071 2.58579 7.58579C2.21071 7.96086 2 8.46957 2 9V19C2 19.5304 2.21071 20.0391 2.58579 20.4142C2.96086 20.7893 3.46957 21 4 21H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">Evaluators</span>
        </a>

        <a href="{{ route('admin.evaluations') }}" class="sidebar-item @if(request()->routeIs('admin.evaluations*')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V8L14 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M14 2V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16 13H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16 17H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10 9H9H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">Evaluations</span>
        </a>

        <a href="#" class="sidebar-item @if(request()->routeIs('admin.reports*')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 3V21H21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M18 9L13 14L9 10L3 16" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">Reports</span>
        </a>
      </nav>
    </aside>

    <!-- Content Area -->
    <main class="content-area">
      <div class="content-header">
        <h1 class="content-title">@yield('page-title', 'Dashboard')</h1>
      </div>
      <div class="content-body">
        @yield('content')
      </div>
    </main>
  </div>

  @yield('scripts')
</body>
</html>
