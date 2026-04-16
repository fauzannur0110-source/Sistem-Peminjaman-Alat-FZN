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
            --gray-300: #d1d5db;
            --gray-600: #6b7280;
            --gray-700: #4b5563;
            --gray-800: #1f2937;
            --white: #ffffff;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;
            --header-height: 70px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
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
            transition: transform 0.3s ease, width 0.3s ease;
            display: flex;
            flex-direction: column;
            box-shadow: var(--shadow-sm);
        }

        .sidebar.collapsed {
            width: var(--sidebar-collapsed-width);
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
            margin-left: var(--sidebar-collapsed-width);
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

        /* Alert Messages */
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            border-left: 4px solid transparent;
        }

        .alert-success {
            background: var(--success-soft);
            border-left-color: var(--success-color);
            color: var(--success-color);
        }

        .alert-danger {
            background: var(--danger-soft);
            border-left-color: var(--danger-color);
            color: var(--danger-color);
        }

        /* Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
        }

        /* Content Card */
        .content-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: var(--transition);
        }

        .content-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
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

        /* Success Info */
        .success-info {
            background: var(--success-soft);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 24px;
            border: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: var(--shadow-sm);
        }

        .success-icon {
            width: 60px;
            height: 60px;
            background: var(--success-color);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.8rem;
            flex-shrink: 0;
            box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);
        }

        .success-content h4 {
            color: var(--success-color);
            margin-bottom: 5px;
            font-weight: 600;
        }

        .success-content p {
            color: var(--gray-700);
            margin-bottom: 0;
        }

        /* Detail Grid */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            margin-bottom: 24px;
        }

        /* Detail Section */
        .detail-section {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 20px;
            transition: var(--transition);
        }

        .detail-section:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .detail-section-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-section-title i {
            color: var(--primary-color);
        }

        .detail-row {
            display: flex;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px dashed var(--gray-200);
        }

        .detail-row:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .detail-label {
            width: 45%;
            color: var(--gray-600);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .detail-label i {
            width: 18px;
            color: var(--primary-color);
            font-size: 0.9rem;
        }

        .detail-value {
            width: 55%;
            font-weight: 500;
            color: var(--gray-800);
            text-align: right;
        }

        .detail-value a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .detail-value a:hover {
            text-decoration: underline;
        }

        /* Badge Conditions */
        .badge-condition {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            white-space: nowrap;
        }

        .badge-condition.baik {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-condition.rusak_ringan {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .badge-condition.rusak_berat {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .badge-condition.hilang {
            background: var(--gray-200);
            color: var(--gray-700);
        }

        /* Penalty Summary */
        .penalty-summary {
            background: var(--danger-soft);
            border-radius: 12px;
            padding: 16px;
            margin-top: 15px;
        }

        .penalty-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 8px;
            border-bottom: 1px dashed rgba(239, 68, 68, 0.2);
        }

        .penalty-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .penalty-label {
            color: var(--gray-700);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .penalty-label i {
            width: 18px;
            color: var(--danger-color);
        }

        .penalty-value {
            font-weight: 600;
        }

        .penalty-value.text-warning { color: var(--warning-color); }
        .penalty-value.text-danger { color: var(--danger-color); }
        .penalty-value.text-success { color: var(--success-color); }

        .currency {
            font-family: 'Courier New', monospace;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: var(--gray-50);
            border-radius: 12px;
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state h5 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray-500);
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        /* Notes Section */
        .notes-section {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 16px;
            margin-top: 16px;
            border-left: 4px solid var(--primary-color);
        }

        .notes-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
        }

        .notes-content {
            color: var(--gray-700);
            margin-bottom: 0;
            line-height: 1.5;
            font-size: 0.9rem;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            padding: 20px 24px;
            border-top: 1px solid var(--gray-200);
            flex-wrap: wrap;
        }

        /* Button Styles */
        .btn-primary-custom {
            background: var(--primary-soft);
            color: var(--primary-color);
            border: 1px solid transparent;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-primary-custom:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-info-custom {
            background: var(--info-soft);
            color: var(--info-color);
            border: 1px solid transparent;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-info-custom:hover {
            background: var(--info-color);
            color: white;
        }

        .btn-warning-custom {
            background: var(--warning-soft);
            color: var(--warning-color);
            border: 1px solid transparent;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-warning-custom:hover {
            background: var(--warning-color);
            color: white;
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
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-danger-custom:hover {
            background: var(--danger-color);
            color: white;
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

        .btn-outline-info {
            background: transparent;
            color: var(--info-color);
            border: 1px solid var(--info-color);
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-outline-info:hover {
            background: var(--info-color);
            color: white;
        }

        /* Loading Overlay */
        .loading-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            z-index: 9999;
            justify-content: center;
            align-items: center;
            backdrop-filter: blur(3px);
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 3px solid var(--gray-200);
            border-top-color: var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Footer */
        .dashboard-footer {
            margin-top: 30px;
            padding: 16px 20px;
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.9rem;
            box-shadow: var(--shadow-sm);
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .detail-grid {
                grid-template-columns: 1fr;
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
            
            .success-info {
                flex-direction: column;
                text-align: center;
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
                flex-wrap: wrap;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-buttons .btn {
                width: 100%;
                justify-content: center;
            }
            
            .detail-row {
                flex-direction: column;
                gap: 5px;
            }
            
            .detail-label,
            .detail-value {
                width: 100%;
                text-align: left;
            }
        }

        @media (max-width: 576px) {
            .main-content {
                padding: 16px;
            }
            
            .top-bar {
                padding: 16px;
                margin-top: 50px;
            }
            
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .success-info {
                padding: 20px;
            }
            
            .detail-section {
                padding: 16px;
            }
            
            .badge-condition {
                display: inline-block;
                margin-bottom: 5px;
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
                <h1>Detail Pengembalian</h1>
                <p>Informasi lengkap pengembalian alat #<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?></p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('petugas/returns') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> <span class="d-none d-sm-inline">Kembali</span>
                </a>
                <a href="<?= base_url('petugas/returns/print/' . $return->id_pengembalian) ?>" class="btn-info-custom" target="_blank">
                    <i class="fas fa-print"></i> <span class="d-none d-sm-inline">Cetak</span>
                </a>
            </div>
        </div>
        
        <div class="content-grid">
            <!-- Alert Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert-custom alert-success alert-dismissible fade show" role="alert" data-aos="fade-up">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                        <div class="flex-grow-1">
                            <p class="mb-0"><?= session()->getFlashdata('success') ?></p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-custom alert-danger alert-dismissible fade show" role="alert" data-aos="fade-up">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                        <div class="flex-grow-1">
                            <p class="mb-0"><?= session()->getFlashdata('error') ?></p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if ($return): ?>
                <!-- Success Info -->
                <div class="success-info" data-aos="fade-up">
                    <div class="success-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <div class="success-content">
                        <h4>Pengembalian Telah Dikonfirmasi</h4>
                        <p>Pengembalian ini telah dikonfirmasi pada <?= date('d F Y H:i', strtotime($return->created_at ?? $return->tanggal_dikembalikan)) ?></p>
                    </div>
                </div>
                
                <!-- Detail Grid -->
                <div class="detail-grid" data-aos="fade-up">
                    <!-- Informasi Pengembalian -->
                    <div class="detail-section">
                        <h4 class="detail-section-title">
                            <i class="fas fa-undo-alt"></i>
                            Informasi Pengembalian
                        </h4>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-hashtag"></i> ID Pengembalian
                            </span>
                            <span class="detail-value text-primary fw-bold">
                                #<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-calendar-check"></i> Tanggal Dikembalikan
                            </span>
                            <span class="detail-value">
                                <?= date('d F Y', strtotime($return->tanggal_dikembalikan)) ?>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-clock"></i> Hari
                            </span>
                            <span class="detail-value">
                                <?= date('l', strtotime($return->tanggal_dikembalikan)) ?>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-clipboard-check"></i> Kondisi Kembali
                            </span>
                            <span class="detail-value">
                                <?php 
                                $total_baik = 0;
                                $total_rusak_ringan = 0;
                                $total_rusak_berat = 0;
                                $total_hilang = 0;
                                
                                // Hitung total dari detail_pengembalian
                                if (!empty($return->detail_pengembalian)) {
                                    foreach ($return->detail_pengembalian as $detail) {
                                        $total_baik += $detail->kondisi_baik ?? 0;
                                        $total_rusak_ringan += $detail->kondisi_rusak_ringan ?? 0;
                                        $total_rusak_berat += $detail->kondisi_rusak_berat ?? 0;
                                        $total_hilang += $detail->kondisi_hilang ?? 0;
                                    }
                                }
                                
                                // Tampilkan badge berdasarkan kondisi
                                $kondisi_parts = [];
                                if ($total_baik > 0) {
                                    $kondisi_parts[] = '<span class="badge-condition baik me-1"><i class="fas fa-check-circle me-1"></i>Baik: ' . $total_baik . '</span>';
                                }
                                if ($total_rusak_ringan > 0) {
                                    $kondisi_parts[] = '<span class="badge-condition rusak_ringan me-1"><i class="fas fa-exclamation-triangle me-1"></i>Rusak Ringan: ' . $total_rusak_ringan . '</span>';
                                }
                                if ($total_rusak_berat > 0) {
                                    $kondisi_parts[] = '<span class="badge-condition rusak_berat me-1"><i class="fas fa-times-circle me-1"></i>Rusak Berat: ' . $total_rusak_berat . '</span>';
                                }
                                if ($total_hilang > 0) {
                                    $kondisi_parts[] = '<span class="badge-condition hilang me-1"><i class="fas fa-question-circle me-1"></i>Hilang: ' . $total_hilang . '</span>';
                                }
                                
                                if (!empty($kondisi_parts)) {
                                    echo implode(' ', $kondisi_parts);
                                } else {
                                    echo '<span class="badge-condition baik"><i class="fas fa-check me-1"></i>Semua Baik</span>';
                                }
                                ?>
                            </span>
                        </div>
                        
                        <?php if (!empty($return->keterangan)): ?>
                        <div class="notes-section">
                            <div class="notes-label">
                                <i class="fas fa-sticky-note"></i>
                                Keterangan Pengembalian
                            </div>
                            <p class="notes-content"><?= nl2br(htmlspecialchars($return->keterangan)) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <!-- Informasi Peminjaman -->
                    <div class="detail-section">
                        <h4 class="detail-section-title">
                            <i class="fas fa-hand-holding"></i>
                            Informasi Peminjaman
                        </h4>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-hashtag"></i> ID Peminjaman
                            </span>
                            <span class="detail-value">
                                <a href="<?= base_url('petugas/loans/detail/' . $return->id_peminjaman) ?>">
                                    #<?= str_pad($return->id_peminjaman, 4, '0', STR_PAD_LEFT) ?>
                                    <i class="fas fa-external-link-alt ms-1" style="font-size: 0.8rem;"></i>
                                </a>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-calendar-alt"></i> Tanggal Pinjam
                            </span>
                            <span class="detail-value">
                                <?= date('d F Y', strtotime($return->tanggal_pinjam)) ?>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-hourglass-end"></i> Jatuh Tempo
                            </span>
                            <span class="detail-value <?= (strtotime($return->tanggal_dikembalikan) > strtotime($return->jadwal_kembali)) ? 'text-danger fw-bold' : '' ?>">
                                <?= date('d F Y', strtotime($return->jadwal_kembali)) ?>
                                <?php if (strtotime($return->tanggal_dikembalikan) > strtotime($return->jadwal_kembali)): ?>
                                    <span class="badge bg-danger ms-2">Terlambat</span>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-boxes"></i> Total Item
                            </span>
                            <span class="detail-value">
                                <span class="badge bg-primary"><?= $return->total_items ?? 0 ?> Item</span>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-clock"></i> Durasi Peminjaman
                            </span>
                            <span class="detail-value">
                                <?php 
                                $start = new DateTime($return->tanggal_pinjam);
                                $end = new DateTime($return->tanggal_dikembalikan);
                                $diff = $start->diff($end);
                                echo $diff->days . ' Hari';
                                ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Informasi Peminjam -->
                    <div class="detail-section">
                        <h4 class="detail-section-title">
                            <i class="fas fa-user"></i>
                            Informasi Peminjam
                        </h4>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-user-circle"></i> Nama
                            </span>
                            <span class="detail-value fw-bold">
                                <?= $return->nama_peminjam ?>
                            </span>
                        </div>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-id-card"></i> Username
                            </span>
                            <span class="detail-value">
                                <?= $return->username ?? '-' ?>
                            </span>
                        </div>
                        
                        <?php if (isset($return->nisn) && !empty($return->nisn)): ?>
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-id-badge"></i> NISN/NIP
                            </span>
                            <span class="detail-value">
                                <?= $return->nisn ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <?php if (isset($return->kelas) && !empty($return->kelas)): ?>
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-graduation-cap"></i> Kelas
                            </span>
                            <span class="detail-value">
                                <?= $return->kelas ?>
                            </span>
                        </div>
                        <?php endif; ?>
                        
                        <div class="detail-row">
                            <span class="detail-label">
                                <i class="fas fa-id-number"></i> ID User
                            </span>
                            <span class="detail-value">
                                #<?= str_pad($return->id_user, 3, '0', STR_PAD_LEFT) ?>
                            </span>
                        </div>
                    </div>
                    
                    <!-- Informasi Denda -->
                    <div class="detail-section">
                        <h4 class="detail-section-title">
                            <i class="fas fa-money-bill-wave"></i>
                            Informasi Denda
                        </h4>
                        
                        <?php 
                        $total_denda = $return->total_denda ?? 0;
                        $denda_telat = $return->denda_telat ?? 0;
                        
                        // Hitung total denda kerusakan dari detail_pengembalian
                        $denda_kerusakan = 0;
                        if (!empty($return->detail_pengembalian)) {
                            foreach ($return->detail_pengembalian as $detail) {
                                $denda_kerusakan += $detail->denda_kerusakan ?? 0;
                            }
                        }
                        
                        $hasPenalty = $total_denda > 0;
                        ?>
                        
                        <?php if ($hasPenalty): ?>
                        <div class="penalty-summary">
                            <div class="penalty-item">
                                <span class="penalty-label">
                                    <i class="fas fa-exclamation-triangle"></i> Denda Keterlambatan
                                </span>
                                <span class="penalty-value text-warning currency">
                                    Rp <?= number_format($denda_telat, 0, ',', '.') ?>
                                </span>
                            </div>
                            
                            <div class="penalty-item">
                                <span class="penalty-label">
                                    <i class="fas fa-tools"></i> Denda Kerusakan
                                </span>
                                <span class="penalty-value text-danger currency">
                                    Rp <?= number_format($denda_kerusakan, 0, ',', '.') ?>
                                </span>
                            </div>
                            
                            <div class="penalty-item" style="border-bottom: 2px solid var(--gray-400);">
                                <span class="penalty-label fw-bold">
                                    <i class="fas fa-calculator"></i> Total Denda
                                </span>
                                <span class="penalty-value text-danger fw-bold currency" style="font-size: 1.1rem;">
                                    Rp <?= number_format($total_denda, 0, ',', '.') ?>
                                </span>
                            </div>
                            
                            <?php if (isset($return->status_denda)): ?>
                            <div class="penalty-item">
                                <span class="penalty-label">
                                    <i class="fas fa-credit-card"></i> Status Pembayaran
                                </span>
                                <span class="penalty-value">
                                    <?php if ($return->status_denda == 'lunas'): ?>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Lunas
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-white">
                                            <i class="fas fa-clock me-1"></i> Belum Dibayar
                                        </span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if (isset($return->tanggal_pembayaran_denda) && !empty($return->tanggal_pembayaran_denda)): ?>
                            <div class="penalty-item">
                                <span class="penalty-label">
                                    <i class="fas fa-calendar-check"></i> Tanggal Bayar
                                </span>
                                <span class="penalty-value">
                                    <?= date('d F Y', strtotime($return->tanggal_pembayaran_denda)) ?>
                                </span>
                            </div>
                            <?php endif; ?>
                        </div>
                        
                        <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-check-circle text-success"></i>
                            <h5>Tidak Ada Denda</h5>
                            <p>Pengembalian tepat waktu dan dalam kondisi baik</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Action Buttons -->
                <div class="content-card" data-aos="fade-up">
                    <div class="section-header">
                        <h3 class="section-title">
                            <i class="fas fa-cogs"></i>
                            Aksi
                        </h3>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="<?= base_url('petugas/returns') ?>" class="btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                        </a>
                        
                        <a href="<?= base_url('petugas/loans/detail/' . $return->id_peminjaman) ?>" class="btn-outline-info">
                            <i class="fas fa-eye me-2"></i> Lihat Detail Peminjaman
                        </a>
                        
                        <a href="<?= base_url('petugas/returns/print/' . $return->id_pengembalian) ?>" class="btn-info-custom" target="_blank">
                            <i class="fas fa-print me-2"></i> Cetak Bukti Pengembalian
                        </a>
                    </div>
                </div>
                
            <?php else: ?>
                <!-- Return Not Found -->
                <div class="content-card" data-aos="fade-up">
                    <div class="empty-state" style="padding: 60px 20px;">
                        <i class="fas fa-exclamation-triangle text-warning" style="font-size: 4rem;"></i>
                        <h4 style="font-size: 1.2rem; margin-top: 20px;">Pengembalian Tidak Ditemukan</h4>
                        <p style="margin-bottom: 20px;">Data pengembalian yang Anda cari tidak ditemukan atau telah dihapus.</p>
                        <a href="<?= base_url('petugas/returns') ?>" class="btn-info-custom">
                            <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                        </a>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Footer -->
            <div class="dashboard-footer">
                <p class="mb-0">
                    <i class="fas fa-undo-alt me-2 text-info"></i>
                    <strong>Sistem Peminjaman Alat</strong> &copy; <?= date('Y') ?>
                    <span class="mx-2">|</span>
                    <span class="text-muted">
                        ID Pengembalian: #<?= str_pad($return->id_pengembalian ?? '0', 4, '0', STR_PAD_LEFT) ?>
                    </span>
                    <span class="mx-2">|</span>
                    <span class="text-muted">
                        Diproses pada: <?= date('d F Y H:i', strtotime(($return->created_at ?? $return->tanggal_dikembalikan) ?? date('Y-m-d H:i:s'))) ?>
                    </span>
                </p>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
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
            
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Add hover effect to cards
            $('.detail-section, .content-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-2px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
        });

        // Show loading overlay
        function showLoading() {
            $('#loadingOverlay').fadeIn();
        }

        // Hide loading overlay
        function hideLoading() {
            $('#loadingOverlay').fadeOut();
        }

        // Confirmation function
        function confirmAction(action) {
            let title, text, icon, confirmButtonText;
            
            switch(action) {
                case 'pay':
                    title = 'Konfirmasi Pembayaran Denda';
                    text = 'Apakah Anda yakin ingin menandai denda ini sebagai lunas?';
                    icon = 'question';
                    confirmButtonText = 'Ya, Tandai Lunas';
                    break;
                default:
                    return confirm('Apakah Anda yakin?');
            }
            
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: '#f59e0b',
                cancelButtonColor: '#6b7280',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading();
                    window.location.href = event.currentTarget.href;
                }
            });
            
            return false;
        }

        // Handle page unload
        window.addEventListener('beforeunload', function() {
            $('#loadingOverlay').fadeOut();
        });
    </script>
</body>
</html>