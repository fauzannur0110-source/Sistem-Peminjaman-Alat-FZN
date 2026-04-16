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
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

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

        .sidebar-overlay.show { display: block; }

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

        .sidebar.collapsed { width: 70px; }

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

        .user-info { overflow: hidden; transition: var(--transition); }
        .sidebar.collapsed .user-info { display: none; }
        .user-info h3 { font-size: 0.95rem; font-weight: 600; color: var(--gray-800); margin-bottom: 2px; white-space: nowrap; }
        .user-info p { font-size: 0.8rem; color: var(--gray-600); margin: 0; white-space: nowrap; }

        .sidebar-nav { padding: 20px 12px; flex: 1; overflow-y: auto; }
        .sidebar-nav::-webkit-scrollbar { width: 4px; }
        .sidebar-nav::-webkit-scrollbar-track { background: var(--gray-100); }
        .sidebar-nav::-webkit-scrollbar-thumb { background: var(--gray-300); border-radius: 4px; }

        .nav-item { margin-bottom: 4px; }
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
        .nav-link:hover { background: var(--gray-100); color: var(--primary-color); }
        .nav-link.active { background: var(--primary-soft); color: var(--primary-color); font-weight: 500; }
        .nav-link i { width: 20px; font-size: 1.1rem; margin-right: 12px; text-align: center; }
        .sidebar.collapsed .nav-link { padding: 12px; justify-content: center; }
        .sidebar.collapsed .nav-link i { margin-right: 0; }
        .sidebar.collapsed .nav-link span { display: none; }

        .sidebar-footer { padding: 20px 16px; border-top: 1px solid var(--gray-200); }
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
        .logout-btn:hover { background: var(--danger-color); color: white; }
        .sidebar.collapsed .logout-btn span { display: none; }
        .sidebar.collapsed .logout-btn { padding: 10px; }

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
        .sidebar-toggle:hover { background: var(--gray-100); }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            padding: 24px;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }
        .main-content.expanded { margin-left: 70px; }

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
            gap: 16px;
        }
        .page-title h1 { font-size: 1.5rem; font-weight: 600; color: var(--gray-800); margin-bottom: 4px; }
        .page-title p { color: var(--gray-600); font-size: 0.9rem; margin: 0; }

        .quick-actions { display: flex; gap: 12px; align-items: center; flex-wrap: wrap; }

        /* Buttons */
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
            cursor: pointer;
        }
        .btn-primary-custom:hover { background: var(--primary-light); color: white; transform: translateY(-2px); box-shadow: var(--shadow-md); }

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
            cursor: pointer;
        }
        .btn-outline-secondary:hover { background: var(--gray-50); border-color: var(--gray-300); color: var(--gray-800); }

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
            justify-content: center;
            gap: 8px;
            text-decoration: none;
        }
        .btn-success-custom:hover { background: #0d9668; color: white; transform: translateY(-2px); box-shadow: var(--shadow-md); }

        .btn-danger-custom {
            background: var(--danger-color);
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
        .btn-danger-custom:hover { background: #dc2626; color: white; transform: translateY(-2px); box-shadow: var(--shadow-md); }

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

/* Warna icon untuk masing-masing status */
.stat-icon.total { background: var(--primary-soft); color: var(--primary-color); }
.stat-icon.penalty { background: var(--danger-soft); color: var(--danger-color); }
.stat-icon.ontime { background: var(--success-soft); color: var(--success-color); }
.stat-icon.late { background: var(--warning-soft); color: var(--warning-color); }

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
        .card-title { font-size: 1.1rem; font-weight: 600; color: var(--gray-800); margin: 0; display: flex; align-items: center; gap: 8px; }
        .card-title i { color: var(--primary-color); }
        .card-body { padding: 24px; }

        /* Filter Section */
        .filter-section { display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; }
        .filter-btn {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-700);
            font-size: 0.9rem;
            transition: var(--transition);
            cursor: pointer;
        }
        .filter-btn:hover { border-color: var(--primary-color); background: var(--primary-soft); color: var(--primary-color); }
        .filter-btn.active { border-color: var(--primary-color); background: var(--primary-color); color: white; }
        .filter-btn i { margin-right: 6px; }

        /* Advanced Filter */
        .advanced-filter {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--gray-200);
        }
        .filter-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 15px; margin-bottom: 15px; }
        .filter-group { display: flex; flex-direction: column; gap: 6px; }
        .filter-group label { font-size: 0.85rem; font-weight: 500; color: var(--gray-700); }
        .filter-group select, .filter-group input { padding: 8px 12px; border: 1px solid var(--gray-200); border-radius: 8px; font-size: 0.9rem; transition: var(--transition); }
        .filter-group select:focus, .filter-group input:focus { outline: none; border-color: var(--primary-color); box-shadow: 0 0 0 2px var(--primary-soft); }
        .filter-actions { display: flex; gap: 10px; justify-content: flex-end; margin-top: 15px; }

        /* Month Selector */
        .month-selector { display: flex; align-items: center; gap: 15px; flex-wrap: wrap; margin-bottom: 20px; }
        .month-selector select { width: 200px; }

        /* Table Styles */
        .table-container { overflow-x: auto; }
        .dataTable { width: 100% !important; }
        .dataTable thead th { background: var(--gray-50); color: var(--gray-700); font-weight: 600; font-size: 0.85rem; padding: 12px; border-bottom: 1px solid var(--gray-200); }
        .dataTable tbody td { padding: 12px; vertical-align: middle; font-size: 0.9rem; }
        .dataTable tbody tr:hover { background: var(--gray-50); }

        /* Badges */
        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: 500; display: inline-flex; align-items: center; gap: 4px; }
        .badge-selesai { background: var(--success-soft); color: var(--success-color); }
        .badge-denda { background: var(--danger-soft); color: var(--danger-color); }
        .badge-tepat-waktu { background: var(--success-soft); color: var(--success-color); }
        .badge-terlambat { background: var(--warning-soft); color: var(--warning-color); }
        .badge-lunas { background: var(--success-soft); color: var(--success-color); }
        .badge-belum-lunas { background: var(--warning-soft); color: var(--warning-color); }
        .badge-sebagian { background: var(--info-soft); color: var(--info-color); }

        .kondisi-badge { padding: 2px 8px; border-radius: 12px; font-size: 0.7rem; font-weight: 500; }
        .kondisi-baik { background: var(--success-soft); color: var(--success-color); }
        .kondisi-rusak-ringan { background: var(--warning-soft); color: var(--warning-color); }
        .kondisi-rusak-berat { background: var(--danger-soft); color: var(--danger-color); }
        .kondisi-hilang { background: var(--gray-200); color: var(--gray-600); }

        /* Action Buttons */
        .action-buttons { display: flex; gap: 6px; flex-wrap: wrap; }
        .action-btn {
            padding: 6px 10px;
            border-radius: 6px;
            border: none;
            font-weight: 500;
            font-size: 0.75rem;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 4px;
            text-decoration: none;
        }
        .action-btn:hover { transform: translateY(-1px); box-shadow: var(--shadow-sm); }
        .btn-detail { background: var(--gray-100); color: var(--gray-700); }
        .btn-detail:hover { background: var(--gray-200); color: var(--gray-800); }
        .btn-print { background: var(--primary-soft); color: var(--primary-color); }
        .btn-print:hover { background: var(--primary-color); color: white; }
        .btn-pay { background: var(--success-soft); color: var(--success-color); }
        .btn-pay:hover { background: var(--success-color); color: white; }
        .btn-paid { background: var(--gray-100); color: var(--gray-600); cursor: default; }
        .btn-delete { background: var(--danger-soft); color: var(--danger-color); }
        .btn-delete:hover { background: var(--danger-color); color: white; }
        .btn-history { background: var(--info-soft); color: var(--info-color); }
        .btn-history:hover { background: var(--info-color); color: white; }

        /* Modal */
        .modal-content { border: none; border-radius: 16px; }
        .modal-header { background: var(--white); border-bottom: 1px solid var(--gray-200); padding: 20px 24px; }
        .modal-header h5 { font-weight: 600; color: var(--gray-800); }
        .modal-body { padding: 24px; max-height: 70vh; overflow-y: auto; }
        .modal-footer { border-top: 1px solid var(--gray-200); padding: 20px 24px; }

        .payment-summary {
            background: var(--primary-soft);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 15px;
        }
        .payment-history-item {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 10px;
        }

        /* Alert */
        .alert-custom { border-radius: 10px; border: none; padding: 16px 20px; margin-bottom: 24px; }
        .alert-success { background: var(--success-soft); color: var(--success-color); border-left: 3px solid var(--success-color); }
        .alert-danger { background: var(--danger-soft); color: var(--danger-color); border-left: 3px solid var(--danger-color); }
        .alert-warning { background: var(--warning-soft); color: var(--warning-color); border-left: 3px solid var(--warning-color); }

        /* Empty State */
        .empty-state { text-align: center; padding: 60px 20px; }
        .empty-state i { font-size: 3rem; color: var(--gray-300); margin-bottom: 16px; }
        .empty-state h4 { color: var(--gray-800); font-weight: 600; margin-bottom: 8px; }
        .empty-state p { color: var(--gray-600); margin-bottom: 20px; }

        /* Footer */
        .footer { margin-top: 30px; padding-top: 20px; border-top: 1px solid var(--gray-200); text-align: center; color: var(--gray-600); font-size: 0.9rem; }
        .footer-stats { display: flex; justify-content: center; gap: 20px; margin-bottom: 8px; flex-wrap: wrap; }

        /* Loading */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: none;
            justify-content: center;
            align-items: center;
            z-index: 9999;
        }
        .spinner { width: 50px; height: 50px; border: 3px solid var(--gray-200); border-top: 3px solid var(--primary-color); border-radius: 50%; animation: spin 1s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* Responsive */
        @media (max-width: 1200px) { .stats-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 992px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.show { transform: translateX(0); box-shadow: var(--shadow-md); }
            .main-content, .main-content.expanded { margin-left: 0; }
            .mobile-menu-toggle { display: flex; }
            .sidebar-toggle { display: none; }
        }
        @media (max-width: 768px) {
            .main-content { padding: 16px; }
            .top-bar { margin-top: 60px; flex-direction: column; align-items: flex-start; }
            .stats-grid { grid-template-columns: 1fr; }
            .quick-actions { width: 100%; flex-direction: column; }
            .quick-actions a { width: 100%; justify-content: center; }
            .card-header { flex-direction: column; align-items: flex-start; }
            .card-body { padding: 16px; }
            .filter-section { flex-direction: column; }
            .filter-btn { width: 100%; text-align: center; }
            .filter-row { grid-template-columns: 1fr; }
            .action-buttons { justify-content: flex-start; }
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
        <div class="nav-item"><a href="<?= base_url('admin/home') ?>" class="nav-link" data-tooltip="Dashboard"><i class="fas fa-home"></i><span>Dashboard</span></a></div>
        <div class="nav-item"><a href="<?= base_url('admin/users') ?>" class="nav-link" data-tooltip="Manajemen User"><i class="fas fa-users"></i><span>Manajemen User</span></a></div>
        <div class="nav-item"><a href="<?= base_url('admin/tools') ?>" class="nav-link" data-tooltip="Data Alat"><i class="fas fa-tools"></i><span>Data Alat</span></a></div>
        <div class="nav-item"><a href="<?= base_url('admin/loans') ?>" class="nav-link" data-tooltip="Peminjaman"><i class="fas fa-hand-holding"></i><span>Peminjaman</span></a></div>
        <div class="nav-item">
                <a href="<?= base_url('admin/pickup') ?>" class="nav-link" data-tooltip="Peminjaman">
                    <i class="fas fa-qrcode"></i>
                    <span>Pengambilan Barang</span>
                </a>
            </div>
        <div class="nav-item"><a href="<?= base_url('admin/returns') ?>" class="nav-link active" data-tooltip="Pengembalian"><i class="fas fa-undo-alt"></i><span>Pengembalian</span></a></div>
        <div class="nav-item"><a href="<?= base_url('admin/activities') ?>" class="nav-link" data-tooltip="Log Aktivitas"><i class="fas fa-history"></i><span>Log Aktivitas</span></a></div>
        <div class="nav-item"><a href="<?= base_url('admin/laporan') ?>" class="nav-link" data-tooltip="Laporan"><i class="fas fa-chart-bar"></i><span>Laporan</span></a></div>
    </div>

    <div class="sidebar-footer">
        <a href="<?= base_url('logout') ?>" class="logout-btn" id="btnLogout"><i class="fas fa-sign-out-alt"></i><span>Logout</span></a>
    </div>
</div>

<!-- Main Content -->
<div class="main-content" id="mainContent">
    <!-- Top Bar -->
    <div class="top-bar">
        <div class="page-title">
            <h1>Manajemen Pengembalian</h1>
            <p>Kelola semua proses pengembalian alat dalam sistem</p>
        </div>
        <div class="quick-actions">
            <a href="<?= base_url('admin/returns/create') ?>" class="btn-primary-custom"><i class="fas fa-plus"></i> Tambah Pengembalian</a>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-custom alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i><?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-custom alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i><?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Stats Overview -->
    <?php 
    $completed_returns = $returns ?? [];
    $totalReturns = count($completed_returns);
    $totalPenalty = array_sum(array_column($completed_returns, 'total_denda'));
    $ontimeReturns = count(array_filter($completed_returns, function($r) { return ($r['total_denda'] ?? 0) == 0; }));
    $lateReturns = $totalReturns - $ontimeReturns;
    $totalPaid = array_sum(array_column($completed_returns, 'total_dibayar'));
    $unpaidPenalty = $totalPenalty - $totalPaid;
    ?>
    
    <div class="stats-grid">
    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon total">
                <i class="fas fa-undo-alt"></i>
            </div>
        </div>
        <div class="stat-number"><?= $totalReturns ?></div>
        <div class="stat-label">Total Pengembalian</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon penalty">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="stat-number">Rp <?= number_format($totalPenalty, 0, ',', '.') ?></div>
        <div class="stat-label">Total Denda</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon ontime">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-number"><?= $ontimeReturns ?></div>
        <div class="stat-label">Tepat Waktu</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon late">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
        <div class="stat-number"><?= $lateReturns ?></div>
        <div class="stat-label">Terdapat Denda</div>
    </div>
</div>

    <!-- Month Selector & Quick Filter -->
    <div class="content-card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-filter"></i> Filter Data</h3>
            <button onclick="toggleAdvancedFilter()" class="btn-outline-secondary"><i class="fas fa-sliders-h"></i> Filter Lanjutan</button>
        </div>
        <div class="card-body">
            <!-- Month Selector -->
            <div class="month-selector">
                <strong><i class="fas fa-calendar-alt me-1"></i> Filter Bulan:</strong>
                <select class="form-select" id="monthFilter" onchange="filterByMonth()">
                    <option value="">Semua Bulan</option>
                    <?php foreach ($months as $monthItem): 
                        $monthName = date('F Y', strtotime($monthItem['bulan'] . '-01'));
                        $isSelected = ($monthFilter == $monthItem['bulan']) ? 'selected' : '';
                    ?>
                    <option value="<?= $monthItem['bulan'] ?>" <?= $isSelected ?>><?= $monthName ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if ($monthFilter): ?>
                    <span class="text-muted">Menampilkan data untuk <?= date('F Y', strtotime($monthFilter . '-01')) ?></span>
                <?php else: ?>
                    <span class="text-muted">Menampilkan semua data</span>
                <?php endif; ?>
            </div>

            <!-- Quick Filter Buttons -->
            <div class="filter-section">
                <button class="filter-btn active" onclick="applyQuickFilter('all')"><i class="fas fa-list"></i> Semua</button>
                <button class="filter-btn" onclick="applyQuickFilter('ontime')"><i class="fas fa-check-circle"></i> Tepat Waktu</button>
                <button class="filter-btn" onclick="applyQuickFilter('late')"><i class="fas fa-exclamation-triangle"></i> Terlambat</button>
                <button class="filter-btn" onclick="applyQuickFilter('with-penalty')"><i class="fas fa-money-bill-wave"></i> Ada Denda</button>
                <button class="filter-btn" onclick="applyQuickFilter('paid')"><i class="fas fa-check-double"></i> Lunas</button>
                <button class="filter-btn" onclick="applyQuickFilter('unpaid')"><i class="fas fa-clock"></i> Belum Lunas</button>
                <button class="filter-btn" onclick="applyQuickFilter('partial')"><i class="fas fa-chart-line"></i> Sebagian</button>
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
                        <label><i class="fas fa-calendar-alt me-1"></i> Rentang Tanggal Dikembalikan</label>
                        <input type="text" id="filterTanggal" class="form-control" placeholder="Pilih rentang tanggal">
                    </div>
                </div>
                <div class="filter-actions">
                    <button onclick="applyAdvancedFilters()" class="btn-primary-custom"><i class="fas fa-search"></i> Terapkan Filter</button>
                    <button onclick="resetAdvancedFilters()" class="btn-outline-secondary"><i class="fas fa-undo"></i> Reset</button>
                </div>
            </div>
        </div>
    </div>

    <!-- Returns DataTable -->
    <div class="content-card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-table"></i> Daftar Pengembalian</h3>
            <div>
                <button onclick="resetAllFilters()" class="btn-outline-secondary"><i class="fas fa-undo"></i> Reset Filter</button>
            </div>
        </div>
        <div class="card-body">
            <div class="table-container">
                <table id="returnsTable" class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Peminjam</th>
                            <th>Alat</th>
                            <th>Tanggal Pinjam</th>
                            <th>Jatuh Tempo</th>
                            <th>Tanggal Kembali</th>
                            <th>Telat (hari)</th>
                            <th>Denda</th>
                            <th>Status Denda</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($completed_returns as $return): 
                            $hasPenalty = ($return['total_denda'] ?? 0) > 0;
                            $status_pembayaran = $return['status_pembayaran'] ?? 'belum_dibayar';
                            $total_dibayar = $return['total_dibayar'] ?? 0;
                            
                            // Calculate late days
                            $jatuhTempo = new DateTime($return['tanggal_kembali']);
                            $tanggalDikembalikan = new DateTime($return['tanggal_dikembalikan']);
                            $lateDays = $tanggalDikembalikan > $jatuhTempo ? $jatuhTempo->diff($tanggalDikembalikan)->days : 0;
                            
                            // Determine payment status badge
                            if (!$hasPenalty) {
                                $paymentBadge = '<span class="status-badge badge-tepat-waktu"><i class="fas fa-check-circle"></i> Tepat Waktu</span>';
                            } elseif ($status_pembayaran == 'lunas') {
                                $paymentBadge = '<span class="status-badge badge-lunas"><i class="fas fa-check-double"></i> Lunas</span>';
                            } elseif ($status_pembayaran == 'sebagian') {
                                $paymentBadge = '<span class="status-badge badge-sebagian"><i class="fas fa-chart-line"></i> Sebagian</span>';
                            } else {
                                $paymentBadge = '<span class="status-badge badge-belum-lunas"><i class="fas fa-clock"></i> Belum Lunas</span>';
                            }
                            
                            // Check for damaged items
                            $hasDamage = false;
                            $hasLost = false;
                            if (!empty($return['detail_pengembalian'])) {
                                foreach ($return['detail_pengembalian'] as $detail) {
                                    $kondisi = $detail['kondisi_kembali'] ?? $detail['kondisi'] ?? 'Baik';
                                    if ($kondisi == 'rusak_ringan' || $kondisi == 'rusak_berat') $hasDamage = true;
                                    if ($kondisi == 'hilang') $hasLost = true;
                                }
                            }
                        ?>
                        <tr data-id="<?= $return['id_pengembalian'] ?>"
                            data-peminjam="<?= strtolower($return['nama_peminjam']) ?>"
                            data-alat="<?= strtolower($return['nama_alat'] ?? ($return['detail_pengembalian'][0]['nama_alat'] ?? '')) ?>"
                            data-kategori="<?= strtolower($return['nama_kategori'] ?? '') ?>"
                            data-tanggal="<?= $return['tanggal_dikembalikan'] ?>"
                            data-denda="<?= $return['total_denda'] ?? 0 ?>"
                            data-status="<?= $status_pembayaran ?>"
                            data-late="<?= $lateDays ?>"
                            data-has-damage="<?= $hasDamage ? '1' : '0' ?>"
                            data-has-lost="<?= $hasLost ? '1' : '0' ?>">
                            <td>#<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></td>
                            <td><strong><?= $return['nama_peminjam'] ?></strong><br><small class="text-muted"><?= $return['email'] ?? '-' ?></small></td>
                            <td><?= $return['nama_alat'] ?? ($return['detail_pengembalian'][0]['nama_alat'] ?? '-') ?></td>
                            <td><?= date('d/m/Y', strtotime($return['tanggal_pinjam'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($return['tanggal_kembali'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($return['tanggal_dikembalikan'])) ?></td>
                            <td>
                                <?php if ($lateDays > 0): ?>
                                    <span class="text-danger fw-bold"><?= $lateDays ?> hari</span>
                                <?php else: ?>
                                    <span class="text-success">0 hari</span>
                                <?php endif; ?>
                             </td>
                            <td>
                                <?php if ($hasPenalty): ?>
                                    <div class="fw-bold text-danger">Rp <?= number_format($return['total_denda'], 0, ',', '.') ?></div>
                                    <?php if ($total_dibayar > 0): ?>
                                        <small class="text-muted">Dibayar: Rp <?= number_format($total_dibayar, 0, ',', '.') ?></small>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <span class="text-success">-</span>
                                <?php endif; ?>
                             </td>
                            <td><?= $paymentBadge ?></td>
                            <td>
                                <div class="action-buttons">
                                    <a href="<?= base_url('admin/returns/detail/' . $return['id_pengembalian']) ?>" class="action-btn btn-detail" title="Detail"><i class="fas fa-eye"></i></a>
                                    <a href="<?= base_url('admin/returns/edit/' . $return['id_peminjaman']) ?>" class="action-btn btn-edit" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    <a href="<?= base_url('admin/returns/printReceipt/' . $return['id_pengembalian']) ?>" class="action-btn btn-print" title="Cetak" target="_blank"><i class="fas fa-print"></i></a>
                                    <?php if ($hasPenalty && $status_pembayaran != 'lunas'): ?>
                                        <a href="<?= base_url('admin/returns/pay/' . $return['id_pengembalian']) ?>" class="action-btn btn-pay" title="Bayar Denda"><i class="fas fa-money-bill-wave"></i></a>
                                    <?php endif; ?>
                                    <?php if ($hasPenalty && !empty($return['payment_history'])): ?>
                                        <button class="action-btn btn-history" title="Riwayat Pembayaran" onclick='showPaymentHistory(<?= $return['id_pengembalian'] ?>, "<?= addslashes($return['nama_peminjam']) ?>", <?= $return['total_denda'] ?? 0 ?>, <?= $total_dibayar ?>, <?= json_encode($return['payment_history']) ?>)'><i class="fas fa-history"></i></button>
                                    <?php endif; ?>
                                    <button onclick="confirmDelete(<?= $return['id_pengembalian'] ?>, '<?= addslashes($return['nama_peminjam']) ?>')" class="action-btn btn-delete" title="Hapus"><i class="fas fa-trash"></i></button>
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
            <span><i class="fas fa-list"></i> <span id="totalCount"><?= $totalReturns ?></span> Total</span>
            <span><i class="fas fa-check-circle"></i> <?= $ontimeReturns ?> Tepat Waktu</span>
            <span><i class="fas fa-exclamation-triangle"></i> <?= $lateReturns ?> Terlambat</span>
            <span><i class="fas fa-money-bill-wave"></i> Rp <?= number_format($totalPenalty, 0, ',', '.') ?></span>
            <span><i class="fas fa-clock"></i> Rp <?= number_format($unpaidPenalty, 0, ',', '.') ?> Belum Dibayar</span>
        </div>
        <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
    </div>
</div>

<!-- Modal Riwayat Pembayaran -->
<div class="modal fade" id="paymentHistoryModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-history me-2"></i> Riwayat Pembayaran Denda</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="paymentHistoryContent"></div>
            <div class="modal-footer">
                <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn-primary-custom" id="printPaymentBtn" onclick="printPaymentSummary()"><i class="fas fa-print"></i> Cetak</button>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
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
    tanggalStart: '',
    tanggalEnd: '',
    dendaRange: '',
    kondisi: '',
    lateStatus: ''
};

$(document).ready(function() {
    // Initialize DataTable
    if ($('#returnsTable tbody tr').length > 0) {
        dataTable = $('#returnsTable').DataTable({
            responsive: true,
            language: { url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json' },
            order: [[5, 'desc']],
            pageLength: 10,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
            dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip'
        });
        
        dataTable.on('draw', function() {
            $('#totalCount').text(dataTable.rows({search: 'applied'}).count());
        });
    }
    
    // Initialize Date Range Picker
    $('#filterTanggal').daterangepicker({
        autoUpdateInput: false,
        locale: { format: 'DD/MM/YYYY', cancelLabel: 'Clear' }
    });
    
    $('#filterTanggal').on('apply.daterangepicker', function(ev, picker) {
        $(this).val(picker.startDate.format('DD/MM/YYYY') + ' - ' + picker.endDate.format('DD/MM/YYYY'));
        currentFilters.tanggalStart = picker.startDate.format('YYYY-MM-DD');
        currentFilters.tanggalEnd = picker.endDate.format('YYYY-MM-DD');
    });
    
    $('#filterTanggal').on('cancel.daterangepicker', function() {
        $(this).val('');
        currentFilters.tanggalStart = '';
        currentFilters.tanggalEnd = '';
    });
    
    // Sidebar functionality
    const sidebar = $('#sidebar');
    const mainContent = $('#mainContent');
    const toggleBtn = $('#sidebarToggle');
    const mobileToggle = $('#mobileMenuToggle');
    const overlay = $('#sidebarOverlay');
    const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';
    
    function handleResponsive() {
        if (window.innerWidth < 992) {
            mobileToggle.show(); toggleBtn.hide();
            sidebar.removeClass('collapsed show'); mainContent.removeClass('expanded');
            overlay.removeClass('show'); $('body').css('overflow', 'auto');
        } else {
            mobileToggle.hide(); overlay.removeClass('show'); toggleBtn.show();
            if (collapsed) {
                sidebar.addClass('collapsed'); mainContent.addClass('expanded');
                toggleBtn.find('i').removeClass('fa-chevron-left').addClass('fa-chevron-right');
            } else {
                sidebar.removeClass('collapsed'); mainContent.removeClass('expanded');
                toggleBtn.find('i').removeClass('fa-chevron-right').addClass('fa-chevron-left');
            }
        }
    }
    handleResponsive();
    $(window).resize(function() { setTimeout(handleResponsive, 150); });
    
    toggleBtn.click(function() {
        if (window.innerWidth >= 992) {
            sidebar.toggleClass('collapsed');
            mainContent.toggleClass('expanded');
            localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
            const icon = toggleBtn.find('i');
            if (sidebar.hasClass('collapsed')) icon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
            else icon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
        }
    });
    
    mobileToggle.click(function() {
        if (window.innerWidth < 992) {
            sidebar.toggleClass('show');
            overlay.toggleClass('show');
            mobileToggle.find('i').toggleClass('fa-bars fa-times');
            $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto');
        }
    });
    
    overlay.click(function() {
        sidebar.removeClass('show'); overlay.removeClass('show');
        mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars');
        $('body').css('overflow', 'auto');
    });
    
    setTimeout(() => { $('.alert').alert('close'); }, 5000);
    
    function updateTime() {
        $('#currentTime').text(new Date().toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' }));
    }
    setInterval(updateTime, 1000);
    
    $('#btnLogout').click(function(e) {
        e.preventDefault();
        const href = $(this).attr('href');
        Swal.fire({ title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question', showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#6b7280', confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal' })
            .then(result => { if (result.isConfirmed) window.location.href = href; });
    });
});

function toggleAdvancedFilter() { $('#advancedFilterPanel').slideToggle(); }

function filterByMonth() {
    const month = $('#monthFilter').val();
    window.location.href = month ? `<?= base_url('admin/returns') ?>?month=${month}` : `<?= base_url('admin/returns') ?>`;
}

function applyQuickFilter(type) {
    $('.filter-btn').removeClass('active');
    $(`button[onclick*="applyQuickFilter('${type}')"]`).addClass('active');
    currentFilters.status = type;
    
    if (dataTable) {
        dataTable.rows().every(function() {
            const row = this.node();
            const hasPenalty = $(row).data('denda') > 0;
            const paymentStatus = $(row).data('status');
            const lateDays = $(row).data('late');
            
            let show = true;
            switch(type) {
                case 'all': show = true; break;
                case 'ontime': show = lateDays === 0; break;
                case 'late': show = lateDays > 0; break;
                case 'with-penalty': show = hasPenalty; break;
                case 'paid': show = paymentStatus === 'lunas'; break;
                case 'unpaid': show = paymentStatus === 'belum_dibayar'; break;
                case 'partial': show = paymentStatus === 'sebagian'; break;
                default: show = true;
            }
            $(row).toggle(show);
        });
        dataTable.draw(false);
    }
}

function applyAdvancedFilters() {
    currentFilters.peminjam = $('#filterPeminjam').val().toLowerCase();
    currentFilters.alat = $('#filterAlat').val().toLowerCase();
    currentFilters.kategori = $('#filterKategori').val().toLowerCase();
    currentFilters.dendaRange = $('#filterDenda').val();
    currentFilters.kondisi = $('#filterKondisi').val();
    
    if (dataTable) {
        dataTable.rows().every(function() {
            const row = this.node();
            const peminjam = $(row).data('peminjam');
            const alat = $(row).data('alat');
            const kategori = $(row).data('kategori');
            const tanggal = $(row).data('tanggal');
            const denda = $(row).data('denda');
            const hasDamage = $(row).data('has-damage') === 1;
            const hasLost = $(row).data('has-lost') === 1;
            
            let show = true;
            
            if (currentFilters.peminjam && !peminjam.includes(currentFilters.peminjam)) show = false;
            if (show && currentFilters.alat && !alat.includes(currentFilters.alat)) show = false;
            if (show && currentFilters.kategori && !kategori.includes(currentFilters.kategori)) show = false;
            
            if (show && currentFilters.tanggalStart && currentFilters.tanggalEnd) {
                const tgl = new Date(tanggal);
                const start = new Date(currentFilters.tanggalStart);
                const end = new Date(currentFilters.tanggalEnd);
                if (tgl < start || tgl > end) show = false;
            }
            
            if (show && currentFilters.dendaRange) {
                if (currentFilters.dendaRange === '0') {
                    if (denda !== 0) show = false;
                } else if (currentFilters.dendaRange === '200000+') {
                    if (denda <= 200000) show = false;
                } else {
                    const [min, max] = currentFilters.dendaRange.split('-');
                    if (denda < parseInt(min) || denda > parseInt(max)) show = false;
                }
            }
            
            if (show && currentFilters.kondisi) {
                if (currentFilters.kondisi === 'rusak' && !hasDamage) show = false;
                if (currentFilters.kondisi === 'hilang' && !hasLost) show = false;
                if (currentFilters.kondisi === 'baik' && (hasDamage || hasLost)) show = false;
            }
            
            $(row).toggle(show);
        });
        dataTable.draw(false);
    }
}

function resetAdvancedFilters() {
    $('#filterPeminjam').val(''); $('#filterAlat').val(''); $('#filterKategori').val('');
    $('#filterTanggal').val(''); $('#filterDenda').val(''); $('#filterKondisi').val('');
    currentFilters = { status: 'all', peminjam: '', alat: '', kategori: '', tanggalStart: '', tanggalEnd: '', dendaRange: '', kondisi: '', lateStatus: '' };
    applyQuickFilter('all');
}

function resetAllFilters() {
    resetAdvancedFilters();
    $('#monthFilter').val('');
    Swal.fire({ icon: 'info', title: 'Filter Direset', text: 'Semua filter telah dihapus', timer: 1500, showConfirmButton: false });
}

function exportToPDF() {
    const printWindow = window.open('', '_blank');
    let tableHtml = '<table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse;">';
    tableHtml += '<thead><tr>' + $('#returnsTable thead tr').html() + '</tr></thead><tbody>';
    $('#returnsTable tbody tr:visible').each(function() {
        tableHtml += '<tr>' + $(this).find('td').slice(0, -1).html() + '</tr>';
    });
    tableHtml += '</tbody></table>';
    
    printWindow.document.write(`
        <html><head><title>Laporan Pengembalian</title>
        <style>body{font-family:Arial;margin:20px}th{background:#f2f2f2}</style>
        </head><body><h2 style="text-align:center">Laporan Data Pengembalian</h2>
        <p style="text-align:center">Tanggal: ${moment().format('DD/MM/YYYY HH:mm:ss')}</p>
        <p style="text-align:center">Total Data: ${$('#returnsTable tbody tr:visible').length}</p>
        ${tableHtml}
        <p style="text-align:center;margin-top:20px">Sistem Peminjaman Alat - Laporan resmi sistem</p>
        </body></html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function printTable() {
    const printWindow = window.open('', '_blank');
    let tableHtml = '<table border="1" cellpadding="5" cellspacing="0" style="width:100%; border-collapse:collapse;">';
    tableHtml += '<thead><tr>' + $('#returnsTable thead tr').html() + '</tr></thead><tbody>';
    $('#returnsTable tbody tr:visible').each(function() {
        tableHtml += '<tr>' + $(this).find('td').slice(0, -1).html() + '</tr>';
    });
    tableHtml += '</tbody></table>';
    
    printWindow.document.write(`
        <html><head><title>Laporan Pengembalian</title>
        <style>body{font-family:Arial;margin:20px}th{background:#f2f2f2}</style>
        </head><body><h2 style="text-align:center">Laporan Data Pengembalian</h2>
        <p style="text-align:center">Tanggal: ${moment().format('DD/MM/YYYY HH:mm:ss')}</p>
        ${tableHtml}
        </body></html>
    `);
    printWindow.document.close();
    printWindow.print();
}

let currentPaymentData = null;

function showPaymentHistory(returnId, peminjamName, totalDenda, totalDibayar, paymentHistory) {
    const sisaDenda = totalDenda - totalDibayar;
    let historyHtml = `
        <div class="payment-summary">
            <div class="d-flex justify-content-between mb-2"><span><strong>Peminjam:</strong></span><span>${peminjamName}</span></div>
            <div class="d-flex justify-content-between mb-2"><span><strong>ID Pengembalian:</strong></span><span>#${String(returnId).padStart(4, '0')}</span></div>
            <div class="d-flex justify-content-between mb-2"><span><strong>Total Denda:</strong></span><span class="text-danger">Rp ${new Intl.NumberFormat('id-ID').format(totalDenda)}</span></div>
            <div class="d-flex justify-content-between mb-2"><span><strong>Sudah Dibayar:</strong></span><span class="text-success">Rp ${new Intl.NumberFormat('id-ID').format(totalDibayar)}</span></div>
            <div class="d-flex justify-content-between pt-2 border-top"><span><strong>Sisa Denda:</strong></span><span class="text-warning fw-bold">Rp ${new Intl.NumberFormat('id-ID').format(sisaDenda)}</span></div>
        </div>
        <h6 class="mb-3"><i class="fas fa-list me-2"></i>Riwayat Pembayaran:</h6>
    `;
    
    if (paymentHistory && paymentHistory.length > 0) {
        paymentHistory.forEach(function(payment) {
            const paymentDate = new Date(payment.created_at || payment.tanggal_pembayaran);
            const formattedDate = paymentDate.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
            let methodIcon = payment.metode_pembayaran === 'tunai' ? 'fa-money-bill-wave' : (payment.metode_pembayaran === 'transfer' ? 'fa-university' : 'fa-mobile-alt');
            let statusBadge = payment.status === 'lunas' ? '<span class="badge bg-success">Lunas</span>' : '<span class="badge bg-warning">Sebagian</span>';
            
            historyHtml += `
                <div class="payment-history-item">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div><div class="payment-date"><i class="far fa-calendar-alt me-1"></i> ${formattedDate}</div><div class="payment-amount mt-1 fw-bold text-success">Rp ${new Intl.NumberFormat('id-ID').format(payment.jumlah_dibayar)}</div></div>
                        ${statusBadge}
                    </div>
                    <div class="payment-method"><i class="fas ${methodIcon} me-1"></i> ${payment.metode_pembayaran ? payment.metode_pembayaran.charAt(0).toUpperCase() + payment.metode_pembayaran.slice(1) : '-'}</div>
                    ${payment.keterangan ? `<div class="mt-1"><small class="text-muted"><i class="fas fa-comment me-1"></i> ${payment.keterangan}</small></div>` : ''}
                    <div class="mt-1"><small class="text-muted">Dibayar oleh: ${payment.dibayar_oleh || payment.nama_petugas || '-'}</small></div>
                </div>
            `;
        });
    } else {
        historyHtml += '<div class="text-center text-muted py-4"><i class="fas fa-info-circle me-2"></i>Belum ada riwayat pembayaran</div>';
    }
    
    $('#paymentHistoryContent').html(historyHtml);
    $('#paymentHistoryModal').modal('show');
    
    currentPaymentData = { returnId, peminjamName, totalDenda, totalDibayar, sisaDenda, paymentHistory };
}

function printPaymentSummary() {
    if (!currentPaymentData) return;
    const data = currentPaymentData;
    let paymentRows = '';
    if (data.paymentHistory && data.paymentHistory.length > 0) {
        data.paymentHistory.forEach(function(payment) {
            const paymentDate = new Date(payment.created_at || payment.tanggal_pembayaran);
            const formattedDate = paymentDate.toLocaleDateString('id-ID', { day: '2-digit', month: 'long', year: 'numeric', hour: '2-digit', minute: '2-digit' });
            paymentRows += `<tr><td>${formattedDate}</td><td>Rp ${new Intl.NumberFormat('id-ID').format(payment.jumlah_dibayar)}</td><td>${payment.metode_pembayaran || '-'}</td><td>${payment.status === 'lunas' ? 'Lunas' : 'Sebagian'}</td><td>${payment.dibayar_oleh || payment.nama_petugas || '-'}</td></tr>`;
        });
    } else {
        paymentRows = '<tr><td colspan="5" style="text-align:center">Belum ada riwayat pembayaran</td></tr>';
    }
    
    const printWindow = window.open('', '_blank');
    printWindow.document.write(`
        <html><head><title>Riwayat Pembayaran Denda</title>
        <style>body{font-family:Arial;padding:20px}.header{text-align:center;margin-bottom:30px;border-bottom:2px solid #333;padding-bottom:10px}.summary{background:#f8f9fa;padding:15px;border-radius:8px;margin-bottom:20px}.summary-item{display:flex;justify-content:space-between;margin-bottom:8px}table{width:100%;border-collapse:collapse}th,td{border:1px solid #ddd;padding:8px;text-align:left}th{background:#f2f2f2}</style>
        </head><body>
        <div class="header"><h2>RIWAYAT PEMBAYARAN DENDA</h2><p>ID Pengembalian: #${String(data.returnId).padStart(4, '0')}</p><p>Tanggal Cetak: ${new Date().toLocaleDateString('id-ID')}</p></div>
        <div class="summary"><h4>Ringkasan Pembayaran</h4>
        <div class="summary-item"><strong>Peminjam:</strong><span>${data.peminjamName}</span></div>
        <div class="summary-item"><strong>Total Denda:</strong><span>Rp ${new Intl.NumberFormat('id-ID').format(data.totalDenda)}</span></div>
        <div class="summary-item"><strong>Sudah Dibayar:</strong><span>Rp ${new Intl.NumberFormat('id-ID').format(data.totalDibayar)}</span></div>
        <div class="summary-item"><strong>Sisa Denda:</strong><span>Rp ${new Intl.NumberFormat('id-ID').format(data.sisaDenda)}</span></div>
        </div>
        <h4>Riwayat Pembayaran</h4>
        <table><thead><tr><th>Tanggal</th><th>Jumlah</th><th>Metode</th><th>Status</th><th>Dibayar Oleh</th></tr></thead><tbody>${paymentRows}</tbody></table>
        <div style="text-align:center;margin-top:30px"><p>Dokumen ini dicetak secara otomatis dari sistem</p></div>
        </body></html>
    `);
    printWindow.document.close();
    printWindow.print();
}

function confirmDelete(returnId, peminjamName) {
    Swal.fire({
        title: 'Hapus Pengembalian?',
        html: `Anda akan menghapus data pengembalian untuk <strong>${peminjamName}</strong>.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then(result => { if (result.isConfirmed) window.location.href = `<?= base_url('admin/returns/delete/') ?>${returnId}`; });
}
</script>
</body>
</html>