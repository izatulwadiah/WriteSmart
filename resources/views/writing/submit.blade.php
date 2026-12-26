
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Submit Writing - WriteSmart</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f5f5f5;
            color: #17121f;
        }

        .page {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

        .sidebar {
            width: 205px;
            min-height: 100vh;
            flex-shrink: 0;
            background: linear-gradient(
                180deg,
                #615df5 0%,
                #a758f4 65%,
                #c063f6 100%
            );
            color: white;
            display: flex;
            flex-direction: column;
            padding: 8px 0;
            border-radius: 0 12px 12px 0;
        }

        .logo-area {
            display: flex;
            justify-content: center;
            margin: 0 0 4px;
        }

        .logo-area img {
            width: 110px;
            height: 110px;
            object-fit: contain;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 20px;
            background: transparent;
            border: 0;
            color: white;
            text-decoration: none;
            font-size: 14px;
            cursor: pointer;
            text-align: left;
        }

        .nav-item:hover {
            background: rgba(255, 255, 255, 0.13);
        }

        .nav-item svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .nav-parent {
            background: white;
            color: #7034c5;
            font-weight: 700;
            border-radius: 0 24px 24px 0;
            justify-content: space-between;
        }

        .nav-parent:hover {
            background: white;
        }

        .nav-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .sub-menu {
            background: rgba(235, 204, 255, 0.68);
            padding: 10px 0 15px;
            border-radius: 0 0 18px 0;
        }

        .sub-menu[hidden] {
            display: none;
        }

        .sub-item {
            display: block;
            padding: 12px 25px 12px 55px;
            font-size: 13px;
            color: #8c66c7;
            text-decoration: none;
        }

        .sub-item.active {
            color: #6532b5;
            font-weight: 700;
            text-decoration: underline;
        }

        .sub-item:hover {
            color: #54239b;
        }

        .logout-form {
            margin-top: auto;
        }

        /* MAIN BACKGROUND */

        .main-content {
            flex: 1;
            min-width: 0;
            min-height: 100vh;
            background-color: #f1e1ff;
            background-image: url('{{ asset("images/writing-bg.png") }}');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 30px 35px 15px;
        }

        .page-title {
            margin: 0;
            font-size: 20px;
            font-weight: 700;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #171323;
            text-decoration: none;
            cursor: pointer;
        }

        .user-profile:hover {
            color: #7522dc;
        }

        .user-icon {
            color: #7522dc;
            width: 22px;
            height: 22px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .user-icon svg {
            width: 21px;
            height: 21px;
            display: block;
        }

        /* FORM */

        .content {
            max-width: 1000px;
            margin: 10px auto;
            padding: 0 35px 55px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-size: 16px;
            font-weight: 700;
        }

        input,
        select,
        textarea {
            width: 100%;
            background: #fffdfd;
            border: 1px solid #d2c6d9;
            border-radius: 7px;
            padding: 12px 13px;
            font-size: 14px;
            color: #25202a;
            outline: none;
            box-shadow: 0 2px 1px rgba(0,0,0,0.13);
        }

        input:focus,
        select:focus,
        textarea:focus {
            border-color: #8545d8;
            box-shadow: 0 0 0 3px rgba(133,69,216,0.13);
        }

        input {
            height: 44px;
        }

        select {
            height: 44px;
            cursor: pointer;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
        }

        textarea {
            min-height: 260px;
            resize: vertical;
            line-height: 1.6;
        }

        /* WRITING QUESTION */

        .question-textarea {
            min-height: 110px;
        }

        .form-hint {
            font-size: 12px;
            color: #71677c;
            line-height: 1.6;
            margin-top: 7px;
        }

        .character-count {
            text-align: right;
            font-size: 11px;
            color: #71677c;
            margin-top: 7px;
        }

        /* BUTTONS */

        .actions {
            display: flex;
            justify-content: flex-end;
            gap: 12px;
            margin-top: 15px;
        }

        .btn {
            border: none;
            border-radius: 11px;
            min-width: 125px;
            padding: 13px 20px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 3px 2px rgba(0,0,0,0.12);
        }

        .btn-cancel {
            background: #ffcb24;
            color: #111;
        }

        .btn-cancel:hover {
            background: #f1bb12;
        }

        .btn-ai {
            background: #7621dc;
            color: white;
        }

        .btn-ai:hover:not(:disabled) {
            background: #6418c4;
        }

        .btn-ai:disabled {
            background: #9b78cc;
            color: #f1e8ff;
            cursor: not-allowed;
        }

        /* ERROR */

        .error-message {
            display: none;
            padding: 12px 15px;
            margin-bottom: 20px;
            border-radius: 8px;
            background: #fff0f0;
            color: #b42a2a;
            font-size: 13px;
        }

        /* LOADING */

        .loading-overlay {
            position: fixed;
            inset: 0;
            z-index: 1000;
            background: rgba(24, 16, 42, 0.45);
            display: none;
            align-items: center;
            justify-content: center;
        }

        .loading-box {
            background: white;
            border-radius: 16px;
            width: min(350px, 90vw);
            padding: 32px;
            text-align: center;
            box-shadow: 0 12px 40px rgba(0,0,0,0.2);
        }

        .spinner {
            width: 44px;
            height: 44px;
            margin: 0 auto 18px;
            border: 5px solid #eadcfb;
            border-top-color: #7621dc;
            border-radius: 50%;
            animation: spin .8s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        @media (max-width: 850px) {
            .sidebar {
                width: 175px;
            }

            .nav-item {
                padding: 13px 12px;
                font-size: 12px;
            }

            .content {
                padding: 0 22px 40px;
            }

            .topbar {
                padding: 25px 22px;
            }
        }

        @media (max-width: 650px) {
            .page {
                display: block;
            }

            .sidebar {
                width: 100%;
                min-height: auto;
                border-radius: 0;
            }

            .logo-area {
                margin-bottom: 10px;
            }

            .logout-form {
                margin-top: 10px;
            }

            .form-row {
                grid-template-columns: 1fr;
                gap: 0;
            }

            .actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo-area">
            <img
                src="{{ asset('images/logo.png') }}"
                alt="WriteSmart Logo"
            >
        </div>

        <a href="{{ route('dashboard') }}" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <rect x="3" y="3" width="7" height="7"/>
                <rect x="14" y="3" width="7" height="7"/>
                <rect x="3" y="14" width="7" height="7"/>
                <rect x="14" y="14" width="7" height="7"/>
            </svg>
            Dashboard
        </a>

        <button
            type="button"
            class="nav-item nav-parent"
            onclick="toggleWritingMenu()"
            aria-expanded="true"
            id="writingToggle"
        >
            <span class="nav-left">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2"
                     width="17" height="17">
                    <path d="M12 19l7-7-7-7"/>
                    <path d="M5 12h14"/>
                </svg>
                My Writings
            </span>

            <span id="writingArrow">⌄</span>
        </button>

        <div class="sub-menu" id="writingMenu">
            <a href="{{ route('writing.create') }}"
               class="sub-item active">
                Submit Writing
            </a>

            <a href="{{ route('writing.index') }}"
               class="sub-item">
                View Writings
            </a>
        </div>

        <a href="{{ route('feedback.index') }}" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <path d="M4 5h16v12H7l-3 3z"/>
            </svg>
            Feedback
        </a>

        <a href="{{ url('/analytics') }}" class="nav-item">
            <svg viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2">
                <path d="M5 20V10M12 20V4M19 20v-8"/>
            </svg>
            Analytics
        </a>

        <form method="POST"
              action="{{ route('logout') }}"
              class="logout-form">
            @csrf

            <button type="submit" class="nav-item">
                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="M16 17l5-5-5-5"/>
                    <path d="M21 12H9"/>
                </svg>
                Log out
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main-content">

        <header class="topbar">
            <h1 class="page-title">Submit Writing</h1>

            <a href="{{ route('profile.edit') }}" class="user-profile">

                <span>{{ Auth::user()->name ?? 'Student' }}</span>

                <span class="user-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                         stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                    </svg>
                </span>

            </a>
        </header>

        <section class="content">

            <div id="errorMessage"
                 class="error-message"></div>

            <form id="writingForm">

                <!-- TITLE -->
                <div class="form-group">
                    <label for="title">Title</label>

                    <input
                        type="text"
                        id="title"
                        maxlength="255"
                        placeholder="Enter your writing title"
                        required
                    >
                </div>

                <!-- TYPE & CATEGORY -->
                <div class="form-row">

                    <div class="form-group">
                        <label for="type">Type (Form Level)</label>

                        <select id="type" required disabled>
                            <option value="{{ $writingType }}" selected>
                                {{ $writingType }} (Form {{ $formLevel }})
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="category">Category (Writing Format)</label>

                        <select id="category" required disabled>
                            <option value="">Select form level first</option>
                        </select>
                    </div>

                </div>

                <!-- WRITING QUESTION / TASK -->
                <div class="form-group">

                    <label for="question">
                        Writing Question / Task
                    </label>

                    <textarea
                        id="question"
                        class="question-textarea"
                        maxlength="5000"
                        placeholder="Enter the question or writing instructions given by your teacher or from your learning materials..."
                        required
                    ></textarea>

                    <div class="form-hint">
                        Enter the writing question, topic or instructions that you need to answer.
                    </div>

                </div>

                <!-- WRITING CONTENT -->
                <div class="form-group">

                    <label for="writingContent">
                        Writing Content
                    </label>

                    <textarea
                        id="writingContent"
                        maxlength="10000"
                        placeholder="Write your answer here..."
                        required
                    ></textarea>

                    <div class="character-count">
                        <span id="characterCount">0</span>
                        / 10000 characters
                    </div>

                </div>

                <!-- BUTTONS -->
                <div class="actions">

                    <button
                        type="button"
                        class="btn btn-cancel"
                        onclick="cancelWriting()"
                    >
                        Cancel
                    </button>

                    <button
                        type="submit"
                        class="btn btn-ai"
                        id="aiButton"
                        disabled
                    >
                        AI Assistant
                    </button>

                </div>

            </form>
        </section>

    </main>
</div>

<!-- LOADING OVERLAY -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-box">

        <div class="spinner"></div>

        <h3>Analysing your writing...</h3>

        <p style="font-size:13px;color:#777;line-height:1.6">
            WriteSmart AI is checking your grammar,
            vocabulary and sentence structure.
        </p>

    </div>
</div>

<script>
    const writingForm =
        document.getElementById('writingForm');

    const writingContent =
        document.getElementById('writingContent');

    const questionInput =
        document.getElementById('question');

    const aiButton =
        document.getElementById('aiButton');

    const errorBox =
        document.getElementById('errorMessage');

    const loading =
        document.getElementById('loadingOverlay');

    let analysing = false;

    // Writing form level and categories
    const typeSelect = document.getElementById('type');
    const categorySelect = document.getElementById('category');

    const writingCategories = @json($writingCategories);

    function updateCategories() {

        const options = writingCategories[typeSelect.value] || [];

        categorySelect.replaceChildren();

        const placeholder = document.createElement('option');

        placeholder.value = '';

        placeholder.textContent = options.length
            ? 'Select category'
            : 'Select form level first';

        categorySelect.appendChild(placeholder);

        options.forEach(function (name) {

            const option = document.createElement('option');

            option.value = name;
            option.textContent = name;

            categorySelect.appendChild(option);

        });

        categorySelect.disabled = options.length === 0;

        updateButton();
    }

    typeSelect.addEventListener('change', updateCategories);


    // Enable AI button only when all required fields are completed
    function updateButton() {

        const title =
            document.getElementById('title').value.trim();

        const type =
            typeSelect.value;

        const category =
            categorySelect.value;

        const question =
            questionInput.value.trim();

        const content =
            writingContent.value.trim();

        document.getElementById('characterCount')
            .textContent = writingContent.value.length;

        aiButton.disabled =
            analysing ||
            !title ||
            !type ||
            !category ||
            !question ||
            content.length < 10;
    }


    // Listen for changes in all form fields
    [
        'title',
        'type',
        'category',
        'question',
        'writingContent'
    ].forEach(id => {

        document.getElementById(id)
            .addEventListener('input', updateButton);

        document.getElementById(id)
            .addEventListener('change', updateButton);

    });


    // Sidebar menu
    function toggleWritingMenu() {

        const menu =
            document.getElementById('writingMenu');

        const arrow =
            document.getElementById('writingArrow');

        const toggle =
            document.getElementById('writingToggle');

        menu.hidden = !menu.hidden;

        arrow.textContent = menu.hidden ? '›' : '⌄';

        toggle.setAttribute(
            'aria-expanded',
            String(!menu.hidden)
        );
    }


    // Cancel writing
    function cancelWriting() {

        window.location.href = "{{ route('dashboard') }}";

    }


    // Display error message
    function showError(message) {

        errorBox.textContent = message;

        errorBox.style.display = 'block';

        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    }


    // Submit writing for AI analysis
    writingForm.addEventListener('submit', async function (event) {

        event.preventDefault();

        if (analysing) return;

        errorBox.style.display = 'none';

        const payload = {

            title: document.getElementById('title').value.trim(),

            type: typeSelect.value,

            category: categorySelect.value,

            question: questionInput.value.trim(),

            writing_content: writingContent.value.trim()

        };


        // Validate all fields
        if (
            !payload.title ||
            !payload.type ||
            !payload.category ||
            !payload.question ||
            payload.writing_content.length < 10
        ) {

            showError(
                'Please complete all fields before analysing.'
            );

            return;
        }


        analysing = true;

        updateButton();

        aiButton.textContent = 'Analysing...';

        loading.style.display = 'flex';


        try {

            const response = await fetch(
                "{{ route('writing.analyze') }}",
                {

                    method: 'POST',

                    headers: {

                        'Content-Type': 'application/json',

                        'Accept': 'application/json',

                        'X-CSRF-TOKEN':
                            document.querySelector(
                                'meta[name="csrf-token"]'
                            ).content

                    },

                    body: JSON.stringify(payload)

                }
            );


            const data = await response.json();


            if (!response.ok || !data.success) {

                let message =
                    data.message || 'Unable to analyse writing.';

                if (data.errors) {

                    message = Object.values(data.errors)
                        .flat()
                        .join(' ');

                }

                throw new Error(message);

            }


            if (!data.redirect) {

                throw new Error(
                    'AI analysis completed but result URL is missing.'
                );

            }


            window.location.href = data.redirect;


        } catch (error) {

            showError(error.message);

            analysing = false;

            aiButton.textContent = 'AI Assistant';

            loading.style.display = 'none';

            updateButton();

        }

    });


    // Initialize categories
    updateCategories();

</script>

</body>
</html>
