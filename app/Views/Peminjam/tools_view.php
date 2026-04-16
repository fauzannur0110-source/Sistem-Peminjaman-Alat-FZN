<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Daftar Alat' ?> - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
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

        .sidebar-avatar-img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .sidebar-avatar-initials {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-color);
            font-weight: 600;
            font-size: 1.1rem;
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
            cursor: pointer;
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
            cursor: pointer;
        }

        .btn-success-custom:hover {
            background: #0d9488;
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
            cursor: pointer;
        }

        .btn-outline-secondary:hover {
            background: var(--gray-50);
            border-color: var(--gray-300);
            color: var(--gray-800);
        }

        .btn-sm-custom {
            padding: 6px 12px;
            font-size: 0.85rem;
            border-radius: 8px;
        }

        .btn-outline-danger {
    border-radius: 20px;
    padding: 4px 12px;
    transition: all 0.2s ease;
}

.btn-outline-danger:hover {
    background-color: var(--danger-color);
    color: #fff;
    transform: scale(1.05);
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

        /* Search Container */
        .search-container {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            padding: 24px;
            margin-bottom: 24px;
            box-shadow: var(--shadow-sm);
        }

        .search-container h4 {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-container h4 i {
            color: var(--primary-color);
        }

        .search-container {
        background: var(--white);
        border-radius: 20px;
        padding: 24px;
        margin-bottom: 28px;
        border: 1px solid var(--gray-200);
        box-shadow: var(--shadow-sm);
        transition: var(--transition);
    }
    
    .search-container:hover {
        box-shadow: var(--shadow-md);
    }
    
    .search-container h4 {
        font-size: 1rem;
        font-weight: 600;
        color: var(--gray-800);
        margin-bottom: 20px;
        padding-bottom: 12px;
        border-bottom: 2px solid var(--gray-100);
        display: flex;
        align-items: center;
        gap: 10px;
    }
    
    .search-container h4 i {
        color: var(--primary-color);
        font-size: 1.1rem;
    }
    
    /* Filter Grid Layout */
    .filter-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 20px;
        margin-bottom: 20px;
    }
    
    .filter-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }
    
    .filter-group label {
        font-weight: 600;
        font-size: 0.85rem;
        color: var(--gray-700);
        display: flex;
        align-items: center;
        gap: 8px;
        letter-spacing: 0.3px;
    }
    
    .filter-group label i {
        color: var(--primary-color);
        font-size: 0.9rem;
        width: 18px;
    }
    
    .filter-group .input-wrapper {
        position: relative;
    }
    
    .filter-group input,
    .filter-group select {
        width: 100%;
        padding: 10px 14px;
        border: 1px solid var(--gray-200);
        border-radius: 12px;
        background: var(--white);
        font-size: 0.9rem;
        color: var(--gray-700);
        transition: all 0.2s ease;
        font-family: inherit;
    }
    
    .filter-group input:focus,
    .filter-group select:focus {
        outline: none;
        border-color: var(--primary-color);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
    }
    
    .filter-group input:hover,
    .filter-group select:hover {
        border-color: var(--primary-light);
    }
    
    /* Search Input dengan icon */
    .filter-group .input-wrapper .search-icon {
        position: absolute;
        left: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray-400);
        font-size: 0.9rem;
        pointer-events: none;
    }
    
    .filter-group .input-wrapper input {
        padding-left: 36px;
    }
    
    /* Action Buttons */
    .filter-actions {
        display: flex;
        gap: 12px;
        align-items: flex-end;
    }
    
    .filter-actions .btn-search,
    .filter-actions .btn-reset {
        flex: 1;
        padding: 10px 20px;
        border-radius: 12px;
        font-weight: 600;
        font-size: 0.9rem;
        transition: all 0.2s ease;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border: none;
    }
    
    .btn-search {
        background: var(--primary-color);
        color: white;
        box-shadow: 0 2px 4px rgba(79, 70, 229, 0.2);
    }
    
    .btn-search:hover {
        background: #4338ca;
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(79, 70, 229, 0.25);
    }
    
    .btn-search:active {
        transform: translateY(0);
    }
    
    .btn-reset {
        background: var(--gray-100);
        color: var(--gray-700);
        border: 1px solid var(--gray-200);
    }
    
    .btn-reset:hover {
        background: var(--gray-200);
        border-color: var(--gray-300);
        color: var(--gray-800);
    }
    
    /* Active Filters Tags */
    .active-filters {
        margin-top: 20px;
        padding-top: 16px;
        border-top: 1px solid var(--gray-200);
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    
    .active-filters-label {
        font-size: 0.8rem;
        color: var(--gray-600);
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    
    .active-filters-label i {
        color: var(--primary-color);
        font-size: 0.75rem;
    }
    
    .filter-tag {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 5px 12px;
        background: var(--primary-soft);
        color: var(--primary-color);
        border-radius: 20px;
        font-size: 0.8rem;
        font-weight: 500;
        transition: var(--transition);
    }
    
    .filter-tag i {
        font-size: 0.7rem;
        cursor: pointer;
        opacity: 0.7;
        transition: opacity 0.2s;
    }
    
    .filter-tag i:hover {
        opacity: 1;
    }
    
    .filter-tag:hover {
        background: var(--primary-light);
        color: white;
    }
    
    /* Responsive */
    @media (max-width: 1200px) {
        .filter-grid {
            grid-template-columns: repeat(2, 1fr);
            gap: 16px;
        }
    }
    
    @media (max-width: 768px) {
        .search-container {
            padding: 18px;
        }
        
        .filter-grid {
            grid-template-columns: 1fr;
            gap: 14px;
        }
        
        .filter-actions {
            flex-direction: column;
        }
        
        .btn-search,
        .btn-reset {
            width: 100%;
        }
        
        .active-filters {
            flex-direction: column;
            align-items: flex-start;
        }
    }
    
    /* Animation */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .search-container {
        animation: fadeInUp 0.4s ease-out;
    }

        /* Tools Grid */
        .tools-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .tool-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            overflow: hidden;
            transition: var(--transition);
            animation: fadeInUp 0.6s ease;
            animation-fill-mode: both;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .tool-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
            transform: translateY(-4px);
        }

        .tool-image {
            height: 180px;
            background: var(--gray-100);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
        }

        .tool-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .tool-card:hover .tool-image img {
            transform: scale(1.05);
        }

        .tool-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-soft);
            color: var(--primary-color);
            font-size: 3rem;
            font-weight: bold;
        }

        .tool-category {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(255, 255, 255, 0.95);
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            color: var(--primary-color);
            box-shadow: var(--shadow-sm);
        }

        .tool-info {
            padding: 20px;
        }

        .tool-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 8px;
            color: var(--gray-800);
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .tool-code {
            font-size: 0.7rem;
            color: var(--gray-600);
            background: var(--gray-100);
            padding: 4px 8px;
            border-radius: 20px;
            font-weight: 500;
            white-space: nowrap;
        }

        .tool-description {
            font-size: 0.9rem;
            color: var(--gray-600);
            margin-bottom: 16px;
            line-height: 1.5;
            min-height: 60px;
        }

        .tool-stats {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
            padding: 12px;
            background: var(--gray-50);
            border-radius: 10px;
        }

        .stat-item {
            text-align: center;
            flex: 1;
        }

        .stat-label {
            font-size: 0.75rem;
            color: var(--gray-600);
            margin-bottom: 4px;
            font-weight: 500;
        }

        .stat-value {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--gray-800);
        }

        .stat-value.available {
            color: var(--success-color);
        }

        .stat-value.borrowed {
            color: var(--warning-color);
        }

        .stat-value.text-danger {
            color: var(--danger-color) !important;
        }

        .tool-actions {
            display: flex;
            gap: 8px;
        }

        .btn-detail {
            flex: 2;
            background: var(--info-soft);
            color: var(--info-color);
            border: none;
            padding: 10px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }

        .btn-detail:hover {
            background: var(--info-color);
            color: white;
        }

        .btn-borrow {
            flex: 1;
            background: var(--primary-soft);
            color: var(--primary-color);
            border: none;
            padding: 10px;
            border-radius: 8px;
            font-weight: 500;
            font-size: 0.9rem;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            cursor: pointer;
        }

        .btn-borrow:hover:not(:disabled) {
            background: var(--primary-color);
            color: white;
            transform: translateY(-2px);
        }

        .btn-borrow:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        /* Section Header */
        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid var(--gray-200);
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
            color: var(--primary-color);
        }

        /* Badge */
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge.bg-warning {
            background: var(--warning-soft) !important;
            color: var(--warning-color) !important;
        }

        #navCartBadge {
            min-width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
            background: var(--danger-soft);
            color: var(--danger-color);
            border-radius: 10px;
            margin-left: 5px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            grid-column: 1 / -1;
        }

        .empty-state i {
            font-size: 3rem;
            color: var(--gray-300);
            margin-bottom: 16px;
        }

        .empty-state h4 {
            color: var(--gray-800);
            font-weight: 600;
            margin-bottom: 8px;
        }

        .empty-state p {
            color: var(--gray-600);
            margin-bottom: 20px;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            overflow: hidden;
        }

        .modal-header {
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            padding: 20px 24px;
        }

        .modal-header .modal-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--gray-800);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-header .modal-title i {
            color: var(--primary-color);
        }

        .modal-header .btn-close {
            color: var(--gray-600);
        }

        .modal-body {
            padding: 24px;
        }

        .modal-footer {
            border-top: 1px solid var(--gray-200);
            padding: 16px 24px;
        }

        .tool-detail-image {
            width: 100%;
            height: 200px;
            border-radius: 12px;
            overflow: hidden;
            margin-bottom: 20px;
            background: var(--gray-100);
        }

        .tool-detail-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .tool-detail-image-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-soft);
            color: var(--primary-color);
            font-size: 3rem;
        }

        .detail-item {
            margin-bottom: 16px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--gray-200);
        }

        .detail-item:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-weight: 500;
            color: var(--gray-600);
            margin-bottom: 4px;
            font-size: 0.85rem;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .detail-label i {
            color: var(--primary-color);
        }

        .detail-value {
            color: var(--gray-800);
            font-size: 0.95rem;
            line-height: 1.5;
            font-weight: 500;
        }

        .kondisi-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .kondisi-baik {
            background: var(--success-soft);
            color: var(--success-color);
        }

        .kondisi-rusak {
            background: var(--danger-soft);
            color: var(--danger-color);
        }

       /* Popular Tools Styling - Konsisten dengan tema dashboard */
.popular-tool-card {
    border: 1px solid var(--gray-200);
    position: relative;
    overflow: hidden;
    background: var(--white);
    transition: var(--transition);
}

.popular-tool-card:hover {
    transform: translateY(-4px);
    box-shadow: var(--shadow-md);
    border-color: var(--primary-light);
}

.popular-badge {
    position: absolute;
    bottom: 10px;
    right: 10px;
    background: rgba(31, 41, 55, 0.85);
    backdrop-filter: blur(5px);
    color: var(--gray-200);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    z-index: 2;
}

.popular-badge i {
    font-size: 11px;
    color: var(--primary-color);
}

.badge-popular {
    background: var(--primary-soft);
    color: var(--primary-color);
    padding: 2px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.badge-popular i {
    font-size: 10px;
    color: var(--primary-color);
}

.tool-stats-popular {
    background: var(--gray-50);
    padding: 8px 12px;
    border-radius: 10px;
    margin-bottom: 12px;
    border: 1px solid var(--gray-200);
}

.stat-item-popular {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 12px;
    color: var(--gray-600);
}

.stat-item-popular i {
    color: var(--primary-color);
    font-size: 13px;
    width: 16px;
}

.stat-item-popular strong {
    color: var(--primary-color);
    font-weight: 600;
}

.popularity-bar {
    margin: 12px 0;
}

.popularity-label {
    display: flex;
    justify-content: space-between;
    font-size: 11px;
    color: var(--gray-600);
    margin-bottom: 6px;
}

.popularity-label span:first-child {
    font-weight: 500;
    color: var(--gray-700);
}

.popularity-label span:last-child {
    color: var(--primary-color);
    font-weight: 600;
}

.progress {
    height: 4px;
    background: var(--gray-200);
    border-radius: 4px;
    overflow: hidden;
}

.progress-bar {
    background: var(--primary-color);
    border-radius: 4px;
    transition: width 0.5s ease;
}

.stock-warning-popular {
    background: var(--warning-soft);
    border-left: 3px solid var(--warning-color);
    padding: 6px 10px;
    border-radius: 8px;
    font-size: 11px;
    font-weight: 500;
    color: var(--warning-color);
    display: flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 10px;
}

.stock-warning-popular i {
    font-size: 12px;
    color: var(--warning-color);
}

/* Cart Modal Styles */
.cart-badge {
    display: inline-block;
    background: var(--danger-soft);
    color: var(--danger-color);
    font-size: 0.7rem;
    font-weight: 600;
    padding: 2px 8px;
    border-radius: 20px;
    margin-left: 8px;
}

.cart-summary {
    background: linear-gradient(135deg, var(--primary-soft), var(--gray-50));
    border-radius: 12px;
    padding: 15px;
    margin-bottom: 20px;
    border: 1px solid var(--gray-200);
}

.summary-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 10px;
}

.summary-item:last-child {
    margin-bottom: 0;
    padding-top: 10px;
    border-top: 1px solid var(--gray-200);
}

.summary-label {
    font-weight: 500;
    color: var(--gray-600);
    font-size: 0.9rem;
}

.summary-value {
    font-weight: 700;
    color: var(--gray-800);
    font-size: 1.1rem;
}

.summary-value.total {
    color: var(--primary-color);
    font-size: 1.2rem;
}

.cart-item-card {
    border: 1px solid var(--gray-200);
    border-radius: 12px;
    padding: 12px;
    margin-bottom: 12px;
    transition: all 0.2s ease;
    background: var(--white);
}

.cart-item-card:hover {
    box-shadow: var(--shadow-md);
    border-color: var(--primary-light);
}

.cart-item-image {
    width: 60px;
    height: 60px;
    border-radius: 10px;
    overflow: hidden;
    background: var(--gray-100);
    flex-shrink: 0;
}

.cart-item-details {
    flex: 1;
}

.cart-item-title {
    font-weight: 600;
    color: var(--gray-800);
    margin-bottom: 4px;
    font-size: 0.95rem;
}

.cart-item-meta {
    font-size: 0.75rem;
    color: var(--gray-500);
    display: flex;
    gap: 12px;
    flex-wrap: wrap;
}

.cart-item-price {
    font-weight: 600;
    color: var(--primary-color);
}

.stock-badge {
    display: inline-block;
    padding: 2px 8px;
    border-radius: 20px;
    font-size: 0.7rem;
    font-weight: 500;
}

.stock-available {
    background: var(--success-soft);
    color: var(--success-color);
}

.stock-limited {
    background: var(--warning-soft);
    color: var(--warning-color);
}

.stock-out {
    background: var(--danger-soft);
    color: var(--danger-color);
}

/* Quantity Stepper Styles */
.quantity-stepper-wrapper {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 5px;
}

.quantity-stepper {
    display: inline-flex;
    align-items: center;
    gap: 0;
    border: 1px solid var(--gray-200);
    border-radius: 8px;
    background: var(--white);
}

.stepper-btn {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: var(--gray-50);
    border: none;
    color: var(--gray-600);
    cursor: pointer;
    transition: all 0.2s ease;
}

.stepper-btn:hover:not(:disabled) {
    background: var(--primary-soft);
    color: var(--primary-color);
}

.stepper-btn:disabled {
    opacity: 0.5;
    cursor: not-allowed;
}

.stepper-minus {
    border-radius: 8px 0 0 8px;
}

.stepper-plus {
    border-radius: 0 8px 8px 0;
}

.qty-input-cart {
    width: 60px;
    height: 32px;
    text-align: center;
    border: none;
    border-left: 1px solid var(--gray-200);
    border-right: 1px solid var(--gray-200);
    font-size: 0.9rem;
    font-weight: 500;
}

.qty-input-cart:focus {
    outline: none;
    background: var(--gray-50);
}

/* Quick Filter Chips */
.quick-filters {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 10px;
    padding-top: 15px;
    border-top: 1px solid var(--gray-200);
}

.quick-filter-label {
    font-size: 0.85rem;
    color: var(--gray-600);
    font-weight: 500;
}

.quick-filter-chip {
    background: var(--gray-100);
    border: 1px solid var(--gray-200);
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 0.85rem;
    color: var(--gray-700);
    transition: var(--transition);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.quick-filter-chip:hover {
    background: var(--primary-soft);
    border-color: var(--primary-color);
    color: var(--primary-color);
}

.quick-filter-chip i {
    font-size: 0.8rem;
}

.result-info {
    background: var(--gray-50);
    padding: 12px 16px;
    border-radius: 12px;
    border: 1px solid var(--gray-200);
}

.btn-link {
    background: none;
    border: none;
    cursor: pointer;
}

/* Search input dengan icon */
.filter-item input,
.filter-item select {
    transition: all 0.2s ease;
}

.filter-item input:focus,
.filter-item select:focus {
    border-color: var(--primary-color);
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.1);
}

/* Active filter badge */
.active-filter-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: var(--primary-soft);
    color: var(--primary-color);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 0.8rem;
    font-weight: 500;
}

.active-filter-badge i {
    font-size: 0.7rem;
    cursor: pointer;
}

.active-filter-badge i:hover {
    color: var(--danger-color);
}

/* Warning message */
.warning-message {
    background: var(--warning-soft);
    border-left: 3px solid var(--warning-color);
    padding: 10px 15px;
    border-radius: 8px;
    font-size: 0.8rem;
    color: var(--warning-color);
    margin-top: 10px;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* Empty cart state */
.empty-cart-state {
    text-align: center;
    padding: 60px 20px;
}

.empty-cart-icon {
    font-size: 4rem;
    color: var(--gray-300);
    margin-bottom: 20px;
}

.empty-cart-title {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--gray-700);
    margin-bottom: 8px;
}

.empty-cart-text {
    color: var(--gray-500);
    margin-bottom: 20px;
}

/* Animation */
@keyframes slideIn {
    from {
        opacity: 0;
        transform: translateX(20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.cart-item-card {
    animation: slideIn 0.3s ease forwards;
}
/* Responsive untuk popular tools */
@media (max-width: 768px) {
    .popular-badge {
        font-size: 9px;
        padding: 3px 6px;
    }
    
    .tool-stats {
        grid-template-columns: repeat(3, 1fr);
    }
    
    .stat-label {
        font-size: 10px;
    }
    
    .stat-value {
        font-size: 14px;
    }
}

        /* Form Styles */
        .form-label {
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 6px;
            font-size: 0.9rem;
        }

        .form-control, .form-select {
            border: 1px solid var(--gray-200);
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 0.95rem;
            transition: var(--transition);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
        }

        .form-text {
            font-size: 0.8rem;
            color: var(--gray-600);
        }

        /* List Group */
        .list-group-item {
            border-color: var(--gray-200);
            padding: 12px 16px;
        }

        .list-group-item:first-child {
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }

        .list-group-item:last-child {
            border-bottom-right-radius: 8px;
            border-bottom-left-radius: 8px;
        }

        /* Table */
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid var(--gray-200);
        }

        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: var(--gray-100);
            border-bottom: 2px solid var(--gray-200);
            font-weight: 600;
            color: var(--gray-800);
            padding: 12px;
            font-size: 0.9rem;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
            border-color: var(--gray-200);
            font-size: 0.9rem;
        }

        .table tbody tr:hover {
            background: var(--gray-50);
        }

        .table tfoot td {
            background: var(--gray-100);
            padding: 12px;
            font-weight: 600;
        }

        /* Input Group */
        .input-group {
            display: flex;
            align-items: center;
        }

        .input-group .btn-outline-secondary {
            padding: 6px 12px;
            border-radius: 6px;
        }

        .input-group .form-control {
            text-align: center;
            min-width: 60px;
        }

        /* Cart Item Image */
        .cart-item-image {
            width: 50px;
            height: 50px;
            border-radius: 8px;
            overflow: hidden;
            background: var(--gray-100);
        }

        .cart-item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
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
            .tools-grid {
                grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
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
            
            .filter-section {
                grid-template-columns: repeat(2, 1fr);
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
            
            .quick-actions {
                width: 100%;
            }
            
            .btn-primary-custom,
            .btn-success-custom {
                width: 100%;
                justify-content: center;
            }
            
            .filter-section {
                grid-template-columns: 1fr;
            }
            
            .tools-grid {
                grid-template-columns: 1fr;
            }
            
            .tool-stats {
                flex-direction: row;
            }
            
            .tool-actions {
                flex-direction: row;
            }
            
            .modal-dialog {
                margin: 10px;
            }
        }

        @media (max-width: 576px) {
            .page-title h1 {
                font-size: 1.3rem;
            }
            
            .tool-stats {
                flex-direction: column;
                gap: 10px;
            }
            
            .stat-item {
                width: 100%;
                display: flex;
                justify-content: space-between;
                align-items: center;
            }
            
            .stat-label {
                margin-bottom: 0;
            }
            
            .footer-stats {
                flex-direction: column;
                gap: 5px;
            }
        }

        /* Animation Classes */
        .fade-in {
            animation: fadeIn 0.5s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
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
                    <img src="<?= base_url($fotoProfil) ?>" 
                         alt="Foto Profil" 
                         class="sidebar-avatar-img"
                         onerror="handleSidebarAvatarError(this)">
                <?php else: ?>
                    <div class="sidebar-avatar-initials">
                        <?= !empty($namaPeminjam) ? strtoupper(substr($namaPeminjam, 0, 1)) : 'U' ?>
                    </div>
                <?php endif; ?>
            </div>
            <div class="user-info">
                <h3><?= session()->get('peminjam_nama') ?? ($user['nama'] ?? 'User') ?></h3>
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
                <a href="<?= base_url('peminjam/tools') ?>" class="nav-link active" data-tooltip="Daftar Alat">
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
                <h1>Daftar Alat</h1>
                <p>Temukan alat yang ingin Anda pinjam</p>
            </div>
            
            <div class="quick-actions">
                <button type="button" class="btn-primary-custom" onclick="openCart()">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Keranjang 
                    <span id="navCartBadge" style="display: none;">0</span>
                </button>
                <button onclick="submitLoan()" class="btn-success-custom">
                    <i class="fas fa-paper-plane me-2"></i> Ajukan Peminjaman
                </button>
                <button class="btn-outline-secondary" onclick="showHelp()">
                    <i class="fas fa-question-circle"></i>
                </button>
            </div>
        </div>
        
        <!-- Enhanced Filter Section HTML -->
<div class="search-container" data-aos="fade-up">
    <h4>
        <i class="fas fa-sliders-h"></i>
        Filter Pencarian Alat
    </h4>
    
    <form id="filterForm" method="GET" action="<?= base_url('peminjam/tools') ?>">
        <div class="filter-grid">
            <!-- Kata Kunci -->
            <div class="filter-group">
                <label>
                    <i class="fas fa-search"></i>
                    Kata Kunci
                </label>
                <div class="input-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           name="keyword" 
                           id="keyword" 
                           placeholder="Cari nama alat atau kategori..."
                           value="<?= htmlspecialchars($search_params['keyword'] ?? '') ?>"
                           autocomplete="off">
                </div>
            </div>
            
            <!-- Kategori -->
            <div class="filter-group">
                <label>
                    <i class="fas fa-tag"></i>
                    Kategori
                </label>
                <select name="kategori" id="kategori">
                    <option value="all" <?= ($search_params['kategori'] ?? 'all') == 'all' ? 'selected' : '' ?>>
                        Semua Kategori
                    </option>
                    <?php foreach ($kategori_list as $kat): ?>
                        <option value="<?= $kat['id_kategori'] ?>" 
                            <?= ($search_params['kategori'] ?? '') == $kat['id_kategori'] ? 'selected' : '' ?>>
                            <?= htmlspecialchars($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Urutkan -->
            <div class="filter-group">
                <label>
                    <i class="fas fa-sort-amount-down"></i>
                    Urutkan
                </label>
                <select name="sort" id="sort">
                    <?php foreach ($sort_options as $value => $label): ?>
                        <option value="<?= $value ?>" 
                            <?= ($search_params['sort'] ?? 'nama_asc') == $value ? 'selected' : '' ?>>
                            <?= $label ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>
            
            <!-- Tampilkan -->
            <div class="filter-group">
                <label>
                    <i class="fas fa-eye"></i>
                    Tampilkan
                </label>
                <select name="limit" id="limit">
                    <option value="12" <?= ($search_params['limit'] ?? 12) == 12 ? 'selected' : '' ?>>12 Alat</option>
                    <option value="24" <?= ($search_params['limit'] ?? 12) == 24 ? 'selected' : '' ?>>24 Alat</option>
                    <option value="48" <?= ($search_params['limit'] ?? 12) == 48 ? 'selected' : '' ?>>48 Alat</option>
                    <option value="96" <?= ($search_params['limit'] ?? 12) == 96 ? 'selected' : '' ?>>96 Alat</option>
                </select>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="filter-actions">
            <button type="submit" class="btn-search">
                <i class="fas fa-search"></i>
                Terapkan Filter
            </button>
            <button type="button" class="btn-reset" onclick="resetFilter()">
                <i class="fas fa-undo-alt"></i>
                Reset Filter
            </button>
        </div>
        
        <!-- Active Filters Tags (Optional - Menampilkan filter yang sedang aktif) -->
        <?php 
        $active_filters = [];
        if (!empty($search_params['keyword']) && $search_params['keyword'] != '') {
            $active_filters[] = ['type' => 'keyword', 'label' => 'Kata Kunci: ' . htmlspecialchars($search_params['keyword'])];
        }
        if (!empty($search_params['kategori']) && $search_params['kategori'] != 'all') {
            $kategori_nama = '';
            foreach ($kategori_list as $kat) {
                if ($kat['id_kategori'] == $search_params['kategori']) {
                    $kategori_nama = $kat['nama_kategori'];
                    break;
                }
            }
            if ($kategori_nama) {
                $active_filters[] = ['type' => 'kategori', 'label' => 'Kategori: ' . htmlspecialchars($kategori_nama)];
            }
        }
        ?>
        
        <?php if (!empty($active_filters)): ?>
        <div class="active-filters">
            <div class="active-filters-label">
                <i class="fas fa-filter"></i>
                Filter Aktif:
            </div>
            <?php foreach ($active_filters as $filter): ?>
                <div class="filter-tag" data-filter-type="<?= $filter['type'] ?>">
                    <?= $filter['label'] ?>
                    <i class="fas fa-times-circle" onclick="removeFilter('<?= $filter['type'] ?>')"></i>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </form>
</div>


        
        <!-- Tools Grid -->
        <?php if (!empty($alat_list)): ?>
    <div class="tools-grid" data-aos="fade-up">
        <?php foreach ($alat_list as $index => $alat): ?>
            <?php 
            // PERBAIKAN: Stok total dari database (stok yang belum dipinjam + stok rusak)
            $stok_total = $alat['stok'] + 
                         (isset($alat['stok_rusak_ringan']) ? $alat['stok_rusak_ringan'] : 0) +
                         (isset($alat['stok_rusak_berat']) ? $alat['stok_rusak_berat'] : 0);
            
            // PERBAIKAN: Total quantity yang sedang dipinjam (bukan jumlah jenis alat)
            $total_dipinjam = $alat['total_quantity_dipinjam'] ?? 0;
            
            // PERBAIKAN: Stok tersedia = stok - total quantity dipinjam
            $stok_tersedia = $alat['stok'] - $total_dipinjam;
            
            // Cek apakah bisa dipinjam (stok tersedia > 0)
            $canBorrow = $stok_tersedia > 0;
            
            // Status stok untuk tampilan
            $stockStatus = '';
            $stockStatusClass = '';
            
            if ($stok_tersedia <= 0) {
                $stockStatus = 'Habis';
                $stockStatusClass = 'text-danger';
            } elseif ($stok_tersedia <= 3) {
                $stockStatus = 'Stok Terbatas';
                $stockStatusClass = 'text-warning';
            } else {
                $stockStatus = 'Tersedia';
                $stockStatusClass = 'text-success';
            }
            ?>
            
            <div class="tool-card" data-id="<?= $alat['id_alat'] ?>" data-aos="fade-up" data-aos-delay="<?= ($index % 6) * 50 ?>">
                <div class="tool-image">
                    <?php if (!empty($alat['foto_alat'])): ?>
                        <img src="<?= base_url('uploads/foto_alat/' . $alat['foto_alat']) ?>" 
                            alt="<?= $alat['nama_alat'] ?>" 
                            onerror="this.src='data:image/svg+xml;charset=UTF-8,%3Csvg width=\"300\" height=\"200\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Crect width=\"100%25\" height=\"100%25\" fill=\"%234f46e5\"/%3E%3Ctext x=\"50%25\" y=\"50%25\" font-family=\"Arial\" font-size=\"24\" fill=\"white\" text-anchor=\"middle\" dy=\".3em\"%3E<?= substr($alat['nama_alat'], 0, 1) ?>%3C/text%3E%3C/svg%3E'">
                    <?php else: ?>
                        <div class="tool-image-placeholder">
                            <?= strtoupper(substr($alat['nama_alat'], 0, 1)) ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if (!empty($alat['nama_kategori'])): ?>
                        <div class="tool-category">
                            <?= $alat['nama_kategori'] ?>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="tool-info">
                    <div class="tool-title">
                        <span><?= $alat['nama_alat'] ?></span>
                        <span class="tool-code">#ALT<?= str_pad($alat['id_alat'], 4, '0', STR_PAD_LEFT) ?></span>
                    </div>
                    
                    <div class="tool-stats">
                        <div class="stat-item">
                            <div class="stat-label">Tersedia</div>
                            <div class="stat-value available"><?= $alat['stok'] ?></div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-label">Dipinjam</div>
                            <div class="stat-value borrowed"><?= $total_dipinjam ?></div>
                        </div>
                    </div>
                    
                    <div class="tool-actions">
                        <button type="button" 
                                class="btn-detail"
                                onclick="showToolDetail(<?= $alat['id_alat'] ?>)">
                            <i class="fas fa-info-circle"></i> Detail
                        </button>
                        
                        <button type="button" 
                                class="btn-borrow"
                                onclick="addToCart(<?= $alat['id_alat'] ?>, <?= $stok_tersedia ?>)"
                                <?= !$canBorrow ? 'disabled' : '' ?>>
                            <i class="fas fa-cart-plus"></i>
                            <?= $canBorrow ? 'Pinjam' : 'Habis' ?>
                        </button>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php else: ?>
    <div class="content-card" data-aos="fade-up">
        <div class="card-body empty-state">
            <i class="fas fa-search"></i>
            <h4>Tidak ada alat ditemukan</h4>
            <p>Coba gunakan kata kunci lain atau reset filter pencarian</p>
            <button onclick="resetSearch()" class="btn-primary-custom">
                <i class="fas fa-redo me-2"></i>Reset Pencarian
            </button>
        </div>
    </div>
<?php endif; ?>
        
        <!-- Popular Tools Section -->
        <?php 
        $toolsModel = new \App\Models\Peminjam\Tools_model();
        $popularTools = $toolsModel->getPopularTools(6);
        ?>
        
        <?php if (!empty($popularTools)): ?>
    <div class="content-card" data-aos="fade-up">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-fire" style="color: var(--warning-color);"></i>
                Alat Populer
            </h3>
            <span class="badge-count"><?= count($popularTools) ?> alat</span>
        </div>
        <div class="card-body">
            <div class="tools-grid">
                <?php foreach ($popularTools as $index => $tool): ?>
                    <?php 
                    // PERBAIKAN: Stok total dari database
                    $stok_total = $tool['stok'];
                    
                    // PERBAIKAN: Total quantity yang sedang dipinjam (bukan jumlah jenis alat)
                    $total_dipinjam = $tool['total_quantity_dipinjam'] ?? 0;
                    
                    // PERBAIKAN: Stok tersedia = stok - total quantity dipinjam
                    $stok_tersedia = $stok_total - $total_dipinjam;
                    
                    // Total peminjaman (popularitas)
                    $total_peminjaman = $tool['total_quantity_pinjam'] ?? 0;
                    
                    // Cek apakah bisa dipinjam
                    $canBorrow = $stok_tersedia > 0;
                    
                    // Status stok
                    $stockStatusClass = '';
                    if ($stok_tersedia <= 0) {
                        $stockStatusClass = 'text-danger';
                    } elseif ($stok_tersedia <= 3) {
                        $stockStatusClass = 'text-warning';
                    } else {
                        $stockStatusClass = 'text-success';
                    }
                    ?>
                    
                    <div class="tool-card popular-tool-card" data-aos="fade-up" data-aos-delay="<?= ($index % 3) * 50 ?>">
                        <div class="tool-image">
                            <?php if (!empty($tool['foto_alat'])): ?>
                                <img src="<?= base_url('uploads/foto_alat/' . $tool['foto_alat']) ?>" 
                                    alt="<?= htmlspecialchars($tool['nama_alat'], ENT_QUOTES) ?>"
                                    onerror="this.src='data:image/svg+xml;charset=UTF-8,%3Csvg width=\"300\" height=\"200\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Crect width=\"100%25\" height=\"100%25\" fill=\"%234f46e5\"/%3E%3Ctext x=\"50%25\" y=\"50%25\" font-family=\"Arial\" font-size=\"24\" fill=\"white\" text-anchor=\"middle\" dy=\".3em\"%3E<?= strtoupper(substr($tool['nama_alat'], 0, 1)) ?>%3C/text%3E%3C/svg%3E'">
                            <?php else: ?>
                                <div class="tool-image-placeholder">
                                    <?= strtoupper(substr($tool['nama_alat'], 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                            
                            <?php if (!empty($tool['nama_kategori'])): ?>
                                <div class="tool-category">
                                    <?= $tool['nama_kategori'] ?>
                                </div>
                            <?php endif; ?>
                            
                            <!-- Badge popularitas -->
                            <div class="popular-badge">
                                <i class="fas fa-chart-line"></i>
                                <?= $total_peminjaman ?>x dipinjam
                            </div>
                        </div>
                        
                        <div class="tool-info">
                            <div class="tool-title">
                                <span><?= $tool['nama_alat'] ?></span>
                                <span class="badge-popular">
                                    <i class="fas fa-fire"></i> Populer
                                </span>
                            </div>
                            
                            <!-- Statistik peminjaman -->
                            <div class="tool-stats-popular">
                                <div class="stat-item-popular">
                                    <i class="fas fa-chart-simple"></i>
                                    <span>Total dipinjam: <strong><?= $total_peminjaman ?></strong> unit</span>
                                </div>
                            </div>
                            
                            <div class="tool-stats">
                                <div class="stat-item">
                                    <div class="stat-label">
                                        <i class="fas fa-box"></i> Tersedia
                                    </div>
                                    <div class="stat-value available"><?= $stok_total ?></div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-label">
                                        <i class="fas fa-hand-holding"></i> Dipinjam
                                    </div>
                                    <div class="stat-value borrowed"><?= $total_dipinjam ?></div>
                                </div>
                            </div>
                            
                            <!-- Peringatan stok terbatas -->
                            <?php if ($stok_tersedia > 0 && $stok_tersedia <= 3): ?>
                                <div class="stock-warning-popular">
                                    <i class="fas fa-exclamation-triangle"></i>
                                    Sisa <?= $stok_tersedia ?> unit!
                                </div>
                            <?php endif; ?>
                            
                            <!-- Progress bar popularitas -->
                            <div class="popularity-bar">
                                <div class="popularity-label">
                                    <span>Popularitas</span>
                                    <span><?= $total_peminjaman ?> peminjaman</span>
                                </div>
                                <div class="progress">
                                    <div class="progress-bar" 
                                         role="progressbar" 
                                         style="width: <?= min(100, ($total_peminjaman / 20) * 100) ?>%"
                                         aria-valuenow="<?= $total_peminjaman ?>" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                </div>
                            </div>
                            
                            <div class="tool-actions">
                                <button type="button" 
                                        class="btn-detail"
                                        onclick="showToolDetail(<?= $tool['id_alat'] ?>)">
                                    <i class="fas fa-info-circle"></i> Detail
                                </button>
                                
                                <button type="button" class="btn-borrow <?= !$canBorrow ? 'disabled' : '' ?>"
                                        onclick="addToCart(<?= $tool['id_alat'] ?>, <?= $stok_tersedia ?>)"
                                        <?= !$canBorrow ? 'disabled' : '' ?>
                                        title="<?= !$canBorrow ? 'Stok tidak tersedia' : 'Tambahkan ke keranjang' ?>">
                                    <i class="fas fa-cart-plus"></i>
                                    <?= $canBorrow ? 'Pinjam' : 'Habis' ?>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-tools me-1" style="color: var(--primary-color);"></i> <?= $total_alat ?? 0 ?> Alat</span>
                <span><i class="fas fa-shopping-cart me-1" style="color: var(--success-color);"></i> <span id="footerCartCount">0</span> di Keranjang</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
        </div>
    </div>
    
    <!-- Modal Detail Alat -->
    <div class="modal fade" id="toolDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-tools me-2"></i>
                        <span id="modalToolTitle">Detail Alat</span>
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="tool-detail-image">
                                <div id="modalToolImage">
                                    <div class="tool-detail-image-placeholder">
                                        <i class="fas fa-tools"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-hashtag"></i> Kode Alat</div>
                                <div class="detail-value" id="modalToolCode">-</div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-toolbox"></i> Nama Alat</div>
                                <div class="detail-value" id="modalToolName">-</div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-tag"></i> Kategori</div>
                                <div class="detail-value" id="modalToolCategory">-</div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-heart"></i> Kondisi</div>
                                <div class="detail-value">
                                    <span id="modalToolCondition" class="kondisi-badge kondisi-baik">-</span>
                                </div>
                            </div>
                            
                            <div class="detail-item">
                                <div class="detail-label"><i class="fas fa-chart-bar"></i> Status Stok</div>
                                <div class="detail-value">
                                    <div class="d-flex justify-content-between">
                                        <span>Total: <strong id="modalToolStock">0</strong></span>
                                        <span>Dipinjam: <strong id="modalToolBorrowed">0</strong></span>
                                        <span>Tersedia: <strong id="modalToolAvailable" class="text-success">0</strong></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-2"></i>Tutup
                    </button>
                    <button type="button" class="btn-primary-custom" id="modalBorrowBtn" onclick="addToCartFromModal()">
                        <i class="fas fa-cart-plus me-2"></i>Tambah ke Keranjang
                    </button>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Modal Keranjang Peminjaman - VERSI SEMPURNA -->
<div class="modal fade" id="cartModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-shopping-cart me-2"></i>
                    Keranjang Peminjaman
                    <span class="cart-badge ms-2" id="cartItemCountBadge">0</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="cartContent">
                    <div class="text-center py-5">
                        <div class="spinner-border text-primary" role="status">
                            <span class="visually-hidden">Memuat...</span>
                        </div>
                        <p class="mt-3">Memuat keranjang...</p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <div class="d-flex justify-content-end align-items-center w-100 flex-wrap gap-2">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Tutup
                        </button>
                        <button type="button" class="btn-success-custom" id="submitLoanBtn" onclick="submitLoanForm()">
                            <i class="fas fa-paper-plane me-2"></i>Ajukan Peminjaman
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
    
    <!-- Modal Form Peminjaman -->
    <div class="modal fade" id="loanModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-clipboard-list me-2"></i>
                        Form Pengajuan Peminjaman
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="loanForm" onsubmit="processLoan(event)">
                    <div class="modal-body">
                        <div class="alert alert-info" style="background: var(--info-soft); border-color: var(--info-soft); color: var(--info-color);">
                            <i class="fas fa-info-circle me-2"></i>
                            Anda akan mengajukan peminjaman untuk alat-alat di keranjang
                        </div>
                        
                        <div class="mb-4">
                            <h6 style="color: var(--gray-800); margin-bottom: 15px; display: flex; align-items: center; gap: 8px;">
                                <i class="fas fa-tools" style="color: var(--primary-color);"></i>
                                Alat yang akan dipinjam:
                            </h6>
                            <div id="loanItemsList" class="border rounded p-3" style="max-height: 200px; overflow-y: auto; background: var(--gray-50);">
                                <!-- Items will be loaded here -->
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_pinjam" class="form-label">
                                    <i class="fas fa-calendar-alt me-2" style="color: var(--primary-color);"></i>
                                    Tanggal Pinjam *
                                </label>
                                <input type="date" class="form-control" id="tanggal_pinjam" name="tanggal_pinjam" required 
                                       onchange="updateTanggalKembali()">
                                <div class="form-text">Tanggal mulai peminjaman</div>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_kembali" class="form-label">
                                    <i class="fas fa-calendar-check me-2" style="color: var(--primary-color);"></i>
                                    Tanggal Harus Kembali *
                                </label>
                                <input type="date" class="form-control" id="tanggal_kembali" name="tanggal_kembali" required 
                                       readonly style="background-color: var(--gray-100);">
                                <div class="form-text">
                                    <i class="fas fa-lock me-1"></i>Otomatis 3 hari dari tanggal pinjam
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="keterangan" class="form-label">
                                <i class="fas fa-sticky-note me-2" style="color: var(--primary-color);"></i>
                                Keterangan (Opsional)
                            </label>
                            <textarea class="form-control" id="keterangan" name="keterangan" rows="3" placeholder="Tujuan peminjaman, catatan khusus, dll..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-outline-secondary" data-bs-dismiss="modal">
                            <i class="fas fa-times me-2"></i>Batal
                        </button>
                        <button type="submit" class="btn-primary-custom">
                            <i class="fas fa-paper-plane me-2"></i>Ajukan Peminjaman
                        </button>
                    </div>
                </form>
            </div>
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

// Handle sidebar avatar image loading error
function handleSidebarAvatarError(img) {
    const avatarContainer = img.closest('.user-avatar-sidebar');
    const namaPeminjam = '<?= session()->get("peminjam_nama") ?? ($user["nama"] ?? "User") ?>';
    const initial = namaPeminjam ? namaPeminjam.charAt(0).toUpperCase() : 'U';
    
    // Replace with initials
    avatarContainer.innerHTML = `<div class="sidebar-avatar-initials">${initial}</div>`;
}

// Update sidebar avatar when profile photo changes
function updateSidebarAvatar(imageSrc) {
    const sidebarAvatar = document.querySelector('.user-avatar-sidebar');
    const namaPeminjam = '<?= session()->get("peminjam_nama") ?? ($user["nama"] ?? "User") ?>';
    const initial = namaPeminjam ? namaPeminjam.charAt(0).toUpperCase() : 'U';
    
    if (imageSrc) {
        sidebarAvatar.innerHTML = `<img src="${imageSrc}" alt="Foto Profil" class="sidebar-avatar-img" onerror="handleSidebarAvatarError(this)">`;
    } else {
        sidebarAvatar.innerHTML = `<div class="sidebar-avatar-initials">${initial}</div>`;
    }
    
    // Add animation
    sidebarAvatar.style.transform = 'scale(1.1)';
    setTimeout(() => {
        sidebarAvatar.style.transform = 'scale(1)';
    }, 300);
}

// Cart management object
let cart = {
    items_count: 0,
    total_quantity: 0,
    items: []
};

// ============================================
// QUANTITY STEPPER QUEUE (UNTUK MENCEGAH LAG)
// ============================================
let updateQueue = {};
let updateTimeouts = {};

$(document).ready(function() {
    // Sidebar toggle functionality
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
    
    // Highlight active nav item
    function highlightActiveNav() {
        const currentPath = window.location.pathname;
        $('.nav-link').each(function() {
            const linkPath = $(this).attr('href');
            if (currentPath.includes('peminjam/tools') && linkPath.includes('peminjam/tools')) {
                $(this).addClass('active');
            } else {
                $(this).removeClass('active');
            }
        });
    }
    
    highlightActiveNav();
    // Load cart count on page load
    loadCartCount();
    
    // Auto update time in footer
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
    
    // Pastikan tanggal kembali selalu readonly dan tidak bisa diubah
    $(document).on('focus', '#tanggal_kembali', function() {
        $(this).blur();
    });
    
    // Validasi tambahan saat form disubmit
    $(document).on('submit', '#loanForm', function(e) {
        const tanggalPinjam = $('#tanggal_pinjam').val();
        const tanggalKembali = $('#tanggal_kembali').val();
        
        if (tanggalPinjam && tanggalKembali) {
            const pinjamDate = new Date(tanggalPinjam);
            const kembaliDate = new Date(tanggalKembali);
            
            // Hitung selisih hari
            const diffTime = kembaliDate - pinjamDate;
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
            
            // Jika tidak tepat 3 hari, perbaiki otomatis
            if (diffDays !== 3) {
                e.preventDefault();
                updateTanggalKembali();
                
                Swal.fire({
                    icon: 'warning',
                    title: 'Tanggal Disesuaikan',
                    text: 'Tanggal kembali otomatis diatur menjadi 3 hari dari tanggal pinjam',
                    confirmButtonColor: '#4f46e5',
                    timer: 2000
                });
                
                return false;
            }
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

// Load cart count
function loadCartCount() {
    fetch('<?= base_url('peminjam/cart/count') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartBadge(data.data);
            }
        });
}

// Update cart badge
function updateCartBadge(cartData) {
    const navBadge = $('#navCartBadge');
    const footerCartCount = $('#footerCartCount');
    
    if (cartData.items_count > 0) {
        navBadge.text(cartData.items_count).show();
        footerCartCount.text(cartData.items_count);
    } else {
        navBadge.hide();
        footerCartCount.text('0');
    }
}

// Show tool detail modal
function showToolDetail(toolId) {
    // Show loading
    $('#modalToolTitle').html('<i class="fas fa-spinner fa-spin me-2"></i>Memuat...');
    
    // Fetch tool details via AJAX
    fetch(`<?= base_url('peminjam/tools/detail/') ?>${toolId}`)
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const tool = data.data;
                
                // Update modal content
                $('#modalToolTitle').text(tool.nama_alat);
                $('#modalToolCode').text(`#ALT${tool.id_alat.toString().padStart(4, '0')}`);
                $('#modalToolName').text(tool.nama_alat);
                $('#modalToolCategory').text(tool.nama_kategori || '-');

                
                // Update condition badge
                const conditionBadge = $('#modalToolCondition');
                conditionBadge.removeClass('kondisi-baik kondisi-rusak');
                if (tool.kondisi === 'baik') {
                    conditionBadge.addClass('kondisi-baik').text('Baik');
                } else {
                    conditionBadge.addClass('kondisi-rusak').text(tool.kondisi.replace('_', ' '));
                }
                
                // Update stock info
                const borrowed = tool.total_quantity_dipinjam || 0;
                const stok_total = tool.stok;
                const available = stok_total - borrowed;
                $('#modalToolStock').text(stok_total);
                $('#modalToolBorrowed').text(borrowed);
                $('#modalToolAvailable').text(available);
                
                // Update image
                const imageContainer = $('#modalToolImage');
                if (tool.foto_alat) {
                    imageContainer.html(`
                        <img src="<?= base_url('uploads/foto_alat/') ?>${tool.foto_alat}" 
                             alt="${tool.nama_alat}" 
                             class="img-fluid rounded"
                             onerror="this.src='data:image/svg+xml;charset=UTF-8,%3Csvg width=\"300\" height=\"200\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Crect width=\"100%25\" height=\"100%25\" fill=\"%234f46e5\"/%3E%3Ctext x=\"50%25\" y=\"50%25\" font-family=\"Arial\" font-size=\"24\" fill=\"white\" text-anchor=\"middle\" dy=\".3em\"%3E${tool.nama_alat.charAt(0)}%3C/text%3E%3C/svg%3E'">
                        `);
                } else {
                    imageContainer.html(`
                        <div class="tool-detail-image-placeholder">
                            <i class="fas fa-tools"></i>
                        </div>
                    `);
                }
                
                // Update borrow button
                const borrowBtn = $('#modalBorrowBtn');
                borrowBtn.data('tool-id', tool.id_alat);
                if (available <= 0) {
                    borrowBtn.prop('disabled', true).html('<i class="fas fa-ban me-2"></i>Stok Habis');
                } else {
                    borrowBtn.prop('disabled', false).html('<i class="fas fa-cart-plus me-2"></i>Tambah ke Keranjang');
                }
                
                // Show modal
                const modal = new bootstrap.Modal(document.getElementById('toolDetailModal'));
                modal.show();
            } else {
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: data.message || 'Gagal memuat detail alat',
                    confirmButtonColor: '#4f46e5'
                });
            }
        })
        .catch(error => {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Terjadi kesalahan saat memuat data',
                confirmButtonColor: '#4f46e5'
            });
        });
}

// ESCAPE HTML UNTUK KEAMANAN
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// ============================================
// UPDATE CART QUANTITY (TANPA LAG)
// ============================================
function updateCartQuantity(toolId, newQuantity) {
    // Validasi input
    if (isNaN(newQuantity) || newQuantity < 1) {
        newQuantity = 1;
    }
    
    // Cari elemen input dan max quantity
    const row = $(`#cart-row-${toolId}`);
    const inputElement = row.find('.qty-input');
    const maxQty = parseInt(inputElement.attr('max')) || 999;
    
    // Batasi quantity dengan stok tersedia
    if (newQuantity > maxQty) {
        newQuantity = maxQty;
        Swal.fire({
            icon: 'warning',
            title: 'Melebihi Stok!',
            text: `Stok tersedia hanya ${maxQty} item`,
            timer: 1500,
            showConfirmButton: false
        });
    }
    
    // Update tampilan input terlebih dahulu (untuk responsivitas instan)
    inputElement.val(newQuantity);
    
    // Simpan ke queue untuk menghindari terlalu banyak request
    if (updateQueue[toolId]) {
        clearTimeout(updateTimeouts[toolId]);
    }
    
    updateQueue[toolId] = newQuantity;
    
    // Debounce: tunggu 300ms setelah user selesai klik/ketik
    updateTimeouts[toolId] = setTimeout(() => {
        const finalQuantity = updateQueue[toolId];
        
        // Kirim request ke server
        fetch('<?= base_url('peminjam/cart/update') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `tool_id=${toolId}&quantity=${finalQuantity}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Update badge
                if (data.data) {
                    updateCartBadge(data.data);
                }
                // Refresh cart content ringan
                refreshCartContentLight();
            } else {
                // Jika gagal, reload cart untuk reset ke nilai yang benar
                refreshCartContent();
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            refreshCartContent();
        });
        
        delete updateQueue[toolId];
        delete updateTimeouts[toolId];
    }, 300);
}

// Refresh cart content ringan (hanya update badge dan total)
function refreshCartContentLight() {
    fetch('<?= base_url('peminjam/cart') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateCartBadge(data.data);
                // Update total di footer modal jika modal terbuka
                if ($('#cartModal').hasClass('show')) {
                    const totalItems = data.data.total_items;
                    const totalQuantity = data.data.total_quantity;
                    $('#cartModal .modal-footer strong').html(`Total: ${totalItems} alat, ${totalQuantity} item`);
                }
            }
        });
}

// Refresh cart content lengkap
function refreshCartContent() {
    fetch('<?= base_url('peminjam/cart') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderCartContent(data.data);
                cart = data.data;
                updateCartBadge(data.data);
            }
        });
}

// ============================================
// RENDER CART CONTENT (DENGAN STEPPER YANG RESPONSIF)
// ============================================
function renderCartContent(cartData) {
    const cartContent = $('#cartContent');
    
    if (!cartData || cartData.total_items === 0) {
        cartContent.html(`
            <div class="empty-cart-state">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h4 class="empty-cart-title">Keranjang Kosong</h4>
                <p class="empty-cart-text">Belum ada alat yang ditambahkan ke keranjang</p>
                <button class="btn-primary-custom" onclick="$('#cartModal').modal('hide');">
                    <i class="fas fa-search me-2"></i>Lihat Daftar Alat
                </button>
            </div>
        `);
        $('#clearCartBtn').prop('disabled', true);
        $('#submitLoanBtn').prop('disabled', true);
        $('#cartItemCountBadge').text('0');
        return;
    }
    
    // Update badge
    $('#cartItemCountBadge').text(cartData.total_items);
    
    let html = `
        <!-- Ringkasan Keranjang -->
        <div class="cart-summary">
            <div class="summary-item">
                <span class="summary-label">
                    <i class="fas fa-boxes me-1"></i> Jumlah Alat
                </span>
                <span class="summary-value">${cartData.total_items} alat</span>
            </div>
            <div class="summary-item">
                <span class="summary-label">
                    <i class="fas fa-layer-group me-1"></i> Total Item
                </span>
                <span class="summary-value">${cartData.total_quantity} unit</span>
            </div>
        </div>
        
        <!-- Daftar Item Keranjang -->
        <div class="cart-items-list">
    `;
    
    cartData.items.forEach(item => {
        const namaAlat = escapeHtml(item.nama_alat);
        const kategori = escapeHtml(item.kategori);
        const stockStatus = item.available <= 0 ? 'Habis' : (item.available <= 3 ? 'Terbatas' : 'Tersedia');
        const stockClass = item.available <= 0 ? 'stock-out' : (item.available <= 3 ? 'stock-limited' : 'stock-available');
        
        html += `
            <div class="cart-item-card" id="cart-item-${item.id_alat}" data-id="${item.id_alat}">
                <div class="d-flex gap-3">
                    <div class="cart-item-image">
                        ${item.foto_alat ? 
                            `<img src="<?= base_url('uploads/foto_alat/') ?>${item.foto_alat}" 
                                alt="${namaAlat}"
                                style="width: 100%; height: 100%; object-fit: cover;"
                                onerror="this.outerHTML='<div class=\\'d-flex align-items-center justify-content-center h-100 bg-primary-soft\\'><i class=\\'fas fa-tools text-primary\\'></i></div>'">` :
                            `<div class="d-flex align-items-center justify-content-center h-100 bg-primary-soft">
                                <i class="fas fa-tools text-primary"></i>
                            </div>`
                        }
                    </div>
                    
                    <div class="cart-item-details">
                        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                            <div>
                                <div class="cart-item-title">${namaAlat}</div>
                                <div class="cart-item-meta">
                                    <span><i class="fas fa-tag"></i> ${item.kode_alat}</span>
                                    <span><i class="fas fa-folder"></i> ${kategori}</span>
                                </div>
                            </div>
                            <button class="btn-outline-secondary btn-sm-custom" onclick="removeFromCart(${item.id_alat})" style="padding: 5px 10px;">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center mt-2 flex-wrap gap-2">
                            <div>
                                <span class="stock-badge ${stockClass}">
                                    <i class="fas ${item.available <= 0 ? 'fa-times-circle' : (item.available <= 3 ? 'fa-exclamation-triangle' : 'fa-check-circle')} me-1"></i>
                                    ${stockStatus}: ${item.available} tersisa
                                </span>
                            </div>
                            
                            <div class="quantity-stepper-wrapper">
                                <div class="quantity-stepper">
                                    <button class="stepper-btn stepper-minus" 
                                            onclick="updateCartQuantitySync(${item.id_alat}, 'decrement')"
                                            ${item.quantity <= 1 ? 'disabled' : ''}>
                                        <i class="fas fa-minus"></i>
                                    </button>
                                    <input type="text" 
                                           class="qty-input-cart" 
                                           id="qty-${item.id_alat}"
                                           value="${item.quantity}"
                                           data-id="${item.id_alat}"
                                           data-max="${item.max_quantity}"
                                           readonly>
                                    <button class="stepper-btn stepper-plus" 
                                            onclick="updateCartQuantitySync(${item.id_alat}, 'increment')"
                                            ${item.quantity >= item.max_quantity ? 'disabled' : ''}>
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                                <small class="text-muted">Maks: ${item.max_quantity}</small>
                            </div>
                        </div>
                        
                        ${item.available <= 3 && item.available > 0 ? `
                            <div class="warning-message">
                                <i class="fas fa-exclamation-triangle"></i>
                                Stok terbatas! Segera ajukan peminjaman.
                            </div>
                        ` : ''}
                    </div>
                </div>
            </div>
        `;
    });
    
    html += `</div>`;
    cartContent.html(html);
    
    $('#clearCartBtn').prop('disabled', false);
    $('#submitLoanBtn').prop('disabled', false);
}

// ============================================
// UPDATE CART QUANTITY SYNC (TANPA LAG)
// ============================================
let pendingCartUpdates = {};

function updateCartQuantitySync(toolId, action) {
    const input = $(`#qty-${toolId}`);
    let currentVal = parseInt(input.val()) || 1;
    const maxVal = parseInt(input.data('max')) || 999;
    
    let newVal = currentVal;
    if (action === 'increment') {
        newVal = currentVal + 1;
    } else if (action === 'decrement') {
        newVal = currentVal - 1;
    }
    
    if (newVal < 1) newVal = 1;
    if (newVal > maxVal) {
        Swal.fire({
            icon: 'warning',
            title: 'Melebihi Stok!',
            text: `Stok tersedia hanya ${maxVal} item`,
            timer: 1500,
            showConfirmButton: false
        });
        return;
    }
    
    // Update UI immediately
    input.val(newVal);
    
    // Update button states
    const minusBtn = $(`#cart-item-${toolId} .stepper-minus`);
    const plusBtn = $(`#cart-item-${toolId} .stepper-plus`);
    minusBtn.prop('disabled', newVal <= 1);
    plusBtn.prop('disabled', newVal >= maxVal);
    
    // Debounce API call
    if (pendingCartUpdates[toolId]) {
        clearTimeout(pendingCartUpdates[toolId]);
    }
    
    pendingCartUpdates[toolId] = setTimeout(() => {
        fetch('<?= base_url('peminjam/cart/update') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
            },
            body: `tool_id=${toolId}&quantity=${newVal}`
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                if (data.data) {
                    updateCartBadge(data.data);
                }
                // Refresh cart content
                refreshCartContent();
            } else {
                // Revert on error
                input.val(currentVal);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: data.message,
                    timer: 1500,
                    showConfirmButton: false
                });
            }
        })
        .catch(error => {
            console.error('Error:', error);
            input.val(currentVal);
        });
        delete pendingCartUpdates[toolId];
    }, 300);
}

// Add to cart function (DIPERBAIKI - default quantity = 1)
function addToCart(toolId, maxStock = null) {
    // PERBAIKAN: Selalu tambah 1, bukan quantity dari parameter
    let quantity = 1;
    
    // Jika maxStock dikirim, gunakan untuk validasi
    if (maxStock && maxStock < quantity) {
        Swal.fire({
            icon: 'warning',
            title: 'Stok Tidak Cukup',
            text: `Stok tersedia hanya ${maxStock} item`,
            confirmButtonColor: '#4f46e5'
        });
        return;
    }
    
    fetch('<?= base_url('peminjam/cart/add') ?>', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `tool_id=${toolId}&quantity=${quantity}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            let message = 'Alat berhasil ditambahkan ke keranjang';
            if (data.data && data.data.current_quantity) {
                message = `Berhasil ditambahkan! (${data.data.current_quantity} item di keranjang)`;
            }
            
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: message,
                timer: 1500,
                showConfirmButton: false
            });
            
            // Update cart badge
            loadCartCount();
            
            // Jika keranjang sedang terbuka, refresh kontennya
            if ($('#cartModal').hasClass('show')) {
                refreshCartContent();
            }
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
        console.error('Error:', error);
        Swal.fire({
            icon: 'error',
            title: 'Error!',
            text: 'Terjadi kesalahan saat menambah ke keranjang',
            confirmButtonColor: '#4f46e5'
        });
    });
}
// Add to cart from modal
function addToCartFromModal() {
    const toolId = $('#modalBorrowBtn').data('tool-id');
    const availableStock = parseInt($('#modalToolAvailable').text()) || 0;
    
    if (toolId) {
        if (availableStock <= 0) {
            Swal.fire({
                icon: 'warning',
                title: 'Stok Habis',
                text: 'Maaf, stok alat ini sedang habis',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }
        // PERBAIKAN: Kirim availableStock sebagai maxStock
        addToCart(toolId, availableStock);
        // Close modal
        bootstrap.Modal.getInstance(document.getElementById('toolDetailModal')).hide();
    }
}

// Open cart modal (VERSION SEMPURNA)
function openCart() {
    const modal = new bootstrap.Modal(document.getElementById('cartModal'));
    
    // Tampilkan loading state
    $('#cartContent').html(`
        <div class="text-center py-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Memuat...</span>
            </div>
            <p class="mt-3">Memuat keranjang...</p>
        </div>
    `);
    
    modal.show();
    
    // Load cart content
    fetch('<?= base_url('peminjam/cart') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderCartContent(data.data);
                cart = data.data;
                updateCartBadge(data.data);
            } else {
                $('#cartContent').html(`
                    <div class="text-center py-5 text-danger">
                        <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                        <p>Gagal memuat keranjang</p>
                        <button class="btn-primary-custom mt-2" onclick="openCart()">
                            <i class="fas fa-redo me-2"></i>Coba Lagi
                        </button>
                    </div>
                `);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            $('#cartContent').html(`
                <div class="text-center py-5 text-danger">
                    <i class="fas fa-exclamation-circle fa-3x mb-3"></i>
                    <p>Terjadi kesalahan</p>
                    <button class="btn-primary-custom mt-2" onclick="openCart()">
                        <i class="fas fa-redo me-2"></i>Coba Lagi
                    </button>
                </div>
            `);
        });
}

// Remove from cart
function removeFromCart(toolId) {
    Swal.fire({
        title: 'Hapus dari keranjang?',
        text: 'Alat akan dihapus dari keranjang',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#ef4444',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            fetch(`<?= base_url('peminjam/cart/remove/') ?>${toolId}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        // Remove row from table
                        $(`#cart-row-${toolId}`).remove();
                        
                        // Reload cart data
                        fetch('<?= base_url('peminjam/cart') ?>')
                            .then(response => response.json())
                            .then(cartData => {
                                if (cartData.success) {
                                    if (cartData.data.total_items === 0) {
                                        renderCartContent(cartData.data);
                                    }
                                    cart = cartData.data;
                                    updateCartBadge(cartData.data);
                                }
                            });
                        
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: 'Alat dihapus dari keranjang',
                            timer: 1500,
                            showConfirmButton: false
                        });
                    }
                });
        }
    });
}

// Submit loan form modal
function submitLoanForm() {
    // Close cart modal
    $('#cartModal').modal('hide');
    
    // Check if cart is empty
    if (cart.total_items === 0) {
        Swal.fire({
            icon: 'warning',
            title: 'Keranjang Kosong',
            text: 'Tambahkan alat terlebih dahulu ke keranjang',
            confirmButtonColor: '#4f46e5'
        });
        return;
    }
    
    // Load cart items for loan form
    fetch('<?= base_url('peminjam/cart') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.total_items > 0) {
                // Set default dates with auto 3 days
                const today = new Date().toISOString().split('T')[0];
                const nextWeek = new Date();
                nextWeek.setDate(nextWeek.getDate() + 3);
                const nextWeekStr = nextWeek.toISOString().split('T')[0];
                
                $('#tanggal_pinjam').val(today);
                $('#tanggal_kembali').val(nextWeekStr);
                
                // Set minimal date to today
                $('#tanggal_pinjam').attr('min', today);
                
                // Populate items list
                let itemsHtml = '<ul class="list-group list-group-flush">';
                data.data.items.forEach(item => {
                    itemsHtml += `
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <div>
                                <strong>${escapeHtml(item.nama_alat)}</strong>
                                <br>
                                <small class="text-muted">${item.kode_alat}</small>
                            </div>
                            <span class="badge" style="background: var(--primary-soft); color: var(--primary-color); padding: 6px 12px; border-radius: 20px;">${item.quantity} item</span>
                        </li>
                    `;
                });
                itemsHtml += '</ul>';
                $('#loanItemsList').html(itemsHtml);
                
                // Show loan modal
                const modal = new bootstrap.Modal(document.getElementById('loanModal'));
                modal.show();
            }
        });
}

// ============================================
// FUNGSI UNTUK FORM PEMINJAMAN (TANGGAL OTOMATIS)
// ============================================

// Fungsi untuk mengupdate tanggal kembali otomatis 3 hari setelah tanggal pinjam
function updateTanggalKembali() {
    const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
    const tanggalKembali = document.getElementById('tanggal_kembali');
    
    if (tanggalPinjam) {
        // Buat objek Date dari tanggal pinjam
        const date = new Date(tanggalPinjam);
        
        // Tambah 3 hari
        date.setDate(date.getDate() + 3);
        
        // Format kembali ke YYYY-MM-DD
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        
        // Set nilai tanggal kembali
        tanggalKembali.value = `${year}-${month}-${day}`;
    }
}

// Fungsi validasi tambahan untuk tanggal pinjam
function validateTanggalPinjam(tanggal) {
    const selectedDate = new Date(tanggal);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        Swal.fire({
            icon: 'error',
            title: 'Tanggal tidak valid',
            text: 'Tanggal pinjam tidak boleh kurang dari hari ini',
            confirmButtonColor: '#4f46e5'
        });
        
        // Reset ke hari ini
        document.getElementById('tanggal_pinjam').value = today.toISOString().split('T')[0];
        updateTanggalKembali();
        return false;
    }
    return true;
}

// Process loan submission with auto date validation
function processLoan(event) {
    event.preventDefault();
    
    // Validasi tanggal pinjam
    const tanggalPinjam = document.getElementById('tanggal_pinjam').value;
    const tanggalKembali = document.getElementById('tanggal_kembali').value;
    
    if (!tanggalPinjam) {
        Swal.fire({
            icon: 'error',
            title: 'Tanggal tidak valid',
            text: 'Silakan pilih tanggal pinjam',
            confirmButtonColor: '#4f46e5'
        });
        return;
    }
    
    // Validasi tanggal pinjam tidak kurang dari hari ini
    const selectedDate = new Date(tanggalPinjam);
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    
    if (selectedDate < today) {
        Swal.fire({
            icon: 'error',
            title: 'Tanggal tidak valid',
            text: 'Tanggal pinjam tidak boleh kurang dari hari ini',
            confirmButtonColor: '#4f46e5'
        });
        return;
    }
    
    // Validasi otomatis bahwa tanggal kembali adalah 3 hari setelah tanggal pinjam
    const pinjamDate = new Date(tanggalPinjam);
    const expectedKembaliDate = new Date(pinjamDate);
    expectedKembaliDate.setDate(expectedKembaliDate.getDate() + 3);
    
    const kembaliDate = new Date(tanggalKembali);
    
    // Hitung selisih hari
    const diffTime = kembaliDate - pinjamDate;
    const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
    
    // Validasi jika tanggal kembali tidak sesuai dengan aturan 3 hari
    if (diffDays !== 3) {
        Swal.fire({
            icon: 'error',
            title: 'Tanggal tidak valid',
            text: 'Tanggal kembali harus tepat 3 hari setelah tanggal pinjam',
            confirmButtonColor: '#4f46e5'
        });
        
        // Perbaiki otomatis
        updateTanggalKembali();
        return;
    }
    
    // Submit loan data
    const formData = new FormData(event.target);
    
    Swal.fire({
        title: 'Ajukan Peminjaman?',
        text: 'Anda akan mengajukan peminjaman untuk alat di keranjang',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#4f46e5',
        cancelButtonColor: '#6b7280',
        confirmButtonText: 'Ya, Ajukan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Show loading
            Swal.fire({
                title: 'Mengajukan Peminjaman...',
                text: 'Harap tunggu sebentar',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            // Submit to server
            fetch('<?= base_url('peminjam/loans/create') ?>', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: data.message,
                        timer: 2000,
                        showConfirmButton: false
                    }).then(() => {
                        // Clear cart and reload
                        $('#loanModal').modal('hide');
                        clearCart();
                        window.location.reload();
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
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan saat mengajukan peminjaman',
                    confirmButtonColor: '#4f46e5'
                });
            });
        }
    });
}

// Quick submit loan (from top button)
function submitLoan() {
    // Check cart first
    fetch('<?= base_url('peminjam/cart') ?>')
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.total_items > 0) {
                submitLoanForm();
            } else {
                Swal.fire({
                    icon: 'warning',
                    title: 'Keranjang Kosong',
                    text: 'Tambahkan alat terlebih dahulu ke keranjang',
                    confirmButtonColor: '#4f46e5'
                });
            }
        });
}

// Auto-refresh cart badge every 30 seconds
setInterval(() => {
    loadCartCount();
}, 30000);

// Function to show help
function showHelp() {
    Swal.fire({
        title: 'Panduan Pencarian Alat',
        html: `
            <div class="text-start">
                <h6 style="color: var(--primary-color);"><i class="fas fa-search me-2"></i>Fitur Pencarian:</h6>
                <ul class="mb-3">
                    <li><strong>Kata Kunci</strong> - Cari berdasarkan nama alat, atau kategori</li>
                    <li><strong>Kategori</strong> - Filter alat berdasarkan kategori tertentu</li>
                    <li><strong>Urutkan</strong> - Urutkan hasil pencarian sesuai kebutuhan</li>
                    <li><strong>Tampilkan</strong> - Atur jumlah alat yang ditampilkan per halaman</li>
                </ul>
                
                <h6 style="color: var(--success-color);"><i class="fas fa-shopping-cart me-2"></i>Sistem Keranjang:</h6>
                <ul class="mb-3">
                    <li>Klik tombol <button class="btn-borrow" disabled style="display: inline-block; width: auto; padding: 4px 8px;"><i class="fas fa-cart-plus"></i></button> untuk menambahkan alat ke keranjang</li>
                    <li>Keranjang dapat menampung alat dari berbagai kategori</li>
                    <li>Anda dapat mengatur jumlah alat yang akan dipinjam di keranjang</li>
                    <li>Maksimal jumlah pinjam sesuai stok yang tersedia</li>
                </ul>
                
                <h6 style="color: var(--danger-color);"><i class="fas fa-clock me-2"></i>Durasi Peminjaman:</h6>
                <ul>
                    <li>Maksimal peminjaman 3 hari</li>
                    <li>Tanggal kembali akan otomatis diisi 3 hari setelah tanggal pinjam dan tidak dapat diubah</li>
                    <li>Denda keterlambatan akan dikenakan jika melebihi batas waktu</li>
                </ul>
            </div>
        `,
        icon: 'info',
        confirmButtonColor: '#4f46e5',
        confirmButtonText: 'Mengerti',
        width: '600px'
    });
}

// Filter Functions
function resetFilter() {
    // Reset all form fields
    document.getElementById('keyword').value = '';
    document.getElementById('kategori').value = 'all';
    document.getElementById('sort').value = 'nama_asc';
    document.getElementById('limit').value = '12';
    
    // Submit form
    document.getElementById('filterForm').submit();
}

function quickFilter(type) {
    // Reset form
    document.getElementById('keyword').value = '';
    document.getElementById('kategori').value = 'all';
    document.getElementById('sort').value = 'nama_asc';
    document.getElementById('limit').value = '12';
    document.getElementById('popularity').value = 'all';
    
    // Set filter berdasarkan type
    switch(type) {
        case 'available':
            document.getElementById('stock_status').value = 'available';
            break;
        case 'limited':
            document.getElementById('stock_status').value = 'limited';
            break;
        case 'popular':
            document.getElementById('popularity').value = 'popular';
            document.getElementById('sort').value = 'popular';
            break;
        default:
            document.getElementById('stock_status').value = 'all';
    }
    
    // Submit form
    document.getElementById('filterForm').submit();
}

// Auto-submit on select change (optional)
$(document).ready(function() {
    // Auto submit when dropdown changes (optional, uncomment if desired)
    // $('#kategori, #sort, #limit, #stock_status, #popularity').change(function() {
    //     $('#filterForm').submit();
    // });
    
    // Debounce search input (search after typing stops)
    let searchTimeout;
    $('#keyword').on('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            $('#filterForm').submit();
        }, 500);
    });
});

// Fungsi untuk menampilkan filter yang sedang aktif
function updateActiveFiltersDisplay() {
    const activeFilters = [];
    const keyword = $('#keyword').val();
    const kategori = $('#kategori option:selected').text();
    const stockStatus = $('#stock_status').val();
    const popularity = $('#popularity').val();
    
    if (keyword && keyword !== '') {
        activeFilters.push(`<span class="active-filter-badge">
            <i class="fas fa-search"></i> "${keyword}"
            <i class="fas fa-times-circle" onclick="removeFilter('keyword')"></i>
        </span>`);
    }
    
    if ($('#kategori').val() !== 'all') {
        activeFilters.push(`<span class="active-filter-badge">
            <i class="fas fa-tag"></i> ${kategori}
            <i class="fas fa-times-circle" onclick="removeFilter('kategori')"></i>
        </span>`);
    }
    
    if (activeFilters.length > 0) {
        $('.active-filters-container').html(activeFilters.join(''));
        $('.active-filters-container').show();
    } else {
        $('.active-filters-container').hide();
    }
}

function removeFilter(filterName) {
    switch(filterName) {
        case 'keyword':
            $('#keyword').val('');
            break;
        case 'kategori':
            $('#kategori').val('all');
            break;
        case 'stock_status':
            $('#stock_status').val('all');
            break;
        case 'popularity':
            $('#popularity').val('all');
            break;
    }
    $('#filterForm').submit();
}

// Panggil updateActiveFiltersDisplay saat halaman dimuat
$(document).ready(function() {
    updateActiveFiltersDisplay();
});
    </script>
</body>
</html>