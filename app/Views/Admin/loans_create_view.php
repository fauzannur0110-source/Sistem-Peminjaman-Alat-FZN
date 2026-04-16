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
        }

        .btn-warning-custom:hover {
            background: #e68a00;
            color: white;
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .btn-outline-danger {
            border: 1px solid var(--danger-color);
            background: transparent;
            color: var(--danger-color);
            padding: 8px 16px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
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

        .select2-container--bootstrap-5 .select2-dropdown {
            border: 1px solid var(--gray-200) !important;
            border-radius: 10px !important;
            box-shadow: var(--shadow-md) !important;
            overflow: hidden;
        }

        .select2-container--bootstrap-5 .select2-results__option {
            padding: 10px 16px !important;
            font-size: 0.95rem !important;
        }

        .select2-container--bootstrap-5 .select2-results__option--highlighted {
            background-color: var(--primary-soft) !important;
            color: var(--primary-color) !important;
        }

        .select2-container--bootstrap-5 .select2-results__option--selected {
            background-color: var(--primary-color) !important;
            color: white !important;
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

        /* Invalid Feedback */
        .invalid-feedback {
            display: block;
            font-size: 0.8rem;
            color: var(--danger-color);
            margin-top: 4px;
        }

        .is-invalid .input-group {
            border-color: var(--danger-color);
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

        .cart-badge {
            background: var(--primary-soft);
            color: var(--primary-color);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            margin-left: 12px;
        }

        /* Filter Section */
        .filter-section {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
            border: 1px solid var(--gray-200);
        }

        /* Tool Cards */
        .scrollable-container {
            max-height: 400px;
            overflow-y: auto;
            padding-right: 8px;
        }

        .scrollable-container::-webkit-scrollbar {
            width: 6px;
        }

        .scrollable-container::-webkit-scrollbar-track {
            background: var(--gray-100);
            border-radius: 4px;
        }

        .scrollable-container::-webkit-scrollbar-thumb {
            background: var(--gray-300);
            border-radius: 4px;
        }

        .tool-card {
            background: var(--white);
            border-radius: 12px;
            border: 1px solid var(--gray-200);
            padding: 16px;
            margin-bottom: 12px;
            transition: var(--transition);
            cursor: pointer;
            height: 100%;
        }

        .tool-card:hover {
            border-color: var(--primary-color);
            box-shadow: var(--shadow-md);
            transform: translateY(-2px);
        }

        .tool-card.selected {
            border-color: var(--success-color);
            background: var(--success-soft);
        }

        .tool-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 12px;
        }

        .tool-info h6 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--gray-800);
        }

        .tool-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 6px;
        }

        .tool-meta span {
            font-size: 0.8rem;
            color: var(--gray-600);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .stock-badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            white-space: nowrap;
        }

        .stock-available {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .stock-low {
            background: var(--warning-soft);
            color: var(--warning-color);
        }

        .stock-none {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

        .tool-actions {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 16px;
            gap: 10px;
        }

        .quantity-input {
            width: 80px;
            text-align: center;
            height: 38px;
            font-size: 0.9rem;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 0 8px;
        }

        .btn-sm-custom {
            padding: 8px 16px;
            font-size: 0.85rem;
            border-radius: 8px;
            flex: 1;
        }

        /* Cart Items */
        .cart-item {
            background: var(--gray-50);
            border-radius: 12px;
            padding: 16px;
            margin-bottom: 12px;
            border: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .cart-item:hover {
            border-color: var(--primary-color);
        }

        .cart-item-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 12px;
        }

        .cart-item-info h6 {
            font-size: 1rem;
            font-weight: 600;
            margin-bottom: 6px;
            color: var(--gray-800);
        }

        .cart-item-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
        }

        .cart-item-meta span {
            font-size: 0.8rem;
            color: var(--gray-600);
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .cart-item-controls {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .quantity-control {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .quantity-control .btn {
            width: 34px;
            height: 34px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            background: var(--white);
            color: var(--gray-700);
        }

        .quantity-control .btn:hover {
            background: var(--primary-soft);
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .quantity-display {
            width: 60px;
            text-align: center;
            height: 34px;
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 0 8px;
            font-weight: 500;
        }

        .empty-cart {
            text-align: center;
            padding: 40px 20px;
            color: var(--gray-600);
        }

        .empty-cart i {
            font-size: 3rem;
            margin-bottom: 16px;
            color: var(--gray-300);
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

        /* Modal Styling */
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

        .table {
            margin-bottom: 0;
        }

        .table th {
            font-weight: 600;
            color: var(--gray-700);
            font-size: 0.9rem;
            border-bottom-width: 1px;
        }

        .table td {
            color: var(--gray-600);
            font-size: 0.9rem;
            vertical-align: middle;
        }

        .table tfoot {
            background: var(--gray-50);
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
            font-size: 0.85rem;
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
            
            .tool-actions {
                flex-direction: column;
            }
            
            .quantity-input {
                width: 100%;
            }
            
            .btn-sm-custom {
                width: 100%;
            }
            
            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }
            
            .form-actions .btn {
                width: 100%;
            }
            
            .cart-item-header {
                flex-direction: column;
            }
            
            .cart-item-controls {
                width: 100%;
                justify-content: space-between;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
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
    
    <!-- Sidebar - Sama persis dengan loans_view.php -->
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
                <h1>Tambah Peminjaman Baru</h1>
                <p>Buat peminjaman baru untuk alat dalam sistem</p>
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
                        <h5 class="alert-heading mb-1">Error!</h5>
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
                        <h5 class="alert-heading mb-1">Perhatian!</h5>
                        <ul class="mb-0 ps-3">
                            <?php foreach ($validation->getErrors() as $error): ?>
                                <li><?= $error ?></li>
                            <?php endforeach; ?>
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
                    <i class="fas fa-hand-holding"></i>
                    Formulir Peminjaman
                </h3>
            </div>
            <div class="card-body">
                <form action="<?= base_url('admin/loans/store') ?>" method="POST" id="loanForm">
                    <?= csrf_field() ?>
                    
                    <!-- Informasi Peminjaman Section -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-user-circle"></i>
                            <span>Informasi Peminjaman</span>
                        </div>
                        
                        <div class="row g-4">
                            <!-- Pilih Peminjam -->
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
                                                <option value="<?= $userItem['id_user'] ?>" <?= (old('id_user') == $userItem['id_user']) ? 'selected' : '' ?>>
                                                    <?= $userItem['nama'] ?> (<?= $userItem['username'] ?>)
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
                            
                            <!-- Status -->
                            <div class="col-md-6 form-group">
                                <label for="status" class="form-label">
                                    <span>Status Peminjaman</span>
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-info-circle"></i>
                                    </span>
                                    <select class="form-select" id="status" name="status" required>
                                        <option value="menunggu" selected>Menunggu Persetujuan</option>
                                        <option value="disetujui">Disetujui</option>
                                        <option value="dipinjam">Dipinjam</option>
                                        <option value="selesai">Selesai</option>
                                    </select>
                                </div>
                                <span class="form-text">Status awal peminjaman</span>
                            </div>
                            
                            <!-- Tanggal Pinjam -->
                            <div class="col-md-6 form-group">
                                <label for="tanggal_pinjam" class="form-label">
                                    <span>Tanggal Pinjam</span>
                                    <span class="required">*</span>
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar-plus"></i>
                                    </span>
                                    <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam" 
                                           value="<?= old('tanggal_pinjam', date('Y-m-d')) ?>" required>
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
                                        <i class="fas fa-calendar-minus"></i>
                                    </span>
                                    <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" 
                                           value="<?= old('tanggal_kembali', date('Y-m-d', strtotime('+7 days'))) ?>" required>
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
                                    <textarea class="form-control" id="keterangan" name="keterangan" rows="3" 
                                              placeholder="Catatan atau keterangan peminjaman..."><?= old('keterangan') ?></textarea>
                                </div>
                                <span class="form-text">Tambahkan catatan jika diperlukan</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Pilih Alat Section -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-tools"></i>
                            <span>Pilih Alat</span>
                            <span class="cart-badge" id="cart-count">0 item</span>
                        </div>
                        
                        <!-- Filter Alat -->
                        <div class="filter-section">
                            <div class="row g-3">
                                <div class="col-md-6 form-group mb-0">
                                    <label class="form-label">Cari Alat</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-search"></i>
                                        </span>
                                        <input type="text" class="form-control" id="search-tool" 
                                               placeholder="Cari berdasarkan nama alat...">
                                    </div>
                                </div>
                                <div class="col-md-6 form-group mb-0">
                                    <label class="form-label">Filter Kategori</label>
                                    <div class="input-group">
                                        <span class="input-group-text">
                                            <i class="fas fa-filter"></i>
                                        </span>
                                        <select class="form-select" id="filter-kategori">
                                            <option value="">Semua Kategori</option>
                                            <?php foreach ($kategoris as $kategori): ?>
                                                <option value="<?= $kategori['id_kategori'] ?>">
                                                    <?= $kategori['nama_kategori'] ?>
                                                </option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Daftar Alat -->
                        <div class="scrollable-container" id="tools-container">
                            <?php if (!empty($tools)): ?>
                                <div class="row g-3">
                                    <?php foreach ($tools as $tool): ?>
                                        <?php 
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
                                        <div class="col-lg-6">
                                            <div class="tool-card" data-id="<?= $tool['id_alat'] ?>" 
                                                 data-kategori="<?= $tool['id_kategori'] ?>"
                                                 data-nama="<?= htmlspecialchars($tool['nama_alat']) ?>"
                                                 data-stok="<?= $tool['stok'] ?>" 
                                                 data-kategori-nama="<?= htmlspecialchars($tool['nama_kategori']) ?>">
                                                <div class="tool-header">
                                                    <div class="tool-info">
                                                        <h6><?= $tool['nama_alat'] ?></h6>
                                                        <div class="tool-meta">
                                                            <span>
                                                                <i class="fas fa-tag"></i>
                                                                <?= $tool['nama_kategori'] ?>
                                                            </span>
                                                            <span>
                                                                <i class="fas fa-box"></i>
                                                                Stok: <?= $tool['stok'] ?>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    <span class="stock-badge <?= $stockClass ?>">
                                                        <?= $stockText ?>
                                                    </span>
                                                </div>
                                                <div class="tool-actions">
                                                    <div class="quantity-container">
                                                        <input type="number" class="form-control quantity-input" 
                                                               style="display: none;" 
                                                               min="1" max="<?= $tool['stok'] ?>" value="1"
                                                               placeholder="Jumlah">
                                                    </div>
                                                    <button type="button" class="btn btn-primary btn-sm-custom add-to-cart-btn">
                                                        <i class="fas fa-cart-plus me-1"></i> Tambah
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            <?php else: ?>
                                <div class="empty-cart">
                                    <i class="fas fa-tools"></i>
                                    <p class="mb-0 mt-3">Tidak ada alat tersedia</p>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Keranjang Peminjaman Section -->
                    <div class="form-section">
                        <div class="form-section-title">
                            <i class="fas fa-shopping-cart"></i>
                            <span>Keranjang Peminjaman</span>
                            <button type="button" class="btn btn-outline-danger btn-sm ms-auto" id="clear-cart">
                                <i class="fas fa-trash me-1"></i> Kosongkan
                            </button>
                        </div>
                        
                        <div id="cart-items">
                            <div class="empty-cart">
                                <i class="fas fa-shopping-cart"></i>
                                <p class="mb-0 mt-3">Keranjang kosong. Tambahkan alat terlebih dahulu.</p>
                            </div>
                        </div>
                        
                        <!-- Hidden input untuk data alat -->
                        <input type="hidden" name="alat_data" id="alat_data" required>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="form-actions">
                        <div class="d-flex flex-wrap gap-3">
                            <a href="<?= base_url('admin/loans') ?>" class="btn-outline-secondary">
                                <i class="fas fa-times me-2"></i> Batal
                            </a>
                        </div>
                        <div class="d-flex flex-wrap gap-3">
                            <button type="button" class="btn btn-warning-custom" id="preview-btn">
                                <i class="fas fa-eye me-2"></i> Preview
                            </button>
                            <button type="submit" class="btn btn-primary-custom" id="submit-btn">
                                <i class="fas fa-save me-2"></i> Simpan Peminjaman
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Form Tambah Peminjaman</small>
        </div>
    </div>
    
    <!-- Modal Preview -->
    <div class="modal fade" id="previewModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><i class="fas fa-eye me-2"></i> Preview Peminjaman</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body" id="previewContent">
                    <!-- Preview content akan diisi via JS -->
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
                    <button type="submit" form="loanForm" class="btn btn-primary-custom">
                        <i class="fas fa-check me-2"></i> Konfirmasi & Simpan
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        $(document).ready(function() {
            // Sidebar functionality - Sama persis dengan loans_view.php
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
            $('#id_user').select2({
                theme: 'bootstrap-5',
                placeholder: 'Pilih Peminjam...',
                allowClear: true,
                width: '100%',
                language: {
                    noResults: function() {
                        return "Tidak ada peminjam ditemukan";
                    }
                }
            });
            
            // Cart data
            let cart = [];
            
            // Validate dates
            $('#tanggal_pinjam, #tanggal_kembali').on('change', function() {
                const start = new Date($('#tanggal_pinjam').val());
                const end = new Date($('#tanggal_kembali').val());
                
                if (end < start) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Tanggal tidak valid',
                        text: 'Tanggal kembali harus setelah tanggal pinjam',
                        confirmButtonColor: '#4f46e5'
                    });
                    $('#tanggal_kembali').val($('#tanggal_pinjam').val());
                }
            });
            
            // Tool search and filter
            $('#search-tool').on('keyup', function() {
                filterTools();
            });
            
            $('#filter-kategori').on('change', function() {
                filterTools();
            });
            
            function filterTools() {
                const searchTerm = $('#search-tool').val().toLowerCase();
                const kategori = $('#filter-kategori').val();
                
                $('.tool-card').each(function() {
                    const toolName = $(this).data('nama').toLowerCase();
                    const toolKategori = $(this).data('kategori').toString();
                    const inCart = cart.some(item => item.id_alat === $(this).data('id'));
                    
                    let show = true;
                    
                    if (searchTerm && !toolName.includes(searchTerm)) {
                        show = false;
                    }
                    
                    if (kategori && toolKategori !== kategori) {
                        show = false;
                    }
                    
                    $(this).closest('.col-lg-6').toggle(show);
                    
                    // Update button based on cart
                    const btn = $(this).find('.add-to-cart-btn');
                    const quantityInput = $(this).find('.quantity-input');
                    
                    if (inCart) {
                        btn.removeClass('btn-primary').addClass('btn-success')
                           .html('<i class="fas fa-check me-1"></i> Sudah di Keranjang')
                           .prop('disabled', true);
                        $(this).addClass('selected');
                        quantityInput.hide();
                    } else {
                        btn.removeClass('btn-success').addClass('btn-primary')
                           .html('<i class="fas fa-cart-plus me-1"></i> Tambah')
                           .prop('disabled', false);
                        $(this).removeClass('selected');
                    }
                });
            }
            
            // Add to cart
            $('.tool-card').on('click', '.add-to-cart-btn', function(e) {
                e.stopPropagation();
                
                const card = $(this).closest('.tool-card');
                const id_alat = card.data('id');
                const nama_alat = card.data('nama');
                const stok = card.data('stok');
                const nama_kategori = card.data('kategori-nama');
                
                // Check if already in cart
                if (cart.some(item => item.id_alat === id_alat)) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Alat sudah ditambahkan',
                        text: `${nama_alat} sudah ada dalam keranjang`,
                        confirmButtonColor: '#4f46e5'
                    });
                    return;
                }
                
                // Check stock
                if (stok <= 0) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Stok habis',
                        text: `${nama_alat} tidak tersedia`,
                        confirmButtonColor: '#4f46e5'
                    });
                    return;
                }
                
                // Show quantity input
                const quantityInput = card.find('.quantity-input');
                quantityInput.show().focus();
                
                // Update button
                const btn = $(this);
                btn.html('<i class="fas fa-check me-1"></i> Simpan')
                   .removeClass('btn-primary').addClass('btn-success');
                
                // Change button event
                btn.off('click').on('click', function(e) {
                    e.stopPropagation();
                    saveToCart(id_alat, nama_alat, stok, nama_kategori, quantityInput);
                });
            });
            
            function saveToCart(id_alat, nama_alat, stok, nama_kategori, quantityInput) {
                const jumlah = parseInt(quantityInput.val());
                
                if (!jumlah || jumlah < 1) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Jumlah tidak valid',
                        text: 'Jumlah harus minimal 1',
                        confirmButtonColor: '#4f46e5'
                    });
                    return;
                }
                
                if (jumlah > stok) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Stok tidak cukup',
                        text: `Stok ${nama_alat} hanya ${stok} unit`,
                        confirmButtonColor: '#4f46e5'
                    });
                    return;
                }
                
                // Add to cart
                cart.push({
                    id_alat: id_alat,
                    nama_alat: nama_alat,
                    jumlah: jumlah,
                    stok: stok,
                    nama_kategori: nama_kategori
                });
                
                updateCart();
                filterTools(); // Refresh tool list
                
                // Reset input and button
                quantityInput.hide().val(1);
                const card = quantityInput.closest('.tool-card');
                const btn = card.find('.add-to-cart-btn');
                
                btn.html('<i class="fas fa-check me-1"></i> Sudah di Keranjang')
                   .removeClass('btn-primary').addClass('btn-success')
                   .prop('disabled', true);
                   
                card.addClass('selected');
            }
            
            // Update cart display
            function updateCart() {
                const cartContainer = $('#cart-items');
                const cartCount = $('#cart-count');
                
                if (cart.length === 0) {
                    cartContainer.html(`
                        <div class="empty-cart">
                            <i class="fas fa-shopping-cart"></i>
                            <p class="mb-0 mt-3">Keranjang kosong. Tambahkan alat terlebih dahulu.</p>
                        </div>
                    `);
                    cartCount.text('0 item');
                    $('#alat_data').val('');
                    return;
                }
                
                let html = '';
                let totalItems = 0;
                
                cart.forEach((item, index) => {
                    totalItems += item.jumlah;
                    html += `
                        <div class="cart-item">
                            <div class="cart-item-header">
                                <div class="cart-item-info">
                                    <h6>${item.nama_alat}</h6>
                                    <div class="cart-item-meta">
                                        <span>
                                            <i class="fas fa-tag"></i>
                                            ${item.nama_kategori}
                                        </span>
                                        <span>
                                            <i class="fas fa-box"></i>
                                            Stok: ${item.stok} unit
                                        </span>
                                    </div>
                                </div>
                                <div class="cart-item-controls">
                                    <div class="quantity-control">
                                        <button class="btn btn-outline-secondary decrease-qty" 
                                                type="button" data-index="${index}">
                                            <i class="fas fa-minus"></i>
                                        </button>
                                        <input type="number" class="form-control quantity-display" 
                                               value="${item.jumlah}" min="1" max="${item.stok}" 
                                               data-index="${index}">
                                        <button class="btn btn-outline-secondary increase-qty" 
                                                type="button" data-index="${index}">
                                            <i class="fas fa-plus"></i>
                                        </button>
                                    </div>
                                    <button class="btn btn-outline-danger btn-sm remove-item" 
                                            data-index="${index}">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    `;
                });
                
                cartContainer.html(html);
                cartCount.text(`${cart.length} item (${totalItems} unit)`);
                
                // Update hidden input
                $('#alat_data').val(JSON.stringify(cart.map(item => ({
                    id_alat: item.id_alat,
                    jumlah: item.jumlah
                }))));
                
                // Attach event handlers
                attachCartEventHandlers();
            }
            
            // Attach cart event handlers
            function attachCartEventHandlers() {
                // Remove item
                $('.remove-item').on('click', function() {
                    const index = $(this).data('index');
                    cart.splice(index, 1);
                    updateCart();
                    filterTools();
                });
                
                // Decrease quantity
                $('.decrease-qty').on('click', function() {
                    const index = $(this).data('index');
                    if (cart[index].jumlah > 1) {
                        cart[index].jumlah--;
                        updateCart();
                    }
                });
                
                // Increase quantity
                $('.increase-qty').on('click', function() {
                    const index = $(this).data('index');
                    if (cart[index].jumlah < cart[index].stok) {
                        cart[index].jumlah++;
                        updateCart();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'Stok tidak cukup',
                            text: `Maksimal ${cart[index].stok} unit untuk ${cart[index].nama_alat}`,
                            confirmButtonColor: '#4f46e5'
                        });
                    }
                });
                
                // Quantity input change
                $('.quantity-display').on('change', function() {
                    const index = $(this).data('index');
                    let newValue = parseInt($(this).val());
                    
                    if (!newValue || newValue < 1) {
                        newValue = 1;
                    }
                    
                    if (newValue > cart[index].stok) {
                        newValue = cart[index].stok;
                        Swal.fire({
                            icon: 'error',
                            title: 'Stok tidak cukup',
                            text: `Maksimal ${cart[index].stok} unit untuk ${cart[index].nama_alat}`,
                            confirmButtonColor: '#4f46e5'
                        });
                    }
                    
                    cart[index].jumlah = newValue;
                    updateCart();
                });
            }
            
            // Clear cart
            $('#clear-cart').on('click', function() {
                if (cart.length === 0) return;
                
                Swal.fire({
                    title: 'Kosongkan Keranjang?',
                    text: 'Semua alat dalam keranjang akan dihapus',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Kosongkan!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        cart = [];
                        updateCart();
                        filterTools();
                    }
                });
            });
            
            // Preview button
            $('#preview-btn').on('click', function() {
                if (cart.length === 0) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Keranjang kosong',
                        text: 'Tambahkan alat terlebih dahulu',
                        confirmButtonColor: '#4f46e5'
                    });
                    return;
                }
                
                if (!$('#id_user').val()) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peminjam belum dipilih',
                        text: 'Pilih peminjam terlebih dahulu',
                        confirmButtonColor: '#4f46e5'
                    });
                    return;
                }
                
                // Get form data
                const peminjam = $('#id_user option:selected').text();
                const tglPinjam = $('#tanggal_pinjam').val();
                const tglKembali = $('#tanggal_kembali').val();
                const status = $('#status option:selected').text();
                const keterangan = $('#keterangan').val() || '-';
                
                // Calculate duration
                const start = new Date(tglPinjam);
                const end = new Date(tglKembali);
                const duration = Math.ceil((end - start) / (1000 * 60 * 60 * 24));
                
                // Build preview content
                let previewHtml = `
                    <div class="alert alert-info alert-custom mb-4">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle me-3 mt-1" style="font-size: 1.2rem;"></i>
                            <div class="flex-grow-1">
                                <h5 class="alert-heading mb-1">Preview Peminjaman</h5>
                                <p class="mb-0">Pastikan semua data sudah benar sebelum disimpan.</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold mb-3"><i class="fas fa-user me-2 text-primary"></i> Peminjam</h6>
                                    <p class="mb-0">${peminjam}</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold mb-3"><i class="fas fa-calendar me-2 text-primary"></i> Periode</h6>
                                    <p class="mb-0">${formatDate(tglPinjam)} - ${formatDate(tglKembali)}</p>
                                    <p class="mb-0 text-muted small mt-1">(${duration} hari)</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold mb-3"><i class="fas fa-info-circle me-2 text-primary"></i> Status</h6>
                                    <span class="badge bg-primary">${status}</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card h-100 border">
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold mb-3"><i class="fas fa-sticky-note me-2 text-primary"></i> Keterangan</h6>
                                    <p class="mb-0">${keterangan}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card border">
                        <div class="card-body">
                            <h6 class="card-title fw-semibold mb-3"><i class="fas fa-tools me-2 text-primary"></i> Alat yang Dipinjam</h6>
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Alat</th>
                                            <th>Kategori</th>
                                            <th class="text-center">Jumlah</th>
                                            <th class="text-center">Stok</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                `;
                
                let totalUnit = 0;
                cart.forEach((item, index) => {
                    totalUnit += item.jumlah;
                    previewHtml += `
                        <tr>
                            <td>${index + 1}</td>
                            <td>${item.nama_alat}</td>
                            <td>${item.nama_kategori}</td>
                            <td class="text-center">${item.jumlah} unit</td>
                            <td class="text-center">${item.stok} unit</td>
                        </tr>
                    `;
                });
                
                previewHtml += `
                                    </tbody>
                                    <tfoot class="table-light">
                                        <tr>
                                            <td colspan="3" class="text-end fw-semibold">Total:</td>
                                            <td class="text-center fw-semibold">${totalUnit} unit</td>
                                            <td class="text-center fw-semibold">${cart.length} jenis</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                `;
                
                $('#previewContent').html(previewHtml);
                $('#previewModal').modal('show');
            });
            
            // Form submission
            $('#loanForm').on('submit', function(e) {
                if (cart.length === 0) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Keranjang kosong',
                        text: 'Tambahkan minimal 1 alat untuk membuat peminjaman',
                        confirmButtonColor: '#4f46e5'
                    });
                    return false;
                }
                
                // Validate dates
                const start = new Date($('#tanggal_pinjam').val());
                const end = new Date($('#tanggal_kembali').val());
                
                if (end <= start) {
                    e.preventDefault();
                    Swal.fire({
                        icon: 'error',
                        title: 'Tanggal tidak valid',
                        text: 'Tanggal kembali harus setelah tanggal pinjam',
                        confirmButtonColor: '#4f46e5'
                    });
                    return false;
                }
                
                // Show loading
                showLoading();
            });
            
            // Helper function to format date
            function formatDate(dateString) {
                const date = new Date(dateString);
                return date.toLocaleDateString('id-ID', {
                    weekday: 'long',
                    year: 'numeric',
                    month: 'long',
                    day: 'numeric'
                });
            }
            
            // Show loading
            function showLoading() {
                $('#loadingOverlay').fadeIn();
            }
            
            // Hide loading
            function hideLoading() {
                $('#loadingOverlay').fadeOut();
            }
            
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
            
            // Auto-dismiss alerts
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
        });
    </script>
</body>
</html>