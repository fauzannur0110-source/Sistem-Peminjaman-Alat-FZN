<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Perbaikan Alat Rusak' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-light: #818cf8;
            --primary-soft: #eef2ff;
            --success-color: #10b981;
            --success-soft: #d1fae5;
            --warning-color: #f59e0b;
            --warning-soft: #fef3c7;
            --danger-color: #ef4444;
            --danger-soft: #fee2e2;
            --info-color: #3b82f6;
            --info-soft: #dbeafe;
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-600: #6b7280;
            --gray-700: #4b5563;
            --gray-800: #1f2937;
            --white: #ffffff;
            --sidebar-width: 260px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --transition: all 0.2s ease;
            --border-radius: 12px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: var(--gray-50);
            color: var(--gray-700);
            overflow-x: hidden;
            min-height: 100vh;
        }

        /* Mobile Menu Toggle */
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 16px;
            left: 16px;
            width: 44px;
            height: 44px;
            background: var(--white);
            border-radius: 12px;
            align-items: center;
            justify-content: center;
            color: var(--gray-800);
            font-size: 1.2rem;
            z-index: 1040;
            box-shadow: var(--shadow-md);
            cursor: pointer;
            border: 1px solid var(--gray-200);
        }

        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.4);
            z-index: 1041;
            backdrop-filter: blur(2px);
        }

        .sidebar-overlay.show {
            display: block;
        }

        /* Sidebar */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: var(--white);
            border-right: 1px solid var(--gray-200);
            padding: 24px 0;
            z-index: 1042;
            transition: transform 0.3s ease;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-sm);
        }

        .sidebar.collapsed {
            width: 70px;
        }

        .sidebar-header {
            padding: 0 20px 24px 20px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 42px;
            height: 42px;
            background: var(--primary-soft);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .user-info {
            overflow: hidden;
            transition: var(--transition);
        }

        .sidebar.collapsed .user-info {
            display: none;
        }

        .user-info h3 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 2px;
            white-space: nowrap;
        }

        .user-info p {
            font-size: 0.8rem;
            color: var(--gray-600);
            margin: 0;
            white-space: nowrap;
        }

        /* Navigation */
        .sidebar-nav {
            padding: 20px 12px;
            flex: 1;
            overflow-y: auto;
        }

        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }

        .sidebar-nav::-webkit-scrollbar-track {
            background: var(--gray-100);
        }

        .sidebar-nav::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 4px;
        }

        .nav-item {
            margin-bottom: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 12px 16px;
            color: var(--gray-600);
            text-decoration: none;
            border-radius: 10px;
            transition: var(--transition);
            font-size: 0.95rem;
            white-space: nowrap;
        }

        .nav-link:hover {
            background: var(--gray-100);
            color: var(--primary-color);
        }

        .nav-link.active {
            background: var(--primary-soft);
            color: var(--primary-color);
            font-weight: 500;
        }

        .nav-link i {
            width: 20px;
            font-size: 1.1rem;
            margin-right: 12px;
            text-align: center;
        }

        .sidebar.collapsed .nav-link {
            padding: 12px;
            justify-content: center;
        }

        .sidebar.collapsed .nav-link i {
            margin-right: 0;
        }

        .sidebar.collapsed .nav-link span {
            display: none;
        }

        .sidebar.collapsed .nav-link[data-tooltip]:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            background: var(--gray-800);
            color: white;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            margin-left: 8px;
            white-space: nowrap;
            z-index: 1050;
        }

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 20px 16px;
            border-top: 1px solid var(--gray-200);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 10px;
            background: var(--danger-soft);
            color: var(--danger-color);
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            text-decoration: none;
            transition: var(--transition);
            width: 100%;
        }

        .logout-btn:hover {
            background: var(--danger-color);
            color: white;
        }

        .sidebar.collapsed .logout-btn span {
            display: none;
        }

        .sidebar.collapsed .logout-btn {
            padding: 10px;
        }

        /* Sidebar Toggle */
        .sidebar-toggle {
            position: absolute;
            right: -12px;
            top: 80px;
            width: 24px;
            height: 24px;
            background: white;
            border: 1px solid var(--gray-200);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            cursor: pointer;
            font-size: 0.8rem;
            box-shadow: var(--shadow-sm);
            z-index: 1043;
        }

        .sidebar-toggle:hover {
            background: var(--gray-100);
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 24px;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }

        .main-content.expanded {
            margin-left: 70px;
        }

        /* Top Bar */
        .top-bar {
            background: var(--white);
            border-radius: 16px;
            padding: 16px 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: 1px solid var(--gray-200);
            flex-wrap: wrap;
            gap: 15px;
        }

        .page-title h1 {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 4px;
        }

        .page-title p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin: 0;
        }

        .btn-primary-custom {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary-custom:hover {
            background: var(--primary-light);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline-primary {
            border: 1px solid var(--primary-color);
            background: transparent;
            color: var(--primary-color);
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-success-custom {
            background: var(--success-color);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-success-custom:hover {
            background: #0ca678;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
            transform: translateY(-2px);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
        }

        .stat-card:nth-child(1)::before { background: var(--warning-color); }
        .stat-card:nth-child(2)::before { background: var(--danger-color); }
        .stat-card:nth-child(3)::before { background: var(--gray-600); }
        .stat-card:nth-child(4)::before { background: var(--primary-color); }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .stat-card:nth-child(1) .stat-icon { background: var(--warning-soft); color: var(--warning-color); }
        .stat-card:nth-child(2) .stat-icon { background: var(--danger-soft); color: var(--danger-color); }
        .stat-card:nth-child(3) .stat-icon { background: var(--gray-100); color: var(--gray-600); }
        .stat-card:nth-child(4) .stat-icon { background: var(--primary-soft); color: var(--primary-color); }

        .stat-number {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 4px;
            line-height: 1.2;
        }

        .stat-card:nth-child(1) .stat-number { color: var(--warning-color); }
        .stat-card:nth-child(2) .stat-number { color: var(--danger-color); }
        .stat-card:nth-child(3) .stat-number { color: var(--gray-600); }
        .stat-card:nth-child(4) .stat-number { color: var(--primary-color); }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Section Card */
        .section-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: var(--white);
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: var(--primary-color);
        }

        .section-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .card-body {
            padding: 24px;
        }

        /* Damage Grid */
        .damage-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 20px;
        }

        .damage-card {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            overflow: hidden;
        }

        .damage-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .damage-header {
            padding: 16px 20px;
            background: var(--primary-soft);
            border-bottom: 1px solid var(--gray-200);
        }

        .damage-header h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 4px;
        }

        .damage-badge {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 500;
            background: rgba(255, 255, 255, 0.8);
            color: var(--primary-color);
        }

        .damage-body {
            padding: 16px 20px;
        }

        .damage-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }

        .damage-stat {
            text-align: center;
            padding: 10px;
            border-radius: 10px;
            background: var(--gray-50);
            border: 1px solid var(--gray-200);
        }

        .damage-stat .label {
            font-size: 0.7rem;
            color: var(--gray-600);
            margin-bottom: 4px;
        }

        .damage-stat .value {
            font-size: 1.2rem;
            font-weight: 700;
        }

        .damage-stat.ringan .value { color: var(--warning-color); }
        .damage-stat.berat .value { color: var(--danger-color); }
        .damage-stat.hilang .value { color: var(--gray-600); }

        .tool-info {
            margin-bottom: 16px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--gray-200);
            font-size: 0.85rem;
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-item .text-muted {
            color: var(--gray-600);
        }

        .btn-repair {
            width: 100%;
            padding: 10px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            background: var(--primary-color);
            border: none;
            color: white;
            transition: var(--transition);
        }

        .btn-repair:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray-600);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state h4 {
            font-size: 1.1rem;
            color: var(--gray-800);
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 0.9rem;
            margin-bottom: 20px;
        }

        /* Alert Messages */
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 12px 20px;
            margin-bottom: 20px;
        }

        .alert-success {
            background: var(--success-soft);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }

        .alert-danger {
            background: var(--danger-soft);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }

        /* Modal Styling */
        .modal-content {
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }

        .modal-header {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 16px 20px;
        }

        .modal-header .modal-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        .modal-header .modal-title i {
            color: var(--primary-color);
        }

        .modal-body {
            padding: 20px;
        }

        .modal-footer {
            border-top: 1px solid var(--gray-200);
            padding: 16px 20px;
        }

        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: var(--gray-700);
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid var(--gray-200);
            padding: 8px 12px;
            font-size: 0.85rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
        }

        .form-text {
            font-size: 0.7rem;
            color: var(--gray-600);
        }

        .alert-info {
            background: var(--info-soft);
            color: var(--info-color);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-size: 0.85rem;
        }

        /* Footer */
        .footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-200);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid var(--gray-200);
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                box-shadow: none;
            }
            
            .sidebar.show {
                transform: translateX(0);
                box-shadow: var(--shadow-md);
            }
            
            .sidebar.collapsed {
                width: var(--sidebar-width);
                transform: translateX(-100%);
            }
            
            .sidebar.collapsed.show {
                transform: translateX(0);
            }
            
            .main-content,
            .main-content.expanded {
                margin-left: 0;
            }
            
            .mobile-menu-toggle {
                display: flex;
            }
            
            .sidebar-toggle {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 16px;
            }
            
            .top-bar {
                margin-top: 60px;
                flex-direction: column;
                align-items: flex-start;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .damage-grid {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .quick-actions {
                width: 100%;
                flex-wrap: wrap;
            }
            
            .quick-actions a {
                flex: 1;
                text-align: center;
            }
        }

        /* Animation */
        .fade-in {
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Mobile Menu Toggle -->
    <div class="mobile-menu-toggle" id="mobileMenuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <!-- Sidebar Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <div class="sidebar-toggle" id="sidebarToggle">
            <i class="fas fa-chevron-left"></i>
        </div>
        
        <div class="sidebar-header">
            <div class="user-avatar">
                <?= isset($user['name']) ? strtoupper(substr($user['name'], 0, 1)) : 'A' ?>
            </div>
            <div class="user-info">
                <h3><?= $user['name'] ?? 'Administrator' ?></h3>
                <p>Administrator</p>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item">
                <a href="<?= base_url('admin/home') ?>" class="nav-link" data-tooltip="Dashboard">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/users') ?>" class="nav-link" data-tooltip="Manajemen User">
                    <i class="fas fa-users"></i>
                    <span>Manajemen User</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/tools') ?>" class="nav-link" data-tooltip="Data Alat">
                    <i class="fas fa-tools"></i>
                    <span>Data Alat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/tools/repair') ?>" class="nav-link active" data-tooltip="Perbaikan Alat">
                    <i class="fas fa-wrench"></i>
                    <span>Perbaikan Alat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/loans') ?>" class="nav-link" data-tooltip="Peminjaman">
                    <i class="fas fa-hand-holding"></i>
                    <span>Peminjaman</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/pickup') ?>" class="nav-link" data-tooltip="Peminjaman">
                    <i class="fas fa-qrcode"></i>
                    <span>Pengambilan Barang</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/returns') ?>" class="nav-link" data-tooltip="Pengembalian">
                    <i class="fas fa-undo-alt"></i>
                    <span>Pengembalian</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/activities') ?>" class="nav-link" data-tooltip="Log Aktivitas">
                    <i class="fas fa-history"></i>
                    <span>Log Aktivitas</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/laporan') ?>" class="nav-link" data-tooltip="Laporan">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan</span>
                </a>
            </div>
        </div>
        
        <div class="sidebar-footer">
            <a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Bar -->
        <div class="top-bar">
            <div class="page-title">
                <h1><i class="fas fa-wrench me-2"></i> Perbaikan Alat Rusak</h1>
                <p>Kembalikan alat yang telah diperbaiki ke stok normal</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/tools/repair/history') ?>" class="btn-outline-primary">
                    <i class="fas fa-history me-2"></i> Riwayat Perbaikan
                </a>
                <a href="<?= base_url('admin/tools') ?>" class="btn-primary-custom">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Alat
                </a>
            </div>
        </div>
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>
                <?= session()->getFlashdata('success') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Stats Overview -->
        <div class="stats-grid">
            <div class="stat-card" data-aos="fade-up">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-tools"></i>
                    </div>
                </div>
                <div class="stat-number"><?= $damageStats['rusak_ringan'] ?? 0 ?></div>
                <p class="stat-label">Alat Rusak Ringan</p>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                </div>
                <div class="stat-number"><?= $damageStats['rusak_berat'] ?? 0 ?></div>
                <p class="stat-label">Alat Rusak Berat</p>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-question-circle"></i>
                    </div>
                </div>
                <div class="stat-number"><?= $damageStats['hilang'] ?? 0 ?></div>
                <p class="stat-label">Alat Hilang</p>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-chart-line"></i>
                    </div>
                </div>
                <div class="stat-number"><?= ($damageStats['rusak_ringan'] ?? 0) + ($damageStats['rusak_berat'] ?? 0) + ($damageStats['hilang'] ?? 0) ?></div>
                <p class="stat-label">Total Bermasalah</p>
            </div>
        </div>
        
        <!-- Damage Tools List -->
        <div class="section-card" data-aos="fade-up">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-tools"></i>
                    Daftar Alat Rusak
                </h3>
                <span class="section-badge">
                    <i class="fas fa-box me-1"></i> <?= count($damagedTools) ?> Jenis Alat
                </span>
            </div>
            
            <div class="card-body">
                <?php if (!empty($damagedTools)): ?>
                    <div class="damage-grid">
                        <?php foreach ($damagedTools as $tool): 
                            $ringan = $tool['stok_rusak_ringan'] ?? 0;
                            $berat = $tool['stok_rusak_berat'] ?? 0;
                            $hilang = $tool['stok_hilang'] ?? 0;
                        ?>
                            <div class="damage-card">
                                <div class="damage-header">
                                    <h4><?= $tool['nama_alat'] ?></h4>
                                    <span class="damage-badge">
                                        <i class="fas fa-tag me-1"></i> <?= $tool['nama_kategori'] ?? 'Tanpa Kategori' ?>
                                    </span>
                                </div>
                                <div class="damage-body">
                                    <div class="damage-stats">
                                        <div class="damage-stat ringan">
                                            <div class="label">Rusak Ringan</div>
                                            <div class="value"><?= $ringan ?> unit</div>
                                        </div>
                                        <div class="damage-stat berat">
                                            <div class="label">Rusak Berat</div>
                                            <div class="value"><?= $berat ?> unit</div>
                                        </div>
                                        <div class="damage-stat hilang">
                                            <div class="label">Hilang</div>
                                            <div class="value"><?= $hilang ?> unit</div>
                                        </div>
                                    </div>
                                    
                                    <div class="tool-info">
                                        <div class="info-item">
                                            <span class="text-muted">Stok Baik</span>
                                            <strong><?= $tool['stok'] ?> unit</strong>
                                        </div>
                                        <div class="info-item">
                                            <span class="text-muted">Harga Beli</span>
                                            <strong>Rp <?= number_format($tool['harga_beli'], 0, ',', '.') ?></strong>
                                        </div>
                                    </div>
                                    
                                    <?php if ($ringan > 0 || $berat > 0 || $hilang > 0): ?>
                                        <button class="btn-repair" onclick="showRepairModal(<?= $tool['id_alat'] ?>, '<?= addslashes($tool['nama_alat']) ?>', <?= $ringan ?>, <?= $berat ?>, <?= $hilang ?>)">
                                            <i class="fas fa-wrench me-2"></i> Perbaiki Alat
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-check-circle"></i>
                        <h4>Tidak Ada Alat Rusak</h4>
                        <p>Semua alat dalam kondisi baik. Tidak ada alat yang perlu diperbaiki.</p>
                        <a href="<?= base_url('admin/tools') ?>" class="btn-primary-custom">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar Alat
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
        </div>
    </div>
    
    <!-- Repair Modal -->
    <div class="modal fade" id="repairModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-wrench me-2"></i> Perbaiki Alat
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form id="repairForm" method="post">
                    <div class="modal-body">
                        <?= csrf_field() ?>
                        <input type="hidden" id="repairToolId" name="tool_id">
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Alat</label>
                            <input type="text" class="form-control" id="repairToolName" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jenis Kerusakan</label>
                            <select class="form-select" id="repairDamageType" name="jenis_kerusakan" required>
                                <option value="">Pilih jenis kerusakan</option>
                                <option value="rusak_ringan">Rusak Ringan</option>
                                <option value="rusak_berat">Rusak Berat</option>
                                <option value="hilang">Hilang</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Jumlah yang Diperbaiki</label>
                            <input type="number" class="form-control" id="repairAmount" name="jumlah" min="1" required>
                            <div class="form-text" id="repairAmountHint">Masukkan jumlah alat yang akan dikembalikan ke stok</div>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label fw-bold">Keterangan (Opsional)</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Catatan tentang perbaikan alat..."></textarea>
                        </div>
                        
                        <div class="alert alert-info" id="repairInfoAlert" style="display: none;">
                            <i class="fas fa-info-circle me-2"></i>
                            <span id="repairInfoText"></span>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-outline-primary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-primary-custom" id="repairSubmitBtn">
                            <i class="fas fa-check me-2"></i> Proses Perbaikan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        let currentToolData = {
            id: null,
            name: '',
            ringan: 0,
            berat: 0,
            hilang: 0
        };
        
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                once: true,
                offset: 50
            });
            
            // Sidebar functionality
            const sidebar = $('#sidebar');
            const mainContent = $('#mainContent');
            const toggleBtn = $('#sidebarToggle');
            const mobileMenuToggle = $('#mobileMenuToggle');
            const sidebarOverlay = $('#sidebarOverlay');
            
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            
            function handleResponsive() {
                if (window.innerWidth < 992) {
                    mobileMenuToggle.show();
                    toggleBtn.hide();
                    sidebar.removeClass('collapsed show');
                    mainContent.removeClass('expanded');
                    sidebarOverlay.removeClass('show');
                    $('body').css('overflow', 'auto');
                } else {
                    mobileMenuToggle.hide();
                    sidebarOverlay.removeClass('show');
                    toggleBtn.show();
                    
                    if (sidebarCollapsed) {
                        sidebar.addClass('collapsed');
                        mainContent.addClass('expanded');
                        toggleBtn.find('i').removeClass('fa-chevron-left').addClass('fa-chevron-right');
                    } else {
                        sidebar.removeClass('collapsed');
                        mainContent.removeClass('expanded');
                        toggleBtn.find('i').removeClass('fa-chevron-right').addClass('fa-chevron-left');
                    }
                }
            }
            
            handleResponsive();
            
            let resizeTimer;
            $(window).resize(function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(handleResponsive, 150);
            });
            
            toggleBtn.click(function() {
                if (window.innerWidth >= 992) {
                    sidebar.toggleClass('collapsed');
                    mainContent.toggleClass('expanded');
                    localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
                    
                    const icon = toggleBtn.find('i');
                    if (sidebar.hasClass('collapsed')) {
                        icon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
                    } else {
                        icon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
                    }
                    
                    toggleBtn.css('transform', 'rotate(180deg)');
                    setTimeout(() => {
                        toggleBtn.css('transform', '');
                    }, 300);
                }
            });
            
            mobileMenuToggle.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.toggleClass('show');
                    sidebarOverlay.toggleClass('show');
                    mobileMenuToggle.find('i').toggleClass('fa-bars fa-times');
                    $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto');
                }
            });
            
            sidebarOverlay.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                    $('body').css('overflow', 'auto');
                }
            });
            
            $('.nav-link').click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                    $('body').css('overflow', 'auto');
                }
            });
            
            // Logout confirmation
            $('#btnLogout').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                
                Swal.fire({
                    title: 'Keluar?',
                    text: 'Anda yakin ingin keluar?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Keluar!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = href;
                    }
                });
            });
            
            // Auto update time
            function updateTime() {
                const now = new Date();
                const timeString = now.toLocaleTimeString('id-ID', { 
                    hour12: false,
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                });
                $('#currentTime').text(timeString);
            }
            setInterval(updateTime, 1000);
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Repair modal validation
            $('#repairDamageType').change(function() {
                const damageType = $(this).val();
                let maxAmount = 0;
                let infoText = '';
                
                switch(damageType) {
                    case 'rusak_ringan':
                        maxAmount = currentToolData.ringan;
                        infoText = `Stok rusak ringan tersedia: ${maxAmount} unit. Alat akan dipindahkan ke stok baik.`;
                        break;
                    case 'rusak_berat':
                        maxAmount = currentToolData.berat;
                        infoText = `Stok rusak berat tersedia: ${maxAmount} unit. Alat akan dipindahkan ke stok baik.`;
                        break;
                    case 'hilang':
                        maxAmount = currentToolData.hilang;
                        infoText = `Stok hilang tersedia: ${maxAmount} unit. Alat akan dikembalikan ke stok baik.`;
                        break;
                    default:
                        maxAmount = 0;
                        infoText = '';
                }
                
                $('#repairAmount').attr('max', maxAmount);
                $('#repairAmountHint').html(`Maksimal: ${maxAmount} unit`);
                $('#repairInfoText').html(infoText);
                
                if (maxAmount > 0) {
                    $('#repairInfoAlert').show();
                    $('#repairAmount').val(1);
                    $('#repairSubmitBtn').prop('disabled', false);
                } else {
                    $('#repairInfoAlert').hide();
                    $('#repairAmount').val('');
                    $('#repairSubmitBtn').prop('disabled', true);
                }
            });
            
            $('#repairAmount').on('input', function() {
                const amount = parseInt($(this).val());
                const maxAmount = parseInt($(this).attr('max'));
                
                if (amount > maxAmount) {
                    $(this).val(maxAmount);
                    Swal.fire({
                        icon: 'warning',
                        title: 'Jumlah Melebihi Stok',
                        text: `Jumlah tidak boleh melebihi stok tersedia (${maxAmount} unit)`,
                        toast: true,
                        timer: 3000,
                        showConfirmButton: false
                    });
                }
            });
            
            // Form submission
            $('#repairForm').submit(function(e) {
                e.preventDefault();
                
                const damageType = $('#repairDamageType').val();
                const amount = parseInt($('#repairAmount').val());
                let maxAmount = 0;
                let damageName = '';
                
                switch(damageType) {
                    case 'rusak_ringan':
                        maxAmount = currentToolData.ringan;
                        damageName = 'Rusak Ringan';
                        break;
                    case 'rusak_berat':
                        maxAmount = currentToolData.berat;
                        damageName = 'Rusak Berat';
                        break;
                    case 'hilang':
                        maxAmount = currentToolData.hilang;
                        damageName = 'Hilang';
                        break;
                }
                
                if (!damageType) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Silakan pilih jenis kerusakan!'
                    });
                    return;
                }
                
                if (amount > maxAmount) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Jumlah Melebihi Stok',
                        text: `Jumlah tidak boleh melebihi stok ${damageName} yang tersedia (${maxAmount} unit)`
                    });
                    return;
                }
                
                if (amount <= 0 || isNaN(amount)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Validasi Gagal',
                        text: 'Jumlah harus lebih dari 0!'
                    });
                    return;
                }
                
                // Confirm
                Swal.fire({
                    title: 'Konfirmasi Perbaikan',
                    html: `Anda akan memperbaiki <strong>${amount}</strong> unit alat <strong>${currentToolData.name}</strong> dengan status <strong>${damageName}</strong>.<br><br>Alat akan dipindahkan ke stok baik.`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Perbaiki!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').show();
                        this.submit();
                    }
                });
            });
        });
        
        function showRepairModal(toolId, toolName, ringan, berat, hilang) {
            currentToolData = {
                id: toolId,
                name: toolName,
                ringan: ringan,
                berat: berat,
                hilang: hilang
            };
            
            $('#repairToolId').val(toolId);
            $('#repairToolName').val(toolName);
            $('#repairDamageType').val('');
            $('#repairAmount').val('');
            $('#repairAmount').attr('max', 0);
            $('#repairAmountHint').html('Masukkan jumlah alat yang akan dikembalikan ke stok');
            $('#repairInfoAlert').hide();
            $('#repairSubmitBtn').prop('disabled', true);
            
            $('#repairForm').attr('action', `<?= base_url('admin/tools/repair/') ?>${toolId}`);
            
            const repairModal = new bootstrap.Modal(document.getElementById('repairModal'));
            repairModal.show();
        }
    </script>
</body>
</html>