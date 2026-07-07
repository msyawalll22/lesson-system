<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Principal Dashboard | Modern Minimalist Login</title>
    
    <!-- Google Fonts: Inter for clean modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 (free icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/auth/login.css') }}">
</head>
<body>

<!-- MINIMALIST BUILDING BACKGROUND -->
<div class="building-bg">
    <div class="sky-overlay"></div>
    <div class="moon"></div>
    <div class="buildings">
        <div class="building b1"></div>
        <div class="building b2"></div>
        <div class="building b3"></div>
        <div class="building b4"></div>
        <div class="building b5"></div>
        <div class="building b6"></div>
        <div class="building b7"></div>
        <div class="building b8"></div>
        <div class="building b9"></div>
        <div class="building b10"></div>
        <div class="building b11"></div>
        <div class="building b12"></div>
        <div class="building b13"></div>
        <div class="building b14"></div>
        <div class="building b15"></div>
        <div class="building b16"></div>
        <div class="building b17"></div>
        <div class="building b18"></div>
        <div class="building b19"></div>
        <div class="building b20"></div>
    </div>
    <div class="glow-spot"></div>
</div>

<!-- LOGIN CARD -->
<div class="login-container">
    <!-- Branding / Minimalist modern -->
    <div class="brand">
        <div class="logo-wrapper">
            <i class="fas fa-building logo-bg" aria-hidden="true"></i>
            <i class="fas fa-lock logo-icon" aria-hidden="true"></i>
        </div>
        <h1>Principal Dashboard</h1>
        <p>Sign in to continue</p>
    </div>

    <!-- Demo status message -->
    <div id="demoMessage" class="message" style="display: none;"></div>

    <!-- Login Form -->
    <form id="loginForm" method="POST" action="#">
        <!-- Email -->
        <div class="input-group">
            <label class="input-label" for="email">Email address</label>
            <div class="input-field">
                <i class="far fa-envelope"></i>
                <input type="email" id="email" name="email" placeholder="admin@school.edu" autocomplete="email" value="">
            </div>
        </div>

        <!-- Password -->
        <div class="input-group">
            <label class="input-label" for="password">Password</label>
            <div class="input-field">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" name="password" placeholder="··········" autocomplete="current-password">
            </div>
        </div>

        <!-- Options Row -->
        <div class="options-row">
            <label class="remember">
                <input type="checkbox" name="remember_me" id="remember_me">
                <label for="remember_me">Remember me</label>
            </label>
            <!-- Forgot password link removed as requested -->
        </div>

        <!-- Login Button -->
        <button type="submit" class="login-btn" id="loginBtn">
            <span>Sign in</span>
        </button>
    </form>
</div>

<script>
    // Modern minimalist interactive demo: simple validation & style feedback
    const emailInput = document.getElementById('email');
    const passwordInput = document.getElementById('password');
    const demoMessageDiv = document.getElementById('demoMessage');
    const form = document.getElementById('loginForm');

    // Helper to show temporary message
    function showMessage(msg, isError = true) {
        demoMessageDiv.style.display = 'block';
        demoMessageDiv.textContent = msg;
        demoMessageDiv.className = isError ? 'message error-message' : 'message';
        setTimeout(() => {
            demoMessageDiv.style.display = 'none';
        }, 2800);
    }

    // Basic live validation and demo handler
    form.addEventListener('submit', (e) => {
        e.preventDefault();

        const email = emailInput.value.trim();
        const password = passwordInput.value;

        // minimalist validation
        if (!email) {
            showMessage('Please enter your email address.', true);
            emailInput.focus();
            return;
        }
        if (!email.includes('@') || !email.includes('.')) {
            showMessage('Please enter a valid email (e.g., name@domain.com).', true);
            return;
        }
        if (!password) {
            showMessage('Please enter your password.', true);
            passwordInput.focus();
            return;
        }
        if (password.length < 4) {
            showMessage('Password must be at least 4 characters.', true);
            return;
        }

        // Simulate success - modern minimalist feedback
        showMessage(`Welcome back, Principal! (Demo sign-in as ${email})`, false);
    });

    // Focus on email field after load
    window.addEventListener('load', () => {
        setTimeout(() => {
            emailInput.focus();
        }, 100);
    });

    // Prevent any default anchor behavior (none exist, but safe)
    const allAnchors = document.querySelectorAll('a');
    allAnchors.forEach(anchor => {
        anchor.addEventListener('click', (e) => {
            e.preventDefault();
        });
    });
</script>
</body>
</html>