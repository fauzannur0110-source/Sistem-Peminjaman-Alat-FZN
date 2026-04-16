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
        /* [Style yang sama seperti sebelumnya, ditambahkan style untuk kondisi grid] */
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

        .btn-danger-custom {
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
            text-decoration: none;
        }

        .btn-danger-custom:hover {
            background: var(--danger-color);
            opacity: 0.9;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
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

        /* Return Header */
        .return-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 24px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--gray-200);
            flex-wrap: wrap;
            gap: 20px;
        }

        .return-id {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 8px;
        }

        .return-title {
            font-size: 1.2rem;
            font-weight: 500;
            color: var(--gray-600);
            margin-bottom: 12px;
        }

        .return-meta {
            display: flex;
            align-items: center;
            gap: 16px;
            flex-wrap: wrap;
        }

        .return-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.95rem;
            color: var(--gray-600);
        }

        .return-meta i {
            color: var(--primary-color);
        }

        .return-actions {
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

        .badge-selesai {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-denda {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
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

        /* Table Styles */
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

        /* Condition Badges */
        .badge-kondisi {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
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

        .badge-hilang {
            background: var(--gray-200);
            color: var(--gray-600);
        }

        /* Condition Summary */
        .condition-summary {
            display: flex;
            gap: 16px;
            flex-wrap: wrap;
            margin-top: 8px;
        }

        .condition-item {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
        }

        .condition-count {
            font-weight: 600;
            font-size: 0.9rem;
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

        /* Denda Card */
        .denda-card {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 24px;
            border: 1px solid var(--gray-200);
            margin-top: 16px;
        }

        .denda-header {
            text-align: center;
            margin-bottom: 20px;
        }

        .denda-amount {
            font-size: 2rem;
            font-weight: 700;
            color: var(--danger-color);
            margin-bottom: 5px;
        }

        .denda-amount.text-success {
            color: var(--success-color);
        }

        .denda-label {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .denda-breakdown {
            border-top: 1px solid var(--gray-200);
            padding-top: 20px;
            margin-top: 20px;
        }

        .denda-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px dashed var(--gray-200);
        }

        .denda-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .denda-item-total {
            display: flex;
            justify-content: space-between;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 2px solid var(--gray-300);
            font-weight: 700;
            color: var(--danger-color);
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

        .alert-danger {
            background: var(--danger-soft);
            color: var(--danger-color);
            border-left: 3px solid var(--danger-color);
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

        /* Badge Count */
        .badge-count {
            background: var(--primary-soft);
            color: var(--primary-color);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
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
            
            .return-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .return-actions {
                width: 100%;
            }
            
            .btn-primary-custom,
            .btn-success-custom,
            .btn-warning-custom,
            .btn-outline-secondary,
            .btn-outline-primary,
            .btn-danger-custom {
                width: 100%;
                justify-content: center;
            }
            
            .info-grid {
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
            
            .return-id {
                font-size: 1.5rem;
            }
            
            .return-meta {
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
                <h1>Detail Pengembalian</h1>
                <p>Informasi lengkap tentang pengembalian alat</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/returns') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
    </a>
            </div>
        </div>
        
        <?php if (isset($return) && $return): ?>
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
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-triangle me-3 mt-1"></i>
                    <div class="flex-grow-1">
                        <h6 class="alert-heading mb-1">Error!</h6>
                        <p class="mb-0 small"><?= session()->getFlashdata('error') ?></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Return Header Card -->
        <div class="content-card">
            <div class="card-body">
                <div class="return-header">
                    <div>
                        <div class="return-id">#<?= str_pad($return['id_pengembalian'], 4, '0', STR_PAD_LEFT) ?></div>
                        <div class="return-title">Pengembalian dari Peminjaman #<?= str_pad($return['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?></div>
                        <div class="return-meta">
                            <span>
                                <i class="fas fa-user"></i> <?= $return['nama_peminjam'] ?? 'Tidak diketahui' ?>
                            </span>
                            <span>
                                <i class="fas fa-calendar"></i> <?= date('d/m/Y', strtotime($return['tanggal_dikembalikan'])) ?>
                            </span>
                            <span class="status-badge badge-selesai">
                                <i class="fas fa-check-circle"></i>
                                Selesai
                            </span>
                            <?php if (($return['total_denda'] ?? 0) > 0): ?>
                                <span class="status-badge badge-denda">
                                    <i class="fas fa-money-bill-wave"></i>
                                    Ada Denda
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <div class="return-actions">
                        <a href="<?= base_url('admin/returns/printReceipt/' . $return['id_pengembalian']) ?>" class="btn-primary-custom" target="_blank">
                            <i class="fas fa-print me-1"></i> Cetak Struk
                        </a>
                        <a href="<?= base_url('admin/returns/edit/' . $return['id_pengembalian']) ?>" class="btn-outline-primary">
                            <i class="fas fa-edit me-1"></i> Edit
                        </a>
                        <button onclick="confirmDelete(<?= $return['id_pengembalian'] ?>)" class="btn-danger-custom">
                            <i class="fas fa-trash me-1"></i> Hapus
                        </button>
                    </div>
                </div>
                
                <!-- Info Grid -->
                <div class="info-grid">
                    <div class="info-card">
                        <h4><i class="fas fa-info-circle"></i> Informasi Pengembalian</h4>
                        <div class="info-item">
                            <span class="info-label">ID Peminjaman</span>
                            <span class="info-value">#<?= str_pad($return['id_peminjaman'], 4, '0', STR_PAD_LEFT) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Tanggal Pinjam</span>
                            <span class="info-value"><?= isset($return['tanggal_pinjam']) ? date('d/m/Y', strtotime($return['tanggal_pinjam'])) : '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Jatuh Tempo</span>
                            <span class="info-value"><?= isset($return['tanggal_kembali']) ? date('d/m/Y', strtotime($return['tanggal_kembali'])) : '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Tanggal Dikembalikan</span>
                            <span class="info-value"><?= date('d/m/Y', strtotime($return['tanggal_dikembalikan'])) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Status</span>
                            <span class="info-value">
                                <span class="status-badge badge-selesai">Selesai</span>
                            </span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-user-graduate"></i> Informasi Peminjam</h4>
                        <div class="info-item">
                            <span class="info-label">Nama</span>
                            <span class="info-value"><?= $return['nama_peminjam'] ?? 'Tidak diketahui' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Username</span>
                            <span class="info-value"><?= $return['username'] ?? '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Kelas</span>
                            <span class="info-value"><?= $return['kelas'] ?? '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">NISN</span>
                            <span class="info-value"><?= $return['nisn'] ?? '-' ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">No. HP</span>
                            <span class="info-value"><?= $return['no_hp'] ?? '-' ?></span>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <h4><i class="fas fa-clipboard-list"></i> Ringkasan Pengembalian</h4>
                        <div class="info-item">
                            <span class="info-label">Total Alat</span>
                            <span class="info-value"><?= count($alat_details ?? []) ?> jenis</span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Total Unit</span>
                            <span class="info-value">
                                <?php 
                                $totalUnit = 0;
                                foreach ($alat_details as $alat) {
                                    $totalUnit += $alat['jumlah'];
                                }
                                echo $totalUnit . ' unit';
                                ?>
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Keterangan</span>
                            <span class="info-value"><?= $return['keterangan'] ?: 'Tidak ada keterangan' ?></span>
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
                    Timeline Peminjaman & Pengembalian
                </h3>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <?php
                    $timelineItems = [
                        [
                            'date' => $return['tanggal_pinjam'] ?? '',
                            'label' => 'Tanggal Pinjam',
                            'desc' => 'Peminjaman dimulai'
                        ],
                        [
                            'date' => $return['tanggal_kembali'] ?? '',
                            'label' => 'Jatuh Tempo',
                            'desc' => 'Batas waktu pengembalian'
                        ],
                        [
                            'date' => $return['tanggal_dikembalikan'],
                            'label' => 'Tanggal Dikembalikan',
                            'desc' => 'Alat dikembalikan'
                        ]
                    ];
                    
                    foreach ($timelineItems as $item):
                        if (empty($item['date'])) continue;
                    ?>
                    <div class="timeline-item completed">
                        <div class="timeline-date">
                            <i class="far fa-calendar-alt"></i>
                            <?= date('d F Y', strtotime($item['date'])) ?>
                        </div>
                        <div class="timeline-content">
                            <strong><?= $item['label'] ?></strong><br>
                            <small class="text-muted"><?= $item['desc'] ?></small>
                            <?php if ($item['label'] == 'Tanggal Dikembalikan' && isset($return['tanggal_kembali'])): 
                                $telat_hari = floor((strtotime($return['tanggal_dikembalikan']) - strtotime($return['tanggal_kembali'])) / (60 * 60 * 24));
                                $telat_hari = max(0, $telat_hari);
                                if ($telat_hari > 0): ?>
                                    <br><small class="text-danger">Terlambat <?= $telat_hari ?> hari</small>
                                <?php else: ?>
                                    <br><small class="text-success">Tepat waktu</small>
                                <?php endif; 
                            endif; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
        
        <!-- Alat yang Dikembalikan Card - REVISI DENGAN KONDISI PER ALAT -->
<div class="content-card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-tools"></i>
            Alat yang Dikembalikan
        </h3>
        <span class="badge-count"><?= count($return['detail_pengembalian'] ?? []) ?> jenis</span>
    </div>
    <div class="card-body">
        <?php if (!empty($return['detail_pengembalian'])): ?>
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th width="5%">No</th>
                            <th width="25%">Nama Alat</th>
                            <th width="15%">Kategori</th>
                            <th width="10%" class="text-center">Jumlah Dipinjam</th>
                            <th width="35%">Kondisi Saat Dikembalikan</th>
                            <th width="10%" class="text-center">Denda Kerusakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $totalJumlah = 0;
                        $totalBaik = 0;
                        $totalRusakRingan = 0;
                        $totalRusakBerat = 0;
                        $totalHilang = 0;
                        $totalDendaKerusakan = 0;
                        
                        // Ambil detail alat dari detail_pengembalian
                        $detail_pengembalian = $return['detail_pengembalian'] ?? [];
                        
                        // Ambil detail peminjaman untuk mendapatkan jumlah yang dipinjam
                        $alat_details = $alat_details ?? []; // dari controller
                        ?>
                        
                        <?php foreach ($detail_pengembalian as $index => $detail): ?>
                        <?php 
                            // Cari jumlah yang dipinjam untuk alat ini
                            $jumlah_dipinjam = 0;
                            foreach ($alat_details as $alat) {
                                if ($alat['id_alat'] == $detail['id_alat']) {
                                    $jumlah_dipinjam = $alat['jumlah'];
                                    break;
                                }
                            }
                            
                            $totalJumlah += $jumlah_dipinjam;
                            $totalBaik += $detail['kondisi_baik'] ?? 0;
                            $totalRusakRingan += $detail['kondisi_rusak_ringan'] ?? 0;
                            $totalRusakBerat += $detail['kondisi_rusak_berat'] ?? 0;
                            $totalHilang += $detail['kondisi_hilang'] ?? 0;
                            $totalDendaKerusakan += $detail['denda_kerusakan'] ?? 0;
                        ?>
                        <tr>
                            <td class="text-center"><?= $index + 1 ?></td>
                            <td>
                                <strong><?= htmlspecialchars($detail['nama_alat'] ?? 'Tidak diketahui') ?></strong>
                            </td>
                            <td><?= $detail['nama_kategori'] ?? 'Tanpa Kategori' ?></td>
                            <td class="text-center">
                                <span class="badge" style="background: var(--primary-soft); color: var(--primary-color); padding: 6px 12px;">
                                    <?= $jumlah_dipinjam ?> unit
                                </span>
                            </td>
                            <td>
                                <div class="condition-summary">
                                    <?php 
                                    $kondisi_baik = $detail['kondisi_baik'] ?? 0;
                                    $kondisi_rusak_ringan = $detail['kondisi_rusak_ringan'] ?? 0;
                                    $kondisi_rusak_berat = $detail['kondisi_rusak_berat'] ?? 0;
                                    $kondisi_hilang = $detail['kondisi_hilang'] ?? 0;
                                    ?>
                                    
                                    <?php if ($kondisi_baik > 0): ?>
                                        <span class="condition-item">
                                            <span class="badge-kondisi badge-baik">Baik</span>
                                            <span class="condition-count"><?= $kondisi_baik ?> unit</span>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($kondisi_rusak_ringan > 0): ?>
                                        <span class="condition-item">
                                            <span class="badge-kondisi badge-rusak-ringan">Rusak Ringan</span>
                                            <span class="condition-count"><?= $kondisi_rusak_ringan ?> unit</span>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($kondisi_rusak_berat > 0): ?>
                                        <span class="condition-item">
                                            <span class="badge-kondisi badge-rusak-berat">Rusak Berat</span>
                                            <span class="condition-count"><?= $kondisi_rusak_berat ?> unit</span>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($kondisi_hilang > 0): ?>
                                        <span class="condition-item">
                                            <span class="badge-kondisi badge-hilang">Hilang</span>
                                            <span class="condition-count"><?= $kondisi_hilang ?> unit</span>
                                        </span>
                                    <?php endif; ?>
                                    
                                    <?php if ($kondisi_baik == 0 && $kondisi_rusak_ringan == 0 && $kondisi_rusak_berat == 0 && $kondisi_hilang == 0): ?>
                                        <span class="text-muted">-</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-center">
                                <?php if (($detail['denda_kerusakan'] ?? 0) > 0): ?>
                                    <span class="text-danger fw-bold">
                                        Rp <?= number_format($detail['denda_kerusakan'], 0, ',', '.') ?>
                                    </span>
                                <?php else: ?>
                                    <span class="text-success">Rp 0</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                    <?php if (count($detail_pengembalian) > 1): ?>
                    <tfoot>
                        <tr style="background: var(--gray-100);">
                            <td colspan="3" class="text-end fw-bold">Total Keseluruhan:</td>
                            <td class="text-center fw-bold"><?= $totalJumlah ?> unit</td>
                            <td>
                                <div class="condition-summary">
                                    <?php if ($totalBaik > 0): ?>
                                        <span class="condition-item">
                                            <span class="badge-kondisi badge-baik">Baik</span>
                                            <span class="condition-count"><?= $totalBaik ?> unit</span>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($totalRusakRingan > 0): ?>
                                        <span class="condition-item">
                                            <span class="badge-kondisi badge-rusak-ringan">Rusak Ringan</span>
                                            <span class="condition-count"><?= $totalRusakRingan ?> unit</span>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($totalRusakBerat > 0): ?>
                                        <span class="condition-item">
                                            <span class="badge-kondisi badge-rusak-berat">Rusak Berat</span>
                                            <span class="condition-count"><?= $totalRusakBerat ?> unit</span>
                                        </span>
                                    <?php endif; ?>
                                    <?php if ($totalHilang > 0): ?>
                                        <span class="condition-item">
                                            <span class="badge-kondisi badge-hilang">Hilang</span>
                                            <span class="condition-count"><?= $totalHilang ?> unit</span>
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td class="text-center fw-bold text-danger">
                                Rp <?= number_format($totalDendaKerusakan, 0, ',', '.') ?>
                            </td>
                        </tr>
                    </tfoot>
                    <?php endif; ?>
                </table>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <i class="fas fa-box-open"></i>
                <h5>Tidak Ada Alat</h5>
                <p>Data detail alat tidak ditemukan untuk pengembalian ini</p>
            </div>
        <?php endif; ?>
    </div>
</div>
        
        <!-- Informasi Denda Card - REVISI DENGAN PERHITUNGAN YANG BENAR -->
<div class="content-card">
    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-money-bill-wave"></i>
            Informasi Denda
        </h3>
    </div>
    <div class="card-body">
        <?php 
        $total_denda = $return['total_denda'] ?? 0;
        $denda_telat = $return['denda_telat'] ?? 0;
        $denda_kerusakan = $totalDendaKerusakan ?? 0;
        
        // Hitung hari terlambat dengan benar
        $telat_hari = 0;
        if (isset($return['tanggal_kembali']) && isset($return['tanggal_dikembalikan'])) {
            $due_date = new DateTime($return['tanggal_kembali']);
            $return_date = new DateTime($return['tanggal_dikembalikan']);
            $due_date->setTime(0, 0, 0);
            $return_date->setTime(0, 0, 0);
            
            if ($return_date > $due_date) {
                $interval = $return_date->diff($due_date);
                $telat_hari = $interval->days;
            }
        }
        
        $hasPenalty = $total_denda > 0;
        ?>
        
        <div class="denda-card">
            <?php if ($hasPenalty): ?>
                <div class="denda-header">
                    <div class="denda-amount">Rp <?= number_format($total_denda, 0, ',', '.') ?></div>
                    <div class="denda-label">Total Denda yang Harus Dibayar</div>
                </div>
                
                <div class="denda-breakdown">
                    <div class="denda-item">
                        <span>Denda Keterlambatan</span>
                        <span>
                            <?php if ($denda_telat > 0): ?>
                                <strong class="text-danger">Rp <?= number_format($denda_telat, 0, ',', '.') ?></strong>
                                <small class="text-muted d-block">(<?= $telat_hari ?> hari × Rp 5.000)</small>
                            <?php else: ?>
                                <span class="text-success">Rp 0</span>
                                <small class="text-muted d-block">(Tepat waktu)</small>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="denda-item">
                        <span>Denda Kerusakan/Kehilangan</span>
                        <span>
                            <?php if ($denda_kerusakan > 0): ?>
                                <strong class="text-danger">Rp <?= number_format($denda_kerusakan, 0, ',', '.') ?></strong>
                                <small class="text-muted d-block">
                                    (<?= $totalRusakRingan ?? 0 ?> rusak ringan, 
                                    <?= $totalRusakBerat ?? 0 ?> rusak berat, 
                                    <?= $totalHilang ?? 0 ?> hilang)
                                </small>
                            <?php else: ?>
                                <span class="text-success">Rp 0</span>
                                <small class="text-muted d-block">(Semua alat dalam kondisi baik)</small>
                            <?php endif; ?>
                        </span>
                    </div>
                    <div class="denda-item-total">
                        <span>Total Denda</span>
                        <span class="fw-bold">Rp <?= number_format($total_denda, 0, ',', '.') ?></span>
                    </div>
                </div>
                
                <!-- Status Pembayaran -->
                <div class="mt-3 pt-3 border-top">
                    <div class="denda-item">
                        <span>Status Pembayaran</span>
                        <span>
                            <?php 
                            $status_payment = $return['status_pembayaran'] ?? 'belum_dibayar';
                            $sisa_denda = $return['sisa_denda'] ?? $total_denda;
                            $total_dibayar = $return['total_dibayar'] ?? 0;
                            
                            switch($status_payment):
                                case 'lunas':
                                    echo '<span class="badge-kondisi badge-baik"><i class="fas fa-check-circle me-1"></i> LUNAS</span>';
                                    break;
                                case 'sebagian':
                                    echo '<span class="badge-kondisi badge-rusak-ringan"><i class="fas fa-clock me-1"></i> SEBAGIAN</span>';
                                    echo '<small class="text-muted d-block mt-1">Dibayar: Rp ' . number_format($total_dibayar, 0, ',', '.') . ' | Sisa: Rp ' . number_format($sisa_denda, 0, ',', '.') . '</small>';
                                    break;
                                default:
                                    echo '<span class="badge-kondisi badge-hilang"><i class="fas fa-hourglass me-1"></i> BELUM DIBAYAR</span>';
                            endswitch;
                            ?>
                        </span>
                    </div>
                </div>
            <?php else: ?>
                <div class="denda-header">
                    <div class="denda-amount text-success">Rp 0</div>
                    <div class="denda-label">Tidak ada denda</div>
                    <p class="mt-3 text-muted mb-0">
                        <i class="fas fa-check-circle text-success me-2"></i>
                        Pengembalian dilakukan tepat waktu dan semua alat dalam kondisi baik
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
        
        <?php else: ?>
        <!-- No Data Found -->
        <div class="content-card">
            <div class="card-body">
                <div class="empty-state">
                    <i class="fas fa-exclamation-triangle" style="color: var(--warning-color);"></i>
                    <h3>Pengembalian Tidak Ditemukan</h3>
                    <p>Data pengembalian yang Anda cari tidak ditemukan dalam sistem.</p>
                    <a href="<?= base_url('admin/returns') ?>" class="btn-primary-custom">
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
        });
        
        // Confirm delete function
        function confirmDelete(returnId) {
            Swal.fire({
                title: 'Hapus Data Pengembalian?',
                html: `Anda akan menghapus data pengembalian ini.<br>
                      <strong>Tindakan ini akan:</strong><br>
                      • Menghapus data pengembalian<br>
                      • Mengembalikan status peminjaman menjadi "dipinjam"<br>
                      • Mengurangi stok alat kembali`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading();
                    window.location.href = `<?= base_url('admin/returns/delete/') ?>${returnId}`;
                }
            });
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