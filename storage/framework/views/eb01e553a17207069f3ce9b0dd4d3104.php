<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Professional Document Management System for institutional document organization and control">
    <meta name="keywords" content="Document Management, DMS, Campus Document System, UITU">
    <meta name="author" content="Hafeez Ali">
    <meta name="creator" content="Hafeez Ali">
    <meta name="copyright" content="© 2026 UITU DMS. Created by Hafeez Ali">
    <meta property="og:title" content="UITU DMS - Document Management System">
    <meta property="og:description" content="Empowering Campus Documentation Excellence">
    <meta name="theme-color" content="#0f1c2e">
    <title><?php echo $__env->yieldContent('title', 'UITU DMS — Document Management System'); ?></title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        /* ===== DESIGN TOKENS ===== */
        :root {
            /* Core Palette */
            --navy:          #0f1c2e;
            --navy-mid:      #1a2f4a;
            --navy-light:    #243d5c;
            --accent:        #c8a94a;       /* warm gold */
            --accent-light:  #e8c96a;
            --accent-glow:   rgba(200,169,74,0.15);
            --surface:       #ffffff;
            --surface-alt:   #f4f6f9;
            --border:        #e2e6ed;
            --text-primary:  #0f1c2e;
            --text-secondary:#52677f;
            --text-muted:    #8fa0b4;
            --success:       #1e8a5e;
            --success-bg:    #edfaf4;
            --danger:        #c0392b;
            --danger-bg:     #fdf2f0;
            --warning:       #d68910;
            --warning-bg:    #fefae8;

            /* Sidebar */
            --sidebar-w:     240px;
            --sidebar-w-collapsed: 0px;

            /* Typography */
            --font-display: 'DM Serif Display', Georgia, serif;
            --font-body:    'Plus Jakarta Sans', 'Segoe UI', sans-serif;

            /* Spacing */
            --navbar-h:     58px;
            --radius:       10px;
            --radius-sm:    6px;
            --shadow-sm:    0 1px 4px rgba(15,28,46,0.07);
            --shadow-md:    0 4px 16px rgba(15,28,46,0.10);
            --shadow-lg:    0 8px 32px rgba(15,28,46,0.14);
        }

        /* ===== RESET & BASE ===== */
        *, *::before, *::after { box-sizing: border-box; }

        html { scroll-behavior: smooth; }

        body {
            font-family: var(--font-body);
            font-size: 0.9375rem;
            line-height: 1.6;
            background: var(--surface-alt);
            color: var(--text-primary);
            overflow-x: hidden;
        }

        /* ===== TYPOGRAPHY ===== */
        h1, h2, h3 {
            font-family: var(--font-display);
            line-height: 1.2;
            color: var(--navy);
        }
        h1 { font-size: clamp(1.5rem, 3vw, 2rem); }
        h2 { font-size: clamp(1.25rem, 2.5vw, 1.625rem); }
        h3 { font-size: clamp(1.1rem, 2vw, 1.25rem); }
        h4, h5, h6 { font-family: var(--font-body); font-weight: 700; color: var(--navy); }
        h4 { font-size: 1.0625rem; }
        h5 { font-size: 0.9375rem; }
        h6 { font-size: 0.875rem; }

        .page-heading {
            font-family: var(--font-display);
            font-size: clamp(1.25rem, 2.5vw, 1.625rem);
            color: var(--navy);
            margin-bottom: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.625rem;
        }
        .page-subheading {
            font-size: 0.8125rem;
            color: var(--text-muted);
            margin-bottom: 0;
        }
        .section-heading {
            font-size: 1rem;
            font-weight: 700;
            color: var(--navy);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .label-uppercase {
            font-size: 0.6875rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--text-muted);
            font-weight: 700;
            display: block;
            margin-bottom: 0.25rem;
        }
        .stat-value {
            font-family: var(--font-display);
            font-size: 1.75rem;
            color: var(--navy);
            line-height: 1;
        }
        .stat-label {
            font-size: 0.6875rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--text-muted);
            font-weight: 600;
        }
        .document-code {
            font-family: 'Courier New', monospace;
            font-weight: 700;
            color: var(--accent);
            background: var(--accent-glow);
            padding: 0.125rem 0.375rem;
            border-radius: 4px;
        }
        .file-icon { font-size: 2.75rem; color: var(--accent); }

        /* Utility */
        .font-xs    { font-size: 0.6875rem !important; }
        .font-small { font-size: 0.8125rem !important; }
        .font-normal{ font-size: 0.9375rem !important; }
        .text-label { font-size: 0.6875rem; color: var(--text-muted); font-weight: 600; }
        .text-small-muted { font-size: 0.8125rem; color: var(--text-muted); }

        /* ===== NAVBAR ===== */
        .navbar {
            background: var(--navy);
            height: var(--navbar-h);
            padding: 0 1.25rem;
            border-bottom: 2px solid var(--accent);
            position: sticky;
            top: 0;
            z-index: 1050;
            box-shadow: var(--shadow-md);
        }

        .navbar-brand {
            font-family: var(--font-display);
            font-size: 1.3rem;
            color: var(--surface) !important;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .navbar-brand .brand-accent {
            color: var(--accent);
        }
        .navbar-brand .brand-dot {
            width: 6px; height: 6px;
            background: var(--accent);
            border-radius: 50%;
            display: inline-block;
            margin-bottom: 2px;
        }

        .navbar-logo {
            height: 32px;
            width: auto;
            margin-right: 0.5rem;
            object-fit: contain;
        }

        /* Sidebar toggle button (top-left, visible on mobile) */
        .sidebar-toggle-btn {
            display: none;
            background: none;
            border: none;
            color: white;
            font-size: 1.25rem;
            padding: 0.25rem 0.5rem;
            margin-right: 0.5rem;
            cursor: pointer;
            border-radius: var(--radius-sm);
            transition: background 0.15s;
        }
        .sidebar-toggle-btn:hover { background: rgba(255,255,255,0.12); }

        /* User menu */
        .user-menu-btn {
            background: rgba(255,255,255,0.08);
            border: 1px solid rgba(255,255,255,0.15);
            color: white;
            border-radius: var(--radius-sm);
            padding: 0.375rem 0.875rem;
            font-size: 0.875rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.15s;
            cursor: pointer;
        }
        .user-menu-btn:hover { background: rgba(255,255,255,0.16); color: white; }
        .user-menu-btn::after { display: none; } /* remove Bootstrap caret */
        .user-menu-btn .user-avatar {
            width: 28px; height: 28px;
            background: var(--accent);
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-size: 0.75rem;
            font-weight: 700;
            color: var(--navy);
            flex-shrink: 0;
        }

        .dropdown-menu {
            border: none;
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            padding: 0.5rem;
            min-width: 200px;
            background: var(--surface);
            margin-top: 0.5rem !important;
        }
        .dropdown-item {
            padding: 0.6rem 0.875rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: var(--text-primary);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: background 0.15s, color 0.15s;
        }
        .dropdown-item:hover {
            background: var(--surface-alt);
            color: var(--navy);
        }
        .dropdown-item.text-danger:hover { background: var(--danger-bg); color: var(--danger); }
        .dropdown-divider { margin: 0.25rem 0; border-color: var(--border); }

        /* ===== BREADCRUMB ===== */
        .breadcrumb-section {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            padding: 0.625rem 1.5rem;
        }
        .breadcrumb {
            margin-bottom: 0;
            font-size: 0.8125rem;
            --bs-breadcrumb-divider-color: var(--text-muted);
        }
        .breadcrumb-item a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 500;
        }
        .breadcrumb-item a:hover { color: var(--navy); text-decoration: underline; }
        .breadcrumb-item.active { color: var(--text-secondary); font-weight: 500; }
        .breadcrumb-item + .breadcrumb-item::before { color: var(--text-muted); }

        /* ===== LAYOUT ===== */
        .app-body {
            display: flex;
            min-height: calc(100vh - var(--navbar-h));
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: var(--sidebar-w);
            flex-shrink: 0;
            background: var(--navy);
            min-height: calc(100vh - var(--navbar-h));
            display: flex;
            flex-direction: column;
            padding: 1rem 0.75rem 1.5rem;
            position: sticky;
            top: var(--navbar-h);
            height: calc(100vh - var(--navbar-h));
            overflow-y: auto;
            overflow-x: hidden;
            transition: transform 0.28s cubic-bezier(.4,0,.2,1), width 0.28s;
            scrollbar-width: thin;
            scrollbar-color: var(--navy-light) transparent;
        }
        .sidebar::-webkit-scrollbar { width: 4px; }
        .sidebar::-webkit-scrollbar-thumb { background: var(--navy-light); border-radius: 4px; }

        .sidebar .nav-link {
            display: flex;
            align-items: center;
            gap: 0.625rem;
            padding: 0.6rem 0.875rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: rgba(255,255,255,0.65) !important;
            border-radius: var(--radius-sm);
            text-decoration: none;
            transition: background 0.15s, color 0.15s;
            margin-bottom: 2px;
            white-space: nowrap;
        }
        .sidebar .nav-link i {
            font-size: 1rem;
            width: 1.1rem;
            text-align: center;
            flex-shrink: 0;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: rgba(255,255,255,0.95) !important;
        }
        .sidebar .nav-link.active {
            background: var(--accent-glow);
            color: var(--accent) !important;
            font-weight: 600;
        }
        .sidebar .nav-link.active i { color: var(--accent); }

        .sidebar-section-label {
            font-size: 0.625rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            font-weight: 700;
            color: rgba(255,255,255,0.3);
            padding: 0.5rem 0.875rem 0.25rem;
            margin-top: 0.5rem;
        }
        .sidebar-divider {
            border: none;
            border-top: 1px solid rgba(255,255,255,0.08);
            margin: 0.5rem 0;
        }

        /* Sidebar overlay (mobile) */
        .sidebar-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,28,46,0.55);
            z-index: 1039;
            backdrop-filter: blur(2px);
        }

        /* ===== CONTENT WRAPPER ===== */
        .content-wrapper {
            flex: 1;
            min-width: 0;
            padding: 1.75rem 2rem;
        }

        /* ===== ALERTS ===== */
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .alert {
            border: none;
            border-left: 4px solid;
            border-radius: var(--radius-sm);
            font-size: 0.875rem;
            padding: 0.875rem 1rem;
            margin-bottom: 1.25rem;
            display: flex;
            align-items: flex-start;
            gap: 0.625rem;
            animation: slideIn 0.3s ease;
        }
        .alert i { font-size: 1rem; flex-shrink: 0; margin-top: 1px; }
        .alert-success {
            border-left-color: var(--success);
            background: var(--success-bg);
            color: #145c3e;
        }
        .alert-danger {
            border-left-color: var(--danger);
            background: var(--danger-bg);
            color: #8b1c13;
        }
        .alert-warning {
            border-left-color: var(--warning);
            background: var(--warning-bg);
            color: #7d5208;
        }

        /* ===== CARDS ===== */
        .card {
            border: 1px solid var(--border);
            border-radius: var(--radius);
            box-shadow: var(--shadow-sm);
            margin-bottom: 1.5rem;
            background: var(--surface);
        }
        .card-header {
            background: var(--navy);
            color: white;
            border: none;
            border-radius: var(--radius) var(--radius) 0 0 !important;
            padding: 0.875rem 1.25rem;
            font-weight: 600;
            font-size: 0.9375rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .card-header i { color: var(--accent); }
        .card-body { padding: 1.25rem; }

        /* ===== STAT CARD ===== */
        .stat-card {
            background: var(--surface);
            padding: 1.25rem 1.5rem;
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-sm);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: box-shadow 0.2s, transform 0.2s;
        }
        .stat-card:hover { box-shadow: var(--shadow-md); transform: translateY(-1px); }
        .stat-card .stat-icon {
            width: 48px; height: 48px;
            background: var(--accent-glow);
            border-radius: var(--radius);
            display: flex; align-items: center; justify-content: center;
            font-size: 1.375rem;
            color: var(--accent);
            flex-shrink: 0;
        }
        .stat-card .stat-info { min-width: 0; }
        .stat-card h6 {
            color: var(--text-muted);
            font-size: 0.6875rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            margin-bottom: 0.25rem;
            font-weight: 700;
        }
        .stat-card .stat-value {
            font-family: var(--font-display);
            font-size: 1.5rem;
            color: var(--navy);
            line-height: 1;
            margin-top: 0;
        }

        /* ===== BUTTONS ===== */
        .btn {
            font-family: var(--font-body);
            font-weight: 600;
            font-size: 0.875rem;
            border-radius: var(--radius-sm);
            padding: 0.5rem 1.125rem;
            transition: all 0.18s;
        }
        .btn-primary {
            background: var(--navy);
            border-color: var(--navy);
            color: white;
        }
        .btn-primary:hover, .btn-primary:focus {
            background: var(--navy-light);
            border-color: var(--navy-light);
            color: white;
            box-shadow: 0 0 0 3px rgba(15,28,46,0.18);
        }
        .btn-accent {
            background: var(--accent);
            border-color: var(--accent);
            color: var(--navy);
            font-weight: 700;
        }
        .btn-accent:hover { background: var(--accent-light); border-color: var(--accent-light); color: var(--navy); }
        .btn-outline-primary {
            color: var(--navy);
            border-color: var(--navy);
        }
        .btn-outline-primary:hover { background: var(--navy); color: white; }
        .btn-sm { padding: 0.3rem 0.75rem; font-size: 0.8125rem; }

        /* ===== TABLE ===== */
        .table {
            background: var(--surface);
            font-size: 0.875rem;
            border-radius: var(--radius);
            overflow: hidden;
        }
        .table th {
            background: var(--navy);
            color: rgba(255,255,255,0.85);
            border: none;
            font-size: 0.6875rem;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            font-weight: 700;
            padding: 0.875rem 1rem;
        }
        .table td {
            padding: 0.8rem 1rem;
            border-color: var(--border);
            vertical-align: middle;
            color: var(--text-primary);
        }
        .table tbody tr:hover { background: var(--surface-alt); }
        .table-responsive { border-radius: var(--radius); border: 1px solid var(--border); }

        /* ===== BADGE ===== */
        .badge {
            font-family: var(--font-body);
            font-size: 0.6875rem;
            font-weight: 700;
            padding: 0.3rem 0.625rem;
            border-radius: 4px;
            letter-spacing: 0.3px;
        }

        /* ===== FORM CONTROLS ===== */
        .form-control, .form-select {
            font-family: var(--font-body);
            font-size: 0.9rem;
            border-color: var(--border);
            border-radius: var(--radius-sm);
            padding: 0.5625rem 0.875rem;
            color: var(--text-primary);
            transition: border-color 0.15s, box-shadow 0.15s;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }
        .form-label {
            font-size: 0.8125rem;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.375rem;
        }

        /* ===== FOOTER ===== */
        footer {
            background: var(--navy);
            color: rgba(255,255,255,0.55);
            font-size: 0.8rem;
            text-align: center;
            padding: 1rem;
            border-top: 1px solid rgba(255,255,255,0.08);
        }
        footer a { color: var(--accent); text-decoration: none; }
        footer a:hover { text-decoration: underline; }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: var(--sidebar-w);
                z-index: 1040;
                transform: translateX(-100%);
                padding-top: calc(var(--navbar-h) + 1rem);
            }
            .sidebar.show {
                transform: translateX(0);
                box-shadow: var(--shadow-lg);
            }
            .sidebar-overlay.show { display: block; }
            .sidebar-toggle-btn { display: inline-flex; align-items: center; }
            .content-wrapper { padding: 1.25rem 1rem; }
        }

        @media (max-width: 575.98px) {
            .content-wrapper { padding: 1rem 0.75rem; }
        }
    </style>
    <?php echo $__env->yieldContent('styles'); ?>
</head>
<body>

    
    <nav class="navbar navbar-dark d-flex align-items-center">
        
        <?php if(auth()->guard()->check()): ?>
            <button class="sidebar-toggle-btn" id="sidebarToggle" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>
        <?php endif; ?>

        
        <a class="navbar-brand me-auto" href="<?php echo e(route('dashboard')); ?>">
            <img src="<?php echo e(asset('images/small-logo.png')); ?>" alt="UITU Logo" class="navbar-logo">
            <span class="brand-dot"></span>
            UIT UNIVERSITY <span class="brand-accent">DMS</span>
        </a>

        
        <?php if(auth()->guard()->check()): ?>
            <div class="dropdown ms-3">
                <button class="user-menu-btn dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="user-avatar"><?php echo e(strtoupper(substr(Auth::user()->name, 0, 1))); ?></span>
                    <span class="d-none d-sm-inline"><?php echo e(Auth::user()->name); ?></span>
                    <i class="bi bi-chevron-down" style="font-size:0.7rem;opacity:0.7;"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="<?php echo e(route('dashboard')); ?>">
                            <i class="bi bi-house-door"></i> Dashboard
                        </a>
                    </li>
                    <?php if(Auth::user()->hasRole('Admin')): ?>
                        <li>
                            <a class="dropdown-item" href="<?php echo e(route('admin.dashboard')); ?>">
                                <i class="bi bi-speedometer2"></i> Admin Panel
                            </a>
                        </li>
                    <?php endif; ?>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form method="POST" action="<?php echo e(route('logout')); ?>">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="dropdown-item text-danger">
                                <i class="bi bi-box-arrow-right"></i> Sign Out
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        <?php endif; ?>
    </nav>

    
    <?php if(auth()->guard()->check()): ?>
        <div class="breadcrumb-section">
            <div class="px-2">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item">
                            <a href="<?php echo e(route('dashboard')); ?>"><i class="bi bi-house-door me-1"></i>Home</a>
                        </li>
                        <?php if(Route::is('documents.*')): ?>
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(route('documents.index')); ?>">Documents</a>
                            </li>
                            <?php if(Route::is('documents.create')): ?>
                                <li class="breadcrumb-item active">Upload Document</li>
                            <?php elseif(Route::is('documents.edit')): ?>
                                <li class="breadcrumb-item active">Edit Document</li>
                            <?php elseif(Route::is('documents.show')): ?>
                                <li class="breadcrumb-item active">View Document</li>
                            <?php elseif(Route::is('documents.index')): ?>
                                <li class="breadcrumb-item active">All Documents</li>
                            <?php endif; ?>
                        <?php elseif(Route::is('admin.*')): ?>
                            <li class="breadcrumb-item">
                                <a href="<?php echo e(route('admin.dashboard')); ?>">Administration</a>
                            </li>
                            <?php if(Route::is('admin.dashboard')): ?>
                                <li class="breadcrumb-item active">Admin Dashboard</li>
                            <?php elseif(Route::is('admin.users.*')): ?>
                                <li class="breadcrumb-item active">User Management</li>
                            <?php elseif(Route::is('admin.audit-logs')): ?>
                                <li class="breadcrumb-item active">Audit Logs</li>
                            <?php endif; ?>
                        <?php elseif(Route::is('dashboard')): ?>
                            <li class="breadcrumb-item active">Dashboard</li>
                        <?php endif; ?>
                    </ol>
                </nav>
            </div>
        </div>
    <?php endif; ?>

    
    <div class="app-body">

        
        <?php if(auth()->guard()->check()): ?>
            
            <div class="sidebar-overlay" id="sidebarOverlay"></div>

            <aside class="sidebar" id="appSidebar">
                <nav class="nav flex-column">
                    <a href="<?php echo e(route('dashboard')); ?>"
                       class="nav-link <?php echo e(Route::is('dashboard') ? 'active' : ''); ?>">
                        <i class="bi bi-house-door-fill"></i>
                        <span>Dashboard</span>
                    </a>

                    <?php if(Auth::user()->can('documents.view')): ?>
                        <a href="<?php echo e(route('documents.index')); ?>"
                           class="nav-link <?php echo e(Route::is('documents.index', 'documents.show', 'documents.edit') ? 'active' : ''); ?>">
                            <i class="bi bi-file-earmark-text-fill"></i>
                            <span>Documents</span>
                        </a>
                    <?php endif; ?>

                    <?php if(Auth::user()->can('documents.upload')): ?>
                        <a href="<?php echo e(route('documents.create')); ?>"
                           class="nav-link <?php echo e(Route::is('documents.create') ? 'active' : ''); ?>">
                            <i class="bi bi-cloud-upload-fill"></i>
                            <span>Upload Document</span>
                        </a>
                    <?php endif; ?>

                    <?php if(Auth::user()->hasRole('Admin')): ?>
                        <div class="sidebar-section-label">Administration</div>
                        <hr class="sidebar-divider">

                        <a href="<?php echo e(route('admin.dashboard')); ?>"
                           class="nav-link <?php echo e(Route::is('admin.dashboard') ? 'active' : ''); ?>">
                            <i class="bi bi-speedometer2"></i>
                            <span>Admin Dashboard</span>
                        </a>
                        <a href="<?php echo e(route('admin.users.index')); ?>"
                           class="nav-link <?php echo e(Route::is('admin.users.*') ? 'active' : ''); ?>">
                            <i class="bi bi-people-fill"></i>
                            <span>User Management</span>
                        </a>
                        <a href="<?php echo e(route('admin.audit-logs')); ?>"
                           class="nav-link <?php echo e(Route::is('admin.audit-logs') ? 'active' : ''); ?>">
                            <i class="bi bi-clock-history"></i>
                            <span>Audit Logs</span>
                        </a>
                    <?php endif; ?>
                </nav>
            </aside>

            
            <main class="content-wrapper">

                
                <?php if($errors->any()): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        <div>
                            <strong>Please fix the following errors:</strong>
                            <ul class="mb-0 mt-1 ps-3">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                <?php endif; ?>

                
                <?php if(session('success')): ?>
                    <div class="alert alert-success" role="alert" 
                         data-document-code="<?php echo e(session('document_code', '')); ?>"
                         data-file-count="<?php echo e(session('file_count', 0)); ?>">
                        <i class="bi bi-check-circle-fill"></i>
                        <span><?php echo e(session('success')); ?></span>
                    </div>
                <?php endif; ?>

                
                <?php if(session('warning')): ?>
                    <div class="alert alert-warning" role="alert">
                        <i class="bi bi-exclamation-circle-fill"></i>
                        <span><?php echo e(session('warning')); ?></span>
                    </div>
                <?php endif; ?>

                <?php echo $__env->yieldContent('content'); ?>

            </main>

        <?php else: ?>
            
            <main class="content-wrapper w-100">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        <?php endif; ?>

    </div>

    
    <?php echo $__env->make('components.footer', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    
    <script>
        (function () {
            const toggle  = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('appSidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (!toggle || !sidebar || !overlay) return;

            function openSidebar() {
                sidebar.classList.add('show');
                overlay.classList.add('show');
                document.body.style.overflow = 'hidden';
            }
            function closeSidebar() {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
                document.body.style.overflow = '';
            }

            toggle.addEventListener('click', function () {
                sidebar.classList.contains('show') ? closeSidebar() : openSidebar();
            });
            overlay.addEventListener('click', closeSidebar);

            // Close sidebar on window resize past breakpoint
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 992) closeSidebar();
            });

            // Auto-dismiss alerts after 6 seconds
            document.querySelectorAll('.alert').forEach(function (el) {
                setTimeout(function () {
                    el.style.transition = 'opacity 0.4s';
                    el.style.opacity = '0';
                    setTimeout(function () { el.remove(); }, 400);
                }, 6000);
            });
        })();
    </script>

    <?php echo $__env->yieldContent('scripts'); ?>

</body>
</html><?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/layouts/app.blade.php ENDPATH**/ ?>