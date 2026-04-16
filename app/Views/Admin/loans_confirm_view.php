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
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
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

        /* Table */
        .table-tools {
            width: 100%;
            border-collapse: collapse;
        }

        .table-tools thead th {
            background: var(--gray-50);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 12px;
            border-bottom: 1px solid var(--gray-200);
        }

        .table-tools tbody td {
            padding: 12px;
            vertical-align: middle;
            font-size: 0.9rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .table-tools tbody tr:hover {
            background: var(--gray-50);
        }

        /* Number input */
        .jumlah-input {
            width: 100px;
            text-align: center;
        }

        .original-qty {
            font-size: 0.8rem;
            color: var(--gray-600);
            margin-top: 4px;
        }

        .stock-warning {
            font-size: 0.75rem;
            color: var(--danger-color);
            margin-top: 4px;
        }

        .stock-info {
            font-size: 0.75rem;
            color: var(--success-color);
            margin-top: 4px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 12px;
            margin-top: 24px;
            flex-wrap: wrap;
        }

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
            gap: 8px;
            text-decoration: none;
        }

        .btn-outline-secondary:hover {
            background: var(--gray-50);
            border-color: var(--gray-300);
            color: var(--gray-800);
        }

        .btn-danger-custom {
            background: var(--danger-color);
            border: none;
            color: white;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.95rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-danger-custom:hover {
            background: #dc2626;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        /* Info Box */
        .info-box {
            background: var(--primary-soft);
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 24px;
            border-left: 3px solid var(--primary-color);
        }

        .info-box i {
            color: var(--primary-color);
            margin-right: 8px;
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
                padding: 16px;
            }
            
            .card-header,
            .card-body {
                padding: 16px;
            }
            
            .table-tools {
                display: block;
                overflow-x: auto;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .btn-primary-custom,
            .btn-outline-secondary,
            .btn-danger-custom {
                width: 100%;
                justify-content: center;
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
                <a href="<?= base_url('admin/loans') ?>" class="nav-link active" data-tooltip="Peminjaman">
                    <i class="fas fa-hand-holding"></i>
                    <span>Peminjaman</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('admin/pickup') ?>" class="nav-link" data-tooltip="Pengambilan Barang">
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
                <h1>Konfirmasi Peminjaman</h1>
                <p>Atur jumlah alat yang akan disetujui oleh admin</p>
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
        
        <form action="<?= base_url('admin/loans/processApproval/' . $loan['id_peminjaman']) ?>" method="POST" id="confirmForm">
            <?= csrf_field() ?>
            
            <!-- Info Box -->
            <div class="info-box">
                <i class="fas fa-info-circle"></i>
                <strong>Informasi:</strong> Anda dapat mengubah jumlah alat yang akan disetujui. 
                Jumlah yang tidak disetujui akan secara otomatis dikembalikan ke stok.
                <br><small class="text-muted mt-1 d-block">* Sistem akan mengecek ketersediaan stok secara real-time</small>
            </div>
            
            <!-- Loan Info Card -->
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt"></i>
                        Informasi Peminjaman
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>ID Peminjaman</strong></td>
                                    <td>: #<?= str_pad($loan['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Peminjam</strong></td>
                                    <td>: <?= htmlspecialchars($loan['nama_peminjam'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Username</strong></td>
                                    <td>: <?= htmlspecialchars($loan['username'] ?? '-') ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email</strong></td>
                                    <td>: <?= htmlspecialchars($loan['email'] ?? '-') ?></td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <table class="table table-borderless">
                                <tr>
                                    <td width="150"><strong>Tanggal Pinjam</strong></td>
                                    <td>: <?= isset($loan['tanggal_pinjam']) ? date('d/m/Y', strtotime($loan['tanggal_pinjam'])) : '-' ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal Kembali</strong></td>
                                    <td>: <?= isset($loan['tanggal_kembali']) ? date('d/m/Y', strtotime($loan['tanggal_kembali'])) : '-' ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Durasi</strong></td>
                                    <td>: <?php 
                                        $date1 = new DateTime($loan['tanggal_pinjam']);
                                        $date2 = new DateTime($loan['tanggal_kembali']);
                                        echo $date1->diff($date2)->days . ' hari';
                                    ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Status</strong></td>
                                    <td>: 
                                        <span class="status-badge badge-menunggu">
                                            <i class="fas fa-circle"></i> Menunggu Konfirmasi
                                        </span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Tools List Card -->
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-tools"></i>
                        Daftar Alat yang Dipinjam
                    </h3>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table-tools">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Alat</th>
                                    <th>Kategori</th>
                                    <th>Stok Tersedia</th>
                                    <th>Jumlah Diajukan</th>
                                    <th>Jumlah Disetujui</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $no = 1; ?>
                                <?php foreach ($loan['details'] as $detail): 
                                    $max_approve = min($detail['jumlah'], $detail['stock_available'] ?? $detail['jumlah']);
                                ?>
                                <tr data-id="<?= $detail['id_detail'] ?>" data-max="<?= $max_approve ?>">
                                    <td><?= $no++ ?></td>
                                    <td>
                                        <strong><?= htmlspecialchars($detail['nama_alat']) ?></strong>
                                    </td>
                                    <td><?= htmlspecialchars($detail['nama_kategori'] ?? '-') ?></td>
                                    <td>
                                        <span class="badge" style="background: <?= ($detail['stock_available'] ?? 0) > 0 ? '#d1fae5' : '#fee2e2'; ?>; color: <?= ($detail['stock_available'] ?? 0) > 0 ? '#10b981' : '#ef4444'; ?>;">
                                            <?= number_format($detail['stock_available'] ?? 0) ?> unit
                                        </span>
                                        <small class="d-block text-muted">(Total: <?= number_format($detail['total_stok'] ?? 0) ?> | Dipinjam: <?= number_format($detail['borrowed'] ?? 0) ?>)</small>
                                    </td>
                                    <td class="text-center">
                                        <strong><?= $detail['jumlah'] ?> unit</strong>
                                    </td>
                                    <td>
                                        <input type="number" 
                                               name="approved_jumlah[<?= $detail['id_detail'] ?>]" 
                                               class="form-control jumlah-input"
                                               value="<?= min($detail['jumlah'], $detail['stock_available'] ?? $detail['jumlah']) ?>"
                                               min="0"
                                               max="<?= $detail['jumlah'] ?>"
                                               data-original="<?= $detail['jumlah'] ?>"
                                               data-stock="<?= $detail['stock_available'] ?? 0 ?>"
                                               onchange="validateJumlah(this, <?= $detail['jumlah'] ?>, <?= $detail['stock_available'] ?? 0 ?>)">
                                        <div class="original-qty">
                                            <small>Diajukan: <?= $detail['jumlah'] ?> unit</small>
                                        </div>
                                        <?php if (($detail['stock_available'] ?? 0) < $detail['jumlah']): ?>
                                            <div class="stock-warning">
                                                <i class="fas fa-exclamation-triangle"></i> Stok tidak mencukupi! Tersedia: <?= $detail['stock_available'] ?? 0 ?> unit
                                            </div>
                                        <?php else: ?>
                                            <div class="stock-info">
                                                <i class="fas fa-check-circle"></i> Stok mencukupi
                                            </div>
                                        <?php endif; ?>
                                        <div class="stock-warning" id="warning-<?= $detail['id_detail'] ?>" style="display: none;">
                                            <i class="fas fa-exclamation-triangle"></i> Melebihi stok!
                                        </div>
                                     </td>
                                 </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Rejection Reason Card -->
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-comment"></i>
                        Catatan Penolakan (Opsional)
                    </h3>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Alasan Penolakan / Catatan</label>
                        <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Isikan alasan jika ada alat yang tidak disetujui atau jika ingin memberikan catatan kepada peminjam..."></textarea>
                        <small class="text-muted">Catatan ini akan terlihat oleh peminjam.</small>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="action-buttons">
                <button type="submit" name="action" value="approve" class="btn-primary-custom" id="btnApprove">
                    <i class="fas fa-check-circle"></i> Setujui Peminjaman
                </button>
                <button type="button" name="action" value="reject_all" class="btn-danger-custom" id="btnRejectAll">
                    <i class="fas fa-times-circle"></i> Tolak Semua
                </button>
                <a href="<?= base_url('admin/loans') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> Kembali
                </a>
            </div>
        </form>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Halaman Konfirmasi Peminjaman (Admin)</small>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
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
        
        // Validate jumlah input
        function validateJumlah(input, originalQty, availableStock) {
            let value = parseInt(input.value) || 0;
            const maxQty = Math.min(originalQty, availableStock);
            
            if (value < 0) {
                input.value = 0;
                value = 0;
            }
            
            if (value > originalQty) {
                input.value = originalQty;
                value = originalQty;
                Swal.fire({
                    icon: 'warning',
                    title: 'Perhatian',
                    text: 'Jumlah yang disetujui tidak boleh melebihi jumlah yang diajukan!',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            }
            
            if (value > availableStock) {
                input.value = availableStock;
                value = availableStock;
                $('#warning-' + $(input).closest('tr').data('id')).show();
                Swal.fire({
                    icon: 'warning',
                    title: 'Stok Tidak Cukup',
                    text: 'Stok yang tersedia hanya ' + availableStock + ' unit!',
                    toast: true,
                    position: 'top-end',
                    showConfirmButton: false,
                    timer: 3000
                });
            } else {
                $('#warning-' + $(input).closest('tr').data('id')).hide();
            }
        }
        
        // Confirm reject all
        $('#btnRejectAll').click(function() {
            Swal.fire({
                title: 'Tolak Semua?',
                text: 'Anda yakin ingin menolak seluruh peminjaman ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Tolak Semua!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $('#loadingOverlay').show();
                    $('#confirmForm').append('<input type="hidden" name="action" value="reject_all">');
                    $('#confirmForm').submit();
                }
            });
        });
        
        // Form submit validation
        $('#confirmForm').on('submit', function(e) {
            let hasApproval = false;
            
            $('.jumlah-input').each(function() {
                if (parseInt($(this).val()) > 0) {
                    hasApproval = true;
                }
            });
            
            if (!hasApproval) {
                e.preventDefault();
                Swal.fire({
                    icon: 'error',
                    title: 'Tidak Ada Alat Disetujui',
                    text: 'Silakan pilih setidaknya satu alat yang akan disetujui, atau pilih "Tolak Semua"',
                    confirmButtonColor: '#4f46e5'
                });
                return false;
            }
            
            $('#loadingOverlay').show();
        });
        
        // Auto-dismiss alerts
        setTimeout(function() {
            $('.alert').alert('close');
        }, 5000);
        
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
    </script>
</body>
</html>