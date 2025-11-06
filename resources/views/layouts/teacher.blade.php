<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Teacher Dashboard | SchoolMS')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            display: flex;
            min-height: 100vh;
            margin: 0;
        }

        .sidebar {
            width: 250px;
            background-color: #198754;
            color: white;
            padding: 20px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            overflow-y: auto;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: bold;
        }

        .sidebar a {
            text-decoration: none;
            color: white;
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
            transition: background-color 0.3s, transform 0.2s;
        }

        .sidebar a:hover {
            background-color: rgba(255, 255, 255, 0.25);
            transform: translateX(5px);
        }

        .sidebar a.active {
            background-color: #ffffff;
            color: #198754;
            font-weight: 600;
        }

        .sidebar button {
            margin-top: 15px;
        }

        .content {
            margin-left: 270px;
            padding: 30px;
            width: calc(100% - 270px);
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                height: auto;
            }

            .content {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h4>👨‍🏫 Teacher Panel</h4>

        <a href="{{ route('teacher.dashboard') }}"
            class="{{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
        <a href="{{ route('teacher.subjects') }}"
            class="{{ request()->routeIs('teacher.subjects') ? 'active' : '' }}">📚 My Subjects</a>
        <a href="{{ route('teacher.students') }}"
            class="{{ request()->routeIs('teacher.students') ? 'active' : '' }}">👩‍🎓 My Students</a>
        <a href="{{ route('teacher.marks') }}" class="{{ request()->routeIs('teacher.marks') ? 'active' : '' }}">🧾
            Enter Marks</a>
        <a href="{{ route('teacher.attendance') }}"
            class="{{ request()->routeIs('teacher.attendance') ? 'active' : '' }}">📅 Attendance</a>

        <form action="{{ route('logout') }}" method="POST" class="mt-4">
            @csrf
            <button type="submit" class="btn btn-light w-100 fw-bold text-start ps-3">
                🚪 Logout
            </button>
        </form>
    </div>

    <div class="content">
        @yield('content')
    </div>

</body>

</html>