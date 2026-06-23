<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Account - Secure Image Encryption</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #111112, #52465f);
            color: white;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 1200px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .main-title {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 10px;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            color: #764BA2;
        }

        .sub-title {
            font-size: 1 rem;
            font-weight: 300;
            margin-bottom: 30px;
            opacity: 0.9;
            font-weight: bold;
        }

        .tech-tags {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-bottom: 40px;
            flex-wrap: wrap;
        }

        .tech-tag {
            background: linear-gradient(90deg, #764BA2, #2C1C3C);
            padding: 8px 20px;
            border-radius: 30px;
            font-weight: 500;
            font-size: 1.1rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .form-container {
            display: flex;
            gap: 40px;
            width: 100%;
            max-width: 900px;
        }

        .form-section {
            flex: 1;
            background: rgba(70, 48, 84, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .info-section {
            flex: 1;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .form-title {
            font-size: 1.8rem;
            margin-bottom: 10px;
            font-weight: 600;
            font-family: sans-serif;
        }

        .form-subtitle {
            font-size: 1rem;
            margin-bottom: 30px;
            opacity: 0.8;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-row {
            display: flex;
            gap: 15px;
        }

        .form-row .form-group {
            flex: 1;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }

        .form-input {
            width: 100%;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.1);
            color: white;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-input:focus {
            outline: none;
            border-color: rgba(255, 255, 255, 0.6);
            background: rgba(255, 255, 255, 0.15);
        }

        .form-input::placeholder {
            color: rgba(255, 255, 255, 0.6);
        }

        .password-strength {
            margin-top: 10px;
            height: 5px;
            border-radius: 5px;
            background: rgba(255, 255, 255, 0.2);
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0%;
            border-radius: 5px;
            transition: width 0.3s ease;
        }

        .password-requirements {
            margin-top: 10px;
            font-size: 0.85rem;
            opacity: 0.8;
        }

        .requirement {
            display: flex;
            align-items: center;
            margin-bottom: 5px;
        }

        .requirement.met {
            color: #4caf50;
        }

        .requirement-icon {
            margin-right: 8px;
            font-size: 0.9rem;
        }

        .terms-group {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 25px;
        }

        .terms-group input {
            margin-top: 3px;
        }

        .terms-text {
            font-size: 0.9rem;
            line-height: 1.4;
        }

        .terms-text a {
            color: #4fc3f7;
            text-decoration: none;
        }

        .terms-text a:hover {
            text-decoration: underline;
        }

        .btn-group {
            display: flex;
            gap: 15px;
        }

        .btn {
            padding: 15px 25px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            flex: 1;
        }

        .btn-primary {
            background: linear-gradient(135deg, #4fc3f7, #29b6f6);
            color: white;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #29b6f6, #039be5);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .btn-secondary {
            background: rgba(255, 255, 255, 0.1);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .btn-secondary:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .login-link {
            text-align: center;
            margin-top: 25px;
            font-size: 1rem;
        }

        .login-link a {
            color: #4fc3f7;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .login-link a:hover {
            color: #29b6f6;
            text-decoration: underline;
        }

        .info-section h3 {
            font-size: 1.5rem;
            margin-bottom: 20px;
            font-weight: 600;
        }

        .features-list {
            list-style: none;
            margin-bottom: 30px;
        }

        .features-list li {
            margin-bottom: 15px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .feature-icon {
            color: #4fc3f7;
            font-size: 1.2rem;
            margin-top: 2px;
        }

        .security-badge {
            background: rgba(255, 255, 255, 0.1);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .security-badge h4 {
            font-size: 1.2rem;
            margin-bottom: 10px;
            color: #000000;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 0.9rem;
            opacity: 0.8;
        }

        .platform-name {
            font-size: 15px;
            font-weight: 400;
            margin-bottom: 1px;
        }

        .platform-tech {
            font-size: 14px;
            letter-spacing: 1px;
            color: #0d0d0e;
            font-weight: bold;
        }

        @media (max-width: 768px) {
            .form-container {
                flex-direction: column;
            }

            .main-title {
                font-size: 2rem;
            }

            .sub-title {
                font-size: 1.2rem;
            }

            .form-section {
                padding: 30px 25px;
            }
        }

        @media (max-width: 480px) {
            .main-title {
                font-size: 1.8rem;
            }

            .sub-title {
                font-size: 1rem;
            }

            .tech-tags {
                gap: 10px;
            }

            .tech-tag {
                padding: 6px 15px;
                font-size: 0.9rem;
            }

            .form-section {
                padding: 25px 20px;
            }

            .form-row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1 class="main-title">Secure Image Encryption</h1>
            <h2 class="sub-title">Advanced Cryptographic Analysis Platform</h2>

            <div class="tech-tags">
                <div class="tech-tag">Quantum</div>
                <div class="tech-tag">Chaos</div>
                <div class="tech-tag">DNA</div>
            </div>
        </div>

        <div class="form-container">
            <div class="form-section">
                <h2 class="form-title">Create Account</h2>
                <p class="form-subtitle">Join our secure platform for advanced image encryption</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">First Name</label>
                            <input type="text" name="first_name"
                                class="form-input @error('first_name') is-invalid @enderror"
                                value="{{ old('first_name') }}" required>

                            @error('first_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Last Name</label>
                            <input type="text" name="last_name" class="form-input" value="{{ old('last_name') }}"
                                required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" class="form-input @error('email') is-invalid @enderror"
                            value="{{ old('email') }}" required>

                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Phone Number</label>
                        <input type="text" name="phone" class="form-input" value="{{ old('phone') }}">
                    </div>

                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-input" required>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-input" required>
                    </div>

                    <div class="terms-group">
                        <input type="checkbox" name="terms" required>
                        <label>I agree to Terms & Privacy Policy</label>
                    </div>

                    <button type="submit" class="btn btn-primary">Create Account</button>
                </form>
            </div>

            <div class="info-section">
                <h3>Why Join Our Platform?</h3>
                <ul class="features-list">
                    <li>
                        <span class="feature-icon">🔒</span>
                        <div>
                            <strong>Military-Grade Encryption</strong>
                            <p>Protect your images with Quantum + Chaos + DNA encryption algorithms</p>
                        </div>
                    </li>
                    <li>
                        <span class="feature-icon">⚡</span>
                        <div>
                            <strong>Lightning Fast Processing</strong>
                            <p>Encrypt and decrypt images in seconds with our optimized algorithms</p>
                        </div>
                    </li>
                    <li>
                        <span class="feature-icon">🔑</span>
                        <div>
                            <strong>Secure Key Management</strong>
                            <p>Your encryption keys are protected using Quantum's algorithm-resistant protocols</p>
                        </div>
                    </li>
                    <li>
                        <span class="feature-icon">🌐</span>
                        <div>
                            <strong>Cross-Platform Access</strong>
                            <p>Access your encrypted images from any device, anywhere</p>
                        </div>
                    </li>
                </ul>

                <div class="security-badge">
                    <h4>🔐 Security Certified</h4>
                    <p>Our platform uses advanced cryptographic techniques including Quantum-resistant algorithms to
                        ensure your data remains secure against future threats.</p>
                </div>
            </div>
        </div>

        <div class="footer">
            <div class="platform-name">Secure Image Encryption Platformv10</div>
            <div class="platform-tech">Quantum/Chaos/DNA</div>
        </div>
    </div>

    <script>
        // Function to check password strength in real-time
        function checkPasswordStrength() {
            const password = document.getElementById('password').value;
            const strengthBar = document.getElementById('passwordStrengthBar');

            const requirements = {
                length: password.length >= 8,
                uppercase: /[A-Z]/.test(password),
                lowercase: /[a-z]/.test(password),
                number: /\d/.test(password),
                special: /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)
            };

            // Update requirement indicators and icons
            const reqIds = ['lengthReq', 'uppercaseReq', 'lowercaseReq', 'numberReq', 'specialReq'];
            const reqKeys = ['length', 'uppercase', 'lowercase', 'number', 'special'];

            reqKeys.forEach((key, index) => {
                const element = document.getElementById(reqIds[index]);
                const icon = element.querySelector('.requirement-icon');

                if (requirements[key]) {
                    element.className = 'requirement met';
                    icon.textContent = '✅';
                } else {
                    element.className = 'requirement';
                    icon.textContent = '❌';
                }
            });

            // Calculate strength score
            let strengthScore = 0;
            const requirementCount = Object.keys(requirements).length;
            const metRequirements = Object.values(requirements).filter(Boolean).length;
            strengthScore = (metRequirements / requirementCount) * 100;

            // Update strength bar
            strengthBar.style.width = strengthScore + '%';

            // Update strength bar color
            if (strengthScore < 40) {
                strengthBar.style.background = '#f44336';
            } else if (strengthScore < 80) {
                strengthBar.style.background = '#ff9800';
            } else {
                strengthBar.style.background = '#4caf50';
            }
        }

        // Function to check if passwords match
        function checkPasswordMatch() {
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const messageElement = document.getElementById('passwordMatchMessage');

            if (confirmPassword === '') {
                messageElement.textContent = '';
                return;
            }

            if (password === confirmPassword) {
                messageElement.textContent = 'Passwords match!';
                messageElement.style.color = '#4caf50';
            } else {
                messageElement.textContent = 'Passwords do not match!';
                messageElement.style.color = '#f44336';
            }
        }

        // Function to go back to login page
        function goToLogin() {
            window.location.href = 'login.html';
        }

        // Form submission handler
        // At the end of your createAcc.html script, modify the form submission:
        document.getElementById('createAccountForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // Get form values
            const firstName = document.getElementById('firstName').value;
            const lastName = document.getElementById('lastName').value;
            const email = document.getElementById('email').value;
            const phone = document.getElementById('phone').value;
            const password = document.getElementById('password').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            const terms = document.getElementById('terms').checked;

            // Validate passwords match
            if (password !== confirmPassword) {
                alert('Passwords do not match. Please check and try again.');
                return;
            }

            // Validate password strength
            if (!isPasswordStrong(password)) {
                alert('Please make sure your password meets all security requirements.');
                return;
            }

            // Validate terms accepted
            if (!terms) {
                alert('You must agree to the Terms of Service and Privacy Policy to create an account.');
                return;
            }

            // Store user data in localStorage
            const userData = {
                firstName: firstName,
                lastName: lastName,
                email: email,
                phone: phone,
                role: 'Premium User',
                createdAt: new Date().toISOString()
            };

            localStorage.setItem('demoUser', JSON.stringify(userData));
            localStorage.setItem('isLoggedIn', 'true');
            localStorage.setItem('userEmail', email);

            // Show success message
            alert('Account created successfully! Redirecting to dashboard...');

            // Redirect to dashboard
            setTimeout(() => {
                window.location.href = 'dashboard.html';
            }, 1500);
        });

        // Helper function to check password strength
        function isPasswordStrong(password) {
            const hasMinLength = password.length >= 8;
            const hasUpperCase = /[A-Z]/.test(password);
            const hasLowerCase = /[a-z]/.test(password);
            const hasNumbers = /\d/.test(password);
            const hasSpecialChar = /[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password);

            return hasMinLength && hasUpperCase && hasLowerCase && hasNumbers && hasSpecialChar;
        }

        // Helper function to validate email format
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }
    </script>
</body>

</html>
