
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AI Writing Assistant - WriteSmart</title>
    <style>
        * { box-sizing: border-box; font-family: Arial, sans-serif; }
        body { margin: 0; color: #21182a; background: #f5f5f5; }
        .page { display: flex; min-height: 100vh; }
        .sidebar { width: 205px; flex-shrink: 0; min-height: 100vh; display: flex; flex-direction: column; padding: 10px 0; color: white; background: linear-gradient(180deg,#615df5 0%,#a758f4 65%,#c063f6 100%); border-radius: 0 12px 12px 0; }
        .logo-area { display: flex; justify-content: center; margin: 0 0 10px; }
        .logo-area img { width: 100px; height: 100px; object-fit: contain; }
        .nav-item { width: 100%; display: flex; align-items: center; gap: 12px; padding: 14px 20px; background: transparent; border: 0; text-decoration: none; text-align: left; color: white; font-size: 14px; cursor: pointer; }
        .nav-item:hover { background: rgba(255,255,255,.12); }
        .nav-parent { justify-content: space-between; background: white; color: #7034c5; font-weight: bold; border-radius: 0 24px 24px 0; }
        .nav-parent:hover { background: white; }
        .nav-left { display: flex; align-items: center; gap: 10px; }
        .sub-menu { background: rgba(235,204,255,.68); padding: 9px 0 14px; border-radius: 0 0 18px 0; }
        .sub-menu[hidden] { display: none; }
        .sub-item { display: block; padding: 11px 20px 11px 48px; font-size: 13px; text-decoration: none; color: #7654ad; }
        .sub-item.active { color: #6532b5; font-weight: bold; text-decoration: underline; }
        .logout-form { margin-top: auto; }
        .main-content { flex: 1; min-width: 0; min-height: 100vh; background: #f1e1ff url('{{ asset('images/writing-bg.png') }}') center / cover no-repeat; }
        .topbar { display: flex; justify-content: space-between; align-items: center; padding: 28px 35px 16px; }
        .page-title { font-size: 20px; font-weight: bold; margin: 0; }
        .user-area { color: #21182a; font-size: 15px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 10px; }
        .user-icon { display: flex; align-items: center; justify-content: center; color: #7621dc; }
        .content { max-width: 1250px; margin: 8px auto; padding: 0 35px 50px; }

        /* Writing Question */
        .question-box {
            background: rgba(255,255,255,.97);
            border: 1px solid #dfd0e9;
            border-left: 4px solid #7621dc;
            border-radius: 12px;
            padding: 20px 24px;
            margin-bottom: 22px;
            box-shadow: 0 3px 8px rgba(0,0,0,.06);
        }
        .question-header {
            display: flex;
            align-items: center;
            gap: 12px;
            padding-bottom: 14px;
            margin-bottom: 14px;
            border-bottom: 1px solid #e9d9fa;
        }
        .question-icon {
            width: 40px;
            height: 40px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f1e5ff;
            color: #7621dc;
            border-radius: 10px;
            font-size: 22px;
        }
        .question-label {
            font-size: 15px;
            font-weight: bold;
            color: #7621dc;
            margin: 0 0 4px;
        }
        .question-subtitle {
            font-size: 12px;
            color: #80728e;
            margin: 0;
        }
        .question-text {
            font-size: 14px;
            color: #302439;
            line-height: 1.8;
            white-space: pre-wrap;
            overflow-wrap: anywhere;
            margin: 0;
        }

        .results-grid { display: grid; grid-template-columns: minmax(0,1fr) minmax(0,1fr); gap: 22px; }
        .column { min-width: 0; }
        .section-title { margin: 0 0 8px; font-size: 17px; font-weight: 700; }
        .essay-box, .feedback-box { background: rgba(255,255,255,.97); border-radius: 7px; border: 1px solid #dfd0e9; box-shadow: 0 2px 2px rgba(0,0,0,.12); padding: 16px; }
        .essay-box { min-height: 180px; max-height: 270px; overflow-y: auto; white-space: pre-wrap; overflow-wrap: anywhere; font-size: 14px; line-height: 1.65; }
        .essay-section + .essay-section { margin-top: 22px; }
        .correction-heading { display: flex; align-items: center; justify-content: space-between; gap: 10px; }
        .feedback-box { min-height: 405px; max-height: 590px; overflow-y: auto; }
        .feedback-summary { font-size: 13px; font-weight: bold; color: #d21f35; margin: 0 0 12px; }
        .feedback-category { margin: 17px 0 8px; font-size: 14px; color: #6e26ba; font-weight: bold; border-bottom: 1px solid #e9d9fa; padding-bottom: 6px; }
        .feedback-category:first-of-type { margin-top: 0; }
        .feedback-item { padding: 11px 12px; border-radius: 7px; background: #e9b9fc; margin-bottom: 9px; font-size: 13px; line-height: 1.5; overflow-wrap: anywhere; }
        .original { color: #d21f35; font-weight: bold; }
        .suggestion { color: #14783b; font-weight: bold; }
        .feedback-explanation { color: #4c3e57; font-size: 12px; margin-top: 6px; }
        .arrow { color: #17763d; font-weight: bold; margin: 0 8px; }
        .muted { color: #706478; font-size: 13px; }
        .actions { display: flex; flex-wrap: wrap; justify-content: flex-end; gap: 11px; margin-top: 22px; }
        .btn { padding: 12px 20px; min-width: 115px; border: none; border-radius: 10px; font-weight: bold; font-size: 14px; cursor: pointer; box-shadow: 0 3px 2px rgba(0,0,0,.12); }
        .btn-back { background: #ffcb24; color: #151515; }
        .btn-submit { background: #0784f5; color: white; }
        .btn-edit { background: #f3e8ff; color: #6421a5; border: 1px solid #a56add; }
        .btn-apply { background: #7621dc; color: white; }
        .btn:disabled { opacity: .6; cursor: not-allowed; }
        .editor-panel { display: none; margin-top: 20px; }
        .editor-panel.visible { display: block; }
        .editor-panel textarea { width: 100%; min-height: 180px; resize: vertical; padding: 15px; border: 1px solid #b995d8; border-radius: 8px; background: white; line-height: 1.6; font-size: 14px; }
        .editor-note { font-size: 12px; color: #5f526b; margin: 6px 0 0; }
        .alert { padding: 12px 15px; margin-bottom: 18px; border-radius: 8px; background: #fff0f0; color: #a82424; font-size: 13px; }

        @media (max-width: 900px) {
            .sidebar { width: 175px; }
            .content { padding: 0 20px 40px; }
            .topbar { padding: 22px 20px; }
            .results-grid { gap: 15px; }
        }
        @media (max-width: 700px) {
            .results-grid { grid-template-columns: 1fr; }
            .feedback-box { min-height: 150px; }
        }
        @media (max-width: 560px) {
            .page { display: block; }
            .sidebar { width: 100%; min-height: auto; border-radius: 0; }
            .logout-form { margin-top: 8px; }
            .topbar { gap: 10px; }
        }

        /* Congratulations popup */
        .success-overlay[hidden] { display: none !important; }
        .success-overlay { position: fixed; inset: 0; z-index: 9999; background: rgba(28,17,43,.48); display: flex; align-items: center; justify-content: center; padding: 20px; }
        .success-modal { width: 370px; max-width: 100%; background: white; border-radius: 14px; border-bottom: 7px solid #7621dc; padding: 26px 22px 20px; text-align: center; box-shadow: 0 12px 35px rgba(0,0,0,.2); }
        .success-icon { display: flex; align-items: center; justify-content: center; width: 53px; height: 53px; border: 2px solid #16a34a; border-radius: 50%; margin: 0 auto 17px; font-size: 30px; color: #16a34a; }
        .success-modal h2 { font-size: 16px; margin: 0 0 9px; }
        .success-modal p { font-size: 12px; line-height: 1.6; margin: 0 0 20px; }
        .success-actions { display: flex; justify-content: center; gap: 9px; }
        .success-actions a { display: inline-block; padding: 10px 17px; border-radius: 8px; font-size: 13px; font-weight: bold; text-decoration: none; box-shadow: 0 2px 3px rgba(0,0,0,.15); }
        .success-view { background: #ffcb24; color: #171323; }
        .success-done { background: #0784f5; color: white; }
    </style>
</head>
<body>
@php
    $original = $draft['original_content'] ?? '';
    $corrected = $analysis['corrected_writing'] ?? $original;
    $question = $draft['question'] ?? 'No writing question provided.';
    $grammar = $analysis['grammar_corrections'] ?? [];
    $vocabulary = $analysis['vocabulary_suggestions'] ?? [];
    $sentences = $analysis['sentence_structure_suggestions'] ?? [];
    $grammarCount = $analysis['grammar_count'] ?? count($grammar);
@endphp

<div class="page">
    <aside class="sidebar">
        <div class="logo-area">
            <img src="{{ asset('images/logo.png') }}" alt="WriteSmart Logo">
        </div>

        <a class="nav-item" href="{{ route('dashboard') }}">▦ &nbsp; Dashboard</a>

        <button type="button" class="nav-item nav-parent" id="writingToggle" onclick="toggleWritingMenu()" aria-expanded="true">
            <span class="nav-left">✎ &nbsp; My Writings</span>
            <span id="writingArrow">⌄</span>
        </button>

        <div class="sub-menu" id="writingMenu">
            <a class="sub-item active" href="{{ route('writing.create') }}">Submit Writing</a>
            <a class="sub-item" href="{{ route('writing.index') }}">View Writings</a>
        </div>

        <a class="nav-item" href="#">▤ &nbsp; Feedback</a>
        <a class="nav-item" href="#">▥ &nbsp; Analytics</a>

        <form class="logout-form" method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="nav-item" type="submit">↪ &nbsp; Log out</button>
        </form>
    </aside>

    <main class="main-content">
        <header class="topbar">
            <h1 class="page-title">Submit Writing</h1>
            <a href="{{ route('profile.edit') }}" class="user-area">
                {{ Auth::user()->name }}
                <span class="user-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <circle cx="12" cy="7" r="4"/>
                        <path d="M4 22v-3a8 8 0 0 1 16 0v3"/>
                    </svg>
                </span>
            </a>
        </header>

        <section class="content">
            @if ($errors->any())
                <div class="alert">{{ $errors->first() }}</div>
            @endif

            <!-- Writing Question / Task -->
            <div class="question-box">
                <div class="question-header">
                    <div class="question-icon" aria-hidden="true">&#9998;</div>
                    <div>
                        <p class="question-label">Writing Question / Task</p>
                        <p class="question-subtitle">Read the instructions carefully before writing.</p>
                    </div>
                </div>
                <div class="question-text">{{ trim($question) }}</div>
            </div>

            <div class="results-grid">
                <div class="column">
                    <div class="essay-section">
                        <h2 class="section-title">Writing Content</h2>
                        <div class="essay-box" id="originalEssay">{{ $original }}</div>
                    </div>

                    <div class="essay-section">
                        <h2 class="section-title">Suggested Corrections</h2>
                        <div class="essay-box" id="correctedEssay">{{ $corrected }}</div>
                    </div>
                </div>

                <div class="column">
                    <h2 class="section-title">AI Writing Assistant</h2>

                    <div class="feedback-box">
                        <p class="feedback-summary">{{ $grammarCount }} grammar correction(s)</p>

                        <h3 class="feedback-category">Grammar</h3>
                        @forelse ($grammar as $item)
                            <div class="feedback-item">
                                <span class="original">{{ $item['original'] ?? '' }}</span>
                                <span class="arrow">→</span>
                                <span class="suggestion">{{ $item['correction'] ?? '' }}</span>
                                @if (!empty($item['explanation']))
                                    <div class="feedback-explanation">{{ $item['explanation'] }}</div>
                                @endif
                            </div>
                        @empty
                            <p class="muted">No grammar corrections suggested.</p>
                        @endforelse

                        <h3 class="feedback-category">Vocabulary</h3>
                        @forelse ($vocabulary as $item)
                            <div class="feedback-item">
                                <span class="original">{{ $item['original'] ?? '' }}</span>
                                <span class="arrow">→</span>
                                <span class="suggestion">{{ $item['suggestion'] ?? '' }}</span>
                                @if (!empty($item['explanation']))
                                    <div class="feedback-explanation">{{ $item['explanation'] }}</div>
                                @endif
                            </div>
                        @empty
                            <p class="muted">No vocabulary suggestions.</p>
                        @endforelse

                        <h3 class="feedback-category">Sentence Structure</h3>
                        @forelse ($sentences as $item)
                            <div class="feedback-item">
                                <span class="original">{{ $item['original'] ?? '' }}</span>
                                <span class="arrow">→</span>
                                <span class="suggestion">{{ $item['suggestion'] ?? '' }}</span>
                                @if (!empty($item['explanation']))
                                    <div class="feedback-explanation">{{ $item['explanation'] }}</div>
                                @endif
                            </div>
                        @empty
                            <p class="muted">No sentence structure suggestions.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="editor-panel" id="editorPanel">
                <h2 class="section-title">Final Writing</h2>
                <textarea id="finalEditor" maxlength="10000" aria-label="Edit your final writing">{{ $original }}</textarea>
                <p class="editor-note">
                    You can edit the essay yourself or apply the AI corrections.
                    The final version will be saved when you submit.
                </p>
            </div>

            <form id="submitForm" method="POST" action="{{ route('writing.store') }}">
                @csrf
                <input type="hidden" id="finalContent" name="final_content" value="{{ $original }}">

                <div class="actions">
                    <button type="button" class="btn btn-back" onclick="goBack()">Back</button>
                    <button type="button" class="btn btn-edit" onclick="editMyself()">Edit Myself</button>
                    <button type="button" class="btn btn-apply" onclick="applyCorrections()">Apply Corrections</button>
                    <button type="submit" class="btn btn-submit" id="submitButton">Submit</button>
                </div>
            </form>
        </section>
    </main>
</div>

<div id="successModal" class="success-overlay" hidden role="dialog" aria-modal="true" aria-labelledby="successTitle">
    <div class="success-modal">
        <div class="success-icon">✓</div>
        <h2 id="successTitle">CONGRATULATIONS! 🎉</h2>
        <p>Your essay has been submitted successfully. You can view your submission anytime in your writing list.</p>
        <div class="success-actions">
            <a href="{{ route('writing.index') }}" class="success-view">View Writing</a>
            <a href="{{ route('dashboard') }}" class="success-done">Done</a>
        </div>
    </div>
</div>

<script>
    const originalWriting = @json($original);
    const correctedWriting = @json($corrected);

    const editor = document.getElementById('finalEditor');
    const editorPanel = document.getElementById('editorPanel');
    const finalContent = document.getElementById('finalContent');
    const submitForm = document.getElementById('submitForm');

    function toggleWritingMenu() {
        const menu = document.getElementById('writingMenu');
        menu.hidden = !menu.hidden;

        document.getElementById('writingArrow').textContent = menu.hidden ? '›' : '⌄';

        document.getElementById('writingToggle').setAttribute(
            'aria-expanded',
            String(!menu.hidden)
        );
    }

    function editMyself() {
        editorPanel.classList.add('visible');
        editor.focus();
        editorPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function applyCorrections() {
        editor.value = correctedWriting;
        finalContent.value = correctedWriting;

        editorPanel.classList.add('visible');
        editorPanel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
    }

    function goBack() {
        window.location.href = @json(route('writing.create'));
    }

    submitForm.addEventListener('submit', async function (event) {
        event.preventDefault();

        finalContent.value = editor.value.trim();

        if (finalContent.value.length < 10 || finalContent.value.length > 10000) {
            alert('Final writing must be between 10 and 10000 characters.');
            editorPanel.classList.add('visible');
            editor.focus();
            return;
        }

        const button = document.getElementById('submitButton');

        button.disabled = true;
        button.textContent = 'Submitting...';

        try {
            const response = await fetch(submitForm.action, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': submitForm.querySelector('input[name="_token"]').value
                },
                body: new FormData(submitForm)
            });

            const contentType = response.headers.get('content-type') || '';

            if (!contentType.includes('application/json')) {
                throw new Error('Server returned a page instead of JSON. Please check WritingController::store().');
            }

            const data = await response.json();

            if (!response.ok || data.success !== true) {
                const errors = data.errors ? Object.values(data.errors).flat().join(' ') : '';
                throw new Error(errors || data.message || 'Unable to save writing.');
            }

            document.getElementById('successModal').hidden = false;

        } catch (error) {
            alert(error.message);

            button.disabled = false;
            button.textContent = 'Submit';
        }
    });
</script>
</body>
</html>
