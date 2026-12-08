<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile | WriteSmart</title>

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
            color: #111;

            background-color: {{ auth()->user()->role === 'teacher' ? '#BDC0FA' : '#E8CBFB' }};
            background-image: url('{{ auth()->user()->role === 'teacher'
                ? asset("images/teacher-profile-bg.png")
                : asset("images/profile-bg.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            padding: 35px 20px;
        }

        /* =========================
           PROFILE PAGE
        ========================= */

        .profile-page {
            width: 100%;
            max-width: 950px;
            margin: 0 auto;
        }

        /* =========================
           BACK BUTTON
        ========================= */

        .back-button {
            display: inline-flex;
            align-items: center;
            gap: 8px;

            color: #111;
            text-decoration: none;

            font-size: 15px;
            font-weight: 600;

            margin-bottom: 15px;
        }

        .back-icon {
            width: 24px;
            height: 24px;

            border: 2px solid #222;
            border-radius: 50%;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 15px;
        }

        .back-button:hover {
            color: #7116df;
        }

        /* =========================
           TITLE
        ========================= */

        .page-title {
            text-align: center;

            font-size: 25px;
            font-weight: 700;

            margin-bottom: 15px;
        }

        .purple-line {
            width: 100%;
            height: 9px;

            background: #7116df;

            border-radius: 10px;

            margin-bottom: 20px;
        }

        /* =========================
           PROFILE CARD
        ========================= */

        .profile-card {
            width: 100%;

            background: rgba(255, 255, 255, 0.94);

            border-radius: 7px;

            padding: 30px 55px 20px;

            box-shadow: 0 3px 7px rgba(0, 0, 0, 0.20);
        }

        .card-title {
            text-align: center;

            font-size: 21px;
            font-weight: 500;

            margin-bottom: 25px;
        }

        /* =========================
           ACCOUNT INFORMATION
        ========================= */

        .account-section {
            display: grid;
            grid-template-columns: 130px 1fr;
            gap: 35px;

            align-items: center;
        }

        /* PROFILE PICTURE */

        .profile-picture-area {
            text-align: center;
        }

        .profile-picture {
            width: 115px;
            height: 115px;

            border-radius: 50%;

            margin: 0 auto 8px;

            background: #55b6ff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 65px;

            overflow: hidden;
        }

        .profile-picture img {
            width: 100%;
            height: 100%;

            object-fit: cover;
        }

        /* EDIT INFO */

        .edit-info {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            color: #111;
            text-decoration: none;

            font-size: 13px;

            cursor: pointer;
        }

        .edit-info:hover {
            color: #7116df;
            text-decoration: underline;
        }

        /* DETAILS */

        .account-details {
            width: 100%;
        }

        .info-row {
            display: grid;
            grid-template-columns: 135px 15px 1fr;

            align-items: center;

            margin-bottom: 11px;

            font-size: 16px;
        }

        .info-label {
            font-weight: 700;
        }

        .colon {
            font-weight: 700;
        }

        .info-value {
            word-break: break-word;
        }

        /* ROLE */

        .role-badge {
            display: inline-block;

            background: #ffc928;

            padding: 2px 7px;

            border-radius: 4px;

            font-weight: 700;
        }

        .role-badge-teacher {
            background: #79d54b;
            color: #12320d;
        }

        /* =========================
           DIVIDER
        ========================= */

        .divider {
            border: none;
            border-top: 1px solid #888;

            margin: 15px 0 20px;
        }

        /* =========================
           ADDITIONAL INFORMATION
        ========================= */

        .additional-title {
            font-size: 20px;
            font-weight: 500;

            margin-bottom: 18px;
        }

        .additional-info {
            margin-bottom: 35px;
        }

        .additional-row {
            display: grid;
            grid-template-columns: 135px 15px 1fr;

            align-items: center;

            margin-bottom: 14px;

            font-size: 16px;
        }

        /* PASSWORD */

        .password-area {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .password-dots {
            letter-spacing: 2px;
        }

        .edit-password {
            border: none;
            background: transparent;

            cursor: pointer;

            font-size: 20px;

            color: #333;
        }

        .edit-password:hover {
            color: #7116df;
        }

        /* =========================
           LOGOUT
        ========================= */

        .logout-area {
            display: flex;
            justify-content: center;

            margin-top: 10px;
        }

        .logout-button {
            width: 180px;
            height: 43px;

            border: none;
            border-radius: 7px;

            background: #ff1010;

            color: white;

            font-size: 16px;
            font-weight: 700;

            cursor: pointer;

            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.20);

            transition: 0.2s;
        }

        .logout-button:hover {
            background: #d90000;
        }

        /* =====================================================
           NOTIFICATION
        ===================================================== */

        .notification-container {
            position: fixed;

            right: 25px;
            bottom: 25px;

            display: flex;
            flex-direction: column;
            gap: 10px;

            z-index: 10000;
        }

        .profile-notification {
            position: relative;

            width: 270px;
            min-height: 58px;

            background: #b879ef;

            border-radius: 6px;

            padding: 10px 35px 10px 12px;

            display: flex;
            align-items: center;
            gap: 12px;

            box-shadow: 0 3px 8px rgba(0, 0, 0, 0.20);

            transition:
                opacity 0.3s ease,
                transform 0.3s ease;

            animation: notificationSlide 0.35s ease;
        }

        .notification-icon {
            width: 25px;
            height: 25px;

            min-width: 25px;

            border: 2px solid #087d58;
            border-radius: 50%;

            color: #087d58;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 15px;
            font-weight: 700;
        }

        .notification-text {
            color: #28163a;

            font-size: 13px;
            font-weight: 700;

            line-height: 1.25;
        }

        .notification-close {
            position: absolute;

            top: 4px;
            right: 7px;

            border: none;
            background: transparent;

            color: #4d2769;

            font-size: 17px;
            font-weight: 700;

            cursor: pointer;
        }

        @keyframes notificationSlide {
            from {
                opacity: 0;
                transform: translateX(50px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* =====================================================
           CHANGE PASSWORD MODAL
        ===================================================== */

        .modal-overlay {
            position: fixed;
            inset: 0;

            background: rgba(25, 20, 35, 0.48);

            display: flex;
            justify-content: center;
            align-items: center;

            padding: 20px;

            z-index: 9999;
        }

        .modal-overlay[hidden] {
            display: none !important;
        }

        /* MODAL */

        .password-modal {
            width: 100%;
            max-width: 370px;
            min-height: 500px;

            background: white;

            border-radius: 20px;

            position: relative;

            padding: 55px 18px 70px;

            box-shadow: 0 7px 20px rgba(0, 0, 0, 0.30);

            overflow: hidden;
        }

        /* PURPLE TOP */

        .modal-purple-top {
            position: absolute;

            top: 0;
            left: 0;

            width: 100%;
            height: 22px;

            background: #7116df;
        }

        /* CLOSE */

        .modal-close {
            position: absolute;

            top: 34px;
            right: 17px;

            width: 30px;
            height: 30px;

            border: none;
            background: transparent;

            color: #555;

            font-size: 25px;
            font-weight: 700;

            cursor: pointer;

            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            color: #7116df;
        }

        /* MODAL TITLE */

        .modal-title {
            text-align: center;

            font-size: 22px;
            font-weight: 700;

            margin-bottom: 32px;
        }

        /* =========================
           PASSWORD FORM
        ========================= */

        .password-form-group {
            margin-bottom: 20px;
        }

        .password-form-group label {
            display: block;

            font-size: 13px;
            font-weight: 600;

            margin-bottom: 7px;
        }

        .required {
            color: red;
            font-size: 17px;
        }

        .password-input-wrapper {
            position: relative;
        }

        .password-input-wrapper input {
            width: 100%;
            height: 43px;

            padding: 0 45px 0 12px;

            background: #eed7ff;

            border: 1px solid #d49bf7;
            border-radius: 7px;

            outline: none;

            font-family: inherit;
            font-size: 14px;
        }

        .password-input-wrapper input:focus {
            border-color: #7116df;

            box-shadow: 0 0 0 2px rgba(113, 22, 223, 0.12);
        }

        /* EYE */

        .show-password {
            position: absolute;

            top: 50%;
            right: 12px;

            transform: translateY(-50%);

            border: none;
            background: transparent;

            cursor: pointer;

            color: #4f4657;

            font-size: 18px;
        }

        /* PASSWORD STRENGTH */

        .password-strength {
            display: none;

            text-align: right;

            color: #008f32;

            font-size: 12px;

            margin-top: 7px;
        }

        /* ERRORS */

        .password-error {
            color: #d80000;

            font-size: 11px;

            margin-top: 5px;
        }

        /* CONFIRM */

        .confirm-area {
            position: absolute;

            bottom: 15px;
            left: 0;

            width: 100%;

            display: flex;
            justify-content: center;
        }

        .confirm-button {
            width: 180px;
            height: 40px;

            border: none;
            border-radius: 6px;

            background: #009536;

            color: white;

            font-size: 16px;
            font-weight: 700;

            cursor: pointer;

            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.20);

            transition: 0.2s;
        }

        .confirm-button:hover {
            background: #007e2d;
        }

        /* =========================
           RESPONSIVE
        ========================= */

        @media (max-width: 700px) {

            body {
                padding: 20px 15px;
            }

            .profile-card {
                padding: 25px;
            }

            .account-section {
                grid-template-columns: 1fr;
                gap: 20px;
            }

            .info-row,
            .additional-row {
                grid-template-columns: 110px 10px 1fr;

                font-size: 14px;
            }

            .notification-container {
                right: 15px;
                bottom: 15px;
            }
        }

        @media (max-width: 450px) {

            .profile-card {
                padding: 22px 15px;
            }

            .info-row,
            .additional-row {
                grid-template-columns: 1fr;
                gap: 4px;

                margin-bottom: 15px;
            }

            .colon {
                display: none;
            }

            .password-modal {
                max-width: 340px;
                min-height: 490px;
            }

            .profile-notification {
                width: 240px;
            }
        }
    </style>
</head>


<body>

<div class="profile-page">

    <!-- =========================
         BACK
    ========================== -->

    <a href="{{ auth()->user()->role === 'teacher' ? route('teacher.dashboard') : route('dashboard') }}" class="back-button">

        <span class="back-icon">←</span>

        <span>Back</span>

    </a>


    <!-- =========================
         TITLE
    ========================== -->

    <h1 class="page-title">
        MY PROFILE
    </h1>

    <div class="purple-line"></div>


    <!-- =========================
         PROFILE CARD
    ========================== -->

    <div class="profile-card">

        <h2 class="card-title">
            Account Information
        </h2>


        <div class="account-section">

            <!-- PROFILE PICTURE -->

            <div class="profile-picture-area">

                <div class="profile-picture">

                    @if(auth()->user()->role === 'teacher')
                        👩🏻‍🏫
                    @else
                        👦
                    @endif

                </div>


                <!-- EDIT PROFILE LINK -->

                <a
                    href="{{ route('profile.info.edit') }}"
                    class="edit-info"
                >
                    ✎ Edit Info
                </a>

            </div>


            <!-- ACCOUNT DETAILS -->

            <div class="account-details">


                <!-- FULLNAME -->

                <div class="info-row">

                    <span class="info-label">
                        Fullname
                    </span>

                    <span class="colon">
                        :
                    </span>

                    <span class="info-value">
                        {{ Auth::user()->name ?? '-' }}
                    </span>

                </div>


                <!-- EMAIL -->

                <div class="info-row">

                    <span class="info-label">
                        Email
                    </span>

                    <span class="colon">
                        :
                    </span>

                    <span class="info-value">
                        {{ Auth::user()->email ?? '-' }}
                    </span>

                </div>


                <!-- ROLE -->

                <div class="info-row">

                    <span class="info-label">
                        Role
                    </span>

                    <span class="colon">
                        :
                    </span>

                    <span class="info-value">

                        <span class="role-badge {{ auth()->user()->role === 'teacher' ? 'role-badge-teacher' : '' }}">

                            {{ ucfirst(Auth::user()->role ?? 'student') }}

                        </span>

                    </span>

                </div>


                <!-- CLASS: STUDENTS ONLY -->
                @if (Auth::user()->role === 'student')
                    <div class="info-row">
                        <span class="info-label">Class</span>
                        <span class="colon">:</span>
                        <span class="info-value">
                            @if (Auth::user()->schoolClass)
                                {{ Auth::user()->schoolClass->code }}
                                (Form {{ Auth::user()->schoolClass->form_level }})
                            @else
                                Not assigned
                            @endif
                        </span>
                    </div>
                @endif


                <!-- DATE JOINED -->

                <div class="info-row">

                    <span class="info-label">
                        Date Joined
                    </span>

                    <span class="colon">
                        :
                    </span>

                    <span class="info-value">

                        @if(Auth::user() && Auth::user()->created_at)

                            {{ Auth::user()->created_at->format('F Y') }}

                        @else

                            -

                        @endif

                    </span>

                </div>

            </div>

        </div>


        <!-- DIVIDER -->

        <hr class="divider">


        <!-- =========================
             ADDITIONAL INFO
        ========================== -->

        <h3 class="additional-title">
            Additional Information
        </h3>


        <div class="additional-info">


            <!-- USERNAME -->

            <div class="additional-row">

                <span class="info-label">
                    Username
                </span>

                <span class="colon">
                    :
                </span>

                <span>
                    {{ Auth::user()->name ?? '-' }}
                </span>

            </div>


            <!-- PASSWORD -->

            <div class="additional-row">

                <span class="info-label">
                    Password
                </span>

                <span class="colon">
                    :
                </span>


                <div class="password-area">

                    <span class="password-dots">
                        ••••••••••••
                    </span>


                    <button
                        type="button"
                        class="edit-password"
                        id="openPasswordModal"
                        title="Change Password"
                    >
                        ✎
                    </button>

                </div>

            </div>

        </div>


        <!-- =========================
             LOGOUT
        ========================== -->

        <div class="logout-area">

            <form
                method="POST"
                action="{{ route('logout') }}"
            >

                @csrf

                <button
                    type="submit"
                    class="logout-button"
                >
                    Log Out
                </button>

            </form>

        </div>

    </div>

</div>


<!-- =====================================================
     NOTIFICATIONS
===================================================== -->

<div class="notification-container">


    <!-- PROFILE UPDATED -->

    @if (session('status') === 'profile-updated')

        <div
            class="profile-notification auto-hide-notification"
            id="profileUpdatedNotification"
        >

            <div class="notification-icon">
                ✓
            </div>

            <div class="notification-text">
                Your Profile has been<br>
                updated!
            </div>

            <button
                type="button"
                class="notification-close"
                onclick="closeNotification('profileUpdatedNotification')"
            >
                ×
            </button>

        </div>

    @endif


    <!-- PASSWORD UPDATED -->

    @if (session('status') === 'password-updated')

        <div
            class="profile-notification auto-hide-notification"
            id="passwordUpdatedNotification"
        >

            <div class="notification-icon">
                ✓
            </div>

            <div class="notification-text">
                Your Password has been<br>
                updated!
            </div>

            <button
                type="button"
                class="notification-close"
                onclick="closeNotification('passwordUpdatedNotification')"
            >
                ×
            </button>

        </div>

    @endif

</div>



<!-- =====================================================
     CHANGE PASSWORD MODAL
===================================================== -->

<div
    class="modal-overlay"
    id="passwordModal"
    hidden
>

    <div class="password-modal">


        <!-- PURPLE TOP -->

        <div class="modal-purple-top"></div>


        <!-- CLOSE -->

        <button
            type="button"
            class="modal-close"
            id="closePasswordModal"
            aria-label="Close"
        >
            ×
        </button>


        <!-- TITLE -->

        <h2 class="modal-title">
            Change Password
        </h2>


        <!-- PASSWORD FORM -->

        <form
            method="POST"
            action="{{ route('password.update') }}"
        >

            @csrf
            @method('PUT')


            <!-- CURRENT PASSWORD -->

            <div class="password-form-group">

                <label for="current_password">

                    Current Password

                    <span class="required">
                        *
                    </span>

                </label>


                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="current_password"
                        name="current_password"
                        required
                        autocomplete="current-password"
                    >


                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword('current_password', this)"
                    >
                        ◉
                    </button>

                </div>


                @error('current_password', 'updatePassword')

                    <p class="password-error">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            <!-- NEW PASSWORD -->

            <div class="password-form-group">

                <label for="new_password">

                    New Password

                    <span class="required">
                        *
                    </span>

                </label>


                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="new_password"
                        name="password"
                        required
                        autocomplete="new-password"
                        oninput="checkPasswordStrength()"
                    >


                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword('new_password', this)"
                    >
                        ◉
                    </button>

                </div>


                <p
                    class="password-strength"
                    id="passwordStrength"
                >
                    ✓ Strong Password
                </p>


                @error('password', 'updatePassword')

                    <p class="password-error">
                        {{ $message }}
                    </p>

                @enderror

            </div>


            <!-- CONFIRM PASSWORD -->

            <div class="password-form-group">

                <label for="password_confirmation">

                    Confirm Password

                    <span class="required">
                        *
                    </span>

                </label>


                <div class="password-input-wrapper">

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                    >


                    <button
                        type="button"
                        class="show-password"
                        onclick="togglePassword('password_confirmation', this)"
                    >
                        ◉
                    </button>

                </div>

            </div>


            <!-- CONFIRM -->

            <div class="confirm-area">

                <button
                    type="submit"
                    class="confirm-button"
                >
                    Confirm
                </button>

            </div>

        </form>

    </div>

</div>



<script>

    document.addEventListener('DOMContentLoaded', function () {

        /* ================================
           PASSWORD MODAL
        ================================= */

        const passwordModal =
            document.getElementById('passwordModal');

        const openPasswordModal =
            document.getElementById('openPasswordModal');

        const closePasswordModal =
            document.getElementById('closePasswordModal');


        /* OPEN */

        openPasswordModal?.addEventListener('click', function () {

            passwordModal.hidden = false;

            document.body.style.overflow = 'hidden';

        });


        /* CLOSE */

        closePasswordModal.addEventListener('click', function () {

            passwordModal.hidden = true;

            document.body.style.overflow = '';

        });


        /* CLICK OUTSIDE */

        passwordModal.addEventListener('click', function (event) {

            if (event.target === passwordModal) {

                passwordModal.hidden = true;

                document.body.style.overflow = '';

            }

        });


        /* ESC */

        document.addEventListener('keydown', function (event) {

            if (
                event.key === 'Escape' &&
                !passwordModal.hidden
            ) {

                passwordModal.hidden = true;

                document.body.style.overflow = '';

            }

        });


        /* =====================================
           OPEN MODAL AGAIN IF PASSWORD ERROR
        ====================================== */

        @if (
            $errors->updatePassword->has('current_password') ||
            $errors->updatePassword->has('password')
        )

            passwordModal.hidden = false;

            document.body.style.overflow = 'hidden';

        @endif


        /* =====================================
           AUTO HIDE NOTIFICATIONS
        ====================================== */

        const notifications =
            document.querySelectorAll('.auto-hide-notification');


        notifications.forEach(function(notification) {

            setTimeout(function() {

                notification.style.opacity = '0';

                notification.style.transform =
                    'translateX(40px)';


                setTimeout(function() {

                    notification.style.display = 'none';

                }, 300);

            }, 4000);

        });

    });


    /* =====================================
       CLOSE NOTIFICATION
    ====================================== */

    function closeNotification(id) {

        const notification =
            document.getElementById(id);


        if (notification) {

            notification.style.display = 'none';

        }

    }


    /* =====================================
       SHOW / HIDE PASSWORD
    ====================================== */

    function togglePassword(inputId, button) {

        const input =
            document.getElementById(inputId);


        if (input.type === 'password') {

            input.type = 'text';

            button.textContent = '◎';

        } else {

            input.type = 'password';

            button.textContent = '◉';

        }

    }


    /* =====================================
       PASSWORD STRENGTH
    ====================================== */

    function checkPasswordStrength() {

        const password =
            document.getElementById('new_password').value;


        const strength =
            document.getElementById('passwordStrength');


        const hasUppercase =
            /[A-Z]/.test(password);

        const hasLowercase =
            /[a-z]/.test(password);

        const hasNumber =
            /[0-9]/.test(password);


        if (
            password.length >= 8 &&
            hasUppercase &&
            hasLowercase &&
            hasNumber
        ) {

            strength.style.display = 'block';

        } else {

            strength.style.display = 'none';

        }

    }

</script>

</body>
</html>