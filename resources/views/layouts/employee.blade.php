<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Employee') - Employee Evaluation</title>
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
              <small>{{ ucfirst($currentUser->role ?? 'Employee') }}</small>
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
        <a href="{{ route('employee.dashboard') }}" class="sidebar-item @if(request()->routeIs('employee.dashboard')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M3 9L12 2L21 9V20C21 20.5304 20.7893 21.0391 20.4142 21.4142C20.0391 21.7893 19.5304 22 19 22H5C4.46957 22 3.96086 21.7893 3.58579 21.4142C3.21071 21.0391 3 20.5304 3 20V9Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9 22V12H15V22" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">Dashboard</span>
        </a>
        <a href="{{ route('employee.evaluations') }}" class="sidebar-item @if(request()->routeIs('employee.evaluations*')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14 2H6C5.46957 2 4.96086 2.21071 4.58579 2.58579C4.21071 2.96086 4 3.46957 4 4V20C4 20.5304 4.21071 21.0391 4.58579 21.4142C4.96086 21.7893 5.46957 22 6 22H18C18.5304 22 19.0391 21.7893 19.4142 21.4142C19.7893 21.0391 20 20.5304 20 20V8L14 2Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M14 2V8H20" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16 13H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M16 17H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10 9H9H8" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">My Evaluations</span>
        </a>
        <a href="{{ route('employee.notifications') }}" class="sidebar-item @if(request()->routeIs('employee.notifications')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 8C18 6.4087 17.3679 4.88258 16.2426 3.75736C15.1174 2.63214 13.5913 2 12 2C10.4087 2 8.88258 2.63214 7.75736 3.75736C6.63214 4.88258 6 6.4087 6 8C6 15 3 17 3 17H21C21 17 18 15 18 8Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M13.73 21C13.5542 21.3031 13.3019 21.5547 12.9982 21.7295C12.6946 21.9044 12.3504 21.9965 12 21.9965C11.6496 21.9965 11.3054 21.9044 11.0018 21.7295C10.6982 21.5547 10.4458 21.3031 10.27 21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">Notifications</span>
        </a>
        <a href="{{ route('employee.profile') }}" class="sidebar-item @if(request()->routeIs('employee.profile')) active @endif">
          <svg class="sidebar-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17 21V19C17 17.9391 16.5786 16.9217 15.8284 16.1716C15.0783 15.4214 14.0609 15 13 15H5C3.93913 15 2.92172 15.4214 2.17157 16.1716C1.42143 16.9217 1 17.9391 1 19V21" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M9 11C11.2091 11 13 9.20914 13 7C13 4.79086 11.2091 3 9 3C6.79086 3 5 4.79086 5 7C5 9.20914 6.79086 11 9 11Z" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
          </svg>
          <span class="sidebar-label">Profile</span>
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
