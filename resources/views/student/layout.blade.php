<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: "Poppins", sans-serif;
        }

        .sidebar {
            width: 230px;
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background: linear-gradient(180deg, #007bff, #0056b3);
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 20px 0;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 30px;
            font-weight: bold;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
            font-size: 15px;
            transition: 0.3s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            border-left: 5px solid #ffc107;
        }

        .logout-btn {
            background: #dc3545;
            color: #fff;
            text-align: center;
            margin: 20px;
            padding: 10px;
            border-radius: 6px;
            text-decoration: none;
            transition: 0.3s;
        }

        .logout-btn:hover {
            background: #bb2d3b;
        }

        .main-content {
            margin-left: 230px;
            padding: 30px;
        }

        .card {
            border: none;
            border-radius: 12px;
        }

        .table {
            border-radius: 10px;
            overflow: hidden;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <div>
            <h4>🎓 Student Panel</h4>
            <a href="{{ route('student.dashboard') }}"
                class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
            <a href="{{ route('student.subjects') }}"
                class="{{ request()->routeIs('student.subjects') ? 'active' : '' }}">📘 Subjects</a>
            <a href="{{ route('student.marks') }}" class="{{ request()->routeIs('student.marks') ? 'active' : '' }}">📊
                Marks</a>
            <a href="{{ route('student.attendance') }}"
                class="{{ request()->routeIs('student.attendance') ? 'active' : '' }}">📅 Attendance</a>
            <a href="{{ route('student.exams') }}" class="{{ request()->routeIs('student.exams') ? 'active' : '' }}">🧾
                Exams</a>
        </div>

        <div>
            <a href="{{ route('logout') }}"
                onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="logout-btn">🚪
                Logout</a>

            <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
                @csrf
            </form>
        </div>
    </div>

    <div class="main-content">
        @yield('content')
    </div>

</body>

</html>