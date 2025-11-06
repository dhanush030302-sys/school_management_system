@extends('layouts.app')

@section('title', 'Edit Timetable | Admin Panel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="fw-bold">✏️ Edit Timetable Entry</h2>
            <a href="{{ route('admin.timetable.index') }}" class="btn btn-secondary">← Back to Timetable</a>
        </div>

        <div class="card">
            <div class="card-body">
                <form action="{{ route('admin.timetable.update', $timetable->id) }}" method="POST" class="row g-3">
                    @csrf
                    @method('PUT')

                    <div class="col-md-4">
                        <label class="form-label">Select Class</label>
                        <select name="class_id" class="form-select" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}" {{ old('class_id', $timetable->class_id) == $class->id ? 'selected' : '' }}>
                                    {{ $class->class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Select Subject</label>
                        <select name="subject_id" class="form-select" required>
                            <option value="">Select Subject</option>
                            @foreach ($subjects as $subject)
                                <option value="{{ $subject->id }}" {{ old('subject_id', $timetable->subject_id) == $subject->id ? 'selected' : '' }}>
                                    {{ $subject->subject_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Select Teacher</label>
                        <select name="teacher_id" class="form-select" required>
                            <option value="">Select Teacher</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ old('teacher_id', $timetable->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->user->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Day</label>
                        <select name="day" class="form-select" required>
                            <option value="">Select Day</option>
                            <option value="Monday" {{ old('day', $timetable->day) == 'Monday' ? 'selected' : '' }}>Monday
                            </option>
                            <option value="Tuesday" {{ old('day', $timetable->day) == 'Tuesday' ? 'selected' : '' }}>Tuesday
                            </option>
                            <option value="Wednesday" {{ old('day', $timetable->day) == 'Wednesday' ? 'selected' : '' }}>
                                Wednesday</option>
                            <option value="Thursday" {{ old('day', $timetable->day) == 'Thursday' ? 'selected' : '' }}>
                                Thursday</option>
                            <option value="Friday" {{ old('day', $timetable->day) == 'Friday' ? 'selected' : '' }}>Friday
                            </option>
                            <option value="Saturday" {{ old('day', $timetable->day) == 'Saturday' ? 'selected' : '' }}>
                                Saturday</option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Select Period</label>
                        <select name="period" class="form-select" id="periodSelect" required>
                            <option value="">Select Period</option>
                            <option value="1st Period" data-start="09:30:00" data-end="10:30:00" {{ old('start_time', $timetable->start_time) == '09:30:00' ? 'selected' : '' }}>1st Period (09:30 - 10:30)</option>
                            <option value="2nd Period" data-start="10:30:00" data-end="11:30:00" {{ old('start_time', $timetable->start_time) == '10:30:00' ? 'selected' : '' }}>2nd Period (10:30 - 11:30)</option>
                            <option value="3rd Period" data-start="11:30:00" data-end="12:30:00" {{ old('start_time', $timetable->start_time) == '11:30:00' ? 'selected' : '' }}>3rd Period (11:30 - 12:30)</option>
                            <option value="4th Period" data-start="13:30:00" data-end="14:30:00" {{ old('start_time', $timetable->start_time) == '13:30:00' ? 'selected' : '' }}>4th Period (13:30 - 14:30)</option>
                            <option value="5th Period" data-start="14:30:00" data-end="15:30:00" {{ old('start_time', $timetable->start_time) == '14:30:00' ? 'selected' : '' }}>5th Period (14:30 - 15:30)</option>
                            <option value="6th Period" data-start="15:30:00" data-end="16:30:00" {{ old('start_time', $timetable->start_time) == '15:30:00' ? 'selected' : '' }}>6th Period (15:30 - 16:30)</option>
                            <option value="7th Period" data-start="16:30:00" data-end="17:30:00" {{ old('start_time', $timetable->start_time) == '16:30:00' ? 'selected' : '' }}>7th Period (16:30 - 17:30)</option>
                        </select>
                    </div>

                    <input type="hidden" name="start_time" id="startTime"
                        value="{{ old('start_time', $timetable->start_time) }}" required>
                    <input type="hidden" name="end_time" id="endTime" value="{{ old('end_time', $timetable->end_time) }}"
                        required>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">Update Timetable</button>
                        <a href="{{ route('admin.timetable.index') }}" class="btn btn-secondary">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const periodSelect = document.getElementById('periodSelect');
            const startTimeInput = document.getElementById('startTime');
            const endTimeInput = document.getElementById('endTime');

            periodSelect.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.value) {
                    startTimeInput.value = selectedOption.getAttribute('data-start');
                    endTimeInput.value = selectedOption.getAttribute('data-end');
                }
            });
        });
    </script>
@endsection