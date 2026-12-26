
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peer Feedback | WriteSmart</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * { box-sizing: border-box; }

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

        .sidebar {
            width: 205px;
            flex: 0 0 205px;
            min-height: 100vh;
            padding: 15px 0;
            background: linear-gradient(180deg,#625cff 0%,#a84af5 65%,#d65df4 100%);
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

        .nav-link, .nav-button {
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

        .nav-link:hover, .nav-button:hover {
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

        /* LOGOUT - SAME AS SUBMIT WRITING */

        .logout {
            margin-top: auto;
            padding: 0;
        }

        .logout-form {
            margin-top: auto;
        }

        .logout button {
            display: flex;
            align-items: center;
            gap: 12px;
            width: 100%;
            padding: 12px 20px;
            background: transparent;
            border: 0;
            color: white;
            font-family: Arial, Helvetica, sans-serif;
            font-size: 14px;
            font-weight: normal;
            cursor: pointer;
            text-align: left;
        }

        .logout button:hover {
            background: rgba(255,255,255,.13);
        }

        .logout button svg {
            width: 17px;
            height: 17px;
            flex-shrink: 0;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 26px 28px 45px 14px;
            background-image:
                linear-gradient(rgba(245,228,255,.62),rgba(245,228,255,.72)),
                url('{{ asset('images/feedback.bg.png') }}');
            background-size: cover;
            background-position: center;
        }

        .top {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 38px;
        }

        /* PROFILE */

        .profile {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            color: #171323;
            text-decoration: none;
            cursor: pointer;
        }

        .profile:hover {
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
        }

        .summary {
            display: grid;
            grid-template-columns: repeat(3,minmax(0,1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .summary-card {
            background: rgba(255,255,255,.91);
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 18px rgba(74,31,106,.08);
            border: 1px solid rgba(175,131,211,.2);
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

        .panel {
            background: rgba(255,255,255,.94);
            padding: 25px;
            border-radius: 17px;
            box-shadow: 0 8px 24px rgba(74,31,106,.1);
        }

        .panel-title {
            margin: 0 0 20px;
            font-size: 20px;
            color: #382050;
        }

        .task {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            padding: 18px;
            border: 1px solid #e9ddf4;
            border-radius: 13px;
            margin-bottom: 12px;
            background: #fcf9ff;
        }

        .task h3 {
            margin: 0 0 7px;
            font-size: 16px;
            color: #3b2254;
        }

        .task p {
            margin: 4px 0;
            color: #766781;
            font-size: 13px;
        }

        .task-right {
            display: flex;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .pill {
            display: inline-block;
            border-radius: 999px;
            padding: 7px 13px;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .pill.pending {
            background: #fff0c5;
            color: #986400;
        }

        .pill.submitted {
            background: #dcf7e5;
            color: #267547;
        }

        .action {
            display: inline-block;
            background: #782ed4;
            color: white;
            padding: 10px 16px;
            border-radius: 22px;
            font-size: 13px;
            font-weight: bold;
            text-decoration: none;
            white-space: nowrap;
        }

        .action:hover {
            background: #5e20ad;
        }

        .done {
            color: #48785c;
            font-size: 13px;
            font-weight: bold;
        }

        .empty {
            text-align: center;
            padding: 50px 15px;
            color: #75647e;
        }

        .empty .emoji {
            font-size: 42px;
            margin-bottom: 12px;
        }

        .alert {
            margin-bottom: 18px;
            padding: 12px 16px;
            border-radius: 10px;
            background: #e1f8e8;
            color: #256b41;
        }

        .pagination {
            margin-top: 20px;
        }

        @media(max-width: 850px) {
            .summary {
                grid-template-columns: 1fr;
            }

            .task {
                align-items: flex-start;
                flex-direction: column;
            }

            .task-right {
                justify-content: flex-start;
            }
        }

        @media(max-width: 600px) {
            .sidebar {
                width: 65px;
                flex-basis: 65px;
            }

            .logo {
                width: 48px;
                height: 48px;
            }

            .nav-link, .nav-button {
                justify-content: center;
                padding: 14px 5px;
            }

            .nav-text, .arrow {
                display: none;
            }

            .submenu {
                padding: 8px 4px;
                text-align: center;
            }

            .submenu a {
                font-size: 10px;
            }

            .logout {
                padding: 0;
            }

            .logout button {
                justify-content: center;
                padding: 12px 5px;
            }

            .main {
                padding: 22px 12px;
            }

            .heading h1 {
                font-size: 25px;
            }

            .panel {
                padding: 16px;
            }
        }
    </style>
</head>

<body>

<div class="layout">

    <aside class="sidebar">

        <img class="logo"
             src="{{ asset('images/logo.png') }}"
             alt="WriteSmart logo">

        <nav>

            <a class="nav-link" href="{{ route('dashboard') }}">
                <span class="nav-icon">▦</span>
                <span class="nav-text">Dashboard</span>
            </a>

            <button type="button"
                    class="nav-button"
                    id="writingToggle"
                    aria-expanded="false"
                    aria-controls="writingSubmenu">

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

            <a class="nav-link active"
               href="{{ route('feedback.index') }}">

                <span class="nav-icon">◼</span>
                <span class="nav-text">Feedback</span>

            </a>

            <a class="nav-link" href="{{ url('/analytics') }}">

                <span class="nav-icon">▥</span>
                <span class="nav-text">Analytics</span>

            </a>

        </nav>

        <!-- LOGOUT -->

        <div class="logout">

            <form method="POST" action="{{ route('logout') }}" class="logout-form">
                @csrf

                <button type="submit">

                    <svg viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <path d="M16 17l5-5-5-5"/>
                        <path d="M21 12H9"/>

                    </svg>

                    <span class="nav-text">Log out</span>

                </button>

            </form>

        </div>

    </aside>

    <main class="main">

        <!-- CLICKABLE PROFILE -->

        <header class="top">

            <a href="{{ route('profile.edit') }}" class="profile">

                <span>{{ Auth::user()->name ?? 'Student' }}</span>

                <span class="user-icon" aria-hidden="true">

                    <svg viewBox="0 0 24 24"
                         fill="none"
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

        <section class="heading">

            <h1>Peer Feedback</h1>

            <p>
                Review your classmates' writing and help them improve their ideas, clarity and organisation.
            </p>

        </section>

        @if(session('success'))
            <div class="alert">
                {{ session('success') }}
            </div>
        @endif

        @php
            $completedCount = $assignments->getCollection()->filter(fn ($item) => $item->feedback !== null)->count();
            $pendingCount = $assignments->count() - $completedCount;
        @endphp

        <section class="summary">

            <div class="summary-card">
                <strong>{{ $assignments->total() }}</strong>
                <span>Total Assigned Reviews</span>
            </div>

            <div class="summary-card">
                <strong>{{ $pendingCount }}</strong>
                <span>Pending on This Page</span>
            </div>

            <div class="summary-card">
                <strong>{{ $completedCount }}</strong>
                <span>Completed on This Page</span>
            </div>

        </section>

        <section class="panel">

            <h2 class="panel-title">My Review Tasks</h2>

            @forelse($assignments as $assignment)

                <article class="task">

                    <div>

                        <h3>
                            {{ $assignment->writing?->title ?? 'Untitled Writing' }}
                        </h3>

                        <p>
                            Writer: {{ $assignment->writing?->user?->name ?? 'Unknown student' }}
                        </p>

                        <p>
                            Type: {{ ucfirst($assignment->writing?->type ?? 'Writing') }}
                            · Assigned: {{ $assignment->created_at?->format('d M Y') }}
                        </p>

                    </div>

                    <div class="task-right">

                        @if($assignment->feedback)

                            <span class="pill submitted">
                                Submitted
                            </span>

                            <span class="done">
                                ✓ Review completed
                            </span>

                        @else

                            <span class="pill pending">
                                Pending
                            </span>

                            <a class="action"
                               href="{{ route('feedback.create', $assignment) }}">

                                Start Review

                            </a>

                        @endif

                    </div>

                </article>

            @empty

                <div class="empty">

                    <div class="emoji">📝</div>

                    <h3>No review tasks assigned yet</h3>

                    <p>
                        When a classmate's writing is assigned to you, it will appear here.
                    </p>

                </div>

            @endforelse

            <div class="pagination">
                {{ $assignments->links() }}
            </div>

        </section>

    </main>

</div>

<script>

    document.addEventListener('DOMContentLoaded', function () {

        const toggle = document.getElementById('writingToggle');
        const submenu = document.getElementById('writingSubmenu');
        const arrow = document.getElementById('writingArrow');

        toggle.addEventListener('click', function () {

            const open = submenu.hidden;

            submenu.hidden = !open;

            toggle.setAttribute('aria-expanded', String(open));

            arrow.textContent = open ? '⌄' : '›';

        });

    });

</script>

</body>
</html>
