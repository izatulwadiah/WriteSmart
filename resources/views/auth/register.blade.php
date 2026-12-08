<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Sign Up | WriteSmart</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            font-family: Arial, Helvetica, sans-serif;
            background-image: url('{{ asset("images/background.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* CARD MAIN CONTAINER */
        .signup-container {
            width: 100%;
            max-width: 950px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            align-items: center;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(40, 10, 80, 0.15);
            padding: 30px;
            overflow: hidden;
        }

        /* LEFT SIDE: LOGO AND WELCOME MESSAGE */
        .welcome-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            padding: 20px;
        }

        .logo {
            width: 140px;
            height: 140px;
            margin-bottom: 12px;
            flex-shrink: 0;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .welcome-section h1 {
            color: #1a0826;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 6px;
            line-height: 1.2;
        }

        .welcome-section p {
            color: #332147;
            font-size: 14px;
            font-style: italic;
            line-height: 1.4;
        }

        /* RIGHT SIDE: FORM */
        .form-section {
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 10px 20px;
        }

        .signup-form {
            width: 100%;
            max-width: 380px;
            margin: 0 auto;
        }

        .form-group {
            position: relative;
            margin-bottom: 12px;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            height: 48px;
            border: 1px solid #c88aff;
            border-radius: 25px;
            padding: 16px 16px 4px;
            background: #ffffff;
            color: #333;
            font-family: inherit;
            font-size: 13px;
            outline: none;
            box-shadow: 0 2px 5px rgba(65, 24, 120, 0.08);
            transition: all 0.2s;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #7125d5;
            box-shadow: 0 0 0 3px rgba(113, 37, 213, 0.2);
        }

        .form-group label {
            position: absolute;
            top: 6px;
            left: 16px;
            font-size: 10px;
            color: #777;
            pointer-events: none;
        }

        .form-group select {
            padding-top: 16px;
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            cursor: pointer;
        }

        /* SVG CHEVRON FOR SELECT */
        .select-arrow {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: #873dff;
            pointer-events: none;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .password-input {
            padding-right: 45px !important;
        }

        /* SVG EYE BUTTON FOR PASSWORD TOGGLE */
        .toggle-password {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #8d4cff;
            cursor: pointer;
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: color 0.2s;
        }

        .toggle-password:hover {
            color: #631bd2;
        }

        .toggle-password svg {
            width: 18px;
            height: 18px;
            fill: none;
            stroke: currentColor;
            stroke-width: 2;
            stroke-linecap: round;
            stroke-linejoin: round;
        }

        .error-message {
            color: #b00000;
            font-size: 11px;
            margin: 4px 14px 0;
        }

        .form-error {
            background: rgba(255, 235, 235, 0.95);
            border: 1px solid #ffb4b4;
            color: #a40000;
            border-radius: 10px;
            padding: 8px 12px;
            font-size: 12px;
            margin-bottom: 12px;
        }

        /* SOCIAL REGISTER BUTTONS (GOOGLE & FACEBOOK) */
        .social-title {
            text-align: center;
            font-size: 11px;
            color: #2b1842;
            margin: 10px 0 8px;
        }

        .social-buttons {
            display: flex;
            justify-content: center;
            gap: 14px;
            margin-bottom: 16px;
        }

        .social-button {
            width: 38px;
            height: 38px;
            border: 1px solid rgba(114, 36, 214, 0.25);
            border-radius: 10px;
            background: #ffffff;
            display: flex;
            justify-content: center;
            align-items: center;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            text-decoration: none;
        }

        .social-button:hover {
            background: #f8f5ff;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(114, 36, 214, 0.15);
        }

        .social-button svg {
            width: 18px;
            height: 18px;
        }

        /* REGISTER BUTTON */
        .register-button {
            display: block;
            width: 70%;
            height: 42px;
            margin: 0 auto 12px;
            border: none;
            border-radius: 25px;
            background: #7224d6;
            color: white;
            font-size: 14px;
            font-weight: bold;
            cursor: pointer;
            box-shadow: 0 4px 10px rgba(114, 36, 214, 0.3);
            transition: 0.2s;
        }

        .register-button:hover {
            background: #5e16bd;
            transform: translateY(-1px);
        }

        .login-text {
            text-align: center;
            color: #24133d;
            font-size: 12px;
        }

        .login-text a {
            color: #5112be;
            font-weight: bold;
            text-decoration: underline;
        }

        .login-text a:hover {
            color: #782de5;
        }

        /* ROLE AND CLASS SIDE BY SIDE */
        .role-class-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
        }
        .role-class-row .form-group { min-width: 0; }
        .role-class-row.teacher-mode { grid-template-columns: 1fr; }
        .role-class-row #classGroup[hidden] { display: none !important; }
        .role-class-row select { padding-right: 30px; }
        @media (max-width: 390px) {
            .role-class-row { grid-template-columns: 1fr; }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .signup-container {
                grid-template-columns: 1fr;
                max-width: 450px;
                padding: 20px 15px;
            }

            .welcome-section {
                padding: 10px 10px 20px;
            }

            .logo {
                width: 110px;
                height: 110px;
            }

            .welcome-section h1 {
                font-size: 22px;
            }

            .form-section {
                padding: 0 10px;
            }
        }
    </style>
</head>

<body>

    <main class="signup-container">

        <!-- LEFT: LOGO AND WELCOME MESSAGE -->
        <section class="welcome-section">
            <div class="logo">
                <img
                    src="{{ asset('images/logo.png') }}"
                    alt="WriteSmart Logo"
                >
            </div>

            <h1>Create new account</h1>
            <p>Join us to start your learning journey</p>
        </section>

        <!-- RIGHT: REGISTRATION FORM -->
        <section class="form-section">

            <form
                class="signup-form"
                method="POST"
                action="{{ route('register') }}"
            >
                @csrf

                @if ($errors->any())
                    <div class="form-error">
                        Please check your information and try again.
                    </div>
                @endif

                <!-- FULL NAME -->
                <div class="form-group">
                    <label for="name">Full name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="John Doe"
                        required
                        autocomplete="name"
                    >
                    @error('name')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- EMAIL ADDRESS -->
                <div class="form-group">
                    <label for="email">Email address</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="john.doe@gmail.com"
                        required
                        autocomplete="email"
                    >
                    @error('email')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- ROLE AND CLASS -->
                <div class="role-class-row" id="roleClassRow">
                    <div class="form-group">
                        <label for="role">Role (Student/Teacher)</label>
                        <select id="role" name="role" required>
                            <option value="student" {{ old('role', 'student') === 'student' ? 'selected' : '' }}>Student</option>
                            <option value="teacher" {{ old('role') === 'teacher' ? 'selected' : '' }}>Teacher</option>
                        </select>
                        <div class="select-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </div>
                        @error('role') <p class="error-message">{{ $message }}</p> @enderror
                    </div>
                    <div class="form-group" id="classGroup">
                        <label for="school_class_id">Class</label>
                        <select id="school_class_id" name="school_class_id" required>
                            <option value="">Select class</option>
                            @foreach ($classes as $schoolClass)
                                <option value="{{ $schoolClass->id }}" data-form-level="{{ $schoolClass->form_level }}"
                                    {{ (string) old('school_class_id') === (string) $schoolClass->id ? 'selected' : '' }}>
                                    Form {{ $schoolClass->form_level }} — {{ $schoolClass->code }}
                                </option>
                            @endforeach
                        </select>
                        <div class="select-arrow">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"></polyline></svg>
                        </div>
                        @error('school_class_id') <p class="error-message">{{ $message }}</p> @enderror
                    </div>
                </div>
                <p id="formLevelHint" style="font-size:12px;color:#513184;margin:-5px 0 12px;" aria-live="polite"></p>

                <!-- PASSWORD -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="password-input"
                        placeholder="Enter your password"
                        required
                        autocomplete="new-password"
                    >
                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password', this)"
                        aria-label="Show password"
                    >
                        <svg viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                    @error('password')
                        <p class="error-message">{{ $message }}</p>
                    @enderror
                </div>

                <!-- CONFIRM PASSWORD -->
                <div class="form-group">
                    <label for="password_confirmation">Confirm password</label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="password-input"
                        placeholder="Confirm your password"
                        required
                        autocomplete="new-password"
                    >
                    <button
                        type="button"
                        class="toggle-password"
                        onclick="togglePassword('password_confirmation', this)"
                        aria-label="Show confirm password"
                    >
                        <svg viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                            <circle cx="12" cy="12" r="3"></circle>
                        </svg>
                    </button>
                </div>

                <!-- SOCIAL REGISTER -->
                <p class="social-title">Or register with</p>
                <div class="social-buttons">
                    <!-- BUTTON GOOGLE -->
                    <a href="{{ route('auth.google') }}" class="social-button" title="Register with Google">
                        <svg viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                            <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                        </svg>
                    </a>

                    <!-- BUTTON FACEBOOK -->
                    <a href="{{ route('auth.facebook') }}" class="social-button" title="Register with Facebook">
                        <svg viewBox="0 0 24 24" fill="#1877F2">
                            <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                        </svg>
                    </a>
                </div>

                <!-- REGISTER BUTTON -->
                <button type="submit" class="register-button">
                    Register
                </button>

                <!-- LOGIN LINK -->
                <p class="login-text">
                    Already have an account?
                    <a href="{{ route('login') }}">Login</a>
                </p>

            </form>

        </section>

    </main>

    <script>
        const eyeOpenSVG = `
            <svg viewBox="0 0 24 24">
                <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                <circle cx="12" cy="12" r="3"></circle>
            </svg>
        `;

        const eyeClosedSVG = `
            <svg viewBox="0 0 24 24">
                <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"></path>
                <line x1="1" y1="1" x2="23" y2="23"></line>
            </svg>
        `;

        const roleSelect = document.getElementById('role');
        const classGroup = document.getElementById('classGroup');
        const roleClassRow = document.getElementById('roleClassRow');
        const classSelect = document.getElementById('school_class_id');
        const formLevelHint = document.getElementById('formLevelHint');

        function updateRoleClass() {
            const isTeacher = roleSelect.value === 'teacher';
            classGroup.hidden = isTeacher;
            classSelect.disabled = isTeacher;
            classSelect.required = !isTeacher;
            roleClassRow.classList.toggle('teacher-mode', isTeacher);
            updateFormLevel();
        }

        function updateFormLevel() {
            if (roleSelect.value === 'teacher') {
                formLevelHint.textContent = '';
                return;
            }
            const level = classSelect.selectedOptions[0]?.dataset.formLevel;
            formLevelHint.textContent = level === '1' ? 'Writing level: Lower Form (Form 1)' :
                level === '5' ? 'Writing level: Upper Form (Form 5)' : '';
        }
        roleSelect.addEventListener('change', updateRoleClass);
        classSelect.addEventListener('change', updateFormLevel);
        updateRoleClass();

        function togglePassword(inputId, button) {
            const input = document.getElementById(inputId);

            if (input.type === 'password') {
                input.type = 'text';
                button.innerHTML = eyeClosedSVG;
                button.setAttribute('aria-label', 'Hide password');
            } else {
                input.type = 'password';
                button.innerHTML = eyeOpenSVG;
                button.setAttribute('aria-label', 'Show password');
            }
        }
    </script>

</body>
</html>