
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Analytics | WriteSmart</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #251b35;
            background: #ead0f8;
        }

        .layout {
            display: flex;
            min-height: 100vh;
            gap: 12px;
        }

        /* SIDEBAR */

        .sidebar {
            width: 205px;
            flex: 0 0 205px;
            min-height: 100vh;
            padding: 15px 0;
            background: linear-gradient(
                180deg,
                #625cff 0%,
                #a84af5 65%,
                #d65df4 100%
            );
            border-radius: 0 12px 12px 0;
            display: flex;
            flex-direction: column;
            box-shadow: 2px 3px 8px rgba(67,35,120,.2);
        }

        .logo {
            width: 110px;
            height: 110px;
            object-fit: contain;
            display: block;
            margin: 0 auto 18px;
        }

        .nav-link,
        .nav-button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 14px 17px;
            border: 0;
            background: transparent;
            color: white;
            text-decoration: none;
            font: inherit;
            font-size: 15px;
            text-align: left;
            cursor: pointer;
            border-radius: 0 25px 25px 0;
        }

        .nav-link:hover,
        .nav-button:hover {
            background: rgba(255,255,255,.2);
        }

        .nav-link.active {
            background: white;
            color: #7626db;
            font-weight: bold;
        }

        .nav-icon {
            width: 20px;
            text-align: center;
            flex-shrink: 0;
        }

        .arrow {
            margin-left: auto;
        }

        .submenu {
            padding: 8px 12px 10px 49px;
            background: rgba(255,255,255,.15);
        }

        .submenu[hidden] {
            display: none;
        }

        .submenu a {
            display: block;
            color: white;
            font-size: 13px;
            padding: 9px 0;
            text-decoration: none;
        }

        .submenu a:hover {
            text-decoration: underline;
        }

        /* LOGOUT */

        .logout-form {
            margin-top: auto;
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
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            font-weight: normal;
            cursor: pointer;
            text-align: left;
        }

        .nav-item:hover {
            background: rgba(255,255,255,.13);
        }

        .nav-item svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* MAIN CONTENT */

        .main {
            flex: 1;
            min-width: 0;
            padding: 26px 28px 45px 14px;
            background-image:
                linear-gradient(
                    rgba(245,228,255,.62),
                    rgba(245,228,255,.72)
                ),
                url('{{ asset('images/analytic.bg.png') }}');
            background-size: cover;
            background-position: center;
        }

        /* MOBILE MENU */

        .mobile-menu-toggle,
        .sidebar-overlay {
            display: none;
        }

        .top {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 38px;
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

        /* HEADING */

        .heading {
            margin-bottom: 24px;
        }

        .heading h1 {
            margin: 0 0 8px;
            font-size: 30px;
            color: #40226d;
        }

        .heading p {
            margin: 0;
            font-size: 15px;
            color: #675576;
            line-height: 1.6;
        }

        /* SUMMARY CARDS */

        .summary {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: rgba(255,255,255,.91);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(74,31,106,.08);
            border: 1px solid rgba(175,131,211,.2);
            min-width: 0;
        }

        .summary-card strong {
            display: block;
            font-size: 29px;
            color: #6d2fc7;
            margin-bottom: 5px;
        }

        .summary-card span {
            color: #675576;
            font-size: 14px;
        }

        /* ANALYTICS GRID */

        .analytics-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(280px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .panel {
            background: rgba(255,255,255,.94);
            padding: 25px;
            border-radius: 17px;
            box-shadow: 0 8px 24px rgba(74,31,106,.1);
            min-width: 0;
        }

        .panel-title {
            margin: 0 0 10px;
            font-size: 20px;
            color: #382050;
        }

        .panel-description {
            margin: 0 0 25px;
            font-size: 14px;
            color: #766781;
            line-height: 1.6;
        }

        .chart-container {
            position: relative;
            height: 350px;
            width: 100%;
            min-width: 0;
        }

        .chart-container canvas {
            max-width: 100%;
        }

        .chart-note {
            text-align: center;
            font-size: 13px;
            color: #897b92;
            margin-top: 18px;
            line-height: 1.5;
        }

        /* RIGHT COLUMN */

        .right-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
        }

        .insight-item {
            background: #fcf9ff;
            border: 1px solid #e9ddf4;
            border-radius: 13px;
            padding: 16px;
            margin-top: 12px;
        }

        .insight-item h3 {
            margin: 0 0 8px;
            font-size: 15px;
            color: #6d2fc7;
        }

        .insight-item p {
            margin: 0;
            font-size: 13px;
            color: #766781;
            line-height: 1.6;
        }

        /* MOTIVATION CARD */

        .motivation-card {
            background: linear-gradient(
                135deg,
                #ffe1f3 0%,
                #f3ddff 55%,
                #e8d8ff 100%
            );
            border: 1px solid #e6c5f1;
            border-radius: 17px;
            padding: 25px;
            box-shadow: 0 8px 24px rgba(74,31,106,.1);
        }

        .motivation-icon {
            font-size: 34px;
            margin-bottom: 12px;
        }

        .motivation-card h2 {
            margin: 0 0 15px;
            font-size: 20px;
            color: #6d2fc7;
        }

        .motivation-card blockquote {
            margin: 0;
            font-size: 15px;
            line-height: 1.8;
            font-style: italic;
            color: #654a79;
        }

        .motivation-footer {
            margin-top: 20px;
            font-size: 13px;
            color: #8b6aa5;
        }

        /* TABLET */

        @media (max-width: 1050px) {
            .analytics-grid {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 850px) {
            .summary {
                grid-template-columns: 1fr;
            }
        }

        /* MOBILE */

        @media (max-width: 600px) {

            .layout {
                gap: 0;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: 250px;
                flex: 0 0 250px;
                height: 100vh;
                min-height: 100vh;
                z-index: 1001;
                border-radius: 0 12px 12px 0;
                transform: translateX(-105%);
                transition: transform .3s ease;
                overflow-y: auto;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .logo {
                width: 90px;
                height: 90px;
            }

            .nav-link,
            .nav-button {
                justify-content: flex-start;
                padding: 14px 17px;
            }

            .nav-text {
                display: inline;
            }

            .arrow {
                display: inline;
            }

            .submenu {
                padding: 8px 12px 10px 49px;
                text-align: left;
            }

            .submenu a {
                font-size: 13px;
            }

            .nav-item {
                justify-content: flex-start;
                padding: 12px 20px;
            }

            .main {
                width: 100%;
                padding: 18px 14px 30px;
            }

            .mobile-menu-toggle {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                width: 42px;
                height: 42px;
                border: none;
                border-radius: 10px;
                background: #782ed4;
                color: white;
                font-size: 24px;
                cursor: pointer;
                margin-bottom: 18px;
            }

            .sidebar-overlay {
                position: fixed;
                inset: 0;
                background: rgba(25,12,40,.45);
                z-index: 1000;
            }

            .sidebar-overlay.show {
                display: block;
            }

            .top {
                margin-bottom: 25px;
            }

            .user-profile {
                font-size: 12px;
            }

            .heading {
                margin-bottom: 20px;
            }

            .heading h1 {
                font-size: 24px;
            }

            .heading p {
                font-size: 13px;
                line-height: 1.6;
            }

            .summary {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 10px;
            }

            .summary-card {
                padding: 14px;
            }

            .summary-card strong {
                font-size: 23px;
            }

            .summary-card span {
                font-size: 12px;
                line-height: 1.5;
            }

            .analytics-grid {
                grid-template-columns: minmax(0, 1fr);
                gap: 15px;
            }

            .panel,
            .motivation-card {
                padding: 16px;
            }

            .panel-title {
                font-size: 17px;
            }

            .panel-description {
                font-size: 12px;
                margin-bottom: 18px;
            }

            .chart-container {
                height: 260px;
            }

            .chart-note {
                font-size: 11px;
            }

            .motivation-card h2 {
                font-size: 18px;
            }

            .motivation-card blockquote {
                font-size: 13px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <!-- SIDEBAR -->

    <aside class="sidebar" id="sidebar">

        <img
            class="logo"
            src="{{ asset('images/logo.png') }}"
            alt="WriteSmart logo"
        >

        <nav>

            <a class="nav-link" href="{{ route('dashboard') }}">
                <span class="nav-icon">▦</span>
                <span class="nav-text">Dashboard</span>
            </a>

            <button
                type="button"
                class="nav-button"
                id="writingToggle"
                aria-expanded="false"
                aria-controls="writingSubmenu"
            >
                <span class="nav-icon">✎</span>
                <span class="nav-text">My Writings</span>
                <span class="arrow" id="writingArrow">›</span>
            </button>

            <div class="submenu" id="writingSubmenu" hidden>

                <a href="{{ route('writing.create') }}">
                    Submit Writing
                </a>

                <a href="{{ route('writing.index') }}">
                    View Writings
                </a>

            </div>

            <a class="nav-link" href="{{ route('feedback.index') }}">
                <span class="nav-icon">◼</span>
                <span class="nav-text">Feedback</span>
            </a>

            <a class="nav-link active" href="{{ route('analytics.index') }}">
                <span class="nav-icon">▥</span>
                <span class="nav-text">Analytics</span>
            </a>

        </nav>

        <!-- LOGOUT -->

        <form method="POST" action="{{ route('logout') }}" class="logout-form">
            @csrf

            <button type="submit" class="nav-item">

                <svg viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2">
                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                    <path d="M16 17l5-5-5-5"/>
                    <path d="M21 12H9"/>
                </svg>

                <span class="nav-text">Log out</span>

            </button>
        </form>

    </aside>

    <!-- MOBILE OVERLAY -->

    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN CONTENT -->

    <main class="main">

        <!-- MOBILE MENU BUTTON -->

        <button
            type="button"
            class="mobile-menu-toggle"
            id="mobileMenuToggle"
            aria-label="Open navigation menu"
            aria-expanded="false"
        >
            ☰
        </button>

        <!-- PROFILE -->

        <header class="top">

            <a href="{{ route('profile.edit') }}" class="user-profile">

                <span>{{ Auth::user()->name ?? 'Student' }}</span>

                <span class="user-icon" aria-hidden="true">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor"
                         stroke-width="1.9"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                    </svg>

                </span>

            </a>

        </header>

        <!-- PAGE HEADING -->

        <section class="heading">

            <h1>Writing Analytics</h1>

            <p>
                Track your writing progress, review your peer feedback
                and discover areas for improvement.
            </p>

        </section>

        <!-- SUMMARY CARDS -->

        <section class="summary">

            <div class="summary-card">

                <strong>
                    {{ $averagePeerScore !== null ? number_format($averagePeerScore, 1) . '/10' : '—' }}
                </strong>

                <span>Average Peer Score</span>

            </div>

            <div class="summary-card">

                <strong>
                    @if($writingImprovement !== null)
                        {{ $writingImprovement > 0 ? '+' : '' }}{{ number_format($writingImprovement, 1) }}
                    @else
                        —
                    @endif
                </strong>

                <span>Writing Improvement (score points)</span>

            </div>

        </section>

        <!-- ANALYTICS CONTENT -->

        <section class="analytics-grid">

            <!-- PERFORMANCE CHART -->

            <div class="panel">

                <h2 class="panel-title">
                    Peer Feedback Performance
                </h2>

                <p class="panel-description">
                    Your average scores for Idea Development,
                    Writing Clarity and Paragraph Organisation.
                </p>

                <div class="chart-container">
                    <canvas id="peerChart"></canvas>
                </div>

                <p class="chart-note">

                    @if($averagePeerScore === null)
                        Your performance chart will appear after you receive peer feedback.
                    @else
                        Based on feedback received for your writing.
                    @endif

                </p>

            </div>

            <!-- RIGHT COLUMN -->

            <div class="right-column">

                <!-- AI WRITING INSIGHTS -->

                <div class="panel">

                    <h2 class="panel-title">
                        AI Writing Insights
                    </h2>

                    <p class="panel-description">
                        Insights from your previous AI writing analysis.
                    </p>

                    <div class="insight-item">

                        <h3>Grammar</h3>

                        <p>
                            {{ $grammarCount }} grammar corrections identified from your saved AI analyses.
                        </p>

                    </div>

                    <div class="insight-item">

                        <h3>Vocabulary</h3>

                        <p>
                            {{ $vocabularyCount }} vocabulary improvement suggestions received.
                        </p>

                    </div>

                    <div class="insight-item">

                        <h3>Sentence Structure</h3>

                        <p>
                            {{ $sentenceStructureCount }} sentence structure suggestions received.
                        </p>

                    </div>

                </div>

                <!-- MOTIVATION CARD -->

                <div class="motivation-card">

                    <div class="motivation-icon">🌷</div>

                    <h2>You're Doing Amazing!</h2>

                    <blockquote>
                        "{{ $randomQuote }}"
                    </blockquote>

                    <p class="motivation-footer">
                        Keep writing, keep growing! 💜
                    </p>

                </div>

            </div>

        </section>

    </main>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // My Writings dropdown

    const toggle = document.getElementById('writingToggle');
    const submenu = document.getElementById('writingSubmenu');
    const arrow = document.getElementById('writingArrow');

    toggle.addEventListener('click', function () {

        const open = submenu.hidden;

        submenu.hidden = !open;

        toggle.setAttribute('aria-expanded', String(open));

        arrow.textContent = open ? '⌄' : '›';

    });

    // Mobile sidebar

    const mobileToggle = document.getElementById('mobileMenuToggle');
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');

    function closeMobileMenu() {
        sidebar.classList.remove('mobile-open');
        overlay.classList.remove('show');
        mobileToggle.setAttribute('aria-expanded', 'false');
    }

    mobileToggle.addEventListener('click', function () {

        const isOpen = sidebar.classList.toggle('mobile-open');

        overlay.classList.toggle('show', isOpen);

        mobileToggle.setAttribute('aria-expanded', String(isOpen));

    });

    overlay.addEventListener('click', closeMobileMenu);

    // Close menu after selecting a navigation link

    sidebar.querySelectorAll('.nav-link, .submenu a').forEach(function (link) {

        link.addEventListener('click', closeMobileMenu);

    });

    // Peer Feedback chart

    const chartElement = document.getElementById('peerChart');

    if (chartElement && typeof Chart !== 'undefined') {

        new Chart(chartElement, {

            type: 'bar',

            data: {

                labels: [
                    'Idea Development',
                    'Writing Clarity',
                    'Paragraph Organisation'
                ],

                datasets: [{

                    label: 'Average Peer Score',

                    data: [
                        {{ $ideaAverage !== null ? round($ideaAverage, 1) : 'null' }},
                        {{ $clarityAverage !== null ? round($clarityAverage, 1) : 'null' }},
                        {{ $organisationAverage !== null ? round($organisationAverage, 1) : 'null' }}
                    ],

                    backgroundColor: [
                        '#a78bfa',
                        '#c4b5fd',
                        '#e9a8ee'
                    ],

                    borderRadius: 10,
                    barThickness: 55

                }]

            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                scales: {

                    y: {
                        beginAtZero: true,
                        max: 10,

                        ticks: {
                            stepSize: 2
                        }
                    }

                },

                plugins: {

                    legend: {
                        display: false
                    }

                }

            }

        });

    }

});
</script>

</body>
</html>
