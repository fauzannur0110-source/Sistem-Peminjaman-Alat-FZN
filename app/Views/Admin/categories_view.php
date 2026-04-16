<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --success-gradient: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%);
            --warning-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
            --danger-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);
            --primary-color: #667eea;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --gray-200: #f3f4f6;
            --gray-600: #6b7280;
            --gray-700: #374151;
            --card-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            --card-shadow-hover: 0 8px 30px rgba(0, 0, 0, 0.12);
            --sidebar-width: 280px;
            --sidebar-collapsed-width: 80px;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4edf5 100%);
            color: var(--gray-700);
            overflow-x: hidden;
            min-height: 100vh;
        }
        
        /* Mobile Menu Toggle Button */
        .mobile-menu-toggle {
            display: none;
            position: fixed;
            top: 25px;
            left: 20px;
            width: 50px;
            height: 50px;
            background: var(--primary-gradient);
            border-radius: 12px;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            z-index: 1055;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            cursor: pointer;
            transition: all 0.3s;
            animation: fadeIn 0.5s ease;
        }
        
        .mobile-menu-toggle:hover {
            transform: scale(1.05);
        }
        
        /* Sidebar Overlay */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            z-index: 1049;
            backdrop-filter: blur(3px);
            transition: opacity 0.3s ease;
            opacity: 0;
        }
        
        .sidebar-overlay.show {
            display: block;
            opacity: 1;
        }
        
        /* Sidebar Styling */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, #1e293b 0%, #0f172a 100%);
            color: white;
            padding: 0;
            z-index: 1050;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 20px rgba(0, 0, 0, 0.1);
            display: flex;
            flex-direction: column;
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
        }
        
        .sidebar-header {
            padding: 28px 20px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
            position: relative;
        }
        
        .user-avatar {
            width: 80px;
            height: 80px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 1.8rem;
            margin: 0 auto 15px;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.4);
            transition: all 0.3s;
            border: 3px solid rgba(255, 255, 255, 0.2);
        }
        
        .sidebar.collapsed .user-avatar {
            width: 50px;
            height: 50px;
            font-size: 1.2rem;
        }
        
        .user-info {
            transition: all 0.3s;
        }
        
        .sidebar.collapsed .user-info {
            opacity: 0;
            visibility: hidden;
            height: 0;
            margin: 0;
        }
        
        .sidebar-header h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 4px;
            color: white;
        }
        
        .sidebar-header p {
            font-size: 0.85rem;
            color: rgba(255, 255, 255, 0.7);
            margin-bottom: 0;
        }
        
        /* Navigation */
        .sidebar-nav {
            padding: 20px 15px;
            flex: 1;
            overflow-y: auto;
            scrollbar-width: none;
        }
        
        .nav-item {
            margin-bottom: 6px;
            position: relative;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            padding: 14px 16px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            border-radius: 12px;
            transition: all 0.3s;
            font-weight: 500;
            font-size: 0.95rem;
            position: relative;
            overflow: hidden;
        }
        
        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }
        
        .nav-link.active {
            background: var(--primary-gradient);
            color: white;
            font-weight: 600;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
        }
        
        .nav-link.active::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: white;
            border-radius: 0 4px 4px 0;
        }
        
        .nav-link i {
            width: 24px;
            font-size: 1.1rem;
            margin-right: 12px;
            text-align: center;
            transition: all 0.3s;
        }
        
        .sidebar.collapsed .nav-link {
            padding: 14px;
            justify-content: center;
            border-radius: 12px;
        }
        
        .sidebar.collapsed .nav-link i {
            margin-right: 0;
            font-size: 1.2rem;
        }
        
        .sidebar.collapsed .nav-link span {
            display: none;
        }
        
        .sidebar.collapsed .nav-item {
            position: relative;
        }
        
        .sidebar.collapsed .nav-link:hover::after {
            content: attr(data-tooltip);
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            background: #1e293b;
            color: white;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 0.85rem;
            white-space: nowrap;
            margin-left: 10px;
            box-shadow: 2px 2px 10px rgba(0, 0, 0, 0.2);
            z-index: 1000;
        }
        
        /* Sidebar Footer */
        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar.collapsed .sidebar-footer .btn span {
            display: none;
        }
        
        .sidebar.collapsed .sidebar-footer .btn i {
            margin: 0;
        }
        
        /* Sidebar Toggle Button */
        .sidebar-toggle {
            position: absolute;
            right: -15px;
            top: 30px;
            width: 30px;
            height: 30px;
            background: var(--primary-gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
            border: 3px solid white;
            z-index: 1051;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .sidebar-toggle:hover {
            transform: scale(1.1) rotate(180deg);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
        }
        
        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 25px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            min-height: 100vh;
        }
        
        .main-content.expanded {
            margin-left: var(--sidebar-collapsed-width);
        }
        
        /* Top Navigation */
        .navbar-top {
            background: white;
            border-radius: 16px;
            padding: 22px 28px;
            margin-bottom: 30px;
            box-shadow: var(--card-shadow);
            display: flex;
            justify-content: space-between;
            align-items: center;
            animation: slideInDown 0.5s ease;
        }
        
        @keyframes slideInDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
        }
        
        .page-title h1 {
            font-size: 2rem;
            font-weight: 800;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 5px;
            display: inline-block;
        }
        
        .page-title p {
            color: var(--gray-600);
            font-size: 0.95rem;
            margin-bottom: 0;
        }
        
        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 12px;
            align-items: center;
        }
        
        .btn-primary-custom {
            background: var(--primary-gradient);
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(102, 126, 234, 0.3);
        }
        
        /* Content Card */
        .content-card {
            background: white;
            border-radius: 18px;
            padding: 28px;
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            transition: all 0.3s;
        }
        
        .content-card:hover {
            box-shadow: var(--card-shadow-hover);
        }
        
        .card-header-custom {
            background: transparent;
            border: none;
            padding: 0 0 20px 0;
            margin-bottom: 25px;
            border-bottom: 2px solid var(--gray-200);
        }
        
        .card-header-custom h3 {
            font-size: 1.4rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 0;
        }
        
        /* Category Grid */
        .category-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
        }
        
        .category-card {
            background: white;
            border-radius: 16px;
            padding: 24px;
            box-shadow: var(--card-shadow);
            border: 2px solid var(--gray-200);
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
        }
        
        .category-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
            border-color: var(--primary-color);
        }
        
        .category-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary-gradient);
        }
        
        .category-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-gradient);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: white;
            margin-bottom: 20px;
        }
        
        .category-name {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--dark-color);
            margin-bottom: 10px;
        }
        
        .category-stats {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px solid var(--gray-200);
        }
        
        .stat-item {
            text-align: center;
        }
        
        .stat-number {
            font-size: 1.8rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 0.85rem;
            color: var(--gray-600);
        }
        
        .category-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            justify-content: flex-end;
        }
        
        .action-btn {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: none;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .action-btn:hover {
            transform: translateY(-2px);
        }
        
        .btn-edit {
            background: rgba(59, 130, 246, 0.1);
            color: var(--primary-color);
        }
        
        .btn-edit:hover {
            background: var(--primary-color);
            color: white;
        }
        
        .btn-delete {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
        }
        
        .btn-delete:hover {
            background: var(--danger-color);
            color: white;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            grid-column: 1 / -1;
        }
        
        .empty-state i {
            font-size: 4rem;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 20px;
        }
        
        .empty-state h4 {
            color: var(--dark-color);
            font-weight: 600;
            margin-bottom: 10px;
        }
        
        .empty-state p {
            color: var(--gray-600);
            font-size: 1rem;
            margin-bottom: 25px;
        }
        
        /* Alert Messages */
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
        }
        
        .alert-success {
            background: rgba(16, 185, 129, 0.1);
            color: var(--success-color);
            border-left: 4px solid var(--success-color);
        }
        
        .alert-danger {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger-color);
            border-left: 4px solid var(--danger-color);
        }
        
        .alert-warning {
            background: rgba(245, 158, 11, 0.1);
            color: var(--warning-color);
            border-left: 4px solid var(--warning-color);
        }
        
        /* Stats Overview */
        .stats-overview {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stats-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            text-align: center;
            box-shadow: var(--card-shadow);
            transition: all 0.3s;
        }
        
        .stats-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--card-shadow-hover);
        }
        
        .stats-number {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 5px;
            background: var(--primary-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        .stats-label {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        
        /* Responsive */
        @media (max-width: 1200px) {
            .category-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            }
        }
        
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
                z-index: 1060;
                transition: transform 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            }
            
            .sidebar.show {
                transform: translateX(0);
                box-shadow: 10px 0 30px rgba(0, 0, 0, 0.3);
            }
            
            .sidebar.collapsed {
                width: var(--sidebar-width);
                transform: translateX(-100%);
            }
            
            .sidebar.collapsed.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 20px;
                width: 100%;
            }
            
            .main-content.expanded {
                margin-left: 0;
            }
            
            /* Mobile menu toggle button */
            .mobile-menu-toggle {
                display: flex;
            }
            
            /* Overlay untuk mobile */
            .sidebar-overlay {
                display: none;
            }
            
            .sidebar-overlay.show {
                display: block;
            }
            
            .sidebar-toggle {
                display: none;
            }
            
            .navbar-top {
                margin-top: 70px;
            }
            
            .category-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            }
        }
        
        @media (max-width: 768px) {
            .mobile-menu-toggle {
                top: 15px;
                left: 15px;
                width: 45px;
                height: 45px;
            }
            
            .sidebar {
                width: 280px;
            }
            
            .navbar-top {
                padding: 20px;
                margin-top: 60px;
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .quick-actions {
                width: 100%;
                justify-content: flex-start;
            }
            
            .content-card {
                padding: 20px;
            }
            
            .category-grid {
                grid-template-columns: 1fr;
            }
            
            .category-actions {
                flex-wrap: wrap;
                justify-content: center;
            }
            
            .stats-overview {
                grid-template-columns: 1fr;
            }
            
            .table-responsive {
                overflow-x: auto;
            }
        }
        
        @media (max-width: 576px) {
            .category-card {
                padding: 20px;
            }
            
            .category-icon {
                width: 50px;
                height: 50px;
                font-size: 1.3rem;
            }
            
            .category-name {
                font-size: 1.1rem;
            }
            
            .stat-number {
                font-size: 1.5rem;
            }
            
            .category-actions {
                justify-content: center;
            }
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
            width: 50px;
            height: 50px;
            border: 5px solid var(--gray-200);
            border-top: 5px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        /* Table Styles */
        .category-icon-small {
            width: 40px;
            height: 40px;
            background: var(--primary-gradient);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }
        
        /* Progress Bar */
        .progress {
            height: 20px;
            border-radius: 10px;
            overflow: hidden;
        }
        
        .progress-bar {
            background: var(--primary-gradient);
            transition: width 0.6s ease;
            font-size: 0.75rem;
            line-height: 20px;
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
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
            <div class="user-info">
                <h3><?= $user['name'] ?></h3>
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
                <a href="<?= base_url('admin/peminjam') ?>" class="nav-link" data-tooltip="Data Peminjam">
                    <i class="fas fa-user-graduate"></i>
                    <span>Data Peminjam</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/categories') ?>" class="nav-link active" data-tooltip="Kategori Alat">
                    <i class="fas fa-tags"></i>
                    <span>Kategori Alat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/tools') ?>" class="nav-link" data-tooltip="Data Alat">
                    <i class="fas fa-tools"></i>
                    <span>Data Alat</span>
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
                <a href="<?= base_url('admin/reports') ?>" class="nav-link" data-tooltip="Laporan">
                    <i class="fas fa-chart-bar"></i>
                    <span>Laporan</span>
                </a>
            </div>
        </div>
        
        <div class="sidebar-footer">
            <a href="<?= base_url('logout') ?>" class="btn btn-danger w-100" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); border: none; color: white; padding: 10px; border-radius: 12px; font-weight: 600;" onclick="return confirm('Yakin ingin logout?')">
                <i class="fas fa-sign-out-alt me-2"></i>
                <span>Logout</span>
            </a>
        </div>
    </div>
    
    <!-- Main Content -->
    <div class="main-content" id="mainContent">
        <!-- Top Navbar -->
        <div class="navbar-top fade-in">
            <div class="page-title">
                <h1>Kategori Alat</h1>
                <p>Kelola kategori alat dalam sistem peminjaman</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-primary-custom">
                    <i class="fas fa-plus me-2"></i> Tambah Kategori
                </a>
                <button class="btn btn-outline-primary" id="refreshBtn">
                    <i class="fas fa-sync-alt"></i>
                </button>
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
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Stats Overview -->
        <?php 
        $totalCategories = count($categories);
        $totalAlat = array_sum(array_column($categories, 'jumlah_alat'));
        $maxAlat = $totalCategories > 0 ? max(array_column($categories, 'jumlah_alat')) : 0;
        ?>
        <div class="stats-overview fade-in">
            <div class="stats-card" data-aos="fade-up">
                <div class="stats-number"><?= $totalCategories ?></div>
                <p class="stats-label">Total Kategori</p>
            </div>
            <div class="stats-card" data-aos="fade-up" data-aos-delay="100">
                <div class="stats-number"><?= $totalAlat ?></div>
                <p class="stats-label">Total Alat</p>
            </div>
            <div class="stats-card" data-aos="fade-up" data-aos-delay="200">
                <div class="stats-number"><?= $totalCategories > 0 ? round($totalAlat / $totalCategories, 1) : 0 ?></div>
                <p class="stats-label">Rata-rata Alat/Kategori</p>
            </div>
            <div class="stats-card" data-aos="fade-up" data-aos-delay="300">
                <div class="stats-number"><?= $maxAlat ?></div>
                <p class="stats-label">Alat Terbanyak</p>
            </div>
        </div>
        
        <!-- Categories Grid -->
        <div class="content-card fade-in">
            <div class="card-header-custom">
                <h3><i class="fas fa-tags me-2 text-primary"></i> Daftar Kategori Alat</h3>
            </div>
            
            <?php if (!empty($categories)): ?>
                <div class="category-grid">
                    <?php foreach ($categories as $category): ?>
                    <div class="category-card" data-aos="fade-up">
                        <div class="category-icon">
                            <i class="fas fa-tag"></i>
                        </div>
                        
                        <h4 class="category-name"><?= $category['nama_kategori'] ?></h4>
                        
                        <div class="category-stats">
                            <div class="stat-item">
                                <div class="stat-number"><?= $category['jumlah_alat'] ?></div>
                                <div class="stat-label">Jumlah Alat</div>
                            </div>
                            <div class="stat-item">
                                <div class="stat-number">#<?= $category['id_kategori'] ?></div>
                                <div class="stat-label">ID Kategori</div>
                            </div>
                        </div>
                        
                        <div class="category-actions">
                            <a href="<?= base_url('admin/tools?category=' . $category['id_kategori']) ?>" class="action-btn btn-edit" title="Lihat Alat">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="<?= base_url('admin/categories/edit/' . $category['id_kategori']) ?>" class="action-btn btn-edit" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <button onclick="confirmDelete(<?= $category['id_kategori'] ?>, '<?= $category['nama_kategori'] ?>', <?= $category['jumlah_alat'] ?>)" 
                                    class="action-btn btn-delete" title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-tags"></i>
                    <h4>Belum ada kategori</h4>
                    <p>Tambahkan kategori pertama untuk mengorganisir alat-alat Anda</p>
                    <a href="<?= base_url('admin/categories/create') ?>" class="btn btn-primary-custom">
                        <i class="fas fa-plus me-2"></i> Tambah Kategori Pertama
                    </a>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Table View (Alternative) -->
        <div class="content-card fade-in">
            <div class="card-header-custom">
                <h3><i class="fas fa-list me-2 text-primary"></i> Ringkasan Kategori</h3>
            </div>
            
            <?php if (!empty($categories)): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Kategori</th>
                                <th>Jumlah Alat</th>
                                <th>Persentase</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($categories as $category): 
                                $percentage = $totalAlat > 0 ? round(($category['jumlah_alat'] / $totalAlat) * 100, 1) : 0;
                            ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="category-icon-small me-3">
                                            <i class="fas fa-tag"></i>
                                        </div>
                                        <div>
                                            <strong><?= $category['nama_kategori'] ?></strong><br>
                                            <small class="text-muted">ID: #<?= $category['id_kategori'] ?></small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-primary" style="font-size: 1rem; padding: 8px 12px;">
                                        <?= $category['jumlah_alat'] ?> Alat
                                    </span>
                                </td>
                                <td>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" 
                                             style="width: <?= $percentage ?>%;" 
                                             aria-valuenow="<?= $percentage ?>" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                            <?= $percentage ?>%
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="<?= base_url('admin/tools?category=' . $category['id_kategori']) ?>" class="btn btn-sm btn-outline-primary">
                                            <i class="fas fa-eye me-1"></i> Lihat
                                        </a>
                                        <a href="<?= base_url('admin/categories/edit/' . $category['id_kategori']) ?>" class="btn btn-sm btn-outline-warning">
                                            <i class="fas fa-edit me-1"></i> Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Footer -->
        <div class="text-center mt-4 text-muted" style="font-size: 0.9rem;">
            <p class="mb-0">
                Sistem Peminjaman Alat &copy; <?= date('Y') ?> | 
                <span class="text-primary fw-bold"><?= $totalCategories ?> Kategori</span> • 
                <span class="text-success fw-bold"><?= $totalAlat ?> Alat</span>
            </p>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS (Animate On Scroll)
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
        
        $(document).ready(function() {
            const sidebar = $('#sidebar');
            const mainContent = $('#mainContent');
            const toggleBtn = $('#sidebarToggle');
            const mobileMenuToggle = $('#mobileMenuToggle');
            const sidebarOverlay = $('#sidebarOverlay');
            
            // Check saved preference for desktop
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            
            // Fungsi untuk handle responsive behavior
            function handleResponsive() {
                if (window.innerWidth < 992) {
                    // Mode mobile
                    mobileMenuToggle.show();
                    toggleBtn.hide();
                    
                    // Pastikan sidebar dalam keadaan default untuk mobile
                    sidebar.removeClass('collapsed');
                    sidebar.removeClass('show');
                    mainContent.removeClass('expanded');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                    $('body').css('overflow', 'auto');
                    
                } else {
                    // Mode desktop
                    mobileMenuToggle.hide();
                    sidebarOverlay.removeClass('show');
                    $('body').css('overflow', 'auto');
                    toggleBtn.show();
                    
                    // Restore saved preference for desktop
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
            
            // Panggil fungsi saat halaman dimuat
            handleResponsive();
            
            // Toggle sidebar untuk desktop
            toggleBtn.click(function() {
                if (window.innerWidth >= 992) {
                    sidebar.toggleClass('collapsed');
                    mainContent.toggleClass('expanded');
                    
                    // Save preference
                    localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
                    
                    // Change icon with animation
                    const icon = toggleBtn.find('i');
                    if (sidebar.hasClass('collapsed')) {
                        icon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
                    } else {
                        icon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
                    }
                    
                    // Add animation to toggle button
                    toggleBtn.css('transform', 'rotate(180deg)');
                    setTimeout(() => {
                        toggleBtn.css('transform', '');
                    }, 300);
                }
            });
            
            // Toggle sidebar untuk mobile
            mobileMenuToggle.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.toggleClass('show');
                    sidebarOverlay.toggleClass('show');
                    
                    // Ubah ikon
                    const icon = mobileMenuToggle.find('i');
                    if (sidebar.hasClass('show')) {
                        icon.removeClass('fa-bars').addClass('fa-times');
                        $('body').css('overflow', 'hidden');
                    } else {
                        icon.removeClass('fa-times').addClass('fa-bars');
                        $('body').css('overflow', 'auto');
                    }
                }
            });
            
            // Tutup sidebar ketika overlay diklik (mobile)
            sidebarOverlay.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                    $('body').css('overflow', 'auto');
                }
            });
            
            // Tutup sidebar ketika item navigasi diklik (mobile)
            $('.nav-link').click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                    $('body').css('overflow', 'auto');
                }
            });
            
            // Handle window resize
            $(window).resize(function() {
                handleResponsive();
                highlightActiveNav();
            });
            
            // Highlight active nav item
            function highlightActiveNav() {
                const currentPath = window.location.pathname;
                $('.nav-link').each(function() {
                    const linkPath = $(this).attr('href');
                    if (currentPath.includes(linkPath) || 
                        (currentPath.includes('admin/categories') && linkPath.includes('admin/categories'))) {
                        $(this).addClass('active');
                    } else {
                        $(this).removeClass('active');
                    }
                });
            }
            
            highlightActiveNav();
            
            // Refresh button animation
            $('#refreshBtn').click(function() {
                const btn = $(this);
                btn.css('transform', 'rotate(180deg)');
                
                // Simulate refresh
                setTimeout(() => {
                    location.reload();
                }, 500);
            });
            
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Add hover effect to category cards
            $('.category-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-5px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
            
            // Logout confirmation
            $('.sidebar-footer .btn').click(function(e) {
                if (!confirm('Apakah Anda yakin ingin logout?')) {
                    e.preventDefault();
                }
            });
        });
        
        // Show loading overlay
        function showLoading() {
            $('#loadingOverlay').fadeIn();
        }
        
        // Hide loading overlay
        function hideLoading() {
            $('#loadingOverlay').fadeOut();
        }
        
        // Confirm delete function
        function confirmDelete(categoryId, categoryName, alatCount) {
            if (alatCount > 0) {
                Swal.fire({
                    title: 'Tidak Dapat Dihapus',
                    html: `Kategori <strong>${categoryName}</strong> tidak dapat dihapus karena masih digunakan oleh ${alatCount} alat.<br><br>Harap pindahkan atau hapus alat-alat tersebut terlebih dahulu.`,
                    icon: 'warning',
                    confirmButtonColor: '#3b82f6',
                    confirmButtonText: 'OK',
                    reverseButtons: true
                });
            } else {
                Swal.fire({
                    title: 'Hapus Kategori?',
                    html: `Anda akan menghapus kategori <strong>${categoryName}</strong>.<br> Tindakan ini tidak dapat dibatalkan!`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        showLoading();
                        window.location.href = `<?= base_url('admin/categories/delete/') ?>${categoryId}`;
                    }
                });
            }
        }
    </script>
</body>
</html>