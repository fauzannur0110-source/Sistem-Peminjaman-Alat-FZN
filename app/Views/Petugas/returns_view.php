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
    
    <!-- Date Range Picker CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />
    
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

        /* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 20px;
    margin-bottom: 24px;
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

/* Warna background icon */
.stat-card:nth-child(1) .stat-icon { background: var(--primary-soft); color: var(--primary-color); }
.stat-card:nth-child(2) .stat-icon { background: var(--success-soft); color: var(--success-color); }
.stat-card:nth-child(3) .stat-icon { background: var(--warning-soft); color: var(--warning-color); }
.stat-card:nth-child(4) .stat-icon { background: var(--danger-soft); color: var(--danger-color); }

.stat-number {
    font-size: 2rem;
    font-weight: 600;
    margin-bottom: 4px;
    line-height: 1.2;
}

/* Warna angka */
.stat-card:nth-child(1) .stat-number { color: var(--primary-color); }
.stat-card:nth-child(2) .stat-number { color: var(--success-color); }
.stat-card:nth-child(3) .stat-number { color: var(--warning-color); }
.stat-card:nth-child(4) .stat-number { color: var(--danger-color); }

.stat-label {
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

        .badge-menunggu {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .badge-selesai {
            background: var(--success-soft);
            color: var(--success-color);
        }

        /* Section Card */
        .section-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            margin-bottom: 24px;
        }

        .section-header {
            padding: 20px 24px;
            border-bottom: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            background: var(--white);
        }

        .section-title {
            font-size: 1.1rem;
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

        .section-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        /* Advanced Filter Panel */
        .filter-panel {
            background: var(--gray-50);
            border-bottom: 1px solid var(--gray-200);
            padding: 20px 24px;
            display: none;
        }

        .filter-panel.show {
            display: block;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .filter-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 15px;
        }

        .filter-group {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }

        .filter-group label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0;
        }

        .filter-group input,
        .filter-group select {
            padding: 8px 12px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .filter-group input:focus,
        .filter-group select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .filter-actions {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid var(--gray-200);
        }

        .btn-filter {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-filter:hover {
            background: var(--primary-light);
            transform: translateY(-1px);
        }

        .btn-reset {
            background: var(--gray-200);
            color: var(--gray-700);
            border: none;
            padding: 8px 20px;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-reset:hover {
            background: var(--gray-300);
        }

        .btn-toggle-filter {
            background: var(--primary-soft);
            color: var(--primary-color);
            border: none;
            padding: 8px 16px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-toggle-filter:hover {
            background: var(--primary-color);
            color: white;
        }

        /* Search Box */
        .search-box {
            position: relative;
            margin-bottom: 20px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 45px 12px 15px;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        .search-box i {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-600);
        }

        /* Request List */
        .request-list {
            padding: 16px;
        }

        .request-item {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            border-left: 4px solid transparent;
        }

        .request-item:last-child {
            margin-bottom: 0;
        }

        .request-item:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-sm);
            transform: translateX(4px);
        }

        .request-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 12px;
        }

        .request-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
        }

        .request-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 0.85rem;
            color: var(--gray-600);
        }

        .request-actions {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray-600);
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state p {
            font-size: 0.95rem;
            color: var(--gray-600);
            margin-bottom: 0;
        }

        /* Alert Custom */
        .alert-custom {
            border-radius: 12px;
            border: none;
            padding: 12px 20px;
            margin-bottom: 20px;
        }

        /* Filter Buttons */
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 20px;
        }

        .filter-btn {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-600);
            transition: var(--transition);
            cursor: pointer;
        }

        .filter-btn:hover {
            background: var(--primary-soft);
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .filter-btn.active {
            background: var(--primary-color);
            border-color: var(--primary-color);
            color: white;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            margin-bottom: 0;
        }

        .table th {
            background: var(--gray-50);
            font-weight: 600;
            font-size: 0.85rem;
            padding: 12px;
            border-bottom: 1px solid var(--gray-200);
        }

        .table td {
            padding: 12px;
            font-size: 0.85rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--gray-200);
        }
        .filter-bar {
    background: #f8f9fa;
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid #e9ecef;
}

.filter-bar .form-label {
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 4px;
    color: #6c757d;
}

.filter-bar .input-group-text {
    border-right: none;
}

.filter-bar .form-control:focus {
    box-shadow: none;
    border-color: #80bdff;
}

.alert-info {
    background-color: #e3f2fd;
    border-color: #b8e2f2;
    color: #0c5460;
}

.alert-info .badge {
    font-size: 11px;
    padding: 4px 8px;
    margin-right: 5px;
}
        /* Denda Details */
        .denda-details {
            background: var(--gray-50);
            border-radius: 8px;
            padding: 10px;
            margin-top: 10px;
        }

        .denda-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
            font-size: 0.8rem;
        }

        /* Status Navigation Tabs */
        .status-tabs {
            display: flex;
            background: var(--gray-100);
            border-radius: 12px;
            padding: 4px;
            margin-bottom: 0;
            overflow-x: auto;
        }

        .status-tab {
            flex: 1;
            padding: 10px 16px;
            text-align: center;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            white-space: nowrap;
            border: none;
            background: transparent;
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .status-tab:hover {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary-color);
        }

        .status-tab.active {
            background: var(--primary-color);
            color: white;
        }

        .status-tab-count {
            margin-left: 6px;
            background: rgba(0, 0, 0, 0.1);
            padding: 2px 8px;
            border-radius: 12px;
            font-size: 0.75rem;
        }

        .status-tab.active .status-tab-count {
            background: rgba(255, 255, 255, 0.2);
        }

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

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            gap: 8px;
            margin-top: 20px;
            flex-wrap: wrap;
        }

        .pagination button {
            padding: 8px 14px;
            border: 1px solid var(--gray-200);
            background: white;
            border-radius: 8px;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.85rem;
        }

        .pagination button:hover:not(:disabled) {
            background: var(--primary-soft);
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .pagination button.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .pagination button:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
            
            .section-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .request-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .request-actions {
                width: 100%;
                flex-direction: column;
            }
            
            .request-actions .btn,
            .request-actions a {
                width: 100%;
            }
            
            .footer-stats {
                flex-direction: column;
                gap: 5px;
            }
            
            .status-tabs {
                flex-direction: column;
            }
            
            .status-tab {
                text-align: left;
            }

            .filter-row {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .quick-actions {
                width: 100%;
            }
            
            .btn-primary-custom {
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
                <a href="<?= base_url('petugas/returns') ?>" class="nav-link active" data-tooltip="Pengembalian">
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
                <h1>Konfirmasi Pengembalian</h1>
                <p>Konfirmasi dan validasi pengajuan pengembalian alat dari peminjam</p>
            </div>
            
            <div class="quick-actions">
                <button class="btn-outline-primary" id="refreshBtn">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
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
        
        <?php
        // Inisialisasi model untuk mengambil data yang diperlukan
        $returns_model = new \App\Models\Petugas\Returns_model();
        
        // Ambil data pengajuan pengembalian (status 'proses_pengembalian')
        $pending_loans = $returns_model->getPendingReturns();
        $pending_count = count($pending_loans);
        
        // Ambil statistik yang akurat
        $accurate_stats = $returns_model->getReturnStats();
        $total_fines = $returns_model->getTotalFines();
        ?>
        
        <!-- Stats Overview -->
<div class="stats-grid">
    <div class="stat-card" data-aos="fade-up">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
        </div>
        <div class="stat-number"><?= $pending_count ?></div>
        <p class="stat-label">Menunggu Konfirmasi</p>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
        </div>
        <div class="stat-number"><?= $accurate_stats['tepat_waktu'] ?? 0 ?></div>
        <p class="stat-label">Tepat Waktu</p>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="200">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>
        <div class="stat-number"><?= $accurate_stats['terlambat'] ?? 0 ?></div>
        <p class="stat-label">Terdapat Denda</p>
    </div>
    
    <div class="stat-card" data-aos="fade-up" data-aos-delay="300">
        <div class="stat-header">
            <div class="stat-icon">
                <i class="fas fa-money-bill-wave"></i>
            </div>
        </div>
        <div class="stat-number">
            Rp <?= number_format($total_fines, 0, ',', '.') ?>
        </div>
        <p class="stat-label">Total Denda</p>
    </div>
</div>
        
        <!-- Status Navigation Tabs -->
        <div class="section-card" data-aos="fade-up">
            <div class="status-tabs">
                <button class="status-tab active" data-status="menunggu">
                    <i class="fas fa-clock me-2"></i>
                    Pengajuan Pengembalian
                    <span class="status-tab-count"><?= $pending_count ?></span>
                </button>
                <button class="status-tab" data-status="selesai">
                    <i class="fas fa-history me-2"></i>
                    Riwayat Pengembalian
                    <span class="status-tab-count"><?= count($completed_returns ?? []) ?></span>
                </button>
            </div>
        </div>
        
        <!-- Pengajuan Pengembalian Section (Menunggu Konfirmasi) -->
<div class="status-section active" id="section-menunggu">
    <div class="section-card" data-aos="fade-up">
        <div class="section-header">
            <h3 class="section-title">
                <i class="fas fa-clock"></i>
                Pengajuan Pengembalian dari Peminjam
            </h3>
            <span class="section-badge bg-warning text-white">
                <?= $pending_count ?> pengajuan
            </span>
        </div>
        
        <!-- Filter Bar untuk Pengajuan -->
        <div class="filter-bar" style="background: #f8f9fa; padding: 15px; border-radius: 12px; margin-bottom: 20px;">
            <form method="GET" action="<?= base_url('petugas/returns') ?>" class="row g-3" id="pendingFilterForm">
                <!-- Hidden inputs untuk menyimpan filter completed section -->
                <?php if (!empty($search)): ?>
                    <input type="hidden" name="search" value="<?= esc($search) ?>">
                <?php endif; ?>
                <?php if (!empty($date_from)): ?>
                    <input type="hidden" name="date_from" value="<?= esc($date_from) ?>">
                <?php endif; ?>
                <?php if (!empty($date_to)): ?>
                    <input type="hidden" name="date_to" value="<?= esc($date_to) ?>">
                <?php endif; ?>
                <?php if (!empty($show_fines_only)): ?>
                    <input type="hidden" name="fines_only" value="<?= esc($show_fines_only) ?>">
                <?php endif; ?>
                
                <div class="col-md-4">
                    <label class="form-label small text-muted">Cari Peminjam/NISN/ID</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-search"></i></span>
                        <input type="text" name="pending_search" class="form-control" 
                               placeholder="Nama, NISN, atau ID Peminjaman..." 
                               value="<?= esc($pending_search ?? '') ?>">
                    </div>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label small text-muted">Tanggal Jatuh Tempo (Dari)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-calendar"></i></span>
                        <input type="date" name="pending_date_from" class="form-control" 
                               value="<?= esc($pending_date_from ?? '') ?>">
                    </div>
                </div>
                
                <div class="col-md-3">
                    <label class="form-label small text-muted">Tanggal Jatuh Tempo (Sampai)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="fas fa-calendar"></i></span>
                        <input type="date" name="pending_date_to" class="form-control" 
                               value="<?= esc($pending_date_to ?? '') ?>">
                    </div>
                </div>
                
                <div class="col-md-2">
                    <label class="form-label small text-muted">&nbsp;</label>
                    <div class="d-flex gap-2">
                        <div class="form-check mt-2">
                            <input type="checkbox" name="pending_late_only" class="form-check-input" 
                                   id="pending_late_only" value="1" 
                                   <?= (!empty($pending_late_only) && $pending_late_only == '1') ? 'checked' : '' ?>>
                            <label class="form-check-label small" for="pending_late_only">
                                <i class="fas fa-exclamation-triangle text-danger"></i> Hanya Terlambat
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-filter"></i> Filter
                        </button>
                        <a href="<?= base_url('petugas/returns') ?>" class="btn btn-secondary btn-sm">
                            <i class="fas fa-undo"></i> Reset
                        </a>
                    </div>
                </div>
            </form>
        </div>
        
        <!-- Badge info filter aktif -->
        <?php if (!empty($pending_search) || !empty($pending_date_from) || !empty($pending_date_to) || !empty($pending_late_only)): ?>
            <div class="alert alert-info alert-sm py-2 px-3 mb-3" style="font-size: 13px;">
                <i class="fas fa-info-circle"></i>
                Filter aktif: 
                <?php if (!empty($pending_search)): ?>
                    <span class="badge bg-info">Cari: <?= esc($pending_search) ?></span>
                <?php endif; ?>
                <?php if (!empty($pending_date_from)): ?>
                    <span class="badge bg-info">Dari: <?= date('d/m/Y', strtotime($pending_date_from)) ?></span>
                <?php endif; ?>
                <?php if (!empty($pending_date_to)): ?>
                    <span class="badge bg-info">Sampai: <?= date('d/m/Y', strtotime($pending_date_to)) ?></span>
                <?php endif; ?>
                <?php if (!empty($pending_late_only)): ?>
                    <span class="badge bg-danger">Hanya Terlambat</span>
                <?php endif; ?>
                <span class="text-muted ms-2">Menampilkan <?= count($pending_confirmations) ?> dari <?= $pending_count_original ?? $pending_count ?> pengajuan</span>
            </div>
        <?php endif; ?>
        
        <div class="request-list">
            <?php if (!empty($pending_confirmations)): ?>
                <?php foreach ($pending_confirmations as $loan): 
                    $isLate = ($loan->hari_terlambat ?? 0) > 0;
                    $tanggal_pinjam = date('d/m/Y', strtotime($loan->tanggal_pinjam));
                    $tanggal_jatuh_tempo = date('d/m/Y', strtotime($loan->tanggal_kembali));
                ?>
                <div class="request-item" data-pending-id="<?= $loan->id_peminjaman ?>">
                    <div class="request-header">
                        <h6 class="request-title">
                            <i class="fas fa-user me-2"></i><?= esc($loan->nama_peminjam) ?>
                            <?php if (!empty($loan->kelas)): ?>
                                <span class="badge bg-secondary ms-2"><?= esc($loan->kelas) ?></span>
                            <?php endif; ?>
                        </h6>
                        <span class="status-badge badge-menunggu">
                            <i class="fas fa-circle"></i>
                            Menunggu Konfirmasi
                        </span>
                    </div>
                    <div class="request-meta">
                        <span class="meta-item">
                            <i class="fas fa-id-card"></i>
                            <?= esc($loan->nisn ?? '-') ?>
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-hashtag"></i>
                            #<?= str_pad($loan->id_peminjaman, 4, '0', STR_PAD_LEFT) ?>
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-calendar-alt"></i>
                            Pinjam: <?= $tanggal_pinjam ?>
                        </span>
                        <span class="meta-item">
                            <i class="fas fa-hourglass-end"></i>
                            Jatuh Tempo: <?= $tanggal_jatuh_tempo ?>
                            <?php if ($isLate): ?>
                                <span class="badge bg-danger ms-1">Terlambat <?= $loan->hari_terlambat ?> hari</span>
                            <?php endif; ?>
                        </span>
                    </div>
                    
                    <!-- Detail Alat -->
                    <?php if (!empty($loan->alat_details)): ?>
                        <div class="request-meta">
                            <span class="meta-item">
                                <i class="fas fa-tools"></i>
                                Alat: 
                                <?php foreach ($loan->alat_details as $idx => $alat): ?>
                                    <?= esc($alat->nama_alat) ?> (<?= $alat->jumlah ?>x)<?= $idx < count($loan->alat_details) - 1 ? ', ' : '' ?>
                                <?php endforeach; ?>
                            </span>
                        </div>
                    <?php endif; ?>
                    
                    <?php if ($isLate): ?>
                    <div class="request-meta">
                        <span class="meta-item text-danger">
                            <i class="fas fa-money-bill-wave"></i>
                            Estimasi Denda: Rp <?= number_format($loan->denda_telat ?? 0, 0, ',', '.') ?>
                        </span>
                    </div>
                    <?php endif; ?>
                    
                    <div class="request-actions">
                        <a href="<?= base_url('petugas/returns/confirm/' . $loan->id_peminjaman) ?>" class="btn-primary-custom" style="background: var(--success-color);">
                            <i class="fas fa-check-circle me-1"></i> Konfirmasi
                        </a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="fas fa-clock"></i>
                    <p>Tidak ada pengajuan pengembalian</p>
                    <small class="text-muted">
                        <?php if (!empty($pending_search) || !empty($pending_date_from) || !empty($pending_date_to) || !empty($pending_late_only)): ?>
                            Tidak ada pengajuan yang sesuai dengan filter yang dipilih.
                            <a href="<?= base_url('petugas/returns') ?>" class="text-primary">Reset filter</a>
                        <?php else: ?>
                            Pengajuan pengembalian akan muncul ketika peminjam mengklik tombol "Kembalikan Alat"
                        <?php endif; ?>
                    </small>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
        
        <!-- Riwayat Pengembalian Selesai Section -->
        <div class="status-section" id="section-selesai">
            <div class="section-card" data-aos="fade-up">
                <div class="section-header">
                    <h3 class="section-title">
                        <i class="fas fa-check-circle"></i>
                        Riwayat Pengembalian Selesai
                    </h3>
                    <div class="d-flex gap-2">
                        <button class="btn-toggle-filter" id="toggleFilterBtn">
                            <i class="fas fa-filter me-1"></i> Filter Lanjutan
                        </button>
                        <span class="section-badge bg-success text-white">
                            <?= count($completed_returns ?? []) ?> selesai
                        </span>
                    </div>
                </div>
                
                <!-- Advanced Filter Panel -->
                <div class="filter-panel" id="filterPanel">
                    <div class="filter-row">
                        <div class="filter-group">
                            <label><i class="fas fa-search me-1"></i> Cari Teks</label>
                            <input type="text" id="searchInput" class="form-control" placeholder="Nama peminjam / NISN / ID Transaksi...">
                        </div>
                        <div class="filter-group">
                            <label><i class="fas fa-calendar-alt me-1"></i> Rentang Tanggal</label>
                            <input type="text" id="dateRange" class="form-control" placeholder="Pilih rentang tanggal">
                        </div>
                        <div class="filter-group">
                            <label><i class="fas fa-tag me-1"></i> Status Denda</label>
                            <select id="penaltyStatusFilter">
                                <option value="all">Semua Status</option>
                                <option value="without-penalty">Tepat Waktu (Tanpa Denda)</option>
                                <option value="with-penalty">Ada Denda</option>
                                <option value="paid">Denda Lunas</option>
                                <option value="unpaid">Denda Belum Lunas</option>
                            </select>
                        </div>
                    </div>
                    <div class="filter-row">
                        <div class="filter-group">
                            <label><i class="fas fa-money-bill-wave me-1"></i> Rentang Denda (Min)</label>
                            <input type="number" id="minFineFilter" class="form-control" placeholder="Denda minimal" step="1000">
                        </div>
                        <div class="filter-group">
                            <label><i class="fas fa-money-bill-wave me-1"></i> Rentang Denda (Max)</label>
                            <input type="number" id="maxFineFilter" class="form-control" placeholder="Denda maksimal" step="1000">
                        </div>
                        <div class="filter-group">
                            <label><i class="fas fa-tools me-1"></i> Nama Alat</label>
                            <input type="text" id="toolNameFilter" class="form-control" placeholder="Nama alat yang dipinjam">
                        </div>
                    </div>
                    <div class="filter-actions">
                        <button class="btn-reset" id="resetFiltersBtn">
                            <i class="fas fa-undo me-1"></i> Reset Semua Filter
                        </button>
                        <button class="btn-filter" id="applyFiltersBtn">
                            <i class="fas fa-check me-1"></i> Terapkan Filter
                        </button>
                    </div>
                </div>
                
                <!-- Quick Filter Buttons -->
                <div class="card-body">
                    <div class="filter-buttons">
                        <button type="button" class="filter-btn active" data-filter="all">
                            <i class="fas fa-list me-1"></i> Semua
                        </button>
                        <button type="button" class="filter-btn" data-filter="without-penalty">
                            <i class="fas fa-check-circle me-1"></i> Tepat Waktu
                        </button>
                        <button type="button" class="filter-btn" data-filter="with-penalty">
                            <i class="fas fa-exclamation-triangle me-1"></i> Ada Denda
                        </button>
                        <button type="button" class="filter-btn" data-filter="paid">
                            <i class="fas fa-check-double me-1"></i> Denda Lunas
                        </button>
                        <button type="button" class="filter-btn" data-filter="unpaid">
                            <i class="fas fa-clock me-1"></i> Denda Belum Lunas
                        </button>
                    </div>
                </div>
                
                <div class="request-list" id="returnsGrid">
    <?php if (!empty($completed_returns)): ?>
        <?php foreach ($completed_returns as $return): 
            $hasPenalty = ($return->total_denda ?? 0) > 0;
            
            // Ambil data pembayaran dari database langsung
            $db = \Config\Database::connect();
            $totalDibayar = 0;
            $paymentHistory = [];
            
            if ($hasPenalty && isset($return->id_pengembalian)) {
                $paymentResult = $db->table('pembayaran_denda')
                    ->select('COALESCE(SUM(jumlah_dibayar), 0) as total')
                    ->where('id_pengembalian', $return->id_pengembalian)
                    ->get()
                    ->getRow();
                $totalDibayar = (float)($paymentResult->total ?? 0);
                
                // Ambil riwayat pembayaran
                $paymentHistory = $db->table('pembayaran_denda')
                    ->select('*')
                    ->where('id_pengembalian', $return->id_pengembalian)
                    ->orderBy('created_at', 'DESC')
                    ->get()
                    ->getResult();
            }
            
            $totalDenda = $return->total_denda ?? 0;
            $sisaDenda = max(0, $totalDenda - $totalDibayar);
            
            // Tentukan status pembayaran
            if ($sisaDenda <= 0) {
                $paymentStatus = 'lunas';
                $isPaid = true;
            } elseif ($totalDibayar > 0) {
                $paymentStatus = 'sebagian';
                $isPaid = false;
            } else {
                $paymentStatus = 'belum_dibayar';
                $isPaid = false;
            }
            
            $penaltyClass = '';
            $dataPenalty = '';
            if ($hasPenalty) {
                $penaltyClass = $isPaid ? 'with-penalty paid' : 'with-penalty unpaid';
                $dataPenalty = $isPaid ? 'paid' : 'unpaid';
            } else {
                $penaltyClass = 'without-penalty';
                $dataPenalty = 'without';
            }
            
            $tanggal_pinjam = $return->tanggal_pinjam ? date('d/m/Y', strtotime($return->tanggal_pinjam)) : '-';
            $jadwal_kembali = $return->jadwal_kembali ? date('d/m/Y', strtotime($return->jadwal_kembali)) : '-';
            $tanggal_dikembalikan = $return->tanggal_dikembalikan ? date('d/m/Y', strtotime($return->tanggal_dikembalikan)) : '-';
            
            // Hitung total denda kerusakan
            $total_denda_kerusakan = 0;
            if (!empty($return->detail_pengembalian)) {
                foreach ($return->detail_pengembalian as $detail) {
                    $total_denda_kerusakan += $detail->denda_kerusakan ?? 0;
                }
            }
            
            $denda_telat = max(0, ($totalDenda - $total_denda_kerusakan));
            
            // Hitung total alat yang dikembalikan
            $total_baik = 0;
            $total_rusak = 0;
            $alat_names = [];
            if (!empty($return->detail_pengembalian)) {
                foreach ($return->detail_pengembalian as $detail) {
                    $total_baik += $detail->kondisi_baik ?? 0;
                    $total_rusak += ($detail->kondisi_rusak_ringan ?? 0) + ($detail->kondisi_rusak_berat ?? 0) + ($detail->kondisi_hilang ?? 0);
                    if (!empty($detail->nama_alat)) {
                        $alat_names[] = $detail->nama_alat;
                    }
                }
            }
            
            $all_alat_names = implode(' ', $alat_names);
            
            // Format persentase pembayaran
            $percentPaid = $totalDenda > 0 ? round(($totalDibayar / $totalDenda) * 100) : 0;
        ?>
        <div class="request-item <?= $penaltyClass ?>" 
             data-penalty="<?= $dataPenalty ?>"
             data-search="<?= strtolower($return->nama_peminjam . ' ' . ($return->nisn ?? '') . ' ' . $return->id_pengembalian . ' ' . $all_alat_names) ?>"
             data-tanggal="<?= date('Y-m-d', strtotime($return->tanggal_dikembalikan ?? $return->created_at ?? 'now')) ?>"
             data-denda="<?= $totalDenda ?>"
             data-sisa="<?= $sisaDenda ?>"
             data-alat="<?= strtolower($all_alat_names) ?>">
            <div class="request-header">
                <h6 class="request-title">
                    <i class="fas fa-receipt me-2"></i>
                    #<?= str_pad($return->id_pengembalian, 4, '0', STR_PAD_LEFT) ?>
                </h6>
                <?php if ($hasPenalty): ?>
                    <?php if ($isPaid): ?>
                        <span class="status-badge" style="background: var(--success-soft); color: var(--success-color);">
                            <i class="fas fa-check-circle me-1"></i>
                            LUNAS
                        </span>
                    <?php elseif ($totalDibayar > 0): ?>
                        <span class="status-badge" style="background: var(--warning-soft); color: var(--warning-color);">
                            <i class="fas fa-clock me-1"></i>
                            SEBAGIAN (<?= $percentPaid ?>%)
                        </span>
                    <?php else: ?>
                        <span class="status-badge" style="background: var(--danger-soft); color: var(--danger-color);">
                            <i class="fas fa-exclamation-circle me-1"></i>
                            BELUM LUNAS
                        </span>
                    <?php endif; ?>
                <?php else: ?>
                    <span class="status-badge" style="background: var(--success-soft); color: var(--success-color);">
                        <i class="fas fa-check-circle me-1"></i>
                        Tepat Waktu
                    </span>
                <?php endif; ?>
            </div>
            
            <div class="request-meta">
                <span class="meta-item">
                    <i class="fas fa-user"></i>
                    <?= $return->nama_peminjam ?>
                </span>
                <span class="meta-item">
                    <i class="fas fa-id-card"></i>
                    <?= $return->nisn ?? '-' ?>
                </span>
                <span class="meta-item">
                    <i class="fas fa-calendar-alt"></i>
                    Pinjam: <?= $tanggal_pinjam ?>
                </span>
                <span class="meta-item">
                    <i class="fas fa-hourglass-end"></i>
                    Jatuh Tempo: <?= $jadwal_kembali ?>
                </span>
                <span class="meta-item">
                    <i class="fas fa-undo-alt"></i>
                    Kembali: <?= $tanggal_dikembalikan ?>
                </span>
            </div>
            
            <!-- Ringkasan Kondisi -->
            <div class="request-meta">
                <span class="meta-item">
                    <i class="fas fa-check-circle text-success"></i>
                    Baik: <?= $total_baik ?>
                </span>
                <?php if ($total_rusak > 0): ?>
                <span class="meta-item">
                    <i class="fas fa-exclamation-triangle text-warning"></i>
                    Rusak/Hilang: <?= $total_rusak ?>
                </span>
                <?php endif; ?>
            </div>
            
            <!-- Detail Alat -->
            <?php if (!empty($alat_names)): ?>
            <div class="request-meta">
                <span class="meta-item">
                    <i class="fas fa-tools"></i>
                    Alat: <?= implode(', ', array_slice($alat_names, 0, 3)) ?><?= count($alat_names) > 3 ? ' + ' . (count($alat_names) - 3) . ' alat lainnya' : '' ?>
                </span>
            </div>
            <?php endif; ?>
            
            <!-- DETAIL DENDA LENGKAP DENGAN SISA -->
            <?php if ($hasPenalty): ?>
            <div class="denda-details">
                <div class="denda-item">
                    <span>Denda Telat:</span>
                    <span class="text-warning">Rp <?= number_format($denda_telat, 0, ',', '.') ?></span>
                </div>
                <div class="denda-item">
                    <span>Denda Kerusakan:</span>
                    <span class="text-danger">Rp <?= number_format($total_denda_kerusakan, 0, ',', '.') ?></span>
                </div>
                <div class="denda-item border-top pt-1 mt-1">
                    <strong>Total Denda:</strong>
                    <strong class="text-danger">Rp <?= number_format($totalDenda, 0, ',', '.') ?></strong>
                </div>
                
                <!-- Sudah Dibayar -->
                <?php if ($totalDibayar > 0): ?>
                <div class="denda-item">
                    <span>Sudah Dibayar:</span>
                    <span class="text-success">Rp <?= number_format($totalDibayar, 0, ',', '.') ?></span>
                </div>
                <?php endif; ?>
                
                <!-- SISA DENDA (HIGHLIGHT) -->
                <div class="denda-item" style="background: <?= $sisaDenda > 0 ? '#fef3c7' : '#d1fae5' ?>; padding: 10px 12px; border-radius: 10px; margin-top: 8px;">
                    <strong style="font-size: 0.9rem;">💰 Sisa Denda:</strong>
                    <strong style="color: <?= $sisaDenda > 0 ? '#dc2626' : '#10b981' ?>; font-size: 1.2rem;">
                        Rp <?= number_format($sisaDenda, 0, ',', '.') ?>
                    </strong>
                </div>
                
                <!-- Progress Bar Pembayaran -->
                <?php if ($totalDenda > 0 && $totalDibayar > 0 && $sisaDenda > 0): ?>
                <div class="mt-2">
                    <div class="progress" style="height: 6px; border-radius: 10px;">
                        <div class="progress-bar bg-success" style="width: <?= $percentPaid ?>%; border-radius: 10px;"></div>
                    </div>
                    <small class="text-muted"><?= $percentPaid ?>% lunas</small>
                </div>
                <?php endif; ?>
                
                <!-- Riwayat Pembayaran Ringkas -->
                <?php if (!empty($paymentHistory)): ?>
                <div class="mt-2 pt-2 border-top">
                    <small class="text-muted"><i class="fas fa-history me-1"></i> Riwayat Pembayaran:</small>
                    <?php foreach (array_slice($paymentHistory, 0, 2) as $history): ?>
                    <div class="d-flex justify-content-between align-items-center mt-1">
                        <small><?= date('d/m/Y H:i', strtotime($history->created_at)) ?></small>
                        <small class="text-success">+Rp <?= number_format($history->jumlah_dibayar, 0, ',', '.') ?></small>
                        <small><?= ucfirst($history->metode_pembayaran) ?></small>
                    </div>
                    <?php endforeach; ?>
                    <?php if (count($paymentHistory) > 2): ?>
                    <small class="text-muted">+ <?= count($paymentHistory) - 2 ?> pembayaran lainnya</small>
                    <?php endif; ?>
                </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>
            
            <!-- Tombol Aksi -->
            <div class="request-actions mt-3">
                <a href="<?= base_url('petugas/returns/print/' . $return->id_pengembalian) ?>" class="btn-outline-primary btn-sm" target="_blank">
                    <i class="fas fa-print me-1"></i> Cetak
                </a>
                
                <?php if ($hasPenalty && $sisaDenda > 0): ?>
                    <a href="<?= base_url('petugas/returns/pay/' . $return->id_pengembalian) ?>" class="btn-primary-custom btn-sm" style="background: var(--warning-color);">
                        <i class="fas fa-money-bill-wave me-1"></i> Bayar (Rp <?= number_format($sisaDenda, 0, ',', '.') ?>)
                    </a>
                <?php elseif ($hasPenalty && $isPaid): ?>
                    <button class="btn-primary-custom btn-sm" style="background: var(--success-color); opacity: 0.7; cursor: default;" disabled>
                        <i class="fas fa-check-circle me-1"></i> Lunas
                    </button>
                <?php endif; ?>
                
                <a href="<?= base_url('petugas/returns/detail/' . $return->id_pengembalian) ?>" class="btn-outline-primary btn-sm">
                    <i class="fas fa-eye me-1"></i> Detail
                </a>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-history"></i>
            <p>Belum ada riwayat pengembalian</p>
        </div>
    <?php endif; ?>
</div>
                
                <!-- Pagination -->
                <div class="pagination" id="pagination"></div>
            </div>
        </div>
        
        <!-- Chart Section -->
        <div class="section-card" data-aos="fade-up">
            <div class="section-header">
                <h3 class="section-title">
                    <i class="fas fa-chart-line"></i>
                    Statistik Pengembalian Bulanan
                </h3>
            </div>
            <div class="card-body">
                <div id="returnsChart" style="height: 300px;"></div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-clock me-1" style="color: var(--warning-color);"></i> <?= $pending_count ?> Menunggu</span>
                <span><i class="fas fa-check-circle me-1" style="color: var(--success-color);"></i> <?= $accurate_stats['tepat_waktu'] ?? 0 ?> Tepat Waktu</span>
                <span><i class="fas fa-exclamation-triangle me-1" style="color: var(--danger-color);"></i> <?= $accurate_stats['terlambat'] ?? 0 ?> Dengan Denda</span>
                <span><i class="fas fa-money-bill-wave me-1" style="color: var(--warning-color);"></i> Total Denda: Rp <?= number_format($total_fines, 0, ',', '.') ?></span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/apexcharts@3.35.0/dist/apexcharts.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 50
        });
        
        $(document).ready(function() {
            // Sidebar functionality (same as before)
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
            
            // Refresh button
            $('#refreshBtn').click(function() {
                const btn = $(this);
                btn.css('transform', 'rotate(180deg)');
                setTimeout(() => {
                    location.reload();
                }, 500);
            });
            
            // Hover effect on cards
            $('.stat-card, .section-card, .request-item').hover(
                function() {
                    $(this).css('transform', 'translateY(-2px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
            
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
            
            // Status tab switching
            const savedStatus = localStorage.getItem('activeReturnTab') || 'menunggu';
            
            $('.status-tab').click(function() {
                const status = $(this).data('status');
                
                $('.status-tab').removeClass('active');
                $(this).addClass('active');
                
                $('.status-section').removeClass('active');
                $(`#section-${status}`).addClass('active');
                
                localStorage.setItem('activeReturnTab', status);
            });
            
            $(`.status-tab[data-status="${savedStatus}"]`).click();
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Auto-refresh if there are pending returns
            <?php if ($pending_count > 0): ?>
                setTimeout(function() {
                    location.reload();
                }, 60000);
            <?php endif; ?>
            
            // ============ FILTER FUNCTIONALITY ============
            
            // Filter Panel Toggle
            $('#toggleFilterBtn').click(function() {
                $('#filterPanel').toggleClass('show');
                const icon = $(this).find('i');
                if ($('#filterPanel').hasClass('show')) {
                    icon.removeClass('fa-filter').addClass('fa-times');
                } else {
                    icon.removeClass('fa-times').addClass('fa-filter');
                }
            });
            
            // Date Range Picker
            $('#dateRange').daterangepicker({
                locale: {
                    format: 'YYYY-MM-DD',
                    separator: ' s/d ',
                    applyLabel: 'Terapkan',
                    cancelLabel: 'Batal',
                    fromLabel: 'Dari',
                    toLabel: 'Sampai',
                    customRangeLabel: 'Custom',
                    weekLabel: 'W',
                    daysOfWeek: ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'],
                    monthNames: ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'],
                },
                autoUpdateInput: false,
                opens: 'left'
            });
            
            $('#dateRange').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' s/d ' + picker.endDate.format('YYYY-MM-DD'));
            });
            
            $('#dateRange').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
            });
            
            // Quick Filter Buttons
            let currentQuickFilter = 'all';
            
            $('.filter-btn').click(function() {
                $('.filter-btn').removeClass('active');
                $(this).addClass('active');
                currentQuickFilter = $(this).data('filter');
                
                // Sync with advanced filter dropdown
                if (currentQuickFilter === 'all') {
                    $('#penaltyStatusFilter').val('all');
                } else {
                    $('#penaltyStatusFilter').val(currentQuickFilter);
                }
                
                applyAllFilters();
            });
            
            // Apply Filters Function
            function applyAllFilters() {
                const searchText = $('#searchInput').val().toLowerCase();
                const dateRange = $('#dateRange').val();
                const penaltyStatus = $('#penaltyStatusFilter').val();
                const minFine = parseInt($('#minFineFilter').val()) || 0;
                const maxFine = parseInt($('#maxFineFilter').val()) || Infinity;
                const toolName = $('#toolNameFilter').val().toLowerCase();
                
                let dateStart = null;
                let dateEnd = null;
                
                if (dateRange) {
                    const dates = dateRange.split(' s/d ');
                    if (dates.length === 2) {
                        dateStart = dates[0];
                        dateEnd = dates[1];
                    }
                }
                
                $('.request-item').each(function() {
                    const $item = $(this);
                    let show = true;
                    
                    // Search filter
                    if (searchText) {
                        const searchData = $item.data('search') || '';
                        if (searchData.indexOf(searchText) === -1) {
                            show = false;
                        }
                    }
                    
                    // Date range filter
                    if (show && dateStart && dateEnd) {
                        const itemDate = $item.data('tanggal');
                        if (itemDate) {
                            if (itemDate < dateStart || itemDate > dateEnd) {
                                show = false;
                            }
                        }
                    }
                    
                    // Penalty status filter
                    if (show && penaltyStatus !== 'all') {
                        const itemPenalty = $item.data('penalty');
                        if (itemPenalty !== penaltyStatus) {
                            show = false;
                        }
                    }
                    
                    // Fine range filter
                    if (show && (minFine > 0 || maxFine !== Infinity)) {
                        const itemFine = parseInt($item.data('denda')) || 0;
                        if (itemFine < minFine || itemFine > maxFine) {
                            show = false;
                        }
                    }
                    
                    // Tool name filter
                    if (show && toolName) {
                        const itemAlat = $item.data('alat') || '';
                        if (itemAlat.indexOf(toolName) === -1) {
                            show = false;
                        }
                    }
                    
                    $item.toggle(show);
                });
                
                // Update pagination after filtering
                updatePagination();
                
                // Show message if no results
                const visibleCount = $('.request-item:visible').length;
                if (visibleCount === 0 && $('.request-item').length > 0) {
                    if (!$('#noResultsMsg').length) {
                        $('#returnsGrid').append('<div id="noResultsMsg" class="empty-state"><i class="fas fa-search"></i><p>Tidak ada data yang sesuai dengan filter</p><small class="text-muted">Coba ubah kriteria pencarian Anda</small></div>');
                    }
                } else {
                    $('#noResultsMsg').remove();
                }
            }
            
            // Reset Filters
            $('#resetFiltersBtn').click(function() {
                $('#searchInput').val('');
                $('#dateRange').val('');
                $('#penaltyStatusFilter').val('all');
                $('#minFineFilter').val('');
                $('#maxFineFilter').val('');
                $('#toolNameFilter').val('');
                
                // Reset quick filter buttons
                $('.filter-btn').removeClass('active');
                $('.filter-btn[data-filter="all"]').addClass('active');
                currentQuickFilter = 'all';
                
                applyAllFilters();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Filter Direset',
                    text: 'Semua filter telah direset',
                    timer: 1500,
                    showConfirmButton: false
                });
            });
            
            // Apply Filters Button
            $('#applyFiltersBtn').click(function() {
                applyAllFilters();
                
                Swal.fire({
                    icon: 'success',
                    title: 'Filter Diterapkan',
                    text: 'Filter telah diterapkan pada data',
                    timer: 1500,
                    showConfirmButton: false
                });
            });
            
            // Real-time search on input
            let searchTimeout;
            $('#searchInput').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    applyAllFilters();
                }, 300);
            });
            
            $('#toolNameFilter').on('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(function() {
                    applyAllFilters();
                }, 300);
            });
            
            // Pagination variables
            let currentPage = 1;
            const itemsPerPage = 10;
            
            function updatePagination() {
                const visibleItems = $('.request-item:visible');
                const totalItems = visibleItems.length;
                const totalPages = Math.ceil(totalItems / itemsPerPage);
                
                if (totalPages <= 1) {
                    $('#pagination').empty();
                    return;
                }
                
                let paginationHtml = '';
                paginationHtml += `<button onclick="changePage(${currentPage - 1})" ${currentPage === 1 ? 'disabled' : ''}><i class="fas fa-chevron-left"></i></button>`;
                
                // Show page numbers
                const startPage = Math.max(1, currentPage - 2);
                const endPage = Math.min(totalPages, currentPage + 2);
                
                if (startPage > 1) {
                    paginationHtml += `<button onclick="changePage(1)">1</button>`;
                    if (startPage > 2) paginationHtml += `<button disabled>...</button>`;
                }
                
                for (let i = startPage; i <= endPage; i++) {
                    paginationHtml += `<button onclick="changePage(${i})" ${i === currentPage ? 'class="active"' : ''}>${i}</button>`;
                }
                
                if (endPage < totalPages) {
                    if (endPage < totalPages - 1) paginationHtml += `<button disabled>...</button>`;
                    paginationHtml += `<button onclick="changePage(${totalPages})">${totalPages}</button>`;
                }
                
                paginationHtml += `<button onclick="changePage(${currentPage + 1})" ${currentPage === totalPages ? 'disabled' : ''}><i class="fas fa-chevron-right"></i></button>`;
                
                $('#pagination').html(paginationHtml);
                
                // Show/hide items based on current page
                visibleItems.each(function(index) {
                    if (index >= (currentPage - 1) * itemsPerPage && index < currentPage * itemsPerPage) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            }
            
            window.changePage = function(page) {
                if (page < 1) return;
                const totalPages = Math.ceil($('.request-item:visible').length / itemsPerPage);
                if (page > totalPages) return;
                currentPage = page;
                updatePagination();
                $('html, body').animate({ scrollTop: $('#section-selesai').offset().top - 100 }, 300);
            };
            
            // Override show/hide to update pagination
            const originalShow = $.fn.show;
            $.fn.show = function() {
                originalShow.apply(this, arguments);
                if (this.hasClass('request-item')) {
                    updatePagination();
                }
                return this;
            };
            
            const originalHide = $.fn.hide;
            $.fn.hide = function() {
                originalHide.apply(this, arguments);
                if (this.hasClass('request-item')) {
                    updatePagination();
                }
                return this;
            };
            
            // Initial pagination
            updatePagination();
            
            // Sync quick filter with advanced filter
            $('#penaltyStatusFilter').change(function() {
                const value = $(this).val();
                $('.filter-btn').removeClass('active');
                if (value === 'all') {
                    $('.filter-btn[data-filter="all"]').addClass('active');
                    currentQuickFilter = 'all';
                } else if (value === 'without-penalty') {
                    $('.filter-btn[data-filter="without-penalty"]').addClass('active');
                    currentQuickFilter = 'without-penalty';
                } else if (value === 'with-penalty') {
                    $('.filter-btn[data-filter="with-penalty"]').addClass('active');
                    currentQuickFilter = 'with-penalty';
                } else if (value === 'paid') {
                    $('.filter-btn[data-filter="paid"]').addClass('active');
                    currentQuickFilter = 'paid';
                } else if (value === 'unpaid') {
                    $('.filter-btn[data-filter="unpaid"]').addClass('active');
                    currentQuickFilter = 'unpaid';
                }
                applyAllFilters();
            });
            
            // Export functionality (optional)
            $('#exportBtn').click(function() {
                const visibleData = [];
                $('.request-item:visible').each(function() {
                    const nama = $(this).find('.request-title').text().trim();
                    const status = $(this).find('.status-badge').text().trim();
                    visibleData.push({ nama, status });
                });
                
                console.log('Data to export:', visibleData);
                Swal.fire({
                    icon: 'info',
                    title: 'Fitur Ekspor',
                    text: 'Fitur ekspor sedang dalam pengembangan',
                    timer: 2000,
                    showConfirmButton: false
                });
            });
        });
        
        // Initialize Chart
function initializeChart() {
    <?php
    $monthlyData = $returns_model->getMonthlyReturns(date('Y'));
    $months = [];
    $returns = [];
    $fines = [];
    
    foreach ($monthlyData as $month => $data) {
        $months[] = date('M Y', strtotime($month . '-01'));
        $returns[] = $data['returns'];
        $fines[] = $data['fines'];
    }
    ?>
    
    var options = {
        series: [
            {
                name: 'Jumlah Pengembalian',
                type: 'column',
                data: <?= json_encode($returns) ?>
            },
            {
                name: 'Total Denda (Rp)',
                type: 'line',
                data: <?= json_encode($fines) ?>
            }
        ],
        chart: {
            height: 300,
            type: 'line',
            toolbar: { show: false },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        stroke: {
            width: [0, 3],
            curve: 'smooth'
        },
        colors: ['#4f46e5', '#ef4444'],
        dataLabels: {
            enabled: true,
            enabledOnSeries: [1],
            formatter: function(val) {
                // Revisi: Tampilkan angka penuh (tanpa akhiran K)
                return 'Rp ' + val.toLocaleString('id-ID');
            }
        },
        labels: <?= json_encode($months) ?>,
        xaxis: {
            type: 'category',
            labels: {
                rotate: -45,
                style: { fontSize: '11px' }
            }
        },
        yaxis: [
            {
                title: {
                    text: 'Jumlah Pengembalian',
                    style: { color: '#4f46e5' }
                }
            },
            {
                opposite: true,
                title: {
                    text: 'Total Denda (Rp)',
                    style: { color: '#ef4444' }
                },
                labels: {
                    formatter: function(val) {
                        return 'Rp ' + val.toLocaleString('id-ID');
                    }
                }
            }
        ],
        tooltip: {
            shared: true,
            intersect: false,
            y: {
                formatter: function(val, { seriesIndex }) {
                    if (seriesIndex === 0) {
                        return val + ' pengembalian';
                    } else {
                        // Revisi: Tampilkan angka penuh dengan format Indonesia
                        return 'Rp ' + val.toLocaleString('id-ID');
                    }
                }
            }
        },
        legend: {
            position: 'top',
            horizontalAlign: 'center'
        },
        grid: {
            borderColor: '#e5e7eb',
            strokeDashArray: 4
        }
    };
    
    var chart = new ApexCharts(document.querySelector("#returnsChart"), options);
    chart.render();
}
        
        initializeChart();
    </script>
</body>
</html>