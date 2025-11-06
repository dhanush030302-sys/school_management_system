@extends('layouts.app')

@section('title', 'Student Dashboard | SchoolMS')

@section('content')
    <div class="container-fluid">
        <div class="text-center mb-4">
            <h2 class="fw-bold text-success">🎓 Welcome, {{ Auth::user()->name }}</h2>
            <p class="text-muted">Here’s an overview of your academic performance</p>
        </div>

        <div class="row text-center">
            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-success">📚 Subjects</h5>
                        <p class="fs-4 text-dark">{{ $subjectsCount ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-success">🧾 Marks</h5>
                        <p class="fs-4 text-dark">{{ $marksCount ?? 0 }}</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-success">📅 Attendance</h5>
                        <p class="fs-4 text-dark">{{ $attendancePercentage ?? 0 }}%</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 mb-3">
                <div class="card shadow-sm border-0 rounded-4">
                    <div class="card-body">
                        <h5 class="fw-bold text-success">🧠 Exams</h5>
                        <p class="fs-4 text-dark">{{ $examsCount ?? 0 }}</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection