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
    
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.bootstrap5.min.css">
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Select2 -->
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

        /* Filter Section */
        .filter-section {
            background: var(--white);
            border-radius: 16px;
            padding: 20px 24px;
            margin-bottom: 24px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
        }

        .filter-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-title i {
            color: var(--primary-color);
        }

        .filter-group {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: flex-end;
        }

        .filter-item {
            flex: 1;
            min-width: 150px;
        }

        .filter-item label {
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--gray-600);
            margin-bottom: 4px;
            display: block;
        }

        .filter-item select,
        .filter-item input {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .filter-item select:focus,
        .filter-item input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 2px var(--primary-soft);
        }

        .filter-actions {
            display: flex;
            gap: 8px;
        }

        .btn-filter {
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            border: none;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-filter-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-filter-primary:hover {
            background: var(--primary-light);
        }

        .btn-filter-secondary {
            background: var(--gray-100);
            color: var(--gray-700);
        }

        .btn-filter-secondary:hover {
            background: var(--gray-200);
        }

        /* Stats Grid */
        .stats-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr); /* samakan jadi 2 kolom */
    gap: 24px;
    margin-bottom: 32px;
}

.stat-card {
    background: white;
    border-radius: 28px;
    padding: 24px 28px;
    box-shadow: 0 8px 20px rgba(0, 0, 0, 0.02),
                0 2px 6px rgba(0, 0, 0, 0.05);
    border: 1px solid #e9f0f3;
    transition: all 0.2s ease;

    display: flex;
    align-items: center;
    justify-content: space-between; /* penting */
}

.stat-card:hover {
    border-color: #bdd9e4;
    box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.08);
    transform: translateY(-2px);
}

/* kiri (teks) */
.stat-info {
    display: flex;
    flex-direction: column;
}

.stat-number {
    font-size: 2.8rem;
    font-weight: 800;
    color: #000;
    line-height: 1.1;
    letter-spacing: -0.5px;
}

.stat-label {
    font-size: 1rem;
    font-weight: 500;
    color: #5c6f87;
    margin-top: 6px;
}

/* kanan (icon) */
.stat-icon {
    width: 54px;
    height: 54px;
    background: #eef7f4;
    border-radius: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #2c8b7a;
    font-size: 1.8rem;
}
        /* Table Card */
        .table-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
        }

        .card-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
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

        .btn-add {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .btn-add:hover {
            background: var(--primary-light);
            color: white;
        }

        .btn-bulk-delete {
            background: var(--danger-color);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .btn-bulk-delete:hover {
            background: #dc2626;
            color: white;
        }

        .btn-bulk-delete:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Alert */
        .alert-custom {
            margin: 20px 24px 0 24px;
            border-radius: 12px;
            border: none;
            padding: 16px 20px;
        }

        /* Table Styles */
        .table-responsive {
            padding: 0 24px 24px 24px;
        }

        .table {
            margin-bottom: 0;
            width: 100% !important;
        }

        .table > :not(caption) > * > * {
            padding: 16px 12px;
            vertical-align: middle;
            border-bottom-color: var(--gray-200);
        }

        .table thead th {
            background: var(--gray-50);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.9rem;
            border-bottom: 1px solid var(--gray-200);
            white-space: nowrap;
        }

        .table tbody tr:hover {
            background: var(--gray-50);
        }

        /* Checkbox */
        .select-checkbox {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--primary-color);
        }

        .select-all {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--primary-color);
        }

        /* User Avatar in Table */
        .user-avatar-sm {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid var(--gray-200);
        }

        /* Role Badge */
        .role-badge {
            background: var(--primary-soft);
            color: var(--primary-color);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-block;
        }

        .role-badge.admin { background: #e0e7ff; color: #4f46e5; }
        .role-badge.petugas { background: #fef3c7; color: #d97706; }
        .role-badge.peminjam { background: #d1fae5; color: #059669; }

        /* Status Badge */
        .status-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-badge.aktif {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .status-badge.nonaktif {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .status-badge i {
            font-size: 8px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
        }

        .action-btn {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-view { background: var(--primary-color); }
        .btn-edit { background: var(--warning-color); }
        .btn-toggle { background: var(--success-color); }
        .btn-toggle.off { background: var(--gray-600); }
        .btn-delete { background: var(--danger-color); }

        /* DataTables Custom */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 20px;
        }

        .dataTables_wrapper .dataTables_length select,
        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 0.9rem;
        }

        /* Selected Row Highlight */
        .table tbody tr.selected {
            background-color: var(--primary-soft) !important;
        }

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 16px;
        }

        .modal-header {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 20px 24px;
        }

        .modal-header h5 {
            font-weight: 600;
            color: var(--gray-800);
        }

        .modal-body {
            padding: 24px;
        }

        .detail-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            border: 3px solid var(--gray-200);
            margin-bottom: 16px;
        }

        .info-table {
            width: 100%;
        }

        .info-table td {
            padding: 12px 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .info-table td:first-child {
            font-weight: 500;
            color: var(--gray-600);
            width: 35%;
        }

        .info-table td:last-child {
            color: var(--gray-800);
        }

        .info-table tr:last-child td {
            border-bottom: none;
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

        /* Selected Counter */
        .selected-counter {
            background: var(--primary-soft);
            color: var(--primary-color);
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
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
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .top-bar {
                margin-top: 60px;
                flex-direction: column;
                align-items: flex-start;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .filter-group {
                flex-direction: column;
            }
            
            .filter-item {
                width: 100%;
            }
            
            .filter-actions {
                width: 100%;
            }
            
            .btn-filter {
                flex: 1;
                text-align: center;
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
                <a href="<?= base_url('admin/users') ?>" class="nav-link active" data-tooltip="Manajemen User">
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
                <h1 class="mb-1">Manajemen User</h1>
                <p class="mb-0 text-muted">Kelola data pengguna sistem peminjaman alat</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="<?= base_url('admin/users/create') ?>" class="btn-add">
                    <i class="fas fa-plus me-2"></i>Tambah User
                </a>
                <button class="btn btn-outline-secondary" id="refreshBtn">
                    <i class="fas fa-sync-alt me-2"></i>Refresh
                </button>
            </div>
        </div>
        
        <!-- Stats Overview -->
<div class="stats-grid">
    <?php
    $total_users = count($users);
    $active_users = count(array_filter($users, function($u) { return $u['status'] == 'aktif'; }));
    ?>
    
    <div class="stat-card" data-filter="all">
        <div class="stat-icon users">
            <i class="fas fa-users"></i>
        </div>
        <div class="stat-number"><?= $total_users ?></div>
        <div class="stat-label">Total Pengguna</div>
    </div>
    
    <div class="stat-card" data-filter="active">
        <div class="stat-icon active">
            <i class="fas fa-user-check"></i>
        </div>
        <div class="stat-number"><?= $active_users ?></div>
        <div class="stat-label">Pengguna Aktif</div>
    </div>
</div>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-title">
                <i class="fas fa-filter"></i>
                <span>Filter Data</span>
            </div>
            <div class="filter-group">
                <div class="filter-item">
                    <label><i class="fas fa-search me-1"></i> Cari User</label>
                    <input type="text" id="searchInput" class="form-control" placeholder="Cari nama, username, email...">
                </div>
                <div class="filter-item">
                    <label><i class="fas fa-circle me-1"></i> Status</label>
                    <select id="statusFilter" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                </div>
                <div class="filter-item">
                    <label><i class="fas fa-calendar me-1"></i> Tanggal Registrasi</label>
                    <select id="dateFilter" class="form-select">
                        <option value="">Semua Waktu</option>
                        <option value="today">Hari Ini</option>
                        <option value="week">Minggu Ini</option>
                        <option value="month">Bulan Ini</option>
                        <option value="year">Tahun Ini</option>
                    </select>
                </div>
                <div class="filter-actions">
                    <button class="btn-filter btn-filter-primary" id="applyFilterBtn">
                        <i class="fas fa-check me-2"></i>Terapkan
                    </button>
                    <button class="btn-filter btn-filter-secondary" id="resetFilterBtn">
                        <i class="fas fa-undo-alt me-2"></i>Reset
                    </button>
                </div>
            </div>
        </div>
        
        <!-- User Table Card -->
        <div class="table-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users-cog"></i>
                    Daftar Pengguna
                </h3>
                <div class="d-flex align-items-center gap-3">
                    <div id="selectedCounter" class="selected-counter" style="display: none;">
                        <i class="fas fa-check-circle"></i>
                        <span id="selectedCount">0</span> user dipilih
                    </div>
                    <button id="bulkDeleteBtn" class="btn-bulk-delete" disabled>
                        <i class="fas fa-trash-alt me-2"></i>Hapus Masal
                    </button>
                </div>
            </div>
            
            <?php if (session()->getFlashdata('success')) : ?>
                <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            
            <div class="table-responsive">
                <table id="usersTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th width="5%">
                                <input type="checkbox" id="selectAllCheckbox" class="select-all">
                            </th>
                            <th width="5%">No</th>
                            <th width="25%">User</th>
                            <th width="12%">Role</th>
                            <th width="18%">Kontak</th>
                            <th width="10%">Status</th>
                            <th width="10%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($users as $u) : ?>
                            <tr data-id="<?= $u['id_user'] ?>" 
                                data-role="<?= htmlspecialchars($u['nama_role']) ?>"
                                data-status="<?= $u['status'] ?>"
                                data-created="<?= $u['created_at'] ?>">
                                <td class="text-center">
                                    <?php if ($u['id_user'] != session()->get('admin_id') && !($u['id_role'] == 1 && $u['username'] == 'admin')) : ?>
                                        <input type="checkbox" class="select-checkbox" value="<?= $u['id_user'] ?>">
                                    <?php endif; ?>
                                </td>
                                <td class="fw-bold"><?= $no++ ?></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= !empty($u['foto_profil']) ? base_url($u['foto_profil']) : 'https://ui-avatars.com/api/?name='.urlencode($u['nama']).'&background=4f46e5&color=fff&bold=true' ?>" 
                                             class="user-avatar-sm me-3" 
                                             alt="Avatar"
                                             loading="lazy">
                                        <div>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($u['nama']) ?></div>
                                            <small class="text-muted">@<?= htmlspecialchars($u['username']) ?></small>
                                        </div>
                                    </div>
                                 </td>
                                 <td>
                                    <span class="role-badge <?= strtolower($u['nama_role']) ?>">
                                        <?= htmlspecialchars($u['nama_role']) ?>
                                    </span>
                                 </td>
                                 <td>
                                    <?php if(!empty($u['email'])): ?>
                                        <div class="small"><i class="fas fa-envelope me-1" style="color: var(--primary-color);"></i> <?= htmlspecialchars($u['email']) ?></div>
                                    <?php endif; ?>
                                    <?php if(!empty($u['no_hp'])): ?>
                                        <div class="small"><i class="fas fa-phone me-1" style="color: var(--success-color);"></i> <?= htmlspecialchars($u['no_hp']) ?></div>
                                    <?php endif; ?>
                                    <?php if(empty($u['email']) && empty($u['no_hp'])): ?>
                                        <span class="text-muted small">-</span>
                                    <?php endif; ?>
                                 </td>
                                 <td>
                                    <span class="status-badge <?= $u['status'] ?>">
                                        <i class="fas fa-circle"></i>
                                        <?= ucfirst($u['status']) ?>
                                    </span>
                                 </td>
                                 <td>
                                    <div class="action-buttons">
                                        <button onclick='viewDetail(<?= json_encode($u) ?>)' class="action-btn btn-view" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        
                                        <a href="<?= base_url('admin/users/edit/' . $u['id_user']) ?>" class="action-btn btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <?php if ($u['id_user'] != session()->get('admin_id')) : ?>
                                            <button onclick="toggleStatus(<?= $u['id_user'] ?>, '<?= htmlspecialchars(addslashes($u['nama'])) ?>', '<?= $u['status'] ?>')" 
                                                    class="action-btn <?= $u['status'] == 'aktif' ? 'btn-toggle' : 'btn-toggle off' ?>" 
                                                    title="<?= $u['status'] == 'aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                                <i class="fas fa-power-off"></i>
                                            </button>
                                            
                                            <?php if (!($u['id_role'] == 1 && $u['username'] == 'admin')) : ?>
                                            <button onclick="deleteUser(<?= $u['id_user'] ?>, '<?= htmlspecialchars(addslashes($u['nama'])) ?>')" class="action-btn btn-delete" title="Hapus">
                                                <i class="fas fa-trash-alt"></i>
                                            </button>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                    </div>
                                 </td>
                             </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-users me-1" style="color: var(--primary-color);"></i> <?= $total_users ?> Pengguna</span>
                <span><i class="fas fa-user-check me-1" style="color: var(--success-color);"></i> <?= $active_users ?> Aktif</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
        </div>
    </div>
    
    <!-- Detail Modal -->
    <div class="modal fade" id="userDetailModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-user-circle me-2"></i>Detail Pengguna
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="userDetailContent">
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-secondary px-4" style="border-radius: 8px;" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        let dataTable;
        let selectedUsers = new Set();
        
        $(document).ready(function() {
            // Initialize DataTable
            dataTable = $('#usersTable').DataTable({
                responsive: false,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                pageLength: 10,
                lengthMenu: [[5, 10, 25, 50, -1], [5, 10, 25, 50, "Semua"]],
                order: [[1, 'asc']],
                columnDefs: [
                    { targets: [0, 1, 6], orderable: false }
                ],
                drawCallback: function() {
                    updateSelectedCounter();
                    updateBulkDeleteButton();
                }
            });
            
            // Filter functions
            function applyFilters() {
                const searchTerm = $('#searchInput').val().toLowerCase();
                const roleFilter = $('#roleFilter').val();
                const statusFilter = $('#statusFilter').val();
                const dateFilter = $('#dateFilter').val();
                const now = new Date();
                
                $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
                    const row = dataTable.row(dataIndex).node();
                    const $row = $(row);
                    const role = $row.data('role');
                    const status = $row.data('status');
                    const created = $row.data('created');
                    const name = data[2] ? data[2].toLowerCase() : '';
                    const emailContact = data[4] ? data[4].toLowerCase() : '';
                    
                    // Search filter
                    if (searchTerm && !name.includes(searchTerm) && !emailContact.includes(searchTerm)) {
                        return false;
                    }
                    
                    // Role filter
                    if (roleFilter && role !== roleFilter) {
                        return false;
                    }
                    
                    // Status filter
                    if (statusFilter && status !== statusFilter) {
                        return false;
                    }
                    
                    // Date filter
                    if (dateFilter && created) {
                        const createdDate = new Date(created);
                        const diffDays = Math.floor((now - createdDate) / (1000 * 60 * 60 * 24));
                        
                        switch(dateFilter) {
                            case 'today':
                                if (createdDate.toDateString() !== now.toDateString()) return false;
                                break;
                            case 'week':
                                if (diffDays > 7) return false;
                                break;
                            case 'month':
                                if (diffDays > 30) return false;
                                break;
                            case 'year':
                                if (diffDays > 365) return false;
                                break;
                        }
                    }
                    
                    return true;
                });
                
                dataTable.draw();
                $.fn.dataTable.ext.search.pop();
            }
            
            // Apply filter button
            $('#applyFilterBtn').click(function() {
                applyFilters();
                // Reset selected users when applying filters
                clearSelectedUsers();
            });
            
            // Reset filter button
            $('#resetFilterBtn').click(function() {
                $('#searchInput').val('');
                $('#roleFilter').val('');
                $('#statusFilter').val('');
                $('#dateFilter').val('');
                applyFilters();
                clearSelectedUsers();
            });
            
            // Search input keyup
            $('#searchInput').on('keyup', function() {
                applyFilters();
            });
            
            // Role filter change
            $('#roleFilter').change(function() {
                applyFilters();
            });
            
            // Status filter change
            $('#statusFilter').change(function() {
                applyFilters();
            });
            
            // Date filter change
            $('#dateFilter').change(function() {
                applyFilters();
            });
            
            // Stat card click filter
            $('.stat-card').click(function() {
                $('.stat-card').removeClass('active');
                $(this).addClass('active');
                const filter = $(this).data('filter');
                
                switch(filter) {
                    case 'all':
                        $('#roleFilter').val('');
                        $('#statusFilter').val('');
                        break;
                    case 'active':
                        $('#roleFilter').val('');
                        $('#statusFilter').val('aktif');
                        break;
                    case 'admin':
                        $('#roleFilter').val('Admin');
                        $('#statusFilter').val('');
                        break;
                    case 'petugas':
                        $('#roleFilter').val('Petugas');
                        $('#statusFilter').val('');
                        break;
                    case 'peminjam':
                        $('#roleFilter').val('Peminjam');
                        $('#statusFilter').val('');
                        break;
                }
                applyFilters();
            });
            
            // Select All functionality
            $('#selectAllCheckbox').change(function() {
                const isChecked = $(this).prop('checked');
                const visibleRows = dataTable.rows({ search: 'applied' }).nodes();
                
                $(visibleRows).each(function() {
                    const $row = $(this);
                    const checkbox = $row.find('.select-checkbox');
                    const userId = checkbox.val();
                    
                    if (checkbox.length && userId) {
                        checkbox.prop('checked', isChecked);
                        if (isChecked) {
                            selectedUsers.add(userId);
                            $row.addClass('selected');
                        } else {
                            selectedUsers.delete(userId);
                            $row.removeClass('selected');
                        }
                    }
                });
                
                updateSelectedCounter();
                updateBulkDeleteButton();
            });
            
            // Individual checkbox change
            $('#usersTable tbody').on('change', '.select-checkbox', function() {
                const userId = $(this).val();
                const $row = $(this).closest('tr');
                
                if ($(this).prop('checked')) {
                    selectedUsers.add(userId);
                    $row.addClass('selected');
                } else {
                    selectedUsers.delete(userId);
                    $row.removeClass('selected');
                }
                
                // Update select all checkbox
                const totalVisible = dataTable.rows({ search: 'applied' }).count();
                const selectedVisible = dataTable.rows({ search: 'applied' }).nodes().filter(function() {
                    return $(this).find('.select-checkbox').prop('checked');
                }).length;
                
                $('#selectAllCheckbox').prop('checked', totalVisible > 0 && selectedVisible === totalVisible);
                
                updateSelectedCounter();
                updateBulkDeleteButton();
            });
            
            // Bulk delete button
            $('#bulkDeleteBtn').click(function() {
                if (selectedUsers.size === 0) return;
                
                const selectedCount = selectedUsers.size;
                const selectedIds = Array.from(selectedUsers);
                
                Swal.fire({
                    title: 'Hapus Masal User?',
                    html: `Anda akan menghapus <strong>${selectedCount}</strong> user secara permanen.<br><br>
                           <span class="text-danger"><i class="fas fa-exclamation-triangle me-2"></i>Perhatian: User yang memiliki peminjaman aktif tidak dapat dihapus!</span>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: `Ya, Hapus ${selectedCount} User!`,
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    showLoaderOnConfirm: true,
                    preConfirm: async () => {
                        try {
                            const response = await fetch('<?= base_url('admin/users/bulkDelete') ?>', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: JSON.stringify({ ids: selectedIds })
                            });
                            
                            const result = await response.json();
                            
                            if (result.success) {
                                Swal.fire({
                                    title: 'Berhasil!',
                                    html: `${result.message}<br>Berhasil: ${result.deleted} user, Gagal: ${result.failed} user`,
                                    icon: 'success',
                                    timer: 3000
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                throw new Error(result.message);
                            }
                        } catch (error) {
                            Swal.fire('Error!', error.message, 'error');
                        }
                    }
                });
            });
            
            function updateSelectedCounter() {
                const count = selectedUsers.size;
                if (count > 0) {
                    $('#selectedCounter').show();
                    $('#selectedCount').text(count);
                } else {
                    $('#selectedCounter').hide();
                }
            }
            
            function updateBulkDeleteButton() {
                $('#bulkDeleteBtn').prop('disabled', selectedUsers.size === 0);
            }
            
            function clearSelectedUsers() {
                selectedUsers.clear();
                $('.select-checkbox').prop('checked', false);
                $('#selectAllCheckbox').prop('checked', false);
                $('tr').removeClass('selected');
                updateSelectedCounter();
                updateBulkDeleteButton();
            }
            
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
            
            $('#refreshBtn').click(function() {
                $(this).find('i').addClass('fa-spin');
                setTimeout(() => location.reload(), 300);
            });
            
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
        });
        
        function viewDetail(user) {
            const userData = typeof user === 'string' ? JSON.parse(user) : user;
            const avatarUrl = userData.foto_profil 
                ? `<?= base_url() ?>${userData.foto_profil}` 
                : `https://ui-avatars.com/api/?name=${encodeURIComponent(userData.nama)}&background=4f46e5&color=fff&bold=true&size=200`;
            
            const roleClass = userData.nama_role ? userData.nama_role.toLowerCase() : '';
            
            const html = `
                <div class="text-center mb-4">
                    <img src="${avatarUrl}" class="detail-avatar" alt="Foto Profil" loading="lazy">
                    <h5 class="fw-bold mb-1">${escapeHtml(userData.nama)}</h5>
                    <div class="text-primary mb-2">@${escapeHtml(userData.username)}</div>
                    <div class="mb-3">
                        <span class="status-badge ${userData.status}">
                            <i class="fas fa-circle"></i> ${userData.status}
                        </span>
                    </div>
                </div>
                <table class="info-table">
                    <tr>
                        <td>Role</td>
                        <td><span class="role-badge ${roleClass}">${escapeHtml(userData.nama_role)}</span></td>
                    </tr>
                    <tr>
                        <td>Email</td>
                        <td>${userData.email ? escapeHtml(userData.email) : '<span class="text-muted">-</span>'}</td>
                    </tr>
                    <tr>
                        <td>No HP</td>
                        <td>${userData.no_hp ? escapeHtml(userData.no_hp) : '<span class="text-muted">-</span>'}</td>
                    </tr>
                    <tr>
                        <td>NISN/NIP</td>
                        <td>${userData.nisn ? escapeHtml(userData.nisn) : '<span class="text-muted">-</span>'}</td>
                    </tr>
                    <tr>
                        <td>Kelas/Jabatan</td>
                        <td>${userData.kelas ? escapeHtml(userData.kelas) : '<span class="text-muted">-</span>'}</td>
                    </tr>
                    <tr>
                        <td>Alamat</td>
                        <td>${userData.alamat ? escapeHtml(userData.alamat) : '<span class="text-muted">-</span>'}</td>
                    </tr>
                    <tr>
                        <td>Tanggal Registrasi</td>
                        <td>${formatDate(userData.created_at)}</td>
                    </tr>
                </table>
            `;
            
            $('#userDetailContent').html(html);
            new bootstrap.Modal(document.getElementById('userDetailModal')).show();
        }
        
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', {
                day: 'numeric',
                month: 'long',
                year: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        }
        
        function escapeHtml(text) {
            if (!text) return text;
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function deleteUser(userId, userName) {
            Swal.fire({
                title: 'Hapus User?',
                html: `Anda yakin ingin menghapus <strong>${escapeHtml(userName)}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    window.location.href = `<?= base_url('admin/users/delete/') ?>${userId}`;
                }
            });
        }
        
        function toggleStatus(userId, userName, currentStatus) {
            const newStatus = currentStatus === 'aktif' ? 'nonaktifkan' : 'aktifkan';
            const color = currentStatus === 'aktif' ? '#ef4444' : '#10b981';
            
            Swal.fire({
                title: `${currentStatus === 'aktif' ? 'Nonaktifkan' : 'Aktifkan'} User?`,
                html: `Anda akan ${newStatus} <strong>${escapeHtml(userName)}</strong>`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: color,
                cancelButtonColor: '#6b7280',
                confirmButtonText: `Ya, ${newStatus}!`,
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    window.location.href = `<?= base_url('admin/users/toggleStatus/') ?>${userId}`;
                }
            });
        }
        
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
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    window.location.href = href;
                }
            });
        });
    </script>
</body>
</html>