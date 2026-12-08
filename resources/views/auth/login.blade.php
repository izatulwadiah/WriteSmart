

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | WriteSmart</title>

    <!-- FontAwesome for Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: 'Poppins', Arial, sans-serif;

            /* Latar belakang imej awan & gradien */
            background-image: url('{{ asset("images/background.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;

            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Container telus tanpa kotak putih */
        .login-container {
            width: 100%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            gap: 40px;
        }

        /* BAHAGIAN KIRI: BORANG LOGIN */
        .login-section {
            padding: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-section h1 {
            font-size: 38px;
            font-weight: 800;
            color: #000;
            margin-bottom: 2px;
        }

        .subtitle {
            color: #111;
            font-size: 20px;
            font-weight: 700;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 18px;
            position: relative;
        }

        /* Input Pembungkus Ikon */
        .input-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .input-wrapper i.icon-left {
            position: absolute;
            left: 20px;
            color: #7b7b7b;
            font-size: 16px;
        }

        .input-wrapper i.icon-right {
            position: absolute;
            right: 20px;
            color: #8b5cf6;
            font-size: 16px;
            cursor: pointer;
        }

        .input-wrapper input {
            width: 100%;
            padding: 14px 45px 14px 50px;
            border: 2px solid #a855f7;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.95);
            font-size: 14px;
            outline: none;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
        }

        .input-wrapper input:focus {
            border-color: #6d28d9;
            box-shadow: 0 0 12px rgba(168, 85, 247, 0.3);
        }

        .error-message {
            color: #dc2626;
            font-size: 12px;
            margin-top: 5px;
            margin-left: 15px;
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            font-size: 13px;
            font-weight: 600;
            padding: 0 5px;
        }

        .remember-option {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #1f2937;
            cursor: pointer;
        }

        .remember-option input[type="checkbox"] {
            width: 16px;
            height: 16px;
            accent-color: #8b5cf6;
            cursor: pointer;
        }

        .form-options a {
            color: #000;
            text-decoration: none;
            font-weight: 700;
        }

        .login-button {
            width: 60%;
            padding: 12px;
            border: none;
            border-radius: 50px;
            background: linear-gradient(135deg, #7c3aed, #6d28d9);
            color: white;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 6px 15px rgba(109, 40, 217, 0.3);
            transition: transform 0.2s, background 0.2s;
            margin: 0 auto;
            display: block;
        }

        .login-button:hover {
            transform: translateY(-2px);
            background: linear-gradient(135deg, #6d28d9, #5b21b6);
        }

        .register-text {
            text-align: center;
            margin-top: 20px;
            color: #1f2937;
            font-size: 13px;
            font-weight: 600;
        }

        .register-text a {
            color: #7c3aed;
            text-decoration: none;
            font-weight: 700;
        }

        /* BAHAGIAN KANAN: LOGO & WELCOME BACK */
        .welcome-section {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 20px;
        }

        .logo {
            width: 180px;
            height: 180px;
            margin-bottom: 20px;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .welcome-section h2 {
            font-size: 40px;
            font-weight: 800;
            color: #000;
            margin-bottom: 5px;
        }

        .welcome-section p {
            max-width: 320px;
            color: #1f2937;
            font-size: 16px;
            font-style: italic;
            font-weight: 500;
            line-height: 1.4;
        }

        /* RESPONSIVE DESIGN */
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }

            .welcome-section {
                order: -1;
            }

            .login-button {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- KIRI: FORM LOGIN -->
        <section class="login-section">

            <h1>Hello!</h1>
            <p class="subtitle">Log in to you account</p>

            <!-- Status Sesi -->
            @if (session('status'))
                <div style="color: #15803d; font-size: 13px; margin-bottom: 15px;">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fa-regular fa-envelope icon-left"></i>
                        <input
                            id="email"
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            placeholder="Email address"
                            required
                            autofocus
                            autocomplete="username"
                        >
                    </div>
                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <div class="input-wrapper">
                        <i class="fa-solid fa-lock icon-left"></i>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            placeholder="Password"
                            required
                            autocomplete="current-password"
                        >
                        <i class="fa-regular fa-eye icon-right" onclick="togglePassword()"></i>
                    </div>
                    @error('password')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember me & Forgot password -->
                <div class="form-options">
                    <label class="remember-option" for="remember">
                        <input id="remember" type="checkbox" name="remember">
                        <span>Remember Me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}">Forget password?</a>
                    @endif
                </div>

                <!-- Butang Submit -->
                <button type="submit" class="login-button">
                    Log in
                </button>

            </form>

            <!-- Sign Up Link -->
            @if (Route::has('register'))
                <p class="register-text">
                    Don't have an account yet?
                    <a href="{{ route('register') }}">Signup</a>
                </p>
            @endif

        </section>

        <!-- KANAN: WELCOME SECTION -->
        <section class="welcome-section">

            <div class="logo">
                <img src="{{ asset('images/logo.png') }}" alt="WriteSmart Logo">
            </div>

            <h2>Welcome back!</h2>

            <p>Login to your account to start your learning journey</p>

        </section>

    </div>

    <script>
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = event.target;
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>