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
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- DataTables -->
    <link href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    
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
            text-decoration: none;
        }

        .btn-success-custom:hover {
            background: #0ca678;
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
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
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
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
}

.stat-card:hover {
    box-shadow: var(--shadow-md);
    border-color: var(--primary-light);
    transform: translateY(-2px);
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
}

.stat-card:nth-child(1) .stat-icon { background: var(--primary-soft); color: var(--primary-color); }
.stat-card:nth-child(2) .stat-icon { background: var(--warning-soft); color: var(--warning-color); }
.stat-card:nth-child(3) .stat-icon { background: var(--success-soft); color: var(--success-color); }
.stat-card:nth-child(4) .stat-icon { background: var(--danger-soft); color: var(--danger-color); }

.stat-number {
    font-size: 2rem;
    font-weight: 600;
    margin-bottom: 4px;
    line-height: 1.2;
}

.stat-card:nth-child(1) .stat-number { color: var(--primary-color); }
.stat-card:nth-child(2) .stat-number { color: var(--warning-color); }
.stat-card:nth-child(3) .stat-number { color: var(--success-color); }
.stat-card:nth-child(4) .stat-number { color: var(--danger-color); }

.stat-label {
    color: var(--gray-600);
    font-size: 0.9rem;
    margin: 0;
}

.stat-trend {
    font-size: 0.75rem;
    padding: 4px 8px;
    border-radius: 20px;
    font-weight: 500;
}

.trend-up {
    background: var(--success-soft);
    color: var(--success-color);
}

.trend-down {
    background: var(--danger-soft);
    color: var(--danger-color);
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

        .card-body {
            padding: 24px;
        }

        /* Tabs Styling */
        .custom-tabs {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 8px 16px;
            margin-bottom: 24px;
        }

        .custom-tabs .nav-link {
            color: var(--gray-600);
            border: none;
            padding: 10px 20px;
            font-weight: 500;
            border-radius: 10px;
            transition: var(--transition);
        }

        .custom-tabs .nav-link:hover {
            background: var(--gray-100);
            color: var(--primary-color);
        }

        .custom-tabs .nav-link.active {
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .custom-tabs .nav-link i {
            margin-right: 8px;
        }

        /* Filter Section */
        .filter-section {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 20px;
            margin-bottom: 24px;
        }

        .filter-section h5 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--gray-200);
        }

        .filter-section h5 i {
            color: var(--primary-color);
            margin-right: 8px;
        }

        /* Form Styling */
        .form-label {
            font-weight: 500;
            font-size: 0.8rem;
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

        /* Table Styling */
        .table-responsive {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            overflow-x: auto;
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: var(--gray-50);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.8rem;
            padding: 12px;
            border-bottom: 1px solid var(--gray-200);
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
            color: var(--gray-700);
            font-size: 0.85rem;
        }

        .table tbody tr:hover {
            background: var(--gray-50);
        }

        /* Badge Styling */
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-menunggu { background: var(--warning-soft); color: var(--warning-color); }
        .badge-disetujui { background: var(--info-soft); color: var(--info-color); }
        .badge-dipinjam { background: var(--success-soft); color: var(--success-color); }
        .badge-selesai { background: var(--danger-soft); color: var(--danger-color); }
        .badge-baik { background: var(--success-soft); color: var(--success-color); }
        .badge-rusak-ringan { background: var(--warning-soft); color: var(--warning-color); }
        .badge-rusak-berat { background: var(--danger-soft); color: var(--danger-color); }

        /* Chart Card */
        .chart-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 20px;
            transition: var(--transition);
            height: 100%;
        }

        .chart-card:hover {
            box-shadow: var(--shadow-md);
        }

        .chart-card .card-header {
            background: transparent;
            border-bottom: 1px solid var(--gray-200);
            padding: 0 0 12px 0;
            margin-bottom: 16px;
        }

        .chart-card .card-header h6 {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray-600);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state p {
            font-size: 0.9rem;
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

        .footer-stats {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 8px;
            flex-wrap: wrap;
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
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .filter-section .row {
                flex-direction: column;
            }
            
            .filter-section .col-md-3 {
                margin-bottom: 12px;
            }
            
            .footer-stats {
                flex-direction: column;
                gap: 5px;
            }
            
            .custom-tabs .nav-link {
                padding: 8px 12px;
                font-size: 0.8rem;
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
            
            .quick-actions button {
                flex: 1;
            }
            
            .table thead th,
            .table tbody td {
                font-size: 0.75rem;
                padding: 8px;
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
                <?= isset($user['name']) ? strtoupper(substr($user['name'], 0, 1)) : 'P' ?>
            </div>
            <div class="user-info">
                <h3><?= $user['name'] ?? 'Petugas' ?></h3>
                <p>Petugas Peminjaman</p>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item">
                <a href="<?= base_url('petugas/home') ?>" class="nav-link" data-tooltip="Dashboard">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('petugas/tools') ?>" class="nav-link" data-tooltip="Alat Tersedia">
                    <i class="fas fa-tools"></i>
                    <span>Alat Tersedia</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('petugas/loans') ?>" class="nav-link" data-tooltip="Peminjaman">
                    <i class="fas fa-hand-holding"></i>
                    <span>Peminjaman</span>
                </a>
            </div>
            <a href="<?= base_url('petugas/pickup') ?>" class="nav-link <?= (current_url() == base_url('petugas/pickup') || strpos(current_url(), 'petugas/pickup') !== false) ? 'active' : '' ?>">
                <i class="fas fa-qrcode"></i>
                <span>Pengambilan Barang</span>
            </a>
            <div class="nav-item">
                <a href="<?= base_url('petugas/returns') ?>" class="nav-link" data-tooltip="Pengembalian">
                    <i class="fas fa-undo-alt"></i>
                    <span>Pengembalian</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('petugas/reports') ?>" class="nav-link active" data-tooltip="Laporan">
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
                <h1>Laporan Peminjaman & Alat</h1>
                <p>Analisis data peminjaman dan inventaris alat</p>
            </div>
            
            <div class="quick-actions">
                <button class="btn-outline-primary" id="refreshBtn">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
            </div>
        </div>
        
        <!-- Stats Overview -->
<div class="stats-grid">
    <div class="stat-card" data-aos="fade-up">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-tools"></i>
            </div>
        </div>
        <div class="stat-number" id="totalTools">-</div>
        <p class="stat-label">Total Alat</p>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-hand-holding"></i>
            </div>
        </div>
        <div class="stat-number" id="totalLoans">-</div>
        <p class="stat-label">Total Peminjaman</p>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-number" id="activeLoans">-</div>
        <p class="stat-label">Peminjaman Aktif</p>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="stat-number" id="totalFines">-</div>
        <p class="stat-label">Total Denda</p>
    </div>
</div>
        
        <!-- Tabs -->
        <!-- Tambahkan tab baru di dalam custom-tabs -->
<div class="custom-tabs">
    <ul class="nav nav-tabs border-0" id="reportTab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="loans-tab" data-bs-toggle="tab" data-bs-target="#loans" type="button" role="tab">
                <i class="fas fa-journal-whills"></i> Laporan Peminjaman
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="tools-tab" data-bs-toggle="tab" data-bs-target="#tools" type="button" role="tab">
                <i class="fas fa-tools"></i> Laporan Alat
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="fines-tab" data-bs-toggle="tab" data-bs-target="#fines" type="button" role="tab">
                <i class="fas fa-money-bill-wave"></i> Laporan Denda
            </button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="statistics-tab" data-bs-toggle="tab" data-bs-target="#statistics" type="button" role="tab">
                <i class="fas fa-chart-line"></i> Statistik
            </button>
        </li>
    </ul>
</div>
        
        <div class="tab-content">
            <!-- Tab: Laporan Peminjaman -->
<div class="tab-pane fade show active" id="loans" role="tabpanel">
    <div class="filter-section" data-aos="fade-up">
        <h5><i class="fas fa-filter"></i> Filter Laporan Peminjaman</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="loanStartDate" value="<?= date('Y-m-01') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="loanEndDate" value="<?= date('Y-m-t') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" id="loanStatus">
                    <option value="all">Semua Status</option>
                    <option value="menunggu">Menunggu</option>
                    <option value="disetujui">Disetujui</option>
                    <option value="dipinjam">Dipinjam</option>
                    <option value="selesai">Selesai</option>
                    <option value="ditolak">Ditolak</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2 align-items-end">
                <button class="btn-primary-custom flex-grow-1" id="filterLoansBtn">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
                <button class="btn-primary-custom btn-sm" onclick="exportPDFPeminjaman()">
                    <i class="fas fa-file-pdf me-1"></i> PDF
                </button>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover" id="loansTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Peminjaman</th>
                    <th>Peminjam</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                    <th>Jumlah Item</th>
                    <th>Nama Alat</th>
                </tr>
            </thead>
            <tbody id="loansTableBody">
                <tr>
                    <td colspan="8" class="text-center py-4">
                        <i class="fas fa-spinner fa-spin me-2"></i> Loading...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<!-- Tab: Laporan Alat -->
<div class="tab-pane fade" id="tools" role="tabpanel">
    <div class="filter-section" data-aos="fade-up">
        <h5><i class="fas fa-filter"></i> Filter Laporan Alat</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Kategori</label>
                <select class="form-select" id="toolCategory">
                    <option value="all">Semua Kategori</option>
                    <?php foreach ($kategori as $kat): ?>
                        <option value="<?= $kat->id_kategori ?>"><?= $kat->nama_kategori ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Kondisi</label>
                <select class="form-select" id="toolCondition">
                    <option value="all">Semua Kondisi</option>
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label">Urutkan Berdasarkan</label>
                <select class="form-select" id="toolSortBy">
                    <option value="nama_alat">Nama Alat</option>
                    <option value="stok">Stok</option>
                    <option value="harga_beli">Harga</option>
                    <option value="nama_kategori">Kategori</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2 align-items-end">
                <button class="btn-primary-custom flex-grow-1" id="filterToolsBtn">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
                <button class="btn-primary-custom btn-sm" onclick="exportPDFAlat()" id="exportToolsPdfBtn">
                    <i class="fas fa-file-pdf me-1"></i> PDF
                </button>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover" id="toolsTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Alat</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Stok</th>
                    <th>Kondisi</th>
                    <th>Harga</th>
                </tr>
            </thead>
            <tbody id="toolsTableBody">
                <tr>
                    <td colspan="7" class="text-center py-4">
                        <i class="fas fa-spinner fa-spin me-2"></i> Loading...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
            <!-- Tab: Laporan Denda -->
<div class="tab-pane fade" id="fines" role="tabpanel">
    <div class="filter-section" data-aos="fade-up">
        <h5><i class="fas fa-filter"></i> Filter Laporan Denda</h5>
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="fineStartDate" value="<?= date('Y-m-01') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Tanggal Akhir</label>
                <input type="date" class="form-control" id="fineEndDate" value="<?= date('Y-m-t') ?>">
            </div>
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select class="form-select" id="fineStatus">
                    <option value="all">Semua Status</option>
                    <option value="lunas">Lunas</option>
                    <option value="sebagian">Sebagian</option>
                    <option value="belum_dibayar">Belum Dibayar</option>
                </select>
            </div>
            <div class="col-md-3 d-flex gap-2 align-items-end">
                <button class="btn-primary-custom flex-grow-1" id="filterFinesBtn">
                    <i class="fas fa-search me-1"></i> Tampilkan
                </button>
                <button class="btn-primary-custom btn-sm" onclick="exportPDFDenda()">
                    <i class="fas fa-file-pdf me-1"></i>PDF
                </button>
            </div>
        </div>
    </div>
    
    <!-- Statistik Denda -->
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card-mini" style="background: var(--white); border-radius: 12px; padding: 15px; border: 1px solid var(--gray-200);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">Total Dibayar</p>
                        <h4 class="mb-0 text-success" id="totalDibayar">Rp 0</h4>
                    </div>
                    <i class="fas fa-check-circle text-success" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-mini" style="background: var(--white); border-radius: 12px; padding: 15px; border: 1px solid var(--gray-200);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">Sisa Denda</p>
                        <h4 class="mb-0 text-warning" id="sisaDenda">Rp 0</h4>
                    </div>
                    <i class="fas fa-clock text-warning" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-mini" style="background: var(--white); border-radius: 12px; padding: 15px; border: 1px solid var(--gray-200);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">Transaksi Lunas</p>
                        <h4 class="mb-0 text-primary" id="transaksiLunas">0</h4>
                    </div>
                    <i class="fas fa-check-double text-primary" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card-mini" style="background: var(--white); border-radius: 12px; padding: 15px; border: 1px solid var(--gray-200);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1" style="font-size: 0.75rem;">Total Transaksi</p>
                        <h4 class="mb-0 text-info" id="totalTransaksi">0</h4>
                    </div>
                    <i class="fas fa-receipt text-info" style="font-size: 2rem;"></i>
                </div>
            </div>
        </div>
    </div>
    
    <div class="table-responsive">
        <table class="table table-hover" id="finesTable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>ID Transaksi</th>
                    <th>Peminjam</th>
                    <th>Kelas</th>
                    <th>Tanggal Pinjam</th>
                    <th>Tanggal Kembali</th>
                    <th>Jumlah Dibayar</th>
                    <th>Sisa Denda</th>
                    <th>Status</th>
                    <th>Metode</th>
                    <th>Tanggal Bayar</th>
                    <th>Dibayar Oleh</th>
                </tr>
            </thead>
            <tbody id="finesTableBody">
                <tr>
                    <td colspan="12" class="text-center py-4">
                        <i class="fas fa-spinner fa-spin me-2"></i> Loading...
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
            <!-- Tab: Statistik -->
            <div class="tab-pane fade" id="statistics" role="tabpanel">
                <div class="filter-section" data-aos="fade-up">
                    <h5><i class="fas fa-filter"></i> Filter Statistik</h5>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label">Tahun</label>
                            <select class="form-select" id="statsYear">
                                <?php foreach ($years as $year): ?>
                                    <option value="<?= $year ?>" <?= $year == $current_year ? 'selected' : '' ?>><?= $year ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label">Periode</label>
                            <select class="form-select" id="statsPeriod">
                                <option value="monthly">Bulanan</option>
                                <option value="quarterly">Triwulan</option>
                                <option value="yearly">Tahunan</option>
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button class="btn-primary-custom w-100" id="filterStatsBtn">
                                <i class="fas fa-search me-1"></i> Tampilkan
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Charts -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="chart-card">
                            <div class="card-header">
                                <h6><i class="fas fa-chart-bar me-2 text-primary"></i> Statistik Peminjaman per Bulan</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="loansChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="chart-card">
                            <div class="card-header">
                                <h6><i class="fas fa-chart-line me-2 text-warning"></i> Statistik Denda per Bulan</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="finesChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="chart-card">
                            <div class="card-header">
                                <h6><i class="fas fa-trophy me-2 text-success"></i> Top 5 Alat Paling Sering Dipinjam</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="topToolsChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="chart-card">
                            <div class="card-header">
                                <h6><i class="fas fa-users me-2 text-info"></i> Top 5 Peminjam Teraktif</h6>
                            </div>
                            <div class="card-body">
                                <canvas id="topBorrowersChart" height="250"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-tools me-1" style="color: var(--primary-color);"></i> <span id="footerTotalTools">-</span> Alat</span>
                <span><i class="fas fa-hand-holding me-1" style="color: var(--warning-color);"></i> <span id="footerTotalLoans">-</span> Peminjaman</span>
                <span><i class="fas fa-clock me-1" style="color: var(--success-color);"></i> <span id="footerActiveLoans">-</span> Aktif</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="lastUpdateTime"><?= date('H:i:s') ?></span></small>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        let loansChart, finesChart, topToolsChart, topBorrowersChart;
        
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
            
            // Load initial data
            loadDashboardStats();
            loadLoansReport();
            loadToolsReport();
            loadCategories();
            loadStatistics();
            
            // Event handlers
            $('#filterLoansBtn').click(function() { loadLoansReport(); });
            $('#filterToolsBtn').click(function() { loadToolsReport(); });
            $('#filterStatsBtn').click(function() { loadStatistics(); });
            
            // ========== PERBAIKAN: Event handlers untuk export PDF ==========
            $('#exportLoansBtn').click(function() { exportPDFPeminjaman(); });
            $('#exportToolsBtn').click(function() { exportPDFAlat(); });
            $('#exportStatsBtn').click(function() { exportStats(); });
            
            $('#refreshBtn').click(function() {
                const btn = $(this);
                btn.css('transform', 'rotate(180deg)');
                setTimeout(() => {
                    location.reload();
                }, 500);
            });
            
            // Auto-dismiss alerts after 5 seconds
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
                $('#lastUpdateTime').text(timeString);
            }
            setInterval(updateTime, 1000);
        
            // Load fines data
            loadFinesReport();
            loadFinesStats();
            
            // Event handlers
            $('#filterFinesBtn').click(function() { 
                loadFinesReport(); 
                loadFinesStats();
            });
            $('#exportFinesBtn').click(function() { exportPDFDenda(); });
        });
                
        function loadDashboardStats() {
            $.ajax({
                url: '<?= base_url("petugas/reports/getDashboardStats") ?>',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#totalTools').text(response.data.total_tools);
                        $('#totalLoans').text(response.data.total_loans);
                        $('#activeLoans').text(response.data.active_loans);
                        $('#totalFines').text('Rp ' + formatNumber(response.data.total_fines));
                        $('#footerTotalTools').text(response.data.total_tools);
                        $('#footerTotalLoans').text(response.data.total_loans);
                        $('#footerActiveLoans').text(response.data.active_loans);
                    }
                }
            });
        }
                
        function loadLoansReport() {
            const start_date = $('#loanStartDate').val();
            const end_date = $('#loanEndDate').val();
            const status = $('#loanStatus').val();
            
            $.ajax({
                url: '<?= base_url("petugas/reports/getLoansReport") ?>',
                method: 'POST',
                dataType: 'json',
                data: JSON.stringify({
                    start_date: start_date,
                    end_date: end_date,
                    status: status
                }),
                contentType: 'application/json',
                success: function(response) {
                    if (response.success) {
                        renderLoansTable(response.data);
                    }
                }
            });
        }
                
        function renderLoansTable(loans) {
            let html = '';
            if (loans.length === 0) {
                html = '<tr><td colspan="8" class="text-center py-4"><i class="fas fa-folder-open me-2"></i>Tidak ada data</td></tr>';
            } else {
                loans.forEach((loan, index) => {
                    let statusClass = '';
                    switch(loan.status) {
                        case 'menunggu': statusClass = 'badge-menunggu'; break;
                        case 'disetujui': statusClass = 'badge-disetujui'; break;
                        case 'dipinjam': statusClass = 'badge-dipinjam'; break;
                        case 'selesai': statusClass = 'badge-selesai'; break;
                        default: statusClass = 'bg-secondary text-white';
                    }
                    
                    html += `<tr>
                                <td>${index + 1}</td>
                                <td><span class="fw-semibold">${loan.id_peminjaman}</span></td>
                                <td>${loan.nama_peminjam || '-'}</td>
                                <td>${loan.tanggal_pinjam}</td>
                                <td>${loan.tanggal_kembali || '-'}</td>
                                <td><span class="status-badge ${statusClass}">${loan.status}</span></td>
                                <td>${loan.total_items}</td>
                                <td>${loan.nama_alat || '-'}</td>
                            </tr>`;
                });
            }
            $('#loansTableBody').html(html);
        }
                
        function loadToolsReport() {
            const kategori = $('#toolCategory').val();
            const kondisi = $('#toolCondition').val();
            const sort_by = $('#toolSortBy').val();
            
            $.ajax({
                url: '<?= base_url("petugas/reports/getToolsReport") ?>',
                method: 'POST',
                dataType: 'json',
                data: JSON.stringify({
                    kategori: kategori,
                    kondisi: kondisi,
                    sort_by: sort_by,
                    sort_order: 'ASC'
                }),
                contentType: 'application/json',
                success: function(response) {
                    if (response.success) {
                        renderToolsTable(response.data);
                    }
                }
            });
        }
                
        function renderToolsTable(tools) {
            let html = '';
            if (tools.length === 0) {
                html = '<tr><td colspan="7" class="text-center py-4"><i class="fas fa-folder-open me-2"></i>Tidak ada data</td></tr>';
            } else {
                tools.forEach((tool, index) => {
                    let kondisiClass = '';
                    switch(tool.kondisi) {
                        case 'Baik': kondisiClass = 'badge-baik'; break;
                        case 'Rusak ringan': kondisiClass = 'badge-rusak-ringan'; break;
                        case 'Rusak berat': kondisiClass = 'badge-rusak-berat'; break;
                        default: kondisiClass = 'bg-secondary text-white';
                    }
                    
                    html += `<tr>
                                <td>${index + 1}</td>
                                <td><span class="fw-semibold">${tool.id_alat}</span></td>
                                <td class="fw-medium">${tool.nama_alat}</td>
                                <td>${tool.nama_kategori || '-'}</td>
                                <td>${tool.stok || 0}</td>
                                <td><span class="status-badge ${kondisiClass}">${tool.kondisi}</span></td>
                                <td>Rp ${formatNumber(tool.harga_beli)}</td>
                            </tr>`;
                });
            }
            $('#toolsTableBody').html(html);
        }
                
        function loadCategories() {
            $.ajax({
                url: '<?= base_url("petugas/tools/getCategories") ?>',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        let options = '<option value="all">Semua Kategori</option>';
                        response.data.forEach(category => {
                            options += `<option value="${category.id_kategori}">${category.nama_kategori}</option>`;
                        });
                        $('#toolCategory').html(options);
                    }
                }
            });
        }
                
        function loadStatistics() {
            const year = $('#statsYear').val();
            
            // Load monthly stats
            $.ajax({
                url: '<?= base_url("petugas/reports/getMonthlyStats") ?>',
                method: 'GET',
                data: { year: year },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateCharts(response.data);
                    }
                }
            });
            
            // Load top borrowers
            $.ajax({
                url: '<?= base_url("petugas/reports/getTopBorrowers") ?>',
                method: 'GET',
                data: { limit: 5 },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateTopBorrowersChart(response.data);
                    }
                }
            });
            
            // Load most borrowed tools
            $.ajax({
                url: '<?= base_url("petugas/reports/getMostBorrowedTools") ?>',
                method: 'GET',
                data: { limit: 5 },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        updateTopToolsChart(response.data);
                    }
                }
            });
        }
                
        function updateCharts(data) {
            const months = Object.keys(data);
            const totals = months.map(month => data[month].total);
            const fines = months.map(month => data[month].fines);
            
            // Loans Chart
            if (loansChart) loansChart.destroy();
            const loansCtx = document.getElementById('loansChart').getContext('2d');
            loansChart = new Chart(loansCtx, {
                type: 'bar',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                        data: totals,
                        backgroundColor: 'rgba(79, 70, 229, 0.7)',
                        borderColor: '#4f46e5',
                        borderWidth: 1,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#e5e7eb' }
                        }
                    }
                }
            });
            
            // Fines Chart
            if (finesChart) finesChart.destroy();
            const finesCtx = document.getElementById('finesChart').getContext('2d');
            finesChart = new Chart(finesCtx, {
                type: 'line',
                data: {
                    labels: months,
                    datasets: [{
                        label: 'Total Denda (Rp)',
                        data: fines,
                        backgroundColor: 'rgba(245, 158, 11, 0.1)',
                        borderColor: '#f59e0b',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            grid: { color: '#e5e7eb' },
                            ticks: {
                                callback: function(value) {
                                    return 'Rp ' + value.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
                                }
                            }
                        }
                    }
                }
            });
        }
                
        function updateTopBorrowersChart(data) {
            const names = data.map(item => item.nama);
            const totals = data.map(item => item.jumlah_peminjaman);
            
            if (topBorrowersChart) topBorrowersChart.destroy();
            const ctx = document.getElementById('topBorrowersChart').getContext('2d');
            topBorrowersChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: names,
                    datasets: [{
                        label: 'Jumlah Peminjaman',
                        data: totals,
                        backgroundColor: 'rgba(59, 130, 246, 0.7)',
                        borderColor: '#3b82f6',
                        borderWidth: 1,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: '#e5e7eb' }
                        }
                    }
                }
            });
        }
                
        function updateTopToolsChart(data) {
            const names = data.map(item => item.nama_alat);
            const totals = data.map(item => item.total_dipinjam);
            
            if (topToolsChart) topToolsChart.destroy();
            const ctx = document.getElementById('topToolsChart').getContext('2d');
            topToolsChart = new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: names,
                    datasets: [{
                        label: 'Jumlah Dipinjam',
                        data: totals,
                        backgroundColor: 'rgba(239, 68, 68, 0.7)',
                        borderColor: '#ef4444',
                        borderWidth: 1,
                        borderRadius: 8
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: true,
                    indexAxis: 'y',
                    plugins: {
                        legend: {
                            position: 'top',
                        }
                    },
                    scales: {
                        x: {
                            beginAtZero: true,
                            grid: { color: '#e5e7eb' }
                        }
                    }
                }
            });
        }
        
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
        }
        
        // ========== PERBAIKAN: Export PDF Peminjaman dengan filter tanggal dan status ==========
        function exportPDFPeminjaman() {
            const start_date = $('#loanStartDate').val();
            const end_date = $('#loanEndDate').val();
            const status = $('#loanStatus').val();
            
            let url = '<?= base_url("petugas/reports/exportPDFPeminjaman") ?>';
            let params = [];
            
            if (start_date) params.push('start_date=' + start_date);
            if (end_date) params.push('end_date=' + end_date);
            if (status && status !== 'all') params.push('status=' + status);
            
            if (params.length > 0) {
                url += '?' + params.join('&');
            }
            
            window.open(url, '_blank');
        }
        
        // ========== PERBAIKAN: Export PDF Alat dengan filter kategori dan kondisi ==========
        function exportPDFAlat() {
            const kategori = $('#toolCategory').val();
            const kondisi = $('#toolCondition').val();
            
            let url = '<?= base_url("petugas/reports/exportPDFAlat") ?>';
            let params = [];
            
            if (kategori && kategori !== 'all') params.push('kategori=' + kategori);
            if (kondisi && kondisi !== 'all') params.push('kondisi=' + encodeURIComponent(kondisi));
            
            if (params.length > 0) {
                url += '?' + params.join('&');
            }
            
            window.open(url, '_blank');
        }
        
        // Load fines report
        function loadFinesReport() {
            const start_date = $('#fineStartDate').val();
            const end_date = $('#fineEndDate').val();
            const status = $('#fineStatus').val();
            
            $.ajax({
                url: '<?= base_url("petugas/reports/getFinesReport") ?>',
                method: 'POST',
                dataType: 'json',
                data: JSON.stringify({
                    start_date: start_date,
                    end_date: end_date,
                    status: status
                }),
                contentType: 'application/json',
                success: function(response) {
                    if (response.success) {
                        renderFinesTable(response.data);
                    }
                }
            });
        }
        
        function renderFinesTable(fines) {
            let html = '';
            if (fines.length === 0) {
                html = '<tr><td colspan="12" class="text-center py-4"><i class="fas fa-folder-open me-2"></i>Tidak ada data</td></tr>';
            } else {
                fines.forEach((fine, index) => {
                    let statusClass = '';
                    switch(fine.status) {
                        case 'lunas': statusClass = 'badge-selesai'; break;
                        case 'sebagian': statusClass = 'badge-menunggu'; break;
                        case 'belum_dibayar': statusClass = 'badge-dipinjam'; break;
                        default: statusClass = 'bg-secondary text-white';
                    }
                    
                    html += `<tr>
                                <td>${index + 1}</td>
                                <td><span class="fw-semibold">${fine.id_pembayaran}</span></td>
                                <td>${fine.nama_peminjam || '-'}</td>
                                <td>${fine.kelas || '-'}</td>
                                <td>${fine.tanggal_pinjam_formatted || '-'}</td>
                                <td>${fine.tanggal_kembali_formatted || '-'}</td>
                                <td class="text-success fw-semibold">Rp ${formatNumber(fine.jumlah_dibayar)}</td>
                                <td class="text-warning">Rp ${formatNumber(fine.sisa_denda)}</td>
                                <td><span class="status-badge ${statusClass}">${fine.status_text}</span></td>
                                <td>${fine.metode_pembayaran_text}</td>
                                <td>${fine.created_at_formatted}</td>
                                <td>${fine.dibayar_oleh || '-'}</td>
                            </tr>`;
                });
            }
            $('#finesTableBody').html(html);
        }
        
        // Load fines statistics
        function loadFinesStats() {
            $.ajax({
                url: '<?= base_url("petugas/reports/getFinesStats") ?>',
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        $('#totalDibayar').text('Rp ' + formatNumber(response.data.total_dibayar));
                        $('#sisaDenda').text('Rp ' + formatNumber(response.data.total_sisa));
                        $('#transaksiLunas').text(response.data.total_lunas);
                        $('#totalTransaksi').text(response.data.total_transaksi);
                    }
                }
            });
        }
        
        // ========== PERBAIKAN: Export PDF Denda dengan filter tanggal dan status ==========
        function exportPDFDenda() {
            const start_date = $('#fineStartDate').val();
            const end_date = $('#fineEndDate').val();
            const status = $('#fineStatus').val();
            
            let url = '<?= base_url("petugas/reports/exportPDFDenda") ?>';
            let params = [];
            
            if (start_date) params.push('start_date=' + start_date);
            if (end_date) params.push('end_date=' + end_date);
            if (status && status !== 'all') params.push('status=' + status);
            
            if (params.length > 0) {
                url += '?' + params.join('&');
            }
            
            window.open(url, '_blank');
        }
    </script>
</body>
</html>