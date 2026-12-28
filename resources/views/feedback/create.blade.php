
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Peer Feedback | WriteSmart</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
<style>
*{box-sizing:border-box}body{margin:0;font-family:Arial,Helvetica,sans-serif;color:#21152c;background:#f1dcff}.layout{display:flex;min-height:100vh}.sidebar{width:205px;flex:0 0 205px;background:linear-gradient(180deg,#645cf8 0%,#9d52f5 58%,#c45cf5 100%);border-radius:0 12px 12px 0;display:flex;flex-direction:column;box-shadow:2px 0 8px #5d2e8b24}.logo{width:110px;height:110px;object-fit:contain;margin:10px auto 3px}.nav{margin-top:8px}.nav-link,.nav-button{display:flex;align-items:center;gap:12px;width:100%;padding:13px 18px;background:none;border:0;color:#fff;text-decoration:none;font-size:14px;text-align:left;cursor:pointer;font-family:inherit}.nav-link:hover,.nav-button:hover{background:#ffffff25}.nav-link.active{background:#fff;color:#7525d8;font-weight:700;border-radius:0 23px 23px 0}.nav-icon{width:18px;text-align:center}.arrow{margin-left:auto}.submenu{background:#e1b4fb80;padding:5px 0}.submenu[hidden]{display:none}.submenu a{display:block;color:#fff;text-decoration:none;font-size:13px;padding:11px 18px 11px 44px}.submenu a:hover{text-decoration:underline}.logout{margin-top:auto;padding-bottom:20px}.logout button{width:100%;background:none;border:0;color:white;padding:13px 18px;text-align:left;cursor:pointer;font-size:14px}.main{flex:1;min-width:0;min-height:100vh;padding:22px 27px 30px;background-color:#f0ddff;background-image:linear-gradient(#f1dcffba,#f1dcffb0),url('{{ asset('images/feedback.bg.png') }}');background-position:center;background-size:cover}.topbar{display:flex;align-items:center;justify-content:space-between;gap:15px;margin-bottom:24px}.topbar h1{font-size:21px;margin:0;font-weight:700}.profile{display:flex;align-items:center;gap:8px;font-size:14px;font-weight:600;color:#171323;text-decoration:none;cursor:pointer}.profile:hover{color:#7522dc}.user-icon{color:#7522dc;width:22px;height:22px;display:inline-flex;align-items:center;justify-content:center}.user-icon svg{width:21px;height:21px;display:block}.content{max-width:1020px;margin:0 auto}.writing-heading{text-align:center;margin-bottom:22px}.writing-heading h2{font-size:19px;font-weight:500;margin:0 0 5px}.writing-heading p{font-size:13px;margin:0;color:#45394c}.writing-heading a{color:#252035;text-decoration:underline;font-style:italic}.panel-title{font-size:18px;margin:0 0 12px;font-weight:700}.review-scroll{max-height:485px;overflow-y:auto;padding-right:8px;scrollbar-color:#b59aca #f2e4fc;scrollbar-width:thin}.review-card{background:#fff;border:1px solid #eee5f7;border-radius:8px;box-shadow:0 3px 6px #53357b20;padding:17px 19px 18px;margin-bottom:14px;--accent:#1685ff;--accent-soft:#e5f1ff}.review-card.pink{--accent:#e726dd;--accent-soft:#ffe4fc}.review-card.purple{--accent:#8a50ed;--accent-soft:#f0e7ff}.review-card-header{display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:10px}.criterion-badge{background:var(--accent);color:#fff;padding:7px 10px;border-radius:2px;font-size:12px;font-weight:700;letter-spacing:.1px;white-space:nowrap}.guide-toggle{border:0;background:none;color:#604c78;font-size:12px;text-decoration:underline;cursor:pointer;padding:5px 0}.guide-text{background:var(--accent-soft);padding:10px 12px;margin:4px 0 12px;border-radius:6px;font-size:12px;line-height:1.5}.guide-text[hidden]{display:none}.score-row{display:flex;align-items:center;gap:10px;min-width:0}.score-label{font-size:12px;color:#655475;white-space:nowrap}.score-control{flex:1;min-width:0}.score-numbers{display:flex;justify-content:space-between;font-size:11px;color:#564d63;padding:0 3px}.score-range{width:100%;margin:0;accent-color:var(--accent);cursor:pointer}.score-value{font-size:13px;font-weight:700;color:var(--accent);min-width:40px;text-align:right}.text-fields{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:11px}.text-fields textarea{width:100%;height:95px;min-height:95px;resize:vertical;background:#e6e6e6;border:1px solid var(--accent);border-radius:2px;padding:12px;font-size:13px;font-family:inherit;color:#222}.text-fields textarea:focus{outline:2px solid var(--accent);outline-offset:1px}.field-label{font-size:12px;font-weight:600;display:block;margin-bottom:5px}.field-error{font-size:12px;color:#ad1b37;margin-top:5px}.alert{background:#fff0f0;color:#a52038;border-radius:7px;padding:12px;margin-bottom:14px;font-size:13px}.actions{display:flex;justify-content:flex-end;gap:12px;margin-top:25px}.btn{padding:12px 26px;border:0;border-radius:11px;font-weight:700;font-size:14px;cursor:pointer;text-decoration:none;box-shadow:0 3px 5px #3c2c5929}.btn-cancel{background:#fff;color:#6d43a3}.btn-submit{background:#078cff;color:white;min-width:120px}.btn-submit:hover{background:#0072d5}.btn-submit:disabled{opacity:.6;cursor:wait}.writing-preview{background:#fff;border:1px solid #e4c9f8;padding:16px 18px;border-radius:9px;margin-bottom:16px;white-space:pre-wrap;line-height:1.65;overflow-wrap:anywhere;max-height:320px;overflow:auto;font-size:14px}.writing-preview[hidden]{display:none}.writing-meta{color:#65546d;font-size:12px;margin-top:7px}

/* Writing Question / Task */
.writing-question{background:#fff;border:1px solid #e4c9f8;border-left:4px solid #8a50ed;border-radius:9px;padding:15px 18px;margin-bottom:13px;text-align:left}
.question-label{font-size:13px;font-weight:700;color:#7134bd;margin-bottom:8px}
.question-content{font-size:14px;line-height:1.65;color:#342644;white-space:pre-wrap;overflow-wrap:anywhere}
.helper{font-size:12px;color:#6a577a;margin:0 0 10px}@media(max-width:760px){.sidebar{width:155px;flex-basis:155px}.main{padding:18px 14px}.nav-link,.nav-button{padding:12px 9px;font-size:12px}.submenu a{padding-left:22px}.review-card{padding:12px}.criterion-badge{font-size:10px}.topbar h1{font-size:18px}}@media(max-width:540px){.layout{display:block}.sidebar{width:100%;min-height:auto;border-radius:0}.logo{width:70px;height:70px}.nav{display:flex;flex-wrap:wrap}.nav-link,.nav-button{width:auto}.submenu{width:100%}.logout{padding-bottom:0}.main{min-height:calc(100vh - 190px)}.text-fields{grid-template-columns:1fr}.review-scroll{max-height:none;overflow:visible}.score-row{gap:5px}.score-label{display:none}.writing-heading h2{font-size:16px}}
</style>
</head>
<body>
<div class="layout">
<aside class="sidebar">
<img class="logo" src="{{ asset('images/logo.png') }}" alt="WriteSmart Logo">
<nav class="nav">
<a class="nav-link" href="{{ route('dashboard') }}"><span class="nav-icon">▦</span>Dashboard</a>
<button class="nav-button" type="button" id="writingToggle" aria-expanded="true" aria-controls="writingSubmenu"><span class="nav-icon">✎</span>My Writings <span class="arrow" id="writingArrow">⌄</span></button>
<div class="submenu" id="writingSubmenu">
<a href="{{ route('writing.create') }}">Submit Writing</a>
<a href="{{ route('writing.index') }}">View Writings</a>
</div>
<a class="nav-link active" href="{{ route('feedback.index') }}"><span class="nav-icon">◼</span>Feedback</a>
<a class="nav-link" href="{{ url('/analytics') }}"><span class="nav-icon">▥</span>Analytics</a>
</nav>
<form class="logout" method="POST" action="{{ route('logout') }}">@csrf<button type="submit">⇥ &nbsp;Log out</button></form>
</aside>
<main class="main">
<header class="topbar"><h1>Peer Feedback</h1><a class="profile" href="{{ route('profile.edit') }}"><span>{{ Auth::user()->name }}</span><span class="user-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2"/></svg></span></a></header>
<div class="content">
<div class="writing-heading">
<h2>Essay: {{ $assignment->writing->title }}</h2>
<p>By: {{ $assignment->writing->user->name }} · <a href="#" id="toggleWriting">Click to read full writing</a></p>
<div class="writing-meta">{{ $assignment->writing->type }} · {{ $assignment->writing->category }}</div>
</div>

<div class="writing-question">
    <div class="question-label">Writing Question / Task</div>
    <div class="question-content">{{ $assignment->writing->question ?: 'No writing question provided.' }}</div>
</div>

<div class="writing-preview" id="writingPreview" hidden>{{ $assignment->writing->final_content ?: $assignment->writing->original_content }}</div>
<h3 class="panel-title">Structured Feedback</h3>
<p class="helper">Rate each criterion from 1 to 10, then give a comment and suggestion.</p>
@if($errors->any())<div class="alert">Please check the highlighted fields and try again.</div>@endif
<form action="{{ route('feedback.store', $assignment) }}" method="POST" id="feedbackForm">@csrf
@php
// The guide is display-only; ratings and submitted feedback remain unchanged.
$level = strtolower(trim($assignment->writing->type ?? ''));
$category = strtolower(trim($assignment->writing->category ?? ''));
$guides = [
    'lower form' => [
        'email' => [
            'idea' => 'Does the email answer the task and include the information the recipient needs? Look for relevant details.',
            'clarity' => 'Is the message easy for the recipient to understand? Is the tone suitable for the recipient?',
            'organisation' => 'Does the email have a suitable greeting, logical message flow and closing?',
        ],
        'guided writing' => [
            'idea' => 'Are the given points covered and supported with relevant explanations or examples?',
            'clarity' => 'Are the main points and supporting explanations understandable to the reader?',
            'organisation' => 'Are the points arranged in a sensible order, with appropriate linking words?',
        ],
    ],
    'upper form' => [
        'email' => [
            'idea' => 'Are all task points addressed with relevant supporting information?',
            'clarity' => 'Is the purpose clear and the tone appropriate for the intended recipient?',
            'organisation' => 'Does the email have a clear opening, logically connected points and suitable closing?',
        ],
        'review' => [
            'idea' => 'Does the review describe the subject, give reasons for opinions and offer a useful recommendation?',
            'clarity' => 'Can readers understand the opinions and decide whether the subject suits them?',
            'organisation' => 'Does the review flow from introduction to evaluation and overall recommendation?',
        ],
        'article' => [
            'idea' => 'Are relevant points developed with explanations or examples that interest the intended audience?',
            'clarity' => 'Is the purpose of the article clear and are the ideas engaging and understandable?',
            'organisation' => 'Does the article have a clear introduction, organised main points and conclusion?',
        ],
        'story' => [
            'idea' => 'Are the plot, characters and events developed with meaningful details?',
            'clarity' => 'Can readers follow what happens and understand the characters’ actions?',
            'organisation' => 'Does the story follow a coherent beginning, middle and ending, with smooth transitions?',
        ],
        'report' => [
            'idea' => 'Does the report address its purpose with relevant findings and recommendations where needed?',
            'clarity' => 'Is the information objective, clear and appropriate for the intended reader?',
            'organisation' => 'Are findings arranged logically, with useful headings and a conclusion where appropriate?',
        ],
    ],
];
$genericGuides = [
    'idea' => 'Check whether the writing addresses the task and supports its ideas with relevant details.',
    'clarity' => 'Check whether the message is clear and appropriate for the intended reader.',
    'organisation' => 'Check whether ideas and paragraphs follow a logical order.',
];
$selectedGuide = $guides[$level][$category] ?? $genericGuides;
$criteria = [
    'idea' => ['name' => 'IDEA DEVELOPMENT', 'question' => 'Are the ideas relevant and well explained?', 'color' => 'blue'],
    'clarity' => ['name' => 'WRITING CLARITY', 'question' => 'Is the message clear and easy to understand?', 'color' => 'pink'],
    'organisation' => ['name' => 'PARAGRAPH ORGANISATION', 'question' => 'Are ideas and paragraphs arranged logically?', 'color' => 'purple'],
];
@endphp
<div class="review-scroll">
@foreach($criteria as $key => $criterion)
<section class="review-card {{ $criterion['color'] }}">
<div class="review-card-header"><button type="button" class="guide-toggle" aria-expanded="false" onclick="toggleGuide(this)">View assessment guide ▾</button><span class="criterion-badge">{{ $criterion['name'] }}</span></div>
<div class="guide-text" hidden><strong>{{ $criterion['question'] }}</strong><br>{{ $selectedGuide[$key] }}</div>
<div class="score-row"><span class="score-label">Rating</span><div class="score-control"><input class="score-range" type="range" min="1" max="10" step="1" id="{{ $key }}_score" name="{{ $key }}_score" value="{{ old($key.'_score',7) }}" aria-label="{{ $criterion['name'] }} rating"><div class="score-numbers">@for($n=1;$n<=10;$n++)<span>{{ $n }}</span>@endfor</div></div><output class="score-value" for="{{ $key }}_score">{{ old($key.'_score',7) }}/10</output></div>
@error($key.'_score')<div class="field-error">{{ $message }}</div>@enderror
<div class="text-fields"><div><label class="field-label" for="{{ $key }}_comment">Comment</label><textarea id="{{ $key }}_comment" name="{{ $key }}_comment" required maxlength="2000" placeholder="Comment...">{{ old($key.'_comment') }}</textarea>@error($key.'_comment')<div class="field-error">{{ $message }}</div>@enderror</div><div><label class="field-label" for="{{ $key }}_suggestion">Suggestion</label><textarea id="{{ $key }}_suggestion" name="{{ $key }}_suggestion" required maxlength="2000" placeholder="Suggestions...">{{ old($key.'_suggestion') }}</textarea>@error($key.'_suggestion')<div class="field-error">{{ $message }}</div>@enderror</div></div>
</section>
@endforeach
</div>
<div class="actions"><a href="{{ route('feedback.index') }}" class="btn btn-cancel">Cancel</a><button type="submit" class="btn btn-submit" id="submitButton">Submit</button></div>
</form>
</div>
</main>
</div>
<script>
const menu=document.getElementById('writingSubmenu');const toggle=document.getElementById('writingToggle');const arrow=document.getElementById('writingArrow');toggle.addEventListener('click',()=>{menu.hidden=!menu.hidden;toggle.setAttribute('aria-expanded',String(!menu.hidden));arrow.textContent=menu.hidden?'›':'⌄';});
const preview=document.getElementById('writingPreview');const previewToggle=document.getElementById('toggleWriting');previewToggle.addEventListener('click',e=>{e.preventDefault();preview.hidden=!preview.hidden;previewToggle.textContent=preview.hidden?'Click to read full writing':'Hide full writing';});
function toggleGuide(button){const guide=button.parentElement.nextElementSibling;guide.hidden=!guide.hidden;button.setAttribute('aria-expanded',String(!guide.hidden));button.textContent=guide.hidden?'View assessment guide ▾':'Hide assessment guide ▴';}
document.querySelectorAll('.score-range').forEach(input=>{const output=input.closest('.score-row').querySelector('output');input.addEventListener('input',()=>{output.textContent=input.value+'/10';});});
document.getElementById('feedbackForm').addEventListener('submit',()=>{const button=document.getElementById('submitButton');button.disabled=true;button.textContent='Submitting...';});
</script>
</body>
</html>
