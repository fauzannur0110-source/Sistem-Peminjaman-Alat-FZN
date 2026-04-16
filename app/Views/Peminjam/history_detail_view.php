<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Detail Peminjaman' ?> - Sistem Peminjaman Alat</title>
    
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

        .user-avatar-sidebar {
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
            overflow: hidden;
        }

        .sidebar-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
        }

        .sidebar-avatar-initials {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.1rem;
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
    line-height: 1;
    text-decoration: none;
}

.btn-outline-primary i {
    display: block;
    line-height: 1;
}

        .btn-outline-secondary {
            border: 1px solid var(--gray-200);
            background: transparent;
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
        }

        .btn-outline-secondary:hover {
            background: var(--gray-100);
            border-color: var(--gray-300);
            color: var(--gray-800);
        }

        .btn-success {
            background: var(--success-color);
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
        }

        .btn-success:hover {
            background: #0ca678;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-danger {
            background: var(--danger-color);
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
        }

        .btn-danger:hover {
            background: #dc2626;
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
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .badge-dipinjam {
            background: var(--info-soft);
            color: var(--info-color);
        }

        .badge-selesai {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-ditolak {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .badge-proses_pengembalian {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .badge-overdue {
            background: var(--danger-soft);
            color: var(--danger-color);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 24px;
        }

        .info-card {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .info-card:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-sm);
        }

        .info-card h4 {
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

        .info-card h4 i {
            color: var(--primary-color);
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--gray-600);
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .info-value {
            font-weight: 500;
            color: var(--gray-800);
            font-size: 0.9rem;
            text-align: right;
        }

        /* Deadline Info */
        .deadline-info {
            margin-top: 4px;
            font-size: 0.8rem;
        }

        .text-success {
            color: var(--success-color);
        }

        .text-danger {
            color: var(--danger-color);
        }

        .text-warning {
            color: var(--warning-color);
        }

        /* Table */
        .table-responsive {
            border-radius: 12px;
            overflow: auto;
            border: 1px solid var(--gray-200);
            margin-bottom: 16px;
        }

        .table-custom {
            width: 100%;
            background-color: var(--white);
            border-collapse: collapse;
        }

        .table-custom th {
            background-color: var(--gray-50);
            padding: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-700);
            border-bottom: 2px solid var(--gray-200);
            vertical-align: middle;
        }

        .table-custom td {
            padding: 12px;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
        }

        .table-custom tbody tr:hover {
            background-color: var(--gray-50);
        }

        /* Badge Custom */
        .badge-custom {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
            display: inline-block;
        }

        .badge-success {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-warning {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .badge-danger {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .badge-primary {
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .badge-info {
            background: var(--info-soft);
            color: var(--info-color);
        }

        /* Return Info Card */
        .return-info-card {
            background: var(--info-soft);
            border: 1px solid var(--info-color);
            border-radius: 12px;
            padding: 20px;
            margin-top: 24px;
        }

        .return-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--info-color);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            padding-bottom: 12px;
            border-bottom: 1px solid var(--info-color);
        }

        /* Alert Messages */
        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 24px;
            border-left: 4px solid transparent;
        }

        .alert-warning {
            background: var(--warning-soft);
            color: var(--warning-color);
            border-left-color: var(--warning-color);
        }

        .alert-info {
            background: var(--info-soft);
            color: var(--info-color);
            border-left-color: var(--info-color);
        }

        .alert-success {
            background: var(--success-soft);
            color: var(--success-color);
            border-left-color: var(--success-color);
        }

        .alert-danger {
            background: var(--danger-soft);
            color: var(--danger-color);
            border-left-color: var(--danger-color);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid var(--gray-200);
        }

        .action-buttons .btn {
            min-width: 140px;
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
            .info-grid {
                grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px;
            }
            
            .card-body {
                padding: 16px;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .info-label {
                margin-bottom: 4px;
            }
            
            .info-value {
                text-align: left;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-buttons .btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .quick-actions {
                width: 100%;
            }
            
            .btn-outline-primary {
                width: 100%;
                justify-content: center;
            }
            
            .footer-stats {
                flex-direction: column;
                gap: 5px;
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
            <div class="user-avatar-sidebar">
                <?php 
                $namaPeminjam = session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User');
                $fotoProfil = $user['foto_profil'] ?? null;
                
                if (!empty($fotoProfil) && file_exists(FCPATH . $fotoProfil)): 
                ?>
                    <img src="<?= base_url($fotoProfil) ?>" 
                         alt="Foto Profil" 
                         class="sidebar-avatar-img"
                         onerror="handleSidebarAvatarError(this)">
                <?php else: ?>
                    <div class="sidebar-avatar-initials">
                        <?= !empty($namaPeminjam) ? strtoupper(substr($namaPeminjam, 0, 1)) : 'U' ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h3><?= session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User') ?></h3>
                <p>Peminjam</p>
            </div>
        </div>
        
        <div class="sidebar-nav">
            <div class="nav-item">
                <a href="<?= base_url('peminjam/dashboard') ?>" class="nav-link" data-tooltip="Dashboard">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/tools') ?>" class="nav-link" data-tooltip="Daftar Alat">
                    <i class="fas fa-tools"></i>
                    <span>Daftar Alat</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/riwayat') ?>" class="nav-link active" data-tooltip="Riwayat Peminjaman">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Peminjaman</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/profile') ?>" class="nav-link" data-tooltip="Profil">
                    <i class="fas fa-user"></i>
                    <span>Profil Saya</span>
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
                    <i class="fas fa-clipboard-list me-2" style="color: var(--primary-color);"></i>
                    Detail Peminjaman
                </h1>
                <p>Informasi lengkap peminjaman alat</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('peminjam/riwayat') ?>" class="btn-outline-primary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Riwayat
                </a>
            </div>
        </div>
        
        <!-- Main Detail Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-clipboard-list"></i>
                    Peminjaman #<?= str_pad($peminjaman['id_peminjaman'] ?? '', 5, '0', STR_PAD_LEFT) ?>
                </h3>
                <div class="d-flex align-items-center gap-2">
                    <?php 
                    $status_class = '';
                    if(isset($peminjaman['status'])) {
                        if($peminjaman['status'] == 'menunggu') $status_class = 'badge-menunggu';
                        elseif($peminjaman['status'] == 'disetujui') $status_class = 'badge-disetujui';
                        elseif($peminjaman['status'] == 'ditolak') $status_class = 'badge-ditolak';
                        elseif($peminjaman['status'] == 'dipinjam') $status_class = 'badge-dipinjam';
                        elseif($peminjaman['status'] == 'selesai') $status_class = 'badge-selesai';
                        elseif($peminjaman['status'] == 'proses_pengembalian') $status_class = 'badge-proses_pengembalian';
                    }
                    ?>
                    <span class="status-badge <?= $status_class ?>">
                        <i class="fas fa-circle"></i>
                        <?= isset($peminjaman['status']) ? ucfirst($peminjaman['status']) : '' ?>
                    </span>
                    
                    <?php if($peminjaman['status'] == 'dipinjam' && strtotime($peminjaman['tanggal_kembali']) < time()): ?>
                    <span class="badge-overdue">
                        <i class="fas fa-exclamation-triangle"></i> Telat
                    </span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-body">
                <!-- Informasi Peminjaman -->
                <div class="info-grid">
                    <div class="info-card">
                        <h4><i class="fas fa-info-circle"></i> Informasi Peminjaman</h4>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-hashtag"></i> ID Peminjaman
                            </span>
                            <span class="info-value">#<?= str_pad($peminjaman['id_peminjaman'] ?? '', 5, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-calendar-alt"></i> Tanggal Pinjam
                            </span>
                            <span class="info-value">
                                <?= !empty($peminjaman['tanggal_pinjam']) ? date('d F Y', strtotime($peminjaman['tanggal_pinjam'])) : '-' ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-calendar-check"></i> Tanggal Kembali
                            </span>
                            <span class="info-value">
                                <?= !empty($peminjaman['tanggal_kembali']) ? date('d F Y', strtotime($peminjaman['tanggal_kembali'])) : '-' ?>
                                <?php if($peminjaman['status'] == 'dipinjam'): ?>
                                    <div class="deadline-info">
                                        <?php 
                                        $diff = strtotime($peminjaman['tanggal_kembali']) - time();
                                        $days = floor($diff / (60 * 60 * 24));
                                        if($days > 0) {
                                            echo "<span class='text-success'><i class='fas fa-clock'></i> $days hari lagi</span>";
                                        } elseif($days < 0) {
                                            echo "<span class='text-danger'><i class='fas fa-exclamation-triangle'></i> Telat " . abs($days) . " hari</span>";
                                        } else {
                                            echo "<span class='text-warning'><i class='fas fa-clock'></i> Hari ini batas waktu</span>";
                                        }
                                        ?>
                                    </div>
                                <?php endif; ?>
                            </span>
                        </div>
                        
                        <?php if(!empty($peminjaman['keterangan'])): ?>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-sticky-note"></i> Keterangan
                            </span>
                            <span class="info-value">
                                <em>"<?= $peminjaman['keterangan'] ?>"</em>
                            </span>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-user"></i> Informasi Peminjam</h4>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-user-circle"></i> Nama
                            </span>
                            <span class="info-value"><?= $peminjaman['nama_peminjam'] ?? '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-id-card"></i> NISN
                            </span>
                            <span class="info-value"><?= $peminjaman['nisn'] ?? '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-users"></i> Kelas
                            </span>
                            <span class="info-value"><?= $peminjaman['kelas'] ?? '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-phone"></i> No. HP
                            </span>
                            <span class="info-value"><?= $peminjaman['no_hp'] ?? '-' ?></span>
                        </div>
                        <?php if(!empty($peminjaman['alamat'])): ?>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-map-marker-alt"></i> Alamat
                            </span>
                            <span class="info-value"><?= $peminjaman['alamat'] ?></span>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Daftar Alat yang Dipinjam -->
                <div class="card-title mt-4 mb-3">
                    <i class="fas fa-tools"></i>
                    Daftar Alat yang Dipinjam
                </div>
                
                <?php if (empty($detail_alat)): ?>
                    <div class="alert alert-warning alert-custom">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-exclamation-triangle me-3 mt-1"></i>
                            <div>
                                <h5 class="alert-heading mb-1">Tidak ada data alat</h5>
                                <p class="mb-0">Tidak ada data alat untuk peminjaman ini</p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table-custom">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Alat</th>
                                    <th>Kategori</th>
                                    <th>Kondisi</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($detail_alat as $index => $alat): ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= $alat['nama_alat'] ?? '-' ?></strong>
                                    </td>
                                    <td><?= $alat['nama_kategori'] ?? '-' ?></td>
                                    <td>
                                        <?php 
                                        $kondisi_class = ($alat['kondisi'] ?? '') == 'baik' ? 'badge-success' : 'badge-warning';
                                        ?>
                                        <span class="badge-custom <?= $kondisi_class ?>">
                                            <?= ucfirst($alat['kondisi'] ?? 'baik') ?>
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge-custom badge-primary"><?= $alat['jumlah'] ?? 0 ?></span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                                <tr style="background: var(--gray-50);">
                                    <td colspan="4" class="text-end fw-bold">Total Alat:</td>
                                    <td>
                                        <span class="fw-bold text-primary">
                                            <?= array_sum(array_column($detail_alat, 'jumlah')) ?>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
                
                <!-- Informasi Pengembalian (jika sudah dikembalikan) -->
                <?php if (!empty($pengembalian)): ?>
                <div class="return-info-card">
                    <h4 class="return-title">
                        <i class="fas fa-undo-alt"></i>
                        Informasi Pengembalian
                    </h4>
                    
                    <div class="row g-3">
                        <div class="col-md-3">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-calendar-day"></i> Tanggal Dikembalikan
                                </span>
                                <span class="info-value">
                                    <?= !empty($pengembalian['tanggal_dikembalikan']) ? date('d F Y', strtotime($pengembalian['tanggal_dikembalikan'])) : '-' ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-clock"></i> Denda Keterlambatan
                                </span>
                                <span class="info-value">
                                    <?php if(($pengembalian['denda_telat'] ?? 0) > 0): ?>
                                        <span class="text-danger fw-bold">
                                            Rp <?= number_format($pengembalian['denda_telat'], 0, ',', '.') ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-success fw-bold">Rp 0</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-money-bill-wave"></i> Total Denda
                                </span>
                                <span class="info-value">
                                    <?php if(($pengembalian['total_denda'] ?? 0) > 0): ?>
                                        <span class="text-danger fw-bold">
                                            Rp <?= number_format($pengembalian['total_denda'], 0, ',', '.') ?>
                                        </span>
                                    <?php else: ?>
                                        <span class="text-success fw-bold">Tidak ada denda</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                        </div>
                        
                        <div class="col-md-3">
                            <div class="info-item">
                                <span class="info-label">
                                    <i class="fas fa-sticky-note"></i> Keterangan
                                </span>
                                <span class="info-value">
                                    <?= !empty($pengembalian['keterangan']) ? $pengembalian['keterangan'] : '-' ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Detail Kondisi Alat Saat Dikembalikan -->
                    <?php if (!empty($detail_pengembalian)): ?>
                    <div class="mt-4">
                        <h5 class="fw-semibold mb-3"><i class="fas fa-clipboard-check me-2"></i> Detail Kondisi Alat Saat Dikembalikan</h5>
                        <div class="table-responsive">
                            <table class="table-custom">
                                <thead>
                                    <tr>
                                        <th>No</th>
                                        <th>Nama Alat</th>
                                        <th>Jumlah</th>
                                        <th>Kondisi</th>
                                        <th>Denda Kerusakan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($detail_pengembalian as $index => $dp): ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td><strong><?= $dp['nama_alat'] ?? '-' ?></strong></td>
                                        <td>
                                            <?php 
                                            // Hitung total jumlah berdasarkan kondisi
                                            $total_jumlah = ($dp['kondisi_baik'] ?? 0) + 
                                                            ($dp['kondisi_rusak_ringan'] ?? 0) + 
                                                            ($dp['kondisi_rusak_berat'] ?? 0) + 
                                                            ($dp['kondisi_hilang'] ?? 0);
                                            echo $total_jumlah;
                                            ?>
                                        </td>
                                        <td>
                                            <?php if(($dp['kondisi_baik'] ?? 0) > 0): ?>
                                                <span class="badge-custom badge-success me-1">Baik: <?= $dp['kondisi_baik'] ?></span>
                                            <?php endif; ?>
                                            
                                            <?php if(($dp['kondisi_rusak_ringan'] ?? 0) > 0): ?>
                                                <span class="badge-custom badge-warning me-1">Rusak Ringan: <?= $dp['kondisi_rusak_ringan'] ?></span>
                                            <?php endif; ?>
                                            
                                            <?php if(($dp['kondisi_rusak_berat'] ?? 0) > 0): ?>
                                                <span class="badge-custom badge-danger me-1">Rusak Berat: <?= $dp['kondisi_rusak_berat'] ?></span>
                                            <?php endif; ?>
                                            
                                            <?php if(($dp['kondisi_hilang'] ?? 0) > 0): ?>
                                                <span class="badge-custom badge-secondary me-1">Hilang: <?= $dp['kondisi_hilang'] ?></span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?php if(($dp['denda_kerusakan'] ?? 0) > 0): ?>
                                                <span class="text-danger fw-bold">
                                                    Rp <?= number_format($dp['denda_kerusakan'], 0, ',', '.') ?>
                                                </span>
                                            <?php else: ?>
                                                <span class="text-success">-</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                    <tr style="background: var(--info-soft);">
                                        <td colspan="4" class="text-end fw-bold">Total Denda Kerusakan:</td>
                                        <td class="fw-bold text-danger">
                                            Rp <?= number_format(array_sum(array_column($detail_pengembalian, 'denda_kerusakan')), 0, ',', '.') ?>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <?php endif; ?>

                    <!-- Status Pembayaran Denda -->
<?php if (!empty($pengembalian)): ?>
<div class="mt-4">
    <h5 class="fw-semibold mb-3">
        <i class="fas fa-money-bill-wave me-2"></i> 
        Status Pembayaran Denda
    </h5>
    
    <?php
    // Hitung status denda
    $status_pembayaran = $pengembalian['status_pembayaran'] ?? 'belum_dibayar';
    $total_denda = $pengembalian['total_denda'] ?? 0;
    
    // Ambil total pembayaran dari detail_pengembalian atau hitung ulang
    $total_dibayar = 0;
    $riwayat_bayar = [];
    
    if ($status_pembayaran == 'lunas') {
        $total_dibayar = $total_denda;
        $status_badge = 'badge-success';
        $status_text = 'LUNAS';
        $status_icon = 'fa-check-circle';
        $status_color = '#10b981';
    } elseif ($status_pembayaran == 'sebagian') {
        // Ambil dari tabel pembayaran_denda
        $db = \Config\Database::connect();
        $total_dibayar_result = $db->table('pembayaran_denda')
            ->select('COALESCE(SUM(jumlah_dibayar), 0) as total')
            ->where('id_pengembalian', $pengembalian['id_pengembalian'])
            ->get()
            ->getRowArray();
        $total_dibayar = $total_dibayar_result['total'] ?? 0;
        
        $riwayat_bayar = $db->table('pembayaran_denda')
            ->select('*')
            ->where('id_pengembalian', $pengembalian['id_pengembalian'])
            ->orderBy('created_at', 'DESC')
            ->get()
            ->getResultArray();
        
        $status_badge = 'badge-warning';
        $status_text = 'SEBAGIAN';
        $status_icon = 'fa-clock';
        $status_color = '#f59e0b';
    } else {
        $status_badge = 'badge-danger';
        $status_text = 'BELUM DIBAYAR';
        $status_icon = 'fa-exclamation-circle';
        $status_color = '#ef4444';
    }
    
    $sisa_denda = $total_denda - $total_dibayar;
    ?>
    
    <div class="card bg-light border-0 rounded-3 p-3">
        <div class="row align-items-center">
            <div class="col-md-6">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-white p-3" style="width: 60px; height: 60px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas <?= $status_icon ?> fa-2x" style="color: <?= $status_color ?>;"></i>
                    </div>
                    <div>
                        <h6 class="mb-1 text-muted">Status Pembayaran Denda</h6>
                        <h4 class="mb-0">
                            <span class="badge-custom <?= $status_badge ?> fs-6 px-3 py-2">
                                <i class="fas <?= $status_icon ?> me-1"></i> <?= $status_text ?>
                            </span>
                        </h4>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row text-center">
                    <div class="col-4">
                        <small class="text-muted d-block">Total Denda</small>
                        <strong class="text-danger">Rp <?= number_format($total_denda, 0, ',', '.') ?></strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted d-block">Telah Dibayar</small>
                        <strong class="text-success">Rp <?= number_format($total_dibayar, 0, ',', '.') ?></strong>
                    </div>
                    <div class="col-4">
                        <small class="text-muted d-block">Sisa Denda</small>
                        <strong class="<?= $sisa_denda > 0 ? 'text-warning' : 'text-success' ?>">
                            Rp <?= number_format($sisa_denda, 0, ',', '.') ?>
                        </strong>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Riwayat Pembayaran (jika ada) -->
        <?php if (!empty($riwayat_bayar)): ?>
        <div class="mt-3 pt-3 border-top">
            <h6 class="fw-semibold mb-2">
                <i class="fas fa-history me-1"></i> Riwayat Pembayaran
            </h6>
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Tanggal</th>
                            <th>Jumlah</th>
                            <th>Metode</th>
                            <th>Status</th>
                            <th>Petugas</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($riwayat_bayar as $bayar): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($bayar['created_at'])) ?></td>
                            <td class="text-success fw-bold">Rp <?= number_format($bayar['jumlah_dibayar'], 0, ',', '.') ?></td>
                            <td>
                                <span class="badge-custom badge-info">
                                    <?= ucfirst($bayar['metode_pembayaran']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ($bayar['status'] == 'lunas'): ?>
                                    <span class="badge-custom badge-success">Lunas</span>
                                <?php else: ?>
                                    <span class="badge-custom badge-warning">Sebagian</span>
                                <?php endif; ?>
                            </td>
                            <td><?= $bayar['dibayar_oleh'] ?? '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Info Pembayaran Denda -->
        <?php if ($status_pembayaran != 'lunas' && $sisa_denda > 0): ?>
        <div class="mt-3 pt-3 border-top text-end">
            <span class="text-danger fw-semibold">
                Silakan datang ke petugas untuk membayar denda sebesar Rp <?= number_format($sisa_denda, 0, ',', '.') ?>
            </span>
        </div>
        <?php endif; ?>
    </div>
</div>
<?php endif; ?>
                    
                    <!-- Riwayat Denda (jika ada) -->
                    <?php if(($pengembalian['denda_telat'] ?? 0) > 0 || array_sum(array_column($detail_pengembalian ?? [], 'denda_kerusakan')) > 0): ?>
                    <div class="mt-3 p-3 bg-light rounded">
                        <h6 class="fw-semibold mb-2">Rincian Denda:</h6>
                        <div class="row">
                            <?php if(($pengembalian['denda_telat'] ?? 0) > 0): ?>
                            <div class="col-md-6">
                                <span>Denda Keterlambatan:</span>
                                <span class="float-end fw-bold text-warning">Rp <?= number_format($pengembalian['denda_telat'], 0, ',', '.') ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <?php if(array_sum(array_column($detail_pengembalian ?? [], 'denda_kerusakan')) > 0): ?>
                            <div class="col-md-6">
                                <span>Denda Kerusakan:</span>
                                <span class="float-end fw-bold text-danger">Rp <?= number_format(array_sum(array_column($detail_pengembalian, 'denda_kerusakan')), 0, ',', '.') ?></span>
                            </div>
                            <?php endif; ?>
                            
                            <div class="col-12 mt-2 pt-2 border-top">
                                <span class="fw-bold">Total Denda:</span>
                                <span class="float-end fw-bold text-danger">
                                    Rp <?= number_format($pengembalian['total_denda'] ?? 0, 0, ',', '.') ?>
                                </span>
                            </div>
                        </div>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
                
                <!-- Status Proses Pengembalian (jika dalam proses) -->
                <?php if($peminjaman['status'] == 'proses_pengembalian'): ?>
                <div class="alert alert-info alert-custom mt-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-spinner fa-pulse me-3 mt-1" style="font-size: 1.2rem;"></i>
                        <div>
                            <h5 class="alert-heading mb-1">Pengembalian dalam Proses</h5>
                            <p class="mb-0">Pengajuan pengembalian sedang diproses oleh petugas. Silakan tunggu konfirmasi.</p>
                        </div>
                    </div>
                </div>
                <?php endif; ?>
                
                <!-- Action Buttons -->
                <div class="action-buttons">
                    <?php if($can_cancel ?? false): ?>
                    <button class="btn btn-danger" onclick="cancelLoan(<?= $peminjaman['id_peminjaman'] ?? 0 ?>)">
                        <i class="fas fa-times me-2"></i> Batalkan Peminjaman
                    </button>
                    <?php endif; ?>
                
                    <a href="<?= base_url('peminjam/riwayat') ?>" class="btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Riwayat
                    </a>
                    
                    <button class="btn-outline-secondary" onclick="showHelp()">
                        <i class="fas fa-question-circle me-2"></i> Bantuan
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-hashtag me-1" style="color: var(--primary-color);"></i> ID: <?= str_pad($peminjaman['id_peminjaman'] ?? '', 5, '0', STR_PAD_LEFT) ?></span>
                <span><i class="fas fa-circle me-1" style="color: var(--success-color);"></i> Status: <?= ucfirst($peminjaman['status'] ?? '') ?></span>
                <span><i class="fas fa-tools me-1" style="color: var(--info-color);"></i> <?= count($detail_alat) ?> Alat</span>
            </div>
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
            
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });

        // Handle sidebar avatar image loading error
        function handleSidebarAvatarError(img) {
            const avatarContainer = img.closest('.user-avatar-sidebar');
            const namaPeminjam = '<?= session()->get("peminjam_nama") ?? ($user["nama"] ?? "User") ?>';
            const initial = namaPeminjam ? namaPeminjam.charAt(0).toUpperCase() : 'U';
            
            // Replace with initials
            avatarContainer.innerHTML = `<div class="sidebar-avatar-initials">${initial}</div>`;
        }

        // Function to cancel loan
        function cancelLoan(loanId) {
            Swal.fire({
                title: 'Batalkan Peminjaman?',
                text: 'Apakah Anda yakin ingin membatalkan peminjaman ini?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Batalkan!',
                cancelButtonText: 'Batal',
                background: 'white',
                color: '#1f2937'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang membatalkan peminjaman',
                        allowOutsideClick: false,
                        background: 'white',
                        color: '#1f2937',
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    // Send AJAX request
                    fetch(`<?= base_url('peminjam/riwayat/cancel/') ?>${loanId}`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(response => response.json())
                    .then(data => {
                        Swal.close();
                        if (data.status === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil!',
                                text: data.message,
                                confirmButtonColor: '#4f46e5',
                                background: 'white',
                                color: '#1f2937'
                            }).then(() => {
                                window.location.href = '<?= base_url('peminjam/riwayat') ?>';
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: data.message,
                                confirmButtonColor: '#4f46e5',
                                background: 'white',
                                color: '#1f2937'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan pada server',
                            confirmButtonColor: '#4f46e5',
                            background: 'white',
                            color: '#1f2937'
                        });
                    });
                }
            });
        }

        // Function to show help
        function showHelp() {
            Swal.fire({
                title: 'Bantuan Detail Peminjaman',
                html: `
                    <div class="text-start" style="color: #374151;">
                        <h6 style="color: #4f46e5;"><i class="fas fa-info-circle me-2"></i>Informasi Halaman:</h6>
                        <p class="mb-3">Halaman ini menampilkan detail lengkap dari peminjaman yang Anda pilih.</p>
                        
                        <h6 style="color: #4f46e5;"><i class="fas fa-check-circle me-2"></i>Status Peminjaman:</h6>
                        <ul class="mb-3">
                            <li><span class="badge-menunggu" style="padding: 2px 8px; border-radius: 12px;">Menunggu</span> - Menunggu persetujuan petugas</li>
                            <li><span class="badge-disetujui" style="padding: 2px 8px; border-radius: 12px;">Disetujui</span> - Telah disetujui, menunggu pengambilan</li>
                            <li><span class="badge-dipinjam" style="padding: 2px 8px; border-radius: 12px;">Dipinjam</span> - Alat sedang dipinjam</li>
                            <li><span class="badge-proses_pengembalian" style="padding: 2px 8px; border-radius: 12px;">Proses Pengembalian</span> - Pengembalian diajukan, menunggu konfirmasi</li>
                            <li><span class="badge-selesai" style="padding: 2px 8px; border-radius: 12px;">Selesai</span> - Alat telah dikembalikan</li>
                            <li><span class="badge-ditolak" style="padding: 2px 8px; border-radius: 12px;">Ditolak</span> - Pengajuan ditolak</li>
                        </ul>
                        
                        <h6 style="color: #ef4444;"><i class="fas fa-exclamation-triangle me-2"></i>Catatan Denda:</h6>
                        <ul>
                            <li>Denda keterlambatan: Rp 5.000 per hari</li>
                            <li>Denda kerusakan ringan: 50% dari harga alat</li>
                            <li>Denda kerusakan berat: 80% dari harga alat</li>
                            <li>Denda hilang: 100% dari harga alat</li>
                        </ul>
                    </div>
                `,
                icon: 'info',
                confirmButtonColor: '#4f46e5',
                confirmButtonText: 'Mengerti',
                width: '600px',
                background: 'white',
                color: '#1f2937'
            });
        }
    </script>
</body>
</html>