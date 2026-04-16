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
            --gray-50: #f9fafb;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-600: #6b7280;
            --gray-700: #4b5563;
            --gray-800: #1f2937;
            --white: #ffffff;
            --sidebar-width: 260px;
            --header-height: 70px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --transition: all 0.2s ease;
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

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 10px;
        }

        /* Filter Card */
        .filter-card {
            background: var(--white);
            border-radius: 16px;
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .filter-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--gray-200);
        }

        .filter-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-title i {
            color: var(--primary-color);
        }

        /* Form Elements */
        .form-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
        }

        /* Log Card */
        .log-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .log-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .log-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .log-title i {
            color: var(--primary-color);
        }

        .badge-count {
            background: var(--gray-100);
            color: var(--gray-600);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        /* Activity List */
        .activity-list {
            max-height: 600px;
            overflow-y: auto;
            padding: 0 20px;
        }

        .activity-list::-webkit-scrollbar {
            width: 6px;
        }

        .activity-list::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 10px;
        }

        .activity-list::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 10px;
        }

        /* Log Item */
        .log-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 16px 12px;
            border-bottom: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .log-item:last-child {
            border-bottom: none;
        }

        .log-item:hover {
            background: var(--gray-50);
            border-radius: 10px;
            transform: translateX(5px);
        }

        .log-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        .log-icon.login { background: var(--primary-soft); color: var(--primary-color); }
        .log-icon.add { background: var(--success-soft); color: var(--success-color); }
        .log-icon.update { background: #e0f2fe; color: #0284c7; }
        .log-icon.delete { background: var(--danger-soft); color: var(--danger-color); }
        .log-icon.loan { background: var(--warning-soft); color: var(--warning-color); }
        .log-icon.return { background: #ede9fe; color: #7c3aed; }

        .log-content {
            flex: 1;
        }

        .log-user-info {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 4px;
        }

        .log-user {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        .log-role {
            font-size: 0.75rem;
            padding: 2px 8px;
            border-radius: 12px;
            background: var(--gray-100);
            color: var(--gray-600);
        }

        .log-role.admin { background: var(--primary-soft); color: var(--primary-color); }
        .log-role.petugas { background: #e0f2fe; color: #0284c7; }
        .log-role.peminjam { background: var(--success-soft); color: var(--success-color); }

        .log-activity {
            font-size: 0.95rem;
            color: var(--gray-700);
            margin-bottom: 6px;
        }

        .log-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
        }

        .log-time {
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        .log-id {
            font-size: 0.75rem;
            color: var(--gray-400);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray-600);
        }

        .empty-state i {
            font-size: 3.5rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray-500);
            max-width: 400px;
            margin: 0 auto;
        }

        /* Pagination */
        .card-footer {
            background: var(--white);
            border-top: 1px solid var(--gray-200);
            padding: 20px 24px;
        }

        .pagination-custom {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 5px;
        }

        .page-link {
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
            padding: 8px 14px;
            border-radius: 8px;
            transition: var(--transition);
            background: var(--white);
        }

        .page-link:hover {
            background: var(--gray-100);
            color: var(--primary-color);
            border-color: var(--gray-300);
        }

        .page-item.active .page-link {
            background: var(--primary-soft);
            color: var(--primary-color);
            border-color: var(--primary-light);
            font-weight: 500;
        }

        .page-item.disabled .page-link {
            background: var(--gray-100);
            color: var(--gray-400);
            cursor: not-allowed;
        }

        /* Button Styles */
        .btn-primary-custom {
            background: var(--primary-soft);
            color: var(--primary-color);
            border: 1px solid transparent;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-primary-custom:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-outline-secondary {
            background: transparent;
            color: var(--gray-600);
            border: 1px solid var(--gray-200);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-outline-secondary:hover {
            background: var(--gray-100);
            color: var(--gray-800);
        }

        .btn-danger-custom {
            background: var(--danger-soft);
            color: var(--danger-color);
            border: 1px solid transparent;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-danger-custom:hover {
            background: var(--danger-color);
            color: white;
        }

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 20px;
            overflow: hidden;
        }

        .modal-header {
            background: var(--gray-50);
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-200);
        }

        .modal-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            padding: 16px 24px;
            border-top: 1px solid var(--gray-200);
            background: var(--gray-50);
        }

        /* Footer */
        .dashboard-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-200);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .main-content {
                padding: 20px;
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
            
            .filter-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
        }

        @media (max-width: 768px) {
            .top-bar {
                margin-top: 60px;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            
            .quick-actions {
                width: 100%;
                justify-content: flex-start;
            }
            
            .filter-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .log-item {
                flex-direction: column;
            }
            
            .log-meta {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .row.g-3 > [class*="col-"] {
                margin-bottom: 10px;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 15px;
            }
            
            .top-bar {
                padding: 16px;
                margin-top: 50px;
            }
            
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .filter-card, .log-card {
                padding: 16px;
            }
            
            .log-header {
                padding: 16px;
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .quick-actions {
                flex-wrap: wrap;
            }
            
            .empty-state {
                padding: 40px 15px;
            }
            
            .empty-state i {
                font-size: 3rem;
            }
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
                <a href="<?= base_url('admin/returns') ?>" class="nav-link " data-tooltip="Pengembalian">
                    <i class="fas fa-undo-alt"></i>
                    <span>Pengembalian</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/activities') ?>" class="nav-link active" data-tooltip="Log Aktivitas">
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
                <h1>Log Aktivitas</h1>
                <p>Riwayat aktivitas sistem <?= date('l, d F Y') ?></p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/activities/export') ?>?<?= http_build_query($filters) ?>" class="btn-primary-custom">
                    <i class="fas fa-file-export"></i> <span class="d-none d-sm-inline">Export CSV</span>
                </a>
                <button class="btn-outline-secondary" id="refreshBtn">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
        
        <!-- Filter Card -->
        <div class="filter-card">
            <div class="filter-header">
                <h4 class="filter-title">
                    <i class="fas fa-filter"></i>
                    Filter Log
                </h4>
                <button class="btn-outline-secondary" id="resetFilter">
                    <i class="fas fa-redo"></i> Reset
                </button>
            </div>
            
            <form method="get" action="<?= base_url('admin/activities') ?>" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="search" class="form-label">Cari</label>
                        <input type="text" class="form-control" id="search" name="search" 
                               placeholder="Cari aktivitas atau pengguna..." value="<?= esc($filters['search'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-3">
                        <label for="date_from" class="form-label">Dari Tanggal</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" 
                               value="<?= esc($filters['date_from'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-3">
                        <label for="date_to" class="form-label">Sampai Tanggal</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" 
                               value="<?= esc($filters['date_to'] ?? '') ?>">
                    </div>
                    
                    <div class="col-md-2">
                        <label for="user_id" class="form-label">Pengguna</label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="all">Semua</option>
                            <?php foreach ($users as $user_item): ?>
                                <option value="<?= $user_item->id_user ?>" 
                                    <?= ($filters['user_id'] ?? '') == $user_item->id_user ? 'selected' : '' ?>>
                                    <?= $user_item->nama ?> (<?= $user_item->nama_role ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="col-12">
                        <div class="d-flex justify-content-end gap-2 flex-wrap">
                            <button type="button" class="btn-outline-secondary" data-bs-toggle="modal" data-bs-target="#clearLogsModal">
                                <i class="fas fa-trash-alt"></i> <span class="d-none d-md-inline">Hapus Log Lama</span>
                            </button>
                            <button type="submit" class="btn-primary-custom">
                                <i class="fas fa-search"></i> Terapkan Filter
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Log Card -->
        <div class="log-card">
            <div class="log-header">
                <h3 class="log-title">
                    <i class="fas fa-history"></i>
                    Riwayat Aktivitas
                </h3>
                <span class="badge-count">Total: <?= $pager['total'] ?></span>
            </div>
            
            <div class="activity-list">
                <?php if (!empty($logs)): ?>
                    <?php foreach ($logs as $log): 
                        $icon_class = 'update';
                        $activity_lower = strtolower($log->aktivitas);
                        
                        if (strpos($activity_lower, 'login') !== false) {
                            $icon_class = 'login';
                        } elseif (strpos($activity_lower, 'tambah') !== false || strpos($activity_lower, 'add') !== false) {
                            $icon_class = 'add';
                        } elseif (strpos($activity_lower, 'hapus') !== false || strpos($activity_lower, 'delete') !== false) {
                            $icon_class = 'delete';
                        } elseif (strpos($activity_lower, 'pinjam') !== false) {
                            $icon_class = 'loan';
                        } elseif (strpos($activity_lower, 'kembali') !== false) {
                            $icon_class = 'return';
                        }
                    ?>
                    <div class="log-item">
                        <div class="log-icon <?= $icon_class ?>">
                            <i class="fas fa-<?= 
                                $icon_class == 'login' ? 'sign-in-alt' : 
                                ($icon_class == 'add' ? 'plus' : 
                                ($icon_class == 'delete' ? 'trash-alt' : 
                                ($icon_class == 'loan' ? 'hand-holding' : 
                                ($icon_class == 'return' ? 'undo-alt' : 'edit')))) 
                            ?>"></i>
                        </div>
                        
                        <div class="log-content">
                            <div class="log-user-info">
                                <span class="log-user"><?= $log->nama ?></span>
                                <span class="log-role <?= strtolower($log->nama_role) ?>"><?= $log->nama_role ?></span>
                                <small class="text-muted">@<?= $log->username ?></small>
                            </div>
                            
                            <div class="log-activity"><?= $log->aktivitas ?></div>
                            
                            <div class="log-meta">
                                <span class="log-time">
                                    <i class="far fa-clock me-1"></i>
                                    <?= date('d F Y H:i:s', strtotime($log->waktu)) ?>
                                </span>
                                <span class="log-id">ID: #<?= $log->id_log ?></span>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-history"></i>
                        <h4>Tidak ada aktivitas ditemukan</h4>
                        <p>Coba ubah filter pencarian Anda atau lihat periode waktu yang berbeda.</p>
                    </div>
                <?php endif; ?>
            </div>
            
            <?php if (!empty($logs)): ?>
            <div class="card-footer">
                <nav aria-label="Page navigation">
                    <ul class="pagination-custom">
                        <?php
                        $totalPages = ceil($pager['total'] / $pager['perPage']);
                        $currentPage = $pager['currentPage'];
                        $visiblePages = 5;
                        
                        // Previous button
                        if ($currentPage > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= base_url('admin/activities?page=' . ($currentPage - 1) . '&' . http_build_query($filters)) ?>">
                                    <i class="fas fa-chevron-left"></i>
                                </a>
                            </li>
                        <?php endif;
                        
                        // Page numbers
                        $startPage = max(1, $currentPage - floor($visiblePages / 2));
                        $endPage = min($totalPages, $startPage + $visiblePages - 1);
                        $startPage = max(1, $endPage - $visiblePages + 1);
                        
                        for ($i = $startPage; $i <= $endPage; $i++): ?>
                            <li class="page-item <?= $i == $currentPage ? 'active' : '' ?>">
                                <a class="page-link" href="<?= base_url('admin/activities?page=' . $i . '&' . http_build_query($filters)) ?>">
                                    <?= $i ?>
                                </a>
                            </li>
                        <?php endfor;
                        
                        // Next button
                        if ($currentPage < $totalPages): ?>
                            <li class="page-item">
                                <a class="page-link" href="<?= base_url('admin/activities?page=' . ($currentPage + 1) . '&' . http_build_query($filters)) ?>">
                                    <i class="fas fa-chevron-right"></i>
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                    <div class="text-center mt-3">
                        <small class="text-muted">
                            Menampilkan <?= min($pager['perPage'], count($logs)) ?> dari <?= $pager['total'] ?> log
                            (Halaman <?= $currentPage ?> dari <?= $totalPages ?>)
                        </small>
                    </div>
                </nav>
            </div>
            <?php endif; ?>
        </div>
        
        <!-- Footer -->
        <div class="dashboard-footer">
            <p class="mb-0">
                Sistem Peminjaman Alat &copy; <?= date('Y') ?> | 
                <span class="text-primary"><?= $pager['total'] ?> Log Aktivitas</span> • 
                <span id="currentTime"><?= date('H:i:s') ?></span>
            </p>
        </div>
    </div>
    
   <!-- Clear Logs Modal -->
<div class="modal fade" id="clearLogsModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-trash-alt text-danger"></i>
                    Hapus Log Lama
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('admin/activities/clear') ?>" method="post" id="clearLogsForm">
                <?= csrf_field() ?> <!-- Tambahkan CSRF protection -->
                <div class="modal-body">
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        Tindakan ini akan menghapus log aktivitas yang lebih lama dari periode yang ditentukan.
                        <strong>Data yang dihapus tidak dapat dikembalikan!</strong>
                    </div>
                    
                    <div class="mb-3">
                        <label for="days" class="form-label">Hapus log yang lebih lama dari:</label>
                        <select class="form-select" id="days" name="days" required>
                            <option value="30">30 hari</option>
                            <option value="60">60 hari</option>
                            <option value="90">90 hari</option>
                            <option value="180">180 hari</option>
                            <option value="365">1 tahun</option>
                        </select>
                        <div class="form-text">
                            Log yang akan dihapus: sebelum <span id="previewDate"></span>
                        </div>
                    </div>
                    
                    <!-- Confirmation checkbox -->
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" id="confirmDelete" required>
                        <label class="form-check-label text-danger" for="confirmDelete">
                            Saya mengerti bahwa tindakan ini tidak dapat dibatalkan dan akan menghapus data log secara permanen.
                        </label>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-danger-custom" id="confirmDeleteBtn" disabled>
                        <i class="fas fa-trash-alt me-2"></i> Hapus Log Lama
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        $(document).ready(function() {
            const sidebar = $('#sidebar');
            const mainContent = $('#mainContent');
            const toggleBtn = $('#sidebarToggle');
            const mobileMenuToggle = $('#mobileMenuToggle');
            const sidebarOverlay = $('#sidebarOverlay');
            
            // Check saved preference
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            
            function handleResponsive() {
                if (window.innerWidth < 992) {
                    mobileMenuToggle.show();
                    toggleBtn.hide();
                    
                    sidebar.removeClass('collapsed');
                    sidebar.removeClass('show');
                    mainContent.removeClass('expanded');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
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
            
            // Toggle sidebar untuk desktop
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
                }
            });
            
            // Toggle sidebar untuk mobile
            mobileMenuToggle.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.toggleClass('show');
                    sidebarOverlay.toggleClass('show');
                    
                    const icon = mobileMenuToggle.find('i');
                    if (sidebar.hasClass('show')) {
                        icon.removeClass('fa-bars').addClass('fa-times');
                    } else {
                        icon.removeClass('fa-times').addClass('fa-bars');
                    }
                }
            });
            
            // Tutup sidebar ketika overlay diklik
            sidebarOverlay.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                }
            });
            
            // Tutup sidebar ketika item navigasi diklik (mobile)
            $('.nav-link').click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                }
            });
            
            // Handle window resize
            $(window).resize(handleResponsive);
            
            // Reset filter
            $('#resetFilter').click(function() {
                $('#search').val('');
                $('#date_from').val('');
                $('#date_to').val('');
                $('#user_id').val('all');
                $('#filterForm').submit();
            });
            
            // Refresh button
            $('#refreshBtn').click(function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(() => {
                    location.reload();
                }, 500);
            });
            
            // Update time in footer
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
            
            // Date range validation
            $('#date_from, #date_to').change(function() {
                const from = $('#date_from').val();
                const to = $('#date_to').val();
                
                if (from && to && from > to) {
                    alert('Tanggal "Dari" tidak boleh lebih besar dari tanggal "Sampai"');
                    $('#date_from').val('');
                    $('#date_to').val('');
                }
            });
        });


        // Preview date untuk clear logs modal
$('#clearLogsModal').on('show.bs.modal', function() {
    const selectedDays = $('#days').val();
    const previewDate = new Date();
    previewDate.setDate(previewDate.getDate() - selectedDays);
    $('#previewDate').text(previewDate.toLocaleDateString('id-ID'));
});

$('#days').change(function() {
    const selectedDays = $(this).val();
    const previewDate = new Date();
    previewDate.setDate(previewDate.getDate() - selectedDays);
    $('#previewDate').text(previewDate.toLocaleDateString('id-ID'));
});

// Enable/disable delete button based on confirmation checkbox
$('#confirmDelete').change(function() {
    $('#confirmDeleteBtn').prop('disabled', !$(this).is(':checked'));
});

// Handle form submission with loading state
$('#clearLogsForm').on('submit', function() {
    const $btn = $('#confirmDeleteBtn');
    $btn.prop('disabled', true);
    $btn.html('<i class="fas fa-spinner fa-spin me-2"></i> Menghapus...');
    
    // Form akan submit secara normal
});
    </script>
</body>
</html>