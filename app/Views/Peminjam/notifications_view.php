<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Notifikasi' ?> - Sistem Peminjaman Alat</title>
    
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
            position: relative;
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

        /* Notification Badge in Sidebar */
        .notification-badge {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            background: var(--danger-color);
            color: white;
            border-radius: 20px;
            padding: 2px 8px;
            font-size: 0.7rem;
            min-width: 20px;
            text-align: center;
        }

        .sidebar.collapsed .notification-badge {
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
            margin-bottom: 24px;
        }

        .stat-card {
            background: var(--white);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .stat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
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

        .stat-icon.primary { background: var(--primary-soft); color: var(--primary-color); }
        .stat-icon.success { background: var(--success-soft); color: var(--success-color); }
        .stat-icon.warning { background: var(--warning-soft); color: var(--warning-color); }
        .stat-icon.info { background: var(--info-soft); color: var(--info-color); }

        .stat-number {
            font-size: 2rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 4px;
            line-height: 1.2;
        }

        .stat-label {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin: 0;
        }

        /* Filter Card */
        .filter-card {
            background: var(--white);
            border-radius: 16px;
            padding: 20px 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .filter-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .filter-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--gray-200);
        }

        .filter-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .filter-title i {
            color: var(--primary-color);
        }

        /* Filter Buttons */
        .filter-buttons {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 15px;
        }

        .filter-btn {
            padding: 8px 16px;
            border-radius: 30px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-600);
            font-size: 0.9rem;
            font-weight: 500;
            transition: var(--transition);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .filter-btn:hover {
            background: var(--gray-100);
            color: var(--primary-color);
            border-color: var(--primary-light);
        }

        .filter-btn.active {
            background: var(--primary-soft);
            color: var(--primary-color);
            border-color: var(--primary-light);
        }

        .filter-btn .badge {
            background: var(--primary-color);
            color: white;
            padding: 2px 6px;
            border-radius: 20px;
            font-size: 0.7rem;
        }

        /* Search Box */
        .search-box {
            position: relative;
            flex: 1;
        }

        .search-box i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 0.9rem;
        }

        .search-box input {
            width: 100%;
            padding: 10px 14px 10px 40px;
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .search-box input:focus {
            outline: none;
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px var(--primary-soft);
        }

        /* Notifications List */
        .notifications-list {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }

        .notification-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
            padding: 20px;
            border-bottom: 1px solid var(--gray-200);
            transition: var(--transition);
            cursor: pointer;
            position: relative;
        }

        .notification-item:last-child {
            border-bottom: none;
        }

        .notification-item:hover {
            background: var(--gray-50);
        }

        .notification-item.unread {
            background: var(--primary-soft);
        }

        .notification-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            border: 1px solid var(--gray-200);
        }

        .notification-icon i {
            font-size: 1.2rem;
        }

        .notification-content {
            flex: 1;
        }

        .notification-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 8px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .notification-title {
            font-weight: 600;
            color: var(--gray-800);
            font-size: 1rem;
        }

        .notification-time {
            font-size: 0.8rem;
            color: var(--gray-500);
            background: var(--gray-100);
            padding: 4px 10px;
            border-radius: 20px;
        }

        .notification-text {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 12px;
            line-height: 1.5;
        }

        .notification-meta {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
            align-items: center;
        }

        .notification-type {
            font-size: 0.8rem;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .notification-type.peminjaman { 
            background: var(--success-soft); 
            color: var(--success-color);
        }
        .notification-type.pengembalian { 
            background: var(--warning-soft); 
            color: var(--warning-color);
        }
        .notification-type.denda { 
            background: var(--danger-soft); 
            color: var(--danger-color);
        }
        .notification-type.peringatan { 
            background: var(--warning-soft); 
            color: var(--warning-color);
        }
        .notification-type.info { 
            background: var(--info-soft); 
            color: var(--info-color);
        }

        .notification-ref {
            font-size: 0.8rem;
            color: var(--gray-500);
        }

        .notification-actions {
            display: flex;
            gap: 8px;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .notification-item:hover .notification-actions {
            opacity: 1;
        }

        .action-btn {
            width: 32px;
            height: 32px;
            border-radius: 8px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.85rem;
        }

        .action-btn.mark-read {
            background: var(--primary-color);
        }

        .action-btn.mark-read:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
        }

        .action-btn.delete {
            background: var(--danger-color);
        }

        .action-btn.delete:hover {
            background: var(--danger-dark);
            transform: translateY(-2px);
        }

        .notification-dot {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 10px;
            height: 10px;
            background: var(--primary-color);
            border-radius: 50%;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(79, 70, 229, 0.7);
            }
            70% {
                box-shadow: 0 0 0 10px rgba(79, 70, 229, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(79, 70, 229, 0);
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
        }

        .empty-state i {
            font-size: 3.5rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state h4 {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray-500);
            margin-bottom: 20px;
        }

        /* Button Styles */
        .btn-primary-custom {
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
        }

        .btn-primary-custom:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-success-custom {
            background: var(--success-soft);
            color: var(--success-color);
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
        }

        .btn-success-custom:hover {
            background: var(--success-color);
            color: white;
        }

        .btn-danger-custom {
            background: var(--danger-soft);
            color: var(--danger-color);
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
        }

        .btn-danger-custom:hover {
            background: var(--danger-color);
            color: white;
        }

        .btn-outline-secondary {
            background: transparent;
            color: var(--gray-600);
            border: 1px solid var(--gray-200);
            padding: 10px 20px;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-outline-secondary:hover {
            background: var(--gray-100);
            color: var(--gray-800);
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.85rem;
        }

        /* Pagination */
        .pagination-custom {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 5px;
            margin-top: 24px;
        }

        .page-link {
            border: 1px solid var(--gray-200);
            color: var(--gray-600);
            padding: 8px 14px;
            border-radius: 8px;
            transition: var(--transition);
            background: var(--white);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .page-link:hover {
            background: var(--gray-100);
            color: var(--primary-color);
            border-color: var(--gray-300);
        }

        .page-item.active .page-link {
            background: var(--primary-soft);
            color: var(--primary-color);
            border-color: var(--primary-light);
            font-weight: 500;
        }

        .page-item.disabled .page-link {
            background: var(--gray-100);
            color: var(--gray-400);
            cursor: not-allowed;
            pointer-events: none;
        }

        /* Modal */
        .modal-content {
            border: none;
            border-radius: 16px;
            overflow: hidden;
        }

        .modal-header {
            background: var(--gray-50);
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-200);
        }

        .modal-header .modal-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-header .btn-close {
            font-size: 0.8rem;
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--gray-200);
            background: var(--gray-50);
        }

        /* Footer */
        .dashboard-footer {
            margin-top: 30px;
            padding: 16px 20px;
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            text-align: center;
            color: var(--gray-600);
            font-size: 0.9rem;
            box-shadow: var(--shadow-sm);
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
            
            .filter-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .filter-buttons {
                justify-content: center;
            }
            
            .notification-header {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .notification-time {
                align-self: flex-start;
            }
            
            .notification-actions {
                opacity: 1;
                margin-left: 0;
                margin-top: 10px;
                justify-content: flex-end;
            }
            
            .notification-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .notification-icon {
                margin-bottom: 10px;
            }
            
            .notification-dot {
                top: 20px;
                right: 20px;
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
            
            .filter-card {
                padding: 16px;
            }
            
            .filter-btn {
                width: 100%;
                justify-content: center;
            }
            
            .notification-item {
                padding: 16px;
            }
            
            .notification-icon {
                width: 40px;
                height: 40px;
            }
            
            .notification-icon i {
                font-size: 1rem;
            }
            
            .notification-meta {
                flex-direction: column;
                align-items: flex-start;
                gap: 8px;
            }
            
            .pagination-custom {
                flex-wrap: wrap;
            }
            
            .page-link {
                padding: 6px 12px;
                font-size: 0.85rem;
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
                $namaUser = session()->get('user_nama') ?? ($user['nama'] ?? 'User');
                $fotoProfil = $user['foto_profil'] ?? null;
                
                if (!empty($fotoProfil) && file_exists(FCPATH . $fotoProfil)): 
                ?>
                    <img src="<?= base_url($fotoProfil) ?>" 
                         alt="Foto Profil"
                         onerror="this.onerror=null; this.parentElement.innerHTML='<?= strtoupper(substr($namaUser, 0, 1)) ?>';">
                <?php else: ?>
                    <?= strtoupper(substr($namaUser, 0, 1)) ?>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h3><?= $namaUser ?></h3>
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
                <a href="<?= base_url('peminjam/notifications') ?>" class="nav-link active" data-tooltip="Notifikasi">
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
                <h1>Notifikasi</h1>
                <p>Kelola semua notifikasi Anda</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('peminjam/dashboard') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left"></i> <span class="d-none d-sm-inline">Dashboard</span>
                </a>
                <button class="btn-outline-secondary" onclick="window.location.reload()">
                    <i class="fas fa-sync-alt"></i>
                </button>
            </div>
        </div>
        
        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon primary">
                        <i class="fas fa-bell"></i>
                    </div>
                </div>
                <div class="stat-number"><?= $stats['total'] ?></div>
                <div class="stat-label">Total Notifikasi</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon success">
                        <i class="fas fa-envelope-open"></i>
                    </div>
                </div>
                <div class="stat-number"><?= $stats['read'] ?></div>
                <div class="stat-label">Telah Dibaca</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon warning">
                        <i class="fas fa-envelope"></i>
                    </div>
                </div>
                <div class="stat-number"><?= $stats['unread'] ?></div>
                <div class="stat-label">Belum Dibaca</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon info">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                </div>
                <div class="stat-number"><?= count($stats['by_type']) ?></div>
                <div class="stat-label">Kategori</div>
            </div>
        </div>
        
        <!-- Filter Card -->
        <div class="filter-card">
            <div class="filter-header">
                <h4 class="filter-title">
                    <i class="fas fa-filter"></i>
                    Filter Notifikasi
                </h4>
                
                <div class="d-flex gap-2">
                    <button class="btn-primary-custom btn-sm" onclick="markAllAsRead()" <?= $stats['unread'] == 0 ? 'disabled' : '' ?>>
                        <i class="fas fa-check-double me-2"></i> Tandai Semua Dibaca
                    </button>
                    <button class="btn-danger-custom btn-sm" onclick="deleteAllNotifications()" <?= $stats['total'] == 0 ? 'disabled' : '' ?>>
                        <i class="fas fa-trash me-2"></i> Hapus Semua
                    </button>
                </div>
            </div>
            
            <div class="row g-3">
                <div class="col-lg-8">
                    <div class="filter-buttons">
                        <button class="filter-btn <?= $current_type == 'all' ? 'active' : '' ?>" onclick="filterNotifications('all')">
                            <i class="fas fa-list"></i> Semua
                        </button>
                        <button class="filter-btn <?= $current_type == 'peminjaman' ? 'active' : '' ?>" onclick="filterNotifications('peminjaman')">
                            <i class="fas fa-clipboard-list"></i> Peminjaman
                            <?php if(isset($stats['by_type']['peminjaman'])): ?>
                            <span class="badge"><?= $stats['by_type']['peminjaman'] ?></span>
                            <?php endif; ?>
                        </button>
                        <button class="filter-btn <?= $current_type == 'pengembalian' ? 'active' : '' ?>" onclick="filterNotifications('pengembalian')">
                            <i class="fas fa-undo-alt"></i> Pengembalian
                            <?php if(isset($stats['by_type']['pengembalian'])): ?>
                            <span class="badge"><?= $stats['by_type']['pengembalian'] ?></span>
                            <?php endif; ?>
                        </button>
                        <button class="filter-btn <?= $current_type == 'denda' ? 'active' : '' ?>" onclick="filterNotifications('denda')">
                            <i class="fas fa-exclamation-circle"></i> Denda
                            <?php if(isset($stats['by_type']['denda'])): ?>
                            <span class="badge"><?= $stats['by_type']['denda'] ?></span>
                            <?php endif; ?>
                        </button>
                        <button class="filter-btn <?= $current_type == 'peringatan' ? 'active' : '' ?>" onclick="filterNotifications('peringatan')">
                            <i class="fas fa-exclamation-triangle"></i> Peringatan
                            <?php if(isset($stats['by_type']['peringatan'])): ?>
                            <span class="badge"><?= $stats['by_type']['peringatan'] ?></span>
                            <?php endif; ?>
                        </button>
                        <button class="filter-btn <?= $current_type == 'info' ? 'active' : '' ?>" onclick="filterNotifications('info')">
                            <i class="fas fa-info-circle"></i> Info
                            <?php if(isset($stats['by_type']['info'])): ?>
                            <span class="badge"><?= $stats['by_type']['info'] ?></span>
                            <?php endif; ?>
                        </button>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="d-flex gap-2">
                        <div class="search-box">
                            <i class="fas fa-search"></i>
                            <input type="text" id="searchInput" placeholder="Cari notifikasi..." value="<?= $search ?>">
                        </div>
                        <button class="btn-outline-secondary" onclick="clearFilters()" title="Reset Filter">
                            <i class="fas fa-undo"></i>
                        </button>
                    </div>
                </div>
            </div>
            
            <div class="mt-3">
                <small class="text-muted">
                    <i class="fas fa-info-circle me-1"></i>
                    Menampilkan <?= count($notifications) ?> dari <?= $pager['total'] ?> notifikasi
                </small>
            </div>
        </div>
        
        <!-- Notifications List -->
        <?php if (empty($notifications)): ?>
            <div class="empty-state">
                <i class="fas fa-bell-slash"></i>
                <h4>Tidak Ada Notifikasi</h4>
                <p>Belum ada notifikasi yang tersedia untuk Anda</p>
                <?php if($current_type != 'all' || !empty($search)): ?>
                <button class="btn-primary-custom" onclick="clearFilters()">
                    <i class="fas fa-undo me-2"></i> Reset Filter
                </button>
                <?php else: ?>
                <a href="<?= base_url('peminjam/tools') ?>" class="btn-primary-custom">
                    <i class="fas fa-tools me-2"></i> Lihat Alat Tersedia
                </a>
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="notifications-list">
                <?php foreach ($notifications as $notif): ?>
                <div class="notification-item <?= empty($notif['is_dibaca']) ? 'unread' : '' ?>" 
                     data-id="<?= $notif['id_notifikasi'] ?>"
                     onclick="showNotificationDetail(<?= $notif['id_notifikasi'] ?>)">
                    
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
                        <div class="notification-header">
                            <div class="notification-title"><?= $notif['judul'] ?></div>
                            <div class="notification-time">
                                <i class="far fa-clock me-1"></i><?= $notif['time_ago'] ?>
                            </div>
                        </div>
                        
                        <div class="notification-text"><?= $notif['isi'] ?></div>
                        
                        <div class="notification-meta">
                            <span class="notification-type <?= $notif['tipe'] ?>">
                                <i class="fas fa-tag"></i>
                                <?= ucfirst($notif['tipe']) ?>
                            </span>
                            
                            <?php if(!empty($notif['id_referensi'])): ?>
                            <span class="notification-ref">
                                <i class="fas fa-hashtag"></i>
                                ID: <?= $notif['id_referensi'] ?>
                            </span>
                            <?php endif; ?>
                            
                            <span class="notification-ref">
                                <i class="far fa-calendar-alt"></i>
                                <?= $notif['formatted_date'] ?>
                            </span>
                        </div>
                    </div>
                    
                    <?php if(empty($notif['is_dibaca'])): ?>
                    <span class="notification-dot"></span>
                    <?php endif; ?>
                    
                    <div class="notification-actions">
                        <?php if(empty($notif['is_dibaca'])): ?>
                        <button class="action-btn mark-read" onclick="event.stopPropagation(); markAsRead(<?= $notif['id_notifikasi'] ?>)">
                            <i class="fas fa-check"></i>
                        </button>
                        <?php endif; ?>
                        <button class="action-btn delete" onclick="event.stopPropagation(); deleteNotification(<?= $notif['id_notifikasi'] ?>)">
                            <i class="fas fa-trash"></i>
                        </button>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            
            <!-- Pagination -->
            <?php if ($pager['total_pages'] > 1): ?>
            <div class="pagination-custom">
                <div class="page-item <?= $pager['current_page'] <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= base_url('peminjam/notifications?page=' . ($pager['current_page'] - 1) . '&type=' . $current_type . '&search=' . urlencode($search)) ?>">
                        <i class="fas fa-chevron-left"></i>
                    </a>
                </div>
                
                <?php for($i = 1; $i <= $pager['total_pages']; $i++): ?>
                    <?php if ($i == 1 || $i == $pager['total_pages'] || ($i >= $pager['current_page'] - 2 && $i <= $pager['current_page'] + 2)): ?>
                        <div class="page-item <?= $i == $pager['current_page'] ? 'active' : '' ?>">
                            <a class="page-link" href="<?= base_url('peminjam/notifications?page=' . $i . '&type=' . $current_type . '&search=' . urlencode($search)) ?>">
                                <?= $i ?>
                            </a>
                        </div>
                    <?php elseif ($i == $pager['current_page'] - 3 || $i == $pager['current_page'] + 3): ?>
                        <div class="page-item disabled">
                            <span class="page-link">...</span>
                        </div>
                    <?php endif; ?>
                <?php endfor; ?>
                
                <div class="page-item <?= $pager['current_page'] >= $pager['total_pages'] ? 'disabled' : '' ?>">
                    <a class="page-link" href="<?= base_url('peminjam/notifications?page=' . ($pager['current_page'] + 1) . '&type=' . $current_type . '&search=' . urlencode($search)) ?>">
                        <i class="fas fa-chevron-right"></i>
                    </a>
                </div>
            </div>
            <?php endif; ?>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="dashboard-footer">
            <p class="mb-2">
                <i class="fas fa-bell me-2 text-primary"></i>
                <strong>Sistem Peminjaman Alat</strong> &copy; <?= date('Y') ?>
            </p>
            <p class="mb-0 text-muted">
                <span class="text-primary fw-bold">Total: <?= $stats['total'] ?></span> • 
                <span class="text-success fw-bold">Dibaca: <?= $stats['read'] ?></span> • 
                <span class="text-warning fw-bold">Belum Dibaca: <?= $stats['unread'] ?></span>
            </p>
        </div>
    </div>
    
    <!-- Modal Detail Notifikasi -->
    <div class="modal fade" id="notificationModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-bell me-2 text-primary"></i>
                        Detail Notifikasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="notificationModalBody">
                    <div class="text-center">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                    <button type="button" class="btn-primary-custom" id="modalMarkReadBtn" onclick="markAsReadFromModal()">
                        <i class="fas fa-check me-2"></i>Tandai Dibaca
                    </button>
                </div>
            </div>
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
            
            // Search functionality
            let searchTimeout;
            $('#searchInput').on('input', function() {
                clearTimeout(searchTimeout);
                const searchValue = $(this).val();
                searchTimeout = setTimeout(() => {
                    window.location.href = '<?= base_url("peminjam/notifications") ?>?type=<?= $current_type ?>&search=' + encodeURIComponent(searchValue);
                }, 500);
            });
        });
        
        // Filter notifications
        function filterNotifications(type) {
            const search = $('#searchInput').val();
            window.location.href = '<?= base_url("peminjam/notifications") ?>?type=' + type + '&search=' + encodeURIComponent(search);
        }
        
        // Clear filters
        function clearFilters() {
            window.location.href = '<?= base_url("peminjam/notifications") ?>';
        }
        
        // Mark notification as read
        function markAsRead(id) {
            $.ajax({
                url: '<?= base_url("peminjam/notifications/mark-read/") ?>' + id,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        const notificationItem = $(`.notification-item[data-id="${id}"]`);
                        notificationItem.removeClass('unread');
                        notificationItem.find('.notification-dot').remove();
                        
                        // Update badge count
                        updateNotificationBadge(response.unread_count);
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Notifikasi telah ditandai dibaca',
                            timer: 1500,
                            showConfirmButton: false,
                            background: 'white',
                            color: '#1f2937'
                        });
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
                cancelButtonText: 'Batal',
                background: 'white',
                color: '#1f2937'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url("peminjam/notifications/mark-read") ?>',
                        type: 'POST',
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                $('.notification-item').removeClass('unread');
                                $('.notification-dot').remove();
                                updateNotificationBadge(response.unread_count);
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: 'Semua notifikasi telah ditandai dibaca',
                                    confirmButtonColor: '#4f46e5',
                                    background: 'white',
                                    color: '#1f2937'
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        }
                    });
                }
            });
        }
        
        // Delete notification
        function deleteNotification(id) {
            Swal.fire({
                title: 'Hapus Notifikasi?',
                text: 'Notifikasi yang dihapus tidak dapat dikembalikan',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                background: 'white',
                color: '#1f2937'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url("peminjam/notifications/delete/") ?>' + id,
                        type: 'POST',
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                $(`.notification-item[data-id="${id}"]`).fadeOut(300, function() {
                                    $(this).remove();
                                    
                                    // Update badge count
                                    updateNotificationBadge(response.unread_count);
                                    
                                    // Check if list is empty
                                    if ($('.notification-item').length === 0) {
                                        location.reload();
                                    }
                                });
                                
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message,
                                    timer: 1500,
                                    showConfirmButton: false,
                                    background: 'white',
                                    color: '#1f2937'
                                });
                            }
                        }
                    });
                }
            });
        }
        
        // Delete all notifications
        function deleteAllNotifications() {
            Swal.fire({
                title: 'Hapus Semua Notifikasi?',
                text: 'Semua notifikasi akan dihapus permanen',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus Semua',
                cancelButtonText: 'Batal',
                background: 'white',
                color: '#1f2937'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: '<?= base_url("peminjam/notifications/delete-all") ?>',
                        type: 'POST',
                        dataType: 'json',
                        success: function(response) {
                            if (response.status === 'success') {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: response.message,
                                    confirmButtonColor: '#4f46e5',
                                    background: 'white',
                                    color: '#1f2937'
                                }).then(() => {
                                    location.reload();
                                });
                            }
                        }
                    });
                }
            });
        }
        
        // Show notification detail
        let currentNotificationId = null;
        
        function showNotificationDetail(id) {
            currentNotificationId = id;
            
            $('#notificationModalBody').html(`
                <div class="text-center">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            `);
            
            $('#notificationModal').modal('show');
            
            $.ajax({
                url: '<?= base_url("peminjam/notifications/detail/") ?>' + id,
                type: 'POST',
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        const notif = response.notification;
                        
                        // Determine icon and color
                        let iconClass = 'fa-info-circle';
                        let iconColor = 'var(--primary-color)';
                        let bgClass = 'primary-soft';
                        
                        if (notif.tipe === 'peminjaman') {
                            iconClass = 'fa-clipboard-list';
                            iconColor = 'var(--success-color)';
                            bgClass = 'success-soft';
                        } else if (notif.tipe === 'pengembalian') {
                            iconClass = 'fa-undo-alt';
                            iconColor = 'var(--warning-color)';
                            bgClass = 'warning-soft';
                        } else if (notif.tipe === 'denda') {
                            iconClass = 'fa-exclamation-circle';
                            iconColor = 'var(--danger-color)';
                            bgClass = 'danger-soft';
                        } else if (notif.tipe === 'peringatan') {
                            iconClass = 'fa-exclamation-triangle';
                            iconColor = 'var(--warning-color)';
                            bgClass = 'warning-soft';
                        }
                        
                        $('#notificationModalBody').html(`
                            <div class="text-center mb-4">
                                <div class="d-inline-block p-3 rounded-circle" style="background: var(--${bgClass});">
                                    <i class="fas ${iconClass} fa-3x" style="color: ${iconColor}"></i>
                                </div>
                            </div>
                            
                            <h5 class="text-center mb-3 fw-bold">${notif.judul}</h5>
                            
                            <div class="mb-4 p-3" style="background: var(--gray-100); border-radius: 12px;">
                                <p class="mb-0" style="font-size: 1rem; line-height: 1.6;">${notif.isi}</p>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Tipe</small>
                                    <span class="badge" style="background: var(--${bgClass}); color: ${iconColor};">${notif.tipe}</span>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted d-block">Tanggal</small>
                                    <span class="fw-bold">${notif.formatted_date || notif.created_at}</span>
                                </div>
                            </div>
                            
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted d-block">Status</small>
                                    ${notif.is_dibaca ? 
                                        '<span class="badge" style="background: var(--success-soft); color: var(--success-color);"><i class="fas fa-check-circle me-1"></i>Sudah Dibaca</span>' : 
                                        '<span class="badge" style="background: var(--warning-soft); color: var(--warning-color);"><i class="fas fa-clock me-1"></i>Belum Dibaca</span>'}
                                </div>
                                ${notif.id_referensi ? `
                                <div class="col-6">
                                    <small class="text-muted d-block">ID Referensi</small>
                                    <span class="badge" style="background: var(--info-soft); color: var(--info-color);"><i class="fas fa-hashtag me-1"></i>${notif.id_referensi}</span>
                                </div>
                                ` : ''}
                            </div>
                        `);
                        
                        // Update button visibility
                        if (notif.is_dibaca) {
                            $('#modalMarkReadBtn').hide();
                        } else {
                            $('#modalMarkReadBtn').show();
                        }
                        
                        // Update notification item in list
                        $(`.notification-item[data-id="${id}"]`).removeClass('unread');
                        $(`.notification-item[data-id="${id}"] .notification-dot`).remove();
                        
                        // Update badge count
                        updateNotificationBadge(response.unread_count);
                    } else {
                        $('#notificationModalBody').html(`
                            <div class="text-center text-danger">
                                <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                                <p>Gagal memuat detail notifikasi</p>
                            </div>
                        `);
                    }
                },
                error: function() {
                    $('#notificationModalBody').html(`
                        <div class="text-center text-danger">
                            <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                            <p>Terjadi kesalahan saat memuat data</p>
                        </div>
                    `);
                }
            });
        }
        
        // Mark as read from modal
        function markAsReadFromModal() {
            if (currentNotificationId) {
                markAsRead(currentNotificationId);
                $('#modalMarkReadBtn').hide();
            }
        }
        
        // Update notification badge
        function updateNotificationBadge(count) {
            const sidebarBadge = $('.nav-link.active .notification-badge');
            
            if (count > 0) {
                if (sidebarBadge.length) {
                    sidebarBadge.text(count);
                    sidebarBadge.show();
                } else {
                    $('.nav-link.active').append(`<span class="notification-badge">${count}</span>`);
                }
            } else {
                sidebarBadge.remove();
            }
        }
        
        // Auto refresh unread count
        setInterval(function() {
            $.ajax({
                url: '<?= base_url("peminjam/get-latest-notifications") ?>',
                type: 'POST',
                data: { last_id: 0 },
                dataType: 'json',
                success: function(response) {
                    if (response.status === 'success') {
                        updateNotificationBadge(response.unread_count);
                    }
                }
            });
        }, 30000);
    </script>
</body>
</html>