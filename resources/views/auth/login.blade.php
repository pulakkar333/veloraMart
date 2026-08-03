<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">

    <title>Login | Velora Grocery</title>

    <!-- Favicon -->
    <link rel="icon" href="{{ asset('images/favicon.png') }}">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        /* ── Reset & Base ── */
        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            display: flex;
            background: #f8fafc;
            /* overflow: hidden; */
            /* removed to allow scrolling */
        }

        /* ── Split Container ── */
        .split-container {
            display: flex;
            width: 100%;
            min-height: 100vh;
            /* allows container to grow if content overflows */
            flex-wrap: wrap;
            /* ensures stacking on small screens */
        }

        /* ── Left Panel (Image) ── */
        .image-panel {
            flex: 1 1 50%;
            /* takes 50% width, but will wrap on smaller screens */
            min-height: 40vh;
            /* ensures image is visible even on small devices */
            position: relative;
            overflow: hidden;
            background: #1a3a1a;
            /* fallback colour while image loads */
        }

        .image-panel .real-image {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .image-panel .overlay-gradient {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(15, 26, 15, 0.3) 0%, rgba(15, 26, 15, 0.1) 100%);
            z-index: 1;
        }

        .image-panel .brand-overlay {
            position: absolute;
            bottom: 3rem;
            left: 3rem;
            z-index: 2;
            color: #fff;
            max-width: 80%;
        }

        .image-panel .brand-overlay h1 {
            font-size: 2.8rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
            margin: 0;
            line-height: 1.1;
        }

        .image-panel .brand-overlay h1 span {
            color: #ffb300;
        }

        .image-panel .brand-overlay p {
            font-size: 1rem;
            opacity: 0.85;
            font-weight: 300;
            margin-top: 0.2rem;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
        }

        /* ── Right Panel (Login Card) ── */
        .login-panel {
            flex: 1 1 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f8fafc;
            padding: 2rem;
            min-height: 60vh;
            /* ensures enough space for the card */
        }

        .login-card {
            width: 100%;
            max-width: 440px;
            background: #ffffff;
            border-radius: 32px;
            padding: 2.8rem 2.4rem;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.04), 0 10px 30px rgba(0, 0, 0, 0.02);
            transition: box-shadow 0.4s ease;
            margin: auto;
            /* centers within panel */
        }

        .login-card:hover {
            box-shadow: 0 40px 80px rgba(0, 0, 0, 0.06);
        }

        .login-card .logo-wrapper {
            text-align: center;
            margin-bottom: 2rem;
        }

        .login-card .logo-wrapper .logo-icon {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #f0f6f0;
            padding: 0.3rem 1.2rem 0.3rem 0.8rem;
            border-radius: 60px;
            transition: all 0.3s ease;
        }

        .login-card .logo-wrapper .logo-icon i {
            font-size: 1.8rem;
            color: #22c55e;
        }

        .login-card .logo-wrapper .logo-icon .logo-text {
            font-size: 1.4rem;
            font-weight: 800;
            color: #1f2937;
            letter-spacing: -0.03em;
        }

        .login-card .logo-wrapper .logo-icon .logo-text span {
            color: #f97316;
        }

        .login-card .card-header-text {
            margin-bottom: 1.75rem;
        }

        .login-card .card-header-text .greeting-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: #f0faf0;
            border: 1px solid #d1fae5;
            padding: 0.2rem 0.8rem 0.2rem 0.6rem;
            border-radius: 40px;
            font-size: 0.7rem;
            font-weight: 600;
            color: #065f46;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.6rem;
        }

        .login-card .card-header-text h2 {
            font-size: 1.6rem;
            font-weight: 700;
            color: #1f2937;
            letter-spacing: -0.02em;
            margin: 0;
        }

        .login-card .card-header-text h2 i {
            color: #f97316;
            margin-right: 0.3rem;
        }

        .login-card .card-header-text p {
            color: #6b7280;
            font-size: 0.9rem;
            margin-top: 0.2rem;
        }

        /* ── Form elements (unchanged) ── */
        .alert {
            padding: 0.8rem 1rem;
            border-radius: 14px;
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            font-size: 0.85rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 0.6rem;
            margin-bottom: 1.2rem;
        }

        .alert i {
            font-size: 1.1rem;
            color: #dc2626;
        }

        .alert-success {
            background: #f0fdf4;
            border-color: #bbf7d0;
            color: #166534;
        }

        .alert-success i {
            color: #22c55e;
        }

        .input-group {
            display: flex;
            align-items: center;
            background: #f9fafb;
            border-radius: 14px;
            border: 1.5px solid #e5e7eb;
            transition: border-color 0.3s ease, box-shadow 0.3s ease, background 0.3s ease;
            overflow: hidden;
        }

        .input-group:focus-within {
            border-color: #22c55e;
            box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.08);
            background: #ffffff;
        }

        .input-group .input-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0 0 0 1rem;
            color: #9ca3af;
            font-size: 1rem;
            transition: color 0.3s ease;
            flex-shrink: 0;
        }

        .input-group:focus-within .input-icon {
            color: #22c55e;
        }

        .input-group .form-control {
            flex: 1;
            padding: 0.8rem 0.8rem 0.8rem 0.8rem;
            background: transparent;
            border: none;
            outline: none;
            color: #1f2937;
            font-size: 0.9rem;
            font-weight: 400;
            font-family: inherit;
            min-width: 0;
        }

        .input-group .form-control::placeholder {
            color: #9ca3af;
        }

        .input-group .form-control:-webkit-autofill {
            -webkit-box-shadow: 0 0 0 1000px #f9fafb inset !important;
            -webkit-text-fill-color: #1f2937 !important;
        }

        .input-group .toggle-password {
            padding: 0 1rem 0 0;
            background: none;
            border: none;
            color: #9ca3af;
            font-size: 1rem;
            cursor: pointer;
            transition: color 0.3s ease;
            display: flex;
            align-items: center;
            flex-shrink: 0;
        }

        .input-group .toggle-password:hover {
            color: #4b5563;
        }

        .input-error {
            color: #dc2626;
            font-size: 0.75rem;
            font-weight: 500;
            margin-top: 0.35rem;
            padding-left: 0.2rem;
            display: flex;
            align-items: center;
            gap: 0.2rem;
        }

        .input-error i {
            font-size: 0.75rem;
        }

        .input-group.has-error {
            border-color: #fca5a5;
        }

        .input-group.has-error:focus-within {
            border-color: #ef4444;
            box-shadow: 0 0 0 4px rgba(239, 68, 68, 0.08);
        }

        .form-options {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin: 0.25rem 0 1.2rem;
            flex-wrap: wrap;
            gap: 0.3rem;
        }

        .form-options .remember-me {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: #4b5563;
            font-size: 0.8rem;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .form-options .remember-me:hover {
            color: #1f2937;
        }

        .form-options .remember-me input[type="checkbox"] {
            appearance: none;
            width: 17px;
            height: 17px;
            border-radius: 5px;
            border: 2px solid #d1d5db;
            background: #fff;
            cursor: pointer;
            position: relative;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .form-options .remember-me input[type="checkbox"]:checked {
            background: #22c55e;
            border-color: #22c55e;
        }

        .form-options .remember-me input[type="checkbox"]:checked::after {
            content: '✓';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #fff;
            font-size: 11px;
            font-weight: 700;
        }

        .form-options .forgot-link {
            color: #6b7280;
            font-size: 0.8rem;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .form-options .forgot-link:hover {
            color: #f97316;
        }

        .form-actions {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.6rem;
            margin-top: 0.25rem;
        }

        .form-actions .btn-primary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.75rem 1.8rem;
            border-radius: 14px;
            border: none;
            font-weight: 600;
            font-size: 0.9rem;
            font-family: inherit;
            color: #fff;
            background: linear-gradient(135deg, #22c55e, #16a34a);
            cursor: pointer;
            transition: all 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
            box-shadow: 0 8px 24px rgba(34, 197, 94, 0.25);
            min-width: 120px;
            position: relative;
            overflow: hidden;
        }

        .form-actions .btn-primary::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, #16a34a, #15803d);
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .form-actions .btn-primary:hover:not(:disabled)::before {
            opacity: 1;
        }

        .form-actions .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px) scale(1.02);
            box-shadow: 0 12px 32px rgba(34, 197, 94, 0.35);
        }

        .form-actions .btn-primary:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .form-actions .btn-primary span {
            position: relative;
            z-index: 1;
        }

        .form-actions .btn-primary .spinner {
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, 0.25);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: none;
            position: relative;
            z-index: 1;
            flex-shrink: 0;
        }

        .form-actions .btn-primary .spinner.active {
            display: block;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        .form-actions .btn-secondary {
            display: inline-flex;
            align-items: center;
            gap: 0.3rem;
            padding: 0.6rem 1rem;
            border-radius: 14px;
            border: 1px solid #e5e7eb;
            background: #fff;
            color: #4b5563;
            font-weight: 500;
            font-size: 0.8rem;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            margin-left: auto;
        }

        .form-actions .btn-secondary:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            color: #1f2937;
        }

        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.2rem 0 1rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: #e5e7eb;
        }

        .divider span {
            color: #9ca3af;
            font-size: 0.7rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            white-space: nowrap;
        }

        .social-login {
            display: flex;
            gap: 0.6rem;
            flex-wrap: wrap;
        }

        .social-login .social-btn {
            flex: 1 1 auto;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.4rem;
            padding: 0.6rem 0.5rem;
            border-radius: 12px;
            border: 1px solid #e5e7eb;
            background: #fff;
            color: #4b5563;
            font-size: 0.8rem;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }

        .social-login .social-btn:hover {
            background: #f9fafb;
            border-color: #d1d5db;
            transform: translateY(-1px);
        }

        .social-login .social-btn i {
            font-size: 1rem;
        }

        .social-login .social-btn.google i {
            color: #ea4335;
        }

        .social-login .social-btn.facebook i {
            color: #1877f2;
        }

        .social-login .social-btn.apple i {
            color: #1f2937;
        }

        .footer-text {
            text-align: center;
            margin-top: 1.5rem;
            color: #9ca3af;
            font-size: 0.7rem;
            font-weight: 400;
            letter-spacing: 0.02em;
        }

        .footer-text a {
            color: #6b7280;
            text-decoration: none;
            transition: color 0.3s ease;
            font-weight: 500;
        }

        .footer-text a:hover {
            color: #22c55e;
        }

        .footer-text .heart {
            color: #f472b6;
        }

        /* ── Responsive ── */
        @media (max-width: 992px) {
            .split-container {
                flex-direction: column;
                min-height: 100vh;
            }

            .image-panel {
                flex: 0 0 40vh;
                /* fixed height on tablet */
                width: 100%;
            }

            .login-panel {
                flex: 1 1 auto;
                padding: 2rem 1.5rem;
                min-height: 60vh;
            }

            .login-card {
                padding: 2rem 1.5rem;
                max-width: 100%;
            }

            .image-panel .brand-overlay {
                bottom: 1.5rem;
                left: 1.5rem;
            }

            .image-panel .brand-overlay h1 {
                font-size: 2.2rem;
            }
        }

        @media (max-width: 576px) {
            .image-panel {
                flex: 0 0 30vh;
            }

            .login-panel {
                padding: 1.5rem 1rem;
                min-height: 70vh;
            }

            .login-card {
                padding: 1.5rem 1rem;
            }

            .login-card .logo-wrapper .logo-icon {
                padding: 0.2rem 1rem 0.2rem 0.6rem;
            }

            .login-card .logo-wrapper .logo-icon i {
                font-size: 1.4rem;
            }

            .login-card .logo-wrapper .logo-icon .logo-text {
                font-size: 1.2rem;
            }

            .login-card .card-header-text h2 {
                font-size: 1.3rem;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .form-actions .btn-secondary {
                margin-left: 0;
                justify-content: center;
            }

            .form-actions .btn-primary {
                width: 100%;
                justify-content: center;
            }

            .social-login {
                flex-direction: column;
            }

            .form-options {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }

            .image-panel .brand-overlay h1 {
                font-size: 1.8rem;
            }

            .image-panel .brand-overlay p {
                font-size: 0.85rem;
            }

            .image-panel .brand-overlay {
                bottom: 1rem;
                left: 1rem;
            }
        }

        @media (max-width: 400px) {
            .login-card {
                padding: 1.2rem 0.8rem;
            }

            .login-panel {
                padding: 0.8rem;
            }

            .input-group .form-control {
                font-size: 0.85rem;
                padding: 0.6rem 0.6rem;
            }

            .input-group .input-icon {
                padding-left: 0.6rem;
                font-size: 0.9rem;
            }

            .input-group .toggle-password {
                padding-right: 0.6rem;
            }
        }
    </style>
</head>

<body>

    <div class="split-container">

        <!-- ─── Left Panel: Bangladeshi Grocery Market ─── -->
        <div class="image-panel">
            <img class="real-image"
                src="https://images.unsplash.com/photo-1559592413-7cec4d0cae2b?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80"
                alt="Bangladesh Grocery Market" loading="lazy">
            <div class="overlay-gradient"></div>
            <div class="brand-overlay">
                <h1>Velora<span>Mart</span></h1>
                <p>Fresh groceries, delivered.</p>
            </div>
        </div>

        <!-- ─── Right Panel: White Gorgeous Card ─── -->
        <div class="login-panel">
            <div class="login-card">

                <!-- Logo -->
                <div class="logo-wrapper">
                    <div class="logo-icon">
                        <i class="bi bi-basket2-fill"></i>
                        <span class="logo-text">Velora<span>Mart</span></span>
                    </div>
                </div>

                <!-- Header -->
                <div class="card-header-text">
                    <div class="greeting-badge">
                        <i class="bi bi-flower1"></i> Welcome back
                    </div>
                    <h2><i class="bi bi-bag-check"></i> Sign in</h2>
                    <p>Enter your credentials to access your account</p>
                </div>

                <!-- Alert -->
                @if (Session::has('account_deactivated'))
                    <div class="alert" role="alert">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        {{ Session::get('account_deactivated') }}
                    </div>
                @endif

                @if (Session::has('success'))
                    <div class="alert alert-success" role="alert">
                        <i class="bi bi-check-circle-fill"></i>
                        {{ Session::get('success') }}
                    </div>
                @endif

                <!-- Form -->
                <form id="login" method="post" action="{{ url('/login') }}" novalidate>
                    @csrf

                    <!-- Email -->
                    <div class="form-group" style="margin-bottom:1rem;">
                        <div class="input-group @error('email') has-error @enderror">
                            <span class="input-icon"><i class="bi bi-envelope"></i></span>
                            <input id="email" type="email"
                                class="form-control @error('email') is-invalid @enderror" name="email"
                                value="{{ old('email') }}" placeholder="Email address" autocomplete="email" autofocus
                                required>
                        </div>
                        @error('email')
                            <div class="input-error">
                                <i class="bi bi-dot"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div class="form-group" style="margin-bottom:1rem;">
                        <div class="input-group @error('password') has-error @enderror">
                            <span class="input-icon"><i class="bi bi-key"></i></span>
                            <input id="password" type="password"
                                class="form-control @error('password') is-invalid @enderror" name="password"
                                placeholder="Password" autocomplete="current-password" required>
                            <button type="button" class="toggle-password" id="togglePassword"
                                aria-label="Toggle password visibility">
                                <i class="bi bi-eye-slash" id="toggleIcon"></i>
                            </button>
                        </div>
                        @error('password')
                            <div class="input-error">
                                <i class="bi bi-dot"></i> {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <!-- Options -->
                    <div class="form-options">
                        <label class="remember-me">
                            <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                            Keep me signed in
                        </label>
                        <a class="forgot-link" href="{{ route('password.request') }}">
                            Forgot password?
                        </a>
                    </div>

                    <!-- Actions -->
                    <div class="form-actions">
                        <button id="submit" class="btn-primary" type="submit">
                            <span>Sign In</span>
                            <span class="spinner" id="spinner"></span>
                        </button>
                        <a class="btn-secondary" href="#">
                            <i class="bi bi-person-plus"></i> Create account
                        </a>
                    </div>

                </form>

                <!-- Divider -->
                <div class="divider">
                    <span>or continue with</span>
                </div>

                <!-- Social Login -->
                <div class="social-login">
                    <a href="#" class="social-btn google">
                        <i class="bi bi-google"></i> Google
                    </a>
                    <a href="#" class="social-btn facebook">
                        <i class="bi bi-facebook"></i> Facebook
                    </a>
                    <a href="#" class="social-btn apple">
                        <i class="bi bi-apple"></i> Apple
                    </a>
                </div>

                <!-- Footer -->
                <p class="footer-text">
                    <span class="heart"></span> Velora Technologies Ltd. &middot; <a href="#">Neighborhood
                        Grocer</a>
                </p>

            </div><!-- /login-card -->
        </div><!-- /login-panel -->

    </div><!-- /split-container -->

    <!-- ─── Scripts ─── -->
    <script>
        (function() {
            'use strict';

            const form = document.getElementById('login');
            const submitBtn = document.getElementById('submit');
            const spinner = document.getElementById('spinner');
            const email = document.getElementById('email');
            const password = document.getElementById('password');
            const toggleBtn = document.getElementById('togglePassword');
            const toggleIcon = document.getElementById('toggleIcon');

            // ── Toggle password visibility ──
            toggleBtn.addEventListener('click', function() {
                const isPassword = password.type === 'password';
                password.type = isPassword ? 'text' : 'password';
                toggleIcon.className = isPassword ? 'bi bi-eye' : 'bi bi-eye-slash';
            });

            // ── Form submit: show spinner & lock fields ──
            form.addEventListener('submit', function(e) {
                submitBtn.disabled = true;
                email.readOnly = true;
                password.readOnly = true;
                spinner.classList.add('active');
            });

            // ── Safety: re-enable after 6s if form didn't submit ──
            let safetyTimer = setTimeout(function() {
                resetUI();
            }, 6000);

            function resetUI() {
                submitBtn.disabled = false;
                email.readOnly = false;
                password.readOnly = false;
                spinner.classList.remove('active');
                clearTimeout(safetyTimer);
            }

            window.addEventListener('beforeunload', function() {
                clearTimeout(safetyTimer);
            });

            window.addEventListener('load', function() {
                const hasError = document.querySelector('.is-invalid, .has-error, .alert');
                if (hasError) {
                    resetUI();
                }
            });

            email.addEventListener('focus', function() {
                if (submitBtn.disabled) resetUI();
            });
            password.addEventListener('focus', function() {
                if (submitBtn.disabled) resetUI();
            });

            window.resetLoginUI = resetUI;

        })();
    </script>

</body>

</html>
