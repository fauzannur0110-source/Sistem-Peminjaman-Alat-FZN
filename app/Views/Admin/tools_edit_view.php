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

        /* Tool Info Card */
        .tool-info-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            display: flex;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .tool-info-icon {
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

        .tool-info-content {
            flex: 1;
        }

        .tool-info-content h4 {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
        }

        .info-item {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .info-label {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        .info-value {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        .info-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .badge-baik {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-rusak-ringan {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .badge-rusak-berat {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .badge-stock-high {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-stock-medium {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .badge-stock-low {
            background: var(--danger-soft);
            color: var(--danger-color);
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

        /* Condition Options */
        .condition-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 15px;
            margin-top: 5px;
        }

        .condition-option {
            border: 1px solid var(--gray-200);
            border-radius: 12px;
            padding: 16px;
            cursor: pointer;
            transition: var(--transition);
            background: var(--white);
            position: relative;
        }

        .condition-option:hover {
            border-color: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .condition-option.selected {
            border-color: var(--primary-color);
            background: var(--primary-soft);
        }

        .condition-option input[type="radio"] {
            position: absolute;
            opacity: 0;
        }

        .condition-content {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .condition-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .condition-baik .condition-icon {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .condition-rusak-ringan .condition-icon {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .condition-rusak-berat .condition-icon {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .condition-text h6 {
            font-weight: 600;
            margin-bottom: 2px;
            font-size: 0.95rem;
        }

        .condition-text p {
            font-size: 0.8rem;
            color: var(--gray-600);
            margin-bottom: 0;
        }

        /* Preview Image */
        .img-preview-container {
            background: var(--gray-50);
            border-radius: 10px;
            padding: 10px;
            min-height: 140px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        #img-preview {
            max-height: 130px;
            border-radius: 8px;
        }

        #img-preview-text {
            color: var(--gray-600);
            font-size: 0.9rem;
            text-align: center;
        }

        #img-preview-text i {
            font-size: 2rem;
            color: var(--gray-400);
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
            
            .tool-info-card {
                flex-direction: column;
                text-align: center;
                gap: 15px;
                padding: 20px;
            }
            
            .info-grid {
                grid-template-columns: 1fr 1fr;
            }
            
            .condition-grid {
                grid-template-columns: 1fr;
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
            
            .info-grid {
                grid-template-columns: 1fr;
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
                <a href="<?= base_url('admin/tools') ?>" class="nav-link active" data-tooltip="Data Alat">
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
                <h1>Edit Data Alat</h1>
                <p>Perbarui informasi alat yang ada dalam sistem peminjaman</p>
            </div>
            
            <a href="<?= base_url('admin/tools') ?>" class="btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
        </div>
        
        <!-- Tool Info Card -->
        <div class="tool-info-card">
            <div class="tool-info-icon">
                <i class="fas fa-tools"></i>
            </div>
            <div class="tool-info-content">
                <h4>
                    <?= $tool['nama_alat'] ?>
                    <span class="info-badge <?= $tool['stok'] >= 10 ? 'badge-stock-high' : ($tool['stok'] >= 5 ? 'badge-stock-medium' : 'badge-stock-low') ?>">
                        Stok: <?= $tool['stok'] ?> Unit
                    </span>
                </h4>
                <div class="info-grid">
                    <div class="info-item">
                        <span class="info-label">ID Alat</span>
                        <span class="info-value">#<?= $tool['id_alat'] ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Kategori</span>
                        <span class="info-value"><?= isset($tool['nama_kategori']) ? $tool['nama_kategori'] : 'Tidak ada kategori' ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Harga Beli</span>
                        <span class="info-value">Rp <?= number_format($tool['harga_beli'], 0, ',', '.') ?></span>
                    </div>
                    <div class="info-item">
                        <span class="info-label">Kondisi</span>
                        <span class="info-value">
                            <span class="info-badge <?= 'badge-' . str_replace(' ', '-', $tool['kondisi']) ?>">
                                <?= ucfirst($tool['kondisi']) ?>
                            </span>
                        </span>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Form Card -->
        <div class="form-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i>
                    Form Edit Alat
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
                    <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-exclamation-circle me-3 mt-1"></i>
                            <div class="flex-grow-1">
                                <h6 class="alert-heading mb-1">Error!</h6>
                                <p class="mb-0 small"><?= session()->getFlashdata('error') ?></p>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                <?php endif; ?>
                
                <form action="<?= base_url('admin/tools/update/' . $tool['id_alat']) ?>" method="post" id="toolForm" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="POST">
                    
                    <!-- Informasi Dasar -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-info-circle"></i>
                            Informasi Dasar
                        </div>
                        
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="nama_alat" class="form-label">
                                    Nama Alat
                                    <span class="required">*</span>
                                </label>
                                <div class="<?= (session()->getFlashdata('errors.nama_alat')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-tools"></i>
                                        </span>
                                        <input type="text" 
                                               class="form-control" 
                                               id="nama_alat" 
                                               name="nama_alat" 
                                               value="<?= old('nama_alat', $tool['nama_alat']) ?>"
                                               placeholder="Contoh: Bor Listrik"
                                               required>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.nama_alat')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= session()->getFlashdata('errors.nama_alat') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <label for="id_kategori" class="form-label">
                                    Kategori
                                    <span class="required">*</span>
                                </label>
                                <div class="<?= (session()->getFlashdata('errors.id_kategori')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-tags"></i>
                                        </span>
                                        <select class="form-select" 
                                                id="id_kategori" 
                                                name="id_kategori" 
                                                required>
                                            <option value="">Pilih Kategori</option>
                                            <?php foreach ($categories as $category): ?>
                                                <option value="<?= $category['id_kategori'] ?>" 
                                                    <?= (old('id_kategori', $tool['id_kategori']) == $category['id_kategori']) ? 'selected' : '' ?>>
                                                    <?= $category['nama_kategori'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.id_kategori')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= session()->getFlashdata('errors.id_kategori') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="form-text mt-2">
                                    <a href="<?= base_url('admin/categories/create') ?>" class="text-primary text-decoration-none small">
                                        <i class="fas fa-plus-circle me-1"></i> Tambah kategori baru
                                    </a>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="harga_beli" class="form-label">
                                    Harga Beli
                                    <span class="required">*</span>
                                </label>
                                <div class="<?= (session()->getFlashdata('errors.harga_beli')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-money-bill-wave"></i>
                                        </span>
                                        <input type="number" 
                                               class="form-control" 
                                               id="harga_beli" 
                                               name="harga_beli" 
                                               value="<?= old('harga_beli', $tool['harga_beli']) ?>"
                                               placeholder="3000000"
                                               min="0"
                                               required>
                                        <span class="input-group-text">IDR</span>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.harga_beli')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= session()->getFlashdata('errors.harga_beli') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="form-text mt-2 small">
                                    <i class="fas fa-info-circle text-primary me-1"></i>
                                    Harga beli saat ini: <strong>Rp <?= number_format($tool['harga_beli'], 0, ',', '.') ?></strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="stok" class="form-label">
                                    Stok Tersedia
                                    <span class="required">*</span>
                                </label>
                                <div class="<?= (session()->getFlashdata('errors.stok')) ? 'is-invalid' : '' ?>">
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-box"></i>
                                        </span>
                                        <input type="number" 
                                               class="form-control" 
                                               id="stok" 
                                               name="stok" 
                                               value="<?= old('stok', $tool['stok']) ?>" 
                                               min="0"
                                               required>
                                    </div>
                                    <?php if (session()->getFlashdata('errors.stok')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= session()->getFlashdata('errors.stok') ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="form-text mt-2 small">
                                    <i class="fas fa-info-circle text-primary me-1"></i>
                                    Stok saat ini: <strong><?= $tool['stok'] ?> unit</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Kondisi Alat -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-clipboard-check"></i>
                            Kondisi Alat
                        </div>
                        
                        <div class="condition-grid" id="conditionOptions">
                            <?php
                            $conditions = [
                                'baik' => [
                                    'icon' => 'check-circle',
                                    'title' => 'Baik',
                                    'desc' => 'Alat berfungsi normal'
                                ],
                                'rusak ringan' => [
                                    'icon' => 'exclamation-triangle',
                                    'title' => 'Rusak Ringan',
                                    'desc' => 'Perlu perbaikan kecil'
                                ],
                                'rusak berat' => [
                                    'icon' => 'times-circle',
                                    'title' => 'Rusak Berat',
                                    'desc' => 'Tidak dapat digunakan'
                                ]
                            ];
                            
                            foreach ($conditions as $value => $info):
                                $isSelected = (old('kondisi', $tool['kondisi']) == $value);
                                $conditionClass = 'condition-' . str_replace(' ', '-', $value);
                            ?>
                            <div class="condition-option <?= $conditionClass ?> <?= $isSelected ? 'selected' : '' ?>">
                                <input type="radio" 
                                       name="kondisi" 
                                       id="kondisi_<?= str_replace(' ', '_', $value) ?>" 
                                       value="<?= $value ?>" 
                                       <?= $isSelected ? 'checked' : '' ?> 
                                       required>
                                <div class="condition-content">
                                    <div class="condition-icon">
                                        <i class="fas fa-<?= $info['icon'] ?>"></i>
                                    </div>
                                    <div class="condition-text">
                                        <h6><?= $info['title'] ?></h6>
                                        <p><?= $info['desc'] ?></p>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php if (session()->getFlashdata('errors.kondisi')): ?>
                            <div class="invalid-feedback d-block">
                                <i class="fas fa-exclamation-circle me-1"></i>
                                <?= session()->getFlashdata('errors.kondisi') ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Media & Foto -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-image"></i>
                            Media & Foto
                        </div>
                        
                        <div class="row g-4">
                            <div class="col-md-8">
                                <label for="foto_alat" class="form-label">
                                    Update Foto Alat
                                    <small class="text-muted ms-2">(Kosongkan jika tidak ingin mengubah)</small>
                                </label>
                                <div class="<?= (session()->getFlashdata('errors.foto_alat')) ? 'is-invalid' : '' ?>">
                                    <input type="file" 
                                           class="form-control" 
                                           id="foto_alat" 
                                           name="foto_alat" 
                                           accept="image/png, image/jpeg, image/jpg, image/webp"
                                           onchange="previewImage()">
                                </div>
                                <?php if (session()->getFlashdata('errors.foto_alat')): ?>
                                    <div class="invalid-feedback d-block">
                                        <i class="fas fa-exclamation-circle me-1"></i>
                                        <?= session()->getFlashdata('errors.foto_alat') ?>
                                    </div>
                                <?php endif; ?>
                                <div class="form-text small">
                                    <i class="fas fa-info-circle text-primary me-1"></i>
                                    Format: JPG, JPEG, PNG, WEBP. Maks: 2MB
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="img-preview-container">
                                    <?php if (!empty($tool['foto_alat'])): ?>
                                        <img id="img-preview" src="<?= base_url('uploads/foto_alat/' . $tool['foto_alat']) ?>" alt="Preview" style="max-width: 100%; max-height: 130px;">
                                        <div id="img-preview-text" style="display: none;">
                                            <i class="fas fa-camera mb-2"></i>
                                            <p class="mb-0 small">Preview Gambar Baru</p>
                                        </div>
                                    <?php else: ?>
                                        <img id="img-preview" src="" alt="Preview" style="display: none;">
                                        <div id="img-preview-text">
                                            <i class="fas fa-image mb-2"></i>
                                            <p class="mb-0 small">Belum Ada Foto</p>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <?php if (!empty($tool['foto_alat'])): ?>
                                    <p class="text-center text-muted small mt-2">Foto Saat Ini</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <div class="btn-group-left">
                            <button type="reset" class="btn-outline-secondary" id="resetBtn">
                                <i class="fas fa-redo me-2"></i> Reset
                            </button>
                            <button type="button" class="btn-outline-danger" onclick="confirmDelete(<?= $tool['id_alat'] ?>, '<?= htmlspecialchars($tool['nama_alat'], ENT_QUOTES) ?>')">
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
            
            // Condition option selection
            $('.condition-option').click(function() {
                $('.condition-option').removeClass('selected');
                $(this).addClass('selected');
                $(this).find('input[type="radio"]').prop('checked', true);
                $('#conditionOptions').removeClass('is-invalid');
            });
            
            // Form validation
            $('#toolForm').submit(function(e) {
                const toolName = $('#nama_alat').val().trim();
                const category = $('#id_kategori').val();
                const stock = $('#stok').val();
                const condition = $('input[name="kondisi"]:checked').val();
                let hasError = false;
                
                if (toolName.length < 3) {
                    $('#nama_alat').closest('.input-group').parent().addClass('is-invalid');
                    hasError = true;
                }
                
                if (!category) {
                    $('#id_kategori').closest('.input-group').parent().addClass('is-invalid');
                    hasError = true;
                }
                
                if (stock < 0 || stock === '') {
                    $('#stok').closest('.input-group').parent().addClass('is-invalid');
                    hasError = true;
                }
                
                if (!condition) {
                    $('#conditionOptions').addClass('is-invalid');
                    hasError = true;
                }
                
                if (hasError) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Perhatian!',
                        text: 'Harap lengkapi semua field yang wajib diisi dengan benar!',
                        confirmButtonColor: '#4f46e5'
                    });
                    return false;
                }
            });
            
            // Clear validation on focus
            $('input, select').on('focus', function() {
                $(this).closest('.input-group').parent().removeClass('is-invalid');
            });
            
            // Reset button
            $('#resetBtn').click(function() {
                Swal.fire({
                    title: 'Reset Form?',
                    text: 'Semua perubahan yang belum disimpan akan dikembalikan ke data awal',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#4f46e5',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Reset!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#toolForm')[0].reset();
                        
                        // Reset to original values
                        $('#nama_alat').val('<?= $tool['nama_alat'] ?>');
                        $('#id_kategori').val('<?= $tool['id_kategori'] ?>');
                        $('#stok').val('<?= $tool['stok'] ?>');
                        
                        // Reset condition
                        $('.condition-option').removeClass('selected');
                        const originalCondition = '<?= $tool['kondisi'] ?>';
                        $(`.condition-option input[value="${originalCondition}"]`).closest('.condition-option').addClass('selected');
                        $(`input[name="kondisi"][value="${originalCondition}"]`).prop('checked', true);
                        
                        // Reset image preview
                        <?php if (!empty($tool['foto_alat'])): ?>
                        $('#img-preview').attr('src', '<?= base_url('uploads/foto_alat/' . $tool['foto_alat']) ?>').show();
                        $('#img-preview-text').hide();
                        <?php else: ?>
                        $('#img-preview').hide();
                        $('#img-preview-text').show();
                        <?php endif; ?>
                        
                        $('.is-invalid').removeClass('is-invalid');
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Reset Berhasil',
                            text: 'Form telah dikembalikan ke data awal',
                            timer: 1500,
                            showConfirmButton: false
                        });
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
        
        // Image preview
        function previewImage() {
            const image = document.querySelector('#foto_alat');
            const imgPreview = document.querySelector('#img-preview');
            const previewText = document.querySelector('#img-preview-text');
            
            if (image.files && image.files[0]) {
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    imgPreview.src = e.target.result;
                    imgPreview.style.display = 'block';
                    previewText.style.display = 'none';
                };
                
                reader.readAsDataURL(image.files[0]);
            }
        }
        
        // Confirm delete
        function confirmDelete(toolId, toolName) {
            Swal.fire({
                title: 'Hapus Alat?',
                html: `Anda akan menghapus <strong>${toolName}</strong>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return new Promise((resolve) => {
                        window.location.href = `<?= base_url('admin/tools/delete/') ?>${toolId}`;
                        resolve();
                    });
                }
            });
        }
    </script>
</body>
</html>