@extends('layouts.app')

@section('title', 'Timetable Management | Admin Panel')

@section('content')
    <div class="container-fluid px-4 py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold mb-0">📅 Timetable Management</h2>
            <a href="{{ route('admin.timetable.class-wise') }}" class="btn btn-info">
                📊 View Class-wise Timetable
            </a>
        </div>

        <div class="card mb-4">
            <div class="card-header fw-bold">Add Timetable Entry</div>
            <div class="card-body">
                <form action="{{ route('admin.timetable.store') }}" method="POST" class="row g-3">
                    @csrf
                    <div class="col-md-3">
                        <label class="form-label">Select Class</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id', request('class_id')) == $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Select Subject</label>
                        <select name="subject_id" class="form-select" required>
                            <option value="">Select Subject</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->subject_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Select Teacher</label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Day</label>
                        <select name="day" class="form-select" required>
                            <option value="">Select Day</option>
                            <option value="Monday" {{ old('day', request('day')) == 'Monday' ? 'selected' : '' }}>Monday
                            </option>
                            <option value="Tuesday" {{ old('day', request('day')) == 'Tuesday' ? 'selected' : '' }}>Tuesday
                            </option>
                            <option value="Wednesday" {{ old('day', request('day')) == 'Wednesday' ? 'selected' : '' }}>
                                Wednesday</option>
                            <option value="Thursday" {{ old('day', request('day')) == 'Thursday' ? 'selected' : '' }}>Thursday
                            </option>
                            <option value="Friday" {{ old('day', request('day')) == 'Friday' ? 'selected' : '' }}>Friday
                            </option>
                            <option value="Saturday" {{ old('day', request('day')) == 'Saturday' ? 'selected' : '' }}>Saturday
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label">Select Period</label>
                        <select name="period" class="form-select" required>
                            <option value="">Select Period</option>
                            <option value="1st Period" {{ old('period') == '1st Period' ? 'selected' : '' }}>1st Period (09:30
                                - 10:30)</option>
                            <option value="2nd Period" {{ old('period') == '2nd Period' ? 'selected' : '' }}>2nd Period (10:30
                                - 11:30)</option>
                            <option value="3rd Period" {{ old('period') == '3rd Period' ? 'selected' : '' }}>3rd Period (11:30
                                - 12:30)</option>
                            <option value="4th Period" {{ old('period') == '4th Period' ? 'selected' : '' }}>4th Period (13:30
                                - 14:30)</option>
                            <option value="5th Period" {{ old('period') == '5th Period' ? 'selected' : '' }}>5th Period (14:30
                                - 15:30)</option>
                            <option value="6th Period" {{ old('period') == '6th Period' ? 'selected' : '' }}>6th Period (15:30
                                - 16:30)</option>
                            <option value="7th Period" {{ old('period') == '7th Period' ? 'selected' : '' }}>7th Period (16:30
                                - 17:30)</option>
                        </select>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-success">Save Timetable</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm rounded-4">
            <div class="card-body table-responsive">
                <h5 class="fw-bold mb-3">Existing Timetable</h5>
                @if($timetables->count() > 0)
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Teacher</th>
                                <th>Day</th>
                                <th>Period</th>
                                <th>Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($timetables as $index => $entry)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ $entry->class->class_name }}</td>
                                    <td>
                                        {{ $entry->subject->subject_name }}
                                        @if($entry->subject->subject_code)
                                            <br><small class="text-muted">{{ $entry->subject->subject_code }}</small>
                                        @endif
                                    </td>
                                    <td>{{ $entry->teacher->user->name }}</td>
                                    <td>{{ $entry->day }}</td>
                                    <td>
                                        @php
                                            $start = \Carbon\Carbon::parse($entry->start_time)->format('H:i:s');
                                            $end = \Carbon\Carbon::parse($entry->end_time)->format('H:i:s');
                                            $periods = [
                                                '1st Period' => ['09:30:00', '10:30:00'],
                                                '2nd Period' => ['10:30:00', '11:30:00'],
                                                '3rd Period' => ['11:30:00', '12:30:00'],
                                                'Lunch Break' => ['12:30:00', '13:30:00'],
                                                '4th Period' => ['13:30:00', '14:30:00'],
                                                '5th Period' => ['14:30:00', '15:30:00'],
                                                '6th Period' => ['15:30:00', '16:30:00'],
                                                '7th Period' => ['16:30:00', '17:30:00'],
                                            ];
                                            $periodName = '-';
                                            foreach ($periods as $period => $times) {
                                                if ($start === $times[0] && $end === $times[1]) {
                                                    $periodName = $period;
                                                    break;
                                                }
                                            }
                                        @endphp
                                        {{ $periodName }}
                                    </td>
                                    <td>{{ \Carbon\Carbon::parse($entry->start_time)->format('H:i') }} -
                                        {{ \Carbon\Carbon::parse($entry->end_time)->format('H:i') }}
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 justify-content-center">
                                            <a href="{{ route('admin.timetable.edit', $entry->id) }}"
                                                class="btn btn-sm btn-primary">
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.timetable.destroy', $entry->id) }}" method="POST"
                                                class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this timetable entry?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-4">
                        <p class="text-muted">No timetable entries found.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection