@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Student Details</h2>

        <div class="card p-3">
            <p><strong>Name:</strong> {{ $student->user->name ?? 'N/A' }}</p>
            <p><strong>Student ID:</strong> {{ $student->student_id }}</p>
            <p><strong>Class:</strong> {{ $student->schoolClass->class_name ?? 'N/A' }}</p>
            <p><strong>Gender:</strong> {{ $student->gender ?? 'N/A' }}</p>
            <p><strong>DOB:</strong> {{ $student->dob ?? 'N/A' }}</p>
        </div>

        <a href="{{ route('students.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
@endsection