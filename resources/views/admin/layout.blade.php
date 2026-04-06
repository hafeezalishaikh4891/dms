<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel' }} - UITU DMS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #3498db;
        }
        
        body {
            background: #f5f6fa;
        }
        
        .sidebar {
            background: var(--primary-color);
            min-height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            z-index: 100;
            padding-top: 20px;
        }
        
        .sidebar-brand {
            padding: 20px;
            text-align: center;
            color: white;
            font-weight: 700;
            font-size: 1.3rem;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand-logo {
            display: block;
            max-height: 80px;
            width: auto;
            object-fit: contain;
            margin-bottom: 10px;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.2));
        }

        .sidebar-brand-text {
            font-size: 0.95rem;
            color: white;
            letter-spacing: 0.5px;
        }
        
        .sidebar-nav {
            padding: 0;
            margin: 0;
            list-style: none;
        }
        
        .sidebar-nav li a {
            display: block;
            padding: 12px 20px;
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 3px solid transparent;
        }
        
        .sidebar-nav li a:hover,
        .sidebar-nav li a.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--secondary-color);
        }
        
        .main-content {
            margin-left: 260px;
            padding: 20px;
        }
        
        .navbar {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        
        .page-header {
            margin-bottom: 30px;
        }
        
        .page-header h1 {
            color: var(--primary-color);
            font-weight: 700;
        }
        
        .card {
            border: none;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border-radius: 10px;
        }
        
        .table {
            background: white;
        }
        
        .badge {
            padding: 6px 12px;
            font-weight: 600;
        }
        
        .status-active {
            background: #28a745;
            color: white;
        }
        
        .status-inactive {
            background: #dc3545;
            color: white;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
                min-height: auto;
            }
            
            .main-content {
                margin-left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <img src="{{ asset('images/logo.png') }}" alt="UIT University Logo" class="sidebar-brand-logo">
            <div class="sidebar-brand-text">UITU DMS</div>
        </div>
        <nav>
            <ul class="sidebar-nav">
                <li>
                    <a href="{{ route('admin.dashboard') }}" class="@if(request()->routeIs('admin.dashboard')) active @endif">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.users.index') }}" class="@if(request()->routeIs('admin.users.*')) active @endif">
                        <i class="bi bi-people"></i> Users
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.roles.index') }}" class="@if(request()->routeIs('admin.roles.*')) active @endif">
                        <i class="bi bi-shield-check"></i> Roles
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.departments.index') }}" class="@if(request()->routeIs('admin.departments.*')) active @endif">
                        <i class="bi bi-building"></i> Departments
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.document-types.index') }}" class="@if(request()->routeIs('admin.document-types.*')) active @endif">
                        <i class="bi bi-tags"></i> Document Types
                    </a>
                </li>
                <li>
                    <a href="{{ route('admin.audit-logs') }}" class="@if(request()->routeIs('admin.audit-logs')) active @endif">
                        <i class="bi bi-clock-history"></i> Audit Logs
                    </a>
                </li>
                <li>
                    <a href="{{ route('dashboard') }}">
                        <i class="bi bi-house"></i> Back to App
                    </a>
                </li>
                <li style="margin-top: 40px; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 20px;">
                    <form action="{{ route('logout') }}" method="POST" style="margin: 0;">
                        @csrf
                        <button type="submit" class="btn btn-link" style="padding: 12px 20px; color: rgba(255,255,255,0.7); text-decoration: none; width: 100%; text-align: left;">
                            <i class="bi bi-box-arrow-right"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Navbar -->
        <nav class="navbar navbar-expand-lg navbar-light mb-4">
            <div class="container-fluid">
                <span class="navbar-text">
                    <i class="bi bi-person-circle"></i> {{ Auth::user()->name }} ({{ Auth::user()->roles->first()?->name ?? 'No Role' }})
                </span>
            </div>
        </nav>

        <!-- Alerts -->
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <strong>Errors:</strong>
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Page Content -->
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
