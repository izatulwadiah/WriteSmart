
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>View Writings - WriteSmart</title>

<style>
*{box-sizing:border-box;font-family:Arial,sans-serif}
body{margin:0;color:#21182a}
.layout{display:flex;min-height:100vh}
.sidebar{width:205px;flex-shrink:0;display:flex;flex-direction:column;padding:10px 0;color:white;background:linear-gradient(180deg,#615df5 0%,#a758f4 65%,#c063f6 100%);border-radius:0 12px 12px 0}
.logo{text-align:center}
.logo img{width:100px;height:100px;object-fit:contain}
.nav{display:flex;align-items:center;gap:12px;padding:14px 20px;color:white;text-decoration:none;background:none;border:0;width:100%;text-align:left;font-size:14px;cursor:pointer}
.nav:hover{background:rgba(255,255,255,.13)}
.nav-parent{justify-content:space-between;background:white;color:#7034c5;font-weight:bold;border-radius:0 24px 24px 0}
.nav-parent:hover{background:white}
.submenu{background:rgba(235,204,255,.68);padding:9px 0 14px;border-radius:0 0 18px 0}
.submenu[hidden]{display:none}
.subitem{display:block;padding:11px 20px 11px 48px;font-size:13px;color:#7654ad;text-decoration:none}
.subitem.active{color:#6532b5;font-weight:bold;text-decoration:underline}
.logout{margin-top:auto}
.main{flex:1;min-width:0;min-height:100vh;background:#f1e1ff url('{{ asset('images/writing-bg.png') }}') center/cover no-repeat}
.topbar{display:flex;align-items:center;justify-content:space-between;padding:28px 35px 16px}
.topbar h1{margin:0;font-size:20px}
.content{max-width:1100px;margin:12px auto;padding:0 35px 50px}
.content h2{font-size:18px;margin:0 0 14px}
.table-wrap{background:white;border-radius:7px;overflow-x:auto;box-shadow:0 2px 3px #0002}
.writing-table{width:100%;border-collapse:collapse;font-size:13px;text-align:center}
.writing-table th{background:#7018d6;color:white;padding:15px 12px;border-right:1px solid #ffffff44}
.writing-table td{padding:15px 12px;border:1px solid #e4dfea;vertical-align:middle}
.writing-table tr:nth-child(even){background:#faf6ff}
.title-cell{text-align:left;min-width:180px}
.title-link{color:#29202d;text-decoration:none;background:none;border:0;cursor:pointer;text-align:left;font-size:inherit}
.title-link:hover{color:#7023ce;text-decoration:underline}
.delete-btn{border:0;background:transparent;color:#f01725;font-size:21px;cursor:pointer}
.view-link{display:inline-block;padding:6px 10px;border:0;border-radius:7px;background:#efe1ff;color:#6821b8;text-decoration:none;font-size:12px;font-weight:bold;cursor:pointer}
.view-link:hover{background:#dfc1ff}
.actions{white-space:nowrap}
.empty{text-align:center;padding:30px 15px!important;color:#685a70}
.empty a{color:#6726b9}
.pagination{margin:22px auto;display:flex;justify-content:center;align-items:center;gap:5px;flex-wrap:wrap}
.pagination a,.pagination span{padding:7px 11px;border:1px solid #8933d5;border-radius:4px;color:#7023bb;background:#f6edff;text-decoration:none;font-size:12px}
.pagination .current{background:#7322cf;color:white}
.pagination .disabled{opacity:.5}
.notice{background:#e5f8eb;color:#11632c;padding:12px 16px;border-radius:8px;margin-bottom:15px;font-size:13px}

.overlay[hidden]{display:none!important}
.overlay{position:fixed;inset:0;background:rgba(18,12,27,.55);z-index:100;display:flex;justify-content:center;align-items:center;padding:20px}
.modal{width:380px;max-width:100%;background:#fff;border-radius:13px;border-bottom:7px solid #ff111e;box-shadow:0 12px 35px #0003;padding:24px;text-align:center}
.trash-icon{font-size:42px;color:#f00;line-height:1}
.modal h3{font-size:17px;margin:14px 0}
.modal p{font-size:13px;line-height:1.5;margin:0 0 22px}
.modal-actions{display:flex;justify-content:center;gap:10px}
.modal-btn{min-width:105px;border:0;border-radius:9px;padding:11px 17px;font-size:13px;font-weight:bold;cursor:pointer}
.cancel{background:#ffca21}
.confirm{background:#fa0e19;color:#fff}

/* Writing details popup */
.details-modal{position:relative;width:510px;max-width:100%;max-height:90vh;overflow-y:auto;background:#fffafa;border-radius:13px;padding:28px 26px 30px;box-shadow:0 12px 35px #0003;color:#151015}
.details-close{position:absolute;right:13px;top:13px;background:#7018d6;color:white;border:0;border-radius:4px;width:30px;height:30px;font-size:18px;cursor:pointer}
.details-heading{text-align:center;font-size:16px;text-decoration:underline;font-weight:bold;margin:6px 36px 13px}
.details-meta{text-align:center;font-size:12px;line-height:1.5;margin-bottom:22px}
.details-meta strong{font-weight:700}
.details-meta-line{display:flex;justify-content:center;gap:20px;flex-wrap:wrap}
.details-writing-label{font-size:13px;font-weight:bold;margin:0 0 9px}
.details-writing-content{border:1px solid #555;background:white;padding:12px;min-height:115px;max-height:270px;overflow-y:auto;white-space:pre-wrap;overflow-wrap:anywhere;font-size:12px;line-height:1.5}
.details-status-row{display:flex;align-items:center;flex-wrap:wrap;gap:8px;margin-top:12px;font-size:12px;font-weight:bold}
.status-badge{display:inline-block;padding:5px 12px;border-radius:20px;font-size:11px;color:#1b1b1b;background:#ffcc33}
.status-badge.reviewed{background:#71d65d}
.status-badge.pending{background:#ffcc33}
body.modal-open{overflow:hidden}

.details-tabs{display:flex;gap:8px;margin:0 0 18px;border-bottom:1px solid #e8d9f2;padding-bottom:9px}
.details-tab{flex:1;border:0;border-radius:8px;padding:10px 7px;background:#f0e7f8;color:#6735a2;font-weight:bold;cursor:pointer}
.details-tab.active{background:#7018d6;color:white}
.details-panel[hidden]{display:none!important}
.feedback-empty{padding:25px 12px;text-align:center;background:#faf5ff;border-radius:10px;font-size:13px;color:#65516d}
.feedback-review{border:1px solid #e8d9f2;border-radius:10px;padding:14px;margin:12px 0;background:#fff}
.feedback-review h4{margin:0 0 12px;color:#562588}
.feedback-criterion{border-top:1px solid #eee2f5;padding:12px 0}
.feedback-criterion:first-of-type{border-top:0}
.feedback-criterion strong{font-size:13px;color:#4b2a67}
.feedback-criterion p{font-size:12px;line-height:1.6;margin:6px 0;white-space:pre-wrap;overflow-wrap:anywhere}
.feedback-score{float:right;background:#eee1ff;color:#6123ad;border-radius:15px;padding:4px 9px;font-weight:bold;font-size:12px}
.teacher-guidance{background:#f2ebff;padding:12px;border-radius:8px;font-size:12px;white-space:pre-wrap}

/* Writing Question */
.details-question-label{
    font-size:13px;
    font-weight:bold;
    margin:0 0 9px;
    color:#562588;
}
.details-question-content{
    border:1px solid #e5d7ed;
    border-radius:12px;
    background:#f8f2ff;
    padding:15px 18px;
    margin-bottom:20px;
    font-size:13px;
    line-height:1.7;
    white-space:pre-wrap;
    overflow-wrap:anywhere;
}

/* Refined received feedback popup */
.details-modal{width:min(760px,100%);padding:30px;background:#fffafd;border:1px solid #eadcf5;border-radius:22px;box-shadow:0 24px 80px rgba(35,15,63,.3)}
.details-close{width:36px;height:36px;border-radius:11px;background:#f1e5ff;color:#7020cb;font-weight:bold;transition:.2s}
.details-close:hover{background:#7428d7;color:white}
.details-heading{text-decoration:none;font-size:21px;color:#3d1e5f;margin:3px 40px 12px}
.details-meta{background:#f8f1ff;border:1px solid #eee1fa;border-radius:13px;padding:13px;margin-bottom:18px;color:#58426b}
.details-meta-line{margin-top:5px}
.details-tabs{border:0;background:#f3e9fb;padding:5px;border-radius:13px;gap:5px;margin-bottom:20px}
.details-tab{border-radius:10px;background:transparent;color:#6c5381;padding:12px;font-size:13px;transition:.2s}
.details-tab.active{background:white;color:#7020cb;box-shadow:0 2px 10px #5a247b20}
.details-writing-content{border:1px solid #e5d7ed;border-radius:12px;background:white;padding:18px;font-size:13px;line-height:1.75}
.feedback-review{background:white;border:1px solid #e9ddf4;border-radius:17px;padding:20px;margin:14px 0;box-shadow:0 6px 24px rgba(85,41,125,.06)}
.feedback-review h4{font-size:16px;color:#43235f;margin:0}
.feedback-review-header{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:16px;flex-wrap:wrap}
.feedback-complete{background:#e3f7eb;color:#22774d;border-radius:30px;padding:6px 11px;font-size:11px;font-weight:bold}
.feedback-summary{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin-bottom:18px}
.feedback-summary-item{background:#f8f2ff;border:1px solid #eadcf7;border-radius:13px;padding:14px 8px;text-align:center}
.feedback-summary-item:nth-child(2){background:#fff2fc;border-color:#f4d7ed}
.feedback-summary-item:nth-child(3){background:#eff6ff;border-color:#dceafd}
.feedback-summary-number{font-size:24px;font-weight:800;color:#7426c8;line-height:1.2}
.feedback-summary-item:nth-child(2) .feedback-summary-number{color:#bc3d9d}
.feedback-summary-item:nth-child(3) .feedback-summary-number{color:#2778c9}
.feedback-summary-label{font-size:11px;color:#695879;margin-top:5px;line-height:1.35}
.feedback-section{border:1px solid #eee4f6;border-radius:13px;padding:15px;margin-top:12px;background:#fdfbff}
.feedback-section-heading{display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:12px}
.feedback-section-heading strong{font-size:14px;color:#4b286e}
.feedback-score-pill{background:#eadcff;color:#7022c5;border-radius:20px;padding:6px 11px;font-size:12px;font-weight:bold;white-space:nowrap}
.feedback-field{background:white;border:1px solid #efe6f5;border-radius:10px;padding:11px 13px;margin-top:9px}
.feedback-field-label{display:block;font-size:11px;letter-spacing:.03em;text-transform:uppercase;font-weight:bold;color:#8754b1;margin-bottom:5px}
.feedback-field.suggestion .feedback-field-label{color:#237a7b}
.feedback-field p{font-size:13px;line-height:1.65;color:#473b50;margin:0;white-space:pre-wrap;overflow-wrap:anywhere}
.feedback-teacher{background:#f1ecff;border-left:3px solid #8054df;border-radius:9px;padding:12px 14px;margin-top:14px;font-size:12px;color:#4b3673;white-space:pre-wrap;line-height:1.6}
.feedback-empty{padding:36px 20px;background:#f8f3ff;border:1px dashed #d6bde9;border-radius:14px;line-height:1.7}

@media(max-width:700px){
    .sidebar{width:165px}
    .content{padding:0 15px 30px}
    .topbar{padding:20px 15px}
    .writing-table{font-size:12px}
}
@media(max-width:540px){
    .layout{display:block}
    .sidebar{width:100%;min-height:0;border-radius:0}
    .logout{margin-top:5px}
    .details-modal{padding:22px 14px}
    .details-meta-line{gap:6px 15px}
    .feedback-review{padding:13px}
    .feedback-summary{gap:6px}
    .feedback-summary-item{padding:12px 4px}
    .feedback-summary-number{font-size:20px}
    .feedback-summary-label{font-size:10px}
}

.user-profile{
    display:flex;
    align-items:center;
    gap:8px;
    font-size:14px;
    font-weight:600;
    color:#171323;
    text-decoration:none;
    cursor:pointer;
}
.user-profile:hover{color:#7522dc}
.user-icon{
    color:#7522dc;
    width:22px;
    height:22px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
}
.user-icon svg{width:21px;height:21px;display:block}
</style>
</head>

<body>
<div class="layout">

<aside class="sidebar">
    <div class="logo">
        <img src="{{ asset('images/logo.png') }}" alt="WriteSmart">
    </div>

    <a href="{{ route('dashboard') }}" class="nav">▦ &nbsp; Dashboard</a>

    <button class="nav nav-parent" type="button"
        onclick="toggleWritingMenu()" id="writingToggle" aria-expanded="true">
        <span>✎ &nbsp; My Writings</span>
        <span id="writingArrow">⌄</span>
    </button>

    <div class="submenu" id="writingMenu">
        <a class="subitem" href="{{ route('writing.create') }}">Submit Writing</a>
        <a class="subitem active" href="{{ route('writing.index') }}">View Writings</a>
    </div>

    <a href="{{ route('feedback.index') }}" class="nav">▤ &nbsp; Feedback</a>
    <a href="{{ url('/analytics') }}" class="nav">▥ &nbsp; Analytics</a>

    <form class="logout" method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="nav">↪ &nbsp; Log out</button>
    </form>
</aside>

<main class="main">

<header class="topbar">
    <h1>View Writings</h1>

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

    <h2>List of Writings</h2>

    @if(session('success'))
        <div class="notice">{{ session('success') }}</div>
    @endif

    <div class="table-wrap">
        <table class="writing-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Category</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
            @forelse($writings as $writing)

                @php
                    $receivedFeedback = $writing->peerFeedbackAssignments
                        ->filter(fn ($assignment) => $assignment->feedback !== null)
                        ->map(fn ($assignment) => [
                            'idea_score' => $assignment->feedback->idea_score,
                            'idea_comment' => $assignment->feedback->idea_comment,
                            'idea_suggestion' => $assignment->feedback->idea_suggestion,
                            'clarity_score' => $assignment->feedback->clarity_score,
                            'clarity_comment' => $assignment->feedback->clarity_comment,
                            'clarity_suggestion' => $assignment->feedback->clarity_suggestion,
                            'organisation_score' => $assignment->feedback->organisation_score,
                            'organisation_comment' => $assignment->feedback->organisation_comment,
                            'organisation_suggestion' => $assignment->feedback->organisation_suggestion,
                            'teacher_rating' => $assignment->feedback->teacher_rating,
                            'teacher_guidance' => $assignment->feedback->teacher_guidance,
                        ])->values()->all();

                    $writingText = $writing->final_content ?: $writing->original_content;
                    $writingQuestion = $writing->question ?: 'No writing question provided.';
                @endphp

                <tr>
                    <td>
                        {{ $loop->iteration + ($writings->currentPage()-1)*$writings->perPage() }}
                    </td>

                    <td class="title-cell">
                        <button class="title-link" type="button"
                            onclick="openWritingDetails(
                                @js($writing->title),
                                @js($writing->type),
                                @js($writing->category),
                                @js($writingQuestion),
                                @js($writingText),
                                @js($receivedFeedback)
                            )">
                            {{ $writing->title }}
                        </button>
                    </td>

                    <td>{{ $writing->type }}</td>
                    <td>{{ $writing->category }}</td>

                    <td class="actions">
                        <button class="view-link" type="button"
                            onclick="openWritingDetails(
                                @js($writing->title),
                                @js($writing->type),
                                @js($writing->category),
                                @js($writingQuestion),
                                @js($writingText),
                                @js($receivedFeedback)
                            )">
                            View
                        </button>

                        <button class="delete-btn" type="button"
                            aria-label="Delete {{ $writing->title }}"
                            onclick="openDeleteModal(
                                @js(route('writing.destroy', $writing)),
                                @js($writing->title)
                            )">
                            🗑
                        </button>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="5" class="empty">
                        You haven't submitted any writing yet.
                        <a href="{{ route('writing.create') }}">Submit your first writing</a>.
                    </td>
                </tr>

            @endforelse
            </tbody>
        </table>
    </div>

    @if($writings->hasPages())
        <div class="pagination">

            @if($writings->onFirstPage())
                <span class="disabled">Previous</span>
            @else
                <a href="{{ $writings->previousPageUrl() }}">Previous</a>
            @endif

            @foreach($writings->getUrlRange(1,$writings->lastPage()) as $page=>$url)
                @if($page==$writings->currentPage())
                    <span class="current">{{ $page }}</span>
                @else
                    <a href="{{ $url }}">{{ $page }}</a>
                @endif
            @endforeach

            @if($writings->hasMorePages())
                <a href="{{ $writings->nextPageUrl() }}">Next</a>
            @else
                <span class="disabled">Next</span>
            @endif

        </div>
    @endif

</section>
</main>
</div>

<!-- Writing Details Modal -->
<div class="overlay" id="detailsOverlay" hidden role="dialog"
    aria-modal="true" aria-labelledby="detailsHeading">

    <div class="details-modal">

        <button type="button" class="details-close"
            onclick="closeWritingDetails()" aria-label="Close writing details">
            X
        </button>

        <h3 class="details-heading" id="detailsHeading">Writing details</h3>

        <div class="details-meta">
            <div><strong>Title:</strong></div>
            <div id="detailsTitle"></div>

            <div class="details-meta-line">
                <span>
                    <strong>Type:</strong>
                    <span id="detailsType"></span>
                </span>

                <span>
                    <strong>Category:</strong>
                    <span id="detailsCategory"></span>
                </span>
            </div>
        </div>

        <div class="details-tabs" role="tablist"
            aria-label="Writing details sections">

            <button type="button" class="details-tab active"
                id="writingTab" onclick="switchDetailsTab('writing')">
                My Writing
            </button>

            <button type="button" class="details-tab"
                id="feedbackTab" onclick="switchDetailsTab('feedback')">
                Peer Feedback
            </button>
        </div>

        <!-- My Writing Tab -->
        <section class="details-panel" id="writingPanel">

            <div class="details-question-label">
                Writing Question / Task:
            </div>

            <div class="details-question-content" id="detailsQuestion"></div>

            <div class="details-writing-label">Your Writing:</div>

            <div class="details-writing-content" id="detailsContent"></div>

            <div class="details-status-row">
                <span>Peer feedback status:</span>
                <span class="status-badge pending" id="detailsStatus">
                    Pending Review
                </span>
            </div>

        </section>

        <!-- Peer Feedback Tab -->
        <section class="details-panel" id="feedbackPanel" hidden>

            <div class="details-question-label">
                Writing Question / Task:
            </div>

            <div class="details-question-content" id="feedbackQuestion"></div>

            <div id="feedbackContent"></div>

        </section>

    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="overlay" id="deleteOverlay" hidden
    role="dialog" aria-modal="true" aria-labelledby="deleteTitle">

    <div class="modal">

        <div class="trash-icon">🗑</div>

        <h3 id="deleteTitle">DELETE THIS ITEM?</h3>

        <p>
            Are you sure you want to delete
            <strong id="deleteWritingTitle"></strong>?
            This action cannot be undone.
        </p>

        <div class="modal-actions">

            <button class="modal-btn cancel" type="button"
                onclick="closeDeleteModal()">
                Cancel
            </button>

            <form method="POST" id="deleteForm">
                @csrf
                @method('DELETE')

                <button class="modal-btn confirm" type="submit">
                    Delete
                </button>
            </form>

        </div>
    </div>
</div>

<script>
function toggleWritingMenu(){
    const menu = document.getElementById('writingMenu');

    menu.hidden = !menu.hidden;

    document.getElementById('writingArrow').textContent =
        menu.hidden ? '›' : '⌄';

    document.getElementById('writingToggle')
        .setAttribute('aria-expanded', String(!menu.hidden));
}

function updateScrollLock(){
    document.body.classList.toggle(
        'modal-open',
        !document.getElementById('detailsOverlay').hidden ||
        !document.getElementById('deleteOverlay').hidden
    );
}

function switchDetailsTab(tab){

    const writing = tab === 'writing';

    document.getElementById('writingPanel').hidden = !writing;
    document.getElementById('feedbackPanel').hidden = writing;

    document.getElementById('writingTab')
        .classList.toggle('active', writing);

    document.getElementById('feedbackTab')
        .classList.toggle('active', !writing);
}

function appendText(parent, tag, value, className){

    const element = document.createElement(tag);

    if(className){
        element.className = className;
    }

    element.textContent = value ?? '-';

    parent.appendChild(element);

    return element;
}

function renderFeedback(feedbacks){

    const root = document.getElementById('feedbackContent');

    root.replaceChildren();

    if(!feedbacks.length){

        appendText(
            root,
            'div',
            'No peer feedback received yet. Once your reviewer submits their feedback, the scores, comments and suggestions will appear here.',
            'feedback-empty'
        );

        return;
    }

    const criteria = [
        ['Idea Development','idea'],
        ['Writing Clarity','clarity'],
        ['Paragraph Organisation','organisation']
    ];

    feedbacks.forEach((feedback,index)=>{

        const card = document.createElement('article');

        card.className = 'feedback-review';

        const header = document.createElement('div');

        header.className = 'feedback-review-header';

        appendText(
            header,
            'h4',
            feedbacks.length > 1
                ? 'Peer Review ' + (index + 1)
                : 'Your Peer Feedback'
        );

        appendText(
            header,
            'span',
            '✓ Feedback Received',
            'feedback-complete'
        );

        card.appendChild(header);

        const summary = document.createElement('div');

        summary.className = 'feedback-summary';

        criteria.forEach(([title,key])=>{

            const item = document.createElement('div');

            item.className = 'feedback-summary-item';

            appendText(
                item,
                'div',
                (feedback[key+'_score'] ?? '—') + '/10',
                'feedback-summary-number'
            );

            appendText(
                item,
                'div',
                title,
                'feedback-summary-label'
            );

            summary.appendChild(item);
        });

        card.appendChild(summary);

        criteria.forEach(([title,key])=>{

            const section = document.createElement('section');

            section.className = 'feedback-section';

            const heading = document.createElement('div');

            heading.className = 'feedback-section-heading';

            appendText(heading,'strong',title);

            appendText(
                heading,
                'span',
                (feedback[key+'_score'] ?? '—') + '/10',
                'feedback-score-pill'
            );

            section.appendChild(heading);

            [
                ['Comment',feedback[key+'_comment'],'comment'],
                ['Suggestion for Improvement',feedback[key+'_suggestion'],'suggestion']
            ].forEach(([label,value,kind])=>{

                const field = document.createElement('div');

                field.className = 'feedback-field ' + kind;

                appendText(
                    field,
                    'span',
                    label,
                    'feedback-field-label'
                );

                appendText(
                    field,
                    'p',
                    value || 'No details provided.'
                );

                section.appendChild(field);
            });

            card.appendChild(section);
        });

        if(feedback.teacher_rating !== null &&
           feedback.teacher_rating !== undefined){

            appendText(
                card,
                'div',
                'Teacher feedback quality rating: ' +
                feedback.teacher_rating + '/5',
                'feedback-teacher'
            );
        }

        if(feedback.teacher_guidance){

            appendText(
                card,
                'div',
                'Teacher guidance: ' + feedback.teacher_guidance,
                'feedback-teacher'
            );
        }

        root.appendChild(card);
    });
}

function openWritingDetails(title,type,category,question,content,feedbacks){

    // Writing information
    document.getElementById('detailsTitle').textContent = title || '-';

    document.getElementById('detailsType').textContent = type || '-';

    document.getElementById('detailsCategory').textContent = category || '-';

    // Writing Question in both tabs
    const questionText = question || 'No writing question provided.';

    document.getElementById('detailsQuestion').textContent = questionText;

    document.getElementById('feedbackQuestion').textContent = questionText;

    // Student writing content
    document.getElementById('detailsContent').textContent = content || '-';

    // Feedback status
    const received = Array.isArray(feedbacks) && feedbacks.length > 0;

    const badge = document.getElementById('detailsStatus');

    badge.textContent = received
        ? 'Feedback Received'
        : 'Pending Review';

    badge.className = 'status-badge ' + (received ? 'reviewed' : 'pending');

    // Display peer feedback
    renderFeedback(received ? feedbacks : []);

    // Open modal with My Writing tab first
    switchDetailsTab('writing');

    document.getElementById('detailsOverlay').hidden = false;

    updateScrollLock();

    document.querySelector('.details-close').focus();
}

function closeWritingDetails(){

    document.getElementById('detailsOverlay').hidden = true;

    updateScrollLock();
}

function openDeleteModal(url,title){

    document.getElementById('deleteForm').action = url;

    document.getElementById('deleteWritingTitle').textContent = title;

    document.getElementById('deleteOverlay').hidden = false;

    updateScrollLock();
}

function closeDeleteModal(){

    document.getElementById('deleteOverlay').hidden = true;

    updateScrollLock();
}

document.getElementById('detailsOverlay').addEventListener('click',function(e){

    if(e.target === this){
        closeWritingDetails();
    }
});

document.getElementById('deleteOverlay').addEventListener('click',function(e){

    if(e.target === this){
        closeDeleteModal();
    }
});

document.addEventListener('keydown',function(e){

    if(e.key === 'Escape'){
        closeWritingDetails();
        closeDeleteModal();
    }
});
</script>

</body>
</html>
