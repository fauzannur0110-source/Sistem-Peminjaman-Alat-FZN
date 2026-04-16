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

/* Warna ikon untuk setiap kartu */
.stat-icon.waiting { background: var(--warning-soft); color: var(--warning-color); }
.stat-icon.borrowed { background: var(--success-soft); color: var(--success-color); }
.stat-icon.late { background: var(--danger-soft); color: var(--danger-color); }
.stat-icon.today { background: var(--info-soft); color: var(--info-color); }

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

        /* Filter Section */
        .filter-section {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 20px 24px;
            margin-bottom: 24px;
        }

        .form-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 6px;
        }

        .form-control, .form-select {
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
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

        .badge-ditolak {
            background: var(--gray-200);
            color: var(--gray-600);
        }

        .badge-overdue {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        /* Status Tabs */
        .status-tabs {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-200);
        }

        .status-tab {
            padding: 8px 16px;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-700);
            font-size: 0.9rem;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .status-tab:hover {
            border-color: var(--primary-color);
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .status-tab.active {
            border-color: var(--primary-color);
            background: var(--primary-color);
            color: white;
        }

        .status-tab-count {
            background: rgba(255, 255, 255, 0.2);
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
            margin-left: 4px;
        }

        .status-tab:not(.active) .status-tab-count {
            background: var(--gray-200);
            color: var(--gray-700);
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
            background: var(--info-soft);
            color: var(--info-color);
        }

        .btn-detail:hover {
            background: var(--info-color);
            color: white;
        }

        .btn-cancel {
            background: var(--gray-100);
            color: var(--gray-700);
        }

        .btn-cancel:hover {
            background: var(--gray-200);
            color: var(--gray-800);
        }

        .btn-print {
            background: var(--gray-100);
            color: var(--gray-700);
        }

        .btn-print:hover {
            background: var(--gray-200);
            color: var(--gray-800);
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

        /* Summary Section */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            text-align: center;
        }

        .summary-item {
            padding: 16px;
            border-right: 1px solid var(--gray-200);
        }

        .summary-item:last-child {
            border-right: none;
        }

        .summary-item h5 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .summary-item p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 4px;
        }

        /* Alert Messages */
        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 24px;
        }

        .alert-success {
            background: var(--success-soft);
            color: var(--success-color);
            border-left: 3px solid var(--success-color);
        }

        .alert-danger {
            background: var(--danger-soft);
            color: var(--danger-color);
            border-left: 3px solid var(--danger-color);
        }

        /* Loading Overlay */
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

        .spinner {
            width: 50px;
            height: 50px;
            border: 3px solid var(--gray-200);
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
            
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            
            .summary-item {
                border-right: none;
                border-bottom: 1px solid var(--gray-200);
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
            
            .status-tabs {
                flex-direction: column;
            }
            
            .status-tab {
                width: 100%;
                justify-content: center;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-btn {
                width: 100%;
                justify-content: center;
            }
            
            .summary-grid {
                grid-template-columns: 1fr;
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

        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
                <a href="<?= base_url('petugas/loans') ?>" class="nav-link active" data-tooltip="Peminjaman">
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
        <div class="top-bar fade-in">
            <div class="page-title">
                <h1>Konfirmasi Peminjaman</h1>
                <p>Kelola konfirmasi peminjaman dan pengembalian alat</p>
            </div>
            <div class="quick-actions">
                <a href="<?= base_url('petugas/tools') ?>" class="btn-primary-custom">
                    <i class="fas fa-tools me-2"></i> Lihat Alat Tersedia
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
        <?php 
        $menunggu_count = 0;
        $disetujui_count = 0;
        $dipinjam_count = 0;
        $selesai_count = 0;
        $ditolak_count = 0;
        $terlambat_count = 0;
        $today = new DateTime();
        
        if (!empty($loans)) {
            foreach ($loans as $loan) {
                if (isset($loan->status)) {
                    if ($loan->status == 'menunggu') $menunggu_count++;
                    elseif ($loan->status == 'disetujui') $disetujui_count++;
                    elseif ($loan->status == 'dipinjam') {
                        $dipinjam_count++;
                        if (isset($loan->tanggal_kembali)) {
                            $return_date = new DateTime($loan->tanggal_kembali);
                            if ($today > $return_date) $terlambat_count++;
                        }
                    }
                    elseif ($loan->status == 'selesai') $selesai_count++;
                    elseif ($loan->status == 'ditolak') $ditolak_count++;
                }
            }
        }
        ?>
        
        <!-- Stats Overview -->
<div class="stats-grid">
    <div class="stat-card" data-aos="fade-up">
        <div class="stat-header">
            <div class="stat-icon waiting">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-number"><?= $menunggu_count ?></div>
        <div class="stat-label">Menunggu Konfirmasi</div>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-header">
            <div class="stat-icon borrowed">
                <i class="fas fa-hand-holding"></i>
            </div>
        </div>
        <div class="stat-number"><?= $dipinjam_count ?></div>
        <div class="stat-label">Sedang Dipinjam</div>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-header">
            <div class="stat-icon late">
                <i class="fas fa-calendar-times"></i>
            </div>
        </div>
        <div class="stat-number"><?= $terlambat_count ?></div>
        <div class="stat-label">Terlambat Kembali</div>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-header">
            <div class="stat-icon today">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-number"><?= $selesai_count ?></div>
        <div class="stat-label">Selesai</div>
    </div>
</div>
        
        <!-- Filter Section -->
        <div class="filter-section">
            <h5 style="font-size: 1rem; font-weight: 600; color: var(--gray-800); margin-bottom: 16px; display: flex; align-items: center; gap: 8px;">
                <i class="fas fa-filter" style="color: var(--primary-color);"></i>
                Filter Peminjaman
            </h5>
            
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Tanggal Dari</label>
                    <input type="date" class="form-control" name="date_from" id="dateFrom" value="<?= $date_from ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Sampai</label>
                    <input type="date" class="form-control" name="date_to" id="dateTo" value="<?= $date_to ?? '' ?>">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Status</label>
                    <select class="form-select" name="status" id="statusFilter">
                        <option value="">Semua Status</option>
                        <option value="menunggu" <?= ($selected_status ?? '') == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                        <option value="disetujui" <?= ($selected_status ?? '') == 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                        <option value="dipinjam" <?= ($selected_status ?? '') == 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                        <option value="selesai" <?= ($selected_status ?? '') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                        <option value="ditolak" <?= ($selected_status ?? '') == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="button" class="btn-primary-custom flex-grow-1" id="applyFilter">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                        <a href="<?= base_url('petugas/loans') ?>" class="btn-outline-secondary">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Status Tabs -->
        <div class="content-card">
            <div class="status-tabs">
                <button class="status-tab" data-status="all">
                    <i class="fas fa-list"></i>
                    Semua
                    <span class="status-tab-count"><?= count($loans ?? []) ?></span>
                </button>
                <button class="status-tab" data-status="menunggu">
                    <i class="fas fa-clock"></i>
                    Menunggu
                    <span class="status-tab-count"><?= $menunggu_count ?></span>
                </button>
                <button class="status-tab" data-status="disetujui">
                    <i class="fas fa-check-circle"></i>
                    Disetujui
                    <span class="status-tab-count"><?= $disetujui_count ?></span>
                </button>
                <button class="status-tab" data-status="dipinjam">
                    <i class="fas fa-hand-holding"></i>
                    Dipinjam
                    <span class="status-tab-count"><?= $dipinjam_count ?></span>
                </button>
                <button class="status-tab" data-status="ditolak">
                    <i class="fas fa-times-circle"></i>
                    Ditolak
                    <span class="status-tab-count"><?= $ditolak_count ?></span>
                </button>
                <button class="status-tab" data-status="selesai">
                    <i class="fas fa-check-double"></i>
                    Selesai
                    <span class="status-tab-count"><?= $selesai_count ?></span>
                </button>
            </div>
        </div>
        
        <!-- Data Table -->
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
                                <th>Tanggal Pinjam</th>
                                <th>Tanggal Kembali</th>
                                <th>Durasi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($loans ?? [] as $loan): 
                                $date1 = isset($loan->tanggal_pinjam) ? new DateTime($loan->tanggal_pinjam) : null;
                                $date2 = isset($loan->tanggal_kembali) ? new DateTime($loan->tanggal_kembali) : null;
                                $durasi = ($date1 && $date2) ? $date1->diff($date2)->days : '-';
                                
                                $is_overdue = false;
                                if (isset($loan->status) && $loan->status == 'dipinjam' && isset($loan->tanggal_kembali)) {
                                    $return_date = new DateTime($loan->tanggal_kembali);
                                    $is_overdue = $today > $return_date;
                                }
                                
                                $status = $is_overdue ? 'terlambat' : ($loan->status ?? 'unknown');
                                $statusText = $is_overdue ? 'Terlambat' : (isset($loan->status) ? ucfirst($loan->status) : 'Unknown');
                                $statusClass = $is_overdue ? 'overdue' : ($loan->status ?? 'secondary');
                            ?>
                            <tr data-status="<?= $status ?>">
                                <td>#<?= str_pad($loan->id_peminjaman ?? 0, 4, '0', STR_PAD_LEFT) ?></td>
                                <td>
                                    <strong><?= htmlspecialchars($loan->nama_peminjam ?? '-') ?></strong>
                                    <small class="d-block text-muted"><?= htmlspecialchars($loan->email ?? '-') ?></small>
                                </td>
                                <td><?= htmlspecialchars($loan->nama_alat ?? '-') ?></td>
                                <td><?= isset($loan->tanggal_pinjam) ? date('d/m/Y', strtotime($loan->tanggal_pinjam)) : '-' ?></td>
                                <td>
                                    <?= isset($loan->tanggal_kembali) ? date('d/m/Y', strtotime($loan->tanggal_kembali)) : '-' ?>
                                    <?php if ($is_overdue): ?>
                                        <span class="badge" style="background: var(--danger-soft); color: var(--danger-color); margin-left: 5px;">Telat</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= $durasi ?> hari</td>
                                <td>
                                    <span class="status-badge badge-<?= $statusClass ?>">
                                        <i class="fas fa-circle"></i>
                                        <?= $statusText ?>
                                    </span>
                                    <?php if (!empty($loan->keterangan) && $loan->status == 'ditolak'): ?>
                                        <small class="d-block text-muted mt-1" title="<?= htmlspecialchars($loan->keterangan) ?>">
                                            <i class="fas fa-info-circle"></i> Ada catatan
                                        </small>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <?php if (isset($loan->status)): ?>
                                            <?php if ($loan->status == 'menunggu'): ?>
                                                <a href="<?= base_url('petugas/loans/confirm/' . $loan->id_peminjaman) ?>" class="action-btn btn-approve" title="Setujui">
                                                    <i class="fas fa-check"></i>
                                                </a>
                                                <a href="<?= base_url('petugas/loans/reject/' . $loan->id_peminjaman) ?>" class="action-btn btn-reject" title="Tolak" onclick="return confirm('Tolak peminjaman ini?')">
                                                    <i class="fas fa-times"></i>
                                                </a>
                                            <?php elseif ($loan->status == 'disetujui'): ?>
                                                <a href="<?= base_url('petugas/loans/process/' . $loan->id_peminjaman) ?>" class="action-btn btn-process" title="Proses Pinjam" onclick="return confirm('Proses peminjaman alat ini?')">
                                                    <i class="fas fa-hand-holding"></i>
                                                </a>
                                                <a href="<?= base_url('petugas/loans/reject/' . $loan->id_peminjaman) ?>" class="action-btn btn-cancel" title="Batalkan" onclick="return confirm('Batalkan peminjaman ini?')">
                                                    <i class="fas fa-ban"></i>
                                                </a>
                                            <?php elseif ($loan->status == 'selesai'): ?>
                                                <a href="<?= base_url('petugas/returns/print/' . $loan->id_peminjaman) ?>" class="action-btn btn-print" title="Cetak" target="_blank">
                                                    <i class="fas fa-print"></i>
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>
                                        <a href="<?= base_url('petugas/loans/detail/' . ($loan->id_peminjaman ?? 0)) ?>" class="action-btn btn-detail" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- Summary -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-pie"></i>
                    Ringkasan Status Peminjaman
                </h3>
            </div>
            <div class="card-body">
                <div class="summary-grid">
                    <div class="summary-item">
                        <h5 style="color: var(--warning-color);"><?= $menunggu_count ?></h5>
                        <p>Menunggu</p>
                        <small>Perlu konfirmasi</small>
                    </div>
                    <div class="summary-item">
                        <h5 style="color: var(--info-color);"><?= $disetujui_count ?></h5>
                        <p>Disetujui</p>
                        <small>Siap dipinjam</small>
                    </div>
                    <div class="summary-item">
                        <h5 style="color: var(--success-color);"><?= $dipinjam_count ?></h5>
                        <p>Dipinjam</p>
                        <small>Sedang berjalan</small>
                    </div>
                    <div class="summary-item">
                        <h5 style="color: var(--danger-color);"><?= $selesai_count ?></h5>
                        <p>Selesai</p>
                        <small>Riwayat selesai</small>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-clock me-1" style="color: var(--warning-color);"></i> <?= $menunggu_count ?> Menunggu</span>
                <span><i class="fas fa-check-circle me-1" style="color: var(--info-color);"></i> <?= $disetujui_count ?> Disetujui</span>
                <span><i class="fas fa-hand-holding me-1" style="color: var(--success-color);"></i> <?= $dipinjam_count ?> Dipinjam</span>
                <span><i class="fas fa-check-double me-1" style="color: var(--danger-color);"></i> <?= $selesai_count ?> Selesai</span>
                <span><i class="fas fa-exclamation-triangle me-1" style="color: var(--danger-color);"></i> <?= $terlambat_count ?> Terlambat</span>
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
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        let dataTable;
        
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                once: true,
                offset: 100
            });
            
            // Initialize DataTable
            dataTable = $('#loansTable').DataTable({
                responsive: true,
                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/id.json'
                },
                order: [[3, 'desc']],
                pageLength: 10,
                lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "Semua"]],
                dom: '<"row"<"col-sm-12 col-md-6"l><"col-sm-12 col-md-6"f>>rtip',
                columnDefs: [
                    { orderable: false, targets: [7] }
                ]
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
            
            $(window).resize(function() {
                handleResponsive();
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
            
            // Status tab switching
            $('.status-tab').click(function() {
                const status = $(this).data('status');
                
                $('.status-tab').removeClass('active');
                $(this).addClass('active');
                
                if (status === 'all') {
                    dataTable.columns().search('').draw();
                } else {
                    dataTable.column(6).search(status).draw();
                }
            });
            
            // Filter button
            $('#applyFilter').click(function() {
                const dateFrom = $('#dateFrom').val();
                const dateTo = $('#dateTo').val();
                const status = $('#statusFilter').val();
                
                let url = '<?= base_url("petugas/loans") ?>?';
                
                if (dateFrom) url += `date_from=${dateFrom}&`;
                if (dateTo) url += `date_to=${dateTo}&`;
                if (status) url += `status=${status}&`;
                
                url = url.replace(/[&?]$/, '');
                
                if (url.endsWith('?')) {
                    url = url.slice(0, -1);
                }
                
                window.location.href = url;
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
        
        // Export to Excel
        function exportToExcel() {
            const exportData = [];
            const headers = ['ID', 'Peminjam', 'Email', 'Alat', 'Tanggal Pinjam', 'Tanggal Kembali', 'Durasi (hari)', 'Status'];
            exportData.push(headers);
            
            dataTable.rows({filter: 'applied'}).every(function() {
                const row = this.data();
                exportData.push([
                    row[0].replace('#', ''),
                    row[1].replace(/<[^>]*>/g, '').split('\n')[0],
                    row[1].match(/<small[^>]*>([^<]*)<\/small>/)?.[1] || '-',
                    row[2],
                    row[3],
                    row[4].replace(/<[^>]*>/g, ''),
                    row[5],
                    row[6].replace(/<[^>]*>/g, '').split('\n')[0]
                ]);
            });
            
            const ws = XLSX.utils.aoa_to_sheet(exportData);
            const wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, 'Data Peminjaman');
            XLSX.writeFile(wb, `peminjaman_${moment().format('YYYY-MM-DD_HH-mm-ss')}.xlsx`);
        }
        
        // Print table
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
                        <p>Tanggal: ${new Date().toLocaleDateString('id-ID')} ${new Date().toLocaleTimeString('id-ID')}</p>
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
    </script>
</body>
</html>