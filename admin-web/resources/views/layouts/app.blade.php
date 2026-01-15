<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sleepy Panda - Admin')</title>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --primary-dark: #1a1a2e;
            --secondary-dark: #16213e;
            --card-dark: #1f2937;
            --card-darker: #111827;
            --accent-teal: #14b8a6;
            --accent-red: #ef4444;
            --accent-blue: #3b82f6;
            --accent-purple: #8b5cf6;
            --accent-orange: #f97316;
            --accent-pink: #ec4899;
            --text-primary: #ffffff;
            --text-secondary: #9ca3af;
            --border-color: #374151;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--primary-dark);
            color: var(--text-primary);
            min-height: 100vh;
        }

        .app-wrapper {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: 100%;
        }

        .container {
            display: flex;
            flex: 1;
            margin-top: 0;
            width: 100%;
            position: relative;
        }

        /* Sidebar - hidden by default, muncul saat hamburger diklik */
        .sidebar {
            position: fixed;
            top: 0;
            left: -280px;
            width: 280px;
            height: 100%;
            background-color: var(--card-dark);
            z-index: 999;
            transition: left 0.3s ease;
            padding: 20px;
            overflow-y: auto;
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--border-color);
        }

        .sidebar-close {
            background: none;
            border: none;
            color: var(--text-secondary);
            font-size: 24px;
            cursor: pointer;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .sidebar-close:hover {
            color: var(--text-primary);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 8px;
        }

        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 998;
            display: none;
        }

        .sidebar-overlay.active {
            display: block;
        }

        .sidebar-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .nav-item {
            display: block;
            width: 100%;
            padding: 10px 15px;
            background-color: var(--secondary-dark);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            text-decoration: none;
            font-size: 13px;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .nav-item:hover, .nav-item.active {
            background-color: var(--accent-blue);
            border-color: var(--accent-blue);
        }

        /* Main Content */
        .main-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        /* Header (Navbar) - fix di paling atas layar */
        .app-wrapper > .header {
            position: fixed !important;
            top: 0 !important;
            left: 0 !important;
            right: 0 !important;
            z-index: 1000 !important;
            background-color: var(--secondary-dark) !important;
            padding: 12px 25px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
            border-bottom: 1px solid var(--border-color) !important;
            width: 100% !important;
            box-sizing: border-box !important;
        }

        /* Supaya konten TIDAK KETIBAN navbar */
        .container {
            margin-top: 60px !important;
            padding-top: 0 !important;
            height: calc(100vh - 60px) !important;
            overflow-y: auto !important;
            overflow-x: hidden !important;
        }
        
        /* Pastikan content area juga mulai dari bawah navbar */
        .main-content {
            margin-top: 0 !important;
            padding-top: 0 !important;
            height: 100% !important;
            overflow-y: auto !important;
        }
        
        .content {
            padding: 20px 25px !important;
            margin-top: 0 !important;
            min-height: 100% !important;
        }
        
        /* Pastikan page-title tidak ketiban navbar */
        .page-title {
            font-size: 18px;
            font-weight: 600;
            text-align: center;
            margin-bottom: 20px;
            margin-top: 0 !important;
            padding-top: 0 !important;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-icon {
            background: none;
            border: none;
            color: var(--text-primary);
            font-size: 24px;
            cursor: pointer;
            padding: 5px;
            user-select: none;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo-icon {
            font-size: 28px;
        }

        .logo-text {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .search-bar {
            position: relative;
            margin-left: 20px;
        }

        .search-bar input {
            background-color: var(--card-dark);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 8px 15px 8px 38px;
            color: var(--text-primary);
            width: 200px;
            font-size: 13px;
        }

        .search-bar input::placeholder {
            color: var(--text-secondary);
        }

        .search-icon {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            font-size: 14px;
        }

        .header-right {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            background-color: var(--card-dark);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid var(--border-color);
        }

        .user-greeting {
            font-size: 13px;
            color: var(--text-primary);
        }

        /* Content Area */
        .content {
            padding: 30px;
            flex: 1;
        }

        .page-title {
            font-size: 28px;
            font-weight: bold;
            margin-bottom: 30px;
        }

        /* Cards */
        .card {
            background-color: var(--card-dark);
            border-radius: 10px;
            padding: 15px;
            border: 1px solid var(--border-color);
            margin-bottom: 20px;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background-color: var(--card-dark);
            border-radius: 10px;
            padding: 15px 18px;
            border: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .stat-card .stat-label {
            font-size: 11px;
            color: var(--text-secondary);
            margin-bottom: 8px;
        }

        .stat-card .stat-content {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .stat-icon {
            font-size: 24px;
            color: var(--text-secondary);
        }

        .stat-info h3 {
            font-size: 11px;
            color: var(--text-secondary);
            margin-bottom: 5px;
        }

        .stat-info .value {
            font-size: 24px;
            font-weight: 700;
            color: var(--text-primary);
        }

        /* Charts */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .chart-card {
            background-color: var(--card-dark);
            border-radius: 10px;
            padding: 15px;
            border: 1px solid var(--border-color);
            height: 100%;
        }

        .chart-card .card-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 12px;
        }

        .chart-title {
            font-size: 13px;
            font-weight: 500;
            margin: 0;
            color: var(--text-primary);
        }

        .chart-legend {
            display: flex;
            gap: 12px;
            font-size: 10px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .legend-dot {
            width: 8px;
            height: 8px;
            border-radius: 50%;
        }

        /* Buttons */
        .btn {
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.3s;
        }

        .btn-primary {
            background: #4a90e2;
            color: #ffffff;
        }

        .btn-primary:hover {
            background: #357abd;
        }

        .btn-danger {
            background: #e74c3c;
            color: #ffffff;
        }

        .btn-success {
            background: #27ae60;
            color: #ffffff;
        }

        /* Table */
        .table-container {
            background-color: var(--card-dark);
            border-radius: 10px;
            padding: 15px;
            border: 1px solid var(--border-color);
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table.data-table th {
            text-align: left;
            padding: 10px 12px;
            color: var(--text-secondary);
            font-size: 11px;
            font-weight: 500;
            border-bottom: 1px solid var(--border-color);
        }

        table.data-table td {
            padding: 12px;
            border-bottom: 1px solid var(--border-color);
            font-size: 12px;
        }

        table.data-table tr:hover {
            background-color: rgba(255, 255, 255, 0.02);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        th {
            color: var(--text-secondary);
            font-weight: 500;
            font-size: 11px;
        }

        .status-badge {
            padding: 4px 10px;
            border-radius: 15px;
            font-size: 10px;
            font-weight: 500;
        }

        .status-badge.active,
        .status-active {
            background-color: var(--accent-teal);
            color: white;
        }

        .status-badge.inactive,
        .status-inactive {
            background-color: var(--accent-red);
            color: white;
        }

        /* Forms */
        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #b0b8c4;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            background-color: var(--card-dark);
            border: 1px solid var(--border-color);
            border-radius: 8px;
            color: var(--text-primary);
            font-size: 14px;
        }

        .form-group input::placeholder {
            color: var(--text-secondary);
        }

        /* Buttons */
        .btn-outline-custom {
            border: 1px solid var(--border-color);
            color: var(--text-secondary);
            background: transparent;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 12px;
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-outline-custom:hover {
            border-color: var(--accent-teal);
            color: var(--accent-teal);
        }

        /* Dropdown */
        .dropdown-custom {
            background-color: transparent;
            border: 1px solid var(--border-color);
            border-radius: 6px;
            padding: 6px 14px;
            color: var(--text-primary);
            font-size: 13px;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
        }

        /* Alert Card */
        .alert-card {
            background-color: var(--card-dark);
            border-radius: 10px;
            padding: 12px;
            margin-bottom: 8px;
            display: flex;
            gap: 10px;
        }

        .alert-icon {
            width: 28px;
            height: 28px;
            background-color: rgba(239, 68, 68, 0.2);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--accent-red);
            flex-shrink: 0;
            font-size: 14px;
        }

        .alert-content {
            flex: 1;
        }

        .alert-content .user-id {
            font-size: 11px;
            color: var(--text-secondary);
        }

        .alert-content .alert-details {
            font-size: 10px;
            color: var(--text-secondary);
            margin-top: 3px;
        }

        .alert-time {
            font-size: 9px;
            color: var(--text-secondary);
            text-align: right;
        }

        /* Bootstrap Overrides untuk Dark Theme */
        .dropdown-menu {
            background-color: var(--card-dark) !important;
            border: 1px solid var(--border-color) !important;
            border-radius: 8px !important;
        }

        .dropdown-menu-dark {
            background-color: var(--card-dark) !important;
            border-color: var(--border-color) !important;
        }

        .dropdown-item {
            color: var(--text-primary) !important;
            background-color: transparent !important;
        }

        .dropdown-item:hover,
        .dropdown-item:focus {
            background-color: var(--secondary-dark) !important;
            color: var(--text-primary) !important;
        }

        .dropdown-item.active {
            background-color: var(--accent-blue) !important;
            color: white !important;
        }

        .form-control {
            background-color: var(--card-dark) !important;
            border: 1px solid var(--border-color) !important;
            color: var(--text-primary) !important;
        }

        .form-control:focus {
            background-color: var(--card-dark) !important;
            border-color: var(--accent-blue) !important;
            color: var(--text-primary) !important;
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.25) !important;
        }

        .form-control::placeholder {
            color: var(--text-secondary) !important;
        }

        .table {
            color: var(--text-primary) !important;
        }

        .table-responsive {
            background-color: transparent !important;
        }

        /* Pastikan body dan content menggunakan dark background */
        body {
            background-color: var(--primary-dark) !important;
        }

        .content {
            background-color: var(--primary-dark) !important;
        }

        .main-content {
            background-color: var(--primary-dark) !important;
        }

        @media (max-width: 768px) {
            .search-bar {
                display: none;
            }
            
            .main-content {
                padding: 15px;
            }
        }
    </style>

    @yield('styles')
    @stack('styles')
</head>
<body>
    <div class="app-wrapper">
        <!-- NAVBAR PALING ATAS -->
        <header class="header">
            <div class="header-left">
                <div class="menu-icon" id="menuToggle">☰</div>
                <div class="logo">
                    <span class="logo-icon">🐼</span>
                    <span class="logo-text">Sleepy Panda</span>
                </div>
            </div>
            <div class="search-bar">
                <span class="search-icon">🔍</span>
                <input type="text" placeholder="Search">
            </div>
            <div class="header-right">
                <div class="user-avatar">👤</div>
                <div class="user-greeting">Halo, {{ Auth::user()->name ?? 'Anthony' }}</div>
            </div>
        </header>

        <!-- OVERLAY UNTUK SIDEBAR -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- SIDEBAR + KONTEN DI BAWAH NAVBAR -->
        <div class="container">
            <!-- Sidebar (hidden by default, muncul kalau hamburger di-klik) -->
            <aside class="sidebar" id="sidebar">
                <div class="sidebar-header">
                    <span class="sidebar-title">Admin Site</span>
                    <button class="sidebar-close" id="sidebarClose">&times;</button>
                </div>
                <ul class="sidebar-menu">
                    <li><a href="{{ route('dashboard') }}" class="nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">Dashboard</a></li>
                    <li><a href="{{ route('report') }}" class="nav-item {{ request()->routeIs('report') ? 'active' : '' }}">Jurnal</a></li>
                    <li><a href="{{ route('report') }}" class="nav-item {{ request()->routeIs('report') ? 'active' : '' }}">Report</a></li>
                    <li><a href="{{ route('users.index') }}" class="nav-item {{ request()->routeIs('users.*') ? 'active' : '' }}">Database User</a></li>
                    <li><a href="{{ route('insomnia') }}" class="nav-item {{ request()->routeIs('insomnia') ? 'active' : '' }}">Alert Insomnia</a></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="nav-item" style="width: 100%; text-align: center; border: none; background: none; cursor: pointer;">Logout</button>
                        </form>
                    </li>
                </ul>
            </aside>

            <!-- Main Content -->
            <main class="main-content">
                <div class="content">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        // Sidebar Toggle
        const menuToggle = document.getElementById('menuToggle');
        const sidebar = document.getElementById('sidebar');
        const sidebarOverlay = document.getElementById('sidebarOverlay');
        const sidebarClose = document.getElementById('sidebarClose');

        menuToggle.addEventListener('click', () => {
            sidebar.classList.add('active');
            sidebarOverlay.classList.add('active');
        });

        sidebarClose.addEventListener('click', () => {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });

        sidebarOverlay.addEventListener('click', () => {
            sidebar.classList.remove('active');
            sidebarOverlay.classList.remove('active');
        });

        // Close sidebar when clicking nav items (optional, untuk mobile)
        const navItems = document.querySelectorAll('.nav-item');
        navItems.forEach(item => {
            item.addEventListener('click', function() {
                // Only close on mobile/small screens
                if (window.innerWidth < 768) {
                    sidebar.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                }
            });
        });
    </script>

    @yield('scripts')
    @stack('scripts')
</body>
</html>