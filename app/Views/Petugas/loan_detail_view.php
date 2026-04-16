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
            animation: slideInDown 0.5s ease;
        }

        @keyframes slideInDown {
            from {
                transform: translateY(-20px);
                opacity: 0;
            }
            to {
                transform: translateY(0);
                opacity: 1;
            }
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
            background: #0d9488;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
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
            background: #dc2626;
            color: white;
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
            background: #d97706;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-info-custom {
            background: var(--info-color);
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

        .btn-info-custom:hover {
            background: #2563eb;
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
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .content-card:hover {
            box-shadow: var(--shadow-md);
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

        /* Section Badge */
        .section-badge {
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 500;
            background: var(--gray-100);
            color: var(--gray-700);
        }

        .section-badge.bg-warning {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .section-badge.bg-success {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .section-badge.bg-info {
            background: var(--info-soft);
            color: var(--info-color);
        }

        .section-badge.bg-danger {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .section-badge.bg-secondary {
            background: var(--gray-200);
            color: var(--gray-600);
        }

        /* Info Box */
        .info-box {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            border-left: 4px solid var(--primary-color);
        }

        .info-box-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-box-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 8px 0;
            border-bottom: 1px solid var(--gray-200);
        }

        .info-box-item:last-child {
            border-bottom: none;
        }

        .info-box-label {
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        .info-box-value {
            font-weight: 500;
            color: var(--gray-800);
        }

        /* Summary Cards */
        .summary-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: var(--white);
            border-radius: 12px;
            padding: 16px;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .summary-card:hover {
            border-color: var(--primary-light);
            box-shadow: var(--shadow-sm);
        }

        .summary-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
            font-size: 1.2rem;
        }

        .summary-icon.info {
            background: var(--info-soft);
            color: var(--info-color);
        }

        .summary-icon.success {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .summary-icon.warning {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .summary-icon.danger {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .summary-label {
            color: var(--gray-600);
            font-size: 0.85rem;
            margin-bottom: 4px;
        }

        .summary-value {
            font-size: 1.3rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        /* Items Table */
        .table-responsive {
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--gray-200);
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
        }

        .items-table thead {
            background: var(--gray-100);
        }

        .items-table th {
            padding: 12px 16px;
            font-weight: 600;
            color: var(--gray-800);
            border-bottom: 2px solid var(--gray-200);
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .items-table td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
            font-size: 0.9rem;
        }

        .items-table tbody tr:hover {
            background: var(--gray-50);
        }

        .items-table tbody tr:last-child td {
            border-bottom: none;
        }

        .items-table tfoot {
            background: var(--gray-100);
        }

        .items-table tfoot td {
            padding: 12px 16px;
            font-weight: 600;
        }

        /* Badge Condition */
        .badge-condition {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            display: inline-block;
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
            color: var(--gray-600);
        }

        /* Overdue Warning */
        .overdue-warning {
            background: var(--danger-soft);
            border-radius: 16px;
            padding: 20px;
            margin-bottom: 24px;
            border-left: 4px solid var(--danger-color);
            display: flex;
            align-items: center;
            gap: 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); }
            70% { box-shadow: 0 0 0 10px rgba(239, 68, 68, 0); }
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
        }

        .overdue-icon {
            width: 50px;
            height: 50px;
            background: var(--danger-color);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            flex-shrink: 0;
        }

        .overdue-content h4 {
            color: var(--danger-color);
            margin-bottom: 5px;
            font-weight: 600;
            font-size: 1.1rem;
        }

        .overdue-content p {
            color: var(--gray-700);
            margin-bottom: 0;
            font-size: 0.9rem;
        }

        /* Notes Section */
        .notes-section {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 16px;
            margin-top: 20px;
            border-left: 4px solid var(--primary-color);
        }

        .notes-label {
            font-weight: 600;
            color: var(--primary-color);
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.95rem;
        }

        .notes-content {
            color: var(--gray-700);
            margin-bottom: 0;
            font-size: 0.95rem;
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline::before {
            content: '';
            position: absolute;
            left: 10px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--gray-200);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 24px;
        }

        .timeline-item:last-child {
            margin-bottom: 0;
        }

        .timeline-item::before {
            content: '';
            position: absolute;
            left: -25px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary-color);
            border: 2px solid var(--white);
            box-shadow: 0 0 0 2px var(--primary-color);
            z-index: 1;
        }

        .timeline-date {
            font-size: 0.8rem;
            color: var(--gray-600);
            margin-bottom: 4px;
            font-weight: 500;
        }

        .timeline-content {
            background: var(--gray-50);
            padding: 16px;
            border-radius: 10px;
            border-left: 3px solid var(--primary-color);
        }

        .timeline-content strong {
            color: var(--gray-800);
            display: block;
            margin-bottom: 4px;
            font-size: 0.95rem;
        }

        .timeline-content p {
            margin-bottom: 0;
            color: var(--gray-600);
            font-size: 0.9rem;
        }

        /* Action Buttons Container */
        .action-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Alert Messages */
        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 24px;
            border-left: 3px solid;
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

        /* Badge */
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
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
            to { transform: rotate(360deg); }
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
        @media (max-width: 1200px) {
            .summary-grid {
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
            
            .action-buttons {
                justify-content: flex-start;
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
            
            .summary-grid {
                grid-template-columns: 1fr;
            }
            
            .quick-actions {
                width: 100%;
            }
            
            .btn-primary-custom,
            .btn-success-custom,
            .btn-danger-custom,
            .btn-warning-custom,
            .btn-info-custom {
                width: 100%;
                justify-content: center;
            }
            
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                padding: 16px;
            }
            
            .card-body {
                padding: 16px;
            }
            
            .overdue-warning {
                flex-direction: column;
                text-align: center;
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
            
            .items-table {
                font-size: 0.85rem;
            }
            
            .items-table th,
            .items-table td {
                padding: 8px;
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
        <div class="top-bar fade-in">
            <div class="page-title">
                <h1>
                    <i class="fas fa-info-circle me-2" style="color: var(--primary-color);"></i>
                    Detail Peminjaman
                </h1>
                <p>Informasi lengkap peminjaman alat #<?= str_pad($loan->id_peminjaman ?? 0, 4, '0', STR_PAD_LEFT) ?></p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('petugas/loans') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
        </div>
        
        <!-- Alert Messages -->
        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert" data-aos="fade-up">
                <div class="d-flex">
                    <i class="fas fa-check-circle me-3 mt-1"></i>
                    <div>
                        <strong>Berhasil!</strong><br>
                        <?= session()->getFlashdata('success') ?>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger alert-custom alert-dismissible fade show" role="alert" data-aos="fade-up">
                <div class="d-flex">
                    <i class="fas fa-exclamation-circle me-3 mt-1"></i>
                    <div>
                        <strong>Perhatian!</strong><br>
                        <?= session()->getFlashdata('error') ?>
                    </div>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        
        <?php if ($loan): ?>
            <!-- Overdue Warning -->
            <?php 
            $is_overdue = false;
            $daysLate = 0;
            $fine = 0;
            
            if ($loan->status == 'dipinjam' && $loan->tanggal_kembali) {
                $return_date = new DateTime($loan->tanggal_kembali);
                $today = new DateTime();
                if ($today > $return_date) {
                    $is_overdue = true;
                    $diff = $today->diff($return_date);
                    $daysLate = $diff->days;
                    $fine = $daysLate * 5000;
                }
            }
            ?>
            
            <?php if ($is_overdue): ?>
            <div class="overdue-warning" data-aos="fade-up">
                <div class="overdue-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="overdue-content">
                    <h4>Peminjaman Terlambat!</h4>
                    <p>Tanggal pengembalian telah lewat <?= $daysLate ?> hari. Harap segera hubungi peminjam untuk proses pengembalian.</p>
                </div>
            </div>
            <?php endif; ?>
            
            <!-- Informasi Peminjaman -->
            <div class="content-card" data-aos="fade-up">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i>
                        Informasi Peminjaman
                    </h3>
                    <span class="section-badge <?php 
                        switch($loan->status) {
                            case 'menunggu': echo 'bg-warning'; break;
                            case 'disetujui': echo 'bg-info'; break;
                            case 'dipinjam': echo 'bg-success'; break;
                            case 'selesai': echo 'bg-secondary'; break;
                            case 'ditolak': echo 'bg-danger'; break;
                            default: echo 'bg-primary';
                        }
                    ?>">
                        <i class="fas <?php 
                            switch($loan->status) {
                                case 'menunggu': echo 'fa-clock'; break;
                                case 'disetujui': echo 'fa-check-circle'; break;
                                case 'dipinjam': echo 'fa-hand-holding'; break;
                                case 'selesai': echo 'fa-check-double'; break;
                                case 'ditolak': echo 'fa-times-circle'; break;
                                default: echo 'fa-circle';
                            }
                        ?> me-1"></i>
                        <?= ucfirst($loan->status) ?>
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
                                        <i class="fas fa-user me-1" style="color: var(--info-color);"></i>
                                        <?= htmlspecialchars($loan->nama_peminjam ?? '-') ?>
                                    </span>
                                </div>
                                <div class="info-box-item">
                                    <span class="info-box-label">NISN/NIP</span>
                                    <span class="info-box-value"><?= htmlspecialchars($loan->nisn ?? '-') ?></span>
                                </div>
                                <div class="info-box-item">
                                    <span class="info-box-label">Username</span>
                                    <span class="info-box-value"><?= htmlspecialchars($loan->username ?? '-') ?></span>
                                </div>
                                <div class="info-box-item">
                                    <span class="info-box-label">Kelas</span>
                                    <span class="info-box-value"><?= htmlspecialchars($loan->kelas ?? '-') ?></span>
                                </div>
                                <div class="info-box-item">
                                    <span class="info-box-label">alamat</span>
                                    <span class="info-box-value"><?= htmlspecialchars($loan->alamat ?? '-') ?></span>
                                </div>
                            </div>
                            <div class="col-md-6">
                            <div class="info-box-item">
                                    <span class="info-box-label">Nomor Handpone</span>
                                    <span class="info-box-value"><?= htmlspecialchars($loan->no_hp ?? '-') ?></span>
                                </div>
                                <div class="info-box-item">
                                    <span class="info-box-label">Tanggal Pinjam</span>
                                    <span class="info-box-value">
                                        <i class="fas fa-calendar-alt me-1" style="color: var(--success-color);"></i>
                                        <?= isset($loan->tanggal_pinjam) ? date('d/m/Y', strtotime($loan->tanggal_pinjam)) : '-' ?>
                                    </span>
                                </div>
                                <div class="info-box-item">
                                    <span class="info-box-label">Jatuh Tempo</span>
                                    <span class="info-box-value">
                                        <i class="fas fa-clock me-1" style="color: var(--warning-color);"></i>
                                        <?= isset($loan->tanggal_kembali) ? date('d/m/Y', strtotime($loan->tanggal_kembali)) : '-' ?>
                                        <?php if ($is_overdue): ?>
                                            <span class="badge" style="background: var(--danger-soft); color: var(--danger-color); margin-left: 5px;">Terlambat</span>
                                        <?php endif; ?>
                                    </span>
                                </div>
                                <div class="info-box-item">
                                    <span class="info-box-label">Total Item</span>
                                    <span class="info-box-value">
                                        <span class="badge" style="background: var(--primary-soft); color: var(--primary-color);"><?= $loan->total_items ?? 0 ?> Item</span>
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Summary Cards -->
                    <div class="summary-grid mb-4">
                        <div class="summary-card">
                            <div class="summary-icon info">
                                <i class="fas fa-calendar-alt"></i>
                            </div>
                            <div class="summary-label">Durasi Peminjaman</div>
                            <div class="summary-value">
                                <?php 
                                if ($loan->tanggal_pinjam && $loan->tanggal_kembali) {
                                    $start = new DateTime($loan->tanggal_pinjam);
                                    $end = new DateTime($loan->tanggal_kembali);
                                    $interval = $start->diff($end);
                                    echo $interval->days . ' Hari';
                                } else {
                                    echo '-';
                                }
                                ?>
                            </div>
                        </div>
                        
                        <div class="summary-card">
                            <div class="summary-icon success">
                                <i class="fas fa-boxes"></i>
                            </div>
                            <div class="summary-label">Total Item</div>
                            <div class="summary-value"><?= $loan->total_items ?? 0 ?></div>
                        </div>
                        
                        <?php if ($is_overdue): ?>
                        <div class="summary-card">
                            <div class="summary-icon danger">
                                <i class="fas fa-exclamation-triangle"></i>
                            </div>
                            <div class="summary-label">Keterlambatan</div>
                            <div class="summary-value"><?= $daysLate ?> Hari</div>
                        </div>
                        
                        <div class="summary-card">
                            <div class="summary-icon warning">
                                <i class="fas fa-money-bill-wave"></i>
                            </div>
                            <div class="summary-label">Denda (Rp 5.000/hari)</div>
                            <div class="summary-value">Rp <?= number_format($fine, 0, ',', '.') ?></div>
                        </div>
                        <?php else: ?>
                        <div class="summary-card">
                            <div class="summary-icon warning">
                                <i class="fas fa-check-circle"></i>
                            </div>
                            <div class="summary-label">Status</div>
                            <div class="summary-value">Tepat Waktu</div>
                        </div>
                        
                        <div class="summary-card">
                            <div class="summary-icon info">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="summary-label">Sisa Waktu</div>
                            <div class="summary-value">
                                <?php 
                                if ($loan->tanggal_kembali) {
                                    $return_date = new DateTime($loan->tanggal_kembali);
                                    $today = new DateTime();
                                    if ($return_date > $today) {
                                        $diff = $today->diff($return_date);
                                        echo $diff->days . ' Hari';
                                    } else {
                                        echo 'Hari ini';
                                    }
                                } else {
                                    echo '-';
                                }
                                ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                    
                    <?php if (!empty($loan->keterangan)): ?>
                    <div class="notes-section">
                        <div class="notes-label">
                            <i class="fas fa-sticky-note"></i>
                            Catatan Peminjaman
                        </div>
                        <p class="notes-content"><?= nl2br(htmlspecialchars($loan->keterangan)) ?></p>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
            
            <!-- Daftar Alat yang Dipinjam -->
            <div class="content-card" data-aos="fade-up">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-boxes"></i>
                        Daftar Alat yang Dipinjam
                    </h3>
                    <span class="section-badge bg-primary text-white">
                        <i class="fas fa-cube me-1"></i> <?= count($loan->details ?? []) ?> Jenis Alat
                    </span>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th width="5%">No</th>
                                    <th width="25%">Nama Alat</th>
                                    <th width="15%">Kategori</th>
                                    <th width="15%">Kondisi</th>
                                    <th width="10%">Jumlah</th>
                                    <th width="15%">Stok Tersedia</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($loan->details)): ?>
                                    <?php $no = 1; ?>
                                    <?php $total_items = 0; ?>
                                    <?php foreach ($loan->details as $detail): ?>
                                    <?php $total_items += $detail->jumlah ?? 0; ?>
                                    <tr>
                                        <td><strong><?= $no++ ?></strong></td>
                                        <td>
                                            <strong><?= htmlspecialchars($detail->nama_alat ?? '-') ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge" style="background: var(--info-soft); color: var(--info-color);"><?= htmlspecialchars($detail->nama_kategori ?? '-') ?></span>
                                        </td>
                                        <td>
                                            <?php
                                            $kondisi_class = 'baik';
                                            $kondisi_text = 'Baik';
                                            
                                            switch($detail->kondisi ?? 'baik') {
                                                case 'baik':
                                                    $kondisi_class = 'baik';
                                                    $kondisi_text = 'Baik';
                                                    break;
                                                case 'rusak_ringan':
                                                    $kondisi_class = 'rusak_ringan';
                                                    $kondisi_text = 'Rusak Ringan';
                                                    break;
                                                case 'rusak_berat':
                                                    $kondisi_class = 'rusak_berat';
                                                    $kondisi_text = 'Rusak Berat';
                                                    break;
                                                case 'hilang':
                                                    $kondisi_class = 'hilang';
                                                    $kondisi_text = 'Hilang';
                                                    break;
                                            }
                                            ?>
                                            <span class="badge-condition <?= $kondisi_class ?>">
                                                <?= $kondisi_text ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="badge" style="background: var(--primary-soft); color: var(--primary-color);"><?= $detail->jumlah ?? 0 ?></span>
                                        </td>
                                        <td><?= $detail->stok ?? 0 ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="fas fa-exclamation-circle me-2"></i>
                                            Tidak ada data alat
                                        </td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                            <?php if (!empty($loan->details)): ?>
                            <tfoot>
                                <tr>
                                    <td colspan="4" class="text-end"><strong>Total Item:</strong></td>
                                    <td><strong><?= $total_items ?? 0 ?></strong></td>
                                    <td></td>
                                </tr>
                            </tfoot>
                            <?php endif; ?>
                        </table>
                    </div>
                </div>
            </div>
            
            <!-- Timeline Riwayat Status -->
            <div class="content-card" data-aos="fade-up">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-history"></i>
                        Riwayat Status
                    </h3>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <?php if ($loan->created_at): ?>
                        <div class="timeline-item">
                            <div class="timeline-date">
                                <i class="far fa-calendar-alt me-1"></i>
                                <?= date('d F Y H:i', strtotime($loan->created_at)) ?>
                            </div>
                            <div class="timeline-content">
                                <strong>Peminjaman Diajukan</strong>
                                <p class="mb-0">Peminjam mengajukan permohonan peminjaman alat</p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($loan->tanggal_pinjam): ?>
                        <div class="timeline-item">
                            <div class="timeline-date">
                                <i class="far fa-calendar-alt me-1"></i>
                                <?= date('d F Y H:i', strtotime($loan->tanggal_pinjam)) ?>
                            </div>
                            <div class="timeline-content">
                                <strong>Peminjaman Diproses</strong>
                                <p class="mb-0">Alat telah diserahkan kepada peminjam</p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($loan->tanggal_kembali && $loan->status == 'selesai'): ?>
                        <div class="timeline-item">
                            <div class="timeline-date">
                                <i class="far fa-calendar-alt me-1"></i>
                                <?= date('d F Y H:i', strtotime($loan->tanggal_kembali)) ?>
                            </div>
                            <div class="timeline-content">
                                <strong>Peminjaman Selesai</strong>
                                <p class="mb-0">Alat telah dikembalikan dan proses peminjaman selesai</p>
                            </div>
                        </div>
                        <?php endif; ?>
                        
                        <?php if ($loan->status == 'ditolak'): ?>
                        <div class="timeline-item">
                            <div class="timeline-date">
                                <i class="far fa-calendar-alt me-1"></i>
                                <?= date('d F Y H:i', strtotime($loan->updated_at ?? $loan->created_at)) ?>
                            </div>
                            <div class="timeline-content">
                                <strong>Peminjaman Ditolak</strong>
                                <p class="mb-0">Permohonan peminjaman tidak disetujui</p>
                                <?php if (!empty($loan->keterangan)): ?>
                                <p class="mt-2 mb-0 small text-muted">Alasan: <?= htmlspecialchars($loan->keterangan) ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Informasi Penting -->
            <div class="content-card" data-aos="fade-up">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i>
                        Informasi Penting
                    </h3>
                </div>
                <div class="card-body">
                    <div class="summary-grid">
                        <div class="summary-card">
                            <div class="d-flex align-items-center gap-3">
                                <div class="summary-icon success" style="margin-bottom: 0;">
                                    <i class="fas fa-check-circle"></i>
                                </div>
                                <div>
                                    <div class="summary-label">Status Peminjaman</div>
                                    <div class="summary-value small">Pantau status peminjaman secara berkala</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="summary-card">
                            <div class="d-flex align-items-center gap-3">
                                <div class="summary-icon warning" style="margin-bottom: 0;">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div>
                                    <div class="summary-label">Batas Waktu</div>
                                    <div class="summary-value small">Perhatikan tanggal jatuh tempo pengembalian</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="summary-card">
                            <div class="d-flex align-items-center gap-3">
                                <div class="summary-icon info" style="margin-bottom: 0;">
                                    <i class="fas fa-undo-alt"></i>
                                </div>
                                <div>
                                    <div class="summary-label">Proses Pengembalian</div>
                                    <div class="summary-value small">Lakukan pengecekan kondisi alat saat pengembalian</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="summary-card">
                            <div class="d-flex align-items-center gap-3">
                                <div class="summary-icon danger" style="margin-bottom: 0;">
                                    <i class="fas fa-exclamation-triangle"></i>
                                </div>
                                <div>
                                    <div class="summary-label">Keterlambatan</div>
                                    <div class="summary-value small">Denda 3% dari harga alat/hari untuk keterlambatan</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Action Buttons -->
            <div class="content-card" data-aos="fade-up">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-cogs"></i>
                        Aksi
                    </h3>
                </div>
                <div class="card-body">
                    <div class="action-buttons">
                        <a href="<?= base_url('petugas/loans') ?>" class="btn-outline-secondary">
                            <i class="fas fa-arrow-left me-2"></i> Kembali
                        </a>
                        <?php if (isset($loan->status)): ?>
                                            <?php if ($loan->status == 'menunggu'): ?>
                                                <a href="<?= base_url('petugas/loans/approve/' . $loan->id_peminjaman) ?>" class="btn-success-custom" title="Setujui" onclick="return confirm('Setujui peminjaman ini?')">
                                                <i class="fas fa-check me-2"></i> Setujui
                                                </a>
                                                <a href="<?= base_url('petugas/loans/reject/' . $loan->id_peminjaman) ?>" class="btn-danger-custom" title="Tolak" onclick="return confirm('Tolak peminjaman ini?')">
                                                <i class="fas fa-times me-2"></i> Tolak
                                                </a>
                                            <?php elseif ($loan->status == 'disetujui'): ?>
                                                <a href="<?= base_url('petugas/loans/process/' . $loan->id_peminjaman) ?>" class="btn-info-custom" title="Proses Pinjam" onclick="return confirm('Proses peminjaman alat ini?')">
                                                <i class="fas fa-hand-holding me-2"></i> Proses Pinjam
                                                </a>
                                                <a href="<?= base_url('petugas/loans/reject/' . $loan->id_peminjaman) ?>" class="btn-danger-custom" title="Batalkan" onclick="return confirm('Batalkan peminjaman ini?')">
                                                <i class="fas fa-ban me-2"></i> Tolak
                                                </a>
                                            <?php elseif ($loan->status == 'selesai'): ?>
                                                <a href="<?= base_url('petugas/returns/print/' . $loan->id_peminjaman) ?>" class="btn-info-custom" title="Cetak" target="_blank">
                                                <i class="fas fa-print me-2"></i> Cetak Bukti
                                                </a>
                                            <?php endif; ?>
                                        <?php endif; ?>                        
                    </div>
                </div>
            </div>
            
        <?php else: ?>
            <!-- Loan Not Found -->
            <div class="content-card" data-aos="fade-up">
                <div class="card-body text-center py-5">
                    <i class="fas fa-exclamation-triangle fa-4x text-warning mb-4"></i>
                    <h3 class="mb-3">Peminjaman Tidak Ditemukan</h3>
                    <p class="text-muted mb-4">Data peminjaman yang Anda cari tidak ditemukan atau telah dihapus.</p>
                    <a href="<?= base_url('petugas/loans') ?>" class="btn-success-custom">
                        <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                    </a>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Detail Peminjaman #<?= str_pad($loan->id_peminjaman ?? 0, 4, '0', STR_PAD_LEFT) ?></small>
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
            
            // Check saved preference for desktop
            const sidebarCollapsed = localStorage.getItem('sidebarCollapsed') === 'true';
            
            // Responsive behavior function
            function handleResponsive() {
                if (window.innerWidth < 992) {
                    // Mobile mode
                    mobileMenuToggle.show();
                    toggleBtn.hide();
                    
                    // Reset sidebar for mobile
                    sidebar.removeClass('collapsed');
                    sidebar.removeClass('show');
                    mainContent.removeClass('expanded');
                    sidebarOverlay.removeClass('show');
                    mobileMenuToggle.find('i').removeClass('fa-times').addClass('fa-bars');
                    $('body').css('overflow', 'auto');
                    
                } else {
                    // Desktop mode
                    mobileMenuToggle.hide();
                    sidebarOverlay.removeClass('show');
                    $('body').css('overflow', 'auto');
                    toggleBtn.show();
                    
                    // Restore saved preference for desktop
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
            
            // Initial call
            handleResponsive();
            
            // Toggle sidebar for desktop
            toggleBtn.click(function() {
                if (window.innerWidth >= 992) {
                    sidebar.toggleClass('collapsed');
                    mainContent.toggleClass('expanded');
                    
                    // Save preference
                    localStorage.setItem('sidebarCollapsed', sidebar.hasClass('collapsed'));
                    
                    // Change icon
                    const icon = toggleBtn.find('i');
                    if (sidebar.hasClass('collapsed')) {
                        icon.removeClass('fa-chevron-left').addClass('fa-chevron-right');
                    } else {
                        icon.removeClass('fa-chevron-right').addClass('fa-chevron-left');
                    }
                }
            });
            
            // Toggle sidebar for mobile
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
            
            // Auto-dismiss alerts after 5 seconds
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
            
            // Prevent body scroll when sidebar is open on mobile
            $(document).on('touchmove', function(e) {
                if (window.innerWidth < 992 && sidebar.hasClass('show')) {
                    e.preventDefault();
                }
            });
        });

        // Show loading overlay
        function showLoading() {
            $('#loadingOverlay').fadeIn();
        }

        // Hide loading overlay
        function hideLoading() {
            $('#loadingOverlay').fadeOut();
        }

        // Confirmation function
        function confirmAction(action) {
            let title, text, icon, confirmButtonText;
            
            switch(action) {
                case 'approve':
                    title = 'Setujui Peminjaman';
                    text = 'Apakah Anda yakin ingin menyetujui peminjaman ini?';
                    icon = 'question';
                    confirmButtonText = 'Ya, Setujui';
                    break;
                case 'reject':
                    title = 'Tolak Peminjaman';
                    text = 'Apakah Anda yakin ingin menolak peminjaman ini?';
                    icon = 'warning';
                    confirmButtonText = 'Ya, Tolak';
                    break;
                case 'process':
                    title = 'Proses Peminjaman';
                    text = 'Apakah Anda yakin ingin memproses peminjaman ini? Alat akan diserahkan kepada peminjam.';
                    icon = 'question';
                    confirmButtonText = 'Ya, Proses';
                    break;
                case 'cancel':
                    title = 'Batalkan Peminjaman';
                    text = 'Apakah Anda yakin ingin membatalkan peminjaman ini?';
                    icon = 'warning';
                    confirmButtonText = 'Ya, Batalkan';
                    break;
                default:
                    return confirm('Apakah Anda yakin?');
            }
            
            Swal.fire({
                title: title,
                text: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: '#10b981',
                cancelButtonColor: '#6b7280',
                confirmButtonText: confirmButtonText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    showLoading();
                    window.location.href = event.currentTarget.href;
                }
            });
            
            return false;
        }

        // Handle page unload
        window.addEventListener('beforeunload', function() {
            $('#loadingOverlay').fadeOut();
        });
    </script>
</body>
</html>