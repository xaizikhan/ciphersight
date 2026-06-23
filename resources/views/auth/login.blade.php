<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Image Encryption Platform</title>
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
            margin-bottom: 40px;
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

        .login-container {
            background: rgba(70, 48, 84, 0.1);
            backdrop-filter: blur(15px);
            border-radius: 15px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .login-title {
            font-size: 1.8rem;
            margin-bottom: 20px;
            font-weight: 600;
            font-family: sans-serif;
            text-align: center;
        }

        .form-group {
            margin-bottom: 25px;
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

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .remember-me input {
            width: 18px;
            height: 18px;
        }

        .forgot-password {
            color: #4fc3f7;
            text-decoration: none;
            transition: color 0.3s;
        }

        .forgot-password:hover {
            color: #29b6f6;
            text-decoration: underline;
        }

        .login-btn {
            width: 100%;
            padding: 15px;
            border: none;
            border-radius: 8px;
            background: #4fc3f7;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-bottom: 25px;
            border-radius: 15px;
            border: 3px solid rgb(54, 54, 54)
        }

        .login-btn:hover {
            background: linear-gradient(135deg, #29b6f6, #039be5);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .signup-link {
            text-align: center;
            font-size: 1rem;
        }

        .signup-link a {
            color: #4fc3f7;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .signup-link a:hover {
            color: #29b6f6;
            text-decoration: underline;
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
            .main-title {
                font-size: 2rem;
            }

            .sub-title {
                font-size: 1.2rem;
            }

            .login-container {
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

            .login-container {
                padding: 25px 20px;
            }

            .remember-forgot {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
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

        <div class="login-container">
            <h2 class="login-title">Login To Dashboard</h2>
            <form id="login-form" method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Email</label>
                    <input id="email" type="email" class="form-input @error('email') is-invalid @enderror"
                        placeholder="Enter your email or phone number" name="email" value="{{ old('email') }}"
                        required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Password</label>
                    <input id="password" type="password" class="form-input @error('password') is-invalid @enderror"
                        name="password" required autocomplete="current-password" placeholder="Enter your password">

                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="remember-forgot">
                    <div class="remember-me">
                        <input type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label for="remember">Remember me</label>
                    </div>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="forgot-password">Forget Password?</a>
                    @endif
                </div>

                <button type="submit" class="login-btn">Login to Dashboard</button>

                <div class="signup-link">
                    Don't have an account? <a href="{{ route('register') }}">Create Account</a>
                </div>
            </form>
        </div>

        <div class="footer">
            <div class="platform-name">Secure Image Encryption Platformv10</div>
            <div class="platform-tech">Quantum/Chaos/DNA</div>
        </div>
    </div>
</body>

</html>
