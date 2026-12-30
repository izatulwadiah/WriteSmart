
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Dashboard | WriteSmart</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @php
        // Dashboard metrics are based on actual peer feedback, not writings.status.
        $dashboardWritings = \App\Models\Writing::query()
            ->where('user_id', auth()->id())
            ->with(['peerFeedbackAssignments.feedback'])
            ->latest()
            ->get();

        $totalSubmissions = $dashboardWritings->count();

        $pendingSubmissions = $dashboardWritings->filter(function ($writing) {
            return ! $writing->peerFeedbackAssignments->contains(
                fn ($assignment) => $assignment->feedback !== null
            );
        })->count();

        $receivedFeedback = $dashboardWritings
            ->flatMap(fn ($writing) => $writing->peerFeedbackAssignments)
            ->pluck('feedback')
            ->filter();

        $averageScore = $receivedFeedback->isNotEmpty()
            ? round($receivedFeedback->avg(function ($feedback) {
                return (
                    $feedback->idea_score +
                    $feedback->clarity_score +
                    $feedback->organisation_score
                ) / 3;
            }), 1)
            : null;

        $reviewsGiven = \App\Models\PeerFeedbackAssignment::query()
            ->where('reviewer_id', auth()->id())
            ->whereHas('feedback')
            ->count();

        $recentWritings = $dashboardWritings->take(5);
    @endphp

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #ead0f8;
            min-height: 100vh;
            color: #171323;
        }

        .dashboard-container {
            display: flex;
            min-height: 100vh;
            gap: 10px;
        }

        /* SIDEBAR */

        .sidebar {
            width: 205px;
            min-width: 205px;
            min-height: 100vh;
            background: linear-gradient(
                180deg,
                #625cff 0%,
                #a84af5 65%,
                #d65df4 100%
            );
            border-radius: 0 12px 12px 0;
            box-shadow: 2px 3px 8px rgba(67, 35, 120, 0.2);
            display: flex;
            flex-direction: column;
            padding: 15px 0;
            color: white;
        }

        .sidebar-logo {
            width: 110px;
            height: 110px;
            margin: 0 auto 18px;
        }

        .sidebar-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .sidebar-menu {
            display: flex;
            flex-direction: column;
            gap: 5px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 17px;
            color: white;
            text-decoration: none;
            font-size: 15px;
            transition: 0.2s;
            border-radius: 0 25px 25px 0;
        }

        .menu-link:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        .menu-link.active {
            background: white;
            color: #7626db;
            font-weight: bold;
        }

        .menu-icon {
            width: 20px;
            text-align: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        /* MY WRITINGS DROPDOWN */

        .menu-toggle {
            width: 100%;
            border: none;
            background: transparent;
            cursor: pointer;
            font-family: inherit;
            text-align: left;
        }

        .menu-toggle .arrow {
            margin-left: auto;
            font-size: 18px;
            transition: none;
        }

        .menu-toggle.open .arrow {
            transform: none;
        }

        .submenu {
            display: flex;
            flex-direction: column;
            padding: 10px 12px 12px 48px;
            gap: 2px;
            background: rgba(255, 255, 255, 0.22);
            border-radius: 0 0 18px 0;
            backdrop-filter: blur(5px);
        }

        .submenu[hidden] {
            display: none !important;
        }

        .submenu a {
            color: white;
            text-decoration: none;
            font-size: 14px;
            padding: 9px 0;
        }

        .submenu a:hover {
            text-decoration: underline;
        }

        /* LOGOUT - MATCH SUBMIT WRITING */

        .logout-section {
            margin-top: auto;
            padding: 0;
        }

        .logout-button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 20px;
            background: transparent;
            border: none;
            color: white;
            font-family: Arial, sans-serif;
            font-size: 14px;
            font-weight: normal;
            cursor: pointer;
            text-align: left;
        }

        .logout-button:hover {
            background: rgba(255, 255, 255, 0.13);
        }

        .logout-button svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        /* MAIN CONTENT */

        .main-content {
            flex: 1;
            min-width: 0;
            padding: 25px 25px 30px 10px;
        }

        /* TOP HEADER AND PROFILE */

        .top-header {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 10px;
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

        /* WELCOME */

        .welcome {
            margin-bottom: 18px;
        }

        .welcome h2 {
            font-size: 21px;
            font-style: italic;
            margin-bottom: 5px;
        }

        .welcome p {
            font-size: 15px;
            color: #51475d;
        }

        /* SECTION HEADINGS */

        .section-title {
            font-size: 19px;
            font-weight: 700;
            margin-bottom: 17px;
        }

        /* SUMMARY CARDS */

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            min-height: 105px;
            border-radius: 7px;
            padding: 15px 10px 12px;
            text-align: center;
            position: relative;
            box-shadow: 0 2px 4px rgba(50, 20, 90, 0.08);
            border-bottom: 5px solid #80d85b;
        }

        .stat-card:nth-child(2) {
            border-bottom-color: #ffbf19;
        }

        .stat-card:nth-child(3) {
            border-bottom-color: #52b8f3;
        }

        .stat-card:nth-child(4) {
            border-bottom-color: #7624d9;
        }

        .stat-icon {
            position: absolute;
            top: -7px;
            left: 8px;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
        }

        .icon-green {
            background: #85db60;
        }

        .icon-yellow {
            background: #ffcb32;
        }

        .icon-blue {
            background: #42aaf0;
        }

        .icon-purple {
            background: #7926d9;
            color: white;
        }

        .stat-number {
            font-size: 30px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            line-height: 1.4;
        }

        /* RECENT SUBMISSIONS */

        .recent-section {
            margin-top: 5px;
        }

        .recent-table-container {
            background: white;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(50, 20, 90, 0.08);
            overflow-x: auto;
        }

        .recent-table {
            width: 100%;
            border-collapse: collapse;
            min-width: 520px;
        }

        .recent-table th {
            font-size: 14px;
            font-weight: 600;
            padding: 12px 8px;
            text-align: center;
            border-bottom: 1px solid #ddd;
        }

        .recent-table td {
            padding: 12px 8px;
            font-size: 14px;
            text-align: center;
            border-bottom: 7px solid white;
            background: #d9d9d9;
        }

        .recent-table td:first-child {
            border-radius: 10px 0 0 10px;
        }

        .recent-table td:last-child {
            border-radius: 0 10px 10px 0;
        }

        .writing-info {
            display: flex;
            align-items: center;
            gap: 10px;
            text-align: left;
        }

        .writing-avatar {
            width: 38px;
            height: 38px;
            min-width: 38px;
            border-radius: 50%;
            background: #f3e6d9;
            border: 1px solid #aaa;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 21px;
        }

        .writing-title {
            font-size: 13px;
            font-weight: bold;
            font-style: italic;
            margin-bottom: 3px;
        }

        .writing-date {
            font-size: 12px;
            color: #666;
        }

        .status {
            display: inline-block;
            min-width: 75px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .reviewed {
            background: #7bd957;
            color: #164d0b;
        }

        .pending {
            background: #ffc928;
            color: #674400;
        }

        .view-button {
            display: inline-block;
            min-width: 75px;
            padding: 6px 14px;
            background: #7524d9;
            color: white;
            border-radius: 20px;
            text-decoration: none;
            font-size: 13px;
            transition: 0.2s;
        }

        .view-button:hover {
            background: #5114a5;
        }

        /* RESPONSIVE */

        @media (max-width: 900px) {
            .sidebar {
                width: 175px;
                min-width: 175px;
            }

            .main-content {
                padding-right: 15px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        /* MOBILE MENU BUTTON - HIDDEN ON TABLET AND DESKTOP */
        .mobile-menu-button {
            display: none;
        }

        .sidebar-overlay {
            display: none;
        }

        @media (max-width: 600px) {
            .dashboard-container {
                display: block;
                min-height: 100vh;
                gap: 0;
            }

            .sidebar {
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                z-index: 1001;
                width: 240px;
                min-width: 240px;
                min-height: 100vh;
                align-items: stretch;
                border-radius: 0 12px 12px 0;
                transform: translateX(-105%);
                transition: transform 0.25s ease;
                overflow-y: auto;
            }

            .sidebar.mobile-open {
                transform: translateX(0);
            }

            .sidebar-logo {
                width: 90px;
                height: 90px;
            }

            .menu-link {
                justify-content: flex-start;
                padding: 14px 17px;
            }

            .menu-link span:not(.menu-icon) {
                display: inline;
            }

            .menu-toggle .arrow {
                display: inline;
            }

            .submenu {
                padding: 10px 12px 12px 48px;
                align-items: flex-start;
            }

            .submenu a {
                font-size: 14px;
                text-align: left;
                padding: 9px 0;
            }

            .logout-button span {
                display: inline;
            }

            .logout-button {
                justify-content: flex-start;
                padding: 12px 20px;
            }

            .logout-section {
                width: 100%;
                padding: 0;
            }

            .main-content {
                width: 100%;
                min-width: 0;
                padding: 18px 14px 25px;
            }

            .mobile-menu-button {
                display: inline-flex;
                position: fixed;
                top: 13px;
                left: 13px;
                z-index: 1002;
                width: 40px;
                height: 40px;
                align-items: center;
                justify-content: center;
                border: 0;
                border-radius: 10px;
                background: #7524d9;
                color: #fff;
                font-size: 24px;
                line-height: 1;
                box-shadow: 0 2px 8px rgba(50, 20, 90, 0.2);
                cursor: pointer;
            }

            .sidebar-overlay.active {
                display: block;
                position: fixed;
                inset: 0;
                z-index: 1000;
                width: 100%;
                height: 100%;
                border: 0;
                background: rgba(20, 10, 35, 0.42);
            }

            .top-header {
                justify-content: flex-end;
                min-height: 40px;
                margin-bottom: 22px;
                padding-left: 48px;
            }

            .welcome h2 {
                font-size: 19px;
            }

            .welcome p {
                font-size: 13px;
            }

            .section-title {
                font-size: 17px;
                margin-bottom: 14px;
            }

            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                margin-bottom: 25px;
            }

            .stat-card {
                min-height: 105px;
                padding: 18px 8px 12px;
            }

            .stat-number {
                font-size: 25px;
            }

            .stat-label {
                font-size: 12px;
            }

            .recent-table-container {
                width: 100%;
                padding: 10px;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }

            .recent-table {
                min-width: 520px;
            }
        }

        .empty-submissions {
            text-align: center;
            padding: 35px 15px !important;
            background: #f8f3fc !important;
            color: #675772;
            border-radius: 8px !important;
        }

        .empty-submissions a {
            color: #7524d9;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="dashboard-container">

    <button type="button" class="sidebar-overlay" id="sidebarOverlay"
            aria-label="Close navigation menu" tabindex="-1"></button>

    <!-- SIDEBAR -->

    <aside class="sidebar" id="dashboardSidebar">

        <div class="sidebar-logo">
            <img src="{{ asset('images/logo.png') }}" alt="WriteSmart Logo">
        </div>

        <nav class="sidebar-menu">

            <!-- DASHBOARD -->

            <a href="{{ route('dashboard') }}" class="menu-link active">
                <span class="menu-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <!-- MY WRITINGS -->

            <button
                type="button"
                class="menu-link menu-toggle"
                id="myWritingsToggle"
                aria-expanded="false"
                aria-controls="myWritingsSubmenu">

                <span class="menu-icon">✎</span>
                <span>My Writings</span>
                <span class="arrow" id="writingArrow">›</span>

            </button>

            <!-- SUBMENU -->

            <div class="submenu" id="myWritingsSubmenu" hidden>

                <a href="{{ route('writing.create') }}">
                    Submit Writing
                </a>

                <a href="{{ route('writing.index') }}">
                    View Writings
                </a>

            </div>

            <!-- FEEDBACK -->

            <a href="{{ route('feedback.index') }}" class="menu-link">
                <span class="menu-icon">◼</span>
                <span>Feedback</span>
            </a>

            <!-- ANALYTICS -->

            <a href="{{ url('/analytics') }}" class="menu-link">
                <span class="menu-icon">▥</span>
                <span>Analytics</span>
            </a>

        </nav>

        <!-- LOGOUT -->

        <div class="logout-section">

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit" class="logout-button">

                    <svg viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round" stroke-linejoin="round">

                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <path d="M16 17l5-5-5-5"/>
                        <path d="M21 12H9"/>

                    </svg>

                    <span>Log out</span>

                </button>

            </form>

        </div>

    </aside>

    <!-- MAIN CONTENT -->

    <main class="main-content">

        <button type="button" class="mobile-menu-button" id="mobileMenuButton"
                aria-label="Open navigation menu" aria-controls="dashboardSidebar"
                aria-expanded="false">
            &#9776;
        </button>

        <!-- CLICKABLE PROFILE -->

        <header class="top-header">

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

        <!-- WELCOME -->

        <section class="welcome">

            <h2>
                Hey there, {{ Auth::user()->name ?? 'Student' }}!
            </h2>

            <p>
                Welcome back! See your writing progress
            </p>

        </section>

        <!-- STUDENT DASHBOARD -->

        <section>

            <h3 class="section-title">
                Student Dashboard
            </h3>

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-icon icon-green">✎</div>
                    <div class="stat-number">{{ $totalSubmissions }}</div>
                    <div class="stat-label">Submissions</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-yellow">🔔</div>
                    <div class="stat-number">{{ $pendingSubmissions }}</div>
                    <div class="stat-label">Pending<br>Feedback</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-blue">🏅</div>
                    <div class="stat-number">
                        {{ $averageScore !== null ? number_format($averageScore, 1) . '/10' : '—' }}
                    </div>
                    <div class="stat-label">Average Score</div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-purple">♧</div>
                    <div class="stat-number">{{ $reviewsGiven }}</div>
                    <div class="stat-label">Reviews Given</div>
                </div>

            </div>

        </section>

        <!-- RECENT SUBMISSIONS -->

        <section class="recent-section">

            <h3 class="section-title">
                Recent Submissions
            </h3>

            <div class="recent-table-container">

                <table class="recent-table">

                    <thead>
                        <tr>
                            <th>Type ↕</th>
                            <th>Status ↕</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($recentWritings as $writing)

                            @php
                                $isReviewed = $writing->peerFeedbackAssignments
                                    ->contains(fn ($assignment) => $assignment->feedback !== null);
                            @endphp

                            <tr>

                                <td>
                                    <div class="writing-info">

                                        <div class="writing-avatar">
                                            {{ strtolower((string) $writing->type) === 'essay' ? '📝' : '📖' }}
                                        </div>

                                        <div>
                                            <div class="writing-title">
                                                {{ ucfirst($writing->type) }}: {{ $writing->title }}
                                            </div>

                                            <div class="writing-date">
                                                Submitted {{ $writing->created_at->diffForHumans() }}
                                            </div>
                                        </div>

                                    </div>
                                </td>

                                <td>
                                    <span class="status {{ $isReviewed ? 'reviewed' : 'pending' }}">
                                        {{ $isReviewed ? 'Feedback Received' : 'Pending Review' }}
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('writing.index') }}" class="view-button">
                                        View
                                    </a>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="3" class="empty-submissions">
                                    No submissions yet.
                                    <a href="{{ route('writing.create') }}">
                                        Submit your first writing
                                    </a>.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </section>

    </main>

</div>

<!-- MY WRITINGS DROPDOWN SCRIPT -->

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const toggle = document.getElementById('myWritingsToggle');
        const submenu = document.getElementById('myWritingsSubmenu');
        const arrow = document.getElementById('writingArrow');

        const sidebar = document.getElementById('dashboardSidebar');
        const menuButton = document.getElementById('mobileMenuButton');
        const sidebarOverlay = document.getElementById('sidebarOverlay');

        function closeMobileMenu() {
            sidebar.classList.remove('mobile-open');
            sidebarOverlay.classList.remove('active');
            menuButton.setAttribute('aria-expanded', 'false');
            menuButton.setAttribute('aria-label', 'Open navigation menu');
        }

        function openMobileMenu() {
            sidebar.classList.add('mobile-open');
            sidebarOverlay.classList.add('active');
            menuButton.setAttribute('aria-expanded', 'true');
            menuButton.setAttribute('aria-label', 'Close navigation menu');
        }

        menuButton.addEventListener('click', function () {
            if (sidebar.classList.contains('mobile-open')) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });

        sidebarOverlay.addEventListener('click', closeMobileMenu);

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMobileMenu();
            }
        });

        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMobileMenu);
        });

        // Ensure submenu is closed when page first loads
        submenu.hidden = true;

        toggle.addEventListener('click', function () {

            submenu.hidden = !submenu.hidden;

            const isOpen = !submenu.hidden;

            toggle.setAttribute('aria-expanded', isOpen);
            toggle.classList.toggle('open', isOpen);

            arrow.textContent = isOpen ? '⌄' : '›';

        });

        // Temporary placeholder links
        document.querySelectorAll('.placeholder-link').forEach(function (link) {

            link.addEventListener('click', function (event) {

                if (this.getAttribute('href') === '#') {
                    event.preventDefault();
                }

            });

        });

    });
</script>

</body>
</html>
