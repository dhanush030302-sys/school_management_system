@extends('layouts.app')

@section('title', 'Class Timetable')

@section('content')
<div class="container mt-4">
    <h3 class="mb-4">🗓️ {{ $class->class_name }} Timetable</h3>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered text-center align-middle">
                    <thead class="table-success">
                        <tr>
                            <th>Day</th>
                            @foreach($timeSlots as $period => $times)
                                @if($period === 'Lunch Break')
                                    <th class="bg-warning">{{ $period }}<br><small>{{ $times[0] }} - {{ $times[1] }}</small></th>
                                @else
                                    <th>{{ $period }}<br><small>{{ $times[0] }} - {{ $times[1] }}</small></th>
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
                                            $classEntry = null;
                                        } else {
                                            $isLunch = false;
                                            $classEntry = $timetables->first(function($entry) use ($day, $times) {
                                                $entryStart = \Carbon\Carbon::parse($entry->start_time)->format('H:i:s');
                                                $entryEnd = \Carbon\Carbon::parse($entry->end_time)->format('H:i:s');
                                                
                                                return $entry->day === $day && 
                                                       $entryStart === $times[0] && 
                                                       $entryEnd === $times[1];
                                            });
                                        }
                                    @endphp
                                    <td @if($isLunch) class="bg-light" @endif>
                                        @if($isLunch)
                                            <span class="fw-bold text-success">🍽️ Lunch</span>
                                        @elseif($classEntry)
                                            <div class="fw-medium">{{ $classEntry->subject->subject_name ?? 'N/A' }}</div>
                                            <small class="text-muted">{{ $classEntry->teacher->user->name ?? 'N/A' }}</small>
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
</div>
@endsection