
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard | WriteSmart</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #171525;
            background: #c3c5fc;
        }

        .layout {
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: 210px;
            flex-shrink: 0;
            background: linear-gradient(
                180deg,
                #d35bf5 0%,
                #a657f6 55%,
                #6260f5 100%
            );
            border-radius: 0 12px 12px 0;
            color: #fff;
            display: flex;
            flex-direction: column;
            padding: 20px 0;
            box-shadow: 2px 0 8px #5a47a72b;
        }

        .logo {
            display: block;
            width: 104px;
            height: 104px;
            object-fit: contain;
            margin: 0 auto 20px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px 22px;
            color: white;
            text-decoration: none;
            font-size: 14px;
            border: none;
            background: none;
            width: 100%;
            text-align: left;
            cursor: pointer;
        }

        .nav-link:hover {
            background: #ffffff24;
        }

        .nav-link.active {
            background: #fff;
            color: #7053e8;
            border-radius: 0 24px 24px 0;
            font-weight: bold;
        }

        .nav-icon {
            width: 20px;
            font-size: 19px;
            text-align: center;
        }

        .logout { margin-top: auto; }

        .main {
            min-width: 0;
            flex: 1;
            padding: 34px 36px 60px;
        }

        .topbar {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 15px;
            margin-bottom: 25px;
        }

        .greeting {
            font-size: 23px;
            font-weight: 800;
            font-style: italic;
            margin: 0 0 4px;
        }

        .subtitle {
            margin: 0;
            font-size: 13px;
            color: #3d3659;
        }

        .profile {
            display: flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            color: #15142c;
            font-size: 13px;
            white-space: nowrap;
        }

        .profile svg {
            width: 19px;
            height: 19px;
            color: #7257fa;
        }

        h2 {
            font-size: 19px;
            margin: 0 0 15px;
        }

        .stats {
            display: grid;
            grid-template-columns:
                minmax(150px, 1fr)
                minmax(150px, 1fr)
                minmax(270px, 2.1fr);
            gap: 18px;
            margin-bottom: 27px;
        }

        .stat-card,
        .chart-card {
            background: white;
            border-radius: 7px;
            box-shadow: 0 3px 3px #00000022;
        }

        .stat-card {
            position: relative;
            min-height: 160px;
            padding: 17px;
            border-bottom: 7px solid #ff517c;
        }

        .stat-card.red {
            border-bottom-color: #fa2545;
        }

        .stat-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: #ff4e77;
            color: white;
            border-radius: 7px;
            font-size: 23px;
        }

        .stat-card.red .stat-icon {
            background: #ff2044;
        }

        .stat-value {
            display: inline-block;
            vertical-align: middle;
            font-size: 38px;
            font-weight: bold;
            font-style: italic;
            margin-left: 10px;
        }

        .stat-label {
            font-size: 13px;
            font-weight: 600;
            text-align: center;
            margin-top: 18px;
        }

        .chart-card {
            min-height: 160px;
            padding: 18px;
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .donut {
            width: 128px;
            height: 128px;
            flex-shrink: 0;
            border-radius: 50%;
            display: grid;
            place-items: center;
        }

        .donut-inner {
            width: 98px;
            height: 98px;
            border-radius: 50%;
            background: white;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .donut-inner strong {
            font-size: 27px;
        }

        .donut-inner span {
            font-size: 11px;
            font-weight: bold;
        }

        .legend { font-size: 13px; }

        .legend-line {
            display: flex;
            gap: 7px;
            align-items: center;
            margin: 7px 0;
        }

        .dot {
            display: inline-block;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #715cff;
        }

        .dot.gray {
            background: #c9c9c9;
        }

        .monitor-link {
            color: #7354ee;
            text-decoration: none;
            font-size: 12px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            margin-top: 9px;
        }

        .section-heading {
            font-size: 19px;
            font-weight: 700;
            padding-bottom: 13px;
            border-bottom: 1px solid #a2a0cf;
            margin: 0 0 15px;
        }

        .feedback-card {
            background: #fff;
            border: 1px solid #d1c7e2;
            border-radius: 6px;
            box-shadow: 0 3px 3px #00000022;
            overflow: hidden;
            max-width: 850px;
            transition:
                transform 0.2s ease,
                box-shadow 0.2s ease;
        }

        .feedback-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 12px #00000025;
        }

        .feedback-card-link {
            display: block;
            max-width: 850px;
            color: inherit;
            text-decoration: none;
            margin-bottom: 15px;
        }

        .feedback-card-link:focus-visible {
            outline: 3px solid #7053e8;
            outline-offset: 3px;
        }

        .feedback-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            padding: 10px 16px;
            border-bottom: 1px dashed #a7a7a7;
        }

        .names {
            font-size: 14px;
            font-weight: bold;
        }

        .writer { color: #13a746; }

        .reviewee { color: #f1a500; }

        .status {
            background: #ffca18;
            color: #171717;
            border-radius: 4px;
            padding: 5px 14px;
            font-size: 11px;
            font-weight: 800;
        }

        .status.reviewed {
            background: #d6f7df;
            color: #126d31;
        }

        .essay-title {
            padding: 10px 16px;
            border-bottom: 1px dashed #aaa;
            font-size: 13px;
            line-height: 1.8;
        }

        .scores {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-top: 6px;
            font-size: 12px;
            font-weight: bold;
        }

        .idea-score { color: #1683FF; }

        .clarity-score { color: #FF22D6; }

        .organisation-score { color: #7625D9; }

        .feedback-footer {
            padding: 13px 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 10px;
        }

        .feedback-date {
            font-size: 12px;
            color: #555;
        }

        .view-feedback {
            color: #7354ee;
            font-size: 13px;
            font-weight: bold;
        }

        .empty-state {
            background: white;
            border: 1px solid #d1c7e2;
            border-radius: 6px;
            padding: 25px;
            text-align: center;
            color: #666;
            max-width: 850px;
        }

        .notice {
            font-size: 12px;
            color: #453e6d;
            margin-top: 14px;
        }

        @media (max-width: 1000px) {
            .stats {
                grid-template-columns: repeat(2, 1fr);
            }

            .chart-card {
                grid-column: 1 / -1;
            }
        }

        @media (max-width: 700px) {
            .sidebar { width: 155px; }

            .main { padding: 22px 16px; }

            .stats { gap: 10px; }

            .stat-card { padding: 12px; }

            .stat-value { font-size: 28px; }

            .chart-card { flex-wrap: wrap; }
        }

        @media (max-width: 480px) {
            .layout { display: block; }

            .sidebar {
                width: 100%;
                min-height: auto;
                border-radius: 0;
            }

            .logo {
                width: 70px;
                height: 70px;
                margin-bottom: 5px;
            }

            .nav-link { padding: 11px 16px; }

            .main { padding: 20px 12px; }

            .stats {
                grid-template-columns: 1fr 1fr;
            }

            .chart-card { grid-column: 1 / -1; }

            .greeting { font-size: 18px; }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <img
            class="logo"
            src="{{ asset('images/logo.png') }}"
            alt="WriteSmart Logo"
        >

        <a
            class="nav-link active"
            href="{{ route('teacher.dashboard') }}"
        >
            <span class="nav-icon">▦</span>
            Dashboard
        </a>

        <a
            class="nav-link"
            href="{{ route('teacher.feedback.index') }}"
        >
            <span class="nav-icon">✎</span>
            Monitor Feedback
        </a>

        <a
            class="nav-link"
            href="{{ route('teacher.analytics.index') }}"
        >
            <span class="nav-icon">▥</span>
            Class Analytics
        </a>

        <form
            method="POST"
            action="{{ route('logout') }}"
            class="logout"
        >
            @csrf

            <button type="submit" class="nav-link">
                <span class="nav-icon">↪</span>
                Log out
            </button>
        </form>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <h1 class="greeting">
                    Hey there, {{ auth()->user()->name }}!
                </h1>

                <p class="subtitle">
                    Welcome back! See your students' progress
                </p>
            </div>

            <a
                href="{{ route('profile.edit') }}"
                class="profile"
            >
                {{ auth()->user()->name }}

                <svg
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="2"
                >
                    <circle cx="12" cy="7" r="4"/>
                    <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                </svg>
            </a>

        </header>

        <!-- STATISTICS -->
        <h2>Teacher Dashboard</h2>

        <section class="stats" aria-label="Teacher statistics">

            <!-- TOTAL STUDENTS -->
            <div class="stat-card">

                <span class="stat-icon">♧</span>

                <span class="stat-value">
                    {{ $totalStudents }}
                </span>

                <div class="stat-label">
                    Total Students
                </div>

            </div>

            <!-- PENDING REVIEW -->
            <div class="stat-card red">

                <span class="stat-icon">▣</span>

                <span class="stat-value">
                    {{ $pendingReview }}
                </span>

                <div class="stat-label">
                    Pending Review
                </div>

            </div>

            <!-- REVIEWED CHART -->
            <div class="chart-card">

                <div
                    class="donut"
                    style="background: conic-gradient(
                        #715cff 0% {{ $reviewedPercentage }}%,
                        #c9c9c9 {{ $reviewedPercentage }}% 100%
                    );"
                >

                    <div class="donut-inner">

                        <strong>
                            {{ $reviewedPercentage }}%
                        </strong>

                        <span>Reviewed</span>

                    </div>

                </div>

                <div class="legend">

                    <div class="legend-line">
                        <span class="dot"></span>
                        Reviewed ({{ $reviewedCount }})
                    </div>

                    <div class="legend-line">
                        <span class="dot gray"></span>
                        Pending review ({{ $pendingReview }})
                    </div>

                    <a
                        href="{{ route('teacher.feedback.index') }}"
                        class="monitor-link"
                    >
                        Monitor feedback ⊙
                    </a>

                </div>

            </div>

        </section>

        <!-- MONITOR FEEDBACK -->
        <section id="monitor-feedback">

            <h2 class="section-heading">
                Monitor Feedback
            </h2>

            @forelse ($recentFeedbacks as $feedback)

                @php
                    $assignment = $feedback->assignment;
                    $reviewer = $assignment?->reviewer;
                    $writing = $assignment?->writing;
                    $writer = $writing?->user;

                    $isReviewed = !is_null(
                        $feedback->teacher_reviewed_at
                    );
                @endphp

                <a
                    href="{{ route('teacher.feedback.index', [
                        'feedback' => $feedback->id,
                        'filter' => 'all'
                    ]) }}"
                    class="feedback-card-link"
                >

                    <article class="feedback-card">

                        <div class="feedback-header">

                            <div class="names">

                                <span class="writer">
                                    {{ $reviewer?->name ?? 'Unknown Reviewer' }}
                                </span>

                                &nbsp;→&nbsp;

                                <span class="reviewee">
                                    {{ $writer?->name ?? 'Unknown Writer' }}
                                </span>

                            </div>

                            <span class="status {{ $isReviewed ? 'reviewed' : '' }}">
                                {{ $isReviewed ? 'REVIEWED' : 'PENDING' }}
                            </span>

                        </div>

                        <div class="essay-title">

                            <strong>Essay:</strong>

                            {{ $writing?->title ?? 'Untitled Essay' }}

                            <div class="scores">

                                <span class="idea-score">
                                    Idea Development
                                    [{{ $feedback->idea_score ?? '-' }}]
                                </span>

                                <span>·</span>

                                <span class="clarity-score">
                                    Writing Clarity
                                    [{{ $feedback->clarity_score ?? '-' }}]
                                </span>

                                <span>·</span>

                                <span class="organisation-score">
                                    Paragraph Organisation
                                    [{{ $feedback->organisation_score ?? '-' }}]
                                </span>

                            </div>

                        </div>

                        <div class="feedback-footer">

                            <span class="feedback-date">
                                {{ $feedback->created_at?->format('d M Y') }}
                            </span>

                            <span class="view-feedback">
                                View Feedback →
                            </span>

                        </div>

                    </article>

                </a>

            @empty

                <div class="empty-state">
                    No peer feedback submitted yet.
                </div>

            @endforelse

            <p class="notice">
                Showing up to 5 recent peer feedback records.
                Click a feedback card to view its details and teacher validation.
            </p>

        </section>

    </main>

</div>

</body>
</html>
