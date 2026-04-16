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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
    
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

        .btn-outline-primary-custom {
            border: 1px solid var(--primary-color);
            background: transparent;
            color: var(--primary-color);
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-outline-primary-custom:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-success-custom {
            background: var(--success-color);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.85rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-success-custom:hover {
            background: #0d9668;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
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
    align-items: center;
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

/* Warna icon berdasarkan urutan */
.stat-icon.total-loans { background: var(--primary-soft); color: var(--primary-color); }
.stat-icon.total-returns { background: var(--success-soft); color: var(--success-color); }
.stat-icon.total-tools { background: var(--warning-soft); color: var(--warning-color); }
.stat-icon.total-penalty { background: var(--danger-soft); color: var(--danger-color); }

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

        /* Report Tabs */
        .report-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .report-tab {
            padding: 10px 20px;
            border-radius: 10px;
            cursor: pointer;
            transition: var(--transition);
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gray-600);
            background: var(--white);
            border: 1px solid var(--gray-200);
        }

        .report-tab:hover {
            color: var(--primary-color);
            border-color: var(--primary-color);
        }

        .report-tab.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* Filter Card */
        .filter-card {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--gray-200);
        }

        .form-label {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid var(--gray-200);
            padding: 8px 12px;
            transition: var(--transition);
            font-size: 0.9rem;
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
        }

        /* Table Styles */
        .table-responsive {
            border-radius: 12px;
            overflow-x: auto;
        }

        .table-report {
            width: 100%;
            background: var(--white);
            border-collapse: collapse;
        }

        .table-report thead th {
            background: var(--gray-50);
            padding: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-800);
            text-align: left;
            border-bottom: 2px solid var(--gray-200);
        }

        .table-report tbody td {
            padding: 12px;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .table-report tbody tr:hover {
            background: var(--gray-50);
        }

        /* Badge Styles */
        .badge-status {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-menunggu { background: var(--warning-soft); color: var(--warning-color); }
        .badge-disetujui { background: var(--info-soft); color: var(--info-color); }
        .badge-dipinjam { background: var(--success-soft); color: var(--success-color); }
        .badge-selesai { background: var(--success-soft); color: var(--success-color); }
        .badge-ditolak { background: var(--danger-soft); color: var(--danger-color); }
        .badge-aktif { background: var(--success-soft); color: var(--success-color); }
        .badge-nonaktif { background: var(--danger-soft); color: var(--danger-color); }

        /* Quick Generate */
        .quick-generate {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 24px;
            margin-top: 24px;
        }

        .quick-generate-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state p {
            color: var(--gray-600);
            margin-bottom: 0;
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
            
            .quick-actions {
                width: 100%;
                flex-direction: column;
            }
            
            .quick-actions button, .quick-actions a {
                width: 100%;
                justify-content: center;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px;
            }
            
            .card-body {
                padding: 16px;
            }
            
            .report-tabs {
                flex-direction: column;
            }
            
            .report-tab {
                text-align: center;
            }
            
            .filter-card .row {
                flex-direction: column;
            }
            
            .quick-generate .row {
                flex-direction: column;
            }
            
            .quick-generate .btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .table-report {
                font-size: 0.85rem;
            }
            
            .table-report thead th,
            .table-report tbody td {
                padding: 8px;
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
                <a href="<?= base_url('admin/users') ?>" class="nav-link " data-tooltip="Manajemen User">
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
                <a href="<?= base_url('admin/laporan') ?>" class="nav-link active"  data-tooltip="Laporan">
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
                <h1>Laporan</h1>
                <p>Kelola dan export laporan sistem peminjaman alat</p>
            </div>
            
            <div class="quick-actions">
                <button class="btn-outline-secondary" id="refreshBtn">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>
        
        <!-- Stats Overview -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon total-loans">
                <i class="fas fa-hand-holding"></i>
            </div>
        </div>
        <div class="stat-number"><?= number_format($stats['total_peminjaman'] ?? 0) ?></div>
        <div class="stat-label">Total Peminjaman</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon total-returns">
                <i class="fas fa-undo-alt"></i>
            </div>
        </div>
        <div class="stat-number"><?= number_format($stats['total_pengembalian'] ?? 0) ?></div>
        <div class="stat-label">Total Pengembalian</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon total-tools">
                <i class="fas fa-tools"></i>
            </div>
        </div>
        <div class="stat-number"><?= number_format($stats['total_alat'] ?? 0) ?></div>
        <div class="stat-label">Total Alat</div>
    </div>
    
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon total-penalty">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="stat-number">Rp <?= number_format($stats['total_denda'] ?? 0, 0, ',', '.') ?></div>
        <div class="stat-label">Total Pendapatan Denda</div>
    </div>
</div>
        
        <!-- Report Tabs -->
        <div class="report-tabs">
            <div class="report-tab active" data-tab="peminjaman">
                <i class="fas fa-hand-holding me-2"></i>Laporan Peminjaman
            </div>
            <div class="report-tab" data-tab="alat">
                <i class="fas fa-tools me-2"></i>Laporan Alat
            </div>
            <div class="report-tab" data-tab="user">
                <i class="fas fa-users me-2"></i>Laporan User
            </div>
            <div class="report-tab" data-tab="denda">
                <i class="fas fa-money-bill-wave me-2"></i>Laporan Denda
            </div>
        </div>
        
        <!-- Laporan Peminjaman -->
        <div class="content-card" id="laporan-peminjaman">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-hand-holding"></i>
                    Laporan Peminjaman
                </h3>
                <div class="d-flex gap-2">
                    <button class="btn-outline-primary-custom btn-sm" onclick="filterPeminjaman()">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <button id="exportPDFPeminjamanBtn" class="btn-primary-custom btn-sm">
                        <i class="fas fa-file-pdf me-1"></i>PDF
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Card -->
                <div class="filter-card">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="mb-2">
                                <label class="form-label">Periode</label>
                                <select class="form-select" id="filterPeriode">
                                    <option value="bulan_ini" selected>Bulan Ini</option>
                                    <option value="bulan_lalu">Bulan Lalu</option>
                                    <option value="minggu_ini">Minggu Ini</option>
                                    <option value="minggu_lalu">Minggu Lalu</option>
                                    <option value="tahun_ini">Tahun Ini</option>
                                    <option value="custom">Custom</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-2">
                                <label class="form-label">Tanggal Mulai</label>
                                <input type="date" class="form-control" id="tglMulai" value="<?= $selected_tgl_mulai ?? date('Y-m-01') ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-2">
                                <label class="form-label">Tanggal Akhir</label>
                                <input type="date" class="form-control" id="tglAkhir" value="<?= $selected_tgl_akhir ?? date('Y-m-d') ?>">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-2">
                                <label class="form-label">Status</label>
                                <select class="form-select" id="filterStatus">
                                    <option value="">Semua</option>
                                    <option value="menunggu">Menunggu</option>
                                    <option value="disetujui">Disetujui</option>
                                    <option value="dipinjam">Dipinjam</option>
                                    <option value="ditolak">Ditolak</option>
                                    <option value="selesai">Selesai</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table-report" id="tablePeminjaman" width="100%">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Peminjam</th>
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Jumlah Alat</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-spinner fa-spin"></i>
                                        <p>Memuat data...</p>
                                    </div>
                                 </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Laporan Alat -->
        <div class="content-card" id="laporan-alat" style="display: none;">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tools"></i>
                    Laporan Inventaris Alat
                </h3>
                <div class="d-flex gap-2">
                    <button class="btn-outline-primary-custom btn-sm" onclick="filterAlat()">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <button class="btn-primary-custom btn-sm" onclick="exportPDFAlat()">
                        <i class="fas fa-file-pdf me-1"></i>PDF
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Card -->
                <div class="filter-card">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label class="form-label">Kategori</label>
                                <select class="form-select" id="filterKategori">
                                    <option value="">Semua Kategori</option>
                                    <?php foreach ($kategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori'] ?>"><?= $kat['nama_kategori'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table-report" id="tableAlat" width="100%">
                        <thead>
                            <tr>
                                <th>Kode</th>
                                <th>Nama Alat</th>
                                <th>Kategori</th>
                                <th>Stok Tersedia</th>
                                <th>Kondisi</th>
                                <th>Harga</th>
                                <th>Total Nilai</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-spinner fa-spin"></i>
                                        <p>Memuat data...</p>
                                    </div>
                                 </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Laporan User -->
        <div class="content-card" id="laporan-user" style="display: none;">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users"></i>
                    Laporan Aktivitas User
                </h3>
                <div class="d-flex gap-2">
                    <button class="btn-outline-primary-custom btn-sm" onclick="filterUser()">
                        <i class="fas fa-filter me-1"></i>Filter
                    </button>
                    <button class="btn-primary-custom btn-sm" onclick="exportPDFUser()">
                        <i class="fas fa-file-pdf me-1"></i>PDF
                    </button>
                </div>
            </div>
            <div class="card-body">
                <!-- Filter Card -->
                <div class="filter-card">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label class="form-label">Role</label>
                                <select class="form-select" id="filterRole">
                                    <option value="">Semua Role</option>
                                    <?php foreach ($roles as $role): ?>
                                    <option value="<?= $role['id_role'] ?>"><?= $role['nama_role'] ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <label class="form-label">Status Akun</label>
                                <select class="form-select" id="filterStatusAkun">
                                    <option value="">Semua</option>
                                    <option value="aktif">Aktif</option>
                                    <option value="nonaktif">Nonaktif</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table-report" id="tableUser" width="100%">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Username</th>
                                <th>Role</th>
                                <th>Kelas</th>
                                <th>Total Pinjam</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td colspan="7" class="text-center">
                                    <div class="empty-state">
                                        <i class="fas fa-spinner fa-spin"></i>
                                        <p>Memuat data...</p>
                                    </div>
                                 </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Laporan Denda -->
<div class="content-card" id="laporan-denda" style="display: none;">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-money-bill-wave"></i>
            Laporan Denda
        </h3>
        <div class="d-flex gap-2">
            <button class="btn-outline-primary-custom btn-sm" onclick="filterDenda()">
                <i class="fas fa-filter me-1"></i>Filter
            </button>
            <button id="btnExportPDFDenda" class="btn-primary-custom btn-sm">
                <i class="fas fa-file-pdf me-1"></i>PDF
            </button>
        </div>
    </div>
    <div class="card-body">
        <!-- Filter Card -->
        <div class="filter-card">
            <div class="row">
                <div class="col-md-3">
                    <div class="mb-2">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="dendaTglMulai" value="<?= date('Y-m-01') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-2">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="dendaTglAkhir" value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-2">
                        <label class="form-label">Status Pembayaran</label>
                        <select class="form-select" id="filterPaymentStatus">
                            <option value="">Semua</option>
                            <option value="lunas">Lunas</option>
                            <option value="sebagian">Sebagian</option>
                            <option value="belum_dibayar">Belum Dibayar</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-2">
                        <label class="form-label">Status Keterlambatan</label>
                        <select class="form-select" id="filterLateStatus">
                            <option value="">Semua</option>
                            <option value="late">Terlambat</option>
                            <option value="on_time">Tepat Waktu</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="row mt-2">
                <div class="col-md-4">
                    <div class="mb-2">
                        <label class="form-label">Minimal Denda</label>
                        <input type="number" class="form-control" id="filterMinFine" placeholder="Minimal denda">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-2">
                        <label class="form-label">Maksimal Denda</label>
                        <input type="number" class="form-control" id="filterMaxFine" placeholder="Maksimal denda">
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="mb-2">
                        <label class="form-label">&nbsp;</label>
                        <button class="btn-primary-custom w-100" onclick="filterDenda()">
                            <i class="fas fa-search me-1"></i>Terapkan Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Statistics Cards -->
        <div class="row mb-4" id="dendaStats">
            <div class="col-md-3 mb-3">
                <div class="stat-card p-3">
                    <div class="stat-number" id="statTotalTransaksi">0</div>
                    <div class="stat-label">Total Transaksi</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card p-3">
                    <div class="stat-number text-danger" id="statTotalDenda">Rp 0</div>
                    <div class="stat-label">Total Denda</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card p-3">
                    <div class="stat-number text-success" id="statSudahDibayar">Rp 0</div>
                    <div class="stat-label">Sudah Dibayar</div>
                </div>
            </div>
            <div class="col-md-3 mb-3">
                <div class="stat-card p-3">
                    <div class="stat-number text-warning" id="statBelumDibayar">Rp 0</div>
                    <div class="stat-label">Belum Dibayar</div>
                </div>
            </div>
        </div>
        
        <!-- Table -->
        <div class="table-responsive">
            <table class="table-report" id="tableDenda" width="100%">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>ID Pengembalian</th>
                        <th>Peminjam</th>
                        <th>Kelas</th>
                        <th>Tgl Kembali</th>
                        <th>Hari Telat</th>
                        <th>Denda Telat</th>
                        <th>Denda Kerusakan</th>
                        <th>Total Denda</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="11" class="text-center">
                            <div class="empty-state">
                                <i class="fas fa-spinner fa-spin"></i>
                                <p>Memuat data...</p>
                            </div>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
        
        <!-- Quick Generate Laporan -->
        <div class="quick-generate">
            <h4 class="quick-generate-title">
                <i class="fas fa-bolt me-2" style="color: var(--warning-color);"></i>
                Generate Laporan Cepat
            </h4>
            
            <div class="row align-items-end">
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Periode</label>
                        <select class="form-select" id="quickPeriode">
                            <option value="hari_ini">Hari Ini</option>
                            <option value="kemarin">Kemarin</option>
                            <option value="minggu_ini">Minggu Ini</option>
                            <option value="minggu_lalu">Minggu Lalu</option>
                            <option value="bulan_ini" selected>Bulan Ini</option>
                            <option value="bulan_lalu">Bulan Lalu</option>
                            <option value="tahun_ini">Tahun Ini</option>
                        </select>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="quickTglMulai" value="<?= date('Y-m-01') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="mb-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="quickTglAkhir" value="<?= date('Y-m-d') ?>">
                    </div>
                </div>
                <div class="col-md-3">
                    <button class="btn-primary-custom w-100" id="btnGenerate">
                        <i class="fas fa-play me-2"></i>Generate
                    </button>
                </div>
            </div>
            
            <!-- Quick Result -->
            <div id="quickResult" style="display: none; margin-top: 20px;">
                <hr>
                <div class="row">
                    <div class="col-md-4">
                        <div class="stat-card p-3">
                            <div class="stat-number" id="quickTotalPinjam">0</div>
                            <div class="stat-label">Total Peminjaman</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card p-3">
                            <div class="stat-number" id="quickTotalKembali">0</div>
                            <div class="stat-label">Total Pengembalian</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="stat-card p-3">
                            <div class="stat-number" id="quickTotalDenda">Rp 0</div>
                            <div class="stat-label">Total Denda</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-chart-line me-1" style="color: var(--primary-color);"></i> Laporan Real-time</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    
    <script>
        $(document).ready(function() {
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
            
            // Tab switching
            $('.report-tab').click(function() {
                const tab = $(this).data('tab');
                
                $('.report-tab').removeClass('active');
                $(this).addClass('active');
                
                $('.content-card').hide();
                $(`#laporan-${tab}`).show();
            });
            
            // Filter periode change
            $('#filterPeriode').change(function() {
                const periode = $(this).val();
                if (periode === 'custom') {
                    $('#tglMulai, #tglAkhir').prop('disabled', false);
                } else {
                    $('#tglMulai, #tglAkhir').prop('disabled', true);
                    setPeriodeDates(periode);
                }
            });
            
            // Quick generate periode change
            $('#quickPeriode').change(function() {
                const periode = $(this).val();
                setQuickPeriodeDates(periode);
            });
            
            // Generate button click
            $('#btnGenerate').click(function() {
                generateQuickLaporan();
            });
            
            // Refresh button
            $('#refreshBtn').click(function() {
                location.reload();
            });
            
            // Load initial data
            loadLaporanPeminjaman();
            loadLaporanAlat();
            loadLaporanUser();

            // Print button handler
$('#btnPrintDenda').click(function() {
    const printContent = document.getElementById('detailDendaContent').innerHTML;
    const originalTitle = document.title;
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <!DOCTYPE html>
        <html>
        <head>
            <title>Detail Denda</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
            <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
            <style>
                body { padding: 30px; font-family: Arial, sans-serif; }
                @media print {
                    body { padding: 0; }
                    .no-print { display: none; }
                }
                .section-title { font-size: 14px; margin-bottom: 12px; font-weight: 600; }
                .info-grid { background: #f9fafb; padding: 15px; border-radius: 8px; }
                .badge-status { padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500; }
                .badge-success { background: #d1fae5; color: #10b981; }
                .badge-warning { background: #fef3c7; color: #f59e0b; }
                .badge-danger { background: #fee2e2; color: #ef4444; }
                table { width: 100%; border-collapse: collapse; }
                th, td { border: 1px solid #e5e7eb; padding: 8px; }
                th { background: #f3f4f6; }
            </style>
        </head>
        <body>
            <div style="text-align: center; margin-bottom: 20px;">
                <h3>Detail Denda</h3>
                <p>Dicetak pada: ${new Date().toLocaleString('id-ID')}</p>
                <hr>
            </div>
            ${printContent}
        </body>
        </html>
    `);
    printWindow.document.close();
    printWindow.print();
});
        });
        
        // Set periode dates
        function setPeriodeDates(periode) {
            const today = new Date();
            let tglMulai, tglAkhir;
            
            switch(periode) {
                case 'minggu_ini':
                    const firstDay = new Date(today);
                    firstDay.setDate(today.getDate() - today.getDay() + (today.getDay() === 0 ? -6 : 1));
                    const lastDay = new Date(firstDay);
                    lastDay.setDate(firstDay.getDate() + 6);
                    tglMulai = formatDate(firstDay);
                    tglAkhir = formatDate(lastDay);
                    break;
                case 'minggu_lalu':
                    const lastWeek = new Date(today);
                    lastWeek.setDate(lastWeek.getDate() - 7);
                    const firstDayLast = new Date(lastWeek);
                    firstDayLast.setDate(lastWeek.getDate() - lastWeek.getDay() + (lastWeek.getDay() === 0 ? -6 : 1));
                    const lastDayLast = new Date(firstDayLast);
                    lastDayLast.setDate(firstDayLast.getDate() + 6);
                    tglMulai = formatDate(firstDayLast);
                    tglAkhir = formatDate(lastDayLast);
                    break;
                case 'bulan_ini':
                    tglMulai = formatDate(new Date(today.getFullYear(), today.getMonth(), 1));
                    tglAkhir = formatDate(new Date(today.getFullYear(), today.getMonth() + 1, 0));
                    break;
                case 'bulan_lalu':
                    tglMulai = formatDate(new Date(today.getFullYear(), today.getMonth() - 1, 1));
                    tglAkhir = formatDate(new Date(today.getFullYear(), today.getMonth(), 0));
                    break;
                case 'tahun_ini':
                    tglMulai = formatDate(new Date(today.getFullYear(), 0, 1));
                    tglAkhir = formatDate(new Date(today.getFullYear(), 11, 31));
                    break;
                default:
                    tglMulai = formatDate(today);
                    tglAkhir = formatDate(today);
            }
            
            $('#tglMulai').val(tglMulai);
            $('#tglAkhir').val(tglAkhir);
        }
        
        function setQuickPeriodeDates(periode) {
            const today = new Date();
            let tglMulai, tglAkhir;
            
            switch(periode) {
                case 'hari_ini':
                    tglMulai = formatDate(today);
                    tglAkhir = formatDate(today);
                    break;
                case 'kemarin':
                    const yesterday = new Date(today);
                    yesterday.setDate(yesterday.getDate() - 1);
                    tglMulai = formatDate(yesterday);
                    tglAkhir = formatDate(yesterday);
                    break;
                case 'minggu_ini':
                    const firstDay = new Date(today);
                    firstDay.setDate(today.getDate() - today.getDay() + (today.getDay() === 0 ? -6 : 1));
                    const lastDay = new Date(firstDay);
                    lastDay.setDate(firstDay.getDate() + 6);
                    tglMulai = formatDate(firstDay);
                    tglAkhir = formatDate(lastDay);
                    break;
                case 'minggu_lalu':
                    const lastWeek = new Date(today);
                    lastWeek.setDate(lastWeek.getDate() - 7);
                    const firstDayLast = new Date(lastWeek);
                    firstDayLast.setDate(lastWeek.getDate() - lastWeek.getDay() + (lastWeek.getDay() === 0 ? -6 : 1));
                    const lastDayLast = new Date(firstDayLast);
                    lastDayLast.setDate(firstDayLast.getDate() + 6);
                    tglMulai = formatDate(firstDayLast);
                    tglAkhir = formatDate(lastDayLast);
                    break;
                case 'bulan_ini':
                    tglMulai = formatDate(new Date(today.getFullYear(), today.getMonth(), 1));
                    tglAkhir = formatDate(new Date(today.getFullYear(), today.getMonth() + 1, 0));
                    break;
                case 'bulan_lalu':
                    tglMulai = formatDate(new Date(today.getFullYear(), today.getMonth() - 1, 1));
                    tglAkhir = formatDate(new Date(today.getFullYear(), today.getMonth(), 0));
                    break;
                case 'tahun_ini':
                    tglMulai = formatDate(new Date(today.getFullYear(), 0, 1));
                    tglAkhir = formatDate(new Date(today.getFullYear(), 11, 31));
                    break;
                default:
                    tglMulai = formatDate(today);
                    tglAkhir = formatDate(today);
            }
            
            $('#quickTglMulai').val(tglMulai);
            $('#quickTglAkhir').val(tglAkhir);
        }
        
        function formatDate(date) {
            const year = date.getFullYear();
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const day = String(date.getDate()).padStart(2, '0');
            return `${year}-${month}-${day}`;
        }
        
        // Load laporan peminjaman
        function loadLaporanPeminjaman() {
            const tglMulai = $('#tglMulai').val();
            const tglAkhir = $('#tglAkhir').val();
            const status = $('#filterStatus').val();
            
            $.ajax({
                url: '<?= base_url("admin/laporan/getLaporanPeminjaman") ?>',
                type: 'GET',
                data: { tgl_mulai: tglMulai, tgl_akhir: tglAkhir, status: status },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        let html = '';
                        if (response.data.length > 0) {
                            response.data.forEach(function(item) {
                                let statusClass = '';
                                if (item.status === 'menunggu') statusClass = 'badge-menunggu';
                                else if (item.status === 'disetujui') statusClass = 'badge-disetujui';
                                else if (item.status === 'dipinjam') statusClass = 'badge-dipinjam';
                                else if (item.status === 'selesai') statusClass = 'badge-selesai';
                                else statusClass = 'badge-ditolak';
                                
                                html += `<tr>
                                    <td>#${item.id_peminjaman}</td>
                                    <td><strong>${item.nama_peminjam}</strong><br><small class="text-muted">${item.kelas || '-'}</small></td>
                                    <td>${item.tanggal_pinjam_formatted}</td>
                                    <td>${item.tanggal_kembali_formatted || '-'}</td>
                                    <td>${item.total_alat || 0} unit</td>
                                    <td><span class="badge-status ${statusClass}">${item.status_label || item.status}</span></td>
                                    <td><a href="<?= base_url("admin/loans/detail/") ?>/${item.id_peminjaman}" class="btn-outline-primary-custom btn-sm"><i class="fas fa-eye"></i> Detail</a></td>
                                </tr>`;
                            });
                        } else {
                            html = `<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-file-alt"></i><p>Tidak ada data peminjaman</p></div></td></tr>`;
                        }
                        $('#tablePeminjaman tbody').html(html);
                    }
                }
            });
        }
        
        // Load laporan alat
        function loadLaporanAlat() {
            const kategori = $('#filterKategori').val();
            const kondisi = $('#filterKondisi').val();
            
            $.ajax({
                url: '<?= base_url("admin/laporan/getLaporanAlat") ?>',
                type: 'GET',
                data: { kategori: kategori, kondisi: kondisi },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        let html = '';
                        if (response.data.length > 0) {
                            response.data.forEach(function(item) {
                                let kondisiClass = '';
                                if (item.kondisi === 'Baik') kondisiClass = 'badge-success';
                                else if (item.kondisi === 'rusak_ringan') kondisiClass = 'badge-warning';
                                else kondisiClass = 'badge-danger';
                                
                                html += `<tr>
                                    <td><span class="badge bg-light text-dark">A${String(item.id_alat).padStart(4, '0')}</span></td>
                                    <td><strong>${item.nama_alat}</strong></td>
                                    <td>${item.nama_kategori || '-'}</td>
                                    <td>${item.stok} unit</td>
                                    <td><span class="badge-status ${kondisiClass}">${item.kondisi_label || item.kondisi}</span></td>
                                    <td>Rp ${new Intl.NumberFormat('id-ID').format(item.harga_beli)}</td>
                                    <td>Rp ${new Intl.NumberFormat('id-ID').format(item.total_nilai || 0)}</td>
                                </tr>`;
                            });
                        } else {
                            html = `<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-tools"></i><p>Tidak ada data alat</p></div></td></tr>`;
                        }
                        $('#tableAlat tbody').html(html);
                    }
                }
            });
        }
        
        // Load laporan user
        function loadLaporanUser() {
            const role = $('#filterRole').val();
            const statusAkun = $('#filterStatusAkun').val();
            
            $.ajax({
                url: '<?= base_url("admin/laporan/getLaporanUser") ?>',
                type: 'GET',
                data: { role: role, status_akun: statusAkun },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        let html = '';
                        if (response.data.length > 0) {
                            response.data.forEach(function(item, index) {
                                let statusClass = item.status === 'aktif' ? 'badge-aktif' : 'badge-nonaktif';
                                html += `<tr>
                                    <td>${index + 1}</td>
                                    <td><strong>${item.nama}</strong></td>
                                    <td>${item.username || '-'}</td>
                                    <td>${item.nama_role || '-'}</td>
                                    <td>${item.kelas || '-'}</td>
                                    <td>${item.total_peminjaman || 0}</td>
                                    <td><span class="badge-status ${statusClass}">${item.status_label || item.status}</span></td>
                                </tr>`;
                            });
                        } else {
                            html = `<tr><td colspan="7" class="text-center"><div class="empty-state"><i class="fas fa-users"></i><p>Tidak ada data user</p></div></td></tr>`;
                        }
                        $('#tableUser tbody').html(html);
                    }
                }
            });
        }
        
        // Filter functions
        function filterPeminjaman() { loadLaporanPeminjaman(); }
        function filterAlat() { loadLaporanAlat(); }
        function filterUser() { loadLaporanUser(); }
        
// Update fungsi export PDF untuk peminjaman dengan filter
function exportPDFPeminjaman() {
    const tglMulai = $('#tglMulai').val();
    const tglAkhir = $('#tglAkhir').val();
    const status = $('#filterStatus').val();
    const periode = $('#filterPeriode').val();
    
    let url = '<?= base_url("admin/laporan/exportPDFPeminjaman") ?>';
    let params = [];
    
    // Jika periode custom, gunakan rentang tanggal
    if (periode === 'custom') {
        if (tglMulai) params.push('tgl_mulai=' + tglMulai);
        if (tglAkhir) params.push('tgl_akhir=' + tglAkhir);
    } else {
        // Untuk periode bulanan, ambil bulan dan tahun dari tanggal yang sudah diset
        if (tglMulai) {
            const date = new Date(tglMulai);
            const month = String(date.getMonth() + 1).padStart(2, '0');
            const year = date.getFullYear();
            params.push('month=' + month);
            params.push('year=' + year);
        }
    }
    
    if (status && status !== '') params.push('status=' + status);
    
    if (params.length > 0) url += '?' + params.join('&');
    window.open(url, '_blank');
}

        // Update fungsi export PDF untuk alat
function exportPDFAlat() {
    const kategori = $('#filterKategori').val();
    const kondisi = $('#filterKondisi').val();
    
    let url = '<?= base_url("admin/laporan/exportPDFAlat") ?>';
    let params = [];
    
    if (kategori && kategori !== '') params.push('kategori=' + kategori);
    if (kondisi && kondisi !== '') params.push('kondisi=' + encodeURIComponent(kondisi));
    
    if (params.length > 0) url += '?' + params.join('&');
    window.open(url, '_blank');
}
        
        // Update fungsi export PDF untuk user
function exportPDFUser() {
    const role = $('#filterRole').val();
    const statusAkun = $('#filterStatusAkun').val();
    
    let url = '<?= base_url("admin/laporan/exportPDFUser") ?>';
    let params = [];
    
    if (role && role !== '') params.push('role=' + role);
    if (statusAkun && statusAkun !== '') params.push('status_akun=' + encodeURIComponent(statusAkun));
    
    if (params.length > 0) url += '?' + params.join('&');
    window.open(url, '_blank');
}
        
        // Generate quick laporan
        function generateQuickLaporan() {
            const periode = $('#quickPeriode').val();
            const tglMulai = $('#quickTglMulai').val();
            const tglAkhir = $('#quickTglAkhir').val();
            
            $('#btnGenerate').html('<i class="fas fa-spinner fa-spin me-2"></i>Loading...').prop('disabled', true);
            
            $.ajax({
                url: '<?= base_url("admin/laporan/generateLaporanCepat") ?>',
                type: 'POST',
                data: { periode: periode, tgl_mulai: tglMulai, tgl_akhir: tglAkhir },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#quickTotalPinjam').text(response.data.peminjaman.length);
                        $('#quickTotalKembali').text(response.data.pengembalian.length);
                        $('#quickTotalDenda').text('Rp ' + new Intl.NumberFormat('id-ID').format(response.data.pendapatan_denda));
                        $('#quickResult').slideDown();
                    }
                    $('#btnGenerate').html('<i class="fas fa-play me-2"></i>Generate').prop('disabled', false);
                },
                error: function() {
                    $('#btnGenerate').html('<i class="fas fa-play me-2"></i>Generate').prop('disabled', false);
                    alert('Gagal generate laporan');
                }
            });
        }

        // Tambahkan fungsi-fungsi ini di dalam tag script

// Load laporan denda
function loadLaporanDenda() {
    const tglMulai = $('#dendaTglMulai').val();
    const tglAkhir = $('#dendaTglAkhir').val();
    const paymentStatus = $('#filterPaymentStatus').val();
    const lateStatus = $('#filterLateStatus').val();
    const minFine = $('#filterMinFine').val();
    const maxFine = $('#filterMaxFine').val();
    
    $.ajax({
        url: '<?= base_url("admin/laporan/getLaporanDenda") ?>',
        type: 'GET',
        data: {
            start_date: tglMulai,
            end_date: tglAkhir,
            payment_status: paymentStatus,
            late_status: lateStatus,
            min_fine: minFine,
            max_fine: maxFine
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                let html = '';
                if (response.data.length > 0) {
                    response.data.forEach(function(item, index) {
                        let statusClass = '';
                        let statusText = '';
                        
                        if (item.status_pembayaran === 'lunas') {
                            statusClass = 'badge-success';
                            statusText = 'LUNAS';
                        } else if (item.status_pembayaran === 'sebagian') {
                            statusClass = 'badge-warning';
                            statusText = 'SEBAGIAN';
                        } else {
                            statusClass = 'badge-danger';
                            statusText = 'BELUM DIBAYAR';
                        }
                        
                        let lateClass = item.hari_terlambat > 0 ? 'text-danger' : 'text-success';
                        let lateText = item.hari_terlambat > 0 ? item.hari_terlambat + ' hari' : 'Tepat waktu';
                        
                        html += `<tr>
                            <td class="text-center">${index + 1}</td>
                            <td><strong>#${item.id_pengembalian}</strong></td>
                            <td><strong>${item.peminjam}</strong><br><small class="text-muted">${item.username || ''}</small></td>
                            <td>${item.kelas || '-'}</td>
                            <td class="text-nowrap">${item.tanggal_dikembalikan_formatted}</td>
                            <td class="${lateClass}">${lateText}</td>
                            <td class="text-right">Rp ${formatNumber(item.denda_telat || 0)}</td>
                            <td class="text-right">Rp ${formatNumber(item.total_denda_kerusakan || 0)}</td>
                            <td class="text-right font-bold">Rp ${formatNumber(item.total_denda || 0)}</td>
                            <td><span class="badge-status ${statusClass}">${statusText}</span></td>
                            <td>
                            </td>
                        </tr>`;
                    });
                } else {
                    html = `<tr><td colspan="11" class="text-center"><div class="empty-state"><i class="fas fa-file-invoice-dollar"></i><p>Tidak ada data denda</p></div></td></tr>`;
                }
                $('#tableDenda tbody').html(html);
            }
        }
    });
}

// Load statistik denda
function loadDendaStatistics() {
    const tglMulai = $('#dendaTglMulai').val();
    const tglAkhir = $('#dendaTglAkhir').val();
    
    $.ajax({
        url: '<?= base_url("admin/laporan/getDendaStatistics") ?>',
        type: 'GET',
        data: {
            start_date: tglMulai,
            end_date: tglAkhir
        },
        dataType: 'json',
        success: function(response) {
            if (response.success) {
                $('#statTotalTransaksi').text(formatNumber(response.data.total_transaksi || 0));
                $('#statTotalDenda').text('Rp ' + formatNumber(response.data.total_denda_keseluruhan || 0));
                $('#statSudahDibayar').text('Rp ' + formatNumber(response.data.total_dibayar || 0));
                $('#statBelumDibayar').text('Rp ' + formatNumber(response.data.total_belum_dibayar || 0));
            }
        }
    });
}

// Filter denda
function filterDenda() {
    loadLaporanDenda();
    loadDendaStatistics();
}

// Update fungsi export PDF untuk denda
function exportPDFDenda() {
    const tglMulai = $('#dendaTglMulai').val();
    const tglAkhir = $('#dendaTglAkhir').val();
    const paymentStatus = $('#filterPaymentStatus').val();
    const lateStatus = $('#filterLateStatus').val();
    const minFine = $('#filterMinFine').val();
    const maxFine = $('#filterMaxFine').val();
    
    let url = '<?= base_url("admin/laporan/exportPDFDenda") ?>';
    let params = [];
    
    if (tglMulai) params.push('start_date=' + tglMulai);
    if (tglAkhir) params.push('end_date=' + tglAkhir);
    if (paymentStatus && paymentStatus !== '') params.push('payment_status=' + paymentStatus);
    if (lateStatus && lateStatus !== '') params.push('late_status=' + lateStatus);
    if (minFine && minFine !== '') params.push('min_fine=' + minFine);
    if (maxFine && maxFine !== '') params.push('max_fine=' + maxFine);
    
    if (params.length > 0) url += '?' + params.join('&');
    window.open(url, '_blank');
}

// Update event handler untuk tombol export PDF peminjaman
$('#exportPDFPeminjamanBtn').click(function(e) {
    e.preventDefault();
    exportPDFPeminjaman();
});

// Update event handler untuk tombol export PDF denda
$('#btnExportPDFDenda').click(function(e) {
    e.preventDefault();
    exportPDFDenda();
});

// Generate detail denda HTML
function generateDetailDendaHtml(data, idPengembalian) {
    const statusPembayaran = data.status_pembayaran || 'belum_dibayar';
    let statusBadgeClass = '';
    let statusText = '';
    
    if (statusPembayaran === 'lunas') {
        statusBadgeClass = 'badge-success';
        statusText = 'LUNAS';
    } else if (statusPembayaran === 'sebagian') {
        statusBadgeClass = 'badge-warning';
        statusText = 'SEBAGIAN';
    } else {
        statusBadgeClass = 'badge-danger';
        statusText = 'BELUM DIBAYAR';
    }
    
    let html = `
        <div class="detail-denda-wrapper">
            <!-- Header Info -->
            <div class="info-section mb-4">
                <h6 class="section-title">
                    <i class="fas fa-info-circle me-2" style="color: #4f46e5;"></i>
                    Informasi Peminjaman
                </h6>
                <div class="info-grid" style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; background: #f9fafb; padding: 16px; border-radius: 12px;">
                    <div><span class="text-muted">ID Peminjaman:</span><br><strong>#${data.id_peminjaman || '-'}</strong></div>
                    <div><span class="text-muted">ID Pengembalian:</span><br><strong>#${data.id_pengembalian || idPengembalian}</strong></div>
                    <div><span class="text-muted">Peminjam:</span><br><strong>${data.peminjam || '-'}</strong></div>
                    <div><span class="text-muted">Username:</span><br><strong>${data.username || '-'}</strong></div>
                    <div><span class="text-muted">Kelas:</span><br><strong>${data.kelas || '-'}</strong></div>
                    <div><span class="text-muted">Tanggal Pinjam:</span><br><strong>${data.tanggal_pinjam_formatted || '-'}</strong></div>
                    <div><span class="text-muted">Tanggal Jatuh Tempo:</span><br><strong>${data.tanggal_kembali_formatted || '-'}</strong></div>
                    <div><span class="text-muted">Tanggal Dikembalikan:</span><br><strong>${data.tanggal_dikembalikan_formatted || '-'}</strong></div>
                    <div><span class="text-muted">Hari Terlambat:</span><br><strong class="${data.hari_terlambat > 0 ? 'text-danger' : 'text-success'}">${data.hari_terlambat || 0} hari</strong></div>
                    <div><span class="text-muted">Denda per Hari:</span><br><strong>Rp ${formatNumber(data.denda_per_hari || 1000)}</strong></div>
                </div>
            </div>
            
            <!-- Detail Alat -->
            <div class="detail-section mb-4">
                <h6 class="section-title">
                    <i class="fas fa-tools me-2" style="color: #4f46e5;"></i>
                    Detail Alat yang Dikembalikan
                </h6>
                <div class="table-responsive" style="border-radius: 12px; overflow: hidden;">
                    <table class="table table-bordered" style="margin-bottom: 0; background: white;">
                        <thead style="background: #f3f4f6;">
                            <tr>
                                <th style="padding: 12px;">Nama Alat</th>
                                <th style="padding: 12px; text-align: center;">Jumlah</th>
                                <th style="padding: 12px; text-align: center;">Baik</th>
                                <th style="padding: 12px; text-align: center;">Rusak Ringan</th>
                                <th style="padding: 12px; text-align: center;">Rusak Berat</th>
                                <th style="padding: 12px; text-align: center;">Hilang</th>
                                <th style="padding: 12px; text-align: right;">Denda Kerusakan</th>
                            </tr>
                        </thead>
                        <tbody>
    `;
    
    if (data.details && data.details.length > 0) {
        data.details.forEach(function(detail) {
            html += `
                <tr>
                    <td style="padding: 12px;"><strong>${escapeHtml(detail.nama_alat)}</strong></td>
                    <td style="padding: 12px; text-align: center;">${detail.jumlah || 0}</td>
                    <td style="padding: 12px; text-align: center;">${detail.kondisi_baik || 0}</td>
                    <td style="padding: 12px; text-align: center;">${detail.kondisi_rusak_ringan || 0}</td>
                    <td style="padding: 12px; text-align: center;">${detail.kondisi_rusak_berat || 0}</td>
                    <td style="padding: 12px; text-align: center;">${detail.kondisi_hilang || 0}</td>
                    <td style="padding: 12px; text-align: right;">Rp ${formatNumber(detail.denda_kerusakan || 0)}</td>
                </tr>
            `;
        });
    } else {
        html += `<tr><td colspan="7" style="padding: 40px; text-align: center;">Tidak ada data alat</td></tr>`;
    }
    
    html += `
                        </tbody>
                        <tfoot style="background: #f9fafb;">
                            <tr>
                                <td colspan="6" style="padding: 12px; text-align: right;"><strong>Total Denda Kerusakan</strong></td>
                                <td style="padding: 12px; text-align: right;"><strong>Rp ${formatNumber(data.total_denda_kerusakan || 0)}</strong></td>
                            </tr>
                            <tr>
                                <td colspan="6" style="padding: 12px; text-align: right;"><strong>Denda Keterlambatan</strong></td>
                                <td style="padding: 12px; text-align: right;"><strong>Rp ${formatNumber(data.denda_telat || 0)}</strong></td>
                            </tr>
                            <tr style="background: #eef2ff;">
                                <td colspan="6" style="padding: 12px; text-align: right;"><strong class="text-danger">TOTAL DENDA</strong></td>
                                <td style="padding: 12px; text-align: right;"><strong class="text-danger">Rp ${formatNumber(data.total_denda || 0)}</strong></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
            
            <!-- Payment Status -->
            <div class="payment-section mb-4">
                <h6 class="section-title">
                    <i class="fas fa-credit-card me-2" style="color: #4f46e5;"></i>
                    Status Pembayaran
                </h6>
                <div style="background: #f9fafb; padding: 16px; border-radius: 12px;">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-2">
                                <span class="text-muted">Status:</span><br>
                                <span class="badge-status ${statusBadgeClass}" style="font-size: 0.9rem; padding: 6px 14px;">${statusText}</span>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted">Total Dibayar:</span><br>
                                <strong>Rp ${formatNumber(data.total_dibayar || 0)}</strong>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-2">
                                <span class="text-muted">Sisa Pembayaran:</span><br>
                                <strong class="text-danger">Rp ${formatNumber((data.total_denda || 0) - (data.total_dibayar || 0))}</strong>
                            </div>
                            <div class="mb-2">
                                <span class="text-muted">Tanggal Pembayaran Terakhir:</span><br>
                                <strong>${data.tanggal_pembayaran_terakhir || '-'}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Riwayat Pembayaran -->
            <div class="payment-history-section">
                <h6 class="section-title">
                    <i class="fas fa-history me-2" style="color: #4f46e5;"></i>
                    Riwayat Pembayaran
                </h6>
                <div class="table-responsive" style="border-radius: 12px; overflow: hidden;">
                    <table class="table table-sm" style="margin-bottom: 0; background: white;">
                        <thead style="background: #f3f4f6;">
                            <tr>
                                <th style="padding: 10px;">Tanggal</th>
                                <th style="padding: 10px;">Jumlah</th>
                                <th style="padding: 10px;">Metode</th>
                                <th style="padding: 10px;">Petugas</th>
                                <th style="padding: 10px;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
    `;
    
    if (data.payment_history && data.payment_history.length > 0) {
        data.payment_history.forEach(function(payment) {
            html += `
                <tr>
                    <td style="padding: 10px;">${payment.tanggal_formatted || payment.tanggal}</td>
                    <td style="padding: 10px;">Rp ${formatNumber(payment.jumlah)}</td>
                    <td style="padding: 10px;">${payment.metode || '-'}</td>
                    <td style="padding: 10px;">${payment.petugas || '-'}</td>
                    <td style="padding: 10px;">${payment.keterangan || '-'}</td>
                </tr>
            `;
        });
    } else {
        html += `<tr><td colspan="5" style="padding: 30px; text-align: center;">Belum ada riwayat pembayaran</td></tr>`;
    }
    
    html += `
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    `;
    
    return html;
}

// Escape HTML to prevent XSS
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Generate detail denda HTML
function generateDetailDendaHtml(data) {
    let html = `
        <div style="text-align: left;">
            <h5>Informasi Peminjaman</h5>
            <table style="width:100%; margin-bottom:15px;">
                <tr><td width="40%">ID Peminjaman</td><td><strong>#${data.id_peminjaman}</strong></td></tr>
                <tr><td>Peminjam</td><td><strong>${data.peminjam}</strong></td></tr>
                <tr><td>Tanggal Pinjam</td><td>${data.tanggal_pinjam_formatted || '-'}</td></tr>
                <tr><td>Tanggal Jatuh Tempo</td><td>${data.tanggal_kembali_formatted || '-'}</td></tr>
                <tr><td>Tanggal Dikembalikan</td><td>${data.tanggal_dikembalikan_formatted || '-'}</td></tr>
                <tr><td>Hari Terlambat</td><td class="text-danger font-bold">${data.hari_terlambat || 0} hari</td></tr>
            </table>
            
            <h5>Detail Alat yang Dikembalikan</h5>
            <table class="table table-sm table-bordered" style="width:100%; font-size:12px;">
                <thead>
                    <tr>
                        <th>Nama Alat</th>
                        <th>Jumlah</th>
                        <th>Baik</th>
                        <th>Rusak Ringan</th>
                        <th>Rusak Berat</th>
                        <th>Hilang</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
    `;
    
    if (data.details && data.details.length > 0) {
        data.details.forEach(function(detail) {
            html += `
                <tr>
                    <td>${detail.nama_alat}</td>
                    <td class="text-center">${detail.jumlah || 0}</td>
                    <td class="text-center">${detail.kondisi_baik || 0}</td>
                    <td class="text-center">${detail.kondisi_rusak_ringan || 0}</td>
                    <td class="text-center">${detail.kondisi_rusak_berat || 0}</td>
                    <td class="text-center">${detail.kondisi_hilang || 0}</td>
                    <td class="text-right">Rp ${formatNumber(detail.denda_kerusakan || 0)}</td>
                </tr>
            `;
        });
    } else {
        html += `<tr><td colspan="7" class="text-center">Tidak ada data</td></tr>`;
    }
    
    html += `
                </tbody>
                <tfoot>
                    <tr style="background:#f0f0f0;">
                        <td colspan="6" class="text-right font-bold">Total Denda Kerusakan</td>
                        <td class="text-right font-bold">Rp ${formatNumber(data.total_denda_kerusakan || 0)}</td>
                    </tr>
                    <tr style="background:#f0f0f0;">
                        <td colspan="6" class="text-right font-bold">Denda Keterlambatan</td>
                        <td class="text-right font-bold">Rp ${formatNumber(data.denda_telat || 0)}</td>
                    </tr>
                    <tr style="background:#e0e0e0;">
                        <td colspan="6" class="text-right font-bold text-danger">TOTAL DENDA</td>
                        <td class="text-right font-bold text-danger">Rp ${formatNumber(data.total_denda || 0)}</td>
                    </tr>
                </tfoot>
            </table>
            
            <div class="mt-3">
                <h5>Status Pembayaran: <span class="badge-status ${data.status_pembayaran === 'lunas' ? 'badge-success' : (data.status_pembayaran === 'sebagian' ? 'badge-warning' : 'badge-danger')}">${data.status_pembayaran_label || data.status_pembayaran}</span></h5>
            </div>
        </div>
    `;
    
    return html;
}

// Format number helper
function formatNumber(num) {
    return new Intl.NumberFormat('id-ID').format(num);
}

// Update event handler untuk tab switching
$('.report-tab').click(function() {
    const tab = $(this).data('tab');
    
    $('.report-tab').removeClass('active');
    $(this).addClass('active');
    
    $('.content-card').hide();
    $(`#laporan-${tab}`).show();
    
    // Load data sesuai tab yang dipilih
    if (tab === 'denda') {
        loadLaporanDenda();
        loadDendaStatistics();
    } else if (tab === 'peminjaman') {
        loadLaporanPeminjaman();
    } else if (tab === 'alat') {
        loadLaporanAlat();
    } else if (tab === 'user') {
        loadLaporanUser();
    }
});

// Update export PDF button for denda
$('#btnExportPDFDenda').click(function(e) {
    e.preventDefault();
    exportPDFDenda();
});
    </script>
    
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>