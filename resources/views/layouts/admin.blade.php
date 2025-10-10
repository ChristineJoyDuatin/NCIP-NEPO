<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Admin Dashboard')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/ncip_logo.jpg') }}" type="image/jpeg">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet"/>
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Custom Styles --> 
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" /> 
  {{-- <!-- Bootstrap CSS --> 
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">  --}}
  <!-- Chart.js (Optional) --> 
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script> 
  <!-- Alpine.js (Optional) --> 
  <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome 6 -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">


</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar" id="sidebar">
    <div class="logo">
      <img src="{{ asset('images/ncip logo.png') }}" alt="NCIP Logo">
      <h5>Central Luzon,<br>Nueva Ecija</h5>
    </div>
    
    <div class="nav-menu">
      <ul>
        <li>
          <a href="{{ route('admin.dashboard') }}" 
             class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" 
             data-title="Dashboard">
            <i class="fas fa-chart-pie"></i><span>Dashboard</span>
          </a>
        </li>
        <li>
          <a href="{{ route('ip_records.index') }}" 
             class="{{ request()->routeIs('ip_records.*') ? 'active' : '' }}" 
             data-title="IP Record">
            <i class="fas fa-folder-open"></i><span>IP Record</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.applicants.index') }}" 
             class="{{ request()->routeIs('admin.applicants.*') ? 'active' : '' }}" 
             data-title="Applicant">
            <i class="fas fa-users"></i><span>Applicant</span>
          </a>
        </li>
       <li>
         <a href="{{ route('admin.news.index') }}" 
            class="{{ request()->routeIs('admin.news.*') ? 'active' : '' }}" 
            data-title="Content">
            <i class="fas fa-file-alt"></i><span>Content</span>
         </a>
       </li>

        <li>
          <a href="{{ route('admin.accounts.index') }}" 
             class="{{ request()->routeIs('admin.accounts.*') ? 'active' : '' }}" 
             data-title="Accounts">
            <i class="fas fa-user-shield"></i><span>Accounts</span>
          </a>
        </li>
          <li>
          <a href="{{ route('admin.audit_trail.index') }}" 
             class="{{ request()->routeIs('admin.audit_trail.*') ? 'active' : '' }}" 
             data-title="Audit Trail">
            <i class="fas fa-clipboard-list"></i><span>Audit Trail</span>
          </a>
        </li>
        <li>
          <a href="{{ route('admin.archive.ip_records') }}" 
             class="{{ request()->routeIs('admin.archive.*') ? 'active' : '' }}" 
             data-title="Archive">
            <i class="fas fa-archive"></i><span>Archive</span>
          </a>
        </li>
      </ul>
    </div>

  <!-- User Profile -->
    <div class="user-profile">
    <img src="{{ Auth::user()->profile_picture 
                ? asset('storage/' . Auth::user()->profile_picture) 
                : asset('images/adminprofile.png') }}"  alt="Admin Profile">
        
    <div class="user-info">
        <strong>{{ Auth::user()->name }}</strong>
        <span>{{ ucfirst(Auth::user()->role) }}</span>
    </div>
    </div>


    <!-- Logout -->
    <div class="logout">
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">
          <i class="fas fa-sign-out-alt"></i><span>Log Out</span>
        </button>
      </form>
    </div>
  </div>

  <!-- Wrapper -->
  <div class="wrapper">
    <!-- Topbar -->
    <div class="topbar" id="topbar">
      <div class="hamburger" onclick="toggleSidebar()"><i class="fas fa-bars"></i></div>
      <h2>@yield('title', 'Dashboard')</h2>
    </div>

    <!-- Main -->
    <div class="main" id="mainContent">
      <div class="container-fluid">
        @yield('content')
      </div>
    </div>
  </div>

  <!-- Scripts -->
  <script>
    function toggleSidebar() {
      document.getElementById("sidebar").classList.toggle("active");
    }
  </script>
  <!-- Bootstrap JS Bundle (Fix for Actions / Dropdowns / Modals) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
