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

        /* User Info Box */
        .user-info-box {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-info-icon {
            width: 60px;
            height: 60px;
            background: var(--primary-soft);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-color);
            overflow: hidden;
        }

        .user-info-icon img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-info-content h4 {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .user-info-content p {
            color: var(--gray-600);
            margin-bottom: 0;
            font-size: 0.9rem;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.8rem;
        }

        .status-aktif {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .status-nonaktif {
            background: var(--danger-soft);
            color: var(--danger-color);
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

        .form-control, .form-select {
            border: none;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: var(--transition);
            height: 48px;
        }

        textarea.form-control {
            height: auto;
        }

        .form-control:focus, .form-select:focus {
            box-shadow: none;
        }

        .form-control.is-invalid, .form-select.is-invalid {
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

        /* Password Toggle */
        .password-toggle {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: var(--gray-600);
            background: none;
            border: none;
            padding: 5px;
            z-index: 10;
            transition: var(--transition);
        }

        .password-toggle:hover {
            color: var(--primary-color);
        }

        .form-group {
            position: relative;
        }

        .form-group .form-control {
            padding-right: 45px;
        }

        /* Password Requirements */
        .password-requirements {
            background: var(--gray-50);
            border-radius: 10px;
            padding: 16px;
            margin-top: 12px;
            border: 1px solid var(--gray-200);
        }

        .password-requirements h6 {
            font-weight: 600;
            font-size: 0.9rem;
            margin-bottom: 12px;
            color: var(--gray-700);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .requirements-list {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .requirement-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.85rem;
            transition: var(--transition);
        }

        .requirement-item.valid {
            color: var(--success-color);
        }

        .requirement-item.invalid {
            color: var(--gray-600);
        }

        .requirement-item i {
            font-size: 0.8rem;
        }

        /* Password Change Section */
        .password-change-section {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--gray-200);
        }

        .password-change-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .password-change-header h5 {
            font-weight: 600;
            font-size: 1rem;
            color: var(--gray-800);
            margin-bottom: 0;
        }

        .password-change-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
        }

        .toggle-switch {
            position: relative;
            width: 44px;
            height: 22px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: var(--gray-300);
            transition: .3s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 16px;
            width: 16px;
            left: 3px;
            bottom: 3px;
            background-color: white;
            transition: .3s;
            border-radius: 50%;
        }

        input:checked + .toggle-slider {
            background-color: var(--primary-color);
        }

        input:checked + .toggle-slider:before {
            transform: translateX(22px);
        }

        .password-change-content {
            display: none;
            margin-top: 16px;
        }

        /* Preview Image */
        .preview-image {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 10px;
            padding: 10px;
            background: var(--gray-50);
            border-radius: 8px;
        }

        .preview-image img {
            width: 60px;
            height: 60px;
            border-radius: 8px;
            object-fit: cover;
            border: 1px solid var(--gray-200);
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

        .btn-outline-danger {
            border: 1px solid var(--danger-color);
            background: var(--white);
            color: var(--danger-color);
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

        .btn-outline-danger:hover {
            background: var(--danger-color);
            color: white;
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
            .btn-outline-danger {
                width: 100%;
                justify-content: center;
            }
            
            .user-info-box {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .user-info-content h4 {
                justify-content: center;
            }
            
            .password-change-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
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
                <h1>Edit User</h1>
                <p>Ubah data pengguna sistem peminjaman alat</p>
            </div>
            
            <a href="<?= base_url('admin/users') ?>" class="btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <!-- Form Card -->
        <div class="form-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-user-edit"></i>
                    Form Edit User
                </h3>
            </div>
            
            <div class="card-body">
            <?php if (session()->getFlashdata('errors')): ?>
    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-start">
            <i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.2rem;"></i>
            <div class="flex-grow-1">
                <h6 class="alert-heading mb-2">Terdapat kesalahan dalam pengisian form!</h6>
                <ul class="mb-0 ps-3">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li class="small"><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>

<?php if (session()->getFlashdata('error')): ?>
    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
        <div class="d-flex align-items-start">
            <i class="fas fa-exclamation-circle me-3 mt-1"></i>
            <div class="flex-grow-1">
                <strong>Perhatian!</strong>
                <p class="mb-0 small"><?= session()->getFlashdata('error') ?></p>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    </div>
<?php endif; ?>
                
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-check-circle me-3 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1">Berhasil!</h6>
                                <p class="mb-0 small"><?= session()->getFlashdata('success') ?></p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <!-- User Info Box -->
                <div class="user-info-box">
                    <div class="user-info-icon">
                        <?php if(!empty($user_data['foto_profil'])): ?>
                            <img src="<?= base_url($user_data['foto_profil']) ?>" alt="Foto Profil">
                        <?php else: ?>
                            <i class="fas fa-user-circle"></i>
                        <?php endif; ?>
                    </div>
                    <div class="user-info-content">
                        <h4>
                            <?= esc($user_data['nama']) ?>
                            <span class="status-badge status-<?= $user_data['status'] ?>">
                                <?= ucfirst($user_data['status']) ?>
                            </span>
                        </h4>
                        <p>
                            <i class="fas fa-id-card me-1"></i> ID: <?= $user_data['id_user'] ?> | 
                            <i class="fas fa-user me-1"></i> @<?= esc($user_data['username']) ?> | 
                            <i class="fas fa-calendar me-1"></i> Dibuat: <?= date('d/m/Y H:i', strtotime($user_data['created_at'])) ?>
                        </p>
                    </div>
                </div>
                
                <form action="<?= base_url('admin/users/update/' . $user_data['id_user']) ?>" method="post" id="userForm" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    
                    <!-- Informasi Pribadi -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-user-circle"></i>
                            Informasi Pribadi
                        </div>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="nama" class="form-label">
                                    Nama Lengkap
                                    <span class="required">*</span>
                                </label>
                                <div class="<?= (session()->getFlashdata('errors.nama')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control" 
                                               id="nama" 
                                               name="nama" 
                                               value="<?= old('nama', $user_data['nama']) ?>"
                                               placeholder="Masukkan nama lengkap"
                                               required>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.nama')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= session()->getFlashdata('errors.nama') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="username" class="form-label">
                                    Username
                                    <span class="required">*</span>
                                </label>
                                <div class="<?= (session()->getFlashdata('errors.username')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-at"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control" 
                                               id="username" 
                                               name="username" 
                                               value="<?= old('username', $user_data['username']) ?>"
                                               placeholder="Masukkan username"
                                               required>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.username')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= session()->getFlashdata('errors.username') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kontak & Identitas -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-address-card"></i>
                            Kontak & Identitas
                        </div>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="email" class="form-label">Email</label>
                                <div class="<?= (session()->getFlashdata('errors.email')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-envelope"></i>
                                        </span>
                                        <input type="email" class="form-control" id="email" name="email" value="<?= old('email', $user_data['email'] ?? '') ?>" placeholder="contoh@email.com">
                                    </div>
                                    <?php if (session()->getFlashdata('errors.email')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= session()->getFlashdata('errors.email') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="no_hp" class="form-label">No. HP / WhatsApp</label>
                                <div class="<?= (session()->getFlashdata('errors.no_hp')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-phone"></i>
                                        </span>
                                        <input type="text" class="form-control" id="no_hp" name="no_hp" value="<?= old('no_hp', $user_data['no_hp'] ?? '') ?>" placeholder="081234567890">
                                    </div>
                                    <?php if (session()->getFlashdata('errors.no_hp')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.no_hp') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="nisn" class="form-label">NISN / NIP</label>
                                <div class="<?= (session()->getFlashdata('errors.nisn')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-id-badge"></i>
                                        </span>
                                        <input type="text" class="form-control" id="nisn" name="nisn" value="<?= old('nisn', $user_data['nisn'] ?? '') ?>" placeholder="Masukkan NISN / NIP">
                                    </div>
                                    <?php if (session()->getFlashdata('errors.nisn')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.nisn') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="kelas" class="form-label">Kelas / Jabatan</label>
                                <div class="<?= (session()->getFlashdata('errors.kelas')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-chalkboard-teacher"></i>
                                        </span>
                                        <input type="text" class="form-control" id="kelas" name="kelas" value="<?= old('kelas', $user_data['kelas'] ?? '') ?>" placeholder="Contoh: XII RPL 1">
                                    </div>
                                    <?php if (session()->getFlashdata('errors.kelas')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.kelas') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="alamat" class="form-label">Alamat Lengkap</label>
                                <div class="<?= (session()->getFlashdata('errors.alamat')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </span>
                                        <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Masukkan alamat lengkap"><?= old('alamat', $user_data['alamat'] ?? '') ?></textarea>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.alamat')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.alamat') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="col-md-12">
                                <label for="foto_profil" class="form-label">
                                    Ubah Foto Profil
                                    <small class="text-muted ms-2">(Max 2MB. Format: JPG, JPEG, PNG)</small>
                                </label>
                                
                                <?php if (!empty($user_data['foto_profil'])): ?>
                                    <div class="preview-image">
                                        <img src="<?= base_url($user_data['foto_profil']) ?>" alt="Foto Profil">
                                        <div>
                                            <small class="text-muted d-block">Foto saat ini</small>
                                            <small class="text-muted">Kosongkan jika tidak ingin mengubah</small>
                                        </div>
                                    </div>
                                <?php else: ?>
                                    <small class="text-muted d-block mb-2">Belum ada foto profil</small>
                                <?php endif; ?>
                                
                                <div class="<?= (session()->getFlashdata('errors.foto_profil')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-image"></i>
                                        </span>
                                        <input type="file" class="form-control pt-3" id="foto_profil" name="foto_profil" accept="image/png, image/jpeg, image/jpg">
                                    </div>
                                    <?php if (session()->getFlashdata('errors.foto_profil')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i><?= session()->getFlashdata('errors.foto_profil') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Keamanan -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-lock"></i>
                            Keamanan
                        </div>
                        
                        <div class="password-change-section">
                            <div class="password-change-header">
                                <h5>
                                    <i class="fas fa-key me-2"></i>
                                    Ubah Password
                                </h5>
                                <div class="password-change-toggle" onclick="togglePasswordChange()">
                                    <span class="small">Aktifkan perubahan</span>
                                    <label class="toggle-switch">
                                        <input type="checkbox" id="changePasswordToggle">
                                        <span class="toggle-slider"></span>
                                    </label>
                                </div>
                            </div>
                            
                            <div class="password-change-content" id="passwordChangeContent">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="password" class="form-label">
                                            Password Baru
                                            <small class="text-muted ms-2">(opsional)</small>
                                        </label>
                                        <div class="form-group <?= (session()->getFlashdata('errors.password')) ? 'is-invalid' : '' ?>">
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-key"></i>
                                                </span>
                                                <input type="password" 
                                                       class="form-control" 
                                                       id="password" 
                                                       name="password" 
                                                       placeholder="Minimal 6 karakter"
                                                       minlength="6">
                                            </div>
                                            <button type="button" class="password-toggle" onclick="togglePassword('password')" 
                                                    aria-label="Toggle password visibility">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (session()->getFlashdata('errors.password')): ?>
                                                <div class="invalid-feedback">
                                                    <i class="fas fa-exclamation-circle me-1"></i>
                                                    <?= session()->getFlashdata('errors.password') ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="confirm_password" class="form-label">
                                            Konfirmasi Password Baru
                                        </label>
                                        <div class="form-group <?= (session()->getFlashdata('errors.confirm_password')) ? 'is-invalid' : '' ?>">
                                            <div class="input-group">
                                                <span class="input-group-text">
                                                    <i class="fas fa-key"></i>
                                                </span>
                                                <input type="password" 
                                                       class="form-control" 
                                                       id="confirm_password" 
                                                       name="confirm_password" 
                                                       placeholder="Ulangi password"
                                                       minlength="6">
                                            </div>
                                            <button type="button" class="password-toggle" onclick="togglePassword('confirm_password')" 
                                                    aria-label="Toggle password visibility">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                            <?php if (session()->getFlashdata('errors.confirm_password')): ?>
                                                <div class="invalid-feedback">
                                                    <i class="fas fa-exclamation-circle me-1"></i>
                                                    <?= session()->getFlashdata('errors.confirm_password') ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="password-requirements">
                                    <h6>
                                        <i class="fas fa-info-circle"></i>
                                        Persyaratan Password
                                    </h6>
                                    <div class="requirements-list">
                                        <div id="req-length" class="requirement-item invalid">
                                            <i class="fas fa-circle"></i>
                                            <span>Minimal 6 karakter</span>
                                        </div>
                                        <div id="req-match" class="requirement-item invalid">
                                            <i class="fas fa-circle"></i>
                                            <span>Password harus sama</span>
                                        </div>
                                        <div id="req-strength" class="requirement-item invalid">
                                            <i class="fas fa-circle"></i>
                                            <span>Gunakan kombinasi huruf dan angka</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Hak Akses -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-shield-alt"></i>
                            Hak Akses
                        </div>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="id_role" class="form-label">
                                    Role
                                    <span class="required">*</span>
                                </label>
                                <div class="<?= (session()->getFlashdata('errors.id_role')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-user-tag"></i>
                                        </span>
                                        <select class="form-select" 
                                                id="id_role" 
                                                name="id_role" 
                                                required>
                                            <option value="">Pilih Role</option>
                                            <?php foreach ($roles as $role): ?>
                                                <option value="<?= $role['id_role'] ?>" <?= (old('id_role', $user_data['id_role']) == $role['id_role']) ? 'selected' : '' ?>>
                                                    <?= ucfirst($role['nama_role']) ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.id_role')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= session()->getFlashdata('errors.id_role') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="status" class="form-label">
                                    Status
                                    <span class="required">*</span>
                                </label>
                                <div class="<?= (session()->getFlashdata('errors.status')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-circle"></i>
                                        </span>
                                        <select class="form-select" 
                                                id="status" 
                                                name="status" 
                                                required>
                                            <option value="">Pilih Status</option>
                                            <option value="aktif" <?= (old('status', $user_data['status']) == 'aktif') ? 'selected' : '' ?>>Aktif</option>
                                            <option value="nonaktif" <?= (old('status', $user_data['status']) == 'nonaktif') ? 'selected' : '' ?>>Nonaktif</option>
                                        </select>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.status')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= session()->getFlashdata('errors.status') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <div class="btn-group-left">
                            <button type="reset" class="btn-outline-secondary" id="resetBtn">
                                <i class="fas fa-redo me-2"></i> Reset
                            </button>
                            <button type="button" class="btn-outline-danger" onclick="confirmDelete()">
                                <i class="fas fa-trash me-2"></i> Hapus
                            </button>
                        </div>
                        <button type="submit" class="btn-primary-custom">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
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
            
            // Password validation
            function validatePassword() {
                if (!$('#changePasswordToggle').is(':checked')) {
                    return;
                }
                
                const password = $('#password').val();
                const confirmPassword = $('#confirm_password').val();
                const reqLength = $('#req-length');
                const reqMatch = $('#req-match');
                const reqStrength = $('#req-strength');
                
                // Check length
                if (password.length === 0 || password.length >= 6) {
                    reqLength.removeClass('invalid').addClass('valid')
                        .html('<i class="fas fa-check-circle"></i><span>Minimal 6 karakter ✓</span>');
                } else {
                    reqLength.removeClass('valid').addClass('invalid')
                        .html('<i class="fas fa-circle"></i><span>Minimal 6 karakter</span>');
                }
                
                // Check match
                if (password && confirmPassword) {
                    if (password === confirmPassword) {
                        reqMatch.removeClass('invalid').addClass('valid')
                            .html('<i class="fas fa-check-circle"></i><span>Password cocok ✓</span>');
                    } else {
                        reqMatch.removeClass('valid').addClass('invalid')
                            .html('<i class="fas fa-circle"></i><span>Password tidak cocok</span>');
                    }
                } else if (password || confirmPassword) {
                    reqMatch.removeClass('valid').addClass('invalid')
                        .html('<i class="fas fa-circle"></i><span>Konfirmasi password</span>');
                }
                
                // Check strength
                if (password.length >= 8 && /[a-zA-Z]/.test(password) && /[0-9]/.test(password)) {
                    reqStrength.removeClass('invalid').addClass('valid')
                        .html('<i class="fas fa-check-circle"></i><span>Password kuat ✓</span>');
                } else if (password.length > 0) {
                    reqStrength.removeClass('valid').addClass('invalid')
                        .html('<i class="fas fa-circle"></i><span>Gunakan kombinasi huruf dan angka</span>');
                }
            }
            
            $('#password, #confirm_password').on('input', validatePassword);
            
            // Form submission
            $('#userForm').submit(function(e) {
                const changePassword = $('#changePasswordToggle').is(':checked');
                const password = $('#password').val();
                const confirmPassword = $('#confirm_password').val();
                
                if (changePassword && password.length > 0 && password.length < 6) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Perhatian!',
                        text: 'Password minimal 6 karakter',
                        confirmButtonColor: '#4f46e5'
                    });
                    return false;
                }
                
                if (changePassword && password.length > 0 && password !== confirmPassword) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Perhatian!',
                        text: 'Password dan konfirmasi password tidak cocok',
                        confirmButtonColor: '#4f46e5'
                    });
                    return false;
                }
            });
            
            // Username validation
            $('#username').on('input', function() {
                const username = $(this).val().trim();
                const parentDiv = $(this).closest('.input-group').parent();
                
                if (username.length > 0) {
                    if (!/^[a-z0-9.]+$/.test(username) || username.length < 3) {
                        parentDiv.addClass('is-invalid');
                        parentDiv.removeClass('is-valid');
                    } else {
                        parentDiv.removeClass('is-invalid');
                        parentDiv.addClass('is-valid');
                    }
                } else {
                    parentDiv.removeClass('is-invalid is-valid');
                }
            });
            
            // Clear validation on focus
            $('input, select, textarea').on('focus', function() {
                $(this).closest('.input-group').parent().removeClass('is-invalid');
            });
            
            // Reset button
            $('#resetBtn').click(function() {
                Swal.fire({
                    title: 'Reset Form?',
                    text: 'Semua perubahan yang belum disimpan akan hilang',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#4f46e5',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Reset!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        location.reload();
                    }
                });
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
        
        // Toggle password change section
        function togglePasswordChange() {
            const checkbox = document.getElementById('changePasswordToggle');
            const content = document.getElementById('passwordChangeContent');
            
            checkbox.checked = !checkbox.checked;
            
            if (checkbox.checked) {
                content.style.display = 'block';
                setTimeout(() => {
                    document.getElementById('password').focus();
                }, 100);
            } else {
                content.style.display = 'none';
                document.getElementById('password').value = '';
                document.getElementById('confirm_password').value = '';
                
                // Reset validation
                const reqs = ['req-length', 'req-match', 'req-strength'];
                reqs.forEach(id => {
                    const el = document.getElementById(id);
                    el.classList.remove('valid', 'invalid');
                    el.classList.add('invalid');
                    if (id === 'req-length') {
                        el.innerHTML = '<i class="fas fa-circle"></i><span>Minimal 6 karakter</span>';
                    } else if (id === 'req-match') {
                        el.innerHTML = '<i class="fas fa-circle"></i><span>Password harus sama</span>';
                    } else {
                        el.innerHTML = '<i class="fas fa-circle"></i><span>Gunakan kombinasi huruf dan angka</span>';
                    }
                });
            }
        }
        
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = field.parentNode.querySelector('.password-toggle i');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
            
            field.focus();
        }
        
        // Confirm delete
        function confirmDelete() {
            const userName = '<?= esc(addslashes($user_data["nama"])) ?>';
            const userId = '<?= $user_data["id_user"] ?>';
            
            Swal.fire({
                title: 'Hapus User?',
                html: `Anda yakin ingin menghapus <strong>${userName}</strong>?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    window.location.href = '<?= base_url('admin/users/delete/') ?>' + userId;
                }
            });
        }
    </script>
</body>
</html>