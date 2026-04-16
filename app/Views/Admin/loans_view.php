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
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Date Range Picker -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
    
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
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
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
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary-custom:hover {
            background: var(--primary-light);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline-secondary {
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-700);
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-outline-secondary:hover {
            background: var(--gray-50);
            border-color: var(--gray-300);
            color: var(--gray-800);
        }

        /* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: var(--white);
    border-radius: 16px;
    padding: 20px;
    box-shadow: var(--shadow-sm);
    border: 1px solid var(--gray-200);
    transition: var(--transition);
    display: flex;
    flex-direction: column;
    align-items: center; /* Menengahkan semua konten secara horizontal */
    text-align: center;
}

.stat-card:hover {
    box-shadow: var(--shadow-md);
    border-color: var(--primary-light);
}

.stat-header {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 16px;
    width: 100%;
}

.stat-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.4rem;
    margin: 0 auto;
}

/* Warna icon untuk masing-masing status */
.stat-icon.waiting { background: var(--warning-soft); color: var(--warning-color); }
.stat-icon.approved { background: var(--info-soft); color: var(--info-color); }
.stat-icon.borrowed { background: var(--success-soft); color: var(--success-color); }
.stat-icon.completed { background: var(--danger-soft); color: var(--danger-color); }

.stat-number {
    font-size: 2rem;
    font-weight: 600;
    color: var(--gray-800);
    margin-bottom: 4px;
    line-height: 1.2;
}

.stat-label {
    color: var(--gray-600);
    font-size: 0.9rem;
    margin: 0;
}

        /* Content Card */
        .content-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: var(--white);
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .card-title i {
            color: var(--primary-color);
        }

        .card-body {
            padding: 24px;
        }

        /* Status Badges */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .badge-menunggu {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .badge-disetujui {
            background: var(--info-soft);
            color: var(--info-color);
        }

        .badge-dipinjam {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-selesai {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .badge-terlambat {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        /* Filter Section */
        .filter-section {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-bottom: 20px;
        }

        .filter-btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-700);
            font-size: 0.9rem;
            transition: var(--transition);
            cursor: pointer;
            text-decoration: none;
        }

        .filter-btn:hover {
            border-color: var(--primary-color);
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .filter-btn.active {
            border-color: var(--primary-color);
            background: var(--primary-color);
            color: white;
        }

        .filter-btn i {
            margin-right: 6px;
        }

        /* Advanced Filter */
        .advanced-filter {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--gray-200);
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .filter-group label {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--gray-700);
        }

        .filter-group select,
        .filter-group input {
            padding: 8px 12px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .filter-group select:focus,
        .filter-group input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 2px var(--primary-soft);
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 15px;
        }

        /* DataTable */
        .data-table-wrapper {
            overflow-x: auto;
        }

        .dataTable {
            width: 100% !important;
        }

        .dataTable thead th {
            background: var(--gray-50);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 12px;
            border-bottom: 1px solid var(--gray-200);
        }

        .dataTable tbody td {
            padding: 12px;
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .dataTable tbody tr:hover {
            background: var(--gray-50);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 6px 10px;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            font-size: 0.8rem;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        .btn-approve {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .btn-approve:hover {
            background: var(--success-color);
            color: white;
        }

        .btn-reject {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .btn-reject:hover {
            background: var(--danger-color);
            color: white;
        }

        .btn-process {
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .btn-process:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-return {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .btn-return:hover {
            background: var(--warning-color);
            color: white;
        }

        .btn-detail {
            background: var(--gray-100);
            color: var(--gray-700);
        }

        .btn-detail:hover {
            background: var(--gray-200);
            color: var(--gray-800);
        }

        .btn-edit {
            background: var(--info-soft);
            color: var(--info-color);
        }

        .btn-edit:hover {
            background: var(--info-color);
            color: white;
        }

        .btn-delete {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .btn-delete:hover {
            background: var(--danger-color);
            color: white;
        }

        /* DataTable Custom */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter,
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            margin-top: 15px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 6px 12px;
            margin-left: 8px;
        }

        .dataTables_wrapper .dataTables_length select {
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 4px 8px;
            margin: 0 4px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 6px 12px;
            margin: 0 2px;
            border-radius: 6px;
            border: 1px solid var(--gray-200);
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white !important;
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

        .footer-stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 8px;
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
                gap: 12px;
                padding: 16px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                width: 100%;
            }
            
            .btn-primary-custom {
                width: 100%;
                justify-content: center;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px;
            }
            
            .card-body {
                padding: 16px;
            }
            
            .filter-section {
                flex-direction: column;
            }
            
            .filter-btn {
                width: 100%;
                text-align: center;
            }
            
            .filter-row {
                grid-template-columns: 1fr;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .footer-stats {
                flex-direction: column;
                gap: 5px;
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
                <a href="<?= base_url('admin/loans') ?>" class="nav-link active" data-tooltip="Peminjaman">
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
                <h1>Manajemen Peminjaman</h1>
                <p>Kelola semua proses peminjaman alat dalam sistem</p>
            </div>
            
            <div class="quick-actions">
                <button onclick="resetAllFilters()" class="btn-outline-secondary">
                    <i class="fas fa-undo me-2"></i> Reset Filter
                </button>
                <a href="<?= base_url('admin/loans/create') ?>" class="btn-primary-custom">
                    <i class="fas fa-plus me-2"></i> Tambah Peminjaman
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
        $menunggu = array_filter($loans, function($loan) { return $loan['status'] == 'menunggu'; });
        $disetujui = array_filter($loans, function($loan) { return $loan['status'] == 'disetujui'; });
        $dipinjam = array_filter($loans, function($loan) { return $loan['status'] == 'dipinjam'; });
        $selesai = array_filter($loans, function($loan) { return $loan['status'] == 'selesai'; });
        $terlambat = array_filter($loans, function($loan) { 
            $today = new DateTime();
            $returnDate = new DateTime($loan['tanggal_kembali']);
            return $loan['status'] == 'dipinjam' && $today > $returnDate;
        });
        ?>
        
        <!-- Stats Overview -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon waiting">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-number"><?= count($menunggu) ?></div>
        <div class="stat-label">Menunggu Persetujuan</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon approved">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-number"><?= count($disetujui) ?></div>
        <div class="stat-label">Disetujui</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon borrowed">
                <i class="fas fa-hand-holding"></i>
            </div>
        </div>
        <div class="stat-number"><?= count($dipinjam) ?></div>
        <div class="stat-label">Sedang Dipinjam</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon completed">
                <i class="fas fa-check-double"></i>
            </div>
        </div>
        <div class="stat-number"><?= count($selesai) ?></div>
        <div class="stat-label">Selesai</div>
    </div>
</div>
        
        <!-- Quick Filter Section -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-filter"></i>
                    Filter Cepat
                </h3>
                <button onclick="toggleAdvancedFilter()" class="btn-outline-secondary">
                    <i class="fas fa-sliders-h me-2"></i> Filter Lanjutan
                </button>
            </div>
            <div class="card-body">
                <div class="filter-section">
                    <a href="javascript:void(0)" onclick="applyQuickFilter('all')" class="filter-btn <?= !isset($statusFilter) ? 'active' : '' ?>">
                        <i class="fas fa-list"></i> Semua (<?= count($loans) ?>)
                    </a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('menunggu')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'menunggu' ? 'active' : '' ?>">
                        <i class="fas fa-clock" style="color: var(--warning-color);"></i> Menunggu (<?= count($menunggu) ?>)
                    </a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('disetujui')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'disetujui' ? 'active' : '' ?>">
                        <i class="fas fa-check-circle" style="color: var(--info-color);"></i> Disetujui (<?= count($disetujui) ?>)
                    </a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('dipinjam')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'dipinjam' ? 'active' : '' ?>">
                        <i class="fas fa-hand-holding" style="color: var(--success-color);"></i> Dipinjam (<?= count($dipinjam) ?>)
                    </a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('selesai')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'selesai' ? 'active' : '' ?>">
                        <i class="fas fa-check-double" style="color: var(--danger-color);"></i> Selesai (<?= count($selesai) ?>)
                    </a>
                    <a href="javascript:void(0)" onclick="applyQuickFilter('terlambat')" class="filter-btn <?= isset($statusFilter) && $statusFilter == 'terlambat' ? 'active' : '' ?>">
                        <i class="fas fa-exclamation-triangle" style="color: var(--danger-color);"></i> Terlambat (<?= count($terlambat) ?>)
                    </a>
                </div>
                
                <!-- Advanced Filter Panel -->
                <div id="advancedFilterPanel" class="advanced-filter" style="display: none;">
                    <div class="filter-row">
                        <div class="filter-group">
                            <label><i class="fas fa-user me-1"></i> Nama Peminjam</label>
                            <input type="text" id="filterPeminjam" class="form-control" placeholder="Cari nama peminjam...">
                        </div>
                        <div class="filter-group">
                            <label><i class="fas fa-tools me-1"></i> Nama Alat</label>
                            <input type="text" id="filterAlat" class="form-control" placeholder="Cari nama alat...">
                        </div>
                        <div class="filter-group">
                            <label><i class="fas fa-calendar-alt me-1"></i> Rentang Tanggal Pinjam</label>
                            <input type="text" id="filterTanggalPinjam" class="form-control" placeholder="Pilih rentang tanggal">
                        </div>
                    </div>
                    <div class="filter-actions">
                        <button onclick="applyAdvancedFilters()" class="btn-primary-custom">
                            <i class="fas fa-search me-2"></i> Terapkan Filter
                        </button>
                        <button onclick="resetAdvancedFilters()" class="btn-outline-secondary">
                            <i class="fas fa-undo me-2"></i> Reset
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Loans DataTable -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-table"></i>
                    Daftar Peminjaman
                </h3>
            </div>
            <div class="card-body">
                <div class="data-table-wrapper">
                    <table id="loansTable" class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Peminjam</th>
                                <th>Alat</th>
                                <th>Kategori</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans as $loan): 
                                $date1 = new DateTime($loan['tanggal_pinjam']);
                                $date2 = new DateTime($loan['tanggal_kembali']);
                                $interval = $date1->diff($date2);
                                $durasi = $interval->days;
                                
                                $today = new DateTime();
                                $returnDate = new DateTime($loan['tanggal_kembali']);
                                $isOverdue = ($loan['status'] == 'dipinjam' && $today > $returnDate);
                                $status = $isOverdue ? 'terlambat' : $loan['status'];
                                $statusText = $isOverdue ? 'Terlambat' : ucfirst($loan['status']);
                                $statusClass = $isOverdue ? 'terlambat' : $loan['status'];
                            ?>
                            <tr data-status="<?= $status ?>" data-peminjam="<?= strtolower($loan['nama_peminjam']) ?>" data-alat="<?= strtolower($loan['nama_alat']) ?>" data-kategori="<?= strtolower($loan['nama_kategori']) ?>" data-tanggal-pinjam="<?= $loan['tanggal_pinjam'] ?>" data-tanggal-kembali="<?= $loan['tanggal_kembali'] ?>" data-durasi="<?= $durasi ?>">
                                <td>#<?= $loan['id_peminjaman'] ?></td>
                                <td>
                                    <strong><?= $loan['nama_peminjam'] ?></strong>
                                    <small class="d-block text-muted"><?= $loan['email'] ?? '-' ?></small>
                                </td>
                                <td><?= $loan['nama_alat'] ?></td>
                                <td><?= $loan['nama_kategori'] ?></td>
                                <td><?= date('d/m/Y', strtotime($loan['tanggal_pinjam'])) ?></td>
                                <td><?= date('d/m/Y', strtotime($loan['tanggal_kembali'])) ?></td>
                                <td><?= $durasi ?> hari</td>
                                <td>
                                    <span class="status-badge badge-<?= $statusClass ?>">
                                        <i class="fas fa-circle"></i>
                                        <?= $statusText ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="<?= base_url('admin/loans/detail/' . $loan['id_peminjaman']) ?>" class="action-btn btn-detail" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        
                                        <?php if ($loan['status'] == 'menunggu'): ?>
                                            <a href="<?= base_url('admin/loans/confirm/' . $loan['id_peminjaman']) ?>" class="action-btn btn-approve" title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </a>
                                            <a href="<?= base_url('admin/loans/reject/' . $loan['id_peminjaman']) ?>" class="action-btn btn-reject" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        <?php elseif ($loan['status'] == 'disetujui'): ?>
                                            <a href="<?= base_url('admin/loans/process/' . $loan['id_peminjaman']) ?>" class="action-btn btn-process" title="Proses">
                                                <i class="fas fa-play"></i>
                                            </a>
                                        <?php elseif ($loan['status'] == 'dipinjam'): ?>
                                            <a href="<?= base_url('admin/loans/return/' . $loan['id_peminjaman']) ?>" class="action-btn btn-return" title="Kembalikan">
                                                <i class="fas fa-undo-alt"></i>
                                            </a>
                                        <?php endif; ?>
                                        
                                        <a href="<?= base_url('admin/loans/edit/' . $loan['id_peminjaman']) ?>" class="action-btn btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        
                                        <?php if ($loan['status'] != 'dipinjam' && $loan['status'] != 'terlambat'): ?>
                                            <button onclick="confirmDelete(<?= $loan['id_peminjaman'] ?>, '<?= $loan['nama_alat'] ?>')" class="action-btn btn-delete" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-list me-1" style="color: var(--primary-color);"></i> <span id="totalCount"><?= count($loans) ?></span> Total</span>
                <span><i class="fas fa-clock me-1" style="color: var(--warning-color);"></i> <?= count($menunggu) ?> Menunggu</span>
                <span><i class="fas fa-hand-holding me-1" style="color: var(--success-color);"></i> <?= count($dipinjam) ?> Aktif</span>
                <span><i class="fas fa-exclamation-triangle me-1" style="color: var(--danger-color);"></i> <?= count($terlambat) ?> Terlambat</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.5.0/js/responsive.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        let dataTable;
        let currentFilters = {
            status: 'all',
            peminjam: '',
            alat: '',
            kategori: '',
            tanggalPinjamStart: '',
            tanggalPinjamEnd: '',
            tanggalKembaliStart: '',
            tanggalKembaliEnd: '',
            durasi: ''
        };
        
        $(document).ready(function() {
            // Initialize DataTable
            dataTable = $('#loansTable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                order: [[4, 'desc']], // Sort by tanggal pinjam descending
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
                columnDefs: [
                    { orderable: false, targets: [8] } // Disable sorting on action column
                ]
            });
            
            // Update total count
            dataTable.on('draw', function() {
                $('#totalCount').text(dataTable.rows({search: 'applied'}).count());
            });
            
            // Initialize Select2
            $('#filterKategori').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });
            
            // Initialize Date Range Pickers
            $('#filterTanggalPinjam').daterangepicker({
                autoUpdateInput: false,
                locale: {
                    format: 'DD/MM/YYYY',
                    cancelLabel: 'Clear'
                }
            });
            
            $('#filterTanggalPinjam').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
                currentFilters.tanggalPinjamStart = picker.startDate.format('YYYY-MM-DD');
                currentFilters.tanggalPinjamEnd = picker.endDate.format('YYYY-MM-DD');
            });
            
            $('#filterTanggalPinjam').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
                currentFilters.tanggalPinjamStart = '';
                currentFilters.tanggalPinjamEnd = '';
            });
            
            $('#filterTanggalKembali').daterangepicker({
                autoUpdateInput: false,
                locale: {
                    format: 'DD/MM/YYYY',
                    cancelLabel: 'Clear'
                }
            });
            
            $('#filterTanggalKembali').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
                currentFilters.tanggalKembaliStart = picker.startDate.format('YYYY-MM-DD');
                currentFilters.tanggalKembaliEnd = picker.endDate.format('YYYY-MM-DD');
            });
            
            $('#filterTanggalKembali').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
                currentFilters.tanggalKembaliStart = '';
                currentFilters.tanggalKembaliEnd = '';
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
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Update time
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
        });
        
        // Filter Functions
        function applyQuickFilter(status) {
            currentFilters.status = status;
            
            if (status === 'all') {
                dataTable.columns().search('').draw();
            } else {
                // Search by status attribute
                dataTable.rows().every(function() {
                    const row = this.node();
                    const rowStatus = $(row).data('status');
                    if (status === 'terlambat') {
                        $(row).toggle(rowStatus === 'terlambat');
                    } else {
                        $(row).toggle(rowStatus === status);
                    }
                });
                dataTable.draw();
            }
            
            // Update active class
            $('.filter-btn').removeClass('active');
            $(`[onclick="applyQuickFilter('${status}')"]`).addClass('active');
        }
        
        function toggleAdvancedFilter() {
            $('#advancedFilterPanel').slideToggle();
        }
        
        function applyAdvancedFilters() {
            currentFilters.peminjam = $('#filterPeminjam').val().toLowerCase();
            currentFilters.alat = $('#filterAlat').val().toLowerCase();
            currentFilters.kategori = $('#filterKategori').val();
            currentFilters.durasi = $('#filterDurasi').val();
            
            // Apply custom filtering
            $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                const row = dataTable.row(dataIndex).node();
                const peminjam = $(row).data('peminjam');
                const alat = $(row).data('alat');
                const kategori = $(row).data('kategori');
                const tanggalPinjam = $(row).data('tanggal-pinjam');
                const tanggalKembali = $(row).data('tanggal-kembali');
                const durasi = parseInt($(row).data('durasi'));
                
                // Filter by peminjam
                if (currentFilters.peminjam && !peminjam.includes(currentFilters.peminjam)) {
                    return false;
                }
                
                // Filter by alat
                if (currentFilters.alat && !alat.includes(currentFilters.alat)) {
                    return false;
                }
                
                // Filter by kategori
                if (currentFilters.kategori && kategori !== currentFilters.kategori.toLowerCase()) {
                    return false;
                }
                
                // Filter by tanggal pinjam range
                if (currentFilters.tanggalPinjamStart && currentFilters.tanggalPinjamEnd) {
                    const pinjamDate = new Date(tanggalPinjam);
                    const startDate = new Date(currentFilters.tanggalPinjamStart);
                    const endDate = new Date(currentFilters.tanggalPinjamEnd);
                    if (pinjamDate < startDate || pinjamDate > endDate) {
                        return false;
                    }
                }
                
                // Filter by tanggal kembali range
                if (currentFilters.tanggalKembaliStart && currentFilters.tanggalKembaliEnd) {
                    const kembaliDate = new Date(tanggalKembali);
                    const startDate = new Date(currentFilters.tanggalKembaliStart);
                    const endDate = new Date(currentFilters.tanggalKembaliEnd);
                    if (kembaliDate < startDate || kembaliDate > endDate) {
                        return false;
                    }
                }
                
                // Filter by durasi
                if (currentFilters.durasi) {
                    const durasiRange = currentFilters.durasi.split('-');
                    if (durasiRange.length === 2) {
                        const minDurasi = parseInt(durasiRange[0]);
                        const maxDurasi = parseInt(durasiRange[1]);
                        if (durasi < minDurasi || durasi > maxDurasi) {
                            return false;
                        }
                    } else if (currentFilters.durasi === '30+') {
                        if (durasi <= 30) {
                            return false;
                        }
                    }
                }
                
                return true;
            });
            
            dataTable.draw();
            $.fn.dataTable.ext.search.pop();
            
            Swal.fire({
                icon: 'success',
                title: 'Filter Diterapkan',
                text: `Menampilkan ${dataTable.rows({filter: 'applied'}).count()} data`,
                timer: 1500,
                showConfirmButton: false
            });
        }
        
        function resetAdvancedFilters() {
            $('#filterPeminjam').val('');
            $('#filterAlat').val('');
            $('#filterKategori').val('').trigger('change');
            $('#filterTanggalPinjam').val('');
            $('#filterTanggalKembali').val('');
            $('#filterDurasi').val('');
            
            currentFilters = {
                status: 'all',
                peminjam: '',
                alat: '',
                kategori: '',
                tanggalPinjamStart: '',
                tanggalPinjamEnd: '',
                tanggalKembaliStart: '',
                tanggalKembaliEnd: '',
                durasi: ''
            };
            
            dataTable.columns().search('').draw();
            $('.filter-btn').removeClass('active');
            $('.filter-btn:first').addClass('active');
            
            Swal.fire({
                icon: 'info',
                title: 'Filter Direset',
                text: 'Semua filter telah dihapus',
                timer: 1500,
                showConfirmButton: false
            });
        }
        
        function resetAllFilters() {
            resetAdvancedFilters();
            applyQuickFilter('all');
        }
        
        // Export Functions
        function exportToExcel() {
            const exportData = [];
            const headers = ['ID', 'Peminjam', 'Email', 'Alat', 'Kategori', 'Tanggal Pinjam', 'Tanggal Kembali', 'Durasi (hari)', 'Status'];
            exportData.push(headers);
            
            dataTable.rows({filter: 'applied'}).every(function() {
                const row = this.data();
                exportData.push([
                    row[0].replace('#', ''),
                    row[1].replace(/<[^>]*>/g, '').split('\n')[0],
                    row[1].match(/<small[^>]*>([^<]*)<\/small>/)?.[1] || '-',
                    row[2],
                    row[3],
                    row[4],
                    row[5],
                    row[6],
                    row[7].replace(/<[^>]*>/g, '')
                ]);
            });
            
            const ws = XLSX.utils.aoa_to_sheet(exportData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Data Peminjaman');
            XLSX.writeFile(wb, `peminjaman_${moment().format('YYYY-MM-DD_HH-mm-ss')}.xlsx`);
        }
        
        function printTable() {
            const printWindow = window.open('', '_blank');
            const tableHtml = dataTable.rows({filter: 'applied'}).nodes().to$().clone();
            
            printWindow.document.write(`
                <html>
                <head>
                    <title>Laporan Peminjaman</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        table { width: 100%; border-collapse: collapse; }
                        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
                        th { background-color: #f2f2f2; }
                        .header { text-align: center; margin-bottom: 20px; }
                        .footer { text-align: center; margin-top: 20px; font-size: 12px; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h2>Laporan Data Peminjaman</h2>
                        <p>Tanggal: ${moment().format('DD/MM/YYYY HH:mm:ss')}</p>
                        <p>Total Data: ${dataTable.rows({filter: 'applied'}).count()}</p>
                    </div>
                    ${tableHtml[0].outerHTML}
                    <div class="footer">
                        <p>Sistem Peminjaman Alat - Laporan resmi sistem</p>
                    </div>
                </body>
                </html>
            `);
            
            printWindow.document.close();
            printWindow.print();
        }
        
        // Show loading overlay
        function showLoading() {
            $('#loadingOverlay').fadeIn();
        }
        
        // Hide loading overlay
        function hideLoading() {
            $('#loadingOverlay').fadeOut();
        }
        
        // Confirm delete
        function confirmDelete(loanId, toolName) {
            Swal.fire({
                title: 'Hapus Peminjaman?',
                html: `Anda akan menghapus peminjaman untuk alat <strong>${toolName}</strong>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    window.location.href = `<?= base_url('admin/loans/delete/') ?>${loanId}`;
                }
            });
        }
    </script>
</body>
</html>