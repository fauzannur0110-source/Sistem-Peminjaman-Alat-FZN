<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Dashboard' ?> - Sistem Peminjaman Alat</title>
    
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

        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        /* Stats Grid */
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
    align-items: center; /* Tengah horizontal */
    text-align: center;
}

.stat-card:hover {
    box-shadow: var(--shadow-md);
    border-color: var(--primary-light);
}

.stat-header {
    display: flex;
    justify-content: center;
    align-items: center;
    margin-bottom: 16px;
    width: 100%;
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

/* Warna ikon */
.stat-icon.tools {
    background: var(--primary-soft);
    color: var(--primary-color);
}

.stat-icon.pending {
    background: var(--warning-soft);
    color: var(--warning-color);
}

.stat-icon.loans {
    background: var(--success-soft);
    color: var(--success-color);
}

.stat-icon.low-stock {
    background: var(--danger-soft);
    color: var(--danger-color);
}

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

        /* Dashboard Content */
        .dashboard-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .section-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
        }

        .section-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .section-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .section-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .section-title i {
            color: var(--primary-color);
        }

        /* Button Styles */
        .btn-primary-custom {
            background: var(--primary-soft);
            color: var(--primary-color);
            border: 1px solid transparent;
            padding: 8px 16px;
            border-radius: 10px;
            font-size: 0.9rem;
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

        .btn-sm {
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        .btn-custom {
            background: var(--primary-soft);
            color: var(--primary-color);
            border: 1px solid transparent;
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            border: none;
            cursor: pointer;
        }

        .btn-custom:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-custom.w-100 {
            width: 100%;
            justify-content: center;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
            flex: 1;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
        }

        .table thead th {
            background: var(--gray-50);
            padding: 12px 16px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-700);
            border-bottom: 1px solid var(--gray-200);
            text-align: left;
        }

        .table tbody td {
            padding: 12px 16px;
            font-size: 0.9rem;
            color: var(--gray-700);
            border-bottom: 1px solid var(--gray-200);
        }

        .table tbody tr:hover {
            background: var(--gray-50);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 0.8rem;
            font-weight: 500;
            min-width: 90px;
            text-align: center;
        }

        .status-menunggu {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .status-disetujui {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .status-ditolak {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .status-dipinjam {
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .status-selesai {
            background: var(--info-soft);
            color: var(--info-color);
        }

        /* Popular List */
        .popular-list {
            display: flex;
            flex-direction: column;
            gap: 12px;
            padding: 16px;
            max-height: 350px;
            overflow-y: auto;
        }

        .popular-list::-webkit-scrollbar {
            width: 6px;
        }

        .popular-list::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 10px;
        }

        .popular-list::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 10px;
        }

        .popular-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px;
            background: var(--gray-50);
            border-radius: 12px;
            transition: var(--transition);
            border-left: 3px solid var(--primary-color);
        }

        .popular-item:hover {
            background: var(--white);
            box-shadow: var(--shadow-sm);
            transform: translateX(5px);
        }

        .popular-rank {
            width: 32px;
            height: 32px;
            background: var(--primary-soft);
            color: var(--primary-color);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 0.9rem;
            flex-shrink: 0;
        }

        .popular-info {
            flex: 1;
        }

        .popular-info .name {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 2px;
            font-size: 0.95rem;
        }

        .popular-info .category {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        .popular-count {
            background: var(--success-soft);
            color: var(--success-color);
            padding: 4px 10px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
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
            font-size: 0.9rem;
            margin-bottom: 16px;
        }

        /* Notification Styles */
        .notification-icon-top {
            position: relative;
            width: 40px;
            height: 40px;
            background: var(--gray-100);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            font-size: 1.1rem;
            cursor: pointer;
            transition: var(--transition);
            border: 1px solid var(--gray-200);
        }

        .notification-icon-top:hover {
            background: var(--gray-200);
            color: var(--primary-color);
        }

        .notification-badge-top {
            position: absolute;
            top: -4px;
            right: -4px;
            background: var(--danger-color);
            color: white;
            font-size: 0.7rem;
            min-width: 18px;
            height: 18px;
            border-radius: 9px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px solid white;
        }

        .notification-dropdown {
            position: absolute;
            top: 50px;
            right: 0;
            width: 320px;
            background: white;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--gray-200);
            z-index: 1050;
            display: none;
            overflow: hidden;
        }

        .notification-dropdown.show {
            display: block;
        }

        .notification-header {
            padding: 12px 16px;
            background: var(--primary-soft);
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .notification-header h6 {
            font-size: 0.9rem;
            font-weight: 600;
            color: var(--primary-color);
            margin: 0;
        }

        .notification-header .btn-link {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 0.8rem;
            padding: 0;
        }

        .notification-list {
            max-height: 350px;
            overflow-y: auto;
        }

        .notification-item {
            display: flex;
            padding: 12px 16px;
            border-bottom: 1px solid var(--gray-200);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }

        .notification-item:hover {
            background: var(--gray-50);
        }

        .notification-item.unread {
            background: var(--primary-soft);
        }

        .notification-icon {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            flex-shrink: 0;
        }

        .notification-icon i {
            font-size: 1rem;
        }

        .notification-content {
            flex: 1;
        }

        .notification-title {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gray-800);
            margin-bottom: 2px;
        }

        .notification-text {
            font-size: 0.8rem;
            color: var(--gray-600);
            margin-bottom: 4px;
            line-height: 1.4;
        }

        .notification-time {
            font-size: 0.7rem;
            color: var(--gray-500);
        }

        .notification-dot {
            position: absolute;
            top: 16px;
            right: 16px;
            width: 8px;
            height: 8px;
            background: var(--primary-color);
            border-radius: 50%;
        }

        .notification-empty {
            text-align: center;
            padding: 30px 20px;
        }

        .notification-empty i {
            font-size: 2.5rem;
            color: var(--gray-300);
            margin-bottom: 12px;
        }

        .notification-empty p {
            font-size: 0.9rem;
            color: var(--gray-600);
            margin-bottom: 4px;
        }

        .notification-empty small {
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        .notification-footer {
            padding: 12px 16px;
            border-top: 1px solid var(--gray-200);
            text-align: center;
            background: var(--gray-50);
        }

        .notification-footer .btn-link {
            color: var(--primary-color);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
        }
        .mark-read-btn {
    background: rgba(99, 102, 241, 0.1); /* soft primary */
    color: #6366f1; /* sesuaikan dengan primary kamu */
    border: 1px solid rgba(99, 102, 241, 0.2);
    padding: 6px 12px;
    border-radius: 999px; /* pill style */
    font-size: 0.85rem;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
}

.mark-read-btn:hover {
    background: #6366f1;
    color: white;
    border-color: #6366f1;
}

.mark-read-btn:active {
    transform: scale(0.96);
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

        /* Responsive */
        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
            
            .dashboard-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .top-bar {
                margin-top: 60px;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            
            .quick-actions {
                width: 100%;
                flex-wrap: wrap;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .notification-dropdown {
                width: 280px;
                right: -20px;
            }
            
            .table-responsive {
                overflow-x: auto;
            }
            
            .table {
                min-width: 500px;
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
            
            .stat-number {
                font-size: 1.6rem;
            }
            
            .popular-list {
                padding: 12px;
            }
            
            .empty-state {
                padding: 30px 15px;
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
                <a href="<?= base_url('peminjam/dashboard') ?>" class="nav-link active" data-tooltip="Dashboard">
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
            <a href="<?= base_url('logout') ?>" class="logout-btn" onclick="return confirm('Yakin ingin logout?')">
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
                <h1>Dashboard Peminjam</h1>
                <p>Selamat datang, <?= explode(' ', $namaPeminjam)[0] ?>! <?= date('l, d F Y') ?></p>
            </div>
            
            <div class="quick-actions">
                <div class="notification-icon-top" id="notificationIcon">
                    <i class="fas fa-bell"></i>
                    <?php if(isset($unread_count) && $unread_count > 0): ?>
                    <span class="notification-badge-top" id="notificationCount"><?= $unread_count ?></span>
                    <?php endif; ?>
                </div>
                
                <!-- Notification Dropdown -->
                <div class="notification-dropdown" id="notificationDropdown">
                    <div class="notification-header">
                        <h6>Notifikasi</h6>
                        <?php if(isset($unread_count) && $unread_count > 0): ?>
                        <button class="mark-read-btn" onclick="markAllAsRead()">Tandai semua dibaca</button>
                        <?php endif; ?>
                    </div>
                    <div class="notification-list" id="notificationList">
                        <?php if(!empty($notifications)): ?>
                            <?php foreach($notifications as $notif): ?>
                            <div class="notification-item <?= empty($notif['is_dibaca']) ? 'unread' : '' ?>" 
                                 data-id="<?= $notif['id_notifikasi'] ?? '' ?>"
                                 onclick="markNotificationRead(<?= $notif['id_notifikasi'] ?? 0 ?>)">
                                <div class="notification-icon">
                                    <?php 
                                    $iconClass = 'fa-info-circle';
                                    $iconColor = 'var(--primary-color)';
                                    if(isset($notif['tipe'])) {
                                        if($notif['tipe'] == 'peminjaman') {
                                            $iconClass = 'fa-clipboard-list';
                                            $iconColor = 'var(--success-color)';
                                        } elseif($notif['tipe'] == 'pengembalian') {
                                            $iconClass = 'fa-undo-alt';
                                            $iconColor = 'var(--warning-color)';
                                        } elseif($notif['tipe'] == 'denda') {
                                            $iconClass = 'fa-exclamation-circle';
                                            $iconColor = 'var(--danger-color)';
                                        } elseif($notif['tipe'] == 'peringatan') {
                                            $iconClass = 'fa-exclamation-triangle';
                                            $iconColor = 'var(--warning-color)';
                                        }
                                    }
                                    ?>
                                    <i class="fas <?= $iconClass ?>" style="color: <?= $iconColor ?>"></i>
                                </div>
                                <div class="notification-content">
                                    <div class="notification-title"><?= $notif['judul'] ?? 'Notifikasi' ?></div>
                                    <div class="notification-text"><?= $notif['isi'] ?? '' ?></div>
                                    <div class="notification-time">
                                        <?= date('d/m/Y H:i', strtotime($notif['created_at'] ?? date('Y-m-d H:i:s'))) ?>
                                    </div>
                                </div>
                                <?php if(empty($notif['is_dibaca'])): ?>
                                <span class="notification-dot"></span>
                                <?php endif; ?>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="notification-empty">
                                <i class="fas fa-bell-slash"></i>
                                <p>Tidak ada notifikasi</p>
                                <small>Belum ada notifikasi untuk Anda</small>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="notification-footer">
                        <a href="<?= base_url('peminjam/notifications') ?>" class="btn-link">Lihat Semua Notifikasi</a>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Stats Overview -->
        <div class="stats-grid">

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon tools">
                <i class="fas fa-tools"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['total_alat'] ?? 0 ?></div>
        <div class="stat-label">Total Alat Tersedia</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon pending">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['menunggu'] ?? 0 ?></div>
        <div class="stat-label">Menunggu Persetujuan</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon loans">
                <i class="fas fa-hand-holding"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['pinjaman_aktif'] ?? 0 ?></div>
        <div class="stat-label">Peminjaman Aktif</div>
    </div>

    <div class="stat-card">
        <div class="stat-header">
            <div class="stat-icon low-stock">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
        <div class="stat-number"><?= $stats['telat'] ?? 0 ?></div>
        <div class="stat-label">Keterlambatan</div>
    </div>

</div>
        
        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Pinjaman Aktif -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-list"></i>
                        Pinjaman Aktif
                    </h3>
                    <a href="<?= base_url('peminjam/riwayat') ?>" class="btn-primary-custom btn-sm">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                
                <?php if (empty($pinjaman_aktif)): ?>
                    <div class="empty-state">
                        <i class="fas fa-inbox"></i>
                        <h4>Tidak ada pinjaman aktif</h4>
                        <p>Anda belum memiliki pinjaman alat yang sedang aktif</p>
                        <a href="<?= base_url('peminjam/tools') ?>" class="btn-primary-custom">
                            <i class="fas fa-plus me-2"></i>Ajukan Peminjaman
                        </a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Alat</th>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($pinjaman_aktif as $p): ?>
                                <tr>
                                    <td>
                                        <div class="fw-bold"><?= $p['nama_alat'] ?? '' ?></div>
                                        <small class="text-muted"><?= $p['nama_kategori'] ?? '' ?></small>
                                    </td>
                                    <td>
                                        <div><small>Pinjam:</small> <?= !empty($p['tanggal_pinjam']) ? date('d/m/Y', strtotime($p['tanggal_pinjam'])) : '' ?></div>
                                        <div><small>Kembali:</small> <?= !empty($p['tanggal_kembali']) ? date('d/m/Y', strtotime($p['tanggal_kembali'])) : '' ?></div>
                                    </td>
                                    <td>
                                        <?php 
                                        $status_class = '';
                                        if(isset($p['status'])) {
                                            if($p['status'] == 'menunggu') $status_class = 'menunggu';
                                            elseif($p['status'] == 'disetujui') $status_class = 'disetujui';
                                            elseif($p['status'] == 'ditolak') $status_class = 'ditolak';
                                            elseif($p['status'] == 'dipinjam') $status_class = 'dipinjam';
                                            elseif($p['status'] == 'selesai') $status_class = 'selesai';
                                        }
                                        ?>
                                        <span class="status-badge status-<?= $status_class ?>">
                                            <?= isset($p['status']) ? ucfirst($p['status']) : '' ?>
                                        </span>
                                    </td>
                                    <td>
                                        <?php if(isset($p['status']) && $p['status'] == 'dipinjam'): ?>
                                            <button class="btn-primary-custom btn-sm" onclick="kembalikanAlat(<?= $p['id_peminjaman'] ?? 0 ?>)">
                                                <i class="fas fa-undo"></i> Kembalikan
                                            </button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
            
            <!-- Alat Populer -->
            <div class="section-card">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-chart-line"></i>
                        Alat Populer
                    </h3>
                    <a href="<?= base_url('peminjam/tools') ?>" class="btn-primary-custom btn-sm">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                
                <?php if (empty($alat_populer)): ?>
                    <div class="empty-state">
                        <i class="fas fa-chart-bar"></i>
                        <h4>Belum ada data</h4>
                        <p>Belum ada alat yang sering dipinjam</p>
                    </div>
                <?php else: ?>
                    <div class="popular-list">
                        <?php foreach ($alat_populer as $index => $a): ?>
                        <div class="popular-item">
                            <div class="popular-rank"><?= $index + 1 ?></div>
                            <div class="popular-info">
                                <div class="name"><?= $a['nama_alat'] ?? '' ?></div>
                                <div class="category"><?= $a['nama_kategori'] ?? '' ?></div>
                            </div>
                            <div class="popular-count">
                                <?= $a['jumlah_pinjam'] ?? 0 ?>x
                            </div>
                        </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="p-3 pt-0">
                        <a href="<?= base_url('peminjam/tools') ?>" class="btn-custom w-100">
                            <i class="fas fa-plus me-2"></i>Ajukan Peminjaman Baru
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="dashboard-footer">
            <p class="mb-2">
                Sistem Peminjaman Alat &copy; <?= date('Y') ?> | 
                <span class="text-primary fw-bold"><?= $stats['total_alat'] ?? 0 ?> Alat Tersedia</span> • 
                <span class="text-success fw-bold"><?= $stats['pinjaman_aktif'] ?? 0 ?> Pinjaman Aktif</span> • 
                <span class="text-warning fw-bold"><?= $stats['menunggu'] ?? 0 ?> Menunggu</span>
            </p>
            <small class="text-muted">Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });
        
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
            
            // Notification handling
            const notificationIcon = $('#notificationIcon');
            const notificationDropdown = $('#notificationDropdown');
            
            notificationIcon.click(function(e) {
                e.stopPropagation();
                notificationDropdown.toggleClass('show');
                
                // Mark notifications as read when opening
                if(notificationDropdown.hasClass('show') && $('#notificationCount').length) {
                    $.ajax({
                        url: '<?= base_url("peminjam/dashboard/mark-notifications-read") ?>',
                        type: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        success: function(response) {
                            if(response.status === 'success') {
                                $('#notificationCount').remove();
                                $('.notification-item.unread').removeClass('unread');
                                $('.notification-dot').remove();
                            }
                        }
                    });
                }
            });
            
            // Close notification dropdown when clicking outside
            $(document).click(function(event) {
                if (!notificationIcon.is(event.target) && !notificationDropdown.is(event.target) && notificationDropdown.has(event.target).length === 0) {
                    notificationDropdown.removeClass('show');
                }
            });
            
            // Update time in footer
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
            
            // Card hover effects
            $('.stat-card, .section-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-2px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
            
            // Popular item hover effects
            $('.popular-item').hover(
                function() {
                    $(this).css('transform', 'translateX(5px)');
                },
                function() {
                    $(this).css('transform', 'translateX(0)');
                }
            );
        });
        
        // Fungsi untuk mengembalikan alat
        function kembalikanAlat(id) {
            if (!id || id === 0) {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'ID peminjaman tidak valid',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            Swal.fire({
                title: 'Konfirmasi Pengembalian',
                text: 'Apakah Anda yakin ingin mengembalikan alat ini?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Kembalikan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang mengembalikan alat',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    fetch(`<?= base_url('peminjam/riwayat/ajukanPengembalian/') ?>${id}`, {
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
                                confirmButtonText: 'OK'
                            }).then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal!',
                                text: data.message,
                                confirmButtonColor: '#4f46e5'
                            });
                        }
                    })
                    .catch(error => {
                        Swal.close();
                        Swal.fire({
                            icon: 'error',
                            title: 'Error!',
                            text: 'Terjadi kesalahan pada server',
                            confirmButtonColor: '#4f46e5'
                        });
                    });
                }
            });
        }

        // Fungsi untuk menandai satu notifikasi telah dibaca
        function markNotificationRead(notificationId) {
            if (!notificationId) return;
            
            $.ajax({
                url: '<?= base_url("peminjam/mark-notification-read") ?>',
                type: 'POST',
                data: { notification_id: notificationId },
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                },
                success: function(response) {
                    if (response.status === 'success') {
                        const notificationItem = $(`.notification-item[data-id="${notificationId}"]`);
                        notificationItem.removeClass('unread');
                        notificationItem.find('.notification-dot').remove();
                        
                        if (response.unread_count === 0) {
                            $('#notificationCount').remove();
                        } else if ($('#notificationCount').length) {
                            $('#notificationCount').text(response.unread_count);
                        }
                    }
                }
            });
        }
        
        // Mark all notifications as read
        function markAllAsRead() {
            Swal.fire({
                title: 'Tandai Semua Dibaca?',
                text: 'Semua notifikasi akan ditandai telah dibaca',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Tandai',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url("peminjam/notifications/mark-read") ?>',
                        type: 'POST',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        success: function(response) {
                            if (response.status === 'success') {
                                $('.notification-item').removeClass('unread');
                                $('.notification-dot').remove();
                                $('#notificationCount').remove();
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: 'Semua notifikasi telah ditandai dibaca',
                                    confirmButtonColor: '#4f46e5'
                                });
                            }
                        }
                    });
                }
            });
        }
        
    </script>
</body>
</html>