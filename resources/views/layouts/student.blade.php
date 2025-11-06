<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            display: flex;
            min-height: 100vh;
            margin: 0;
            background-color: #f8f9fa;
        }
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: white;
            padding: 25px 15px;
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
        }
        .sidebar h4 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 25px;
        }
        .sidebar a {
            display: block;
            color: white;
            text-decoration: none;
            padding: 10px 15px;
            margin-bottom: 8px;
            border-radius: 6px;
        }
        .sidebar a.active, .sidebar a:hover {
            background-color: #1abc9c;
        }
        .main-content {
            margin-left: 250px;
            padding: 30px;
            width: calc(100% - 250px);
        }
        button.logout {
            width: 100%;
            margin-top: 20px;
        }
    </style>
</head>

<body>

    <div class="sidebar">
        <h4>🎓 Student Panel</h4>
        <a href="{{ route('student.dashboard') }}" class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">🏠 Dashboard</a>
        <a href="{{ route('student.subjects') }}" class="{{ request()->routeIs('student.subjects') ? 'active' : '' }}">📚 Subjects</a>
        <a href="{{ route('student.marks') }}" class="{{ request()->routeIs('student.marks') ? 'active' : '' }}">🧾 Marks</a>
        <a href="{{ route('student.attendance') }}" class="{{ request()->routeIs('student.attendance') ? 'active' : '' }}">📅 Attendance</a>
        <a href="{{ route('student.exams') }}" class="{{ request()->routeIs('student.exams') ? 'active' : '' }}">📝 Exams</a>

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-danger logout">🚪 Logout</button>
        </form>
    </div>

    <div class="main-content">
        @yield('content')
    </div>

</body>
</html>
