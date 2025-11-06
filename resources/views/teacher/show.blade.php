@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Teacher Details</h2>

        <ul class="list-group">
            <li class="list-group-item"><strong>ID:</strong> {{ $teacher->id }}</li>
            <li class="list-group-item"><strong>Name:</strong> {{ $teacher->user->name ?? 'N/A' }}</li>
            <li class="list-group-item"><strong>Subject:</strong> {{ $teacher->subject->subject_name ?? 'N/A' }}</li>
            <li class="list-group-item"><strong>Qualification:</strong> {{ $teacher->qualification }}</li>
        </ul>

        <a href="{{ route('teachers.index') }}" class="btn btn-secondary mt-3">Back</a>
    </div>
@endsection