@extends('layouts.app')

@section('title', 'Teacher Dashboard | SchoolMS')

@section('content')
    <div class="container-fluid px-4 py-4">

        <div class="text-center mb-4">
            <h2 class="fw-bold text-success">👨‍🏫 Welcome, {{ Auth::user()->name }}</h2>
            <p class="text-muted">Here's an overview of your teaching activity</p>
        </div>

        <div class="row g-4 text-center">

            <div class="col-md-3">
                <div class="card shadow-sm rounded-4 p-3">
                    <h4 class="fw-bold">{{ $subjectsCount ?? 0 }}</h4>
                    <p class="mb-0">📚 Subjects</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm rounded-4 p-3">
                    <h4 class="fw-bold">{{ $studentCount ?? 0 }}</h4>
                    <p class="mb-0">👩‍🎓 Students</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm rounded-4 p-3">
                    <h4 class="fw-bold">{{ $marksCount ?? 0 }}</h4>
                    <p class="mb-0">🧾 Marks Entered</p>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card shadow-sm rounded-4 p-3">
                    <h4 class="fw-bold">{{ $attendanceCount ?? 0 }}</h4>
                    <p class="mb-0">📅 Attendances Taken</p>
                </div>
            </div>
        </div>
    </div>
@endsection