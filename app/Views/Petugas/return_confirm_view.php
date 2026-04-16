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
    
    <!-- flatpickr for date picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    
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
        }

        .btn-success-custom:hover {
            background: #0ca678;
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
            justify-content: center;
            gap: 8px;
        }

        .btn-outline-primary:hover {
            background: var(--primary-color);
            color: white;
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

        .btn-outline-success {
            border: 1px solid var(--success-color);
            background: transparent;
            color: var(--success-color);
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

        .btn-outline-success:hover {
            background: var(--success-color);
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

        .badge-warning {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .badge-success {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .badge-primary {
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        .badge-info {
            background: var(--info-soft);
            color: var(--info-color);
        }

        .badge-danger {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        /* Section Badge */
        .section-badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            background: var(--primary-soft);
            color: var(--primary-color);
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .form-label.required:after {
            content: " *";
            color: var(--danger-color);
        }

        .input-group {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .input-group:focus-within {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .input-group-text {
            background-color: var(--gray-100);
            border: none;
            color: var(--gray-600);
            padding: 0 16px;
            min-width: 46px;
            justify-content: center;
        }

        .form-control, .form-select {
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 10px 16px;
            font-size: 0.95rem;
            transition: var(--transition);
            height: 46px;
            background-color: var(--white);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
        }

        .form-control-sm {
            height: 38px;
            padding: 6px 12px;
            font-size: 0.85rem;
        }

        textarea.form-control {
            height: auto;
            min-height: 100px;
            resize: vertical;
        }

        /* Form Help Text */
        .form-text {
            font-size: 0.8rem;
            color: var(--gray-600);
            margin-top: 6px;
            display: block;
        }

        .form-text i {
            color: var(--primary-color);
        }

        /* Info Box */
        .info-box {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid var(--gray-200);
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
            flex-direction: column;
            margin-bottom: 12px;
        }

        .info-box-label {
            font-size: 0.8rem;
            color: var(--gray-600);
            margin-bottom: 2px;
        }

        .info-box-value {
            font-weight: 500;
            color: var(--gray-800);
            font-size: 0.95rem;
        }

        /* Table */
        .table-responsive {
            border-radius: 12px;
            overflow: auto;
            border: 1px solid var(--gray-200);
            margin-bottom: 16px;
        }

        .items-table {
            width: 100%;
            background-color: var(--white);
            border-collapse: collapse;
            min-width: 1200px;
        }

        .items-table th {
            background-color: var(--gray-50);
            padding: 12px;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-700);
            border-bottom: 2px solid var(--gray-200);
            vertical-align: middle;
            text-align: center;
        }

        .items-table td {
            padding: 12px;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
        }

        .items-table tbody tr:hover {
            background-color: var(--gray-50);
        }

        /* Kondisi Badges */
        .badge-condition {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 500;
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

        .badge-condition.hilang {
            background: var(--gray-200);
            color: var(--gray-700);
        }

        /* Kondisi Input */
        .kondisi-input {
            width: 100%;
            text-align: center;
        }

        .kondisi-baik:focus {
            border-color: var(--success-color);
            box-shadow: 0 0 0 3px var(--success-soft);
        }

        .kondisi-rusak-ringan:focus {
            border-color: var(--warning-color);
            box-shadow: 0 0 0 3px var(--warning-soft);
        }

        .kondisi-rusak-berat:focus {
            border-color: var(--danger-color);
            box-shadow: 0 0 0 3px var(--danger-soft);
        }

        .kondisi-hilang:focus {
            border-color: var(--gray-600);
            box-shadow: 0 0 0 3px var(--gray-100);
        }

        .kondisi-input.is-invalid {
            border-color: var(--danger-color);
        }

        /* Denda Kerusakan */
        .denda-kerusakan {
            font-weight: 600;
            color: var(--danger-color);
            display: block;
            text-align: right;
            font-size: 0.9rem;
        }

        /* Summary Table */
        .summary-table {
            width: auto;
            margin-left: auto;
        }

        .summary-table td {
            padding: 4px 8px;
        }

        /* Alert Messages */
        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 24px;
            border-left: 4px solid transparent;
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

        .alert-heading {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 4px;
        }

        /* Late Fine Info */
        .late-fine-info {
            background: var(--danger-soft);
            border-radius: 8px;
            padding: 10px 12px;
            margin-top: 8px;
            color: var(--danger-color);
            font-size: 0.9rem;
        }

        /* Warning Row */
        .kondisi-warning td {
            padding: 4px 12px;
            background: var(--warning-soft);
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 24px;
            margin-top: 24px;
            border-top: 1px solid var(--gray-200);
            flex-wrap: wrap;
            gap: 16px;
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
            backdrop-filter: blur(3px);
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

        /* Currency */
        .currency {
            font-family: 'Courier New', monospace;
            font-weight: 600;
        }

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .modal-header {
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            padding: 20px 24px;
        }

        .modal-header .modal-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid var(--gray-200);
            padding: 16px 24px;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .items-table {
                min-width: 1000px;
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
            
            .info-box .row > div {
                margin-bottom: 12px;
            }
            
            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .form-actions .btn {
                width: 100%;
            }
            
            .summary-table {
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
            
            .btn-outline-secondary {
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
                <h1>
                    <i class="fas fa-check-circle me-2" style="color: var(--success-color);"></i>
                    Konfirmasi Pengembalian
                </h1>
                <p>Form konfirmasi pengembalian alat dari peminjam</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('petugas/returns') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.2rem;"></i>
                    <div class="flex-grow-1">
                        <h5 class="alert-heading mb-1">Perhatian!</h5>
                        <p class="mb-0"><?= session()->getFlashdata('error') ?></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.2rem;"></i>
                    <div class="flex-grow-1">
                        <h5 class="alert-heading mb-1">Berhasil!</h5>
                        <p class="mb-0"><?= session()->getFlashdata('success') ?></p>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Form Konfirmasi -->
        <div class="content-card" data-aos="fade-up">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-check-circle" style="color: var(--success-color);"></i>
                    Form Konfirmasi Pengembalian
                </h3>
                <span class="section-badge">
                    <i class="fas fa-hashtag me-1"></i>
                    ID Peminjaman: #<?= str_pad($loan->id_peminjaman, 4, '0', STR_PAD_LEFT) ?>
                </span>
            </div>
            <div class="card-body">
                <!-- Informasi Peminjam -->
                <div class="info-box" data-aos="fade-up">
                    <div class="info-box-title">
                        <i class="fas fa-user-circle"></i>
                        Informasi Peminjam
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="info-box-item">
                                <span class="info-box-label">Nama Peminjam</span>
                                <span class="info-box-value">
                                    <i class="fas fa-user me-1 text-primary"></i>
                                    <?= $loan->nama_peminjam ?>
                                </span>
                            </div>
                            <div class="info-box-item">
                                <span class="info-box-label">NISN/NIP</span>
                                <span class="info-box-value"><?= $loan->nisn ?? '-' ?></span>
                            </div>
                            <?php if (isset($loan->kelas) && $loan->kelas): ?>
                            <div class="info-box-item">
                                <span class="info-box-label">Kelas</span>
                                <span class="info-box-value"><?= $loan->kelas ?></span>
                            </div>
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <div class="info-box-item">
                                <span class="info-box-label">Tanggal Pinjam</span>
                                <span class="info-box-value">
                                    <i class="fas fa-calendar-alt me-1 text-success"></i>
                                    <?= date('d/m/Y H:i', strtotime($loan->tanggal_pinjam)) ?>
                                </span>
                            </div>
                            <div class="info-box-item">
                                <span class="info-box-label">Jatuh Tempo</span>
                                <span class="info-box-value">
                                    <i class="fas fa-clock me-1 text-warning"></i>
                                    <?= date('d/m/Y', strtotime($loan->tanggal_kembali)) ?>
                                    <?php
                                    $today = new DateTime();
                                    $due_date = new DateTime($loan->tanggal_kembali);
                                    $due_date->setTime(0, 0, 0);
                                    $today->setTime(0, 0, 0);
                                    
                                    if ($today > $due_date):
                                        $interval = $today->diff($due_date);
                                    ?>
                                        <span class="badge badge-danger ms-2">Terlambat <?= $interval->days ?> hari</span>
                                    <?php endif; ?>
                                </span>
                            </div>
                            <div class="info-box-item">
                                <span class="info-box-label">Total Item</span>
                                <span class="info-box-value">
                                    <span class="badge badge-primary"><?= $loan->total_items ?> Item</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <form id="confirmForm" action="<?= base_url('petugas/returns/confirm/' . $loan->id_peminjaman) ?>" method="post" data-aos="fade-up" data-aos-delay="100">
                    <?= csrf_field() ?>
                    
                    <!-- Tanggal Pengembalian -->
                    <div class="form-group">
                        <label for="tanggal_dikembalikan" class="form-label required">
                            <i class="fas fa-calendar-check me-2 text-success"></i>
                            Tanggal Dikembalikan
                        </label>
                        <input type="date" class="form-control" id="tanggal_dikembalikan" 
                               name="tanggal_dikembalikan" value="<?= date('Y-m-d') ?>" required
                               onchange="calculateLateFine()">
                        <span class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Tanggal saat peminjam mengembalikan alat
                        </span>
                        <div id="lateFineInfo" class="late-fine-info d-none">
                            <i class="fas fa-exclamation-triangle me-1"></i>
                            Denda keterlambatan: <strong id="lateFineAmount">Rp 0</strong>
                        </div>
                    </div>
                    
                    <!-- Daftar Alat yang Dikembalikan - MULTI KONDISI -->
                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-boxes me-2 text-success"></i>
                            Daftar Alat yang Dikembalikan (<?= count($loan->alat_details) ?> Item)
                        </label>
                        <div class="table-responsive">
                            <table class="items-table table-bordered">
                                <thead>
                                    <tr>
                                        <th width="5%" rowspan="2">No</th>
                                        <th width="20%" rowspan="2">Nama Alat</th>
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
                                <tbody>
                                    <?php if (!empty($loan->alat_details)): ?>
                                        <?php $no = 1; ?>
                                        <?php foreach ($loan->alat_details as $alat): ?>
                                        <!-- Baris utama untuk input kondisi -->
                                        <tr class="alat-row" data-alat-id="<?= $alat->id_alat ?>" data-jumlah="<?= $alat->jumlah ?>">
                                            <td><strong><?= $no++ ?></strong></td>
                                            <td>
                                                <strong><?= $alat->nama_alat ?></strong>
                                                <input type="hidden" name="harga_alat_<?= $alat->id_alat ?>" id="harga_alat_<?= $alat->id_alat ?>" value="<?= $alat->harga_beli ?? 0 ?>">
                                            </td>
                                            <td>
                                                <span class="badge badge-info"><?= $alat->nama_kategori ?? '-' ?></span>
                                            </td>
                                            <td class="text-center">
                                                <span class="badge badge-primary jumlah-pinjam" id="jumlah_pinjam_<?= $alat->id_alat ?>"><?= $alat->jumlah ?></span>
                                            </td>
                                            <td>
                                                <?php
                                                $kondisi_class = '';
                                                $kondisi_text = $alat->kondisi ?? 'baik';
                                                switch($kondisi_text) {
                                                    case 'baik':
                                                        $kondisi_class = 'baik';
                                                        break;
                                                    case 'rusak_ringan':
                                                        $kondisi_class = 'rusak_ringan';
                                                        break;
                                                    case 'rusak_berat':
                                                        $kondisi_class = 'rusak_berat';
                                                        break;
                                                    default:
                                                        $kondisi_class = 'baik';
                                                        $kondisi_text = 'baik';
                                                }
                                                ?>
                                                <span class="badge-condition <?= $kondisi_class ?>">
                                                    <?= ucfirst(str_replace('_', ' ', $kondisi_text)) ?>
                                                </span>
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm kondisi-input kondisi-baik" 
                                                       name="kondisi_baik_<?= $alat->id_alat ?>" 
                                                       id="kondisi_baik_<?= $alat->id_alat ?>"
                                                       data-alat-id="<?= $alat->id_alat ?>"
                                                       data-kondisi="baik"
                                                       value="<?= $alat->jumlah ?>"
                                                       min="0" max="<?= $alat->jumlah ?>"
                                                       onchange="validateKondisi(<?= $alat->id_alat ?>); calculateDamageFine(<?= $alat->id_alat ?>)">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm kondisi-input kondisi-rusak-ringan" 
                                                       name="kondisi_rusak_ringan_<?= $alat->id_alat ?>" 
                                                       id="kondisi_rusak_ringan_<?= $alat->id_alat ?>"
                                                       data-alat-id="<?= $alat->id_alat ?>"
                                                       data-kondisi="rusak_ringan"
                                                       value="0"
                                                       min="0" max="<?= $alat->jumlah ?>"
                                                       onchange="validateKondisi(<?= $alat->id_alat ?>); calculateDamageFine(<?= $alat->id_alat ?>)">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm kondisi-input kondisi-rusak-berat" 
                                                       name="kondisi_rusak_berat_<?= $alat->id_alat ?>" 
                                                       id="kondisi_rusak_berat_<?= $alat->id_alat ?>"
                                                       data-alat-id="<?= $alat->id_alat ?>"
                                                       data-kondisi="rusak_berat"
                                                       value="0"
                                                       min="0" max="<?= $alat->jumlah ?>"
                                                       onchange="validateKondisi(<?= $alat->id_alat ?>); calculateDamageFine(<?= $alat->id_alat ?>)">
                                            </td>
                                            <td>
                                                <input type="number" class="form-control form-control-sm kondisi-input kondisi-hilang" 
                                                       name="kondisi_hilang_<?= $alat->id_alat ?>" 
                                                       id="kondisi_hilang_<?= $alat->id_alat ?>"
                                                       data-alat-id="<?= $alat->id_alat ?>"
                                                       data-kondisi="hilang"
                                                       value="0"
                                                       min="0" max="<?= $alat->jumlah ?>"
                                                       onchange="validateKondisi(<?= $alat->id_alat ?>); calculateDamageFine(<?= $alat->id_alat ?>)">
                                            </td>
                                            <td>
                                                <span class="denda-kerusakan" id="denda_<?= $alat->id_alat ?>">Rp 0</span>
                                                <input type="hidden" name="denda_kerusakan_<?= $alat->id_alat ?>" id="denda_input_<?= $alat->id_alat ?>" value="0">
                                                <div class="small text-muted mt-1" id="info_denda_<?= $alat->id_alat ?>"></div>
                                            </td>
                                        </tr>
                                        <!-- Baris warning terpisah -->
                                        <?php if (isset($alat->warning) && $alat->warning): ?>
                                        <tr class="kondisi-warning" id="warning_<?= $alat->id_alat ?>">
                                            <td colspan="10">
                                                <div class="alert alert-warning alert-sm py-1 mb-0">
                                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                                    <span id="warning_msg_<?= $alat->id_alat ?>"><?= $alat->warning_message ?? 'Total jumlah tidak sesuai' ?></span>
                                                </div>
                                            </td>
                                        </tr>
                                        <?php endif; ?>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="10" class="text-center text-muted py-4">
                                                <i class="fas fa-exclamation-circle me-2"></i>
                                                Tidak ada data alat
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Summary section moved outside table but within the same container -->
                        <div class="mt-3">
                            <table class="summary-table">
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
                        
                        <span class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Pastikan total jumlah per kondisi sama dengan jumlah yang dipinjam. 
                            Denda kerusakan: Rusak Ringan (25% harga), Rusak Berat (70% harga), Hilang (100% harga)
                        </span>
                    </div>
                    
                    <!-- Catatan -->
                    <div class="form-group">
                        <label for="catatan" class="form-label">
                            <i class="fas fa-sticky-note me-2 text-success"></i>
                            Catatan (Opsional)
                        </label>
                        <textarea class="form-control" id="catatan" name="catatan" rows="3" 
                                  placeholder="Masukkan catatan tambahan jika diperlukan..."></textarea>
                        <span class="form-text">
                            <i class="fas fa-info-circle me-1"></i>
                            Tambahkan catatan jika diperlukan
                        </span>
                    </div>
                    
                    <!-- Tombol Aksi -->
                    <div class="form-actions">
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="<?= base_url('petugas/returns') ?>" class="btn-outline-secondary">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                            <button type="button" class="btn-outline-success" onclick="previewConfirmation()">
                                <i class="fas fa-eye me-2"></i> Preview
                            </button>
                            <button type="submit" class="btn btn-success-custom" id="submitBtn">
                                <i class="fas fa-check-circle me-2"></i> Konfirmasi Pengembalian
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Form Konfirmasi Pengembalian #<?= str_pad($loan->id_peminjaman, 4, '0', STR_PAD_LEFT) ?></small>
        </div>
    </div>
    
    <!-- Modal Preview -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-eye text-success me-2"></i>
                        Preview Konfirmasi Pengembalian
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <tr>
                                <th width="40%">ID Peminjaman</th>
                                <td>#<?= str_pad($loan->id_peminjaman, 4, '0', STR_PAD_LEFT) ?></td>
                            </tr>
                            <tr>
                                <th>Nama Peminjam</th>
                                <td><?= $loan->nama_peminjam ?></td>
                            </tr>
                            <tr>
                                <th>Tanggal Pengembalian</th>
                                <td id="previewTanggal"></td>
                            </tr>
                            <tr>
                                <th>Total Denda</th>
                                <td id="previewDenda"></td>
                            </tr>
                            <tr>
                                <th>Catatan</th>
                                <td id="previewCatatan">-</td>
                            </tr>
                        </table>
                    </div>
                    
                    <h6 class="fw-bold mt-4 mb-3">
                        <i class="fas fa-boxes me-2"></i>
                        Detail Kondisi Alat:
                    </h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead class="table-light">
                                <tr>
                                    <th>No</th>
                                    <th>Nama Alat</th>
                                    <th>Jumlah</th>
                                    <th>Kondisi Awal</th>
                                    <th>Kondisi Kembali</th>
                                    <th>Denda</th>
                                </tr>
                            </thead>
                            <tbody id="previewAlatList">
                                <?php if (!empty($loan->alat_details)): ?>
                                    <?php $no = 1; ?>
                                    <?php foreach ($loan->alat_details as $alat): ?>
                                    <tr>
                                        <td><?= $no++ ?></td>
                                        <td><?= $alat->nama_alat ?></td>
                                        <td><?= $alat->jumlah ?></td>
                                        <td>
                                            <?= ucfirst(str_replace('_', ' ', $alat->kondisi ?? 'baik')) ?>
                                        </td>
                                        <td id="previewAlat_<?= $alat->id_alat ?>">-</td>
                                        <td id="previewDenda_<?= $alat->id_alat ?>">-</td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                    <button type="button" class="btn btn-success-custom" onclick="submitForm()">
                        <i class="fas fa-check-circle me-2"></i>Konfirmasi Sekarang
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
        
        // Inisialisasi semua perhitungan
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                initializeKondisiInputs(<?= $alat->id_alat ?>);
                validateKondisi(<?= $alat->id_alat ?>);
                calculateDamageFine(<?= $alat->id_alat ?>);
            <?php endforeach; ?>
        <?php endif; ?>
        
        calculateLateFine();
        
        // Initialize flatpickr for better date picker
        flatpickr("#tanggal_dikembalikan", {
            dateFormat: "Y-m-d",
            maxDate: "today",
            onChange: function(selectedDates, dateStr, instance) {
                calculateLateFine();
            }
        });
    });

    // Fungsi untuk inisialisasi input kondisi
    function initializeKondisiInputs(alatId) {
        var jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        
        // Set max attribute untuk semua input
        $('#kondisi_baik_' + alatId).attr('max', jumlahPinjam);
        $('#kondisi_rusak_ringan_' + alatId).attr('max', jumlahPinjam);
        $('#kondisi_rusak_berat_' + alatId).attr('max', jumlahPinjam);
        $('#kondisi_hilang_' + alatId).attr('max', jumlahPinjam);
        
        // Set initial value untuk kondisi baik = jumlah pinjam
        if ($('#kondisi_baik_' + alatId).val() === '') {
            $('#kondisi_baik_' + alatId).val(jumlahPinjam);
        }
        
        // Bind event listeners
        bindKondisiEvents(alatId);
    }

    // Fungsi untuk bind events ke input kondisi
    function bindKondisiEvents(alatId) {
        var jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        
        // Event untuk Rusak Ringan
        $('#kondisi_rusak_ringan_' + alatId).on('input', function() {
            var rrValue = parseInt($(this).val()) || 0;
            var rbValue = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
            var hilangValue = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
            
            // Hitung sisa yang bisa digunakan untuk baik
            var otherTotal = rbValue + hilangValue;
            var maxBaik = jumlahPinjam - otherTotal;
            
            // Batasi input rr tidak melebihi sisa
            if (rrValue > maxBaik) {
                rrValue = maxBaik;
                $(this).val(maxBaik);
            }
            
            // Update baik otomatis
            var newBaik = jumlahPinjam - (rrValue + rbValue + hilangValue);
            if (newBaik < 0) newBaik = 0;
            
            $('#kondisi_baik_' + alatId).val(newBaik);
            
            validateKondisi(alatId);
            calculateDamageFine(alatId);
        });
        
        // Event untuk Rusak Berat
        $('#kondisi_rusak_berat_' + alatId).on('input', function() {
            var rbValue = parseInt($(this).val()) || 0;
            var rrValue = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
            var hilangValue = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
            
            // Hitung sisa yang bisa digunakan untuk baik
            var otherTotal = rrValue + hilangValue;
            var maxBaik = jumlahPinjam - otherTotal;
            
            // Batasi input rb tidak melebihi sisa
            if (rbValue > maxBaik) {
                rbValue = maxBaik;
                $(this).val(maxBaik);
            }
            
            // Update baik otomatis
            var newBaik = jumlahPinjam - (rrValue + rbValue + hilangValue);
            if (newBaik < 0) newBaik = 0;
            
            $('#kondisi_baik_' + alatId).val(newBaik);
            
            validateKondisi(alatId);
            calculateDamageFine(alatId);
        });
        
        // Event untuk Hilang
        $('#kondisi_hilang_' + alatId).on('input', function() {
            var hilangValue = parseInt($(this).val()) || 0;
            var rrValue = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
            var rbValue = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
            
            // Hitung sisa yang bisa digunakan untuk baik
            var otherTotal = rrValue + rbValue;
            var maxBaik = jumlahPinjam - otherTotal;
            
            // Batasi input hilang tidak melebihi sisa
            if (hilangValue > maxBaik) {
                hilangValue = maxBaik;
                $(this).val(maxBaik);
            }
            
            // Update baik otomatis
            var newBaik = jumlahPinjam - (rrValue + rbValue + hilangValue);
            if (newBaik < 0) newBaik = 0;
            
            $('#kondisi_baik_' + alatId).val(newBaik);
            
            validateKondisi(alatId);
            calculateDamageFine(alatId);
        });
        
        // Event untuk Baik (manual input)
        $('#kondisi_baik_' + alatId).on('input', function() {
            var baikValue = parseInt($(this).val()) || 0;
            var rrValue = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
            var rbValue = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
            var hilangValue = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
            
            // Hitung total lainnya
            var otherTotal = rrValue + rbValue + hilangValue;
            var maxBaik = jumlahPinjam;
            
            // Jika baik diubah, kita perlu menyesuaikan nilai lainnya?
            // Ini akan lebih kompleks, jadi kita bisa batasi baik tidak melebihi max
            if (baikValue > maxBaik - otherTotal) {
                baikValue = maxBaik - otherTotal;
                if (baikValue < 0) baikValue = 0;
                $(this).val(baikValue);
            }
            
            validateKondisi(alatId);
            calculateDamageFine(alatId);
        });
        
        // Prevent negative values
        $('.kondisi-input[data-alat-id="' + alatId + '"]').on('blur', function() {
            var value = parseInt($(this).val()) || 0;
            if (value < 0) {
                $(this).val(0);
            }
            
            // Trigger input event to recalculate
            $(this).trigger('input');
        });
    }

    // Fungsi untuk validasi total kondisi
    function validateKondisi(alatId) {
        var jumlahPinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        var kondisiBaik = parseInt($('#kondisi_baik_' + alatId).val()) || 0;
        var kondisiRusakRingan = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
        var kondisiRusakBerat = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
        var kondisiHilang = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
        
        var total = kondisiBaik + kondisiRusakRingan + kondisiRusakBerat + kondisiHilang;
        
        // Validasi max per input
        $('.kondisi-input[data-alat-id="' + alatId + '"]').each(function() {
            $(this).attr('max', jumlahPinjam);
        });
        
        // Cek apakah elemen warning ada, jika tidak buat
        if ($('#warning_' + alatId).length === 0) {
            var warningRow = '<tr class="kondisi-warning" id="warning_' + alatId + '" style="display: none;">' +
                '<td colspan="10">' +
                '<div class="alert alert-warning alert-sm py-1 mb-0">' +
                '<i class="fas fa-exclamation-triangle me-1"></i>' +
                '<span id="warning_msg_' + alatId + '"></span>' +
                '</div>' +
                '</td>' +
                '</tr>';
            $('.alat-row[data-alat-id="' + alatId + '"]').after(warningRow);
        }
        
        if (total > jumlahPinjam) {
            $('#warning_' + alatId).show();
            $('#warning_msg_' + alatId).text('Total kondisi (' + total + ') melebihi jumlah yang dipinjam (' + jumlahPinjam + ')').css('color', 'var(--danger-color)');
            
            // Highlight input yang bermasalah
            $('.kondisi-input[data-alat-id="' + alatId + '"]').addClass('is-invalid');
            return false;
        } else if (total < jumlahPinjam) {
            $('#warning_' + alatId).show();
            $('#warning_msg_' + alatId).text('Total kondisi (' + total + ') kurang dari jumlah yang dipinjam (' + jumlahPinjam + ')').css('color', 'var(--warning-color)');
            
            // Remove invalid class if total is less
            $('.kondisi-input[data-alat-id="' + alatId + '"]').removeClass('is-invalid');
            return false;
        } else {
            $('#warning_' + alatId).hide();
            
            // Remove invalid class
            $('.kondisi-input[data-alat-id="' + alatId + '"]').removeClass('is-invalid');
            return true;
        }
    }

    // Fungsi untuk menghitung denda kerusakan per alat
    function calculateDamageFine(alatId) {
        var kondisiBaik = parseInt($('#kondisi_baik_' + alatId).val()) || 0;
        var kondisiRusakRingan = parseInt($('#kondisi_rusak_ringan_' + alatId).val()) || 0;
        var kondisiRusakBerat = parseInt($('#kondisi_rusak_berat_' + alatId).val()) || 0;
        var kondisiHilang = parseInt($('#kondisi_hilang_' + alatId).val()) || 0;
        var jumlah = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
        
        // Ambil harga alat dari hidden input
        var hargaAlat = parseFloat($('#harga_alat_' + alatId).val()) || 0;
        
        // Hitung denda berdasarkan kondisi
        var dendaRusakRingan = (hargaAlat * 0.25) * kondisiRusakRingan; // 25% dari harga
        var dendaRusakBerat = (hargaAlat * 0.7) * kondisiRusakBerat;   // 70% dari harga
        var dendaHilang = (hargaAlat * 1) * kondisiHilang;              // 100% dari harga
        
        var totalDenda = dendaRusakRingan + dendaRusakBerat + dendaHilang;
        
        // Buat rincian denda
        var rincian = [];
        if (kondisiRusakRingan > 0) {
            rincian.push('RR: ' + kondisiRusakRingan + ' item × 20% = ' + formatRupiah(dendaRusakRingan));
        }
        if (kondisiRusakBerat > 0) {
            rincian.push('RB: ' + kondisiRusakBerat + ' item × 70% = ' + formatRupiah(dendaRusakBerat));
        }
        if (kondisiHilang > 0) {
            rincian.push('Hilang: ' + kondisiHilang + ' item × 100% = ' + formatRupiah(dendaHilang));
        }
        
        // Update tampilan
        $('#denda_' + alatId).text(formatRupiah(totalDenda));
        $('#denda_input_' + alatId).val(totalDenda);
        
        if (rincian.length > 0) {
            $('#info_denda_' + alatId).html(rincian.join('<br>'));
            $('#info_denda_' + alatId).show();
        } else {
            $('#info_denda_' + alatId).html('Tidak ada denda kerusakan');
            $('#info_denda_' + alatId).show();
        }
        
        // Hitung ulang total semua denda
        calculateTotalFines();
    }

    // Fungsi untuk menghitung denda keterlambatan (3% per hari dari harga alat)
function calculateLateFine() {
    var returnDate = $('#tanggal_dikembalikan').val();
    var loanId = <?= $loan->id_peminjaman ?>;
    var dueDate = '<?= $loan->tanggal_kembali ?>';
    
    if (!returnDate || !dueDate) return;
    
    // Hitung selisih hari keterlambatan
    var returnDateObj = new Date(returnDate);
    var dueDateObj = new Date(dueDate);
    
    // Reset time to compare only dates
    returnDateObj.setHours(0, 0, 0, 0);
    dueDateObj.setHours(0, 0, 0, 0);
    
    // Hitung selisih hari
    var timeDiff = returnDateObj.getTime() - dueDateObj.getTime();
    var daysLate = Math.ceil(timeDiff / (1000 * 3600 * 24));
    
    var lateFine = 0;
    var lateFineFormatted = 'Rp 0';
    var lateFineDetails = '';
    
    if (daysLate > 0) {
        // Ambil semua alat yang dipinjam beserta harganya
        var totalLateFine = 0;
        var alatDetails = [];
        
        // Loop melalui setiap alat untuk menghitung denda keterlambatan
        $('[id^="harga_alat_"]').each(function() {
            var alatId = $(this).attr('id').replace('harga_alat_', '');
            var hargaAlat = parseFloat($(this).val()) || 0;
            var jumlahDipinjam = parseInt($('#jumlah_pinjam_' + alatId).text()) || 0;
            
            if (hargaAlat > 0 && jumlahDipinjam > 0) {
                // Denda per alat = harga_alat × 3% × hari_telat × jumlah
                var dendaPerAlat = (hargaAlat * 0.03) * daysLate * jumlahDipinjam;
                totalLateFine += dendaPerAlat;
                
                // Simpan untuk rincian
                alatDetails.push({
                    nama: $('#nama_alat_' + alatId).text() || 'Alat ' + alatId,
                    denda: dendaPerAlat,
                    harga: hargaAlat,
                    jumlah: jumlahDipinjam
                });
            }
        });
        
        lateFine = totalLateFine;
        lateFineFormatted = formatRupiah(lateFine);
        
        // Buat rincian denda per alat
        var detailHtml = '<div class="small mt-1">';
        detailHtml += '<strong>Rincian (3% × harga alat × ' + daysLate + ' hari terlambat):</strong><br>';
        for (var i = 0; i < alatDetails.length; i++) {
            var dendaPerHariPerAlat = alatDetails[i].harga * 0.03;
            detailHtml += '• ' + alatDetails[i].nama + ': ' + 
                          formatRupiah(dendaPerHariPerAlat) + '/hari × ' + 
                          alatDetails[i].jumlah + ' item × ' + daysLate + ' hari = ' + 
                          formatRupiah(alatDetails[i].denda) + '<br>';
        }
        detailHtml += '</div>';
        
        $('#lateFineInfo').removeClass('d-none');
        $('#lateFineInfo').html('<i class="fas fa-exclamation-triangle me-1"></i>Terlambat <strong>' + daysLate + ' hari</strong><br>' + detailHtml);
        $('#totalLateFine').text(lateFineFormatted);
        
        // Simpan nilai denda keterlambatan ke hidden input jika diperlukan
        $('#total_late_fine_input').val(lateFine);
        
    } else {
        $('#lateFineInfo').addClass('d-none');
        $('#lateFineInfo').html('');
        $('#totalLateFine').text('Rp 0');
        $('#total_late_fine_input').val(0);
    }
    
    // Update total semua denda
    calculateTotalFines();
}

    // Fungsi untuk menghitung total semua denda
    function calculateTotalFines() {
        var totalDamage = 0;
        
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                var denda = parseFloat($('#denda_input_<?= $alat->id_alat ?>').val()) || 0;
                totalDamage += denda;
            <?php endforeach; ?>
        <?php endif; ?>
        
        // Ambil denda keterlambatan dari elemen
        var lateFineText = $('#totalLateFine').text();
        var lateFine = parseFloat(lateFineText.replace(/[^0-9,-]/g, '').replace(',', '.')) || 0;
        
        $('#totalDamageFine').text(formatRupiah(totalDamage));
        
        var totalAll = totalDamage + lateFine;
        $('#totalAllFine').text(formatRupiah(totalAll));
    }

    // Fungsi untuk preview konfirmasi
    function previewConfirmation() {
        // Validasi semua kondisi terlebih dahulu
        var isValid = true;
        var errorMessages = [];
        
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                if (!validateKondisi(<?= $alat->id_alat ?>)) {
                    isValid = false;
                    errorMessages.push('Alat <?= $alat->nama_alat ?>: kondisi tidak valid');
                }
            <?php endforeach; ?>
        <?php endif; ?>
        
        if (!isValid) {
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: errorMessages.join('\n'),
                confirmButtonColor: '#ef4444'
            });
            return;
        }
        
        // Tampilkan modal dengan data preview
        $('#previewModal').modal('show');
        
        // Load preview content
        var returnDate = $('#tanggal_dikembalikan').val();
        var catatan = $('#catatan').val() || '-';
        var totalLateFine = $('#totalLateFine').text();
        var totalDamageFine = $('#totalDamageFine').text();
        var totalAllFine = $('#totalAllFine').text();
        
        // Format tanggal
        if (returnDate) {
            var dateParts = returnDate.split('-');
            var formattedDate = dateParts[2] + '/' + dateParts[1] + '/' + dateParts[0];
            $('#previewTanggal').text(formattedDate);
        } else {
            $('#previewTanggal').text('-');
        }
        
        $('#previewCatatan').text(catatan);
        $('#previewDenda').html('Denda Telat: ' + totalLateFine + '<br>Denda Kerusakan: ' + totalDamageFine + '<br><strong>Total: ' + totalAllFine + '</strong>');
        
        // Update kondisi alat di preview
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                var kondisiText = '';
                var dendaText = '';
                
                var baik = parseInt($('#kondisi_baik_<?= $alat->id_alat ?>').val()) || 0;
                var rr = parseInt($('#kondisi_rusak_ringan_<?= $alat->id_alat ?>').val()) || 0;
                var rb = parseInt($('#kondisi_rusak_berat_<?= $alat->id_alat ?>').val()) || 0;
                var hilang = parseInt($('#kondisi_hilang_<?= $alat->id_alat ?>').val()) || 0;
                var denda = parseFloat($('#denda_input_<?= $alat->id_alat ?>').val()) || 0;
                
                var kondisiParts = [];
                if (baik > 0) kondisiParts.push('Baik: ' + baik);
                if (rr > 0) kondisiParts.push('RR: ' + rr);
                if (rb > 0) kondisiParts.push('RB: ' + rb);
                if (hilang > 0) kondisiParts.push('Hilang: ' + hilang);
                
                kondisiText = kondisiParts.join(', ') || 'Semua baik';
                dendaText = denda > 0 ? formatRupiah(denda) : '-';
                
                $('#previewAlat_<?= $alat->id_alat ?>').text(kondisiText);
                $('#previewDenda_<?= $alat->id_alat ?>').text(dendaText);
            <?php endforeach; ?>
        <?php endif; ?>
    }

    // Fungsi untuk submit form
    function submitForm() {
        $('#confirmForm').submit();
    }

    // Fungsi format rupiah
    function formatRupiah(angka) {
        if (angka === 0 || !angka) return 'Rp 0';
        var number_string = angka.toString().replace(/[^,\d]/g, ''),
            split = number_string.split(','),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);
        
        if (ribuan) {
            var separator = sisa ? '.' : '';
            rupiah += separator + ribuan.join('.');
        }
        
        rupiah = split[1] != undefined ? rupiah + ',' + split[1] : rupiah;
        return 'Rp ' + rupiah;
    }

    // Submit form dengan validasi
    $('#confirmForm').on('submit', function(e) {
        var isValid = true;
        
        <?php if (!empty($loan->alat_details)): ?>
            <?php foreach ($loan->alat_details as $alat): ?>
                if (!validateKondisi(<?= $alat->id_alat ?>)) {
                    isValid = false;
                }
            <?php endforeach; ?>
        <?php endif; ?>
        
        if (!isValid) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal',
                text: 'Mohon periksa kembali input kondisi alat. Total harus sama dengan jumlah yang dipinjam.',
                confirmButtonColor: '#ef4444'
            });
            return false;
        }
        
        // Tampilkan loading
        $('#loadingOverlay').show();
        
        return true;
    });
    </script>
</body>
</html>