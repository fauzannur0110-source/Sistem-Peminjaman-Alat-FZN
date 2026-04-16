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

        .btn-success-custom {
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
            text-decoration: none;
        }

        .btn-success-custom:hover {
            background: var(--success-color);
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-warning-custom {
            background: var(--warning-color);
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

        .btn-warning-custom:hover {
            background: var(--warning-color);
            opacity: 0.9;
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

        /* Loan Header */
        .loan-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--gray-200);
            flex-wrap: wrap;
            gap: 20px;
        }

        .loan-id {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .loan-title {
            font-size: 1.2rem;
            font-weight: 500;
            color: var(--gray-600);
            margin-bottom: 12px;
        }

        .loan-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .loan-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.95rem;
            color: var(--gray-600);
        }

        .loan-meta i {
            color: var(--primary-color);
        }

        .loan-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Status Badge */
        .status-badge {
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 0.9rem;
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
            background: var(--info-soft);
            color: var(--info-color);
        }

        .badge-dipinjam {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-selesai {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .info-card {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            border: 1px solid var(--gray-200);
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
            width: 24px;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed var(--gray-200);
        }

        .info-item:last-child {
            margin-bottom: 0;
            padding-bottom: 0;
            border-bottom: none;
        }

        .info-label {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .info-value {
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
            padding: 16px 12px;
            vertical-align: middle;
            border-bottom-color: var(--gray-200);
        }

        .table thead th {
            background: var(--gray-50);
            color: var(--gray-700);
            font-weight: 600;
            font-size: 0.9rem;
            border-bottom: 1px solid var(--gray-200);
        }

        .table tbody tr:hover {
            background: var(--gray-50);
        }

        .table tfoot {
            background: var(--gray-50);
            font-weight: 600;
        }

        .badge-kondisi {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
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

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 28px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 7px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--gray-200);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 24px;
            padding-left: 20px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -4px;
            top: 4px;
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary-color);
            border: 2px solid var(--white);
            box-shadow: 0 0 0 1px var(--primary-color);
        }

        .timeline-item.completed::before {
            background: var(--success-color);
            box-shadow: 0 0 0 1px var(--success-color);
        }

        .timeline-item.current::before {
            background: var(--warning-color);
            box-shadow: 0 0 0 1px var(--warning-color);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0.7); }
            70% { box-shadow: 0 0 0 6px rgba(245, 158, 11, 0); }
            100% { box-shadow: 0 0 0 0 rgba(245, 158, 11, 0); }
        }

        .timeline-date {
            font-size: 0.85rem;
            color: var(--gray-600);
            margin-bottom: 4px;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .timeline-content {
            background: var(--gray-50);
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 0.95rem;
            color: var(--gray-800);
        }

        /* Status Tracking */
        .status-tracking {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 16px;
            margin-top: 16px;
        }

        .tracking-item {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            text-align: center;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .tracking-item.completed {
            background: var(--success-soft);
            border-color: var(--success-color);
        }

        .tracking-item.completed .tracking-icon {
            color: var(--success-color);
        }

        .tracking-item.active {
            background: var(--primary-soft);
            border-color: var(--primary-color);
        }

        .tracking-item.active .tracking-icon {
            color: var(--primary-color);
        }

        .tracking-item.pending {
            background: var(--gray-50);
            border-color: var(--gray-200);
            opacity: 0.7;
        }

        .tracking-icon {
            font-size: 2rem;
            color: var(--gray-400);
            margin-bottom: 12px;
        }

        .tracking-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gray-700);
            margin-bottom: 4px;
        }

        .tracking-date {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        /* Keterangan */
        .keterangan-box {
            background: var(--gray-50);
            border-radius: 10px;
            padding: 20px;
            border: 1px solid var(--gray-200);
        }

        .keterangan-box p {
            margin-bottom: 0;
            color: var(--gray-700);
            line-height: 1.6;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state h3 {
            color: var(--gray-700);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray-600);
            margin-bottom: 24px;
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

        .alert-warning {
            background: var(--warning-soft);
            color: var(--warning-color);
            border-left: 3px solid var(--warning-color);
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
            
            .loan-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .loan-actions {
                width: 100%;
            }
            
            .btn-primary-custom,
            .btn-success-custom,
            .btn-warning-custom,
            .btn-outline-secondary,
            .btn-outline-primary {
                width: 100%;
                justify-content: center;
            }
            
            .info-grid {
                grid-template-columns: 1fr;
            }
            
            .status-tracking {
                grid-template-columns: 1fr;
            }
            
            .table-responsive {
                margin: 0 -16px;
                padding: 0 16px;
                width: calc(100% + 32px);
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .loan-id {
                font-size: 1.5rem;
            }
            
            .loan-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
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
                <h1>Detail Peminjaman</h1>
                <p>Informasi lengkap tentang peminjaman alat</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/loans') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
                <button type="button" class="btn-outline-secondary" onclick="window.print()">
                    <i class="fas fa-print me-2"></i> Print
                </button>
            </div>
        </div>
        
        <?php if (isset($loan)): ?>
        <!-- Alert Messages -->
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
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-triangle me-3 mt-1"></i>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">Peringatan!</h6>
                        <p class="mb-0 small"><?= session()->getFlashdata('error') ?></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Loan Header Card -->
        <div class="content-card">
            <div class="card-body">
                <div class="loan-header">
                    <div>
                        <div class="loan-id">#<?= $loan['id_peminjaman'] ?></div>
                        <div class="loan-title"><?= $loan['nama_alat'] ?? 'Peminjaman Alat' ?></div>
                        <div class="loan-meta">
                            <span>
                                <i class="fas fa-user"></i> <?= $loan['nama_peminjam'] ?>
                            </span>
                            <span>
                                <i class="fas fa-tag"></i> <?= $loan['nama_kategori'] ?? 'Tanpa Kategori' ?>
                            </span>
                            <span class="status-badge badge-<?= str_replace(' ', '-', $loan['status']) ?>">
                                <i class="fas fa-circle"></i>
                                <?= ucfirst($loan['status']) ?>
                            </span>
                        </div>
                    </div>
                    
                    <div class="loan-actions">
                        <?php if ($loan['status'] == 'menunggu'): ?>
                            <a href="<?= base_url('admin/loans/approve/' . $loan['id_peminjaman']) ?>" class="btn-success-custom" onclick="return confirm('Setujui peminjaman ini?')">
                                <i class="fas fa-check me-1"></i> Setujui
                            </a>
                            <a href="<?= base_url('admin/loans/reject/' . $loan['id_peminjaman']) ?>" class="btn-warning-custom" onclick="return confirm('Tolak peminjaman ini?')">
                                <i class="fas fa-times me-1"></i> Tolak
                            </a>
                        <?php elseif ($loan['status'] == 'disetujui'): ?>
                            <a href="<?= base_url('admin/loans/process/' . $loan['id_peminjaman']) ?>" class="btn-warning-custom" onclick="return confirm('Proses peminjaman ini?')">
                                <i class="fas fa-play me-1"></i> Proses
                            </a>
                        <?php elseif ($loan['status'] == 'dipinjam'): ?>
                            <a href="<?= base_url('admin/loans/return/' . $loan['id_peminjaman']) ?>" class="btn-primary-custom">
                                <i class="fas fa-undo-alt me-1"></i> Kembalikan
                            </a>
                        <?php endif; ?>
                        
                        <a href="<?= base_url('admin/loans/edit/' . $loan['id_peminjaman']) ?>" class="btn-outline-primary">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                    </div>
                </div>
                
                <!-- Info Grid -->
                <div class="info-grid">
                    <div class="info-card">
                        <h4><i class="fas fa-info-circle"></i> Informasi Dasar</h4>
                        <div class="info-item">
                            <span class="info-label">Tanggal Pinjam</span>
                            <span class="info-value"><?= date('d/m/Y', strtotime($loan['tanggal_pinjam'])) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Tanggal Kembali</span>
                            <span class="info-value"><?= date('d/m/Y', strtotime($loan['tanggal_kembali'])) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Durasi</span>
                            <span class="info-value">
                                <?php 
                                $durasi = floor((strtotime($loan['tanggal_kembali']) - strtotime($loan['tanggal_pinjam'])) / (60 * 60 * 24));
                                echo $durasi . ' hari';
                                ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Dibuat Pada</span>
                            <span class="info-value"><?= date('d/m/Y H:i', strtotime($loan['created_at'])) ?></span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-user-graduate"></i> Informasi Peminjam</h4>
                        <div class="info-item">
                            <span class="info-label">Nama</span>
                            <span class="info-value"><?= $loan['nama_peminjam'] ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Kelas</span>
                            <span class="info-value"><?= $loan['kelas_peminjam'] ?? '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">No. HP</span>
                            <span class="info-value"><?= $loan['no_hp_peminjam'] ?? '-' ?></span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-chart-bar"></i> Statistik</h4>
                        <?php 
                        $totalItems = 0;
                        $totalJenis = 0;
                        if (!empty($loan['details'])) {
                            $totalJenis = count($loan['details']);
                            foreach ($loan['details'] as $detail) {
                                $totalItems += $detail['jumlah'];
                            }
                        }
                        ?>
                        <div class="info-item">
                            <span class="info-label">Total Unit</span>
                            <span class="info-value"><?= $totalItems ?> unit</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Jenis Alat</span>
                            <span class="info-value"><?= $totalJenis ?> jenis</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value">
                                <span class="status-badge badge-<?= str_replace(' ', '-', $loan['status']) ?>">
                                    <?= ucfirst($loan['status']) ?>
                                </span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Timeline Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-stream"></i>
                    Timeline Peminjaman
                </h3>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php
                    $timelineItems = [
                        [
                            'date' => $loan['created_at'],
                            'label' => 'Peminjaman dibuat',
                            'status' => 'created'
                        ],
                        [
                            'date' => $loan['tanggal_pinjam'],
                            'label' => 'Tanggal pinjam',
                            'status' => 'borrowed'
                        ],
                        [
                            'date' => $loan['tanggal_kembali'],
                            'label' => 'Tanggal kembali',
                            'status' => 'returned'
                        ]
                    ];
                    
                    if ($loan['status'] == 'selesai' && isset($loan['updated_at'])) {
                        $timelineItems[] = [
                            'date' => $loan['updated_at'],
                            'label' => 'Peminjaman selesai',
                            'status' => 'completed'
                        ];
                    }
                    
                    foreach ($timelineItems as $index => $item):
                        $isCompleted = false;
                        $isCurrent = false;
                        
                        if ($item['status'] == 'created' || 
                            ($item['status'] == 'borrowed' && in_array($loan['status'], ['disetujui', 'dipinjam', 'selesai'])) ||
                            ($item['status'] == 'returned' && $loan['status'] == 'selesai') ||
                            ($item['status'] == 'completed')) {
                            $isCompleted = true;
                        }
                        
                        if (($item['status'] == 'borrowed' && $loan['status'] == 'menunggu') ||
                            ($item['status'] == 'returned' && $loan['status'] == 'dipinjam')) {
                            $isCurrent = true;
                        }
                    ?>
                    <div class="timeline-item <?= $isCompleted ? 'completed' : '' ?> <?= $isCurrent ? 'current' : '' ?>">
                        <div class="timeline-date">
                            <i class="far fa-calendar-alt"></i>
                            <?= date('d F Y H:i', strtotime($item['date'])) ?>
                        </div>
                        <div class="timeline-content">
                            <?= $item['label'] ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Alat yang Dipinjam Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tools"></i>
                    Alat yang Dipinjam
                </h3>
                <span class="badge-count"><?= count($loan['details'] ?? []) ?> jenis</span>
            </div>
            <div class="card-body">
                <?php if (!empty($loan['details'])): ?>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Nama Alat</th>
                                    <th>Kategori</th>
                                    <th>Kondisi</th>
                                    <th class="text-center">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $totalJumlah = 0; ?>
                                <?php foreach ($loan['details'] as $index => $detail): ?>
                                <?php $totalJumlah += $detail['jumlah']; ?>
                                <tr>
                                    <td><?= $index + 1 ?></td>
                                    <td>
                                        <strong><?= $detail['nama_alat'] ?></strong>
                                        <?php if (isset($detail['stok'])): ?>
                                        <br>
                                        <small class="text-muted">Stok: <?= $detail['stok'] ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= $detail['nama_kategori'] ?? '-' ?></td>
                                    <td>
                                        <?php 
                                        $kondisiClass = '';
                                        switch($detail['kondisi'] ?? 'baik') {
                                            case 'baik':
                                                $kondisiClass = 'badge-baik';
                                                break;
                                            case 'rusak ringan':
                                                $kondisiClass = 'badge-rusak-ringan';
                                                break;
                                            case 'rusak berat':
                                                $kondisiClass = 'badge-rusak-berat';
                                                break;
                                            default:
                                                $kondisiClass = 'badge-secondary';
                                        }
                                        ?>
                                        <span class="badge-kondisi <?= $kondisiClass ?>">
                                            <?= ucfirst($detail['kondisi'] ?? 'baik') ?>
                                        </span>
                                    </td>
                                    <td class="text-center">
                                        <span class="badge" style="background: var(--primary-soft); color: var(--primary-color); padding: 6px 12px;">
                                            <?= $detail['jumlah'] ?> unit
                                        </span>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end fw-semibold">Total:</td>
                                    <td class="text-center fw-semibold"><?= $totalJumlah ?> unit</td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <i class="fas fa-box-open"></i>
                        <h5>Tidak Ada Alat</h5>
                        <p>Data detail alat tidak ditemukan untuk peminjaman ini</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Status Tracking Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-history"></i>
                    Tracking Status
                </h3>
            </div>
            <div class="card-body">
                <div class="status-tracking">
                    <div class="tracking-item <?= in_array($loan['status'], ['menunggu', 'disetujui', 'dipinjam', 'selesai']) ? 'completed' : 'active' ?>">
                        <div class="tracking-icon">
                            <i class="fas fa-plus-circle"></i>
                        </div>
                        <div class="tracking-label">Dibuat</div>
                        <div class="tracking-date"><?= date('d/m/Y', strtotime($loan['created_at'])) ?></div>
                    </div>
                    
                    <div class="tracking-item <?= in_array($loan['status'], ['disetujui', 'dipinjam', 'selesai']) ? 'completed' : ($loan['status'] == 'menunggu' ? 'active' : 'pending') ?>">
                        <div class="tracking-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <div class="tracking-label">Disetujui</div>
                        <div class="tracking-date">
                            <?= in_array($loan['status'], ['disetujui', 'dipinjam', 'selesai']) ? 'Ya' : 'Menunggu' ?>
                        </div>
                    </div>
                    
                    <div class="tracking-item <?= in_array($loan['status'], ['dipinjam', 'selesai']) ? 'completed' : ($loan['status'] == 'disetujui' ? 'active' : 'pending') ?>">
                        <div class="tracking-icon">
                            <i class="fas fa-hand-holding"></i>
                        </div>
                        <div class="tracking-label">Diproses</div>
                        <div class="tracking-date">
                            <?= in_array($loan['status'], ['dipinjam', 'selesai']) ? 'Ya' : 'Menunggu' ?>
                        </div>
                    </div>
                    
                    <div class="tracking-item <?= $loan['status'] == 'selesai' ? 'completed' : ($loan['status'] == 'dipinjam' ? 'active' : 'pending') ?>">
                        <div class="tracking-icon">
                            <i class="fas fa-check-double"></i>
                        </div>
                        <div class="tracking-label">Selesai</div>
                        <div class="tracking-date">
                            <?= $loan['status'] == 'selesai' ? 'Ya' : 'Dalam Proses' ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Keterangan Card -->
        <?php if (!empty($loan['keterangan'])): ?>
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-sticky-note"></i>
                    Keterangan
                </h3>
            </div>
            <div class="card-body">
                <div class="keterangan-box">
                    <p><?= nl2br($loan['keterangan']) ?></p>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
        <?php else: ?>
        <!-- No Data Found -->
        <div class="content-card">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-exclamation-triangle" style="color: var(--warning-color);"></i>
                    <h3>Peminjaman Tidak Ditemukan</h3>
                    <p>Data peminjaman yang Anda cari tidak ditemukan dalam sistem.</p>
                    <a href="<?= base_url('admin/loans') ?>" class="btn-primary-custom">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        </div>
        <?php endif; ?>
        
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
            
            // Check for overdue
            <?php if (isset($loan) && $loan['status'] == 'dipinjam'): ?>
            checkOverdue('<?= $loan['tanggal_kembali'] ?>', <?= $loan['id_peminjaman'] ?>);
            <?php endif; ?>
        });
        
        // Check if loan is overdue
        function checkOverdue(returnDate, loanId) {
            const today = new Date();
            const returnDateTime = new Date(returnDate);
            
            if (returnDateTime < today) {
                Swal.fire({
                    title: 'Peminjaman Terlambat!',
                    html: `
                        Peminjaman ini telah melewati tanggal pengembalian.<br>
                        <strong>Jatuh Tempo: ${returnDate}</strong>
                    `,
                    icon: 'warning',
                    confirmButtonText: 'Proses Pengembalian',
                    cancelButtonText: 'Nanti',
                    showCancelButton: true,
                    confirmButtonColor: '#f59e0b',
                    cancelButtonColor: '#6b7280',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = '<?= base_url('admin/loans/return/') ?>' + loanId;
                    }
                });
            }
        }
        
        // Show loading overlay
        function showLoading() {
            $('#loadingOverlay').fadeIn();
        }
        
        // Hide loading overlay
        function hideLoading() {
            $('#loadingOverlay').fadeOut();
        }
    </script>
</body>
</html>