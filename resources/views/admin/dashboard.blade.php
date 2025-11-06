@extends('layouts.app')

@section('title', 'Admin Dashboard | SchoolMS')

@section('content')
<div class="container-fluid">
    <div class="text-center mb-4">
        <h2 class="fw-bold text-success">🏠 Dashboard</h2>
        <p class="text-muted">Overview of your system</p>
    </div>

    <div class="row g-4 justify-content-center text-center">
        <div class="col-md-4">
            <div class="card shadow-sm rounded-4 p-4">
                <h4 class="fw-bold">{{ $totalTeachers }}</h4>
                <p class="mb-0">👨‍🏫 Teachers</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm rounded-4 p-4">
                <h4 class="fw-bold">{{ $totalExams }}</h4>
                <p class="mb-0">🧾 Exams</p>
            </div>
        </div>
    </div>
</div>
@endsection
