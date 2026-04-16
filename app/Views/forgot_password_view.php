<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Lupa Password - Sistem Peminjaman Alat</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --primary-color: #4f46e5;
            --primary-light: #818cf8;
            --primary-soft: #eef2ff;
            --primary-dark: #4338ca;
            --success-color: #10b981;
            --success-soft: #d1fae5;
            --warning-color: #f59e0b;
            --warning-soft: #fef3c7;
            --danger-color: #ef4444;
            --danger-soft: #fee2e2;
            --gray-50: #fafbff;
            --gray-100: #f3f4f6;
            --gray-200: #e5e7eb;
            --gray-300: #d1d5db;
            --gray-400: #9ca3af;
            --gray-600: #6b7280;
            --gray-700: #4b5563;
            --gray-800: #1f2937;
            --gray-900: #111827;
            --white: #ffffff;
            --shadow-sm: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
            --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
            --shadow-xl: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            --transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', sans-serif;
            background: linear-gradient(145deg, var(--gray-50) 0%, #f0f2fa 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            padding: 1.5rem;
        }

        /* Animated gradient background - konsisten dengan login */
        .bg-ambient {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
        }

        .bg-ambient::before {
            content: '';
            position: absolute;
            top: -30%;
            right: -20%;
            width: 80%;
            height: 80%;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.12) 0%, rgba(79, 70, 229, 0) 70%);
            border-radius: 50%;
            animation: float 20s infinite ease-in-out;
        }

        .bg-ambient::after {
            content: '';
            position: absolute;
            bottom: -30%;
            left: -20%;
            width: 70%;
            height: 70%;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, rgba(16, 185, 129, 0) 70%);
            border-radius: 50%;
            animation: floatReverse 18s infinite ease-in-out;
        }

        @keyframes float {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(-3%, 5%) scale(1.05); }
        }

        @keyframes floatReverse {
            0%, 100% { transform: translate(0, 0) scale(1); }
            50% { transform: translate(4%, -4%) scale(1.08); }
        }

        /* Container */
        .reset-wrapper {
            width: 100%;
            max-width: 460px;
            margin: 0 auto;
            animation: fadeSlideUp 0.7s cubic-bezier(0.16, 1, 0.3, 1);
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Card - glassmorphism modern, sama seperti login */
        .reset-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(0px);
            border-radius: 2rem;
            box-shadow: var(--shadow-xl), 0 0 0 1px rgba(0, 0, 0, 0.01);
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .reset-card:hover {
            box-shadow: 0 30px 45px -12px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        /* Header */
        .reset-header {
            padding: 2.5rem 2rem 1.5rem;
            text-align: center;
            background: linear-gradient(135deg, var(--white) 0%, var(--gray-50) 100%);
            border-bottom: 1px solid var(--gray-200);
        }

        .logo-wrapper {
            width: 84px;
            height: 84px;
            background: linear-gradient(135deg, var(--primary-soft) 0%, #e0e7ff 100%);
            border-radius: 28px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            color: var(--primary-color);
            font-size: 2.6rem;
            transition: var(--transition);
            box-shadow: var(--shadow-md);
        }

        .reset-card:hover .logo-wrapper {
            transform: scale(1.02);
            box-shadow: 0 12px 20px -8px rgba(79, 70, 229, 0.25);
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
        }

        .reset-header h2 {
            font-size: 1.85rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--gray-800) 0%, var(--gray-700) 100%);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
            margin-bottom: 0.5rem;
        }

        .reset-header p {
            color: var(--gray-600);
            font-size: 0.95rem;
            font-weight: 450;
        }

        /* Body */
        .reset-body {
            padding: 2rem 2rem 2rem;
        }

        /* Form elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--gray-700);
            margin-bottom: 0.5rem;
            letter-spacing: -0.2px;
        }

        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-icon {
            position: absolute;
            left: 1rem;
            color: var(--gray-400);
            font-size: 1rem;
            transition: var(--transition);
            pointer-events: none;
            z-index: 1;
        }

        .form-control {
            width: 100%;
            padding: 0.9rem 1rem 0.9rem 2.8rem;
            font-size: 0.95rem;
            font-weight: 450;
            color: var(--gray-800);
            background-color: var(--white);
            border: 1.5px solid var(--gray-200);
            border-radius: 1.2rem;
            transition: var(--transition);
            box-shadow: var(--shadow-sm);
        }

        .form-control:hover {
            border-color: var(--gray-300);
            background-color: var(--white);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            background-color: var(--white);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.12);
        }

        .form-control.is-invalid {
            border-color: var(--danger-color);
            background-color: var(--danger-soft);
        }

        .form-control.is-invalid:focus {
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.12);
        }

        /* Alert styles - konsisten */
        .alert {
            padding: 0.9rem 1.2rem;
            border-radius: 1.2rem;
            margin-bottom: 1.5rem;
            border: none;
            animation: slideAlert 0.35s ease-out;
            backdrop-filter: blur(4px);
        }

        @keyframes slideAlert {
            from {
                opacity: 0;
                transform: translateX(-12px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .alert-danger {
            background: linear-gradient(135deg, var(--danger-soft) 0%, #fff0f0 100%);
            border-left: 4px solid var(--danger-color);
            color: #b91c1c;
        }

        .alert-success {
            background: linear-gradient(135deg, var(--success-soft) 0%, #e6faf0 100%);
            border-left: 4px solid var(--success-color);
            color: #047857;
        }

        .alert-content {
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-content i {
            font-size: 1.1rem;
        }

        .alert-content p {
            margin: 0;
            font-size: 0.9rem;
            font-weight: 500;
            flex: 1;
        }

        .alert-close {
            background: none;
            border: none;
            color: currentColor;
            opacity: 0.5;
            cursor: pointer;
            padding: 0.25rem;
            transition: var(--transition);
            border-radius: 2rem;
            width: 26px;
            height: 26px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .alert-close:hover {
            opacity: 1;
            background: rgba(0,0,0,0.05);
        }

        /* Button utama */
        .btn-reset {
            width: 100%;
            padding: 0.9rem 1.5rem;
            background: linear-gradient(105deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
            border: none;
            border-radius: 1.4rem;
            font-size: 1rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.7rem;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 0.5rem;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
            letter-spacing: -0.2px;
        }

        .btn-reset:hover {
            transform: translateY(-2px);
            background: linear-gradient(105deg, var(--primary-dark) 0%, var(--primary-color) 100%);
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }

        .btn-reset:active {
            transform: translateY(1px);
        }

        .btn-reset i {
            font-size: 0.9rem;
            transition: transform 0.2s ease;
        }

        .btn-reset:hover i {
            transform: translateX(4px);
        }

        /* Button secondary - back */
        .btn-back {
            width: 100%;
            padding: 0.85rem 1.5rem;
            background: transparent;
            color: var(--gray-700);
            border: 1.5px solid var(--gray-200);
            border-radius: 1.4rem;
            font-size: 0.95rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.7rem;
            cursor: pointer;
            transition: var(--transition);
            margin-top: 1rem;
            text-decoration: none;
        }

        .btn-back:hover {
            background: var(--gray-50);
            border-color: var(--gray-300);
            color: var(--primary-color);
            transform: translateY(-1px);
        }

        /* Info box */
        .info-badge {
            background: var(--gray-50);
            border-radius: 1rem;
            padding: 0.85rem 1rem;
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            border: 1px solid var(--gray-200);
            flex-wrap: wrap;
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            color: var(--gray-600);
            background: white;
            padding: 0.3rem 0.9rem;
            border-radius: 2rem;
            box-shadow: var(--shadow-sm);
        }

        .info-item i {
            color: var(--primary-color);
            font-size: 0.7rem;
        }

        /* Divider */
        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 1.25rem 0 0.5rem;
            color: var(--gray-400);
            font-size: 0.7rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid var(--gray-200);
        }

        .divider::before {
            margin-right: 1rem;
        }

        .divider::after {
            margin-left: 1rem;
        }

        /* Help text */
        .help-text {
            font-size: 0.75rem;
            color: var(--gray-500);
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .help-text i {
            font-size: 0.7rem;
            color: var(--primary-color);
        }

        /* Responsive */
        @media (max-width: 520px) {
            body {
                padding: 1rem;
            }
            
            .reset-header {
                padding: 1.8rem 1.5rem 1.2rem;
            }

            .reset-body {
                padding: 1.5rem;
            }

            .logo-wrapper {
                width: 70px;
                height: 70px;
                font-size: 2.2rem;
                border-radius: 22px;
            }

            .reset-header h2 {
                font-size: 1.6rem;
            }

            .info-badge {
                flex-direction: column;
                align-items: stretch;
            }

            .info-item {
                justify-content: center;
            }
        }

        /* Micro-interactions */
        .form-control:focus + .input-icon {
            color: var(--primary-color);
        }

        input:-webkit-autofill,
        input:-webkit-autofill:focus {
            transition: background-color 0s 600000s, color 0s 600000s;
        }
    </style>
</head>
<body>
    <div class="bg-ambient"></div>

    <div class="reset-wrapper">
        <div class="reset-card">
            <!-- Header konsisten dengan login -->
            <div class="reset-header">
                <div class="logo-wrapper">
                    <i class="fas fa-key"></i>
                </div>
                <h2>Lupa Password</h2>
                <p>Kami akan mengirim link reset password ke email Anda</p>
            </div>

            <div class="reset-body">
                <!-- Alert Messages - sama persis dengan login -->
                <?php if (session()->getFlashdata('error')): ?>
                    <div class="alert alert-danger">
                        <div class="alert-content">
                            <i class="fas fa-circle-exclamation"></i>
                            <p><?= session()->getFlashdata('error') ?></p>
                            <button type="button" class="alert-close" onclick="this.closest('.alert').remove()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <div class="alert-content">
                            <i class="fas fa-circle-check"></i>
                            <p><?= session()->getFlashdata('success') ?></p>
                            <button type="button" class="alert-close" onclick="this.closest('.alert').remove()">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    </div>
                <?php endif; ?>

                <!-- Form Reset Password -->
                <form action="<?= base_url('forgot-password/process') ?>" method="post" id="resetForm">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label" for="email">
                            <i class="fas fa-envelope me-1" style="font-size: 0.8rem;"></i> Alamat Email
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" 
                                   class="form-control" 
                                   id="email" 
                                   name="email" 
                                   placeholder="contoh: nama@perusahaan.com"
                                   value="<?= old('email') ?>"
                                   autocomplete="email"
                                   required>
                        </div>
                        <div class="help-text">
                            <i class="fas fa-info-circle"></i>
                            <span>Pastikan email yang dimasukkan sudah terdaftar di sistem</span>
                        </div>
                    </div>

                    <button type="submit" class="btn-reset" id="submitBtn">
                        <span>Kirim Link Reset Password</span>
                        <i class="fas fa-paper-plane"></i>
                    </button>

                    <a href="<?= base_url('login') ?>" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Halaman Login</span>
                    </a>
                </form>


                <!-- Footer minimal -->
                <div class="text-center mt-3">
                    <small class="text-muted">
                        <i class="fas fa-tools me-1"></i> Sistem Informasi Peminjaman Alat
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            // Auto dismiss alerts after 5 seconds
            const alerts = document.querySelectorAll('.alert');
            if (alerts.length) {
                alerts.forEach(alert => {
                    setTimeout(() => {
                        if (alert && alert.parentNode) {
                            alert.style.transition = 'opacity 0.25s ease';
                            alert.style.opacity = '0';
                            setTimeout(() => {
                                if (alert && alert.parentNode) alert.remove();
                            }, 250);
                        }
                    }, 5000);
                });
            }
            
            // Focus on email field if no error present
            const hasError = !!document.querySelector('.alert-danger');
            const emailField = document.getElementById('email');
            if (emailField && !hasError) {
                emailField.focus();
            } else if (emailField) {
                emailField.focus();
            }
            
            // Prevent double submission + enhance loading state
            const resetForm = document.getElementById('resetForm');
            const submitBtn = document.getElementById('submitBtn');
            
            if (resetForm && submitBtn) {
                resetForm.addEventListener('submit', function(e) {
                    const btn = submitBtn;
                    if (btn.disabled) {
                        e.preventDefault();
                        return false;
                    }
                    
                    // Client-side validation for empty email
                    const email = document.getElementById('email')?.value.trim();
                    if (!email) {
                        document.getElementById('email')?.focus();
                        return false;
                    }
                    
                    // Simple email format validation
                    const emailPattern = /^[^\s@]+@([^\s@.,]+\.)+[^\s@.,]{2,}$/;
                    if (!emailPattern.test(email)) {
                        // Optional: bisa tambah alert, tapi biarkan required & server side handle
                        // hanya prevent loading state jika format invalid
                        return false;
                    }
                    
                    btn.disabled = true;
                    btn.style.opacity = '0.9';
                    const originalHTML = btn.innerHTML;
                    btn.innerHTML = `
                        <span>Memproses...</span>
                        <i class="fas fa-spinner fa-pulse"></i>
                    `;
                    
                    // Fallback reset after 15 seconds in case of network issues
                    setTimeout(() => {
                        if (btn.disabled === true) {
                            btn.disabled = false;
                            btn.innerHTML = originalHTML;
                            btn.style.opacity = '1';
                        }
                    }, 15000);
                    
                    return true;
                });
            }
            
            // Add micro interaction to input icon
            const emailInput = document.getElementById('email');
            if (emailInput) {
                emailInput.addEventListener('focus', function() {
                    const parentWrapper = this.closest('.input-wrapper');
                    if (parentWrapper) {
                        const icon = parentWrapper.querySelector('.input-icon');
                        if (icon) icon.style.color = 'var(--primary-color)';
                    }
                });
                emailInput.addEventListener('blur', function() {
                    const parentWrapper = this.closest('.input-wrapper');
                    if (parentWrapper) {
                        const icon = parentWrapper.querySelector('.input-icon');
                        if (icon && !this.value) icon.style.color = 'var(--gray-400)';
                        else if (icon) icon.style.color = 'var(--gray-500)';
                    }
                });
            }
            
            // Enhanced close button handling
            document.querySelectorAll('.alert-close').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const alertDiv = this.closest('.alert');
                    if (alertDiv) alertDiv.remove();
                });
            });
        })();
    </script>
</body>
</html>