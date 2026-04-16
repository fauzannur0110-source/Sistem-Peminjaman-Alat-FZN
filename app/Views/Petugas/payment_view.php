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
            text-decoration: none;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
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

        /* Payment Card */
        .payment-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .payment-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-200);
            background: var(--primary-soft);
        }

        .payment-header h2 {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 4px;
        }

        .payment-header p {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin-bottom: 0;
        }

        .payment-body {
            padding: 24px;
        }

        /* Info Section */
        .info-section {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid var(--gray-200);
        }

        .info-section h5 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 16px;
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
            font-size: 0.85rem;
        }

        .info-value {
            font-weight: 500;
            color: var(--gray-800);
            font-size: 0.85rem;
        }

        /* Amount Cards */
        .amount-card {
            background: var(--warning-soft);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }

        .amount-label {
            font-size: 0.8rem;
            color: var(--warning-color);
            margin-bottom: 8px;
            font-weight: 500;
        }

        .amount-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--warning-color);
        }

        .amount-value small {
            font-size: 0.9rem;
        }

        .remaining-card {
            background: var(--success-soft);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }

        .remaining-label {
            font-size: 0.8rem;
            color: var(--success-color);
            margin-bottom: 8px;
            font-weight: 500;
        }

        .remaining-value {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--success-color);
        }

        /* Status Badges */
        .status-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .badge-lunas {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-sebagian {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .badge-belum {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        /* Form Styles */
        .payment-form {
            margin-top: 24px;
        }

        .payment-form h5 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .form-label .text-danger {
            color: var(--danger-color);
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 1px solid var(--gray-200);
            padding: 10px 14px;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
        }

        .input-group-text {
            background: var(--gray-100);
            border: 1px solid var(--gray-200);
            border-radius: 10px 0 0 10px;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .btn-payment {
            background: var(--success-color);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.9rem;
            width: 100%;
            transition: var(--transition);
        }

        .btn-payment:hover {
            background: #0ca678;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Payment History */
        .payment-history {
            margin-top: 24px;
            border-top: 1px solid var(--gray-200);
            padding-top: 24px;
        }

        .payment-history h4 {
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 16px;
        }

        .history-item {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .history-item:hover {
            border-color: var(--primary-light);
            transform: translateX(4px);
        }

        .history-date {
            font-size: 0.75rem;
            color: var(--gray-600);
            margin-bottom: 5px;
        }

        .history-amount {
            font-weight: 600;
            font-size: 1rem;
            color: var(--success-color);
        }

        .history-method {
            font-size: 0.75rem;
            color: var(--gray-600);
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

        /* Loading Overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            display: none;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 3px solid var(--gray-200);
            border-top: 3px solid var(--primary-color);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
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
            }
            
            .payment-body {
                padding: 16px;
            }
            
            .amount-value, .remaining-value {
                font-size: 1.4rem;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
        }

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
                <h1>Pembayaran Denda</h1>
                <p>Proses pembayaran denda keterlambatan dan kerusakan alat</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('petugas/returns') ?>" class="btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
        
        <!-- Payment Card -->
        <div class="payment-card" data-aos="fade-up">
            <div class="payment-header">
                <h2><i class="fas fa-money-bill-wave me-2"></i> Pembayaran Denda</h2>
                <p>ID Pengembalian: #<?= str_pad($payment->id_pengembalian, 4, '0', STR_PAD_LEFT) ?></p>
            </div>
            
            <div class="payment-body">
                <!-- Informasi Peminjam -->
                <div class="info-section">
                    <h5><i class="fas fa-user me-2"></i> Informasi Peminjam</h5>
                    <div class="info-row">
                        <span class="info-label">Nama Peminjam</span>
                        <span class="info-value"><?= $payment->nama_peminjam ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">NISN</span>
                        <span class="info-value"><?= $payment->nisn ?? '-' ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">Kelas</span>
                        <span class="info-value"><?= $payment->kelas ?? '-' ?></span>
                    </div>
                    <div class="info-row">
                        <span class="info-label">No. HP</span>
                        <span class="info-value"><?= $payment->no_hp ?? '-' ?></span>
                    </div>
                </div>
                
                <!-- Detail Denda -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="amount-card">
                            <div class="amount-label">Total Denda</div>
                            <div class="amount-value">
                                Rp <?= number_format($payment->total_denda, 0, ',', '.') ?>
                            </div>
                            <small class="text-muted mt-2 d-block">
                                <i class="fas fa-info-circle me-1"></i>
                                Denda Telat: Rp <?= number_format($payment->denda_telat, 0, ',', '.') ?> + 
                                Denda Kerusakan: Rp <?= number_format($payment->total_denda - $payment->denda_telat, 0, ',', '.') ?>
                            </small>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="remaining-card">
                            <div class="remaining-label">Sisa Denda</div>
                            <div class="remaining-value">
                                Rp <?= number_format($payment->sisa_denda, 0, ',', '.') ?>
                            </div>
                            <div class="mt-2">
                                <?php if ($payment->status_pembayaran == 'lunas'): ?>
                                    <span class="status-badge badge-lunas"><i class="fas fa-check-circle me-1"></i> LUNAS</span>
                                <?php elseif ($payment->status_pembayaran == 'sebagian'): ?>
                                    <span class="status-badge badge-sebagian"><i class="fas fa-clock me-1"></i> SEBAGIAN</span>
                                <?php else: ?>
                                    <span class="status-badge badge-belum"><i class="fas fa-hourglass me-1"></i> BELUM DIBAYAR</span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Form Pembayaran -->
                <?php if ($payment->sisa_denda > 0): ?>
                <div class="payment-form">
                    <h5><i class="fas fa-credit-card me-2"></i> Form Pembayaran</h5>
                    <form id="paymentForm" action="<?= base_url('petugas/returns/processPayment/' . $payment->id_pengembalian) ?>" method="post">
                        <?= csrf_field() ?>
                        <div class="form-group">
                            <label class="form-label">Jumlah Dibayar <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" class="form-control" id="jumlah_dibayar" name="jumlah_dibayar" 
                                       placeholder="Masukkan jumlah pembayaran" min="1000" max="<?= $payment->sisa_denda ?>" step="1000" required>
                            </div>
                            <small class="text-muted">Maksimal: Rp <?= number_format($payment->sisa_denda, 0, ',', '.') ?></small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Metode Pembayaran <span class="text-danger">*</span></label>
                            <select class="form-select" id="metode_pembayaran" name="metode_pembayaran" required>
                                <option value="">Pilih Metode</option>
                                <option value="tunai">Tunai</option>
                                <option value="transfer">Transfer Bank</option>
                                <option value="online">E-Wallet / QRIS</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Keterangan</label>
                            <textarea class="form-control" name="keterangan" rows="3" placeholder="Catatan pembayaran (opsional)"></textarea>
                        </div>
                        
                        <button type="submit" class="btn-payment" id="submitPayment">
                            <i class="fas fa-check-circle me-2"></i> Proses Pembayaran
                        </button>
                    </form>
                </div>
                <?php endif; ?>
                
                <!-- Riwayat Pembayaran -->
                <?php if (!empty($payment->payment_history)): ?>
                <div class="payment-history">
                    <h4><i class="fas fa-history me-2"></i> Riwayat Pembayaran</h4>
                    <?php foreach ($payment->payment_history as $history): ?>
                    <div class="history-item">
                        <div class="d-flex justify-content-between align-items-start">
                            <div>
                                <div class="history-date">
                                    <i class="far fa-calendar-alt me-1"></i> <?= date('d/m/Y H:i:s', strtotime($history->created_at)) ?>
                                </div>
                                <div class="history-amount">
                                    Rp <?= number_format($history->jumlah_dibayar, 0, ',', '.') ?>
                                </div>
                                <div class="history-method mt-1">
                                    <i class="fas fa-<?= $history->metode_pembayaran == 'tunai' ? 'money-bill-wave' : ($history->metode_pembayaran == 'transfer' ? 'university' : 'mobile-alt') ?> me-1"></i>
                                    <?= ucfirst($history->metode_pembayaran) ?>
                                </div>
                            </div>
                            <div>
                                <span class="status-badge <?= $history->status == 'lunas' ? 'badge-lunas' : 'badge-sebagian' ?>">
                                    <?= ucfirst($history->status) ?>
                                </span>
                            </div>
                        </div>
                        <?php if ($history->keterangan): ?>
                        <div class="mt-2">
                            <small class="text-muted"><i class="fas fa-comment me-1"></i> <?= $history->keterangan ?></small>
                        </div>
                        <?php endif; ?>
                        <div class="mt-1">
                            <small class="text-muted">Dibayar oleh: <?= $history->dibayar_oleh ?? '-' ?></small>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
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
            offset: 50
        });
        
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
            
            // Auto update time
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
            
            // Handle payment form submission
            $('#paymentForm').on('submit', function(e) {
                e.preventDefault();
                
                const jumlah = parseInt($('#jumlah_dibayar').val());
                const max = parseInt($('#jumlah_dibayar').attr('max'));
                const metode = $('#metode_pembayaran').val();
                
                if (!jumlah || jumlah <= 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Jumlah pembayaran harus diisi dengan benar'
                    });
                    return;
                }
                
                if (jumlah > max) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Jumlah pembayaran melebihi sisa denda'
                    });
                    return;
                }
                
                if (!metode) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Pilih metode pembayaran'
                    });
                    return;
                }
                
                Swal.fire({
                    title: 'Konfirmasi Pembayaran',
                    text: `Apakah Anda yakin ingin memproses pembayaran sebesar Rp ${new Intl.NumberFormat('id-ID').format(jumlah)}?`,
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#10b981',
                    cancelButtonColor: '#ef4444',
                    confirmButtonText: 'Ya, Proses',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        $('#loadingOverlay').show();
                        
                        $.ajax({
                            url: $(this).attr('action'),
                            type: 'POST',
                            data: $(this).serialize(),
                            dataType: 'json',
                            success: function(response) {
                                $('#loadingOverlay').hide();
                                if (response.success) {
                                    Swal.fire({
                                        icon: 'success',
                                        title: 'Berhasil!',
                                        text: response.message,
                                        timer: 2000,
                                        showConfirmButton: false
                                    }).then(() => {
                                        window.location.href = response.redirect;
                                    });
                                } else {
                                    Swal.fire({
                                        icon: 'error',
                                        title: 'Gagal!',
                                        text: response.message
                                    });
                                }
                            },
                            error: function(xhr) {
                                $('#loadingOverlay').hide();
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error!',
                                    text: 'Terjadi kesalahan pada server'
                                });
                            }
                        });
                    }
                });
            });
            
            // Format currency input
            $('#jumlah_dibayar').on('input', function() {
                let val = $(this).val();
                if (val < 0) $(this).val(0);
                if (val > $(this).attr('max')) $(this).val($(this).attr('max'));
            });
        });
    </script>
</body>
</html>