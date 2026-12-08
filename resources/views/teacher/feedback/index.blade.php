<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitor Feedback | WriteSmart</title>
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: Arial, Helvetica, sans-serif; color: #201a36; background: #c3c5fc; }
        .layout { min-height: 100vh; display: flex; }
        .sidebar { width: 210px; flex: 0 0 210px; background: linear-gradient(180deg,#d35bf5 0%,#a657f6 55%,#6260f5 100%); border-radius: 0 12px 12px 0; display: flex; flex-direction: column; padding: 20px 0; box-shadow: 2px 0 8px #5a47a72b; }
        .logo { display: block; width: 104px; height: 104px; object-fit: contain; margin: 0 auto 20px; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 16px 22px; color: white; text-decoration: none; font-size: 14px; border: 0; background: transparent; width: 100%; text-align: left; cursor: pointer; }
        .nav-link:hover { background: #ffffff24; }
        .nav-link.active { background: white; color: #7053e8; border-radius: 0 24px 24px 0; font-weight: bold; }
        .nav-icon { width: 20px; font-size: 19px; text-align: center; }
        .logout { margin-top: auto; }
        .main { min-width: 0; flex: 1; min-height: 100vh; padding: 30px 36px 60px; background-color: #c3c5fc; background-image: url("{{ asset('images/monitorfeedback.bg.png') }}"); background-size: cover; background-position: center; background-repeat: no-repeat; }
        .topbar { display: flex; justify-content: space-between; align-items: center; gap: 15px; }
        .back { display: inline-flex; align-items: center; gap: 8px; color: #292345; text-decoration: none; font-size: 14px; font-weight: 600; }
        .back svg { width: 19px; height: 19px; flex-shrink: 0; }
        .profile { display: inline-flex; gap: 8px; align-items: center; text-decoration: none; color: #171525; font-size: 13px; }
        .profile svg { width: 20px; height: 20px; color: #7257fa; flex-shrink: 0; }
        h1 { font-size: 23px; margin: 20px 0 15px; }
        .heading-row { display: flex; align-items: center; justify-content: space-between; border-bottom: 1px solid #9e9fcb; padding-bottom: 12px; margin-bottom: 18px; }
        .heading-row h2 { font-size: 19px; margin: 0; }
        .filter-wrap { position: relative; }
        .filter-toggle { background: transparent; border: 0; font-size: 23px; cursor: pointer; color: #38305a; padding: 3px 9px; }
        .filter-menu { display: none; position: absolute; z-index: 10; right: 0; top: 35px; width: 146px; background: white; border-radius: 6px; padding: 9px; box-shadow: 0 5px 16px #31236b38; }
        .filter-menu.open { display: grid; gap: 7px; }
        .filter-option { display: block; text-decoration: none; text-align: center; padding: 8px 10px; border-radius: 4px; font-weight: bold; font-size: 12px; color: #111; }
        .filter-option.all { background: #0784ef; color: white; }
        .filter-option.pending { background: #ffca18; }
        .filter-option.reviewed { background: #71dc56; }
        .filter-option.current { outline: 2px solid #322177; outline-offset: 1px; }
        .feedback-list { display: grid; gap: 14px; max-width: 1040px; }
        .feedback-card { background: #fff; border: 1px solid #d1c7e2; border-radius: 6px; box-shadow: 0 3px 3px #00000022; overflow: hidden; scroll-margin-top: 20px; }
        .feedback-card:target, .feedback-card.selected-feedback { outline: 3px solid #8b5cf6; outline-offset: 2px; }
        .feedback-head { width: 100%; display: flex; align-items: center; justify-content: space-between; gap: 12px; padding: 11px 14px 7px; background: white; border: 0; text-align: left; cursor: pointer; }
        .names { font-size: 14px; font-weight: bold; }
        .reviewer { color: #13a746; }
        .writer { color: #efaa00; }
        .head-right { display: flex; align-items: center; gap: 13px; }
        .status { padding: 7px 14px; border-radius: 4px; font-size: 11px; font-weight: 800; background: #ffca18; color: #171717; }
        .status.reviewed { background: #71dc56; }
        .chevron { font-size: 19px; transition: transform .2s; }
        .feedback-head[aria-expanded="true"] .chevron { transform: rotate(180deg); }
        .essay-title { font-size: 13px; padding: 4px 14px 10px; border-bottom: 1px dashed #aaa; }
        .essay-title .score { color: #405bfa; font-weight: bold; }
        .essay-title .score:nth-of-type(2) { color: #ef40e5; }
        .essay-title .score:nth-of-type(3) { color: #7a3df0; }
        .feedback-details { padding: 12px 14px 15px; }
        .feedback-details[hidden] { display: none; }
        .table-wrap { overflow-x: auto; margin-bottom: 14px; }
        .feedback-table { border-collapse: collapse; width: 100%; font-size: 12px; table-layout: fixed; }
        .feedback-table th { background: #722be0; color: white; padding: 9px 7px; }
        .feedback-table td { border: 1px solid #cfc7dc; padding: 9px 8px; vertical-align: top; overflow-wrap: anywhere; }
        .feedback-table th:nth-child(1) { width: 23%; }
        .feedback-table th:nth-child(2) { width: 13%; }
        .feedback-table th:nth-child(3), .feedback-table th:nth-child(4) { width: 32%; }
        .criterion { font-weight: 700; text-align: center; }
        .criterion.idea-text { color: #1683FF; }
        .criterion.clarity-text { color: #FF22D6; }
        .criterion.organisation-text { color: #7625D9; }
        .score-cell { text-align: center; font-weight: bold; }
        .review-form { display: grid; grid-template-columns: 215px 1fr; gap: 15px; align-items: start; }
        .rating-label { color: #7442d9; font-size: 13px; font-weight: 600; margin-bottom: 5px; }
        .stars { display: flex; gap: 2px; }
        .star { background: none; border: none; padding: 0; font-size: 29px; line-height: 1; color: #d3d3d3; -webkit-text-stroke: 1px #292929; cursor: pointer; }
        .star.selected { color: #ffc928; }
        .star:disabled { cursor: default; }
        .guidance { width: 100%; min-height: 75px; resize: vertical; border: 1px solid #8175c9; background: #b7b8fa; padding: 12px; font: inherit; font-size: 13px; }
        .actions { grid-column: 1 / -1; display: flex; justify-content: center; }
        .mark-btn { border: 1px solid #0c7e18; background: #0aaf23; color: white; border-radius: 20px; padding: 9px 23px; font-size: 13px; font-weight: bold; cursor: pointer; }
        .mark-btn:disabled { background: #8ac998; cursor: default; }
        .alert { background: #e7f9e9; border: 1px solid #8bce96; padding: 12px 15px; border-radius: 6px; margin-bottom: 18px; }
        .alert.error { background: #fff0f0; border-color: #ed9b9b; }
        .empty { background: white; border-radius: 8px; padding: 30px; text-align: center; color: #665b7b; }
        .pagination { margin-top: 22px; }
        @media (max-width: 850px) { .review-form { grid-template-columns: 1fr; } .actions { grid-column: 1; } .main { padding: 24px 18px; } }
        @media (max-width: 560px) { .sidebar { width: 145px; flex-basis: 145px; } .nav-link { padding: 13px 10px; font-size: 12px; } .logo { width: 76px; height: 76px; } .main { padding: 18px 10px; } .status { padding: 5px 7px; } .names { font-size: 12px; } .feedback-table { min-width: 590px; } }
    </style>
</head>
<body>
<div class="layout">
    <aside class="sidebar">
        <img class="logo" src="{{ asset('images/logo.png') }}" alt="WriteSmart Logo">
        <a class="nav-link" href="{{ route('teacher.dashboard') }}"><span class="nav-icon">▦</span>Dashboard</a>
        <a class="nav-link active" href="{{ route('teacher.feedback.index') }}"><span class="nav-icon">✎</span>Monitor Feedback</a>
        <a class="nav-link" href="{{ route('teacher.analytics.index') }}"><span class="nav-icon">▥</span>Class Analytics</a>
        <form method="POST" action="{{ route('logout') }}" class="logout">@csrf<button type="submit" class="nav-link"><span class="nav-icon">↪</span>Log out</button></form>
    </aside>
    <main class="main">
        <div class="topbar">
            <a class="back" href="{{ route('teacher.dashboard') }}"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="9"></circle><path d="m13.5 8-4 4 4 4M9.5 12H17"></path></svg><span>Back</span></a>
            <a class="profile" href="{{ route('profile.edit') }}">{{ auth()->user()->name }} <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="7" r="4"></circle><path d="M4 21v-2a8 8 0 0 1 16 0v2"></path></svg></a>
        </div>
        <h1>Monitor Feedback</h1>
        <div class="heading-row">
            <h2>Student Peer Feedback</h2>
            <div class="filter-wrap">
                <button type="button" class="filter-toggle" id="filterToggle" aria-expanded="false" aria-controls="filterMenu" aria-label="Filter feedback">▽</button>
                <div class="filter-menu" id="filterMenu">
                    <a class="filter-option all {{ $filter === 'all' ? 'current' : '' }}" href="{{ route('teacher.feedback.index', ['filter' => 'all']) }}">ALL</a>
                    <a class="filter-option pending {{ $filter === 'pending' ? 'current' : '' }}" href="{{ route('teacher.feedback.index', ['filter' => 'pending']) }}">PENDING</a>
                    <a class="filter-option reviewed {{ $filter === 'reviewed' ? 'current' : '' }}" href="{{ route('teacher.feedback.index', ['filter' => 'reviewed']) }}">REVIEWED</a>
                </div>
            </div>
        </div>
        @if(session('success')) <div class="alert" role="status">{{ session('success') }}</div> @endif
        @if($errors->any())
            <div class="alert error" role="alert">{{ $errors->first() }}</div>
        @endif
        <div class="feedback-list">
            @forelse($feedbacks as $feedback)
                @php
                    $assignment = $feedback->assignment;
                    $writing = $assignment?->writing;
                    $reviewerName = $assignment?->reviewer?->name ?? 'Unknown reviewer';
                    $writerName = $writing?->user?->name ?? 'Unknown writer';
                    $reviewed = $feedback->teacher_reviewed_at !== null;
                @endphp
                <article class="feedback-card" id="feedback-{{ $feedback->id }}">
                    <button type="button" class="feedback-head" aria-expanded="false" aria-controls="details-{{ $feedback->id }}" onclick="toggleFeedback(this)">
                        <span class="names"><span class="reviewer">{{ $reviewerName }}</span> &nbsp;→&nbsp; <span class="writer">{{ $writerName }}</span></span>
                        <span class="head-right"><span class="status {{ $reviewed ? 'reviewed' : '' }}">{{ $reviewed ? 'REVIEWED' : 'PENDING' }}</span><span class="chevron">⌄</span></span>
                    </button>
                    <div class="essay-title">
                        <strong>Essay:</strong> {{ $writing?->title ?? 'Untitled writing' }} ·
                        <span class="score">Idea [{{ $feedback->idea_score ?? '—' }}]</span> ·
                        <span class="score">Writing [{{ $feedback->clarity_score ?? '—' }}]</span> ·
                        <span class="score">Paragraph [{{ $feedback->organisation_score ?? '—' }}]</span>
                    </div>
                    <div class="feedback-details" id="details-{{ $feedback->id }}" hidden>
                        <div class="table-wrap">
                            <table class="feedback-table">
                                <thead><tr><th>Feedback</th><th>Score given</th><th>Comment</th><th>Suggestions</th></tr></thead>
                                <tbody>
                                    <tr><td class="criterion idea-text">Idea Development</td><td class="score-cell">{{ $feedback->idea_score }}</td><td>{{ $feedback->idea_comment ?: '—' }}</td><td>{{ $feedback->idea_suggestion ?: '—' }}</td></tr>
                                    <tr><td class="criterion clarity-text">Writing Clarity</td><td class="score-cell">{{ $feedback->clarity_score }}</td><td>{{ $feedback->clarity_comment ?: '—' }}</td><td>{{ $feedback->clarity_suggestion ?: '—' }}</td></tr>
                                    <tr><td class="criterion organisation-text">Paragraph Organisation</td><td class="score-cell">{{ $feedback->organisation_score }}</td><td>{{ $feedback->organisation_comment ?: '—' }}</td><td>{{ $feedback->organisation_suggestion ?: '—' }}</td></tr>
                                </tbody>
                            </table>
                        </div>
                        <form method="POST" action="{{ route('teacher.feedback.review', $feedback) }}" class="review-form" onsubmit="return validateRating(this)">
                            @csrf
                            <input type="hidden" name="filter" value="{{ $filter }}">
                            <input type="hidden" name="teacher_rating" value="{{ old('teacher_rating', $feedback->teacher_rating ?? 0) }}" class="rating-input">
                            <div>
                                <div class="rating-label">Rate feedback quality</div>
                                <div class="stars" role="group" aria-label="Feedback quality rating">
                                    @for($star = 1; $star <= 5; $star++)
                                        <button type="button" class="star {{ ($feedback->teacher_rating ?? 0) >= $star ? 'selected' : '' }}" data-value="{{ $star }}" aria-label="{{ $star }} star" onclick="setRating(this, {{ $star }})">★</button>
                                    @endfor
                                </div>
                            </div>
                            <div><textarea name="teacher_guidance" class="guidance" maxlength="2000" placeholder="Add comment..." aria-label="Teacher guidance">{{ old('teacher_guidance', $feedback->teacher_guidance) }}</textarea></div>
                            <div class="actions"><button class="mark-btn" type="submit">{{ $reviewed ? 'Update Review ✓' : 'Mark as reviewed ↗' }}</button></div>
                        </form>
                    </div>
                </article>
            @empty
                <div class="empty">No {{ $filter === 'all' ? '' : $filter }} peer feedback found.</div>
            @endforelse
        </div>
        <div class="pagination">{{ $feedbacks->links() }}</div>
    </main>
</div>
<script>
    function toggleFeedback(button) {
        const details = document.getElementById(button.getAttribute('aria-controls'));
        const expanded = button.getAttribute('aria-expanded') === 'true';
        button.setAttribute('aria-expanded', String(!expanded));
        details.hidden = expanded;
    }
    function setRating(button, value) {
        const form = button.closest('form');
        form.querySelector('.rating-input').value = value;
        form.querySelectorAll('.star').forEach(star => {
            star.classList.toggle('selected', Number(star.dataset.value) <= value);
        });
    }
    function validateRating(form) {
        if (Number(form.querySelector('.rating-input').value) < 1) {
            alert('Please select a rating from 1 to 5 stars.');
            return false;
        }
        return true;
    }
    const filterToggle = document.getElementById('filterToggle');
    const filterMenu = document.getElementById('filterMenu');
    filterToggle.addEventListener('click', () => {
        const open = filterMenu.classList.toggle('open');
        filterToggle.setAttribute('aria-expanded', String(open));
    });
    document.addEventListener('click', event => {
        if (!event.target.closest('.filter-wrap')) {
            filterMenu.classList.remove('open');
            filterToggle.setAttribute('aria-expanded', 'false');
        }
    });
    // Open the feedback selected from Teacher Dashboard (?feedback=ID).
    // Also support direct links using #feedback-ID.
    document.addEventListener('DOMContentLoaded', () => {
        const params = new URLSearchParams(window.location.search);
        const selectedId = params.get('feedback');
        const hashId = /^#feedback-(\d+)$/.exec(window.location.hash)?.[1];
        const id = /^\d+$/.test(selectedId || '') ? selectedId : hashId;

        if (!id) return;

        const card = document.getElementById(`feedback-${id}`);
        if (!card) return; // The record may be on a different pagination page.

        const button = card.querySelector('.feedback-head');
        if (button && button.getAttribute('aria-expanded') !== 'true') {
            toggleFeedback(button);
        }
        card.classList.add('selected-feedback');
        requestAnimationFrame(() => {
            card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

</script>
</body>
</html>
