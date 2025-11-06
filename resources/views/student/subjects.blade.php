@extends('layouts.app')

@section('title', 'My Subjects')

@section('content')
    <div class="container mt-4">
        <h3 class="mb-3">📚 My Subjects</h3>

        @if($subjects->isEmpty())
            <div class="alert alert-info">No subjects found for your class.</div>
        @else
            <div class="table-responsive shadow-sm">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Subject Name</th>
                            <th>Teacher</th>
                            <th>Class</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($subjects as $subject)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $subject->subject_name }}</td>
                                <td>
                                    @if ($subject->teacher && $subject->teacher->user)
                                        {{ $subject->teacher->user->name }}
                                    @else
                                        <span class="text-muted">N/A</span>
                                    @endif
                                </td>
                                <td>{{ $subject->schoolClass->class_name ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection