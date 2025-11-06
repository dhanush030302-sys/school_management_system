@extends('layouts.app')

@section('title', 'Teacher Timetable | Admin Panel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">🗓️ {{ $teacher->user->name }}'s Timetable</h2>
            <a href="{{ route('admin.timetable.index') }}" class="btn btn-secondary">← Back to Timetable</a>
        </div>

        <div class="card shadow-sm rounded-4">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered text-center align-middle">
                        <thead class="table-success">
                            <tr>
                                <th>Day</th>
                                @foreach($timeSlots as $period => $times)
                                    <th>{{ $period }}<br><small>{{ $times[0] }} - {{ $times[1] }}</small></th>
                                @endforeach
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($days as $day)
                                <tr>
                                    <td class="fw-bold">{{ $day }}</td>
                                    @foreach($timeSlots as $period => $times)
                                        @php
                                            $classEntry = $timetables->where('day', $day)
                                                ->where('start_time', $times[0])
                                                ->where('end_time', $times[1])
                                                ->first();
                                        @endphp
                                        <td>
                                            @if($classEntry)
                                                <div class="fw-medium">{{ $classEntry->subject->subject_name ?? 'N/A' }}</div>
                                                <small class="text-muted">{{ $classEntry->class->class_name ?? 'N/A' }}</small>
                                            @else
                                                <span class="text-success fw-bold">Free</span>
                                            @endif
                                        </td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection