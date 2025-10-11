<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Staff Dashboard')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="{{ asset('images/ncip_logo.jpg') }}" type="image/jpeg">
    <link rel="icon" href="{{ asset('images/favicon.png') }}" type="image/png">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;600&display=swap" rel="stylesheet"/>
  <!-- FontAwesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <!-- Custom Styles --> 
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}"> 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" /> 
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
          <a href="{{ route('staff.profile') }}" 
             class="{{ request()->routeIs('staff.profile') ? 'active' : '' }}" 
             data-title="Profile">
            <i class="fas fa-user"></i><span>Profile</span>
          </a>
        </li>
        <li>
          <a href="{{ route('staff.review') }}" 
             class="{{ request()->routeIs('staff.review') ? 'active' : '' }}" 
             data-title="Review Applications">
            <i class="fas fa-tasks"></i><span>Review Applications</span>
          </a>
        </li>
      </ul>
    </div>

  <!-- User Profile -->
    <div class="user-profile">
    @php $staff = Auth::user(); @endphp
    <img src="{{ $staff && $staff->profile_picture 
                ? asset('storage/' . $staff->profile_picture) 
                : asset('images/adminprofile.png') }}"  alt="Staff Profile">
        
    <div class="user-info">
        <strong>{{ $staff->name ?? 'Staff Name' }}</strong>
        <span>{{ ucfirst($staff->role ?? 'Staff') }}</span>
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
