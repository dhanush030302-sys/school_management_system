<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'School Management System')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        :root {
            --admin-theme: #198754;
            --admin-theme-dark: #157347;

            --teacher-theme: #0d6efd;
            --teacher-theme-dark: #0a58ca;

            --student-theme: #ffc107;
            --student-theme-dark: #e0a800;
        }

        body {
            background-color: #e7eaeeff;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            top: 70px;
            left: 0;
            width: 230px;
            min-height: calc(100vh - 70px);
            color: white;
            padding: 20px;
            overflow-y: auto;

            background-color: var(--admin-theme);
        }

        body.teacher .sidebar {
            background-color: var(--teacher-theme);
        }

        body.student .sidebar {
            background-color: var(--student-theme);
        }

        .sidebar h4 {
            text-align: center;
            font-weight: bold;
            margin-bottom: 1.5rem;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 5px;
            transition: background 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background-color: var(--admin-theme-dark);
        }

        body.teacher .sidebar a:hover,
        body.teacher .sidebar a.active {
            background-color: var(--teacher-theme-dark);
        }

        body.student .sidebar a:hover,
        body.student .sidebar a.active {
            background-color: var(--student-theme-dark);
        }

        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
            z-index: 1050;
        }

        .main-content {
            background-color: #f8f9fc;
            min-height: 100vh;
            padding: 90px 20px 20px 260px;
        }

        h2.fw-bold {
            color: var(--admin-theme) !important;
        }

        body.teacher h2.fw-bold {
            color: var(--teacher-theme) !important;
        }

        body.student h2.fw-bold {
            color: var(--student-theme) !important;
        }

        .card-header {
            background-color: var(--admin-theme) !important;
            color: #fff !important;
            font-weight: bold;
        }

        body.teacher .card-header {
            background-color: var(--teacher-theme) !important;
        }

        body.student .card-header {
            background-color: var(--student-theme) !important;
        }

        .btn-theme {
            background-color: var(--admin-theme) !important;
            color: #fff;
            border: none;
        }

        .btn-theme:hover {
            background-color: var(--admin-theme-dark) !important;
            color: #fff;
        }

        body.teacher .btn-theme {
            background-color: var(--teacher-theme) !important;
        }

        body.teacher .btn-theme:hover {
            background-color: var(--teacher-theme-dark) !important;
        }

        body.student .btn-theme {
            background-color: var(--student-theme) !important;
        }

        body.student .btn-theme:hover {
            background-color: var(--student-theme-dark) !important;
        }

        .table thead {
            background-color: var(--admin-theme) !important;
            color: #fff !important;
        }

        body.teacher .table thead {
            background-color: var(--teacher-theme) !important;
        }

        body.student .table thead {
            background-color: var(--student-theme) !important;
        }

        .table tbody tr:hover {
            background-color: rgba(25, 135, 84, 0.1) !important;
        }

        body.teacher .table tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.1) !important;
        }

        body.student .table tbody tr:hover {
            background-color: rgba(255, 193, 7, 0.1) !important;
        }

        select.form-select {
            appearance: none;
            -webkit-appearance: none;
            -moz-appearance: none;
            background-image: url("data:image/svg+xml;charset=UTF-8,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16' fill='%236c757d'%3E%3Cpath d='M2 5l6 6 6-6H2z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.75rem center;
            background-size: 16px 12px;
            padding-right: 2rem;
        }

        select.form-select option {
            color: #000;
            background-color: #fff;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                top: 0;
                min-height: auto;
            }

            .main-content {
                padding: 120px 10px 20px 10px;
            }
        }
    </style>

</head>

<body>

    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container-fluid px-4">
            <h4 class="mb-0 text-success fw-bold">🏫 SchoolMS</h4>
            <ul class="navbar-nav ms-auto">
                @auth
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle fw-semibold text-dark" href="#" id="userDropdown" role="button"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            {{ Auth::user()->name }} — <span class="text-muted">{{ ucfirst(Auth::user()->role) }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="px-3">
                                    @csrf
                                    <button type="submit" class="btn btn-danger w-100">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </li>
                @endauth
            </ul>
        </div>
    </nav>

    @auth
        <div class="sidebar">
            @if(Auth::user()->role === 'admin')
                @include('admin.sidebar')
            @elseif(Auth::user()->role === 'teacher')
                @include('teacher.sidebar')
            @elseif(Auth::user()->role === 'student')
                @include('student.sidebar')
            @endif
        </div>
    @endauth

    <div class="main-content">

        @hasSection('content')
            @yield('content')
        @else
            <div class="container mt-5">
                <div class="row align-items-center mb-5">
                    <div class="col-md-6">
                        <h1 class="fw-bold text-success">Welcome to SchoolMS</h1>
                        <p class="lead text-muted">
                            Manage your school efficiently with our modern School Management System.
                            Keep track of students, teachers, exams, attendance, and more.
                        </p>
                        <a href="{{ url('/register') }}" class="btn btn-success btn-lg me-2">Get Started</a>
                        <a href="{{ url('/login') }}" class="btn btn-outline-success btn-lg">Login</a>
                    </div>
                    <div class="col-md-6 text-center">
                        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" class="img-fluid"
                            alt="School illustration">
                    </div>
                </div>

                <div class="row text-center mb-5">
                    <h2 class="fw-bold mb-4 text-success">Key Features</h2>

                    <div class="col-md-3 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <i class="bi bi-people-fill display-4 text-success mb-3"></i>
                                <h5 class="card-title">Students</h5>
                                <p class="card-text text-muted">Manage all student information and records efficiently.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <i class="bi bi-person-badge-fill display-4 text-success mb-3"></i>
                                <h5 class="card-title">Teachers</h5>
                                <p class="card-text text-muted">Keep track of teacher details, subjects, and assignments.
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <i class="bi bi-journal-text display-4 text-success mb-3"></i>
                                <h5 class="card-title">Exams</h5>
                                <p class="card-text text-muted">Organize exams, grades, and mark sheets seamlessly.</p>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-3 mb-4">
                        <div class="card shadow-sm h-100">
                            <div class="card-body">
                                <i class="bi bi-calendar-check-fill display-4 text-success mb-3"></i>
                                <h5 class="card-title">Attendance</h5>
                                <p class="card-text text-muted">Track student attendance quickly and accurately.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row bg-success text-white p-5 rounded-4 text-center">
                    <div class="col-md-12">
                        <h2 class="fw-bold mb-3">Ready to take control of your school?</h2>
                        <p class="mb-4">Sign up today and simplify your school management tasks.</p>
                        <a href="{{ url('/register') }}" class="btn btn-light btn-lg">Register Now</a>
                    </div>
                </div>

            </div>
        @endif
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

    <script>
        $(document).ready(function () {
            toastr.options = {
                "closeButton": true,
                "progressBar": true,
                "positionClass": "toast-top-right",
                "timeOut": "3000"
            };

            @if(session('success'))
                toastr.success("{{ session('success') }}", "Success");
            @endif

            @if(session('delete'))
                toastr.error("{{ session('delete') }}", "Deleted");
            @endif

            @if(session('error'))
                toastr.error("{{ session('error') }}", "Error");
            @endif

            @if(session('login_success'))
                toastr.info("{{ session('login_success') }}", "Login Successful");
            @endif

            @if(session('logout_success'))
                toastr.error("{{ session('logout_success') }}", "Logged Out");
            @endif

            @if($errors->any())
                @foreach ($errors->all() as $error)
                    toastr.error("{{ $error }}", "Validation Error");
                @endforeach
            @endif
        });
    </script>

    @stack('scripts')
</body>

</html>