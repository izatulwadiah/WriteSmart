
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Class Analytics | WriteSmart</title>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #171525;
            background: #c3c5fc;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */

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
            color: white;
            display: flex;
            flex-direction: column;
            padding: 20px 0;
            box-shadow: 2px 0 8px #5a47a72b;
            position: relative;
            z-index: 2;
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
            background: white;
            color: #7053e8;
            border-radius: 0 24px 24px 0;
            font-weight: bold;
        }

        .nav-icon {
            width: 20px;
            font-size: 19px;
            text-align: center;
        }

        .logout {
            margin-top: auto;
        }

        /* MAIN CONTENT + BACKGROUND IMAGE */

        
.main {
    flex: 1;
    min-width: 0;
    min-height: 100vh;
    padding: 34px 36px 60px;
    position: relative;

    background-color: #dfe0ff;
    background-image: url('{{ asset("images/analyticTC.bg.png") }}');
    background-size: cover;
    background-position: center;
    background-repeat: no-repeat;
}

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            margin-bottom: 28px;
        }

        .page-title {
            font-size: 23px;
            font-weight: 800;
            margin: 0;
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

        /* ANALYTICS LAYOUT */

        .analytics-grid {
            display: grid;
            grid-template-columns:
                minmax(0, 2fr)
                minmax(230px, 1fr);
            gap: 20px;
            align-items: start;
        }

        .left-column,
        .right-column {
            display: flex;
            flex-direction: column;
            gap: 20px;
            min-width: 0;
        }

        /* STATISTIC CARDS */

        .stats {
            display: grid;
            grid-template-columns:
                repeat(2, minmax(0, 1fr));
            gap: 18px;
        }

        .stat-card {
            background: #ffffff;
            min-height: 165px;
            border-radius: 7px;
            box-shadow: 0 3px 3px #00000022;
            border-bottom: 7px solid #23baff;
            padding: 18px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .stat-card.orange {
            border-bottom-color: #ff8328;
        }

        .stat-icon {
            width: 58px;
            height: 48px;
            display: flex;
            justify-content: center;
            align-items: center;
            background: #20b7f5;
            border-radius: 5px;
            font-size: 30px;
            margin-bottom: 9px;
        }

        .stat-card.orange .stat-icon {
            background: #ff8328;
        }

        .stat-label {
            font-size: 14px;
            font-weight: bold;
            text-align: center;
        }

        .stat-value {
            font-size: 43px;
            font-weight: 800;
            font-style: italic;
            margin-top: 4px;
        }

        /* MOST ACTIVE CLASS */

        .most-active-card {
            background: #70dd4c;
            border-radius: 7px;
            padding: 20px;
            min-height: 165px;
            box-shadow: 0 3px 3px #00000022;
            text-align: center;
        }

        .side-heading {
            font-size: 17px;
            font-weight: 800;
            margin: 0 0 16px;
        }

        .most-active-name {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 8px;
        }

        .most-active-detail {
            font-size: 13px;
            line-height: 1.7;
        }

        /* ACTIVE STUDENTS */

        .active-list-card {
            background: #fff36b;
            border-radius: 7px;
            padding: 20px;
            box-shadow: 0 3px 3px #00000022;
        }

        .student-list {
            display: flex;
            flex-direction: column;
            gap: 13px;
            max-height: 370px;
            overflow-y: auto;
        }

        .student-name {
            font-size: 14px;
            font-weight: bold;
            margin: 0 0 3px;
        }

        .student-info {
            font-size: 12px;
            color: #28212a;
        }

        .student-item:nth-child(4n+1) .student-name {
            color: #198c16;
        }

        .student-item:nth-child(4n+2) .student-name {
            color: #1754c9;
        }

        .student-item:nth-child(4n+3) .student-name {
            color: #a321c9;
        }

        .student-item:nth-child(4n+4) .student-name {
            color: #ed5527;
        }

        /* BAR CHART */

        .chart-card {
            background: white;
            border-radius: 7px;
            padding: 22px;
            box-shadow: 0 3px 3px #00000022;
            min-height: 350px;
        }

        .chart-title {
            font-size: 16px;
            font-weight: bold;
            margin: 0 0 20px;
        }

        .chart-wrapper {
            position: relative;
            height: 290px;
            width: 100%;
        }

        .chart-note {
            font-size: 11px;
            color: #666;
            margin-top: 14px;
            line-height: 1.5;
        }

        /* RESPONSIVE */

        @media (max-width: 1100px) {
            .analytics-grid {
                grid-template-columns: 1fr;
            }

            .right-column {
                display: grid;
                grid-template-columns:
                    repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .sidebar {
                width: 155px;
            }

            .main {
                padding: 22px 16px;
            }

            .stats {
                gap: 10px;
            }

            .stat-card {
                padding: 12px;
            }

            .stat-value {
                font-size: 32px;
            }

            .right-column {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .layout {
                display: block;
            }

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

            .nav-link {
                padding: 11px 16px;
            }

            .main {
                padding: 20px 12px;
                min-height: 100vh;
            }

            .page-title {
                font-size: 18px;
            }

            .profile {
                font-size: 11px;
            }

            .chart-card {
                padding: 12px;
            }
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
            class="nav-link"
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
            class="nav-link active"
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

            <h1 class="page-title">
                Class Analytics
            </h1>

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

        <!-- ANALYTICS GRID -->
        <div class="analytics-grid">

            <!-- LEFT COLUMN -->
            <div class="left-column">

                <!-- STATISTICS -->
                <section class="stats">

                    <!-- TOTAL CLASSES -->
                    <div class="stat-card">

                        <div class="stat-icon">🏫</div>

                        <div class="stat-label">
                            Total Classes
                        </div>

                        <div class="stat-value">
                            {{ $totalClasses }}
                        </div>

                    </div>

                    <!-- ACTIVE STUDENTS -->
                    <div class="stat-card orange">

                        <div class="stat-icon">👥</div>

                        <div class="stat-label">
                            Active Students
                        </div>

                        <div class="stat-value">
                            {{ $activeStudents }}
                        </div>

                    </div>

                </section>

                <!-- BAR CHART -->
                <section class="chart-card">

                    <h2 class="chart-title">
                        Student Participation
                    </h2>

                    <div class="chart-wrapper">
                        <canvas id="classChart"></canvas>
                    </div>

                    <p class="chart-note">
                        Active students are students who have
                        submitted at least one writing.
                    </p>

                </section>

            </div>

            <!-- RIGHT COLUMN -->
            <div class="right-column">

                <!-- MOST ACTIVE CLASS -->
                <section class="most-active-card">

                    <h2 class="side-heading">
                        Most Active Class
                    </h2>

                    @if($mostActiveClass)

                        <div class="most-active-name">
                            🔥 {{ $mostActiveClass->code }}
                        </div>

                        <div class="most-active-detail">
                            {{ $mostActiveClass->name }}
                        </div>

                        <div class="most-active-detail">
                            {{ $mostActiveClass->active_students }}
                            active students
                        </div>

                    @else

                        <p class="most-active-detail">
                            No active class yet.
                        </p>

                    @endif

                </section>

                <!-- ACTIVE STUDENTS LIST -->
                <section class="active-list-card">

                    <h2 class="side-heading">
                        Active Students
                    </h2>

                    <div class="student-list">

                        @forelse($activeStudentsList as $student)

                            <div class="student-item">

                                <p class="student-name">
                                    {{ $student->name }}
                                </p>

                                <div class="student-info">
                                    ({{ $student->writings_count }}
                                    writings)
                                    —
                                    {{ $student->schoolClass?->code ?? 'N/A' }}
                                </div>

                            </div>

                        @empty

                            <p class="student-info">
                                No active students yet.
                            </p>

                        @endforelse

                    </div>

                </section>

            </div>

        </div>

    </main>

</div>

<!-- CHART JS -->
<script>
    const chartLabels = @json($chartLabels);
    const chartTotalStudents = @json($chartTotalStudents);
    const chartActiveStudents = @json($chartActiveStudents);

    const ctx = document.getElementById('classChart');

    new Chart(ctx, {
        type: 'bar',

        data: {
            labels: chartLabels,

            datasets: [
                {
                    label: 'Total Students',
                    data: chartTotalStudents,
                    backgroundColor: '#1683FF',
                    borderRadius: 10,
                    maxBarThickness: 30
                },
                {
                    label: 'Active Students',
                    data: chartActiveStudents,
                    backgroundColor: '#FF22D6',
                    borderRadius: 10,
                    maxBarThickness: 30
                }
            ]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        boxWidth: 12,
                        font: {
                            size: 11,
                            weight: 'bold'
                        }
                    }
                }
            },

            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                },

                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>

</body>
</html>
