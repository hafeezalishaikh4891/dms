<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="UITU DMS - Professional Document Management System. Secure login for institutional document organization.">
    <meta name="keywords" content="Document Management, DMS, Campus Documents, UITU, Login">
    <meta name="author" content="Hafeez Ali">
    <meta name="creator" content="Hafeez Ali - Software Developer">
    <meta name="copyright" content="© 2026 Created by Hafeez Ali">
    <meta property="og:title" content="UITU DMS - Login">
    <meta property="og:description" content="Empowering Campus Documentation Excellence">
    <title>UITU DMS - Secure Login | Created by Hafeez Ali</title>
    <!-- Professional Enterprise Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-dark: #1a3a52;
            --primary-blue: #0d47a1;
            --accent-blue: #1976d2;
            --light-bg: #f5f7fa;
            --border-color: #e0e6ed;
            --text-primary: #2c3e50;
            --text-secondary: #7f8c8d;
            --success: #27ae60;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 50%, var(--accent-blue) 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', 'Roboto', -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Helvetica Neue', sans-serif;
            color: var(--text-primary);
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            padding: 1rem;
        }

        .login-card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes pulse-success {
            0% {
                background-color: #d4edda;
            }
            50% {
                background-color: #c3e6cb;
            }
            100% {
                background-color: #d4edda;
            }
        }

        @keyframes pulse-error {
            0% {
                background-color: #f8d7da;
            }
            50% {
                background-color: #f5c6cb;
            }
            100% {
                background-color: #f8d7da;
            }
        }

        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
        }

        .login-header {
            background: linear-gradient(135deg, var(--primary-dark) 0%, var(--primary-blue) 100%);
            color: white;
            padding: 1rem 1rem;
            text-align: center;
        }

        .login-header-logo {
            margin-bottom: 1.rem;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-header-logo img {
            max-height: 120px;
            width: auto;
            object-fit: contain;
            filter: drop-shadow(0 2px 4px rgba(0, 0, 0, 0.1));
        }

        .login-header-logo i {
            font-size: 3rem;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .login-header h2 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-header p {
            font-size: 0.875rem;
            opacity: 0.95;
            margin: 0;
        }

        .login-body {
            padding: 2rem 1.5rem;
        }

        .form-group {
            margin-bottom: 1.25rem;
        }

        .form-group.hidden {
            display: none;
        }

        .password-group {
            animation: slideDown 0.4s ease-out;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-label {
            display: block;
            font-weight: 600;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }

        .form-control {
            border: 2px solid var(--border-color);
            border-radius: 8px;
            padding: 0.65rem 0.875rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            background-color: var(--light-bg);
        }

        .form-control:focus {
            border-color: var(--accent-blue);
            background-color: white;
            box-shadow: 0 0 0 3px rgba(25, 118, 210, 0.1);
            outline: none;
        }

        .form-control::placeholder {
            color: var(--text-secondary);
        }

        .form-control.is-valid {
            border-color: #27ae60;
            background-color: #d4edda;
            animation: pulse-success 0.6s ease-in-out;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
            background-color: #f8d7da;
            animation: pulse-error 0.6s ease-in-out;
        }

        .form-control.is-checking {
            border-color: #ffc107;
            background-color: #fff3cd;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: relative;
        }

        .input-icon i {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-secondary);
            pointer-events: none;
            margin-top: 0.375rem;
        }

        .validation-feedback {
            font-size: 0.8rem;
            margin-top: 0.5rem;
            padding: 0.6rem 0.75rem;
            border-radius: 6px;
            display: none;
            animation: fade-in 0.3s ease-out;
            align-items: center;
            gap: 0.6rem;
        }

        .validation-feedback.show {
            display: flex;
        }

        .validation-feedback.success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .validation-feedback.error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
            animation: shake 0.4s ease-in-out;
        }

        .validation-feedback.checking {
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
        }

        .validation-feedback i {
            font-size: 1rem;
        }

        .validation-feedback i.spinner {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .invalid-feedback {
            color: #dc3545;
            font-size: 0.85rem;
            margin-top: 0.4rem;
            display: block;
        }

        .btn-signin {
            background: linear-gradient(135deg, var(--primary-blue) 0%, var(--accent-blue) 100%);
            border: none;
            color: white;
            padding: 0.75rem;
            font-weight: 700;
            font-size: 0.875rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            width: 100%;
            cursor: pointer;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .btn-signin:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(13, 71, 161, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-signin:active {
            transform: translateY(0);
        }

        .btn-signin:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .error-alert {
            background-color: #fff5f5;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            padding: 1rem;
            margin-bottom: 1.5rem;
            color: #721c24;
        }

        .error-alert strong {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }

        .error-alert ul {
            margin: 0;
            padding-left: 1.5rem;
            font-size: 0.9rem;
        }

        .error-alert li {
            margin-bottom: 0.3rem;
        }

        .login-footer {
            text-align: center;
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--border-color);
            background-color: var(--light-bg);
            font-size: 0.9rem;
            color: var(--text-secondary);
        }

        .login-footer strong {
            color: var(--text-primary);
            font-weight: 600;
        }

        /* Responsive */
        @media (max-width: 576px) {
            .login-wrapper {
                padding: 0.5rem;
            }

            .login-header {
                padding: 2rem 1.5rem;
            }

            .login-header-logo {
                font-size: 2.5rem;
            }

            .login-header h2 {
                font-size: 1.25rem;
            }

            .login-body {
                padding: 2rem 1.5rem;
            }

            .btn-signin {
                padding: 0.75rem;
            }
        }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-card">
            <!-- Login Header -->
            <div class="login-header">
                <div class="login-header-logo">
                    <img src="<?php echo e(asset('images/logo.png')); ?>" alt="UIT University Logo">
                </div>
                <h2>________________________________</h2>
                <p>Secure Document Management System</p>
            </div>

            <!-- Login Body -->
            <div class="login-body">
                <!-- Error Messages -->
                <?php if($errors->any()): ?>
                    <div class="error-alert">
                        <strong><i class="bi bi-exclamation-circle"></i> Login Failed</strong>
                        <ul>
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form method="POST" action="<?php echo e(route('login')); ?>" id="loginForm">
                    <?php echo csrf_field(); ?>

                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="bi bi-envelope"></i> Email Address
                        </label>
                        <div class="input-icon">
                            <input 
                                type="email" 
                                class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="email" 
                                name="email" 
                                value="<?php echo e(old('email')); ?>" 
                                placeholder="your.email@university.edu"
                                required 
                                autofocus
                            >
                            <i class="bi bi-envelope-fill"></i>
                        </div>
                        <div class="validation-feedback" id="emailFeedback">
                            <i class="bi bi-check-circle-fill"></i>
                            <span id="emailMessage"></span>
                        </div>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <i class="bi bi-x-circle"></i> <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="form-group hidden" id="passwordGroup">
                        <label for="password" class="form-label">
                            <i class="bi bi-lock"></i> Password
                        </label>
                        <div class="input-icon">
                            <input 
                                type="password" 
                                class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                id="password" 
                                name="password" 
                                placeholder="Enter your password"
                                required
                            >
                            <i class="bi bi-lock-fill"></i>
                        </div>
                        <div class="validation-feedback" id="passwordFeedback">
                            <i class="bi bi-check-circle-fill"></i>
                            <span id="passwordMessage"></span>
                        </div>
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback">
                                <i class="bi bi-x-circle"></i> <?php echo e($message); ?>

                            </div>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <button type="submit" class="btn-signin" id="submitBtn">
                        <i class="bi bi-arrow-right-circle"></i> Sign In
                    </button>
                </form>
            </div>

            <!-- Login Footer -->
            <div class="login-footer">
                <div class="mb-2">
                    <strong>© 2026 UIT University</strong><br>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Real-time login validation
        const emailInput = document.getElementById('email');
        const passwordInput = document.getElementById('password');
        const emailFeedback = document.getElementById('emailFeedback');
        const passwordFeedback = document.getElementById('passwordFeedback');
        const emailMessage = document.getElementById('emailMessage');
        const passwordMessage = document.getElementById('passwordMessage');
        const submitBtn = document.getElementById('submitBtn');
        const loginForm = document.getElementById('loginForm');
        const passwordGroup = document.getElementById('passwordGroup');

        let emailExists = false;
        let passwordValid = false;
        let emailCheckTimeout;
        let passwordCheckTimeout;

        // Email validation
        emailInput.addEventListener('input', function() {
            clearTimeout(emailCheckTimeout);
            const email = this.value.trim();

            if (!email) {
                resetEmailFeedback();
                return;
            }

            // Check email format
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(email)) {
                showEmailFeedback('Invalid email format', 'error');
                emailExists = false;
                updateSubmitBtn();
                return;
            }

            // Show checking state
            showEmailFeedback('Checking email...', 'checking', true);

            // Debounce the API call
            emailCheckTimeout = setTimeout(() => {
                fetch('/api/auth/check-email', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ email: email })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.exists) {
                        showEmailFeedback(`✓ Email found: ${data.user_name}`, 'success');
                        emailInput.classList.remove('is-invalid', 'is-checking');
                        emailInput.classList.add('is-valid');
                        emailExists = true;

                        // Show password field with animation
                        passwordGroup.classList.remove('hidden');
                        passwordGroup.classList.add('password-group');
                        
                        // Focus on password field
                        setTimeout(() => {
                            passwordInput.focus();
                        }, 200);

                        // If password exists, validate it too
                        if (passwordInput.value) {
                            validatePassword();
                        }
                    } else {
                        showEmailFeedback('✗ Email not found in system', 'error');
                        emailInput.classList.remove('is-valid');
                        emailInput.classList.add('is-invalid');
                        emailExists = false;
                        
                        // Hide password field
                        passwordGroup.classList.add('hidden');
                        passwordInput.value = '';
                        resetPasswordFeedback();
                    }
                    updateSubmitBtn();
                })
                .catch(error => {
                    showEmailFeedback('Error checking email', 'error');
                    console.error('Error:', error);
                });
            }, 500);
        });

        // Password validation
        passwordInput.addEventListener('input', function() {
            clearTimeout(passwordCheckTimeout);
            const password = this.value;
            const email = emailInput.value.trim();

            if (!password) {
                resetPasswordFeedback();
                return;
            }

            if (!emailExists) {
                showPasswordFeedback('Verify email first', 'error');
                passwordValid = false;
                updateSubmitBtn();
                return;
            }

            // Show checking state
            showPasswordFeedback('Checking password...', 'checking', true);

            // Debounce the API call
            passwordCheckTimeout = setTimeout(() => {
                validatePassword();
            }, 500);
        });

        function validatePassword() {
            const password = passwordInput.value;
            const email = emailInput.value.trim();

            fetch('/api/auth/check-password', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ 
                    email: email,
                    password: password
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.valid) {
                    showPasswordFeedback('✓ Password correct', 'success');
                    passwordInput.classList.remove('is-invalid', 'is-checking');
                    passwordInput.classList.add('is-valid');
                    passwordValid = true;
                } else {
                    showPasswordFeedback('✗ Password incorrect', 'error');
                    passwordInput.classList.remove('is-valid');
                    passwordInput.classList.add('is-invalid');
                    passwordValid = false;
                }
                updateSubmitBtn();
            })
            .catch(error => {
                showPasswordFeedback('Error checking password', 'error');
                console.error('Error:', error);
            });
        }

        function showEmailFeedback(message, type, isChecking = false) {
            emailMessage.textContent = message;
            emailFeedback.className = `validation-feedback ${type} show`;
            
            if (isChecking) {
                emailFeedback.querySelector('i').className = 'bi bi-hourglass-split spinner';
            } else if (type === 'success') {
                emailFeedback.querySelector('i').className = 'bi bi-check-circle-fill';
            } else {
                emailFeedback.querySelector('i').className = 'bi bi-x-circle-fill';
            }
        }

        function showPasswordFeedback(message, type, isChecking = false) {
            passwordMessage.textContent = message;
            passwordFeedback.className = `validation-feedback ${type} show`;

            if (isChecking) {
                passwordFeedback.querySelector('i').className = 'bi bi-hourglass-split spinner';
            } else if (type === 'success') {
                passwordFeedback.querySelector('i').className = 'bi bi-check-circle-fill';
            } else {
                passwordFeedback.querySelector('i').className = 'bi bi-x-circle-fill';
            }
        }

        function resetEmailFeedback() {
            emailFeedback.className = 'validation-feedback';
            emailInput.classList.remove('is-valid', 'is-invalid', 'is-checking');
            emailExists = false;
            updateSubmitBtn();
        }

        function resetPasswordFeedback() {
            passwordFeedback.className = 'validation-feedback';
            passwordInput.classList.remove('is-valid', 'is-invalid', 'is-checking');
            passwordValid = false;
            updateSubmitBtn();
        }

        function updateSubmitBtn() {
            // Enable submit if both email exists and password is valid
            if (emailExists && passwordValid) {
                submitBtn.disabled = false;
            } else {
                submitBtn.disabled = true;
            }
        }

        // Prevent form submission if validation fails
        loginForm.addEventListener('submit', function(e) {
            if (!emailExists || !passwordValid) {
                e.preventDefault();
                if (!emailExists) {
                    showEmailFeedback('Please enter a valid email', 'error');
                }
                if (!passwordValid) {
                    showPasswordFeedback('Please enter correct password', 'error');
                }
            }
        });
    </script>
</body>
</html>
<?php /**PATH C:\Users\hali\Desktop\DMS\resources\views/auth/login.blade.php ENDPATH**/ ?>