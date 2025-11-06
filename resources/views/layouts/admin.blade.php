<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', sans-serif;
            overflow-x: hidden;
        }

        .sidebar {
            width: 250px;
            height: 100vh;
            background: linear-gradient(180deg, #198754 0%, #146c43 100%);
            position: fixed;
            top: 0;
            left: 0;
            color: #fff;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            transition: width 0.3s;
        }

        .sidebar .nav-link {
            color: #fff;
            font-weight: 500;
            padding: 12px 20px;
            border-radius: 10px;
            margin: 4px 10px;
        }

        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
        }

        .sidebar-footer {
            padding: 20px;
            text-align: center;
        }

        .content {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
            background-color: #f1f3f5;
        }

        .card {
            border-radius: 15px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <div class="sidebar d-flex flex-column justify-content-between">
        <div>
            <div class="p-4 text-center border-bottom border-light">
                <h4 class="fw-bold mb-0">🏫 Admin Panel</h4>
            </div>

            <ul class="nav flex-column mt-3">
                <li><a href="{{ route('admin.dashboard') }}"
                        class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}"><i
                            class="bi bi-house"></i> Dashboard</a></li>
                <li><a href="{{ route('admin.students.index') }}"
                        class="nav-link {{ request()->is('admin/students*') ? 'active' : '' }}"><i
                            class="bi bi-people"></i> Students</a></li>
                <li><a href="{{ route('admin.teachers.index') }}"
                        class="nav-link {{ request()->is('admin/teachers*') ? 'active' : '' }}"><i
                            class="bi bi-person-badge"></i> Teachers</a></li>
                <li><a href="{{ route('admin.subjects.index') }}"
                        class="nav-link {{ request()->is('admin/subjects*') ? 'active' : '' }}"><i
                            class="bi bi-journal-bookmark"></i> Subjects</a></li>
                <li><a href="{{ route('admin.exams.index') }}"
                        class="nav-link {{ request()->is('admin/exams*') ? 'active' : '' }}"><i
                            class="bi bi-calendar-event"></i> Exams</a></li>
                <li><a href="{{ route('admin.marks.index') }}"
                        class="nav-link {{ request()->is('admin/marks*') ? 'active' : '' }}"><i
                            class="bi bi-bar-chart-line"></i> Marks</a></li>
                <li><a href="{{ route('admin.attendance.index') }}"
                        class="nav-link {{ request()->is('admin/attendance*') ? 'active' : '' }}"><i
                            class="bi bi-clipboard-check"></i> Attendance</a></li>
            </ul>
        </div>

        <div class="sidebar-footer border-top border-light">
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                class="btn btn-light btn-sm w-100 fw-semibold">
                <i class="bi bi-box-arrow-right"></i> Logout
            </a>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>

    <div class="content">
        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>