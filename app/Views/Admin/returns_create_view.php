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
    
    <!-- flatpickr for date picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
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

        .btn-outline-primary {
            border: 1px solid var(--primary-color);
            background: var(--white);
            color: var(--primary-color);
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

        .btn-outline-primary:hover {
            background: var(--primary-soft);
            color: var(--primary-color);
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

        /* Form Elements */
        .form-label {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .form-label.required:after {
            content: " *";
            color: var(--danger-color);
        }

        .form-control, .form-select {
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 10px 12px;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
        }

        textarea.form-control {
            resize: vertical;
        }

        /* Select2 Custom */
        .select2-container--bootstrap-5 .select2-selection {
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            min-height: 42px;
        }

        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            line-height: 40px;
            padding-left: 12px;
        }

        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow {
            height: 40px;
        }

        .select2-container--bootstrap-5 .select2-selection--multiple .select2-selection__rendered {
            padding: 6px 12px;
        }

        /* Info Box */
        .info-box {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--gray-200);
            margin-bottom: 24px;
        }

        .info-box-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--gray-200);
        }

        .info-box-title i {
            color: var(--primary-color);
        }

        .info-box-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed var(--gray-200);
        }

        .info-box-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .info-box-label {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .info-box-value {
            font-weight: 500;
            color: var(--gray-800);
            font-size: 0.95rem;
        }

        /* Table */
        .table-responsive {
            margin: 0 -24px;
            padding: 0 24px;
            width: calc(100% + 48px);
        }

        .table {
            margin-bottom: 0;
            width: 100%;
        }

        .table > :not(caption) > * > * {
            padding: 12px 8px;
            vertical-align: middle;
            border-bottom-color: var(--gray-200);
        }

        .table thead th {
            background: var(--gray-50);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.85rem;
            border-bottom: 1px solid var(--gray-200);
            text-align: center;
        }

        .table tbody tr:hover {
            background: var(--gray-50);
        }

        .table tfoot {
            background: var(--gray-50);
            font-weight: 600;
        }

        /* Condition Badges */
        .badge-condition {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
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

        /* Kondisi Input */
        .kondisi-input {
            width: 80px;
            text-align: center;
        }

        .denda-kerusakan {
            font-weight: 600;
            color: var(--danger-color);
            font-size: 0.85rem;
        }

        /* Summary Table */
        .summary-table {
            width: auto;
            margin-left: auto;
            background: transparent;
        }

        .summary-table td {
            padding: 8px 12px;
            border: none;
        }

        /* Alert */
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

        .alert-warning {
            background: var(--warning-soft);
            color: var(--warning-color);
            border-left: 3px solid var(--warning-color);
        }

        /* Form Actions */
        .form-actions {
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--gray-200);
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
            
            .table-responsive {
                margin: 0 -16px;
                padding: 0 16px;
                width: calc(100% + 32px);
            }
            
            .kondisi-input {
                width: 60px;
                font-size: 0.8rem;
            }
            
            .form-actions .d-flex {
                flex-direction: column;
            }
            
            .form-actions .btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .info-box-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 4px;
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
                <a href="<?= base_url('admin/returns') ?>" class="nav-link active" data-tooltip="Pengembalian">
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
                <h1>
                    <i class="fas fa-undo-alt me-2" style="color: var(--primary-color);"></i>
                    Tambah Pengembalian
                </h1>
                <p>Form untuk menambahkan data pengembalian alat</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/returns') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <button type="button" class="btn-outline-secondary" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
        
        <!-- Alert Messages -->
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
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-triangle me-3 mt-1"></i>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">Validasi Gagal!</h6>
                        <ul class="mb-0 small">
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Form Pengembalian -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-undo-alt"></i>
                    Form Tambah Pengembalian
                </h3>
                <span class="badge" style="background: var(--primary-soft); color: var(--primary-color); padding: 6px 12px;">
                    <i class="fas fa-plus me-1"></i> Tambah Baru
                </span>
            </div>
            <div class="card-body">
                <form id="returnForm" action="<?= base_url('admin/returns/store') ?>" method="post">
                    <?= csrf_field() ?>
                    
                    <!-- Pilih Peminjaman -->
                    <div class="mb-4">
                        <label for="id_peminjaman" class="form-label required">
                            <i class="fas fa-hand-holding me-2 text-primary"></i>
                            Pilih Peminjaman
                        </label>
                        <select class="form-select select2" id="id_peminjaman" name="id_peminjaman" required>
                            <option value="">-- Pilih Peminjaman --</option>
                            <?php foreach ($loans as $loan): ?>
                                <option value="<?= $loan['id_peminjaman'] ?>" 
                                    data-tanggal-pinjam="<?= $loan['tanggal_pinjam'] ?>"
                                    data-tanggal-kembali="<?= $loan['tanggal_kembali'] ?>"
                                    data-peminjam="<?= htmlspecialchars($loan['nama_peminjam']) ?>"
                                    data-nisn="<?= $loan['nisn'] ?? '' ?>"
                                    data-kelas="<?= $loan['kelas'] ?? '' ?>"
                                    data-status="<?= $loan['status'] ?>">
                                    #<?= str_pad($loan['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?> - <?= $loan['nama_peminjam'] ?> 
                                    (<?= date('d/m/Y', strtotime($loan['tanggal_pinjam'])) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Pilih peminjaman yang akan diproses pengembaliannya
                        </small>
                    </div>
                    
                    <!-- Informasi Peminjam (akan diisi via AJAX) -->
                    <div id="loanInfo" style="display: none;">
                        <div class="info-box">
                            <div class="info-box-title">
                                <i class="fas fa-user-circle"></i>
                                Informasi Peminjam
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="info-box-item">
                                        <span class="info-box-label">Nama Peminjam</span>
                                        <span class="info-box-value" id="infoNamaPeminjam">-</span>
                                    </div>
                                    <div class="info-box-item">
                                        <span class="info-box-label">NISN/NIP</span>
                                        <span class="info-box-value" id="infoNisn">-</span>
                                    </div>
                                    <div class="info-box-item">
                                        <span class="info-box-label">Kelas</span>
                                        <span class="info-box-value" id="infoKelas">-</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="info-box-item">
                                        <span class="info-box-label">Tanggal Pinjam</span>
                                        <span class="info-box-value" id="infoTanggalPinjam">-</span>
                                    </div>
                                    <div class="info-box-item">
                                        <span class="info-box-label">Jatuh Tempo</span>
                                        <span class="info-box-value" id="infoJatuhTempo">-</span>
                                    </div>
                                    <div class="info-box-item">
                                        <span class="info-box-label">Total Item</span>
                                        <span class="info-box-value" id="infoTotalItems">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tanggal Pengembalian -->
                    <div id="returnDateSection" style="display: none;">
                        <div class="row g-4 mb-4">
                            <div class="col-md-6">
                                <label for="tanggal_dikembalikan" class="form-label required">
                                    <i class="fas fa-calendar-check me-2 text-success"></i>
                                    Tanggal Dikembalikan
                                </label>
                                <input type="date" class="form-control" id="tanggal_dikembalikan" 
                                       name="tanggal_dikembalikan" value="<?= date('Y-m-d') ?>" required
                                       onchange="calculateLateFine()">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    Tanggal saat alat dikembalikan
                                </small>
                                <div id="lateFineInfo" class="mt-2 p-2 bg-light rounded d-none">
                                    <i class="fas fa-exclamation-triangle text-warning me-1"></i>
                                    Denda keterlambatan: <strong id="lateFineAmount">Rp 0</strong>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Daftar Alat yang Dikembalikan -->
                    <div id="alatListSection" style="display: none;">
                        <div class="mb-4">
                            <label class="form-label">
                                <i class="fas fa-boxes me-2 text-primary"></i>
                                Daftar Alat yang Dikembalikan
                            </label>
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr style="background: var(--gray-50);">
                                            <th width="5%" rowspan="2">No</th>
                                            <th width="25%" rowspan="2">Nama Alat</th>
                                            <th width="10%" rowspan="2">Kategori</th>
                                            <th width="8%" rowspan="2" class="text-center">Jumlah Pinjam</th>
                                            <th width="10%" rowspan="2" class="text-center">Kondisi Awal</th>
                                            <th colspan="4" class="text-center">Kondisi Kembali (Distribusi Jumlah)</th>
                                            <th width="12%" rowspan="2" class="text-center">Denda Kerusakan</th>
                                        </tr>
                                        <tr style="background: var(--gray-50);">
                                            <th class="text-center" style="background: var(--success-soft);">Baik</th>
                                            <th class="text-center" style="background: var(--warning-soft);">Rusak Ringan</th>
                                            <th class="text-center" style="background: var(--danger-soft);">Rusak Berat</th>
                                            <th class="text-center" style="background: var(--gray-200);">Hilang</th>
                                        </tr>
                                    </thead>
                                    <tbody id="alatListBody">
                                        <tr>
                                            <td colspan="11" class="text-center text-muted py-4">
                                                <i class="fas fa-spinner fa-spin me-2"></i>
                                                Memuat data...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            
                            <!-- Summary Denda -->
                            <div class="mt-3">
                                <table class="table summary-table">
                                    <tr>
                                        <td class="text-end"><strong>Total Denda Kerusakan:</strong></td>
                                        <td><strong id="totalDamageFine" class="text-danger">Rp 0</strong></td>
                                    </tr>
                                    <tr>
                                        <td class="text-end"><strong>Denda Keterlambatan:</strong></td>
                                        <td><strong id="totalLateFine" class="text-danger">Rp 0</strong></td>
                                    </tr>
                                    <tr style="border-top: 2px solid var(--gray-200);">
                                        <td class="text-end"><strong>Total Denda Keseluruhan:</strong></td>
                                        <td><strong id="totalAllFine" class="text-danger" style="font-size: 1.1rem;">Rp 0</strong></td>
                                    </tr>
                                </table>
                            </div>
                            
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-info-circle me-1"></i>
                                Pastikan total jumlah per kondisi sama dengan jumlah yang dipinjam. 
                                Denda kerusakan: Rusak Ringan (25% harga), Rusak Berat (70% harga), Hilang (100% harga)
                            </small>
                        </div>
                    </div>
                    
                    <!-- Catatan -->
                    <div id="catatanSection" style="display: none;">
                        <div class="mb-4">
                            <label for="catatan" class="form-label">
                                <i class="fas fa-sticky-note me-2 text-primary"></i>
                                Catatan (Opsional)
                            </label>
                            <textarea class="form-control" id="catatan" name="catatan" rows="3" 
                                      placeholder="Masukkan catatan tambahan jika diperlukan..."></textarea>
                        </div>
                    </div>
                    
                    <!-- Tombol Aksi -->
                    <div id="actionButtons" style="display: none;">
                        <div class="form-actions">
                            <div class="d-flex gap-3 flex-wrap">
                                <a href="<?= base_url('admin/returns') ?>" class="btn-outline-secondary">
                                    <i class="fas fa-times me-2"></i> Batal
                                </a>
                                <button type="button" class="btn-primary-custom" onclick="previewConfirmation()">
                                    <i class="fas fa-eye me-2"></i> Preview
                                </button>
                                <button type="submit" class="btn-primary-custom" id="submitBtn">
                                    <i class="fas fa-save me-2"></i> Simpan Pengembalian
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?></small>
        </div>
    </div>
    
    <!-- Modal Preview -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content" style="border-radius: 16px;">
                <div class="modal-header" style="border-bottom: 1px solid var(--gray-200); background: var(--gray-50);">
                    <h5 class="modal-title">
                        <i class="fas fa-eye text-primary me-2"></i>
                        Preview Pengembalian
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%" style="background: var(--gray-50);">ID Peminjaman</th>
                                <td id="previewIdPeminjaman">-</td>
                            </tr>
                            <tr>
                                <th style="background: var(--gray-50);">Nama Peminjam</th>
                                <td id="previewNamaPeminjam">-</td>
                            </tr>
                            <tr>
                                <th style="background: var(--gray-50);">Tanggal Pengembalian</th>
                                <td id="previewTanggal">-</td>
                            </tr>
                            <tr>
                                <th style="background: var(--gray-50);">Total Denda</th>
                                <td id="previewDenda">-</td>
                            </tr>
                            <tr>
                                <th style="background: var(--gray-50);">Catatan</th>
                                <td id="previewCatatan">-</td>
                            </tr>
                        </table>
                    </div>
                    
                    <h6 class="fw-bold mt-4 mb-3">
                        <i class="fas fa-boxes me-2 text-primary"></i>
                        Detail Kondisi Alat:
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead style="background: var(--gray-50);">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Alat</th>
                                    <th class="text-center">Jumlah</th>
                                    <th>Kondisi Awal</th>
                                    <th>Kondisi Kembali</th>
                                    <th class="text-end">Denda</th>
                                </tr>
                            </thead>
                            <tbody id="previewAlatList">
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer" style="border-top: 1px solid var(--gray-200);">
                    <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                    <button type="button" class="btn-primary-custom" onclick="submitForm()">
                        <i class="fas fa-save me-2"></i>Simpan Sekarang
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    
    <script>
        // Initialize Select2
        $('#id_peminjaman').select2({
            theme: 'bootstrap-5',
            width: '100%',
            placeholder: '-- Pilih Peminjaman --'
        });
        
        // Sidebar functionality (sama seperti detail peminjaman)
        $(document).ready(function() {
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
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
        
        let currentAlatData = [];
        let currentLoanId = null;
        
        // Event handler for loan selection
        $('#id_peminjaman').on('change', function() {
            const loanId = $(this).val();
            
            if (loanId) {
                loadLoanDetails(loanId);
            } else {
                $('#loanInfo, #returnDateSection, #alatListSection, #catatanSection, #actionButtons').hide();
                currentAlatData = [];
                currentLoanId = null;
            }
        });
        
        // Function to load loan details via AJAX
        function loadLoanDetails(loanId) {
            showLoading();
            
            $.ajax({
                url: '<?= base_url('admin/returns/getLoanDetails') ?>/' + loanId,
                type: 'GET',
                dataType: 'json',
                timeout: 30000,
                success: function(response) {
                    hideLoading();
                    
                    if (response.success) {
                        currentLoanId = loanId;
                        displayLoanInfo(response.loan);
                        displayAlatList(response.loan.alat_details);
                        
                        $('#loanInfo, #returnDateSection, #alatListSection, #catatanSection, #actionButtons').show();
                        
                        $('#tanggal_dikembalikan').val('<?= date('Y-m-d') ?>');
                        calculateLateFine();
                        calculateTotalAllFines();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Gagal Memuat Data',
                            text: response.message || 'Gagal memuat data peminjaman',
                            confirmButtonColor: '#dc3545'
                        });
                        $('#id_peminjaman').val('').trigger('change');
                    }
                },
                error: function(xhr, status, error) {
                    hideLoading();
                    console.error('AJAX Error:', status, error);
                    
                    let errorMessage = 'Terjadi kesalahan saat memuat data';
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: errorMessage,
                        confirmButtonColor: '#dc3545'
                    });
                    
                    $('#id_peminjaman').val('').trigger('change');
                }
            });
        }
        
        // Display loan information
        function displayLoanInfo(loan) {
            $('#infoNamaPeminjam').text(loan.nama_peminjam);
            $('#infoNisn').text(loan.nisn || '-');
            $('#infoKelas').text(loan.kelas || '-');
            $('#infoTanggalPinjam').text(formatDate(loan.tanggal_pinjam));
            $('#infoJatuhTempo').text(formatDate(loan.tanggal_kembali));
            $('#infoTotalItems').html('<span class="badge" style="background: var(--primary-soft); color: var(--primary-color);">' + loan.total_items + ' Item</span>');
            
            window.dueDate = loan.tanggal_kembali;
            
            if (loan.hari_terlambat > 0) {
                $('#lateFineInfo').removeClass('d-none');
                $('#lateFineAmount').text(formatRupiah(loan.denda_telat));
            } else {
                $('#lateFineInfo').addClass('d-none');
            }
        }
        
        // Display alat list with input fields
        function displayAlatList(alatDetails) {
            currentAlatData = alatDetails;
            
            if (!alatDetails || alatDetails.length === 0) {
                $('#alatListBody').html(`
                    <tr>
                        <td colspan="11" class="text-center text-muted py-4">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            Tidak ada data alat
                        </td>
                    </tr>
                `);
                return;
            }
            
            let html = '';
            let no = 1;
            
            alatDetails.forEach(alat => {
                const jumlah = alat.jumlah;
                const kondisiAwal = alat.kondisi_alat || 'baik';
                const kondisiClass = kondisiAwal === 'baik' ? 'baik' : 
                                     (kondisiAwal === 'rusak_ringan' ? 'rusak_ringan' : 'rusak_berat');
                
                html += `
                    <tr class="alat-row" data-alat-id="${alat.id_alat}" data-jumlah="${jumlah}">
                        <td class="text-center"><strong>${no++}</strong></td>
                        <td>
                            <strong>${escapeHtml(alat.nama_alat)}</strong>
                            <input type="hidden" name="harga_alat_${alat.id_alat}" id="harga_alat_${alat.id_alat}" value="${alat.harga_beli || 0}">
                        </td>
                        <td><span class="badge" style="background: var(--info-soft); color: var(--info-color);">${escapeHtml(alat.nama_kategori || '-')}</span></td>
                        <td class="text-center">
                            <span class="badge" style="background: var(--primary-soft); color: var(--primary-color);" id="jumlah_pinjam_${alat.id_alat}">${jumlah}</span>
                        </td>
                        <td class="text-center">
                            <span class="badge-condition ${kondisiClass}">
                                ${capitalizeFirstLetter(kondisiAwal.replace('_', ' '))}
                            </span>
                        </td>
                        <td class="text-center">
                            <input type="number" class="form-control form-control-sm kondisi-input" 
                                   name="kondisi_baik_${alat.id_alat}" 
                                   id="kondisi_baik_${alat.id_alat}"
                                   data-alat-id="${alat.id_alat}"
                                   data-kondisi="baik"
                                   value="${jumlah}"
                                   min="0" max="${jumlah}"
                                   onchange="validateKondisi(${alat.id_alat}); calculateDamageFine(${alat.id_alat})">
                        </td>
                        <td class="text-center">
                            <input type="number" class="form-control form-control-sm kondisi-input" 
                                   name="kondisi_rusak_ringan_${alat.id_alat}" 
                                   id="kondisi_rusak_ringan_${alat.id_alat}"
                                   data-alat-id="${alat.id_alat}"
                                   data-kondisi="rusak_ringan"
                                   value="0"
                                   min="0" max="${jumlah}"
                                   onchange="validateKondisi(${alat.id_alat}); calculateDamageFine(${alat.id_alat})">
                        </td>
                        <td class="text-center">
                            <input type="number" class="form-control form-control-sm kondisi-input" 
                                   name="kondisi_rusak_berat_${alat.id_alat}" 
                                   id="kondisi_rusak_berat_${alat.id_alat}"
                                   data-alat-id="${alat.id_alat}"
                                   data-kondisi="rusak_berat"
                                   value="0"
                                   min="0" max="${jumlah}"
                                   onchange="validateKondisi(${alat.id_alat}); calculateDamageFine(${alat.id_alat})">
                        </td>
                        <td class="text-center">
                            <input type="number" class="form-control form-control-sm kondisi-input" 
                                   name="kondisi_hilang_${alat.id_alat}" 
                                   id="kondisi_hilang_${alat.id_alat}"
                                   data-alat-id="${alat.id_alat}"
                                   data-kondisi="hilang"
                                   value="0"
                                   min="0" max="${jumlah}"
                                   onchange="validateKondisi(${alat.id_alat}); calculateDamageFine(${alat.id_alat})">
                        </td>
                        <td class="text-end">
                            <span class="denda-kerusakan" id="denda_${alat.id_alat}">Rp 0</span>
                            <input type="hidden" name="denda_kerusakan_${alat.id_alat}" id="denda_input_${alat.id_alat}" value="0">
                            <div class="small text-muted mt-1" id="info_denda_${alat.id_alat}"></div>
                        </td>
                    </tr>
                `;
            });
            
            $('#alatListBody').html(html);
            
            alatDetails.forEach(alat => {
                initializeKondisiInputs(alat.id_alat);
                validateKondisi(alat.id_alat);
                calculateDamageFine(alat.id_alat);
            });
        }
        
        // Initialize kondisi inputs with automatic adjustment
        function initializeKondisiInputs(alatId) {
            const jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
            
            $('#kondisi_baik_' + alatId).attr('max', jumlahPinjam);
            $('#kondisi_rusak_ringan_' + alatId).attr('max', jumlahPinjam);
            $('#kondisi_rusak_berat_' + alatId).attr('max', jumlahPinjam);
            $('#kondisi_hilang_' + alatId).attr('max', jumlahPinjam);
            
            bindKondisiEvents(alatId);
        }
        
        // Bind events for automatic adjustment
        function bindKondisiEvents(alatId) {
            const jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
            
            $('#kondisi_rusak_ringan_' + alatId).on('input', function() {
                const rrValue = parseInt($(this).val()) || 0;
                const rbValue = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
                const hilangValue = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
                
                const otherTotal = rbValue + hilangValue;
                let maxBaik = jumlahPinjam - otherTotal;
                
                if (rrValue > maxBaik) {
                    $(this).val(maxBaik);
                }
                
                const newBaik = jumlahPinjam - (rrValue + rbValue + hilangValue);
                $('#kondisi_baik_' + alatId).val(newBaik >= 0 ? newBaik : 0);
                
                validateKondisi(alatId);
                calculateDamageFine(alatId);
            });
            
            $('#kondisi_rusak_berat_' + alatId).on('input', function() {
                const rbValue = parseInt($(this).val()) || 0;
                const rrValue = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
                const hilangValue = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
                
                const otherTotal = rrValue + hilangValue;
                let maxBaik = jumlahPinjam - otherTotal;
                
                if (rbValue > maxBaik) {
                    $(this).val(maxBaik);
                }
                
                const newBaik = jumlahPinjam - (rrValue + rbValue + hilangValue);
                $('#kondisi_baik_' + alatId).val(newBaik >= 0 ? newBaik : 0);
                
                validateKondisi(alatId);
                calculateDamageFine(alatId);
            });
            
            $('#kondisi_hilang_' + alatId).on('input', function() {
                const hilangValue = parseInt($(this).val()) || 0;
                const rrValue = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
                const rbValue = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
                
                const otherTotal = rrValue + rbValue;
                let maxBaik = jumlahPinjam - otherTotal;
                
                if (hilangValue > maxBaik) {
                    $(this).val(maxBaik);
                }
                
                const newBaik = jumlahPinjam - (rrValue + rbValue + hilangValue);
                $('#kondisi_baik_' + alatId).val(newBaik >= 0 ? newBaik : 0);
                
                validateKondisi(alatId);
                calculateDamageFine(alatId);
            });
            
            $('#kondisi_baik_' + alatId).on('input', function() {
                const baikValue = parseInt($(this).val()) || 0;
                const rrValue = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
                const rbValue = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
                const hilangValue = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
                
                const otherTotal = rrValue + rbValue + hilangValue;
                if (baikValue > jumlahPinjam - otherTotal) {
                    $(this).val(jumlahPinjam - otherTotal);
                }
                
                validateKondisi(alatId);
                calculateDamageFine(alatId);
            });
        }
        
        // Validate kondisi totals
        function validateKondisi(alatId) {
            const jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
            const kondisiBaik = parseInt($('#kondisi_baik_' + alatId).val()) || 0;
            const kondisiRusakRingan = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
            const kondisiRusakBerat = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
            const kondisiHilang = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
            
            const total = kondisiBaik + kondisiRusakRingan + kondisiRusakBerat + kondisiHilang;
            
            if (total !== jumlahPinjam) {
                return false;
            }
            return true;
        }
        
        // Calculate damage fine per alat
        function calculateDamageFine(alatId) {
            const kondisiRusakRingan = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
            const kondisiRusakBerat = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
            const kondisiHilang = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
            const hargaAlat = parseFloat($('#harga_alat_' + alatId).val()) || 0;
            
            const dendaRusakRingan = (hargaAlat * 0.25) * kondisiRusakRingan;
            const dendaRusakBerat = (hargaAlat * 0.7) * kondisiRusakBerat;
            const dendaHilang = hargaAlat * kondisiHilang;
            
            const totalDenda = dendaRusakRingan + dendaRusakBerat + dendaHilang;
            
            $('#denda_' + alatId).text(formatRupiah(totalDenda));
            $('#denda_input_' + alatId).val(totalDenda);
            
            let rincian = [];
            if (kondisiRusakRingan > 0) rincian.push(`RR: ${kondisiRusakRingan} item × 25% = ${formatRupiah(dendaRusakRingan)}`);
            if (kondisiRusakBerat > 0) rincian.push(`RB: ${kondisiRusakBerat} item × 70% = ${formatRupiah(dendaRusakBerat)}`);
            if (kondisiHilang > 0) rincian.push(`Hilang: ${kondisiHilang} item × 100% = ${formatRupiah(dendaHilang)}`);
            
            $('#info_denda_' + alatId).html(rincian.length > 0 ? rincian.join('<br>') : 'Tidak ada denda kerusakan');
            
            calculateTotalAllFines();
        }
        
        // Calculate late fine (3% per day from alat price)
function calculateLateFine() {
    const returnDate = $('#tanggal_dikembalikan').val();
    const dueDate = window.dueDate;
    
    if (!returnDate || !dueDate) return;
    
    const returnDateObj = new Date(returnDate);
    const dueDateObj = new Date(dueDate);
    
    returnDateObj.setHours(0, 0, 0, 0);
    dueDateObj.setHours(0, 0, 0, 0);
    
    const timeDiff = returnDateObj.getTime() - dueDateObj.getTime();
    const daysLate = Math.ceil(timeDiff / (1000 * 3600 * 24));
    
    let totalLateFine = 0;
    let lateFineDetails = [];
    
    if (daysLate > 0) {
        // Loop through all alat to calculate late fine per item
        $('[id^="harga_alat_"]').each(function() {
            const alatId = $(this).attr('id').replace('harga_alat_', '');
            const hargaAlat = parseFloat($(this).val()) || 0;
            const jumlahDipinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
            const namaAlat = $('#nama_alat_' + alatId).text() || 'Alat ' + alatId;
            
            if (hargaAlat > 0 && jumlahDipinjam > 0) {
                // Fine = price × 3% × daysLate × quantity
                const dendaPerAlat = (hargaAlat * 0.03) * daysLate * jumlahDipinjam;
                totalLateFine += dendaPerAlat;
                
                if (dendaPerAlat > 0) {
                    const dendaPerHariPerItem = hargaAlat * 0.03;
                    lateFineDetails.push({
                        nama: namaAlat,
                        jumlah: jumlahDipinjam,
                        harga: hargaAlat,
                        dendaPerHari: dendaPerHariPerItem,
                        totalDenda: dendaPerAlat
                    });
                }
            }
        });
        
        // Build detailed HTML
        let detailHtml = `<div class="small mt-1">
            <strong>Rincian (3% × harga alat × ${daysLate} hari terlambat):</strong><br>`;
        
        for (const detail of lateFineDetails) {
            detailHtml += `• ${detail.nama}: ${formatRupiah(detail.dendaPerHari)}/hari × ${detail.jumlah} item × ${daysLate} hari = ${formatRupiah(detail.totalDenda)}<br>`;
        }
        
        // Show summary
        detailHtml += `<hr class="my-1"><strong>Total Denda Keterlambatan: ${formatRupiah(totalLateFine)}</strong></div>`;
        
        $('#lateFineInfo').removeClass('d-none');
        $('#lateFineInfo').html(`<i class="fas fa-exclamation-triangle text-warning me-1"></i> Terlambat <strong>${daysLate} hari</strong><br>${detailHtml}`);
        $('#totalLateFine').text(formatRupiah(totalLateFine));
        
        // Store late fine value if needed
        $('#total_late_fine_input').val(totalLateFine);
        
    } else {
        $('#lateFineInfo').addClass('d-none');
        $('#totalLateFine').text('Rp 0');
        if ($('#total_late_fine_input').length) $('#total_late_fine_input').val(0);
    }
    
    calculateTotalAllFines();
}
        
        // Calculate total all fines
        function calculateTotalAllFines() {
            let totalDamage = 0;
            
            if (currentAlatData) {
                currentAlatData.forEach(alat => {
                    const denda = parseFloat($('#denda_input_' + alat.id_alat).val()) || 0;
                    totalDamage += denda;
                });
            }
            
            $('#totalDamageFine').text(formatRupiah(totalDamage));
            
            let lateFineText = $('#totalLateFine').text();
            let lateFine = parseFloat(lateFineText.replace(/[^0-9,-]/g, '').replace(',', '.')) || 0;
            
            const totalAll = totalDamage + lateFine;
            $('#totalAllFine').text(formatRupiah(totalAll));
        }
        
        // Preview confirmation
        function previewConfirmation() {
            let isValid = true;
            let errorMessages = [];
            
            if (currentAlatData) {
                currentAlatData.forEach(alat => {
                    if (!validateKondisi(alat.id_alat)) {
                        isValid = false;
                        errorMessages.push(`Alat ${alat.nama_alat}: total kondisi harus sama dengan jumlah pinjam`);
                    }
                });
            }
            
            if (!isValid) {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    html: errorMessages.join('<br>'),
                    confirmButtonColor: '#dc3545'
                });
                return;
            }
            
            $('#previewModal').modal('show');
            
            const loanId = currentLoanId;
            const selectedOption = $('#id_peminjaman option:selected');
            const namaPeminjam = selectedOption.data('peminjam') || '-';
            const returnDate = $('#tanggal_dikembalikan').val();
            const catatan = $('#catatan').val() || '-';
            const totalLateFine = $('#totalLateFine').text();
            const totalDamageFine = $('#totalDamageFine').text();
            const totalAllFine = $('#totalAllFine').text();
            
            $('#previewIdPeminjaman').text('#' + String(loanId).padStart(4, '0'));
            $('#previewNamaPeminjam').text(namaPeminjam);
            $('#previewTanggal').text(returnDate ? formatDate(returnDate) : '-');
            $('#previewDenda').html(`Denda Telat: ${totalLateFine}<br>Denda Kerusakan: ${totalDamageFine}<br><strong>Total: ${totalAllFine}</strong>`);
            $('#previewCatatan').text(catatan);
            
            let previewHtml = '';
            let no = 1;
            
            if (currentAlatData) {
                currentAlatData.forEach(alat => {
                    const kondisiBaik = parseInt($('#kondisi_baik_' + alat.id_alat).val()) || 0;
                    const kondisiRr = parseInt($('#kondisi_rusak_ringan_' + alat.id_alat).val()) || 0;
                    const kondisiRb = parseInt($('#kondisi_rusak_berat_' + alat.id_alat).val()) || 0;
                    const kondisiHilang = parseInt($('#kondisi_hilang_' + alat.id_alat).val()) || 0;
                    const denda = parseFloat($('#denda_input_' + alat.id_alat).val()) || 0;
                    
                    let kondisiParts = [];
                    if (kondisiBaik > 0) kondisiParts.push(`Baik: ${kondisiBaik}`);
                    if (kondisiRr > 0) kondisiParts.push(`RR: ${kondisiRr}`);
                    if (kondisiRb > 0) kondisiParts.push(`RB: ${kondisiRb}`);
                    if (kondisiHilang > 0) kondisiParts.push(`Hilang: ${kondisiHilang}`);
                    
                    const kondisiText = kondisiParts.join(', ') || 'Semua baik';
                    const dendaText = denda > 0 ? formatRupiah(denda) : '-';
                    
                    previewHtml += `
                        <tr>
                            <td class="text-center">${no++}</td>
                            <td>${escapeHtml(alat.nama_alat)}</td>
                            <td class="text-center">${alat.jumlah}</td>
                            <td>${capitalizeFirstLetter((alat.kondisi_alat || 'baik').replace('_', ' '))}</td>
                            <td>${kondisiText}</td>
                            <td class="text-end">${dendaText}</td>
                        </tr>
                    `;
                });
            }
            
            $('#previewAlatList').html(previewHtml || '<tr><td colspan="6" class="text-center">Tidak ada data</td></tr>');
        }
        
        // Submit form
        function submitForm() {
            $('#returnForm').submit();
        }
        
        // Form submit handler
        $('#returnForm').on('submit', function(e) {
            let isValid = true;
            
            if (currentAlatData) {
                currentAlatData.forEach(alat => {
                    if (!validateKondisi(alat.id_alat)) {
                        isValid = false;
                    }
                });
            }
            
            if (!isValid) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    text: 'Mohon periksa kembali input kondisi alat. Total harus sama dengan jumlah yang dipinjam.',
                    confirmButtonColor: '#dc3545'
                });
                return false;
            }
            
            showLoading();
            return true;
        });
        
        // Utility functions
        function formatRupiah(angka) {
            if (angka === 0 || !angka) return 'Rp 0';
            return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }
        
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', { day: '2-digit', month: '2-digit', year: 'numeric' });
        }
        
        function capitalizeFirstLetter(string) {
            if (!string) return '';
            return string.charAt(0).toUpperCase() + string.slice(1);
        }
        
        function escapeHtml(text) {
            if (!text) return '';
            const div = document.createElement('div');
            div.textContent = text;
            return div.innerHTML;
        }
        
        function showLoading() {
            $('#loadingOverlay').fadeIn();
        }
        
        function hideLoading() {
            $('#loadingOverlay').fadeOut();
        }
    </script>
</body>
</html>