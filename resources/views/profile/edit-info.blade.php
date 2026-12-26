<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Edit Profile | WriteSmart</title>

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

            background-color: #E8CBFB;
            background-image: url('{{ asset("images/profile-bg.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed;

            padding: 35px 20px;
            color: #111;
        }

        .edit-page {
            width: 100%;
            max-width: 950px;
            margin: 0 auto;
        }

        /* ========================
           BACK BUTTON
        ======================== */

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
            border: none;
            background: transparent;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: 500;
            line-height: 1;
        }

        .back-button:hover {
            color: #7116df;
        }

        /* ========================
           TITLE
        ======================== */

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

        /* ========================
           EDIT CARD
        ======================== */

        .edit-card {
            width: 100%;

            min-height: 500px;

            background: rgba(255, 255, 255, 0.94);

            border-radius: 7px;

            padding: 30px 55px;

            box-shadow: 0 3px 7px rgba(0, 0, 0, 0.20);
        }

        .card-title {
            text-align: center;

            font-size: 21px;
            font-weight: 500;

            margin-bottom: 20px;
        }

        /* ========================
           PROFILE PICTURE
        ======================== */

        .profile-picture-section {
            display: flex;
            flex-direction: column;
            align-items: center;

            margin-bottom: 20px;
        }

        .profile-picture {
            width: 115px;
            height: 115px;

            border-radius: 50%;

            background: #55b6ff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 65px;

            overflow: hidden;

            margin-bottom: 10px;
        }

        .profile-picture img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* HIDE REAL FILE INPUT */

        #profile_image {
            display: none;
        }

        .upload-label {
            display: inline-flex;
            align-items: center;
            gap: 5px;

            font-size: 13px;
            font-weight: 600;

            color: #111;

            text-decoration: underline;

            cursor: pointer;
        }

        .upload-label:hover {
            color: #7116df;
        }

        .upload-icon {
            font-size: 18px;
            text-decoration: none;
        }

        /* ========================
           DIVIDER
        ======================== */

        .divider {
            border: none;
            border-top: 1px solid #999;

            margin: 15px 0 20px;
        }

        /* ========================
           FORM
        ======================== */

        .form-area {
            max-width: 720px;
            margin: 0 auto;
        }

        .form-row {
            display: grid;

            grid-template-columns: 130px 15px 1fr;

            align-items: center;

            margin-bottom: 18px;
        }

        .form-row label {
            font-size: 16px;
            font-weight: 700;
        }

        .colon {
            font-size: 16px;
            font-weight: 700;
        }

        .form-input {
            width: 100%;

            height: 40px;

            padding: 0 12px;

            border: 1px solid transparent;
            border-radius: 5px;

            background: transparent;

            font-size: 16px;
            font-family: inherit;

            outline: none;

            transition: 0.2s;
        }

        .form-input:hover {
            background: #f8efff;
            border-color: #d7b0f5;
        }

        .form-input:focus {
            background: #f3e2ff;

            border-color: #7116df;

            box-shadow: 0 0 0 2px rgba(113, 22, 223, 0.10);
        }

        .input-error {
            grid-column: 3;

            color: #d80000;

            font-size: 12px;

            margin-top: 4px;
        }

        /* ========================
           SAVE BUTTON
        ======================== */

        .save-area {
            display: flex;
            justify-content: center;

            margin-top: 80px;
        }

        .save-button {
            width: 180px;
            height: 43px;

            border: none;
            border-radius: 6px;

            background: #0789f9;

            color: white;

            font-size: 16px;
            font-weight: 700;

            cursor: pointer;

            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.20);

            transition: 0.2s;
        }

        .save-button:hover {
            background: #0075d8;
            transform: translateY(-1px);
        }

        /* ========================
           RESPONSIVE
        ======================== */

        @media (max-width: 700px) {

            body {
                padding: 20px 15px;
            }

            .edit-card {
                padding: 25px;
            }

            .form-row {
                grid-template-columns: 100px 10px 1fr;
            }

            .form-row label,
            .form-input {
                font-size: 14px;
            }

            .save-area {
                margin-top: 50px;
            }
        }

        @media (max-width: 450px) {

            .edit-card {
                padding: 22px 15px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 6px;
            }

            .colon {
                display: none;
            }

            .input-error {
                grid-column: 1;
            }

            .page-title {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

<div class="edit-page">

    <!-- BACK -->

    <a href="{{ route('profile.edit') }}" class="back-button">

        <span class="back-icon">←</span>

        <span>Back</span>

    </a>


    <!-- TITLE -->

    <h1 class="page-title">
        EDIT PROFILE
    </h1>

    <div class="purple-line"></div>


    <!-- EDIT CARD -->

    <div class="edit-card">

        <h2 class="card-title">
            Edit Information
        </h2>


        <!-- UPDATE PROFILE FORM -->

        <form
            method="POST"
            action="{{ route('profile.update') }}"
            enctype="multipart/form-data"
        >

            @csrf
            @method('PATCH')


            <!-- PROFILE PICTURE -->

            <div class="profile-picture-section">

                <div class="profile-picture">

                    <img
                        id="profilePreview"
                        src="{{ asset('images/profile-avatar.png') }}"
                        alt="Profile Picture"
                        onerror="this.style.display='none'; document.getElementById('avatarFallback').style.display='flex';"
                    >

                    <span
                        id="avatarFallback"
                        style="
                            display:none;
                            width:100%;
                            height:100%;
                            align-items:center;
                            justify-content:center;
                        "
                    >
                        👦
                    </span>

                </div>


                <input
                    type="file"
                    id="profile_image"
                    name="profile_image"
                    accept="image/png,image/jpeg,image/jpg"
                >


                <label
                    for="profile_image"
                    class="upload-label"
                >

                    <span class="upload-icon">
                        ✎
                    </span>

                    <span>
                        Upload/Select Image
                    </span>

                </label>

            </div>


            <!-- LINE -->

            <hr class="divider">


            <!-- FORM INFORMATION -->

            <div class="form-area">


                <!-- FULLNAME -->

                <div class="form-row">

                    <label for="name">
                        Fullname
                    </label>

                    <span class="colon">
                        :
                    </span>


                    <input
                        type="text"
                        id="name"
                        name="name"
                        class="form-input"
                        value="{{ old('name', Auth::user()->name) }}"
                        required
                        autofocus
                        autocomplete="name"
                    >


                    @error('name')

                        <p class="input-error">
                            {{ $message }}
                        </p>

                    @enderror

                </div>


                <!-- EMAIL -->

                <div class="form-row">

                    <label for="email">
                        Email
                    </label>

                    <span class="colon">
                        :
                    </span>


                    <input
                        type="email"
                        id="email"
                        name="email"
                        class="form-input"
                        value="{{ old('email', Auth::user()->email) }}"
                        required
                        autocomplete="username"
                    >


                    @error('email')

                        <p class="input-error">
                            {{ $message }}
                        </p>

                    @enderror

                </div>

                @if (Auth::user()->role === 'student')
                    <div class="form-row">
                        <label for="school_class_id">Class</label>
                        <span class="colon">:</span>
                        <select id="school_class_id" name="school_class_id" class="form-input" required>
                            <option value="">Select class</option>
                            @foreach ($classes as $schoolClass)
                                <option value="{{ $schoolClass->id }}"
                                    @selected((string) old('school_class_id', Auth::user()->school_class_id) === (string) $schoolClass->id)>
                                    Form {{ $schoolClass->form_level }} — {{ $schoolClass->code }}
                                </option>
                            @endforeach
                        </select>
                        @error('school_class_id')
                            <p class="input-error">{{ $message }}</p>
                        @enderror
                    </div>
                @endif

            </div>


            <!-- SAVE -->

            <div class="save-area">

                <button
                    type="submit"
                    class="save-button"
                >
                    Save
                </button>

            </div>

        </form>

    </div>

</div>


<script>

    /* =====================================
       PROFILE IMAGE PREVIEW
    ===================================== */

    const profileImageInput =
        document.getElementById('profile_image');

    const profilePreview =
        document.getElementById('profilePreview');

    const avatarFallback =
        document.getElementById('avatarFallback');


    profileImageInput.addEventListener('change', function(event) {

        const file = event.target.files[0];


        if (file) {

            const reader = new FileReader();


            reader.onload = function(e) {

                profilePreview.src = e.target.result;

                profilePreview.style.display = 'block';

                avatarFallback.style.display = 'none';

            };


            reader.readAsDataURL(file);

        }

    });

</script>

</body>
</html>