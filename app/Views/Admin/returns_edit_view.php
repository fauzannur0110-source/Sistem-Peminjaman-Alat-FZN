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

        .btn-outline-primary-custom:hover {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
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

        /* Info Box */
        .info-section {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid var(--gray-200);
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--gray-600);
            font-weight: 500;
            font-size: 0.9rem;
        }

        .info-value {
            font-weight: 600;
            color: var(--gray-800);
            font-size: 0.95rem;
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
            border-radius: 10px;
            border: 1px solid var(--gray-200);
            padding: 10px 14px;
            transition: var(--transition);
            font-size: 0.95rem;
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
            border: 1px solid var(--gray-200);
        }

        .items-table {
            width: 100%;
            background: var(--white);
            border-collapse: collapse;
            min-width: 1000px;
        }

        .items-table th {
            background: var(--gray-50);
            padding: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-800);
            text-align: center;
            border-bottom: 2px solid var(--gray-200);
            vertical-align: middle;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
        }

        .items-table tbody tr:hover {
            background: var(--gray-50);
        }

        /* Badge Styles */
        .badge-condition {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-condition.baik { background: var(--success-soft); color: var(--success-color); }
        .badge-condition.rusak_ringan { background: var(--warning-soft); color: var(--warning-color); }
        .badge-condition.rusak_berat { background: var(--danger-soft); color: var(--danger-color); }

        .bg-success-light { background: var(--success-soft) !important; }
        .bg-warning-light { background: var(--warning-soft) !important; }
        .bg-danger-light { background: var(--danger-soft) !important; }
        .bg-dark-light { background: var(--gray-200) !important; }

        .kondisi-input {
            width: 100%;
            text-align: center;
            padding: 6px 8px;
            font-size: 0.85rem;
        }

        .denda-kerusakan {
            font-weight: 600;
            color: var(--danger-color);
            display: block;
            text-align: right;
            font-size: 0.85rem;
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
            padding-top: 20px;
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
            
            .quick-actions {
                width: 100%;
            }
            
            .quick-actions a {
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
            
            .info-row {
                flex-direction: column;
                gap: 5px;
            }
            
            .info-value {
                text-align: left;
            }
            
            .form-actions .d-flex {
                flex-direction: column;
                gap: 10px;
            }
            
            .form-actions .btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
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
                <h1>Edit Pengembalian</h1>
                <p>Form untuk mengubah data pengembalian #<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/returns') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Pengembalian
                </a>
            </div>
        </div>
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>
                <?= session()->getFlashdata('error') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <ul class="mb-0">
                    <?php foreach (session()->getFlashdata('errors') as $error): ?>
                        <li><?= $error ?></li>
                    <?php endforeach; ?>
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <!-- Form Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i>
                    Form Edit Pengembalian
                </h3>
                <span class="badge bg-primary">Edit Data</span>
            </div>
            <div class="card-body">
                <form id="returnForm" action="<?= base_url('admin/returns/update/' . $return['id_pengembalian']) ?>" method="post">
                    <?= csrf_field() ?>
                    <input type="hidden" name="_method" value="PUT">
                    <input type="hidden" name="id_peminjaman" value="<?= $return['id_peminjaman'] ?>">
                    
                    <!-- Informasi Peminjaman -->
                    <div class="info-section">
                        <h5 class="mb-3"><i class="fas fa-user-circle me-2" style="color: var(--primary-color);"></i> Informasi Peminjaman Terkait</h5>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="info-row">
                                    <span class="info-label">ID Peminjaman</span>
                                    <span class="info-value">#<?= str_pad($loan['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Nama Peminjam</span>
                                    <span class="info-value"><?= htmlspecialchars($loan['nama_peminjam']) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">NISN/NIP</span>
                                    <span class="info-value"><?= $loan['nisn'] ?? '-' ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="info-row">
                                    <span class="info-label">Tanggal Pinjam</span>
                                    <span class="info-value"><?= date('d/m/Y', strtotime($loan['tanggal_pinjam'])) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Jatuh Tempo</span>
                                    <span class="info-value"><?= date('d/m/Y', strtotime($loan['tanggal_kembali'])) ?></span>
                                </div>
                                <div class="info-row">
                                    <span class="info-label">Total Item</span>
                                    <span class="info-value"><span class="badge bg-primary"><?= $loan['total_items'] ?> Item</span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tanggal Dikembalikan -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-6">
                            <label for="tanggal_dikembalikan" class="form-label required">
                                <i class="fas fa-calendar-check me-2 text-success"></i>
                                Tanggal Dikembalikan
                            </label>
                            <input type="date" class="form-control" id="tanggal_dikembalikan" 
                                   name="tanggal_dikembalikan" value="<?= date('Y-m-d', strtotime($return['tanggal_dikembalikan'])) ?>" required
                                   onchange="calculateLateFine()">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Tanggal saat alat dikembalikan
                            </small>
                            <div id="lateFineInfo" class="mt-2 p-2 bg-light rounded d-none">
                                <span class="text-danger">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    Denda keterlambatan: <strong id="lateFineAmount">Rp 0</strong>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Daftar Alat -->
                    <div class="mb-4">
                        <label class="form-label">
                            <i class="fas fa-boxes me-2 text-success"></i>
                            Daftar Alat yang Dikembalikan
                        </label>
                        <div class="table-responsive">
                            <table class="items-table">
                                <thead>
                                    <tr>
                                        <th width="5%" rowspan="2">No</th>
                                        <th width="25%" rowspan="2">Nama Alat</th>
                                        <th width="10%" rowspan="2">Kategori</th>
                                        <th width="8%" rowspan="2">Jumlah Pinjam</th>
                                        <th width="10%" rowspan="2">Kondisi Awal</th>
                                        <th colspan="4" class="text-center">Kondisi Kembali (Distribusi Jumlah)</th>
                                        <th width="12%" rowspan="2">Denda Kerusakan</th>
                                    </tr>
                                    <tr>
                                        <th class="bg-success-light">Baik</th>
                                        <th class="bg-warning-light">Rusak Ringan</th>
                                        <th class="bg-danger-light">Rusak Berat</th>
                                        <th class="bg-dark-light">Hilang</th>
                                    </tr>
                                </thead>
                                <tbody id="alatListBody">
                                    <?php $no = 1; foreach($return_details as $alat): 
                                        $kondisiAwal = $alat['kondisi_alat'] ?? 'baik';
                                        $kondisiClass = $kondisiAwal === 'baik' ? 'baik' : ($kondisiAwal === 'rusak_ringan' ? 'rusak_ringan' : 'rusak_berat');
                                    ?>
                                    <tr class="alat-row" data-alat-id="<?= $alat['id_alat'] ?>">
                                        <td><strong><?= $no++ ?></strong></td>
                                        <td>
                                            <strong><?= htmlspecialchars($alat['nama_alat']) ?></strong>
                                            <input type="hidden" name="harga_alat_<?= $alat['id_alat'] ?>" id="harga_alat_<?= $alat['id_alat'] ?>" value="<?= $alat['harga_beli'] ?? 0 ?>">
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?= htmlspecialchars($alat['nama_kategori'] ?? '-') ?></span>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge bg-primary jumlah-pinjam" id="jumlah_pinjam_<?= $alat['id_alat'] ?>"><?= $alat['jumlah'] ?></span>
                                        </td>
                                        <td>
                                            <span class="badge-condition <?= $kondisiClass ?>">
                                                <?= ucwords(str_replace('_', ' ', $kondisiAwal)) ?>
                                            </span>
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm kondisi-input kondisi-baik" 
                                                   name="kondisi_baik_<?= $alat['id_alat'] ?>" 
                                                   id="kondisi_baik_<?= $alat['id_alat'] ?>"
                                                   value="<?= $alat['kondisi_baik'] ?>"
                                                   min="0" max="<?= $alat['jumlah'] ?>"
                                                   onchange="validateKondisi(<?= $alat['id_alat'] ?>); calculateDamageFine(<?= $alat['id_alat'] ?>)">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm kondisi-input kondisi-rusak-ringan" 
                                                   name="kondisi_rusak_ringan_<?= $alat['id_alat'] ?>" 
                                                   id="kondisi_rusak_ringan_<?= $alat['id_alat'] ?>"
                                                   value="<?= $alat['kondisi_rusak_ringan'] ?>"
                                                   min="0" max="<?= $alat['jumlah'] ?>"
                                                   onchange="validateKondisi(<?= $alat['id_alat'] ?>); calculateDamageFine(<?= $alat['id_alat'] ?>)">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm kondisi-input kondisi-rusak-berat" 
                                                   name="kondisi_rusak_berat_<?= $alat['id_alat'] ?>" 
                                                   id="kondisi_rusak_berat_<?= $alat['id_alat'] ?>"
                                                   value="<?= $alat['kondisi_rusak_berat'] ?>"
                                                   min="0" max="<?= $alat['jumlah'] ?>"
                                                   onchange="validateKondisi(<?= $alat['id_alat'] ?>); calculateDamageFine(<?= $alat['id_alat'] ?>)">
                                        </td>
                                        <td>
                                            <input type="number" class="form-control form-control-sm kondisi-input kondisi-hilang" 
                                                   name="kondisi_hilang_<?= $alat['id_alat'] ?>" 
                                                   id="kondisi_hilang_<?= $alat['id_alat'] ?>"
                                                   value="<?= $alat['kondisi_hilang'] ?>"
                                                   min="0" max="<?= $alat['jumlah'] ?>"
                                                   onchange="validateKondisi(<?= $alat['id_alat'] ?>); calculateDamageFine(<?= $alat['id_alat'] ?>)">
                                        </td>
                                        <td>
                                            <span class="denda-kerusakan" id="denda_<?= $alat['id_alat'] ?>">Rp 0</span>
                                            <input type="hidden" name="denda_kerusakan_<?= $alat['id_alat'] ?>" id="denda_input_<?= $alat['id_alat'] ?>" value="0">
                                            <div class="small text-muted mt-1" id="info_denda_<?= $alat['id_alat'] ?>"></div>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Summary -->
                        <div class="mt-3">
                            <table class="table table-sm" style="width: auto; margin-left: auto;">
                                <tr>
                                    <td class="text-end"><strong>Total Denda Kerusakan:</strong></td>
                                    <td><strong id="totalDamageFine" class="text-danger">Rp 0</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-end"><strong>Denda Keterlambatan:</strong></td>
                                    <td><strong id="totalLateFine" class="text-danger">Rp 0</strong></td>
                                </tr>
                                <tr>
                                    <td class="text-end"><strong>Total Denda Keseluruhan:</strong></td>
                                    <td><strong id="totalAllFine" class="text-danger">Rp 0</strong></td>
                                </tr>
                            </table>
                        </div>
                        
                        <small class="text-muted mt-2 d-block">
                            <i class="fas fa-info-circle me-1"></i>
                            Pastikan total jumlah per kondisi sama dengan jumlah yang dipinjam. 
                            Denda kerusakan: Rusak Ringan (25% harga), Rusak Berat (70% harga), Hilang (100% harga)
                        </small>
                    </div>
                    
                    <!-- Catatan -->
                    <div class="mb-4">
                        <label for="catatan" class="form-label">
                            <i class="fas fa-sticky-note me-2 text-success"></i>
                            Catatan (Opsional)
                        </label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="3" 
                                  placeholder="Masukkan catatan tambahan jika diperlukan..."><?= htmlspecialchars($return['catatan'] ?? '') ?></textarea>
                    </div>
                    
                    <!-- Action Buttons -->
                    <div class="form-actions">
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="<?= base_url('admin/returns') ?>" class="btn-outline-primary-custom">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                            <button type="submit" class="btn-primary-custom" id="submitBtn">
                                <i class="fas fa-save me-2"></i> Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
    // Sidebar functionality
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
    
    // Data from PHP
    let currentAlatData = <?= json_encode($return_details) ?>;
    window.dueDate = '<?= $loan['tanggal_kembali'] ?>';

    // Initialize existing rows calculations
    $(document).ready(function() {
        currentAlatData.forEach(alat => {
            initializeKondisiInputs(alat.id_alat);
            validateKondisi(alat.id_alat);
            calculateDamageFine(alat.id_alat);
        });
        calculateLateFine();
    });
    
    // Initialize kondisi inputs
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
            if (rrValue > maxBaik) $(this).val(maxBaik);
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
            if (rbValue > maxBaik) $(this).val(maxBaik);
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
            if (hilangValue > maxBaik) $(this).val(maxBaik);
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
            if (baikValue > jumlahPinjam - otherTotal) $(this).val(jumlahPinjam - otherTotal);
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
        return total === jumlahPinjam;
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
    
    // Calculate late fine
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
        
        let lateFine = 0;
        if (daysLate > 0) {
            lateFine = daysLate * 5000;
            $('#lateFineInfo').removeClass('d-none');
            $('#lateFineInfo').html('<span class="text-danger"><i class="fas fa-exclamation-triangle me-1"></i>Terlambat <strong>' + daysLate + ' hari</strong> × Rp 5.000 = ' + formatRupiah(lateFine) + '</span>');
            $('#totalLateFine').text(formatRupiah(lateFine));
        } else {
            $('#lateFineInfo').addClass('d-none');
            $('#totalLateFine').text('Rp 0');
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
    
    // Form submit validation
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
                text: 'Mohon periksa kembali input kondisi alat. Total distribusi kondisi harus sama dengan jumlah yang dipinjam.',
                confirmButtonColor: '#ef4444'
            });
            return false;
        }
        
        $('#loadingOverlay').fadeIn();
        return true;
    });
    
    // Format Rupiah
    function formatRupiah(angka) {
        if (angka === 0 || !angka) return 'Rp 0';
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    }
    </script>
</body>
</html>