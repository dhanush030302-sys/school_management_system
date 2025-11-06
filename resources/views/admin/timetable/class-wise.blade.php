@extends('layouts.app')

@section('title', 'Class-wise Timetable | Admin Panel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">📅 Class-wise Timetable</h2>
            <a href="{{ route('admin.timetable.index') }}" class="btn btn-secondary">← Back to Timetable Management</a>
        </div>

        @foreach($classes as $class)
            <div class="card mb-4 shadow-sm rounded-4">
                <div class="card-header bg-primary text-white fw-bold">
                    🗓️ {{ $class->class_name }} Timetable
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered text-center align-middle">
                            <thead class="table-success">
                                <tr>
                                    <th>Day</th>
                                    @foreach($timeSlots as $period => $times)
                                        @if($period === 'Lunch Break')
                                            <th class="bg-warning">
                                                {{ $period }}<br><small>{{ \Carbon\Carbon::parse($times[0])->format('H:i') }} -
                                                    {{ \Carbon\Carbon::parse($times[1])->format('H:i') }}</small></th>
                                        @else
                                            <th>{{ $period }}<br><small>{{ \Carbon\Carbon::parse($times[0])->format('H:i') }} -
                                                    {{ \Carbon\Carbon::parse($times[1])->format('H:i') }}</small></th>
                                        @endif
                                    @endforeach
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($days as $day)
                                    <tr>
                                        <td class="fw-bold">{{ $day }}</td>
                                        @foreach($timeSlots as $period => $times)
                                            @php
                                                if ($period === 'Lunch Break') {
                                                    $isLunch = true;
                                                    $classTimetable = null;
                                                } else {
                                                    $isLunch = false;
                                                    $classTimetable = isset($allTimetables[$class->id])
                                                        ? $allTimetables[$class->id]->where('day', $day)
                                                            ->where('start_time', $times[0])
                                                            ->where('end_time', $times[1])
                                                            ->first()
                                                        : null;
                                                }
                                            @endphp
                                            <td @if($isLunch) class="bg-light" @endif>
                                                @if($isLunch)
                                                    <span class="fw-bold text-success">🍽️ Lunch</span>
                                                @elseif($classTimetable)
                                                    <div class="fw-medium">{{ $classTimetable->subject->subject_name ?? 'N/A' }}</div>
                                                    <small class="text-muted">{{ $classTimetable->teacher->user->name ?? 'N/A' }}</small>
                                                @else
                                                    <span class="text-muted">-</span>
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
        @endforeach

        @if($classes->count() == 0)
            <div class="card">
                <div class="card-body text-center py-4">
                    <p class="text-muted">No classes found.</p>
                </div>
            </div>
        @endif
    </div>
@endsection