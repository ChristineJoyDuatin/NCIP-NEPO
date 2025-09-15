<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Staff Dashboard')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- CSS -->
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <!-- Hamburger Toggle -->
    <div class="hamburger" onclick="toggleSidebar()">
        <i class="fas fa-bars"></i>
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="logo">
            <img src="{{ asset('images/ncip logo.png') }}" alt="NCIP Logo">
            <h4>Central Luzon,<br>Nueva Ecija</h4>
        </div>

        <ul class="nav">
            <li class="{{ request()->routeIs('staff.profile') ? 'active' : '' }}">
                <a href="{{ route('staff.profile') }}">
                    <i class="fas fa-user"></i> Profile
                </a>
            </li>
            <li class="{{ request()->routeIs('staff.review') ? 'active' : '' }}">
                <a href="{{ route('staff.review') }}">
                    <i class="fas fa-tasks"></i> Review Application
                </a>
            </li>
        </ul>

        <div class="logout">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">
                    <i class="fas fa-sign-out-alt"></i> Log Out
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main" id="mainContent">
        <div class="topbar-wrapper">
            <div class="topbar d-flex justify-content-between align-items-center">
                <h2>@yield('title', 'Dashboard')</h2>
                <div class="profile d-flex align-items-center gap-2">
                    @php
                        $staff = Auth::user();
                    @endphp
                    <img src="{{ $staff && $staff->profile_picture 
                        ? asset('storage/' . $staff->profile_picture) 
                        : asset('assets/images/default.png') }}"
                         class="rounded-circle" width="40" height="40" alt="Profile">
                    <div>
                        <strong>{{ $staff->name ?? 'Staff Name' }}</strong><br>
                        <span>{{ ucfirst($staff->role ?? 'Staff') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="content-wrapper p-3">
            @yield('content')
        </div>
    </div>

    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const main = document.getElementById('mainContent');
            sidebar.classList.toggle('active');
            main.classList.toggle('shifted');
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
