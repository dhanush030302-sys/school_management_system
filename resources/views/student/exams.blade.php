@extends('layouts.app')

@section('title', 'Upcoming / Completed Exams')

@section('content')
    <div class="container mt-4">
        <h3>🧠 My Exams</h3>

        @if($exams->isEmpty())
            <div class="alert alert-info">No exams found for your class.</div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>No</th>
                            <th>Exam Name</th>
                            <th>Subject</th>
                            <th>Class</th>
                            <th>Teacher</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($exams as $exam)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $exam->exam_name ?? 'N/A' }}</td>
                                <td>{{ $exam->subject->subject_name ?? 'N/A' }}</td>

                                <td>
                                    @php
                                        $classes = is_array($exam->class_ids) ? $exam->class_ids : json_decode($exam->class_ids, true);
                                    @endphp

                                    @if(!empty($classes) && is_array($classes))
                                        @if(in_array($student->class_id, $classes))
                                            {{ \App\Models\SchoolClass::find($student->class_id)->class_name ?? 'N/A' }}
                                        @else
                                            N/A
                                        @endif
                                    @else
                                        N/A
                                    @endif
                                </td>

                                <td>{{ $exam->teacher->user->name ?? 'N/A' }}</td>
                                <td>{{ \Carbon\Carbon::parse($exam->date)->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection