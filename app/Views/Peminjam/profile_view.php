<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Profil Saya' ?> - Sistem Peminjaman Alat</title>
    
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

        /* Profile Container */
        .profile-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        /* Profile Card */
        .profile-card {
            background: var(--white);
            border-radius: 16px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-sm);
            overflow: hidden;
            transition: var(--transition);
            margin-bottom: 24px;
        }

        .profile-card:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-light);
        }

        .card-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-200);
            background: var(--white);
        }

        .card-title {
            font-size: 1rem;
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
            padding: 20px;
        }

        /* Photo Section */
        .photo-section {
            padding: 20px;
            background: var(--gray-50);
            border-radius: 12px;
            margin-bottom: 0;
        }

        .photo-container {
            width: 120px;
            height: 120px;
            margin: 0 auto 20px;
            border-radius: 50%;
            overflow: hidden;
            border: 3px solid var(--white);
            box-shadow: var(--shadow-md);
            background: var(--gray-200);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .photo-container img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--primary-soft);
            color: var(--primary-color);
            font-size: 2.5rem;
            font-weight: 600;
        }

        .photo-actions {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin-top: 16px;
            flex-wrap: wrap;
        }

        /* Form Styles */
        .form-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--gray-700);
            margin-bottom: 6px;
        }

        .form-label.required::after {
            content: " *";
            color: var(--danger-color);
        }

        .form-control, .form-select {
            border: 1px solid var(--gray-200);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.95rem;
            transition: var(--transition);
            background: var(--white);
        }

        .form-control:focus, .form-select:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 3px var(--primary-soft);
            outline: none;
        }

        .form-control:disabled, .form-control[readonly] {
            background-color: var(--gray-100);
            border-color: var(--gray-200);
            color: var(--gray-600);
        }

        .form-text {
            color: var(--gray-600);
            font-size: 0.8rem;
            margin-top: 4px;
        }

        .form-control-static {
            padding: 10px 0;
            color: var(--gray-800);
            font-weight: 500;
        }

        /* Input Group */
        .input-group {
            display: flex;
            align-items: center;
        }

        .input-group .form-control {
            border-top-right-radius: 0;
            border-bottom-right-radius: 0;
        }

        .input-group .btn {
            border-top-left-radius: 0;
            border-bottom-left-radius: 0;
            height: 100%;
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

        .password-toggle {
            padding: 10px 14px;
            border: 1px solid var(--gray-200);
            border-left: none;
            border-radius: 0 10px 10px 0;
            background: var(--white);
            color: var(--gray-600);
        }

        .password-toggle:hover {
            background: var(--gray-100);
            color: var(--primary-color);
        }

        /* Alert Styles */
        .alert-custom {
            border-radius: 10px;
            border: none;
            padding: 16px 20px;
            margin-bottom: 20px;
            border-left: 4px solid transparent;
        }

        .alert-success {
            background: var(--success-soft);
            border-left-color: var(--success-color);
            color: var(--success-color);
        }

        .alert-danger {
            background: var(--danger-soft);
            border-left-color: var(--danger-color);
            color: var(--danger-color);
        }

        .alert-warning {
            background: var(--warning-soft);
            border-left-color: var(--warning-color);
            color: var(--warning-color);
        }

        /* Password Section */
        .password-section {
            border-top: 1px solid var(--gray-200);
            margin-top: 20px;
            padding-top: 20px;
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

        /* Validation Styles */
        .is-invalid {
            border-color: var(--danger-color) !important;
        }

        .is-invalid:focus {
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1) !important;
        }

        .invalid-feedback {
            color: var(--danger-color);
            font-size: 0.8rem;
            margin-top: 4px;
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
            .top-bar {
                margin-top: 60px;
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }
            
            .photo-section {
                padding: 16px;
            }
            
            .photo-container {
                width: 100px;
                height: 100px;
            }
            
            .photo-actions {
                flex-direction: column;
                align-items: center;
            }
            
            .photo-actions .btn {
                width: 100%;
                max-width: 200px;
            }
            
            .profile-card {
                padding: 16px;
            }
            
            .card-body {
                padding: 16px;
            }
            
            .row {
                margin-bottom: 10px;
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
            
            .card-title {
                font-size: 1rem;
            }
            
            .form-control, .form-select {
                font-size: 0.9rem;
            }
            
            .input-group {
                flex-direction: column;
                gap: 5px;
            }
            
            .input-group .form-control {
                border-radius: 10px;
            }
            
            .input-group .btn {
                border-radius: 10px;
                width: 100%;
            }
            
            .password-toggle {
                border-radius: 10px;
                border-left: 1px solid var(--gray-200);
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
                <a href="<?= base_url('peminjam/notifications') ?>" class="nav-link" data-tooltip="Notifikasi">
                    <i class="fas fa-bell"></i>
                    <span>Notifikasi</span>
                </a>
            </div>
            <div class="nav-item">
                <a href="<?= base_url('peminjam/profile') ?>" class="nav-link active" data-tooltip="Profil">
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
                <h1>Profil Saya</h1>
                <p>Kelola informasi profil dan akun Anda | <?= date('l, d F Y') ?></p>
            </div>
        </div>
        
        <div class="profile-container">
            <!-- Success/Error Messages -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert-custom alert-success alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                        <div class="flex-grow-1">
                            <p class="mb-0"><?= session()->getFlashdata('success') ?></p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php endif; ?>
            
            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert-custom alert-danger alert-dismissible fade show" role="alert">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                        <div class="flex-grow-1">
                            <p class="mb-0"><?= session()->getFlashdata('error') ?></p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                </div>
            <?php endif; ?>
            
            <!-- Photo Upload Card -->
            <div class="profile-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-camera"></i>
                        Foto Profil
                    </h3>
                </div>
                <div class="card-body">
                    <div class="photo-section">
                        <div class="photo-container">
                            <?php if (!empty($user['foto_profil'])): ?>
                                <img src="<?= base_url($user['foto_profil']) ?>" 
                                    alt="Foto Profil" 
                                    id="profilePhoto">
                            <?php else: ?>
                                <div class="photo-placeholder" id="photoPlaceholder">
                                    <?= strtoupper(substr($user['nama'] ?? 'U', 0, 1)) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        
                        <div class="photo-actions">
                            <form action="<?= base_url('peminjam/profile/upload-photo') ?>" method="POST" enctype="multipart/form-data" id="uploadForm" class="d-none">
                                <?= csrf_field() ?>
                                <input type="file" name="foto_profil" id="photoInput" accept="image/jpeg,image/jpg,image/png">
                            </form>
                            
                            <button type="button" class="btn-primary-custom btn-sm" onclick="document.getElementById('photoInput').click()">
                                <i class="fas fa-upload me-2"></i>Unggah Foto
                            </button>
                            
                            <?php if (!empty($user['foto_profil'])): ?>
                                <a href="<?= base_url('peminjam/profile/delete-photo') ?>" class="btn-danger-custom btn-sm" onclick="return confirm('Yakin ingin menghapus foto profil?')">
                                    <i class="fas fa-trash me-2"></i>Hapus Foto
                                </a>
                            <?php endif; ?>
                        </div>
                        
                        <p class="form-text text-center mt-3">
                            <i class="fas fa-info-circle me-1"></i>
                            Ukuran maksimal: 2MB. Format: JPG, JPEG, PNG
                        </p>
                        
                        <?php if (session()->getFlashdata('success_photo')): ?>
                            <div class="alert-custom alert-success alert-dismissible fade show mt-3" role="alert">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                                    <div class="flex-grow-1">
                                        <p class="mb-0"><?= esc(session()->getFlashdata('success_photo')) ?></p>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (session()->getFlashdata('error_photo')): ?>
                            <div class="alert-custom alert-danger alert-dismissible fade show mt-3" role="alert">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                                    <div class="flex-grow-1">
                                        <p class="mb-0"><?= esc(session()->getFlashdata('error_photo')) ?></p>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Profile Update Card -->
            <div class="profile-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-user-edit"></i>
                        Informasi Pribadi
                    </h3>
                </div>
                <div class="card-body">
                    <form action="<?= base_url('peminjam/profile/update') ?>" method="POST" id="profileForm">
                        <?= csrf_field() ?>
                        
                        <!-- Display form errors -->
                        <?php if (session()->getFlashdata('errors')): ?>
                            <div class="alert-custom alert-danger alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.1rem;"></i>
                                    <div class="flex-grow-1">
                                        <strong class="d-block mb-2">Perhatian! Terdapat kesalahan dalam pengisian form:</strong>
                                        <ul class="mb-0 ps-3">
                                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                                <li><?= esc($error) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama" class="form-label required">Nama Lengkap</label>
                                    <input type="text" class="form-control" id="nama" name="nama" 
                                           value="<?= old('nama', $user['nama'] ?? '') ?>" 
                                           required>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="username" class="form-label required">Username</label>
                                    <input type="text" class="form-control" id="username" name="username" 
                                           value="<?= old('username', $user['username'] ?? '') ?>" 
                                           required>
                                    <div class="form-text">Username untuk login ke sistem</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nisn" class="form-label">NISN</label>
                                    <input type="text" class="form-control" id="nisn" name="nisn" 
                                           value="<?= old('nisn', $user['nisn'] ?? '') ?>"
                                           oninput="formatNisn(this)">
                                    <div class="form-text">Nomor Induk Siswa Nasional</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="kelas" class="form-label">Kelas</label>
                                    <input type="text" class="form-control" id="kelas" name="kelas" 
                                           value="<?= old('kelas', $user['kelas'] ?? '') ?>">
                                </div>
                            </div>
                        </div>
                        
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="no_hp" class="form-label">No. Telepon</label>
                                    <input type="tel" class="form-control" id="no_hp" name="no_hp" 
                                           value="<?= old('no_hp', $user['no_hp'] ?? '') ?>"
                                           oninput="formatPhoneNumber(this)">
                                    <div class="form-text">Format: 08xx-xxxx-xxxx</div>
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="role" class="form-label">Peran</label>
                                    <input type="text" class="form-control" id="role" 
                                           value="<?= $user['nama_role'] ?? 'Peminjam' ?>" 
                                           readonly disabled>
                                </div>
                            </div>
                        </div>
                        
                        <div class="form-group mt-2">
                            <label for="alamat" class="form-label">Alamat</label>
                            <textarea class="form-control" id="alamat" name="alamat" rows="3" placeholder="Masukkan alamat lengkap"><?= old('alamat', $user['alamat'] ?? '') ?></textarea>
                        </div>
                        
                        <div class="form-group mt-2">
                            <label for="status" class="form-label">Status Akun</label>
                            <input type="text" class="form-control" id="status" 
                                   value="<?= ($user['status'] ?? 'aktif') == 'aktif' ? 'Aktif' : 'Nonaktif' ?>" 
                                   readonly disabled>
                        </div>
                        
                        <div class="d-flex justify-content-end mt-4 pt-3 border-top">
                            <button type="submit" class="btn-primary-custom" id="saveProfileBtn">
                                <i class="fas fa-save me-2"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                    
                    <!-- Password Change Section -->
                    <div class="password-section">
                        <h4 class="card-title mb-3">
                            <i class="fas fa-key"></i>
                            Ubah Password
                        </h4>
                        
                        <!-- Password change messages -->
                        <?php if (session()->getFlashdata('success_password')): ?>
                            <div class="alert-custom alert-success alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-check-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                                    <div class="flex-grow-1">
                                        <p class="mb-0"><?= esc(session()->getFlashdata('success_password')) ?></p>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (session()->getFlashdata('error_password')): ?>
                            <div class="alert-custom alert-danger alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-exclamation-circle me-3 mt-1" style="font-size: 1.1rem;"></i>
                                    <div class="flex-grow-1">
                                        <p class="mb-0"><?= esc(session()->getFlashdata('error_password')) ?></p>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <?php if (session()->getFlashdata('errors_password')): ?>
                            <div class="alert-custom alert-danger alert-dismissible fade show" role="alert">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.1rem;"></i>
                                    <div class="flex-grow-1">
                                        <strong class="d-block mb-2">Perhatian! Terdapat kesalahan dalam pengisian password:</strong>
                                        <ul class="mb-0 ps-3">
                                            <?php foreach (session()->getFlashdata('errors_password') as $error): ?>
                                                <li><?= esc($error) ?></li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            </div>
                        <?php endif; ?>
                        
                        <form action="<?= base_url('peminjam/profile/update-password') ?>" method="POST" id="passwordForm">
                            <?= csrf_field() ?>
                            
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="current_password" class="form-label required">Password Saat Ini</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="current_password" name="current_password" required>
                                            <button type="button" class="btn-outline-secondary password-toggle" data-target="current_password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="new_password" class="form-label required">Password Baru</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="new_password" name="new_password" required>
                                            <button type="button" class="btn-outline-secondary password-toggle" data-target="new_password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                        <div class="form-text">Minimal 6 karakter</div>
                                    </div>
                                </div>
                                
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="confirm_password" class="form-label required">Konfirmasi Password</label>
                                        <div class="input-group">
                                            <input type="password" class="form-control" id="confirm_password" name="confirm_password" required>
                                            <button type="button" class="btn-outline-secondary password-toggle" data-target="confirm_password">
                                                <i class="fas fa-eye"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="text-end mt-3">
                                <button type="submit" class="btn-success-custom" id="changePasswordBtn">
                                    <i class="fas fa-key me-2"></i>Ubah Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            
            <!-- Account Info Card -->
            <div class="profile-card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-info-circle"></i>
                        Informasi Akun
                    </h3>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">ID Akun</label>
                                <div class="input-group">
                                    <input type="text" class="form-control" value="<?= $user['id_user'] ?? '-' ?>" readonly>
                                    <button class="btn-outline-secondary" onclick="copyToClipboard('<?= $user['id_user'] ?? '' ?>')">
                                        <i class="fas fa-copy"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="form-group">
                                <label class="form-label">Tanggal Bergabung</label>
                                <div class="form-control-static">
                                    <?php if (isset($user['created_at'])): ?>
                                        <i class="fas fa-calendar-alt me-2 text-primary"></i>
                                        <?= date('d F Y', strtotime($user['created_at'])) ?>
                                        <small class="text-muted ms-2">
                                            (<?= date('H:i', strtotime($user['created_at'])) ?>)
                                        </small>
                                    <?php else: ?>
                                        -
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="alert-warning alert-custom mt-3">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-exclamation-triangle me-3 mt-1" style="font-size: 1.1rem; color: var(--warning-color);"></i>
                            <div>
                                <strong class="d-block mb-2">Tips Keamanan:</strong>
                                <ul class="mb-0 ps-3">
                                    <li>Jangan pernah membagikan password Anda kepada siapapun</li>
                                    <li>Pastikan password Anda kuat dengan kombinasi huruf, angka, dan simbol</li>
                                    <li>Selalu logout setelah menggunakan aplikasi di komputer bersama</li>
                                    <li>Perbarui password secara berkala untuk keamanan yang lebih baik</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Footer -->
            <div class="dashboard-footer">
                <p class="mb-2">
                    <i class="fas fa-user me-2 text-primary"></i>
                    <strong>Sistem Peminjaman Alat</strong> &copy; <?= date('Y') ?> | 
                    <span class="text-primary fw-bold"><?= $user['nama'] ?? 'Peminjam' ?></span> • 
                    <span class="text-success fw-bold"><?= $user['username'] ?? '' ?></span> • 
                    <span class="text-warning fw-bold"><?= ($user['status'] ?? 'aktif') == 'aktif' ? 'Aktif' : 'Nonaktif' ?></span>
                </p>
                <small class="text-muted">Terakhir diperbarui: <span id="currentTime"><?= date('H:i:s') ?></span></small>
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
            
            // Handle photo upload
            $('#photoInput').change(function() {
                if (this.files && this.files[0]) {
                    // Validate file size (2MB max)
                    if (this.files[0].size > 2 * 1024 * 1024) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Ukuran file terlalu besar',
                            text: 'Ukuran maksimal file adalah 2MB',
                            confirmButtonColor: '#4f46e5',
                            background: 'white',
                            color: '#1f2937'
                        });
                        $(this).val('');
                        return;
                    }
                    
                    // Validate file type
                    const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                    if (!validTypes.includes(this.files[0].type)) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Format file tidak didukung',
                            text: 'Hanya format JPG, JPEG, dan PNG yang didukung',
                            confirmButtonColor: '#4f46e5',
                            background: 'white',
                            color: '#1f2937'
                        });
                        $(this).val('');
                        return;
                    }
                    
                    // Show loading
                    Swal.fire({
                        title: 'Mengunggah foto...',
                        text: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        background: 'white',
                        color: '#1f2937',
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });
                    
                    $('#uploadForm').submit();
                }
            });
            
            // Password visibility toggle
            $('.password-toggle').click(function() {
                const targetId = $(this).data('target');
                const input = $('#' + targetId);
                const icon = $(this).find('i');
                
                if (input.attr('type') === 'password') {
                    input.attr('type', 'text');
                    icon.removeClass('fa-eye').addClass('fa-eye-slash');
                } else {
                    input.attr('type', 'password');
                    icon.removeClass('fa-eye-slash').addClass('fa-eye');
                }
            });
            
            // Form validation for profile update
            $('#profileForm').on('submit', function(e) {
                $(this).find('.form-control').removeClass('is-invalid');
                $(this).find('.invalid-feedback').remove();
                
                let isValid = true;
                
                $(this).find('input[required], select[required], textarea[required]').each(function() {
                    if (!$(this).val().trim()) {
                        $(this).addClass('is-invalid');
                        $(this).after('<div class="invalid-feedback">Field ini wajib diisi</div>');
                        isValid = false;
                    }
                });
                
                if (!isValid) {
                    e.preventDefault();
                    
                    $('html, body').animate({
                        scrollTop: $(this).find('.is-invalid').first().offset().top - 100
                    }, 500);
                } else {
                    $('#saveProfileBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...');
                }
            });
            
            $('#passwordForm').on('submit', function(e) {
    $(this).find('.form-control').removeClass('is-invalid');
    $(this).find('.invalid-feedback').remove();
    
    let isValid = true;
    
    $(this).find('input[required]').each(function() {
        if (!$(this).val().trim()) {
            $(this).addClass('is-invalid');
            $(this).after('<div class="invalid-feedback">Field ini wajib diisi</div>');
            isValid = false;
        }
    });
    
    const currentPassword = $('#current_password');
    const newPassword = $('#new_password');
    const confirmPassword = $('#confirm_password');
    
    if (newPassword.length && confirmPassword.length && newPassword.val() && confirmPassword.val()) {
        // ========== TAMBAHKAN VALIDASI INI ==========
        // Check if new password is same as current password
        if (newPassword.val() === currentPassword.val()) {
            newPassword.addClass('is-invalid');
            newPassword.after('<div class="invalid-feedback">Password baru tidak boleh sama dengan password lama!</div>');
            isValid = false;
        }
        // ===========================================
        
        if (newPassword.val() !== confirmPassword.val()) {
            confirmPassword.addClass('is-invalid');
            confirmPassword.after('<div class="invalid-feedback">Password tidak cocok</div>');
            isValid = false;
        }
        
        if (newPassword.val().length < 6) {
            newPassword.addClass('is-invalid');
            newPassword.after('<div class="invalid-feedback">Password minimal 6 karakter</div>');
            isValid = false;
        }
    }
    
    if (!isValid) {
        e.preventDefault();
        
        $('html, body').animate({
            scrollTop: $(this).find('.is-invalid').first().offset().top - 100
        }, 500);
    } else {
        $('#changePasswordBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i>Mengubah...');
    }
});
            // Auto-dismiss alerts after 5 seconds
            setTimeout(function() {
                $('.alert').alert('close');
            }, 5000);
            
            // Card hover effects
            $('.profile-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-2px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
            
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
        });
        
        // Format phone number
        function formatPhoneNumber(input) {
            let phone = input.value.replace(/\D/g, '');
            
            if (phone.length > 4) {
                phone = phone.replace(/(\d{4})(\d{0,4})/, '$1-$2');
            }
            if (phone.length > 9) {
                phone = phone.replace(/(\d{4})-(\d{4})(\d{0,4})/, '$1-$2-$3');
            }
            
            input.value = phone;
        }
        
        // Format NISN (numbers only)
        function formatNisn(input) {
            input.value = input.value.replace(/\D/g, '');
        }
        
        // Copy to clipboard
        function copyToClipboard(text) {
            if (!text || text === '-') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Tidak ada teks',
                    text: 'Tidak ada ID untuk disalin',
                    confirmButtonColor: '#4f46e5',
                    background: 'white',
                    color: '#1f2937',
                    timer: 1500,
                    showConfirmButton: false
                });
                return;
            }
            
            navigator.clipboard.writeText(text).then(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'ID akun telah disalin ke clipboard',
                    confirmButtonColor: '#4f46e5',
                    background: 'white',
                    color: '#1f2937',
                    timer: 1500,
                    showConfirmButton: false
                });
            }).catch(err => {
                console.error('Failed to copy: ', err);
                const textArea = document.createElement('textarea');
                textArea.value = text;
                document.body.appendChild(textArea);
                textArea.select();
                document.execCommand('copy');
                document.body.removeChild(textArea);
                
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'ID akun telah disalin ke clipboard',
                    confirmButtonColor: '#4f46e5',
                    background: 'white',
                    color: '#1f2937',
                    timer: 1500,
                    showConfirmButton: false
                });
            });
        }
    </script>
</body>
</html>