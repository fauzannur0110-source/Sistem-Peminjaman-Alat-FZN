<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title><?= $title ?? 'QR Code Peminjaman' ?> - Sistem Peminjaman Alat</title>
    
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
            --gray-300: #d1d5db;
            --gray-600: #6b7280;
            --gray-700: #4b5563;
            --gray-800: #1f2937;
            --white: #ffffff;
            --sidebar-width: 260px;
            --sidebar-collapsed-width: 70px;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --border-radius: 16px;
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
            overflow: hidden;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .user-info {
            overflow: hidden;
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
            border-radius: var(--border-radius);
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

        /* QR Code Container - Pusat & Responsif */
        .qr-container {
            max-width: 800px;
            margin: 0 auto;
        }

        .qr-card {
            background: var(--white);
            border-radius: var(--border-radius);
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-md);
            overflow: hidden;
        }

        .qr-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            padding: 24px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .qr-header::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, transparent 70%);
            pointer-events: none;
        }

        .qr-header i {
            font-size: 3rem;
            margin-bottom: 12px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .qr-header h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .qr-header p {
            font-size: 0.9rem;
            opacity: 0.9;
            margin-bottom: 0;
        }

        .qr-body {
            padding: 32px;
        }

        /* QR Code Box - Full Center */
        .qr-code-box {
            background: var(--white);
            border-radius: 20px;
            padding: 24px;
            text-align: center;
            border: 2px solid var(--gray-200);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .qr-code-image {
            background: white;
            padding: 16px;
            border-radius: 16px;
            display: inline-flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 20px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.05);
        }

        .qr-code-image img {
            width: 100%;
            max-width: 240px;
            height: auto;
            display: block;
        }

        .token-box {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 12px 16px;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--gray-200);
            flex-wrap: wrap;
            justify-content: center;
        }

        .token-code {
            font-family: 'Courier New', monospace;
            font-size: 1rem;
            font-weight: 600;
            color: var(--primary-color);
            letter-spacing: 1px;
            word-break: break-all;
        }

        .btn-copy-token {
            background: var(--primary-soft);
            border: none;
            padding: 6px 12px;
            border-radius: 8px;
            color: var(--primary-color);
            font-size: 0.8rem;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn-copy-token:hover {
            background: var(--primary-color);
            color: white;
        }

        /* Info Cards */
        .info-card {
            background: var(--gray-50);
            border-radius: 14px;
            padding: 20px;
            border: 1px solid var(--gray-200);
        }

        .info-card-title {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 16px;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-card-title i {
            color: var(--primary-color);
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .info-item:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--gray-600);
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-label i {
            width: 20px;
            color: var(--primary-color);
        }

        .info-value {
            font-weight: 600;
            color: var(--gray-800);
            text-align: right;
            word-break: break-word;
        }

        /* Tool List */
        .tool-list {
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .tool-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 10px 12px;
            background: var(--white);
            border-radius: 10px;
            border: 1px solid var(--gray-200);
        }

        .tool-name {
            font-weight: 500;
            color: var(--gray-800);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tool-name i {
            color: var(--primary-color);
            font-size: 0.9rem;
        }

        .tool-qty {
            background: var(--primary-soft);
            color: var(--primary-color);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        /* Expiry Warning */
        .expiry-warning {
            background: var(--warning-soft);
            border-left: 4px solid var(--warning-color);
            padding: 14px 16px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .expiry-warning i {
            color: var(--warning-color);
            font-size: 1.2rem;
        }

        .expiry-warning-content {
            flex: 1;
        }

        .expiry-warning strong {
            color: var(--warning-color);
        }

        .expiry-warning small {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        /* Alert Info */
        .alert-custom {
            background: var(--info-soft);
            border: 1px solid rgba(59, 130, 246, 0.2);
            border-radius: 12px;
            padding: 16px;
        }

        .alert-custom i {
            color: var(--info-color);
        }

        .alert-custom ol {
            margin-top: 8px;
            margin-bottom: 0;
            padding-left: 20px;
        }

        .alert-custom li {
            margin-bottom: 6px;
            color: var(--gray-700);
        }

        /* Button Styles */
        .btn-custom {
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s ease;
        }

        .btn-primary-custom {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary-custom:hover {
            background: var(--primary-light);
            color: white;
        }

        .btn-outline-custom {
            background: transparent;
            border: 1px solid var(--primary-color);
            color: var(--primary-color);
        }

        .btn-outline-custom:hover {
            background: var(--primary-color);
            color: white;
        }

        .d-flex {
            display: flex;
        }

        .gap-3 {
            gap: 16px;
        }

        .mt-4 {
            margin-top: 24px;
        }

        .text-center {
            text-align: center;
        }

        .text-muted {
            color: var(--gray-600);
        }

        .py-3 {
            padding-top: 16px;
            padding-bottom: 16px;
        }

        .justify-content-center {
            justify-content: center;
        }

        /* Footer */
        .dashboard-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-200);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        /* Responsive Adjustments - QR Code Tetap Tengah */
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
            .top-bar {
                margin-top: 60px;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            
            .qr-body {
                padding: 20px;
            }
            
            .qr-code-image img {
                max-width: 180px;
            }
            
            .tool-item {
                flex-direction: column;
                text-align: center;
                gap: 8px;
            }
            
            .info-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 6px;
            }
            
            .info-value {
                text-align: left;
            }
            
            .token-box {
                width: 100%;
                justify-content: space-between;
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
            
            .qr-body {
                padding: 16px;
            }
            
            .qr-code-box {
                padding: 16px;
            }
            
            .qr-code-image img {
                max-width: 150px;
            }
            
            .btn-custom {
                padding: 8px 14px;
                font-size: 0.85rem;
            }
        }

        @media print {
            .sidebar,
            .top-bar,
            .btn-custom,
            .mobile-menu-toggle,
            .sidebar-toggle,
            .dashboard-footer {
                display: none !important;
            }
            
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
            
            .qr-card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
            
            .expiry-warning {
                border: 1px solid #ddd !important;
            }
            
            .qr-code-image img {
                max-width: 200px;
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
                <?php 
                $namaPeminjam = session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User');
                $fotoProfil = $user['foto_profil'] ?? null;
                
                if (!empty($fotoProfil) && file_exists(FCPATH . $fotoProfil)): 
                ?>
                    <img src="<?= base_url($fotoProfil) ?>" 
                         alt="Foto Profil"
                         onerror="this.onerror=null; this.parentElement.innerHTML='<?= strtoupper(substr($namaPeminjam, 0, 1)) ?>';">
                <?php else: ?>
                    <?= strtoupper(substr($namaPeminjam, 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h3><?= $namaPeminjam ?></h3>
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
                <a href="<?= base_url('peminjam/riwayat') ?>" class="nav-link" data-tooltip="Riwayat Peminjaman">
                    <i class="fas fa-history"></i>
                    <span>Riwayat Peminjaman</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/notifications') ?>" class="nav-link" data-tooltip="Notifikasi">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi</span>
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
            <a href="<?= base_url('logout') ?>" class="logout-btn" onclick="return confirmLogout(event)">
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
                <h1>QR Code Peminjaman</h1>
                <p>Gunakan QR Code ini untuk mengambil barang di petugas</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('peminjam/riwayat') ?>" class="btn-outline-custom btn-custom">
                    <i class="fas fa-arrow-left"></i>
                    <span>Kembali ke Riwayat</span>
                </a>
            </div>
        </div>
        
        <!-- QR Code Container - Fully Centered -->
        <div class="qr-container">
            <div class="qr-card">
                <div class="qr-header">
                    <i class="fas fa-qrcode"></i>
                    <h3>QR Code Pengambilan Barang</h3>
                    <p>Tunjukkan QR Code ini ke petugas untuk verifikasi</p>
                </div>
                
                <div class="qr-body">
                    <!-- QR Code Box - Tengah Sempurna -->
                    <div class="qr-code-box">
                        <div class="qr-code-image">
                            <img src="<?= $qrCode ?? '' ?>" alt="QR Code" id="qrImage">
                        </div>
                        
                        <div class="token-box">
                            <i class="fas fa-key" style="color: var(--primary-color);"></i>
                            <span class="token-code"><?= $peminjaman['qr_code_token'] ?? '' ?></span>
                            <button class="btn-copy-token" onclick="copyToken()">
                                <i class="fas fa-copy"></i> Salin
                            </button>
                        </div>
                    </div>
                    
                    <!-- Informasi Peminjaman -->
                    <div class="info-card mt-4">
                        <div class="info-card-title">
                            <i class="fas fa-clipboard-list"></i>
                            Informasi Peminjaman
                        </div>
                        
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-hashtag"></i> ID Peminjaman
                            </span>
                            <span class="info-value">#<?= str_pad($peminjaman['id_peminjaman'] ?? 0, 5, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-user"></i> Nama Peminjam
                            </span>
                            <span class="info-value"><?= htmlspecialchars($peminjaman['nama_peminjam'] ?? $user['nama'] ?? '-') ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-calendar-alt"></i> Tanggal Pinjam
                            </span>
                            <span class="info-value"><?= isset($peminjaman['tanggal_pinjam']) ? date('d/m/Y', strtotime($peminjaman['tanggal_pinjam'])) : '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">
                                <i class="fas fa-calendar-check"></i> Batas Kembali
                            </span>
                            <span class="info-value"><?= isset($peminjaman['tanggal_kembali']) ? date('d/m/Y', strtotime($peminjaman['tanggal_kembali'])) : '-' ?></span>
                        </div>
                    </div>
                    
                    <!-- Daftar Alat -->
                    <div class="info-card mt-4">
                        <div class="info-card-title">
                            <i class="fas fa-tools"></i>
                            Daftar Alat yang Dipinjam
                        </div>
                        <div class="tool-list">
                            <?php if (!empty($detail_alat)): ?>
                                <?php foreach ($detail_alat as $alat): ?>
                                <div class="tool-item">
                                    <span class="tool-name">
                                        <i class="fas fa-wrench"></i>
                                        <?= htmlspecialchars($alat['nama_alat'] ?? '-') ?>
                                    </span>
                                    <span class="tool-qty"><?= $alat['jumlah'] ?? 0 ?> unit</span>
                                </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="text-center text-muted py-3">
                                    <i class="fas fa-inbox"></i> Tidak ada data alat
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Expiry Warning -->
                    <?php if (!empty($peminjaman['qr_token_expiry'])): ?>
                    <div class="expiry-warning mt-4">
                        <i class="fas fa-hourglass-half"></i>
                        <div class="expiry-warning-content">
                            <strong>Berlaku hingga:</strong> <?= date('d/m/Y H:i', strtotime($peminjaman['qr_token_expiry'])) ?>
                            <br>
                            <small>Token QR akan kadaluarsa setelah tanggal tersebut.</small>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <!-- Tombol Aksi -->
                    <div class="d-flex gap-3 mt-4 justify-content-center flex-wrap">
                        <button class="btn-primary-custom btn-custom" onclick="window.print()">
                            <i class="fas fa-print"></i> Cetak QR Code
                        </button>
                        <button class="btn-outline-custom btn-custom" onclick="downloadQR()">
                            <i class="fas fa-download"></i> Unduh QR Code
                        </button>
                    </div>
                    
                    <!-- Informasi Cara Penggunaan -->
                    <div class="alert-custom mt-4">
                        <div class="d-flex gap-2 flex-wrap">
                            <i class="fas fa-info-circle fa-lg"></i>
                            <div>
                                <strong>Cara Penggunaan:</strong>
                                <ol class="mt-2">
                                    <li>Tunjukkan QR Code ini kepada petugas</li>
                                    <li>Petugas akan memindai QR Code untuk verifikasi</li>
                                    <li>Petugas akan mengecek kondisi dan jumlah barang</li>
                                    <li>Setelah diverifikasi, Anda dapat mengambil barang</li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="dashboard-footer">
            <p class="mb-2">
                Sistem Peminjaman Alat &copy; <?= date('Y') ?>
            </p>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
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
        });
        
        // Copy token to clipboard
        function copyToken() {
            const token = '<?= $peminjaman['qr_code_token'] ?? '' ?>';
            if (!token) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Token tidak tersedia',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            navigator.clipboard.writeText(token).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Token QR Code telah disalin',
                    timer: 2000,
                    showConfirmButton: false,
                    background: 'white'
                });
            }).catch(() => {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Gagal menyalin token',
                    confirmButtonColor: '#4f46e5'
                });
            });
        }
        
        // Download QR Code
        function downloadQR() {
            const qrImage = document.getElementById('qrImage');
            if (qrImage && qrImage.src) {
                const link = document.createElement('a');
                link.download = 'qrcode_peminjaman_<?= $peminjaman['id_peminjaman'] ?? 'unknown' ?>.png';
                link.href = qrImage.src;
                link.click();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'QR Code sedang diunduh',
                    timer: 1500,
                    showConfirmButton: false,
                    background: 'white'
                });
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Gagal mengunduh QR Code',
                    confirmButtonColor: '#4f46e5'
                });
            }
        }
        
        // Confirm logout
        function confirmLogout(event) {
            event.preventDefault();
            const href = event.currentTarget.href;
            
            Swal.fire({
                title: 'Keluar?',
                text: 'Anda yakin ingin keluar dari sistem?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Keluar!',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = href;
                }
            });
            
            return false;
        }
    </script>
</body>
</html>