<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <title>Reset Password - Sistem Peminjaman Alat</title>
    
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

        /* Animated gradient background - konsisten */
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
            max-width: 500px;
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

        /* Password toggle button */
        .password-toggle {
            position: absolute;
            right: 0.75rem;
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
            z-index: 2;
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

        /* Password strength meter */
        .password-strength {
            margin-top: 0.75rem;
        }
        
        .strength-meter {
            height: 4px;
            background-color: var(--gray-200);
            border-radius: 4px;
            overflow: hidden;
            margin-bottom: 0.5rem;
        }
        
        .strength-meter-fill {
            height: 100%;
            width: 0%;
            transition: width 0.3s ease, background-color 0.3s ease;
            border-radius: 4px;
        }
        
        .strength-text {
            font-size: 0.7rem;
            font-weight: 500;
            display: inline-block;
        }

        /* Match indicator */
        .match-indicator {
            font-size: 0.7rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .match-indicator i {
            font-size: 0.7rem;
        }

        .match-success {
            color: var(--success-color);
        }

        .match-error {
            color: var(--danger-color);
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

        .btn-reset:hover:not(:disabled) {
            transform: translateY(-2px);
            background: linear-gradient(105deg, var(--primary-dark) 0%, var(--primary-color) 100%);
            box-shadow: 0 10px 20px -5px rgba(79, 70, 229, 0.4);
        }

        .btn-reset:active:not(:disabled) {
            transform: translateY(1px);
        }

        .btn-reset:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-reset i {
            font-size: 0.9rem;
            transition: transform 0.2s ease;
        }

        .btn-reset:hover:not(:disabled) i {
            transform: translateX(4px);
        }

        /* Button secondary */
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
            font-size: 0.7rem;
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

        /* Responsive */
        @media (max-width: 560px) {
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
            <!-- Header konsisten -->
            <div class="reset-header">
                <div class="logo-wrapper">
                    <i class="fas fa-lock-open"></i>
                </div>
                <h2>Reset Password</h2>
                <p>Buat password baru untuk akun Anda</p>
            </div>

            <div class="reset-body">
                <!-- Alert Messages -->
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
                <form action="<?= base_url('reset-password/' . $token . '/process') ?>" method="post" id="resetForm">
                    <?= csrf_field() ?>

                    <!-- Password Baru -->
                    <div class="form-group">
                        <label class="form-label" for="password">
                            <i class="fas fa-lock me-1" style="font-size: 0.8rem;"></i> Password Baru
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-key input-icon"></i>
                            <input type="password" 
                                   class="form-control" 
                                   id="password" 
                                   name="password" 
                                   placeholder="Minimal 6 karakter"
                                   autocomplete="new-password"
                                   required>
                            <button type="button" class="password-toggle" id="togglePassword" aria-label="Tampilkan password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        
                        <!-- Password Strength Meter -->
                        <div class="password-strength" id="strengthContainer" style="display: none;">
                            <div class="strength-meter">
                                <div class="strength-meter-fill" id="strengthFill"></div>
                            </div>
                            <span class="strength-text" id="strengthText"></span>
                        </div>
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="form-group">
                        <label class="form-label" for="confirm_password">
                            <i class="fas fa-check-circle me-1" style="font-size: 0.8rem;"></i> Konfirmasi Password Baru
                        </label>
                        <div class="input-wrapper">
                            <i class="fas fa-repeat input-icon"></i>
                            <input type="password" 
                                   class="form-control" 
                                   id="confirm_password" 
                                   name="confirm_password" 
                                   placeholder="Ulangi password baru"
                                   autocomplete="new-password"
                                   required>
                            <button type="button" class="password-toggle" id="toggleConfirmPassword" aria-label="Tampilkan konfirmasi password">
                                <i class="far fa-eye"></i>
                            </button>
                        </div>
                        <div class="match-indicator" id="matchIndicator"></div>
                    </div>

                    <button type="submit" class="btn-reset" id="submitBtn" disabled>
                        <span>Reset Password</span>
                        <i class="fas fa-arrow-right"></i>
                    </button>

                    <a href="<?= base_url('login') ?>" class="btn-back">
                        <i class="fas fa-arrow-left"></i>
                        <span>Kembali ke Login</span>
                    </a>
                </form>

                <!-- Footer -->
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
            // DOM Elements
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('confirm_password');
            const submitBtn = document.getElementById('submitBtn');
            const strengthContainer = document.getElementById('strengthContainer');
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            const matchIndicator = document.getElementById('matchIndicator');
            
            // Toggle password visibility
            const togglePassword = document.getElementById('togglePassword');
            const toggleConfirm = document.getElementById('toggleConfirmPassword');
            
            if (togglePassword) {
                togglePassword.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });
            }
            
            if (toggleConfirm) {
                toggleConfirm.addEventListener('click', function() {
                    const icon = this.querySelector('i');
                    const isPassword = confirmInput.type === 'password';
                    confirmInput.type = isPassword ? 'text' : 'password';
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });
            }
            
            // Password Strength Checker
            function checkStrength(password) {
                if (!password || password.length === 0) {
                    strengthContainer.style.display = 'none';
                    return 0;
                }
                
                strengthContainer.style.display = 'block';
                let strength = 0;
                
                // Length check
                if (password.length >= 6) strength += 1;
                if (password.length >= 10) strength += 1;
                // Uppercase
                if (/[A-Z]/.test(password)) strength += 1;
                // Number
                if (/[0-9]/.test(password)) strength += 1;
                // Special character
                if (/[^A-Za-z0-9]/.test(password)) strength += 1;
                
                let width = (strength / 5) * 100;
                let color = '#dc3545';
                let text = 'Sangat Lemah';
                
                if (strength >= 4) {
                    color = '#10b981';
                    text = 'Kuat';
                } else if (strength >= 3) {
                    color = '#f59e0b';
                    text = 'Sedang';
                } else if (strength >= 2) {
                    color = '#fd7e14';
                    text = 'Lemah';
                } else if (strength >= 1) {
                    color = '#dc3545';
                    text = 'Sangat Lemah';
                } else {
                    width = 0;
                    text = '';
                }
                
                strengthFill.style.width = width + '%';
                strengthFill.style.backgroundColor = color;
                strengthText.textContent = text;
                strengthText.style.color = color;
                
                return strength;
            }
            
            // Check Password Match
            function checkMatch() {
                const password = passwordInput.value;
                const confirm = confirmInput.value;
                
                if (!password || !confirm) {
                    matchIndicator.innerHTML = '';
                    matchIndicator.className = 'match-indicator';
                    return false;
                }
                
                if (password === confirm) {
                    matchIndicator.innerHTML = '<i class="fas fa-check-circle"></i> <span>Password cocok</span>';
                    matchIndicator.className = 'match-indicator match-success';
                    return true;
                } else {
                    matchIndicator.innerHTML = '<i class="fas fa-times-circle"></i> <span>Password tidak cocok</span>';
                    matchIndicator.className = 'match-indicator match-error';
                    return false;
                }
            }
            
            // Validate form and enable/disable submit button
            function validateForm() {
                const password = passwordInput.value;
                const confirm = confirmInput.value;
                const strength = checkStrength(password);
                
                const isValid = password.length >= 6 && 
                               strength >= 2 && 
                               confirm.length > 0 && 
                               password === confirm;
                
                submitBtn.disabled = !isValid;
                return isValid;
            }
            
            // Event listeners for real-time validation
            if (passwordInput) {
                passwordInput.addEventListener('input', function() {
                    checkStrength(this.value);
                    if (confirmInput.value) checkMatch();
                    validateForm();
                });
            }
            
            if (confirmInput) {
                confirmInput.addEventListener('input', function() {
                    checkMatch();
                    validateForm();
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
            
            // Focus on password field
            if (passwordInput && !document.querySelector('.alert-danger')) {
                passwordInput.focus();
            }
            
            // Prevent double submission
            const resetForm = document.getElementById('resetForm');
            if (resetForm && submitBtn) {
                resetForm.addEventListener('submit', function(e) {
                    if (submitBtn.disabled) {
                        e.preventDefault();
                        return false;
                    }
                    
                    // Final validation before submit
                    if (!validateForm()) {
                        e.preventDefault();
                        return false;
                    }
                    
                    submitBtn.disabled = true;
                    const originalHTML = submitBtn.innerHTML;
                    submitBtn.innerHTML = `
                        <span>Memproses...</span>
                        <i class="fas fa-spinner fa-pulse"></i>
                    `;
                    
                    // Fallback reset after 15 seconds
                    setTimeout(() => {
                        if (submitBtn.disabled === true) {
                            submitBtn.disabled = false;
                            submitBtn.innerHTML = originalHTML;
                        }
                    }, 15000);
                    
                    return true;
                });
            }
            
            // Close button handlers
            document.querySelectorAll('.alert-close').forEach(btn => {
                btn.addEventListener('click', function(e) {
                    const alertDiv = this.closest('.alert');
                    if (alertDiv) alertDiv.remove();
                });
            });
            
            // Micro interaction for input icons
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
        })();

        // Tambahkan fungsi ini di dalam script section
function checkSameAsOld(password) {
    // Ini hanya client-side hint, validasi utama tetap di server
    // Kita bisa tambahkan peringatan jika password terlalu mirip dengan yang umum
    const commonPasswords = ['password', '123456', 'qwerty', 'admin', 'password123'];
    
    if (commonPasswords.includes(password.toLowerCase())) {
        return {
            isValid: false,
            message: 'Password terlalu mudah ditebak'
        };
    }
    
    return {
        isValid: true,
        message: ''
    };
}

// Update fungsi validateForm
function validateForm() {
    const password = passwordInput.value;
    const confirm = confirmInput.value;
    const strength = checkStrength(password);
    
    // Cek password umum (client-side hint)
    const commonCheck = checkSameAsOld(password);
    
    const isValid = password.length >= 6 && 
                   strength >= 2 && 
                   confirm.length > 0 && 
                   password === confirm &&
                   commonCheck.isValid;
    
    submitBtn.disabled = !isValid;
    
    // Tampilkan peringatan jika password umum
    if (!commonCheck.isValid && password.length > 0) {
        const strengthText = document.getElementById('strengthText');
        if (strengthText) {
            strengthText.textContent = commonCheck.message;
            strengthText.style.color = '#dc3545';
        }
    }
    
    return isValid;
}
    </script>
</body>
</html>