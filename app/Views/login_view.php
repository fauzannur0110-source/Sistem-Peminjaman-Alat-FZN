<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Login - Sistem Peminjaman Alat</title>
    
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

        /* Modern animated gradient background */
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
        .login-wrapper {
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

        /* Card - glassmorphism modern */
        .login-card {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(0px);
            border-radius: 2rem;
            box-shadow: var(--shadow-xl), 0 0 0 1px rgba(0, 0, 0, 0.01);
            overflow: hidden;
            transition: var(--transition);
            border: 1px solid rgba(255, 255, 255, 0.5);
        }

        .login-card:hover {
            box-shadow: 0 30px 45px -12px rgba(0, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        /* Header */
        .login-header {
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

        .login-card:hover .logo-wrapper {
            transform: scale(1.02);
            box-shadow: 0 12px 20px -8px rgba(79, 70, 229, 0.25);
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);
            color: white;
        }

        .login-header h2 {
            font-size: 1.85rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--gray-800) 0%, var(--gray-700) 100%);
            background-clip: text;
            -webkit-background-clip: text;
            color: transparent;
            letter-spacing: -0.3px;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            color: var(--gray-600);
            font-size: 0.95rem;
            font-weight: 450;
        }

        /* Body */
        .login-body {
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

        .password-toggle {
            position: absolute;
            right: 1rem;
            background: none;
            border: none;
            color: var(--gray-400);
            cursor: pointer;
            padding: 0.4rem;
            font-size: 1rem;
            transition: var(--transition);
            border-radius: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-toggle:hover {
            color: var(--gray-700);
            background-color: var(--gray-100);
        }

        /* Alert styles */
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

        /* Button */
        .btn-login {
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

        .btn-login:hover {
            transform: translateY(-2px);
            background: linear-gradient(105deg, var(--primary-dark) 0%, var(--primary-color) 100%);
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }

        .btn-login:active {
            transform: translateY(1px);
        }

        .btn-login i {
            font-size: 0.9rem;
            transition: transform 0.2s ease;
        }

        .btn-login:hover i {
            transform: translateX(4px);
        }

        /* Links */
        .forgot-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--gray-600);
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 500;
            transition: var(--transition);
            padding: 0.4rem 0.8rem;
            border-radius: 2rem;
        }

        .forgot-link i {
            font-size: 0.8rem;
            color: var(--primary-color);
        }

        .forgot-link:hover {
            color: var(--primary-color);
            background: var(--primary-soft);
        }

        /* Info cards */
        .info-badge {
            background: var(--gray-50);
            border-radius: 1rem;
            padding: 0.75rem 1rem;
            margin-top: 1.5rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 0.5rem;
            border: 1px solid var(--gray-200);
        }

        .info-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.75rem;
            color: var(--gray-600);
            background: white;
            padding: 0.3rem 0.8rem;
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

        /* Responsive */
        @media (max-width: 520px) {
            body {
                padding: 1rem;
            }
            
            .login-header {
                padding: 1.8rem 1.5rem 1.2rem;
            }

            .login-body {
                padding: 1.5rem;
            }

            .logo-wrapper {
                width: 70px;
                height: 70px;
                font-size: 2.2rem;
                border-radius: 22px;
            }

            .login-header h2 {
                font-size: 1.6rem;
            }

            .info-badge {
                flex-direction: column;
                align-items: stretch;
            }

            .info-item {
                justify-content: center;
            }
            
            .btn-login {
                padding: 0.8rem 1.2rem;
            }
        }

        /* micro-interactions */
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

    <div class="login-wrapper">
        <div class="login-card">
            <!-- Header with modern icon and subtle gradient -->
            <div class="login-header">
                <div class="logo-wrapper">
                    <i class="fas fa-tools"></i>
                </div>
                <h2>Sistem Peminjaman Alat</h2>
                <p>Kelola peminjaman dengan mudah & cepat</p>
            </div>

            <div class="login-body">
                <!-- Dynamic Alert Messages with better spacing -->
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

                <!-- Login Form - clean and accessible -->
                <form action="<?= base_url('login/process') ?>" method="post" id="loginForm">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label class="form-label" for="username">
                            <i class="fas fa-user-circle me-1" style="font-size: 0.8rem;"></i> Username
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" 
                                   class="form-control <?= (session()->getFlashdata('error')) ? 'is-invalid' : '' ?>" 
                                   id="username" 
                                   name="username" 
                                   placeholder="contoh: john.doe"
                                   value="<?= old('username') ?>"
                                   autocomplete="username"
                                   required
                                   autofocus>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="password">
                            <i class="fas fa-key me-1" style="font-size: 0.8rem;"></i> Password
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" 
                                   class="form-control <?= (session()->getFlashdata('error')) ? 'is-invalid' : '' ?>" 
                                   id="password" 
                                   name="password" 
                                   placeholder="••••••••"
                                   autocomplete="current-password"
                                   required>
                            <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-login" id="submitBtn">
                        <span>Masuk ke Dashboard</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <div class="text-center mt-3">
                        <a href="<?= base_url('forgot-password') ?>" class="forgot-link">
                            <i class="fas fa-key"></i> Lupa password?
                        </a>
                    </div>
                </form>

                <!-- Footer minimal -->
                <div class="login-footer mt-3 text-center">
                    <small class="text-muted">
                        <i class="fas fa-tools me-1"></i> Sistem Informasi Peminjaman Alat
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function() {
            // Toggle password visibility
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            
            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    
                    if (isPassword) {
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            }
            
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
            
            // Smart focus: prioritize username unless error present
            const hasError = !!document.querySelector('.alert-danger');
            if (!hasError) {
                const usernameField = document.getElementById('username');
                if (usernameField) usernameField.focus();
            } else {
                // jika error, tetap fokus ke username tapi biarkan user lihat pesan error
                const usernameField = document.getElementById('username');
                if (usernameField) usernameField.focus();
            }
            
            // Prevent double submission + enhance loading state
            const loginForm = document.getElementById('loginForm');
            const submitBtn = document.getElementById('submitBtn');
            
            if (loginForm && submitBtn) {
                loginForm.addEventListener('submit', function(e) {
                    const btn = submitBtn;
                    if (btn.disabled) {
                        e.preventDefault();
                        return false;
                    }
                    
                    // basic client-side validation for empty fields
                    const username = document.getElementById('username')?.value.trim();
                    const password = document.getElementById('password')?.value;
                    
                    if (!username || !password) {
                        // biarkan flash message atau required attribute bekerja,
                        // tapi tetap tidak double submit. Required html5 akan menangani.
                        // hanya untuk mencegah state loading jika kosong
                        if (!username) {
                            document.getElementById('username')?.focus();
                        } else if (!password) {
                            document.getElementById('password')?.focus();
                        }
                        return false;
                    }
                    
                    btn.disabled = true;
                    btn.style.opacity = '0.9';
                    const originalHTML = btn.innerHTML;
                    btn.innerHTML = `
                        <span>Memproses...</span>
                        <i class="fas fa-spinner fa-pulse"></i>
                    `;
                    
                    // fallback reset if form submission fails (timeout extreme)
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
            
            // Optional: add micro interaction to input groups
            const inputs = document.querySelectorAll('.form-control');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    const parentWrapper = this.closest('.input-wrapper');
                    if (parentWrapper) {
                        const icon = parentWrapper.querySelector('.input-icon');
                        if (icon) icon.style.color = 'var(--primary-color)';
                    }
                });
                input.addEventListener('blur', function() {
                    const parentWrapper = this.closest('.input-wrapper');
                    if (parentWrapper) {
                        const icon = parentWrapper.querySelector('.input-icon');
                        if (icon && !this.value) icon.style.color = 'var(--gray-400)';
                        else if (icon) icon.style.color = 'var(--gray-500)';
                    }
                });
            });
            
            // small enhancement: better accessibility for close buttons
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