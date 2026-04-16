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
    
    <!-- Select2 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    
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

        .btn-outline-danger {
            border: 1px solid var(--danger-color);
            background: transparent;
            color: var(--danger-color);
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

        .btn-outline-danger:hover {
            background: var(--danger-color);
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

        /* Loan Info Card */
        .loan-info-card {
            background: linear-gradient(135deg, var(--primary-soft) 0%, var(--white) 100%);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 24px;
            border: 1px solid var(--gray-200);
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .loan-info-icon {
            width: 60px;
            height: 60px;
            background: var(--white);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--primary-color);
            box-shadow: var(--shadow-sm);
        }

        .loan-info-content h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .loan-info-content p {
            color: var(--gray-600);
            font-size: 0.9rem;
            margin-bottom: 0;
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

        .form-label .required {
            color: var(--danger-color);
            font-size: 1.1rem;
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
            border: none;
            padding: 12px 16px;
            font-size: 0.95rem;
            transition: var(--transition);
            height: 46px;
            background-color: var(--white);
        }

        .form-control:focus, .form-select:focus {
            box-shadow: none;
            outline: none;
        }

        textarea.form-control {
            height: auto;
            min-height: 100px;
            resize: vertical;
        }

        /* Select2 Customization */
        .select2-container--bootstrap-5 {
            width: 100% !important;
        }

        .select2-container--bootstrap-5 .select2-selection {
            border: 1px solid var(--gray-200) !important;
            border-radius: 10px !important;
            min-height: 46px !important;
            padding: 8px 12px !important;
            background-color: var(--white) !important;
        }

        .select2-container--bootstrap-5.select2-container--focus .select2-selection {
            border-color: var(--primary-color) !important;
            box-shadow: 0 0 0 3px var(--primary-soft) !important;
        }

        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
            color: var(--gray-700) !important;
            line-height: 1.5 !important;
            padding-left: 0 !important;
        }

        .select2-container--bootstrap-5 .select2-selection__arrow {
            height: 44px !important;
            right: 12px !important;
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

        /* Form Section */
        .form-section {
            margin-bottom: 32px;
            padding-bottom: 24px;
            border-bottom: 1px solid var(--gray-200);
        }

        .form-section:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .form-section-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-section-title i {
            color: var(--primary-color);
            font-size: 1rem;
            width: 32px;
            height: 32px;
            background: var(--primary-soft);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Selected Alat Container */
        .selected-alat-container {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 16px;
            border: 1px solid var(--gray-200);
            max-height: 400px;
            overflow-y: auto;
        }

        .selected-alat-container::-webkit-scrollbar {
            width: 6px;
        }

        .selected-alat-container::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 4px;
        }

        .selected-alat-container::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 4px;
        }

        .selected-alat-item {
            background: var(--white);
            border-radius: 10px;
            padding: 16px;
            margin-bottom: 12px;
            border: 1px solid var(--gray-200);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            transition: var(--transition);
        }

        .selected-alat-item:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-sm);
        }

        .selected-alat-item:last-child {
            margin-bottom: 0;
        }

        .selected-alat-info h6 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 4px;
        }

        .selected-alat-info p {
            font-size: 0.85rem;
            color: var(--gray-600);
            margin-bottom: 0;
        }

        .selected-alat-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        /* Quantity Controls */
        .alat-quantity {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .quantity-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-700);
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
        }

        .quantity-btn:hover {
            background: var(--primary-soft);
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .quantity-input {
            width: 70px;
            text-align: center;
            height: 36px;
            font-size: 0.9rem;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 0 8px;
        }

        /* Filter Section */
        .filter-section {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--gray-200);
        }

        /* Alat List Grid */
        .alat-list-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            max-height: 500px;
            overflow-y: auto;
            padding: 8px;
        }

        .alat-list-grid::-webkit-scrollbar {
            width: 6px;
        }

        .alat-list-grid::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 4px;
        }

        .alat-list-grid::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 4px;
        }

        /* Tool Cards */
        .alat-card {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            padding: 16px;
            transition: var(--transition);
            height: 100%;
        }

        .alat-card:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .alat-card.selected {
            border-color: var(--success-color);
            background: var(--success-soft);
        }

        .alat-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .alat-info h5 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 6px;
        }

        .alat-info p {
            font-size: 0.85rem;
            color: var(--gray-600);
            margin-bottom: 2px;
        }

        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge.bg-success {
            background: var(--success-soft) !important;
            color: var(--success-color);
        }

        .alat-actions {
            margin-top: 16px;
        }

        .btn-sm {
            padding: 8px 16px;
            font-size: 0.85rem;
            border-radius: 8px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray-600);
        }

        .empty-state i {
            font-size: 3rem;
            margin-bottom: 16px;
            color: var(--gray-300);
        }

        .empty-state h5 {
            font-size: 1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 8px;
        }

        .empty-state p {
            font-size: 0.9rem;
            color: var(--gray-600);
            margin-bottom: 20px;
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

        /* Responsive */
        @media (max-width: 1200px) {
            .alat-list-grid {
                grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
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
            
            .filter-section {
                padding: 16px;
            }
            
            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .form-actions .btn {
                width: 100%;
            }
            
            .selected-alat-item {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .selected-alat-actions {
                width: 100%;
                justify-content: space-between;
            }
            
            .alat-list-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .loan-info-card {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .loan-info-content h4 {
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
                <h1>Edit Peminjaman</h1>
                <p>Ubah data peminjaman #<?= $loan['id_peminjaman'] ?> untuk <?= $loan['nama_peminjam'] ?></p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('admin/loans') ?>" class="btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
        
        <!-- Alert Messages -->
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

        <?php if (isset($validation) && $validation->getErrors()): ?>
            <div class="alert alert-warning alert-custom alert-dismissible fade show" role="alert">
                <div class="d-flex align-items-start">
                    <i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.2rem;"></i>
                    <div class="flex-grow-1">
                        <h5 class="alert-heading mb-1">Validasi Gagal!</h5>
                        <p class="mb-0">Terdapat kesalahan dalam pengisian form. Silakan periksa kembali data yang Anda masukkan.</p>
                        <ul class="mb-0 ps-3 mt-2">
                            <?php if ($validation->hasError('id_user')): ?>
                                <li><small><?= $validation->getError('id_user') ?></small></li>
                            <?php endif; ?>
                            <?php if ($validation->hasError('alat_data')): ?>
                                <li><small><?= $validation->getError('alat_data') ?></small></li>
                            <?php endif; ?>
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Form Card -->
        <div class="content-card">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit"></i>
                    Formulir Edit Peminjaman
                </h3>
                <span class="status-badge badge-<?= $loan['status'] ?>">
                    <i class="fas fa-circle"></i>
                    Status: <?= ucfirst($loan['status']) ?>
                </span>
            </div>
            <div class="card-body">
                <!-- Loan Info Card -->
                <div class="loan-info-card">
                    <div class="loan-info-icon">
                        <i class="fas fa-hand-holding"></i>
                    </div>
                    <div class="loan-info-content">
                        <h4>
                            Peminjaman #<?= $loan['id_peminjaman'] ?>
                            <span class="status-badge badge-<?= $loan['status'] ?>">
                                <?= ucfirst($loan['status']) ?>
                            </span>
                        </h4>
                        <p>Dibuat: <?= date('d/m/Y H:i', strtotime($loan['created_at'])) ?> | Peminjam: <?= $loan['nama_peminjam'] ?></p>
                    </div>
                </div>
                
                <form action="<?= base_url('admin/loans/update/' . $loan['id_peminjaman']) ?>" method="POST" id="editLoanForm">
                    <?= csrf_field() ?>
                    
                    <!-- Informasi Peminjaman Section -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-user-circle"></i>
                            <span>Informasi Peminjaman</span>
                        </div>
                        
                        <div class="row g-4">
                            <!-- Peminjam -->
                            <div class="col-md-6 form-group">
                                <label for="id_user" class="form-label">
                                    <span>Nama Peminjam</span>
                                    <span class="required">*</span>
                                </label>
                                <div class="<?= (isset($validation) && $validation->hasError('id_user')) ? 'is-invalid' : '' ?>">
                                    <select class="form-select select2" id="id_user" name="id_user" required>
                                        <option value="">Pilih Peminjam...</option>
                                        <?php foreach ($users as $userItem): ?>
                                            <?php if ($userItem['nama_role'] == 'peminjam'): ?>
                                                <option value="<?= $userItem['id_user'] ?>" <?= ($userItem['id_user'] == $loan['id_user']) ? 'selected' : '' ?>>
                                                    <?= htmlspecialchars($userItem['nama']) ?> (<?= htmlspecialchars($userItem['username']) ?>)
                                                </option>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </select>
                                    <?php if (isset($validation) && $validation->hasError('id_user')): ?>
                                        <div class="invalid-feedback">
                                            <i class="fas fa-exclamation-circle me-1"></i>
                                            <?= $validation->getError('id_user') ?>
                                        </div>
                                    <?php endif; ?>
                                    <span class="form-text">
                                        <i class="fas fa-info-circle me-1"></i>
                                        Pilih nama peminjam dari daftar
                                    </span>
                                </div>
                            </div>

                            <!-- Status Peminjaman -->
                            <div class="col-md-6 form-group">
                                <label for="status" class="form-label">
                                    <span>Status</span>
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-circle"></i>
                                    </span>
                                    <select class="form-select" name="status" required>
                                        <option value="menunggu" <?= ($loan['status'] == 'menunggu') ? 'selected' : '' ?>>Menunggu</option>
                                        <option value="disetujui" <?= ($loan['status'] == 'disetujui') ? 'selected' : '' ?>>Disetujui</option>
                                        <option value="dipinjam" <?= ($loan['status'] == 'dipinjam') ? 'selected' : '' ?>>Dipinjam</option>
                                        <option value="selesai" <?= ($loan['status'] == 'selesai') ? 'selected' : '' ?>>Selesai</option>
                                    </select>
                                </div>
                                <span class="form-text">Ubah status peminjaman</span>
                            </div>
                            
                            <!-- Tanggal Pinjam -->
                            <div class="col-md-6 form-group">
                                <label for="tanggal_pinjam" class="form-label">
                                    <span>Tanggal Pinjam</span>
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                    <input type="date" class="form-control" name="tanggal_pinjam" 
                                           value="<?= date('Y-m-d', strtotime($loan['tanggal_pinjam'])) ?>" required>
                                </div>
                                <span class="form-text">Tanggal mulai peminjaman</span>
                            </div>
                            
                            <!-- Tanggal Kembali -->
                            <div class="col-md-6 form-group">
                                <label for="tanggal_kembali" class="form-label">
                                    <span>Tanggal Kembali</span>
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar-check"></i>
                                    </span>
                                    <input type="date" class="form-control" name="tanggal_kembali" 
                                           value="<?= date('Y-m-d', strtotime($loan['tanggal_kembali'])) ?>" required>
                                </div>
                                <span class="form-text">Tanggal pengembalian alat</span>
                            </div>
                            
                            <!-- Keterangan -->
                            <div class="col-12 form-group">
                                <label for="keterangan" class="form-label">
                                    <span>Keterangan (Opsional)</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-sticky-note"></i>
                                    </span>
                                    <textarea class="form-control" name="keterangan" rows="3" 
                                              placeholder="Tambahkan catatan atau keterangan jika diperlukan"><?= $loan['keterangan'] ?? '' ?></textarea>
                                </div>
                                <span class="form-text">Tambahkan catatan jika diperlukan</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Alat yang Dipinjam Section -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-tools"></i>
                            <span>Alat yang Dipinjam</span>
                            <span class="cart-badge" id="alat-count"><?= count($loan['details'] ?? []) ?> item</span>
                        </div>
                        
                        <!-- Selected Alat -->
                        <div class="form-group">
                            <label class="form-label">
                                <span>Alat yang Dipilih</span>
                                <span class="required">*</span>
                            </label>
                            <div id="selectedAlatContainer" class="selected-alat-container">
                                <?php if (!empty($loan['details'])): ?>
                                    <?php foreach ($loan['details'] as $detail): ?>
                                        <div class="selected-alat-item" data-id="<?= $detail['id_alat'] ?>">
                                            <div class="selected-alat-info">
                                                <h6><?= $detail['nama_alat'] ?></h6>
                                                <p>
                                                    <i class="fas fa-tag"></i> <?= $detail['nama_kategori'] ?> | 
                                                    <i class="fas fa-info-circle"></i> <?= $detail['kondisi'] ?> | 
                                                    <i class="fas fa-box"></i> Stok: <span class="stok-info" data-stok="<?= $detail['stok'] + $detail['jumlah'] ?>"><?= $detail['stok'] + $detail['jumlah'] ?></span>
                                                </p>
                                            </div>
                                            <div class="selected-alat-actions">
                                                <div class="alat-quantity">
                                                    <button type="button" class="quantity-btn minus-btn" onclick="decreaseQuantity(<?= $detail['id_alat'] ?>)">
                                                        <i class="fas fa-minus"></i>
                                                    </button>
                                                    <input type="number" class="form-control quantity-input" 
                                                           name="jumlah[<?= $detail['id_alat'] ?>]" 
                                                           value="<?= $detail['jumlah'] ?>" 
                                                           min="1" 
                                                           max="<?= $detail['stok'] + $detail['jumlah'] ?>"
                                                           data-id="<?= $detail['id_alat'] ?>"
                                                           onchange="updateQuantity(<?= $detail['id_alat'] ?>, this.value)">
                                                    <button type="button" class="quantity-btn plus-btn" onclick="increaseQuantity(<?= $detail['id_alat'] ?>)">
                                                        <i class="fas fa-plus"></i>
                                                    </button>
                                                </div>
                                                <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeAlat(<?= $detail['id_alat'] ?>)">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <div class="empty-state">
                                        <i class="fas fa-tools"></i>
                                        <h5>Belum ada alat yang dipilih</h5>
                                        <p>Tambahkan alat dari daftar di bawah</p>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <input type="hidden" name="alat_data" id="alatData" value="<?= htmlspecialchars(json_encode($loan['details'])) ?>">
                            <span class="form-text">
                                <i class="fas fa-info-circle me-1"></i>
                                Pilih minimal satu alat untuk peminjaman
                            </span>
                        </div>
                        
                        <!-- Filter Alat -->
                        <div class="filter-section">
                            <div class="row g-3">
                                <div class="col-md-6 form-group mb-0">
                                    <label class="form-label">Filter Kategori</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-filter"></i>
                                        </span>
                                        <select class="form-select" id="filterKategori">
                                            <option value="all">Semua Kategori</option>
                                            <?php foreach ($kategoris as $kategori): ?>
                                                <option value="<?= $kategori['id_kategori'] ?>"><?= $kategori['nama_kategori'] ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 form-group mb-0">
                                    <label class="form-label">Cari Alat</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control" id="searchAlat" placeholder="Cari berdasarkan nama alat...">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Daftar Alat -->
                        <div class="form-group">
                            <label class="form-label">Pilih Alat dari Daftar</label>
                            <div id="alatList" class="alat-list-grid">
                                <?php foreach ($tools as $tool): 
                                    // Cek apakah alat sudah dipilih
                                    $isSelected = false;
                                    $selectedQty = 0;
                                    if (!empty($loan['details'])) {
                                        foreach ($loan['details'] as $detail) {
                                            if ($detail['id_alat'] == $tool['id_alat']) {
                                                $isSelected = true;
                                                $selectedQty = $detail['jumlah'];
                                                break;
                                            }
                                        }
                                    }
                                    
                                    $stockClass = 'stock-available';
                                    $stockText = $tool['stok'] . ' Tersedia';
                                    if ($tool['stok'] <= 3 && $tool['stok'] > 0) {
                                        $stockClass = 'stock-low';
                                        $stockText = $tool['stok'] . ' Tersedia (Stok Menipis)';
                                    } elseif ($tool['stok'] == 0) {
                                        $stockClass = 'stock-none';
                                        $stockText = 'Stok Habis';
                                    }
                                ?>
                                    <div class="alat-card <?= $isSelected ? 'selected' : '' ?>" data-id="<?= $tool['id_alat'] ?>" data-kategori="<?= $tool['id_kategori'] ?>">
                                        <div class="alat-header">
                                            <div class="alat-info">
                                                <h5><?= $tool['nama_alat'] ?></h5>
                                                <p><i class="fas fa-tag"></i> Kategori: <?= $tool['nama_kategori'] ?? 'Tanpa Kategori' ?></p>
                                                <p><i class="fas fa-info-circle"></i> Kondisi: <?= $tool['kondisi'] ?></p>
                                                <p><i class="fas fa-box"></i> Stok: <span class="stok-info <?= $stockClass ?>"><?= $stockText ?></span></p>
                                            </div>
                                            <?php if ($isSelected): ?>
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check me-1"></i> <?= $selectedQty ?>
                                                </span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="alat-actions">
                                            <?php if (!$isSelected && $tool['stok'] > 0): ?>
                                                <button type="button" class="btn btn-primary btn-sm w-100" onclick="addAlat(<?= $tool['id_alat'] ?>)">
                                                    <i class="fas fa-plus me-1"></i> Tambahkan
                                                </button>
                                            <?php elseif ($tool['stok'] <= 0): ?>
                                                <button type="button" class="btn btn-secondary btn-sm w-100" disabled>
                                                    <i class="fas fa-times me-1"></i> Stok Habis
                                                </button>
                                            <?php else: ?>
                                                <button type="button" class="btn btn-outline-secondary btn-sm w-100" disabled>
                                                    <i class="fas fa-check me-1"></i> Sudah Dipilih
                                                </button>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                                
                                <?php if (empty($tools)): ?>
                                    <div class="empty-state col-12">
                                        <i class="fas fa-tools"></i>
                                        <h5>Tidak ada alat tersedia</h5>
                                        <p>Semua alat sedang dipinjam atau tidak tersedia</p>
                                        <a href="<?= base_url('admin/tools/create') ?>" class="btn-primary-custom mt-3">
                                            <i class="fas fa-plus me-2"></i> Tambah Alat Baru
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <div class="d-flex flex-wrap gap-3">
                            <a href="<?= base_url('admin/loans') ?>" class="btn-outline-secondary">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                            <button type="button" class="btn-outline-danger" onclick="confirmReset()">
                                <i class="fas fa-redo me-2"></i> Reset
                            </button>
                        </div>
                        <button type="submit" class="btn btn-primary-custom" id="submit-btn">
                            <i class="fas fa-save me-2"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Form Edit Peminjaman #<?= $loan['id_peminjaman'] ?></small>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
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
            
            // Initialize Select2
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%',
                placeholder: 'Pilih Peminjam...',
                allowClear: true,
                dropdownParent: $('#id_user').parent()
            });
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Filter alat by kategori
            $('#filterKategori').change(function() {
                const selectedKategori = $(this).val();
                $('#alatList .alat-card').each(function() {
                    if (selectedKategori === 'all' || $(this).data('kategori') == selectedKategori) {
                        $(this).show();
                    } else {
                        $(this).hide();
                    }
                });
            });
            
            // Search alat
            $('#searchAlat').on('keyup', function() {
                const searchValue = $(this).val().toLowerCase();
                $('#alatList .alat-card').each(function() {
                    const alatText = $(this).find('.alat-info').text().toLowerCase();
                    $(this).toggle(alatText.indexOf(searchValue) > -1);
                });
            });
            
            // Update alat count
            updateAlatCount();
        });
        
        // Selected alat array
        let selectedAlat = <?= !empty($loan['details']) ? json_encode($loan['details']) : '[]' ?>;
        
        // Update alat count
        function updateAlatCount() {
            const totalItems = selectedAlat.reduce((sum, item) => sum + item.jumlah, 0);
            $('#alat-count').text(`${selectedAlat.length} item (${totalItems} unit)`);
        }
        
        // Add alat to selection
        function addAlat(id_alat) {
            // Find alat in tools list
            const alatCard = $(`.alat-card[data-id="${id_alat}"]`);
            const alatInfo = alatCard.find('.alat-info');
            const namaAlat = alatInfo.find('h5').text();
            const kategoriText = alatInfo.find('p').eq(0).text();
            const kondisiText = alatInfo.find('p').eq(1).text();
            const stokText = alatInfo.find('.stok-info').text();
            
            // Extract values
            const kategori = kategoriText.replace('Kategori: ', '').trim();
            const kondisi = kondisiText.replace('Kondisi: ', '').trim();
            const stok = parseInt(stokText);
            
            // Check if already selected
            const existingIndex = selectedAlat.findIndex(item => item.id_alat == id_alat);
            if (existingIndex !== -1) {
                Swal.fire({
                    title: 'Alat Sudah Dipilih',
                    text: 'Alat ini sudah ada dalam daftar peminjaman.',
                    icon: 'warning',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            // Check stock
            if (stok <= 0) {
                Swal.fire({
                    title: 'Stok Habis',
                    text: 'Stok alat ini sudah habis.',
                    icon: 'error',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            // Add to selected alat
            const newAlat = {
                id_alat: id_alat,
                nama_alat: namaAlat,
                nama_kategori: kategori,
                kondisi: kondisi,
                stok: stok,
                jumlah: 1
            };
            
            selectedAlat.push(newAlat);
            
            // Update UI
            updateSelectedAlatList();
            updateAlatData();
            updateAlatCount();
            
            // Mark as selected
            alatCard.addClass('selected');
            alatCard.find('.btn-primary').remove();
            alatCard.find('.alat-actions').html(`
                <span class="badge bg-success w-100 py-2">
                    <i class="fas fa-check me-1"></i> ${newAlat.jumlah}
                </span>
            `);
            
            // Show success message
            Swal.fire({
                title: 'Berhasil!',
                text: 'Alat berhasil ditambahkan ke peminjaman',
                icon: 'success',
                timer: 1500,
                showConfirmButton: false,
                timerProgressBar: true
            });
        }
        
        // Remove alat from selection
        function removeAlat(id_alat) {
            Swal.fire({
                title: 'Hapus Alat?',
                text: 'Alat akan dihapus dari daftar peminjaman',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Remove from array
                    selectedAlat = selectedAlat.filter(item => item.id_alat != id_alat);
                    
                    // Update UI
                    updateSelectedAlatList();
                    updateAlatData();
                    updateAlatCount();
                    
                    // Unmark as selected
                    const alatCard = $(`.alat-card[data-id="${id_alat}"]`);
                    alatCard.removeClass('selected');
                    
                    // Get stok from alat info
                    const stokText = alatCard.find('.stok-info').text();
                    const stok = parseInt(stokText);
                    
                    // Re-add add button if stok > 0
                    if (stok > 0) {
                        alatCard.find('.alat-actions').html(`
                            <button type="button" class="btn btn-primary btn-sm w-100" onclick="addAlat(${id_alat})">
                                <i class="fas fa-plus me-1"></i> Tambahkan
                            </button>
                        `);
                    } else {
                        alatCard.find('.alat-actions').html(`
                            <button type="button" class="btn btn-secondary btn-sm w-100" disabled>
                                <i class="fas fa-times me-1"></i> Stok Habis
                            </button>
                        `);
                    }
                    
                    Swal.fire({
                        title: 'Dihapus!',
                        text: 'Alat berhasil dihapus dari daftar',
                        icon: 'success',
                        timer: 1500,
                        showConfirmButton: false,
                        timerProgressBar: true
                    });
                }
            });
        }
        
        // Increase quantity
        function increaseQuantity(id_alat) {
            const index = selectedAlat.findIndex(item => item.id_alat == id_alat);
            if (index !== -1) {
                const maxQty = selectedAlat[index].stok + selectedAlat[index].jumlah;
                if (selectedAlat[index].jumlah < maxQty) {
                    selectedAlat[index].jumlah++;
                    updateSelectedAlatList();
                    updateAlatData();
                    updateAlatCount();
                    
                    // Update badge on alat card
                    const alatCard = $(`.alat-card[data-id="${id_alat}"]`);
                    alatCard.find('.badge').html(`<i class="fas fa-check me-1"></i> ${selectedAlat[index].jumlah}`);
                } else {
                    Swal.fire({
                        title: 'Maksimum Jumlah',
                        text: 'Jumlah melebihi stok yang tersedia',
                        icon: 'warning',
                        confirmButtonColor: '#4f46e5',
                        timer: 1500,
                        showConfirmButton: false
                    });
                }
            }
        }
        
        // Decrease quantity
        function decreaseQuantity(id_alat) {
            const index = selectedAlat.findIndex(item => item.id_alat == id_alat);
            if (index !== -1 && selectedAlat[index].jumlah > 1) {
                selectedAlat[index].jumlah--;
                updateSelectedAlatList();
                updateAlatData();
                updateAlatCount();
                
                // Update badge on alat card
                const alatCard = $(`.alat-card[data-id="${id_alat}"]`);
                alatCard.find('.badge').html(`<i class="fas fa-check me-1"></i> ${selectedAlat[index].jumlah}`);
            }
        }
        
        // Update quantity from input
        function updateQuantity(id_alat, value) {
            const index = selectedAlat.findIndex(item => item.id_alat == id_alat);
            if (index !== -1) {
                const maxQty = selectedAlat[index].stok + selectedAlat[index].jumlah;
                const newValue = parseInt(value);
                
                if (newValue >= 1 && newValue <= maxQty) {
                    selectedAlat[index].jumlah = newValue;
                    updateSelectedAlatList();
                    updateAlatData();
                    updateAlatCount();
                    
                    // Update badge on alat card
                    const alatCard = $(`.alat-card[data-id="${id_alat}"]`);
                    alatCard.find('.badge').html(`<i class="fas fa-check me-1"></i> ${newValue}`);
                } else {
                    // Reset to previous value
                    const input = $(`input[data-id="${id_alat}"]`);
                    input.val(selectedAlat[index].jumlah);
                    
                    Swal.fire({
                        title: 'Jumlah Tidak Valid',
                        text: `Jumlah harus antara 1 dan ${maxQty}`,
                        icon: 'warning',
                        confirmButtonColor: '#4f46e5'
                    });
                }
            }
        }
        
        // Update selected alat list UI
        function updateSelectedAlatList() {
            const container = $('#selectedAlatContainer');
            
            if (selectedAlat.length === 0) {
                container.html(`
                    <div class="empty-state">
                        <i class="fas fa-tools"></i>
                        <h5>Belum ada alat yang dipilih</h5>
                        <p>Tambahkan alat dari daftar di bawah</p>
                    </div>
                `);
                return;
            }
            
            let html = '';
            selectedAlat.forEach(item => {
                const adjustedStok = item.stok + item.jumlah;
                html += `
                    <div class="selected-alat-item" data-id="${item.id_alat}">
                        <div class="selected-alat-info">
                            <h6>${item.nama_alat}</h6>
                            <p>
                                <i class="fas fa-tag"></i> ${item.nama_kategori} | 
                                <i class="fas fa-info-circle"></i> ${item.kondisi} | 
                                <i class="fas fa-box"></i> Stok: <span class="stok-info" data-stok="${adjustedStok}">${adjustedStok}</span>
                            </p>
                        </div>
                        <div class="selected-alat-actions">
                            <div class="alat-quantity">
                                <button type="button" class="quantity-btn minus-btn" onclick="decreaseQuantity(${item.id_alat})">
                                    <i class="fas fa-minus"></i>
                                </button>
                                <input type="number" class="form-control quantity-input" 
                                       name="jumlah[${item.id_alat}]" 
                                       value="${item.jumlah}" 
                                       min="1" 
                                       max="${adjustedStok}"
                                       data-id="${item.id_alat}"
                                       onchange="updateQuantity(${item.id_alat}, this.value)">
                                <button type="button" class="quantity-btn plus-btn" onclick="increaseQuantity(${item.id_alat})">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </div>
                            <button type="button" class="btn btn-outline-danger btn-sm" onclick="removeAlat(${item.id_alat})">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </div>
                `;
            });
            
            container.html(html);
        }
        
        // Update hidden alat data field
        function updateAlatData() {
            const alatData = selectedAlat.map(item => ({
                id_alat: item.id_alat,
                jumlah: item.jumlah
            }));
            $('#alatData').val(JSON.stringify(alatData));
        }
        
        // Confirm reset
        function confirmReset() {
            Swal.fire({
                title: 'Reset Perubahan?',
                text: 'Semua perubahan yang belum disimpan akan hilang!',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Reset!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.reload();
                }
            });
        }
        
        // Form submission
        $('#editLoanForm').submit(function(e) {
            e.preventDefault();
            
            // Validate alat selection
            if (selectedAlat.length === 0) {
                Swal.fire({
                    title: 'Belum Ada Alat',
                    text: 'Pilih minimal satu alat untuk peminjaman',
                    icon: 'warning',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            // Validate dates
            const tanggalPinjam = new Date($('input[name="tanggal_pinjam"]').val());
            const tanggalKembali = new Date($('input[name="tanggal_kembali"]').val());
            
            if (tanggalKembali <= tanggalPinjam) {
                Swal.fire({
                    title: 'Tanggal Tidak Valid',
                    text: 'Tanggal kembali harus setelah tanggal pinjam',
                    icon: 'warning',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }
            
            // Show loading
            $('#loadingOverlay').fadeIn();
            
            // Submit form
            this.submit();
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
    </script>
</body>
</html>