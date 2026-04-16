<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Riwayat Peminjaman' ?> - Sistem Peminjaman Alat</title>
    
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

        /* Stats Grid - Sama dengan Dashboard */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
            transform: translateY(-2px);
        }

        .stat-header {
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
        }

        .stat-icon.total { background: var(--primary-soft); color: var(--primary-color); }
        .stat-icon.active { background: var(--info-soft); color: var(--info-color); }
        .stat-icon.completed { background: var(--success-soft); color: var(--success-color); }
        .stat-icon.return { background: var(--warning-soft); color: var(--warning-color); }

        .stat-number {
            font-size: 2rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 4px;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.9rem;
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
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
            background: var(--white);
        }

        .card-title {
            font-size: 1rem;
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
            padding: 20px;
        }

        /* Filter Section */
        .filter-section {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
        }

        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-size: 0.85rem;
        }

        .form-control, .form-select {
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
        }

        /* Button Styles */
        .btn-primary-custom {
            background: var(--primary-soft);
            color: var(--primary-color);
            border: none;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-primary-custom:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-outline-secondary {
            background: transparent;
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 6px;
            text-decoration: none;
        }

        .btn-outline-secondary:hover {
            background: var(--gray-100);
            border-color: var(--gray-300);
        }

        /* Status Tabs */
        .status-tabs {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .status-tab {
            padding: 8px 16px;
            background: var(--gray-100);
            border: none;
            border-radius: 10px;
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--gray-600);
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .status-tab:hover {
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .status-tab.active {
            background: var(--primary-color);
            color: white;
        }

        .status-tab-count {
            background: rgba(0,0,0,0.1);
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        .status-tab.active .status-tab-count {
            background: rgba(255,255,255,0.2);
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .badge-menunggu { background: var(--warning-soft); color: var(--warning-color); }
        .badge-disetujui { background: var(--primary-soft); color: var(--primary-color); }
        .badge-dipinjam { background: var(--info-soft); color: var(--info-color); }
        .badge-selesai { background: var(--success-soft); color: var(--success-color); }
        .badge-ditolak { background: var(--danger-soft); color: var(--danger-color); }
        .badge-proses_pengembalian { background: var(--warning-soft); color: var(--warning-color); }

        /* History Grid */
        .history-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 20px;
        }

        .history-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 20px;
            transition: var(--transition);
            position: relative;
        }

        .history-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
            transform: translateY(-2px);
        }

        .history-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 3px;
            border-radius: 16px 16px 0 0;
        }

        .history-card.menunggu::before { background: var(--warning-color); }
        .history-card.disetujui::before { background: var(--primary-color); }
        .history-card.dipinjam::before { background: var(--info-color); }
        .history-card.selesai::before { background: var(--success-color); }
        .history-card.ditolak::before { background: var(--danger-color); }
        .history-card.proses_pengembalian::before { background: var(--warning-color); }

        .history-card.overdue {
            border-left: 3px solid var(--danger-color);
        }

        .history-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .history-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 4px;
        }

        .history-subtitle {
            font-size: 0.8rem;
            color: var(--gray-600);
            display: flex;
            align-items: center;
            gap: 8px;
            flex-wrap: wrap;
        }

        .badge-overdue {
            background: var(--danger-soft);
            color: var(--danger-color);
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: 500;
        }

        .history-details {
            margin-bottom: 16px;
        }

        .detail-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid var(--gray-100);
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            color: var(--gray-600);
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .detail-value {
            font-weight: 500;
            color: var(--gray-800);
            font-size: 0.85rem;
            text-align: right;
        }

        .badge-count {
            background: var(--primary-soft);
            color: var(--primary-color);
            border-radius: 20px;
            padding: 2px 8px;
            font-size: 0.7rem;
            font-weight: 600;
        }

        /* Action Buttons */
        .history-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            margin-top: 16px;
            padding-top: 16px;
            border-top: 1px solid var(--gray-200);
        }

        .action-btn {
            flex: 1;
            padding: 8px 12px;
            border-radius: 10px;
            font-size: 0.8rem;
            font-weight: 500;
            text-align: center;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            text-decoration: none;
        }

        .action-btn:hover {
            transform: translateY(-1px);
        }

        .btn-detail {
            background: var(--primary-soft);
            color: var(--primary-color);
        }
        .btn-detail:hover { background: var(--primary-color); color: white; }

        .btn-return {
            background: var(--info-soft);
            color: var(--info-color);
        }
        .btn-return:hover { background: var(--info-color); color: white; }

        .btn-cancel {
            background: var(--danger-soft);
            color: var(--danger-color);
        }
        .btn-cancel:hover { background: var(--danger-color); color: white; }

        .btn-waiting {
            background: var(--gray-100);
            color: var(--gray-600);
            cursor: not-allowed;
        }

        .btn-qr {
            background: var(--gray-100);
            color: var(--gray-700);
        }
        .btn-qr:hover { background: var(--primary-soft); color: var(--primary-color); }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 50px 20px;
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state h4 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray-500);
            font-size: 0.85rem;
            margin-bottom: 16px;
        }

        /* Summary Section */
        .summary-section {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 20px;
            margin-top: 24px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 16px;
            text-align: center;
        }

        .summary-item {
            padding: 12px;
            border-radius: 12px;
            background: var(--gray-50);
        }

        .summary-number {
            font-size: 1.3rem;
            font-weight: 700;
            margin-bottom: 4px;
        }

        .summary-label {
            font-size: 0.75rem;
            color: var(--gray-600);
        }

        /* Status Sections */
        .status-section {
            display: none;
        }

        .status-section.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Footer */
        .dashboard-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid var(--gray-200);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.85rem;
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
        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .summary-grid { grid-template-columns: repeat(3, 1fr); }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
            }
            .sidebar.show {
                transform: translateX(0);
            }
            .main-content, .main-content.expanded {
                margin-left: 0;
            }
            .mobile-menu-toggle {
                display: flex;
            }
            .sidebar-toggle {
                display: none;
            }
            .history-grid {
                grid-template-columns: 1fr;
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
            .stats-grid {
                grid-template-columns: 1fr;
            }
            .card-header {
                flex-direction: column;
                align-items: flex-start;
            }
            .status-tabs {
                width: 100%;
                overflow-x: auto;
                flex-wrap: nowrap;
                padding-bottom: 8px;
            }
            .status-tab {
                white-space: nowrap;
            }
            .summary-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .history-actions {
                flex-direction: column;
            }
            .action-btn {
                width: 100%;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            .summary-grid {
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
            <div class="user-avatar-sidebar">
                <?php 
                $namaPeminjam = session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User');
                $fotoProfil = $user['foto_profil'] ?? null;
                
                if (!empty($fotoProfil) && file_exists(FCPATH . $fotoProfil)): 
                ?>
                    <img src="<?= base_url($fotoProfil) ?>" alt="Foto Profil" style="width:100%;height:100%;object-fit:cover;">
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
                <a href="<?= base_url('peminjam/riwayat') ?>" class="nav-link active" data-tooltip="Riwayat Peminjaman">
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
                <h1><i class="fas fa-history me-2" style="color: var(--primary-color);"></i>Riwayat Peminjaman</h1>
                <p>Kelola dan lihat riwayat peminjaman alat Anda</p>
            </div>
        </div>
        
        <!-- Stats Overview -->
        <div class="stats-grid">
            <div class="stat-card" data-aos="fade-up">
                <div class="stat-header">
                    <div class="stat-icon total">
                        <i class="fas fa-list"></i>
                    </div>
                </div>
                <div class="stat-number"><?= count($riwayat ?? []) ?></div>
                <div class="stat-label">Total Peminjaman</div>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-header">
                    <div class="stat-icon active">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                </div>
                <div class="stat-number">
                    <?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (in_array($i['status'] ?? '', ['dipinjam', 'disetujui']) ? 1 : 0); }, 0) ?>
                </div>
                <div class="stat-label">Peminjaman Aktif</div>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-header">
                    <div class="stat-icon completed">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-number">
                    <?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'selesai' ? 1 : 0); }, 0) ?>
                </div>
                <div class="stat-label">Selesai</div>
            </div>
            
            <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-header">
                    <div class="stat-icon return">
                        <i class="fas fa-sync-alt"></i>
                    </div>
                </div>
                <div class="stat-number">
                    <?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'proses_pengembalian' ? 1 : 0); }, 0) ?>
                </div>
                <div class="stat-label">Proses Pengembalian</div>
            </div>
        </div>
        
        <!-- Filter Section -->
        <div class="content-card" data-aos="fade-up">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-filter"></i>
                    Filter Riwayat
                </h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('peminjam/riwayat') ?>" method="GET" class="row g-3">
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label">Status</label>
                        <select name="status" class="form-select" id="filterStatus">
                            <option value="all" <?= ($filter_status ?? '') == 'all' ? 'selected' : '' ?>>Semua Status</option>
                            <option value="menunggu" <?= ($filter_status ?? '') == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="disetujui" <?= ($filter_status ?? '') == 'disetujui' ? 'selected' : '' ?>>Disetujui</option>
                            <option value="dipinjam" <?= ($filter_status ?? '') == 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
                            <option value="proses_pengembalian" <?= ($filter_status ?? '') == 'proses_pengembalian' ? 'selected' : '' ?>>Proses Pengembalian</option>
                            <option value="selesai" <?= ($filter_status ?? '') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                            <option value="ditolak" <?= ($filter_status ?? '') == 'ditolak' ? 'selected' : '' ?>>Ditolak</option>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label">Bulan</label>
                        <select name="bulan" class="form-select" id="filterBulan">
                            <option value="">Semua Bulan</option>
                            <?php for($i = 1; $i <= 12; $i++): ?>
                                <option value="<?= sprintf('%02d', $i) ?>" <?= ($filter_bulan ?? '') == sprintf('%02d', $i) ? 'selected' : '' ?>>
                                    <?= date('F', mktime(0, 0, 0, $i, 1)) ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <label class="form-label">Tahun</label>
                        <select name="tahun" class="form-select" id="filterTahun">
                            <option value="">Semua Tahun</option>
                            <?php for($i = date('Y'); $i >= date('Y') - 5; $i--): ?>
                                <option value="<?= $i ?>" <?= ($filter_tahun ?? '') == $i ? 'selected' : '' ?>>
                                    <?= $i ?>
                                </option>
                            <?php endfor; ?>
                        </select>
                    </div>
                    <div class="col-md-3 col-sm-6 d-flex align-items-end">
                        <div class="d-flex gap-2 w-100">
                            <button type="submit" class="btn-primary-custom flex-grow-1 justify-content-center">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="<?= base_url('peminjam/riwayat') ?>" class="btn-outline-secondary">
                                <i class="fas fa-redo"></i>
                            </a>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Status Tabs -->
        <div class="content-card" data-aos="fade-up">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-chart-simple"></i>
                    Filter Berdasarkan Status
                </h3>
            </div>
            <div class="card-body">
                <div class="status-tabs">
                    <button class="status-tab active" data-status="all">
                        <i class="fas fa-list"></i> Semua
                        <span class="status-tab-count"><?= count($riwayat ?? []) ?></span>
                    </button>
                    <button class="status-tab" data-status="waiting">
                        <i class="fas fa-clock"></i> Menunggu
                        <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'menunggu' ? 1 : 0); }, 0) ?></span>
                    </button>
                    <button class="status-tab" data-status="active">
                        <i class="fas fa-hand-holding"></i> Aktif
                        <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (in_array($i['status'] ?? '', ['dipinjam', 'disetujui']) ? 1 : 0); }, 0) ?></span>
                    </button>
                    <button class="status-tab" data-status="proses_pengembalian">
                        <i class="fas fa-sync-alt"></i> Proses Pengembalian
                        <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'proses_pengembalian' ? 1 : 0); }, 0) ?></span>
                    </button>
                    <button class="status-tab" data-status="completed">
                        <i class="fas fa-check-circle"></i> Selesai
                        <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'selesai' ? 1 : 0); }, 0) ?></span>
                    </button>
                    <button class="status-tab" data-status="rejected">
                        <i class="fas fa-times-circle"></i> Ditolak
                        <span class="status-tab-count"><?= array_reduce($riwayat ?? [], function($c, $i) { return $c + (($i['status'] ?? '') == 'ditolak' ? 1 : 0); }, 0) ?></span>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Section: Semua Riwayat -->
        <div class="status-section active" id="section-all">
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history"></i>
                        Semua Riwayat Peminjaman
                    </h3>
                </div>
                <div class="card-body">
                    <?php if (!empty($riwayat)): ?>
                        <div class="history-grid">
                            <?php foreach ($riwayat as $r): 
                                $is_overdue = ($r['status'] == 'dipinjam' && !empty($r['tanggal_kembali']) && strtotime($r['tanggal_kembali']) < time());
                            ?>
                            <div class="history-card <?= $r['status'] ?> <?= $is_overdue ? 'overdue' : '' ?>">
                                <div class="history-header">
                                    <div>
                                        <h4 class="history-title">#<?= str_pad($r['id_peminjaman'], 5, '0', STR_PAD_LEFT) ?></h4>
                                        <div class="history-subtitle">
                                            <i class="fas fa-boxes"></i> <?= $r['total_alat'] ?? 0 ?> alat
                                            <?php if ($is_overdue): ?>
                                                <span class="badge-overdue"><i class="fas fa-exclamation-triangle"></i> Telat</span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <span class="status-badge badge-<?= $r['status'] ?>">
                                        <i class="fas fa-circle"></i> <?= ucfirst(str_replace('_', ' ', $r['status'])) ?>
                                    </span>
                                </div>
                                
                                <div class="history-details">
                                    <div class="detail-item">
                                        <span class="detail-label"><i class="fas fa-calendar-alt"></i> Tanggal Pinjam</span>
                                        <span class="detail-value"><?= !empty($r['tanggal_pinjam']) ? date('d/m/Y', strtotime($r['tanggal_pinjam'])) : '-' ?></span>
                                    </div>
                                    <div class="detail-item">
                                        <span class="detail-label"><i class="fas fa-calendar-check"></i> Tanggal Kembali</span>
                                        <span class="detail-value"><?= !empty($r['tanggal_kembali']) ? date('d/m/Y', strtotime($r['tanggal_kembali'])) : '-' ?></span>
                                    </div>
                                    <?php if($r['status'] == 'selesai' && isset($r['total_denda']) && $r['total_denda'] > 0): ?>
                                    <div class="detail-item">
                                        <span class="detail-label text-danger"><i class="fas fa-money-bill-wave"></i> Denda</span>
                                        <span class="detail-value text-danger">Rp <?= number_format($r['total_denda'], 0, ',', '.') ?></span>
                                    </div>
                                    <?php endif; ?>
                                </div>
                                
                                <div class="history-actions">
                                    <a href="<?= base_url('peminjam/riwayat/detail/' . $r['id_peminjaman']) ?>" class="action-btn btn-detail">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    
                                    <?php if(in_array($r['status'], ['disetujui', 'dipinjam']) && !empty($r['qr_code_token'])): ?>
                                    <a href="<?= base_url('peminjam/riwayat/qrcode/' . $r['id_peminjaman']) ?>" class="action-btn btn-qr">
                                        <i class="fas fa-qrcode"></i> QR Code
                                    </a>
                                    <?php endif; ?>
                                    
                                    <?php if($r['status'] == 'menunggu'): ?>
                                    <button class="action-btn btn-cancel" onclick="cancelLoan(<?= $r['id_peminjaman'] ?>)">
                                        <i class="fas fa-times"></i> Batalkan
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if($r['status'] == 'dipinjam'): ?>
                                    <button class="action-btn btn-return <?= $is_overdue ? 'btn-danger' : '' ?>" onclick="ajukanPengembalian(<?= $r['id_peminjaman'] ?>)">
                                        <i class="fas fa-undo"></i> <?= $is_overdue ? 'Segera Kembalikan' : 'Ajukan Pengembalian' ?>
                                    </button>
                                    <?php endif; ?>
                                    
                                    <?php if($r['status'] == 'proses_pengembalian'): ?>
                                    <button class="action-btn btn-waiting" disabled>
                                        <i class="fas fa-clock"></i> Menunggu Konfirmasi
                                    </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state">
                            <i class="fas fa-inbox"></i>
                            <h4>Belum Ada Riwayat</h4>
                            <p>Anda belum pernah melakukan peminjaman alat</p>
                            <a href="<?= base_url('peminjam/tools') ?>" class="btn-primary-custom">
                                <i class="fas fa-plus"></i> Pinjam Alat Sekarang
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Section: Menunggu -->
        <div class="status-section" id="section-waiting">
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-clock"></i> Menunggu Persetujuan</h3>
                </div>
                <div class="card-body">
                    <?php $menunggu = array_filter($riwayat ?? [], fn($r) => ($r['status'] ?? '') == 'menunggu'); ?>
                    <?php if (!empty($menunggu)): ?>
                        <div class="history-grid">
                            <?php foreach ($menunggu as $r): ?>
                            <div class="history-card menunggu">
                                <div class="history-header">
                                    <div>
                                        <h4 class="history-title">#<?= str_pad($r['id_peminjaman'], 5, '0', STR_PAD_LEFT) ?></h4>
                                        <div class="history-subtitle"><i class="fas fa-boxes"></i> <?= $r['total_alat'] ?? 0 ?> alat</div>
                                    </div>
                                    <span class="status-badge badge-menunggu"><i class="fas fa-circle"></i> Menunggu</span>
                                </div>
                                <div class="history-details">
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-alt"></i> Tanggal Pinjam</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></span></div>
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-check"></i> Tanggal Kembali</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></span></div>
                                </div>
                                <div class="history-actions">
                                    <a href="<?= base_url('peminjam/riwayat/detail/' . $r['id_peminjaman']) ?>" class="action-btn btn-detail"><i class="fas fa-eye"></i> Detail</a>
                                    <button class="action-btn btn-cancel" onclick="cancelLoan(<?= $r['id_peminjaman'] ?>)"><i class="fas fa-times"></i> Batalkan</button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state"><i class="fas fa-clock"></i><h4>Tidak Ada Menunggu</h4><p>Semua pengajuan sudah diproses</p></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Section: Aktif -->
        <div class="status-section" id="section-active">
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-hand-holding"></i> Peminjaman Aktif</h3>
                </div>
                <div class="card-body">
                    <?php $aktif = array_filter($riwayat ?? [], fn($r) => in_array($r['status'] ?? '', ['dipinjam', 'disetujui'])); ?>
                    <?php if (!empty($aktif)): ?>
                        <div class="history-grid">
                            <?php foreach ($aktif as $r): 
                                $is_overdue = ($r['status'] == 'dipinjam' && !empty($r['tanggal_kembali']) && strtotime($r['tanggal_kembali']) < time());
                            ?>
                            <div class="history-card <?= $r['status'] ?> <?= $is_overdue ? 'overdue' : '' ?>">
                                <div class="history-header">
                                    <div>
                                        <h4 class="history-title">#<?= str_pad($r['id_peminjaman'], 5, '0', STR_PAD_LEFT) ?></h4>
                                        <div class="history-subtitle"><i class="fas fa-boxes"></i> <?= $r['total_alat'] ?? 0 ?> alat <?= $is_overdue ? '<span class="badge-overdue"><i class="fas fa-exclamation-triangle"></i> Telat</span>' : '' ?></div>
                                    </div>
                                    <span class="status-badge badge-<?= $r['status'] ?>"><i class="fas fa-circle"></i> <?= ucfirst($r['status']) ?></span>
                                </div>
                                <div class="history-details">
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-alt"></i> Tanggal Pinjam</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></span></div>
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-check"></i> Tanggal Kembali</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></span></div>
                                </div>
                                <div class="history-actions">
                                    <a href="<?= base_url('peminjam/riwayat/detail/' . $r['id_peminjaman']) ?>" class="action-btn btn-detail"><i class="fas fa-eye"></i> Detail</a>
                                    <?php if(!empty($r['qr_code_token'])): ?>
                                    <a href="<?= base_url('peminjam/riwayat/qrcode/' . $r['id_peminjaman']) ?>" class="action-btn btn-qr"><i class="fas fa-qrcode"></i> QR Code</a>
                                    <?php endif; ?>
                                    <?php if($r['status'] == 'dipinjam'): ?>
                                    <button class="action-btn btn-return" onclick="ajukanPengembalian(<?= $r['id_peminjaman'] ?>)"><i class="fas fa-undo"></i> Ajukan Pengembalian</button>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state"><i class="fas fa-hand-holding"></i><h4>Tidak Ada Peminjaman Aktif</h4><p>Anda tidak sedang meminjam alat apapun</p><a href="<?= base_url('peminjam/tools') ?>" class="btn-primary-custom"><i class="fas fa-plus"></i> Pinjam Alat</a></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Section: Proses Pengembalian -->
        <div class="status-section" id="section-proses_pengembalian">
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-sync-alt"></i> Proses Pengembalian</h3>
                </div>
                <div class="card-body">
                    <?php $proses = array_filter($riwayat ?? [], fn($r) => ($r['status'] ?? '') == 'proses_pengembalian'); ?>
                    <?php if (!empty($proses)): ?>
                        <div class="history-grid">
                            <?php foreach ($proses as $r): ?>
                            <div class="history-card proses_pengembalian">
                                <div class="history-header">
                                    <div><h4 class="history-title">#<?= str_pad($r['id_peminjaman'], 5, '0', STR_PAD_LEFT) ?></h4><div class="history-subtitle"><i class="fas fa-boxes"></i> <?= $r['total_alat'] ?? 0 ?> alat</div></div>
                                    <span class="status-badge badge-proses_pengembalian"><i class="fas fa-circle"></i> Proses Pengembalian</span>
                                </div>
                                <div class="history-details">
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-alt"></i> Tanggal Pinjam</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></span></div>
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-check"></i> Tanggal Kembali</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></span></div>
                                </div>
                                <div class="history-actions">
                                    <a href="<?= base_url('peminjam/riwayat/detail/' . $r['id_peminjaman']) ?>" class="action-btn btn-detail"><i class="fas fa-eye"></i> Detail</a>
                                    <button class="action-btn btn-waiting" disabled><i class="fas fa-clock"></i> Menunggu Konfirmasi</button>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state"><i class="fas fa-sync-alt"></i><h4>Tidak Ada Proses Pengembalian</h4></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Section: Selesai -->
        <div class="status-section" id="section-completed">
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-check-circle"></i> Selesai</h3>
                </div>
                <div class="card-body">
                    <?php $selesai = array_filter($riwayat ?? [], fn($r) => ($r['status'] ?? '') == 'selesai'); ?>
                    <?php if (!empty($selesai)): ?>
                        <div class="history-grid">
                            <?php foreach ($selesai as $r): ?>
                            <div class="history-card selesai">
                                <div class="history-header">
                                    <div><h4 class="history-title">#<?= str_pad($r['id_peminjaman'], 5, '0', STR_PAD_LEFT) ?></h4><div class="history-subtitle"><i class="fas fa-boxes"></i> <?= $r['total_alat'] ?? 0 ?> alat</div></div>
                                    <span class="status-badge badge-selesai"><i class="fas fa-circle"></i> Selesai</span>
                                </div>
                                <div class="history-details">
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-alt"></i> Tanggal Pinjam</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></span></div>
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-check"></i> Tanggal Kembali</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></span></div>
                                    <?php if(isset($r['total_denda']) && $r['total_denda'] > 0): ?>
                                    <div class="detail-item"><span class="detail-label text-danger"><i class="fas fa-money-bill-wave"></i> Denda</span><span class="detail-value text-danger">Rp <?= number_format($r['total_denda'], 0, ',', '.') ?></span></div>
                                    <?php endif; ?>
                                </div>
                                <div class="history-actions">
                                    <a href="<?= base_url('peminjam/riwayat/detail/' . $r['id_peminjaman']) ?>" class="action-btn btn-detail"><i class="fas fa-eye"></i> Detail</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state"><i class="fas fa-check-circle"></i><h4>Belum Ada Riwayat Selesai</h4></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Section: Ditolak -->
        <div class="status-section" id="section-rejected">
            <div class="content-card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-times-circle"></i> Ditolak</h3>
                </div>
                <div class="card-body">
                    <?php $ditolak = array_filter($riwayat ?? [], fn($r) => ($r['status'] ?? '') == 'ditolak'); ?>
                    <?php if (!empty($ditolak)): ?>
                        <div class="history-grid">
                            <?php foreach ($ditolak as $r): ?>
                            <div class="history-card ditolak">
                                <div class="history-header">
                                    <div><h4 class="history-title">#<?= str_pad($r['id_peminjaman'], 5, '0', STR_PAD_LEFT) ?></h4><div class="history-subtitle"><i class="fas fa-boxes"></i> <?= $r['total_alat'] ?? 0 ?> alat</div></div>
                                    <span class="status-badge badge-ditolak"><i class="fas fa-circle"></i> Ditolak</span>
                                </div>
                                <div class="history-details">
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-alt"></i> Tanggal Pinjam</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_pinjam'])) ?></span></div>
                                    <div class="detail-item"><span class="detail-label"><i class="fas fa-calendar-check"></i> Tanggal Kembali</span><span class="detail-value"><?= date('d/m/Y', strtotime($r['tanggal_kembali'])) ?></span></div>
                                </div>
                                <div class="history-actions">
                                    <a href="<?= base_url('peminjam/riwayat/detail/' . $r['id_peminjaman']) ?>" class="action-btn btn-detail"><i class="fas fa-eye"></i> Detail</a>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="empty-state"><i class="fas fa-times-circle"></i><h4>Tidak Ada Peminjaman Ditolak</h4></div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        
        <!-- Summary Section -->
        <div class="summary-section" data-aos="fade-up">
            <div class="card-header" style="padding: 0 0 16px 0;">
                <h3 class="card-title"><i class="fas fa-chart-pie"></i> Ringkasan Status</h3>
            </div>
            <div class="summary-grid">
                <div class="summary-item"><div class="summary-number" style="color: var(--info-color);"><?= array_reduce($riwayat ?? [], fn($c, $i) => $c + (in_array($i['status'] ?? '', ['dipinjam', 'disetujui']) ? 1 : 0), 0) ?></div><div class="summary-label">Aktif</div></div>
                <div class="summary-item"><div class="summary-number" style="color: var(--warning-color);"><?= array_reduce($riwayat ?? [], fn($c, $i) => $c + (($i['status'] ?? '') == 'menunggu' ? 1 : 0), 0) ?></div><div class="summary-label">Menunggu</div></div>
                <div class="summary-item"><div class="summary-number" style="color: var(--warning-color);"><?= array_reduce($riwayat ?? [], fn($c, $i) => $c + (($i['status'] ?? '') == 'proses_pengembalian' ? 1 : 0), 0) ?></div><div class="summary-label">Proses Pengembalian</div></div>
                <div class="summary-item"><div class="summary-number" style="color: var(--success-color);"><?= array_reduce($riwayat ?? [], fn($c, $i) => $c + (($i['status'] ?? '') == 'selesai' ? 1 : 0), 0) ?></div><div class="summary-label">Selesai</div></div>
                <div class="summary-item"><div class="summary-number" style="color: var(--danger-color);"><?= array_reduce($riwayat ?? [], fn($c, $i) => $c + (($i['status'] ?? '') == 'ditolak' ? 1 : 0), 0) ?></div><div class="summary-label">Ditolak</div></div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="dashboard-footer">
            <p>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Data diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></p>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        AOS.init({ duration: 800, once: true, offset: 50 });
        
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
                } else {
                    mobileMenuToggle.hide();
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
            $(window).resize(handleResponsive);
            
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
                }
            });
            
            sidebarOverlay.click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                }
            });
            
            $('.nav-link').click(function() {
                if (window.innerWidth < 992) {
                    sidebar.removeClass('show');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                }
            });
            
            // Logout confirmation
            $('#btnLogout').click(function(e) {
                e.preventDefault();
                const href = $(this).attr('href');
                Swal.fire({
                    title: 'Keluar?', text: 'Anda yakin ingin keluar?', icon: 'question',
                    showCancelButton: true, confirmButtonColor: '#ef4444', cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Keluar!', cancelButtonText: 'Batal'
                }).then((result) => { if (result.isConfirmed) window.location.href = href; });
            });
            
            // Update time
            function updateTime() {
                const now = new Date();
                $('#currentTime').text(now.toLocaleTimeString('id-ID', { hour12: false, hour: '2-digit', minute: '2-digit', second: '2-digit' }));
            }
            setInterval(updateTime, 1000);
            
            // Status tab switching
            const savedStatus = localStorage.getItem('activeHistoryTab') || 'all';
            $('.status-tab').click(function() {
                const status = $(this).data('status');
                $('.status-tab').removeClass('active');
                $(this).addClass('active');
                $('.status-section').removeClass('active');
                $(`#section-${status}`).addClass('active');
                localStorage.setItem('activeHistoryTab', status);
            });
            $(`.status-tab[data-status="${savedStatus}"]`).click();
            
            // Hover effects
            $('.history-card, .stat-card, .content-card').hover(
                function() { $(this).css('transform', 'translateY(-2px)'); },
                function() { $(this).css('transform', 'translateY(0)'); }
            );
        });
        
        function showLoading() { $('#loadingOverlay').fadeIn(); }
        function hideLoading() { $('#loadingOverlay').fadeOut(); }
        
        function ajukanPengembalian(loanId) {
            Swal.fire({
                title: 'Ajukan Pengembalian?',
                html: `<p>Anda akan mengajukan pengembalian untuk peminjaman #${loanId.toString().padStart(5, '0')}</p><div class="alert alert-info mt-2"><i class="fas fa-info-circle"></i> Setelah diajukan, petugas akan memverifikasi kondisi alat.</div>`,
                icon: 'question', showCancelButton: true, confirmButtonColor: '#3b82f6',
                confirmButtonText: 'Ya, Ajukan!', cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading();
                    fetch(`<?= base_url('peminjam/riwayat/ajukanPengembalian/') ?>${loanId}`, {
                        method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(response => response.json())
                    .then(data => {
                        hideLoading();
                        Swal.fire({ icon: data.status === 'success' ? 'success' : 'error', title: data.status === 'success' ? 'Berhasil!' : 'Gagal!', text: data.message, confirmButtonColor: '#4f46e5' })
                        .then(() => { if (data.status === 'success') location.reload(); });
                    })
                    .catch(() => { hideLoading(); Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan pada server', confirmButtonColor: '#4f46e5' }); });
                }
            });
        }
        
        function cancelLoan(loanId) {
            Swal.fire({
                title: 'Batalkan Peminjaman?', text: 'Apakah Anda yakin ingin membatalkan peminjaman ini?',
                icon: 'warning', showCancelButton: true, confirmButtonColor: '#ef4444',
                confirmButtonText: 'Ya, Batalkan!', cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading();
                    fetch(`<?= base_url('peminjam/riwayat/cancel/') ?>${loanId}`, {
                        method: 'POST', headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                    })
                    .then(response => response.json())
                    .then(data => {
                        hideLoading();
                        Swal.fire({ icon: data.status === 'success' ? 'success' : 'error', title: data.status === 'success' ? 'Berhasil!' : 'Gagal!', text: data.message, confirmButtonColor: '#4f46e5' })
                        .then(() => { if (data.status === 'success') location.reload(); });
                    })
                    .catch(() => { hideLoading(); Swal.fire({ icon: 'error', title: 'Error!', text: 'Terjadi kesalahan pada server', confirmButtonColor: '#4f46e5' }); });
                }
            });
        }
    </script>
</body>
</html>