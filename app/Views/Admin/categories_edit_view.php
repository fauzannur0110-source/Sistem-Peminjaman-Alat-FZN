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
    
    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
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

        /* Form Card */
        .form-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            max-width: 800px;
            margin: 0 auto;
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

        /* Category Info Card */
        .category-info-card {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .category-info-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-color);
            flex-shrink: 0;
        }

        .category-info-content {
            flex: 1;
        }

        .category-info-content h4 {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 8px;
        }

        .category-details {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .detail-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .detail-label {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        .detail-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        /* Form Styling */
        .form-section {
            margin-bottom: 30px;
            padding-bottom: 30px;
            border-bottom: 1px solid var(--gray-200);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .form-section-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section-title i {
            color: var(--primary-color);
            font-size: 1rem;
            width: 32px;
            height: 32px;
            background: var(--primary-soft);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .form-label .required {
            color: var(--danger-color);
            font-size: 1rem;
        }

        .input-group {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .input-group:focus-within {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .input-group-text {
            background-color: var(--gray-50);
            border: none;
            color: var(--gray-600);
            padding: 0 16px;
        }

        .form-control {
            border: none;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: var(--transition);
            height: 48px;
        }

        .form-control:focus {
            box-shadow: none;
        }

        .form-control.is-invalid {
            border: none;
        }

        .is-invalid .input-group {
            border-color: var(--danger-color) !important;
            box-shadow: 0 0 0 3px var(--danger-soft) !important;
        }

        .invalid-feedback {
            font-size: 0.8rem;
            margin-top: 6px;
            padding-left: 5px;
            display: block;
            color: var(--danger-color);
        }

        /* Warning Message */
        .warning-message {
            background: var(--warning-soft);
            border-radius: 10px;
            padding: 16px 20px;
            margin-bottom: 24px;
            border-left: 3px solid var(--warning-color);
        }

        .warning-content {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .warning-icon {
            color: var(--warning-color);
            font-size: 1.1rem;
        }

        .warning-text h6 {
            font-weight: 600;
            color: var(--warning-color);
            margin-bottom: 4px;
            font-size: 0.95rem;
        }

        .warning-text p {
            margin-bottom: 0;
            font-size: 0.9rem;
            color: var(--gray-700);
        }

        /* Info Box */
        .info-box {
            background: var(--gray-50);
            border-radius: 10px;
            padding: 16px 20px;
            border: 1px solid var(--gray-200);
            margin-top: 20px;
        }

        .info-box-content {
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .info-box-icon {
            color: var(--primary-color);
            font-size: 1.1rem;
        }

        .info-box-text p {
            margin-bottom: 0;
            font-size: 0.9rem;
            color: var(--gray-600);
        }

        .info-box-text strong {
            color: var(--gray-800);
        }

        /* Examples Grid */
        .examples-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
            gap: 10px;
            margin-top: 15px;
        }

        .example-card {
            background: var(--white);
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 12px;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .example-card:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            background: var(--primary-soft);
        }

        .example-card i {
            font-size: 1.3rem;
            color: var(--primary-color);
            margin-bottom: 6px;
            display: block;
        }

        .example-card span {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray-700);
        }

        .example-card:hover span {
            color: var(--primary-color);
        }

        .tooltip-text {
            position: absolute;
            bottom: 100%;
            left: 50%;
            transform: translateX(-50%);
            background: var(--gray-800);
            color: white;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            margin-bottom: 8px;
            z-index: 10;
            pointer-events: none;
        }

        .tooltip-text::after {
            content: '';
            position: absolute;
            top: 100%;
            left: 50%;
            transform: translateX(-50%);
            border-width: 4px;
            border-style: solid;
            border-color: var(--gray-800) transparent transparent transparent;
        }

        .example-card:hover .tooltip-text {
            opacity: 1;
            visibility: visible;
        }

        /* Buttons */
        .btn-primary-custom {
            background: var(--primary-color);
            border: none;
            color: white;
            padding: 12px 24px;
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
            padding: 12px 24px;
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

        .btn-outline-warning {
            border: 1px solid var(--warning-color);
            background: var(--white);
            color: var(--warning-color);
            padding: 12px 24px;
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

        .btn-outline-warning:hover {
            background: var(--warning-soft);
            border-color: var(--warning-color);
            color: var(--warning-color);
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 24px;
            margin-top: 24px;
            border-top: 1px solid var(--gray-200);
            flex-wrap: wrap;
            gap: 16px;
        }

        .btn-group-left {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Alert */
        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 24px;
        }

        .alert-danger {
            background: var(--danger-soft);
            color: var(--danger-color);
            border-left: 3px solid var(--danger-color);
        }

        .alert-success {
            background: var(--success-soft);
            color: var(--success-color);
            border-left: 3px solid var(--success-color);
        }

        .alert-warning {
            background: var(--warning-soft);
            color: var(--warning-color);
            border-left: 3px solid var(--warning-color);
        }

        .alert-info {
            background: var(--primary-soft);
            color: var(--primary-color);
            border-left: 3px solid var(--primary-color);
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
            
            .form-card {
                max-width: 100%;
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
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px;
            }
            
            .card-body {
                padding: 16px;
            }
            
            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .btn-group-left {
                justify-content: center;
            }
            
            .btn-primary-custom,
            .btn-outline-secondary,
            .btn-outline-warning {
                width: 100%;
                justify-content: center;
            }
            
            .category-info-card {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .category-details {
                grid-template-columns: 1fr 1fr;
            }
            
            .examples-grid {
                grid-template-columns: repeat(auto-fill, minmax(100px, 1fr));
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .form-section {
                margin-bottom: 20px;
                padding-bottom: 20px;
            }
            
            .category-details {
                grid-template-columns: 1fr;
            }
            
            .examples-grid {
                grid-template-columns: repeat(2, 1fr);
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
                <h1>Edit Kategori</h1>
                <p>Ubah data kategori alat</p>
            </div>
            
            <a href="<?= base_url('admin/tools') ?>#categories" class="btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <!-- Form Card -->
        <div class="form-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i>
                    Form Edit Kategori
                </h3>
            </div>
            
            <div class="card-body">
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-exclamation-circle me-3 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1">Perhatian!</h6>
                                <p class="mb-0 small">Terdapat kesalahan dalam pengisian form. Silakan periksa kembali data yang Anda masukkan.</p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-warning alert-custom alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-exclamation-triangle me-3 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1">Peringatan!</h6>
                                <p class="mb-0 small"><?= session()->getFlashdata('error') ?></p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- Category Info Card -->
                <div class="category-info-card">
                    <div class="category-info-icon">
                        <i class="fas fa-tag"></i>
                    </div>
                    <div class="category-info-content">
                        <h4>Kategori #<?= $category['id_kategori'] ?></h4>
                        <div class="category-details">
                            <div class="detail-item">
                                <span class="detail-label">Nama Kategori</span>
                                <span class="detail-value"><?= $category['nama_kategori'] ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">ID Kategori</span>
                                <span class="detail-value">#<?= $category['id_kategori'] ?></span>
                            </div>
                            <div class="detail-item">
                                <span class="detail-label">Status</span>
                                <span class="detail-value" style="color: var(--success-color);">Aktif</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Warning Message -->
                <?php if (isset($alat_count) && $alat_count > 0): ?>
                <div class="warning-message">
                    <div class="warning-content">
                        <div class="warning-icon">
                            <i class="fas fa-exclamation-triangle"></i>
                        </div>
                        <div class="warning-text">
                            <h6>Perhatian!</h6>
                            <p>
                                Kategori ini digunakan oleh <strong><?= $alat_count ?> alat</strong>. 
                                Perubahan nama akan berdampak pada semua alat dalam kategori ini.
                            </p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <form action="<?= base_url('admin/categories/update/' . $category['id_kategori']) ?>" method="post" id="categoryForm">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">
                    
                    <!-- Edit Informasi Kategori -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-edit"></i>
                            Edit Informasi Kategori
                        </div>
                        
                        <div class="mb-4">
                            <label for="nama_kategori" class="form-label">
                                Nama Kategori Baru
                                <span class="required">*</span>
                            </label>
                            <div class="<?= (session()->getFlashdata('errors.nama_kategori')) ? 'is-invalid' : '' ?>">
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-tag"></i>
                                    </span>
                                    <input type="text" 
                                           class="form-control" 
                                           id="nama_kategori" 
                                           name="nama_kategori" 
                                           value="<?= old('nama_kategori', $category['nama_kategori']) ?>"
                                           placeholder="Contoh: Perkakas, Elektronik, Olahraga"
                                           required
                                           autofocus>
                                </div>
                                <?php if (session()->getFlashdata('errors.nama_kategori')): ?>
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?= session()->getFlashdata('errors.nama_kategori') ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="form-text mt-2 small">
                                <i class="fas fa-info-circle text-primary me-1"></i>
                                Nama kategori harus unik dan tidak boleh sama dengan kategori lain.
                            </div>
                        </div>
                        
                        <!-- Info Box -->
                        <div class="info-box">
                            <div class="info-box-content">
                                <div class="info-box-icon">
                                    <i class="fas fa-lightbulb"></i>
                                </div>
                                <div class="info-box-text">
                                    <p>
                                        <strong>Tips:</strong> Gunakan nama yang deskriptif dan mudah dikenali. 
                                        Perubahan nama akan tercermin pada semua alat yang menggunakan kategori ini.
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <div class="btn-group-left">
                            <button type="button" class="btn-outline-secondary" onclick="resetForm()">
                                <i class="fas fa-redo me-2"></i> Reset
                            </button>
                            <?php if (isset($alat_count) && $alat_count > 0): ?>
                            <button type="button" class="btn-outline-warning" onclick="showPreviewChanges()">
                                <i class="fas fa-eye me-2"></i> Preview
                            </button>
                            <?php endif; ?>
                        </div>
                        <button type="submit" class="btn-primary-custom">
                            <i class="fas fa-save me-2"></i> Update Kategori
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?></small>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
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
            
            // Real-time validation
            $('#nama_kategori').on('input', function() {
                const categoryName = $(this).val().trim();
                const parentDiv = $(this).closest('.input-group').parent();
                const originalName = "<?= addslashes($category['nama_kategori']) ?>";
                
                if (categoryName.length > 0) {
                    if (categoryName.length < 3 || categoryName.length > 100) {
                        parentDiv.addClass('is-invalid');
                        parentDiv.removeClass('is-valid');
                    } else if (categoryName === originalName) {
                        parentDiv.removeClass('is-invalid');
                        parentDiv.addClass('is-valid');
                        // Add warning indicator if same as original
                        if (!parentDiv.find('.warning-feedback').length) {
                            parentDiv.append(`
                                <div class="text-warning mt-1 small warning-feedback">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Nama sama dengan yang lama
                                </div>
                            `);
                        }
                    } else {
                        parentDiv.removeClass('is-invalid');
                        parentDiv.addClass('is-valid');
                        parentDiv.find('.warning-feedback').remove();
                    }
                } else {
                    parentDiv.removeClass('is-invalid is-valid');
                    parentDiv.find('.warning-feedback').remove();
                }
            });
            
            // Form validation
            $('#categoryForm').submit(function(e) {
                const categoryName = $('#nama_kategori').val().trim();
                const originalName = "<?= addslashes($category['nama_kategori']) ?>";
                let hasError = false;
                
                if (categoryName.length < 3 || categoryName.length > 100) {
                    $('#nama_kategori').closest('.input-group').parent().addClass('is-invalid');
                    hasError = true;
                }
                
                if (categoryName === originalName) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'info',
                        title: 'Tidak Ada Perubahan',
                        text: 'Nama kategori sama dengan yang lama.',
                        confirmButtonColor: '#4f46e5'
                    });
                    return false;
                }
                
                if (hasError) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Perhatian!',
                        text: 'Nama kategori harus antara 3-100 karakter!',
                        confirmButtonColor: '#4f46e5'
                    });
                    return false;
                }
            });
            
            // Clear validation on focus
            $('#nama_kategori').on('focus', function() {
                $(this).closest('.input-group').parent().removeClass('is-invalid');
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
        });
        
        // Fill example category
        function fillExample(categoryName) {
            $('#nama_kategori').val(categoryName).trigger('input').focus();
            
            Swal.fire({
                icon: 'success',
                title: 'Contoh Diisi',
                text: `Kategori "${categoryName}" telah diisi. Anda dapat mengubahnya sesuai kebutuhan.`,
                timer: 2000,
                showConfirmButton: false
            });
        }
        
        // Reset form to original values
        function resetForm() {
            const originalName = "<?= addslashes($category['nama_kategori']) ?>";
            
            Swal.fire({
                title: 'Reset Form?',
                text: 'Form akan dikembalikan ke data awal',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Reset!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#nama_kategori').val(originalName).trigger('input');
                    
                    Swal.fire({
                        icon: 'success',
                        title: 'Reset Berhasil',
                        text: 'Form telah dikembalikan ke data awal',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            });
        }
        
        // Show preview of changes
        function showPreviewChanges() {
            const newName = $('#nama_kategori').val().trim();
            const originalName = "<?= addslashes($category['nama_kategori']) ?>";
            const alatCount = <?= isset($alat_count) ? $alat_count : 0 ?>;
            
            if (newName === originalName) {
                Swal.fire({
                    icon: 'info',
                    title: 'Tidak Ada Perubahan',
                    text: 'Nama kategori sama dengan yang lama.',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            if (newName.length < 3 || newName.length > 100) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    text: 'Nama kategori harus antara 3-100 karakter!',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            Swal.fire({
                title: 'Preview Perubahan',
                html: `
                    <div class="text-start">
                        <p class="mb-3">Perubahan yang akan dilakukan:</p>
                        <div class="mb-2">
                            <span class="text-muted">Nama Kategori:</span>
                        </div>
                        <div class="d-flex align-items-center justify-content-between bg-light p-3 rounded">
                            <span class="text-decoration-line-through text-danger">${originalName}</span>
                            <i class="fas fa-arrow-right text-primary mx-3"></i>
                            <span class="text-success fw-bold">${newName}</span>
                        </div>
                        ${alatCount > 0 ? `
                        <div class="alert alert-warning mt-3 mb-0 small">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            Perubahan ini akan berdampak pada <strong>${alatCount} alat</strong>.
                        </div>
                        ` : ''}
                    </div>
                `,
                icon: 'info',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Lanjutkan Update',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#categoryForm').submit();
                }
            });
        }
    </script>
</body>
</html>