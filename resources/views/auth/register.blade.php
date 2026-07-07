<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>Principal Dashboard | Create Account</title>
    <!-- Google Fonts: Inter for clean modern typography -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <!-- Font Awesome 6 (free icons) -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
   <link rel="stylesheet" href="{{ asset('css/auth/register.css') }}">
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

<!-- REGISTER CARD -->
<div class="register-container">
    <div class="brand">
        <div class="logo-wrapper">
            <i class="fas fa-user-plus logo-icon"></i>
        </div>
        <h1>Create account</h1>
        <p>Join the Principal Dashboard</p>
    </div>

    <!-- Laravel Validation Errors -->
    @if ($errors->any())
        <div class="message error-message" style="display: block; margin-bottom: 20px;">
            <ul style="list-style: none; padding: 0; margin: 0;">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Registration Form Linked to Laravel Route -->
    <form id="registerForm" method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="input-group">
            <label class="input-label" for="name">Full name</label>
            <div class="input-field">
                <i class="far fa-user"></i>
                <input type="text" id="name" name="name" placeholder="Alex Morgan" autocomplete="name" value="{{ old('name') }}" required>
            </div>
        </div>

        <!-- Email Address -->
        <div class="input-group">
            <label class="input-label" for="email">Email address</label>
            <div class="input-field">
                <i class="far fa-envelope"></i>
                <input type="email" id="email" name="email" placeholder="admin@school.edu" autocomplete="email" value="{{ old('email') }}" required>
            </div>
        </div>

        <!-- Password with strength meter -->
        <div class="input-group">
            <label class="input-label" for="password">Password</label>
            <div class="input-field">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" name="password" placeholder="Create a strong password" autocomplete="new-password" required>
                <i class="fas fa-eye-slash toggle-password" id="togglePasswordIcon" style="cursor: pointer; position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);"></i>
            </div>
            <div class="password-strength">
                <div class="strength-bar" id="strengthBar"></div>
            </div>
            <span class="strength-text" id="strengthText"></span>
        </div>

        <!-- Confirm Password -->
        <div class="input-group">
            <label class="input-label" for="password_confirmation">Confirm password</label>
            <div class="input-field">
                <i class="fas fa-check-circle"></i>
                <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Confirm your password" autocomplete="new-password" required>
                <i class="fas fa-eye-slash toggle-password" id="toggleConfirmIcon" style="cursor: pointer; position: absolute; right: 1rem; top: 50%; transform: translateY(-50%);"></i>
            </div>
        </div>

        <button type="submit" class="register-btn" id="registerBtn">
            <span>Create account</span>
        </button>
    </form>

    <div class="signin-prompt">
        Already have an account?
        <a href="{{ route('login') }}">Sign in</a>
    </div>
</div>

<script>
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');

    // Password strength logic
    function checkPasswordStrength(password) {
        let score = 0;
        if (!password) return { score: 0, label: '', color: '#eef2f6' };
        if (password.length >= 6) score++;
        if (password.length >= 10) score++;
        if (/[A-Z]/.test(password)) score++;
        if (/[0-9]/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        if (score <= 1) return { score: 20, label: 'Weak', color: '#e07c4c' };
        if (score <= 2) return { score: 45, label: 'Fair', color: '#f5c542' };
        if (score <= 3) return { score: 70, label: 'Good', color: '#7ba56d' };
        return { score: 100, label: 'Strong', color: '#2c9a6e' };
    }

    function updateStrength() {
        const pwd = passwordInput.value;
        const strength = checkPasswordStrength(pwd);
        strengthBar.style.width = strength.score + '%';
        strengthBar.style.backgroundColor = strength.color;
        strengthText.textContent = strength.label;
        strengthText.style.color = strength.color;
    }

    // Toggle password visibility
    function setupPasswordToggle(toggleId, inputId) {
        const toggleIcon = document.getElementById(toggleId);
        const inputField = document.getElementById(inputId);
        if (toggleIcon && inputField) {
            toggleIcon.addEventListener('click', function() {
                const type = inputField.getAttribute('type') === 'password' ? 'text' : 'password';
                inputField.setAttribute('type', type);
                this.classList.toggle('fa-eye');
                this.classList.toggle('fa-eye-slash');
            });
        }
    }

    passwordInput.addEventListener('input', updateStrength);
    setupPasswordToggle('togglePasswordIcon', 'password');
    setupPasswordToggle('toggleConfirmIcon', 'password_confirmation');

    // Initialize strength on page load
    window.addEventListener('DOMContentLoaded', function() {
        updateStrength();
    });
</script>
</body>
</html>