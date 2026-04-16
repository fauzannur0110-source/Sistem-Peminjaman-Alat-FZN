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

    <style>
        /* ========== VARIABLES ========== */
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

        /* ========== MOBILE MENU ========== */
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

        /* ========== SIDEBAR ========== */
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

        /* ========== MAIN CONTENT ========== */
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
            gap: 16px;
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

        .quick-actions {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 32px;
        }

        .stat-card {
            background: white;
            border-radius: 28px;
            padding: 24px 28px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.02), 0 2px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e9f0f3;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .stat-card:hover {
            border-color: #bdd9e4;
            box-shadow: 0 12px 24px -8px rgba(0, 0, 0, 0.08);
            transform: translateY(-2px);
        }
        .stat-left {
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
        .stat-icon-bg {
            width: 54px;
            height: 54px;
            background: #eef7f4;
            border-radius: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #5c6f87;
            font-size: 1.8rem;
        }

        /* damage stats - 3 card rapi tanpa bolong */
        .damage-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 24px;
            margin-bottom: 16px;
        }

        .damage-card {
            background: white;
            border-radius: 24px;
            padding: 20px 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            border: 1px solid #eef3f6;
            display: flex;
            align-items: center;
            gap: 20px;
            transition: all 0.2s;
        }
        .damage-card:hover {
            border-color: #cfdfe6;
            background: #fefefe;
            box-shadow: 0 12px 20px -12px rgba(0, 0, 0, 0.1);
        }
        .damage-icon {
            width: 60px;
            height: 60px;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.9rem;
            flex-shrink: 0;
        }
        .damage-icon.ringan { background: #fff3e0; color: #e68a2e; }
        .damage-icon.berat { background: #ffe8e6; color: #c23d2e; }
        .damage-icon.hilang { background: #edf2f7; color: #5c6f87; }

        .damage-info {
            flex: 1;
        }
        .damage-info h4 {
            font-size: 2rem;
            font-weight: 800;
            margin: 0 0 4px 0;
            line-height: 1.2;
            color: #1e293b;
        }
        .damage-info p {
            margin: 0;
            color: #6a7c8f;
            font-size: 0.9rem;
            font-weight: 500;
            letter-spacing: 0.2px;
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

        /* Filter Form */
        .filter-form {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-select,
        .form-control {
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .form-select:focus,
        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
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
            cursor: pointer;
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
            cursor: pointer;
        }

        .btn-outline-secondary:hover {
            background: var(--gray-50);
            border-color: var(--gray-300);
            color: var(--gray-800);
        }

        /* Table Styles */
        .table-container {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.9rem;
        }

        .data-table thead th {
            background: var(--gray-50);
            color: var(--gray-700);
            font-weight: 600;
            padding: 14px 16px;
            border-bottom: 1px solid var(--gray-200);
            white-space: nowrap;
        }

        .data-table tbody td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
        }

        .data-table tbody tr:hover {
            background: var(--gray-50);
        }

        /* Badges */
        .badge-count {
            background: var(--primary-soft);
            color: var(--primary-color);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .stock-badge,
        .condition-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .stock-high {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .stock-medium {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .stock-low {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .condition-baik {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .condition-rusak-ringan {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .condition-rusak-berat {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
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
            font-size: 0.85rem;
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-view { background: var(--info-color); }

        /* Modal Detail */
        .detail-image {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            border-radius: 12px;
        }

        .detail-info-group {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 16px;
        }

        .detail-info-group h6 {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 12px;
            font-size: 0.9rem;
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: var(--gray-600);
            font-size: 0.85rem;
        }

        .detail-value {
            font-weight: 500;
            color: var(--gray-800);
            font-size: 0.85rem;
        }

        .stock-detail {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 12px;
        }

        .stock-item {
            flex: 1;
            text-align: center;
            padding: 12px;
            border-radius: 10px;
        }

        .stock-item.good { background: var(--success-soft); }
        .stock-item.light-damage { background: var(--warning-soft); }
        .stock-item.heavy-damage { background: var(--danger-soft); }
        .stock-item.lost { background: var(--gray-200); }

        .stock-item .stock-value {
            font-size: 1.5rem;
            font-weight: 700;
        }

        .stock-item .stock-label {
            font-size: 0.75rem;
            color: var(--gray-600);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state h4 {
            color: var(--gray-800);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray-600);
            margin-bottom: 20px;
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
            max-height: 70vh;
            overflow-y: auto;
        }

        .modal-footer {
            border-top: 1px solid var(--gray-200);
            padding: 20px 24px;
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

        /* DataTables Custom */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            margin-bottom: 16px;
        }

        .dataTables_wrapper .dataTables_filter input {
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 8px 16px;
            margin-left: 8px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            padding: 6px 12px;
            border-radius: 8px;
            margin: 0 2px;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: var(--primary-color);
            color: white !important;
            border: none;
        }

        /* Responsive */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
                box-shadow: var(--shadow-md);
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
            .stats-grid, .damage-stats {
                grid-template-columns: repeat(2, 1fr);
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
            .stats-grid, .damage-stats {
                grid-template-columns: 1fr;
            }
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .card-body {
                padding: 16px;
            }
            .stock-detail {
                flex-direction: column;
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
                <a href="<?= base_url('petugas/tools') ?>" class="nav-link active" data-tooltip="Alat Tersedia">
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
                <a href="<?= base_url('petugas/reports') ?>" class="nav-link" data-tooltip="Laporan">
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
            <h1>Monitoring Data Alat</h1>
            <p>Pantau ketersediaan dan kondisi alat di sistem peminjaman</p>
        </div>
        <div class="quick-actions">
            <span class="badge-count" id="toolsCount"><?= count($tools) ?> alat</span>
            <button class="btn-outline-secondary" id="refreshBtn">
                <i class="fas fa-sync-alt"></i> Refresh
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success alert-custom alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i>
            <?= session()->getFlashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="alert alert-danger alert-custom alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i>
            <?= session()->getFlashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Stats Overview (Menggunakan array) -->
    <?php
    $totalAlat = count($tools);
    $totalStok = 0;
    $baikCount = 0;
    $rusakRingan = 0;
    $rusakBerat = 0;
    $hilang = 0;
    $tersedia = 0;

    foreach ($tools as $tool) {
        $totalStok += $tool['stok'] ?? 0;
        if (($tool['kondisi'] ?? '') == 'Baik') $baikCount++;
        if (($tool['stok'] ?? 0) > 0) $tersedia++;
        $rusakRingan += $tool['stok_rusak_ringan'] ?? 0;
        $rusakBerat += $tool['stok_rusak_berat'] ?? 0;
        $hilang += $tool['stok_hilang'] ?? 0;
    }
    ?>

    <!-- Stats Grid: Total Jenis Alat & Total Stok (2 kolom rapi) -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-number"><?= $totalAlat ?></div>
                <div class="stat-label">Total Jenis Alat</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-toolbox"></i>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-info">
                <div class="stat-number"><?= $totalStok?></div>
                <div class="stat-label">Total Stok</div>
            </div>
            <div class="stat-icon">
                <i class="fas fa-cubes"></i>
            </div>
        </div>
    </div>

    <!-- Damage Statistics (3 kondisi: Rusak Ringan, Rusak Berat, Hilang) -->
    <div class="damage-stats">
        <div class="damage-card">
            <div class="damage-icon ringan">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div class="damage-info">
                <h4><?= $rusakRingan ?></h4>
                <p>Rusak Ringan</p>
            </div>
        </div>
        <div class="damage-card">
            <div class="damage-icon berat">
                <i class="fas fa-exclamation-circle"></i>
            </div>
            <div class="damage-info">
                <h4><?= $rusakBerat ?></h4>
                <p>Rusak Berat</p>
            </div>
        </div>
        <div class="damage-card">
            <div class="damage-icon hilang">
                <i class="fas fa-question-circle"></i>
            </div>
            <div class="damage-info">
                <h4><?= $hilang ?></h4>
                <p>Hilang</p>
            </div>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="content-card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-filter"></i> Filter Alat</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="<?= base_url('petugas/tools') ?>" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Cari Alat</label>
                    <input type="text" name="search" class="form-control" placeholder="Nama alat atau kategori..." value="<?= $_GET['search'] ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-select">
                        <option value="all">Semua Kategori</option>
                        <?php foreach ($categories as $category): ?>
                            <option value="<?= $category->id_kategori ?>" <?= ($_GET['kategori'] ?? '') == $category->id_kategori ? 'selected' : '' ?>>
                                <?= $category->nama_kategori ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn-primary-custom w-100"><i class="fas fa-search"></i> Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tools Table (Menggunakan array) -->
    <div class="content-card">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-tools"></i> Daftar Alat</h3>
            <span class="badge-count"><?= count($tools) ?> alat</span>
        </div>
        <div class="card-body">
            <?php if (!empty($tools)): ?>
                <div class="table-container">
                    <table class="data-table" id="toolsTable">
                        <thead>
                            <tr><th>No</th><th>Foto</th><th>Nama Alat</th><th>Kategori</th><th>Stok Baik</th><th>Rusak Ringan</th><th>Rusak Berat</th><th>Hilang</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; foreach ($tools as $tool): ?>
                                <?php
                                $stock = $tool['stok'] ?? 0;
                                $stockClass = $stock >= 10 ? 'stock-high' : ($stock >= 5 ? 'stock-medium' : 'stock-low');
                                $kondisi = $tool['kondisi'] ?? 'Baik';
                                $conditionClass = 'condition-' . str_replace(' ', '-', strtolower($kondisi));
                                ?>
                                <tr>
                                    <td><?= $no++ ?></td>
                                    <td><?php if (!empty($tool['foto_alat']) && file_exists(FCPATH . 'uploads/foto_alat/' . $tool['foto_alat'])): ?>
                                            <img src="<?= base_url('uploads/foto_alat/' . $tool['foto_alat']) ?>" style="width: 40px; height: 40px; object-fit: cover; border-radius: 8px;">
                                        <?php else: ?>
                                            <div style="width: 40px; height: 40px; background: var(--primary-soft); border-radius: 8px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-toolbox" style="color: var(--primary-color);"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= $tool['nama_alat'] ?></strong><br><small class="text-muted">ID: #<?= $tool['id_alat'] ?></small></td>
                                    <td><?= $tool['nama_kategori'] ?? 'Tanpa Kategori' ?></td>
                                    <td><span class="stock-badge <?= $stockClass ?>"><?= $stock ?> Unit</span></td>
                                    <td><?= $tool['stok_rusak_ringan'] ?? 0 ?> Unit</td>
                                    <td><?= $tool['stok_rusak_berat'] ?? 0 ?> Unit</td>
                                    <td><?= $tool['stok_hilang'] ?? 0 ?> Unit</td>
                                    
                                    <td>
                                        <div class="action-buttons">
                                            <button class="action-btn btn-view" onclick='showToolDetail(<?= json_encode($tool, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) ?>)'>
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-tools"></i>
                    <h4>Tidak ada alat ditemukan</h4>
                    <p>Silakan coba dengan filter yang berbeda</p>
                    <a href="<?= base_url('petugas/tools') ?>" class="btn-primary-custom" style="display: inline-block; width: auto;">
                        <i class="fas fa-redo"></i> Reset Filter
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <div class="footer-stats">
            <span><i class="fas fa-tools"></i> <?= $totalAlat ?> Jenis Alat</span>
            <span><i class="fas fa-boxes"></i> <?= $totalStok ?> Total Stok</span>
            <span><i class="fas fa-check-circle"></i> <?= $baikCount ?> Kondisi Baik</span>
        </div>
        <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> - Panel Petugas</small>
    </div>
</div>

<!-- Tool Detail Modal -->
<div class="modal fade" id="toolDetailModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-info-circle"></i> Detail Alat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="toolDetailBody"></div>
            <div class="modal-footer">
                <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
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
let toolsTable;

$(document).ready(function() {
    // Initialize DataTable
    if ($('#toolsTable tbody tr').length) {
        toolsTable = $('#toolsTable').DataTable({
            responsive: true,
            language: {
                url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
            },
            pageLength: 10,
            order: [[0, 'asc']]
        });
    }

    // Sidebar functionality
    const sidebar = $('#sidebar');
    const mainContent = $('#mainContent');
    const toggleBtn = $('#sidebarToggle');
    const mobileToggle = $('#mobileMenuToggle');
    const overlay = $('#sidebarOverlay');
    const collapsed = localStorage.getItem('sidebarCollapsed') === 'true';

    function handleResponsive() {
        if (window.innerWidth < 992) {
            mobileToggle.show();
            toggleBtn.hide();
            sidebar.removeClass('collapsed show');
            mainContent.removeClass('expanded');
            overlay.removeClass('show');
            $('body').css('overflow', 'auto');
        } else {
            mobileToggle.hide();
            overlay.removeClass('show');
            toggleBtn.show();
            if (collapsed) {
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
    $(window).resize(function() { setTimeout(handleResponsive, 150); });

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

    mobileToggle.click(function() {
        if (window.innerWidth < 992) {
            sidebar.toggleClass('show');
            overlay.toggleClass('show');
            mobileToggle.find('i').toggleClass('fa-bars fa-times');
            $('body').css('overflow', sidebar.hasClass('show') ? 'hidden' : 'auto');
        }
    });

    overlay.click(function() {
        sidebar.removeClass('show');
        overlay.removeClass('show');
        mobileToggle.find('i').removeClass('fa-times').addClass('fa-bars');
        $('body').css('overflow', 'auto');
    });

    // Refresh button
    $('#refreshBtn').click(function() {
        $(this).find('i').addClass('fa-spin');
        setTimeout(() => location.reload(), 500);
    });

    // Auto close alerts
    setTimeout(() => { $('.alert').alert('close'); }, 5000);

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
            cancelButtonText: 'Batal'
        }).then(result => {
            if (result.isConfirmed) window.location.href = href;
        });
    });
});

function showToolDetail(tool) {
    const baseUrl = '<?= base_url() ?>';
    const fotoUrl = tool.foto_alat ? `${baseUrl}uploads/foto_alat/${tool.foto_alat}` : null;
    
    const html = `
        <div class="row">
            <div class="col-md-4 text-center mb-3">
                ${fotoUrl ? 
                    `<img src="${fotoUrl}" class="detail-image" onerror="this.src='https://placehold.co/400x300?text=No+Image'">` : 
                    `<div style="height: 180px; background: var(--primary-soft); border-radius: 12px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-toolbox" style="font-size: 4rem; color: var(--primary-color);"></i>
                    </div>`
                }
            </div>
            <div class="col-md-8">
                <div class="detail-info-group">
                    <h6><i class="fas fa-info-circle"></i> Informasi Dasar</h6>
                    <div class="detail-row"><span class="detail-label">Nama Alat</span><span class="detail-value"><strong>${escapeHtml(tool.nama_alat)}</strong></span></div>
                    <div class="detail-row"><span class="detail-label">ID Alat</span><span class="detail-value">#${tool.id_alat}</span></div>
                    <div class="detail-row"><span class="detail-label">Kategori</span><span class="detail-value">${escapeHtml(tool.nama_kategori || 'Tanpa Kategori')}</span></div>
                    <div class="detail-row"><span class="detail-label">Harga Beli</span><span class="detail-value">Rp ${new Intl.NumberFormat('id-ID').format(tool.harga_beli || 0)}</span></div>
                </div>
            </div>
        </div>
        <div class="detail-info-group">
    <h6><i class="fas fa-boxes"></i> Detail Stok & Kerusakan</h6>
    <div class="stock-detail">
        <div class="stock-item good">
            <div class="stock-value">${Number(tool.stok) || 0}</div>
            <div class="stock-label">Stok Baik</div>
        </div>
        <div class="stock-item light-damage">
            <div class="stock-value">${Number(tool.stok_rusak_ringan) || 0}</div>
            <div class="stock-label">Rusak Ringan</div>
        </div>
        <div class="stock-item heavy-damage">
            <div class="stock-value">${Number(tool.stok_rusak_berat) || 0}</div>
            <div class="stock-label">Rusak Berat</div>
        </div>
        <div class="stock-item lost">
            <div class="stock-value">${Number(tool.stok_hilang) || 0}</div>
            <div class="stock-label">Hilang</div>
        </div>
    </div>

    <div class="mt-3 text-center">
        <strong>
            Total Keseluruhan: ${
                (Number(tool.stok) || 0) +
                (Number(tool.stok_rusak_ringan) || 0) +
                (Number(tool.stok_rusak_berat) || 0) +
                (Number(tool.stok_hilang) || 0)
            } Unit
        </strong>
    </div>
</div>
        ${tool.deskripsi ? `
        <div class="detail-info-group">
            <h6><i class="fas fa-align-left"></i> Deskripsi</h6>
            <p class="mb-0">${escapeHtml(tool.deskripsi)}</p>
        </div>
        ` : ''}
    `;
    
    $('#toolDetailBody').html(html);
    new bootstrap.Modal(document.getElementById('toolDetailModal')).show();
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}
</script>
</body>
</html>