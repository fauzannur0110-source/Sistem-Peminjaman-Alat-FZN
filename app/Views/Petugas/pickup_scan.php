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
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Html5Qrcode Scanner -->
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    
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

        /* Scan Container */
        .scan-container {
            max-width: 900px;
            margin: 0 auto;
        }

        /* Camera Box */
        .camera-box {
            background: var(--gray-800);
            border-radius: 20px;
            overflow: hidden;
            position: relative;
            box-shadow: var(--shadow-md);
        }

        #reader {
            width: 100%;
            background: var(--gray-800);
        }

        .scan-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
        }

        .scan-frame {
            width: 80%;
            height: 80%;
            border: 2px solid var(--primary-color);
            border-radius: 16px;
            box-shadow: 0 0 0 9999px rgba(0, 0, 0, 0.5);
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0%, 100% { border-color: var(--primary-color); }
            50% { border-color: var(--primary-light); }
        }

        /* Loan Detail Card */
        .loan-detail-card {
            background: var(--white);
            border-radius: 20px;
            border: 1px solid var(--gray-200);
            box-shadow: var(--shadow-md);
            margin-top: 24px;
            display: none;
            overflow: hidden;
        }

        .loan-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            padding: 20px 24px;
        }

        .loan-header h4 {
            margin: 0;
            font-size: 1.1rem;
            font-weight: 600;
        }

        /* Tool List */
        .tool-list {
            max-height: 350px;
            overflow-y: auto;
        }

        .tool-item {
            padding: 16px;
            border-bottom: 1px solid var(--gray-200);
            transition: var(--transition);
        }

        .tool-item:last-child {
            border-bottom: none;
        }

        .tool-item:hover {
            background: var(--gray-50);
        }

        .quantity-input {
            width: 80px;
            text-align: center;
            border-radius: 8px;
            border: 1px solid var(--gray-200);
            padding: 6px 8px;
        }

        .quantity-input:focus {
            border-color: var(--primary-color);
            outline: none;
            box-shadow: 0 0 0 2px var(--primary-soft);
        }

        /* Buttons */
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

        .btn-confirm {
            background: var(--success-color);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 600;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-confirm:hover {
            background: #0ca678;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.3);
        }

        .btn-outline-secondary {
            border: 1px solid var(--gray-200);
            background: transparent;
            color: var(--gray-700);
            padding: 12px 24px;
            border-radius: 12px;
            font-weight: 500;
            transition: var(--transition);
        }

        .btn-outline-secondary:hover {
            background: var(--gray-100);
            border-color: var(--gray-300);
        }

        /* Alert */
        .alert-info {
            background: var(--info-soft);
            border: none;
            color: var(--info-color);
            border-radius: 12px;
            padding: 12px 16px;
        }

        .alert-warning {
            background: var(--warning-soft);
            border: none;
            color: var(--warning-color);
            border-radius: 12px;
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
            }
            
            .tool-item .row {
                flex-direction: column;
                gap: 10px;
            }
            
            .quantity-input {
                width: 100%;
            }
            
            .d-flex.gap-3 {
                flex-direction: column;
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
            <div class="nav-item">
                <a href="<?= base_url('petugas/pickup') ?>" class="nav-link active" data-tooltip="Pengambilan Barang">
                    <i class="fas fa-qrcode"></i>
                    <span>Pengambilan Barang</span>
                </a>
            </div>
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
                <h1><i class="fas fa-qrcode me-2" style="color: var(--primary-color);"></i> Konfirmasi Pengambilan Barang</h1>
                <p>Scan QR Code peminjam untuk memproses pengambilan barang</p>
            </div>
            
            <div class="quick-actions">
                <a href="<?= base_url('petugas/pickup/search') ?>" class="btn-outline-primary">
                    <i class="fas fa-search me-1"></i> Cari Manual
                </a>
            </div>
        </div>
        
        <div class="scan-container" data-aos="fade-up">
            <div class="alert alert-info">
                <i class="fas fa-info-circle me-2"></i>
                Arahkan kamera ke QR Code peminjam untuk memulai proses pengambilan barang.
            </div>
            
            <div class="camera-box">
                <div id="reader"></div>
                <div class="scan-overlay">
                    <div class="scan-frame"></div>
                </div>
            </div>
            
            <div class="text-center mt-4">
                <p class="text-muted">atau</p>
                <button class="btn-outline-primary" id="manualInputBtn">
                    <i class="fas fa-keyboard me-1"></i> Masukkan Token Manual
                </button>
            </div>
            
            <!-- Loan Detail Card -->
            <div class="loan-detail-card" id="loanDetailCard">
                <div class="loan-header">
                    <h4><i class="fas fa-receipt me-2"></i> Detail Peminjaman</h4>
                </div>
                <div class="p-4">
                    <form action="<?= base_url('petugas/pickup/confirm') ?>" method="POST" id="pickupForm">
                        <input type="hidden" name="loan_id" id="loanId">
                        
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="text-muted small text-uppercase mb-1">Nama Peminjam</label>
                                <p class="fw-bold mb-0" id="namaPeminjam">-</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small text-uppercase mb-1">Kelas / NISN</label>
                                <p class="fw-bold mb-0" id="kelasNisn">-</p>
                            </div>
                        </div>
                        
                        <div class="row mb-4">
                            <div class="col-md-6">
                                <label class="text-muted small text-uppercase mb-1">Tanggal Pinjam</label>
                                <p class="fw-bold mb-0" id="tanggalPinjam">-</p>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted small text-uppercase mb-1">Batas Kembali</label>
                                <p class="fw-bold mb-0" id="batasKembali">-</p>
                            </div>
                        </div>
                        
                        <hr class="my-3">
                        
                        <label class="text-muted small text-uppercase mb-2">Daftar Alat yang Dipinjam</label>
                        <div class="tool-list" id="toolList"></div>
                        
                        <hr class="my-3">
                        
                        <div class="alert alert-warning">
                            <i class="fas fa-clipboard-list me-2"></i>
                            <strong>Pengecekan Fisik:</strong> Pastikan jumlah barang yang diserahkan sesuai dengan kondisi aktual. 
                            Jumlah dapat disesuaikan jika barang tidak tersedia penuh.
                        </div>
                        
                        <div class="d-flex gap-3 mt-4">
                            <button type="submit" class="btn-confirm flex-grow-1">
                                <i class="fas fa-check-circle me-2"></i> Konfirmasi Pengambilan
                            </button>
                            <button type="button" class="btn-outline-secondary" id="cancelBtn">
                                <i class="fas fa-times me-1"></i> Batal
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            <div class="footer-stats">
                <span><i class="fas fa-qrcode me-1" style="color: var(--primary-color);"></i> Scan QR Code</span>
                <span><i class="fas fa-hand-holding me-1" style="color: var(--success-color);"></i> Konfirmasi Pengambilan</span>
            </div>
            <small>Sistem Peminjaman Alat &copy; <?= date('Y') ?> | Scan Pengambilan Barang</small>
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
        
        let html5QrCode;
        let isScanning = true;
        
        // Initialize QR Scanner
        function startScanner() {
            html5QrCode = new Html5Qrcode("reader");
            
            const config = {
                fps: 10,
                qrbox: { width: 250, height: 250 },
                aspectRatio: 1.0
            };
            
            html5QrCode.start(
                { facingMode: "environment" },
                config,
                onScanSuccess,
                onScanError
            ).catch(err => {
                console.error("Unable to start scanning", err);
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Tidak dapat mengakses kamera. Pastikan izin kamera diberikan.'
                });
            });
        }
        
        function onScanSuccess(decodedText, decodedResult) {
            if (!isScanning) return;
            
            isScanning = false;
            
            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang memverifikasi QR Code',
                allowOutsideClick: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
            
            $.ajax({
                url: '<?= base_url("petugas/pickup/scan") ?>',
                method: 'POST',
                data: { qr_token: decodedText },
                dataType: 'json',
                success: function(response) {
                    Swal.close();
                    
                    if (response.success) {
                        displayLoanDetails(response.loan, response.details);
                        html5QrCode.stop();
                    } else {
                        Swal.fire({
                            icon: 'error',
                            title: 'QR Code Tidak Valid',
                            text: response.message,
                            confirmButtonColor: '#4f46e5'
                        }).then(() => {
                            isScanning = true;
                            startScanner();
                        });
                    }
                },
                error: function() {
                    Swal.close();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Terjadi kesalahan saat memverifikasi QR Code',
                        confirmButtonColor: '#4f46e5'
                    }).then(() => {
                        isScanning = true;
                        startScanner();
                    });
                }
            });
        }
        
        function onScanError(errorMessage) {
            // Silent error
        }
        
        function displayLoanDetails(loan, details) {
            $('#loanId').val(loan.id_peminjaman);
            $('#namaPeminjam').text(loan.nama_peminjam);
            $('#kelasNisn').html(`${loan.kelas || '-'} / ${loan.nisn || '-'}`);
            $('#tanggalPinjam').text(formatDate(loan.tanggal_pinjam));
            $('#batasKembali').text(formatDate(loan.tanggal_kembali));
            
            let toolHtml = '';
            details.forEach(detail => {
                toolHtml += `
                    <div class="tool-item">
                        <div class="row align-items-center">
                            <div class="col-md-5">
                                <strong>${detail.nama_alat}</strong>
                                <div class="small text-muted">Kondisi: ${detail.kondisi || 'Baik'}</div>
                            </div>
                            <div class="col-md-3">
                                <label class="small text-muted">Diajukan:</label>
                                <span class="fw-bold">${detail.jumlah} unit</span>
                            </div>
                            <div class="col-md-4">
                                <label class="small text-muted">Diserahkan:</label>
                                <input type="number" 
                                       name="ambil_details[${detail.id_detail}]" 
                                       class="form-control quantity-input" 
                                       value="${detail.jumlah}" 
                                       min="0" 
                                       max="${detail.jumlah}"
                                       required>
                                <input type="hidden" name="kondisi_details[${detail.id_detail}]" value="baik">
                            </div>
                        </div>
                    </div>
                `;
            });
            
            $('#toolList').html(toolHtml);
            $('#loanDetailCard').fadeIn();
        }
        
        function formatDate(dateStr) {
            if (!dateStr) return '-';
            const date = new Date(dateStr);
            return date.toLocaleDateString('id-ID', {
                day: '2-digit',
                month: 'long',
                year: 'numeric'
            });
        }
        
        // Manual token input
        $('#manualInputBtn').click(function() {
            Swal.fire({
                title: 'Masukkan Token QR',
                input: 'text',
                inputPlaceholder: 'Masukkan token QR Code',
                showCancelButton: true,
                confirmButtonText: 'Verifikasi',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#4f46e5'
            }).then((result) => {
                if (result.isConfirmed && result.value) {
                    isScanning = false;
                    if (html5QrCode) html5QrCode.stop();
                    
                    Swal.fire({ title: 'Memproses...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
                    
                    $.ajax({
                        url: '<?= base_url("petugas/pickup/scan") ?>',
                        method: 'POST',
                        data: { qr_token: result.value },
                        dataType: 'json',
                        success: function(response) {
                            Swal.close();
                            if (response.success) {
                                displayLoanDetails(response.loan, response.details);
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Token Tidak Valid',
                                    text: response.message,
                                    confirmButtonColor: '#4f46e5'
                                }).then(() => {
                                    isScanning = true;
                                    startScanner();
                                });
                            }
                        },
                        error: function() {
                            Swal.close();
                            Swal.fire({ icon: 'error', title: 'Error', text: 'Gagal memverifikasi token' }).then(() => {
                                isScanning = true;
                                startScanner();
                            });
                        }
                    });
                }
            });
        });
        
        // Cancel button
        $('#cancelBtn').click(function() {
            $('#loanDetailCard').fadeOut();
            isScanning = true;
            startScanner();
        });
        
        // Form submit validation
        $('#pickupForm').submit(function(e) {
            let hasPositive = false;
            $('input[name^="ambil_details"]').each(function() {
                if (parseInt($(this).val()) > 0) hasPositive = true;
            });
            
            if (!hasPositive) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Validasi',
                    text: 'Minimal satu alat harus diserahkan kepada peminjam',
                    confirmButtonColor: '#4f46e5'
                });
            }
        });
        
        // Start scanner on page load
        startScanner();
    </script>
</body>
</html>