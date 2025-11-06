@extends('layouts.app')

@section('title', 'My Marks')

@section('content')
    <div class="container mt-4">
        <h3>🧾 My Marks</h3>

        @if($marks->isEmpty())
            <div class="alert alert-info">No marks recorded yet.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Subject</th>
                            <th>Exam</th>
                            <th>Marks Obtained</th>
                            <th>Total Marks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($marks as $mark)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $mark->subject->subject_name ?? 'N/A' }}</td>
                                <td>{{ $mark->exam_type ?? 'N/A' }}</td>
                                <td>{{ $mark->marks_obtained ?? 'N/A' }}</td>
                                <td>{{ $mark->total_marks ?? 'N/A' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection