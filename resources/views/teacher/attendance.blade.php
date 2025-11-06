@extends('layouts.app')

@section('title', 'Attendance | Teacher Panel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <h2 class="fw-bold mb-4">📅 Attendance</h2>

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header fw-bold">Mark Attendance</div>
                    <div class="card-body">
                        <form action="{{ route('teacher.attendance.save') }}" method="POST" id="attendanceForm">
                            @csrf

                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-semibold">Select Class</label>
                                    <select id="classSelect" name="class_id" class="form-select" required>
                                        <option value="">Select Class</option>
                                        @foreach($classes as $class)
                                            <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Subject</label>
                                    <select id="subjectSelect" name="subject_id" class="form-select" required>
                                        <option value="">Select Subject</option>
                                        @foreach($subjects as $subject)
                                            <option value="{{ $subject->id }}" data-class="{{ $subject->class_id }}">
                                                {{ $subject->subject_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Select Period</label>
                                    <select name="period" class="form-select" required>
                                        <option value="">Select Period</option>
                                        <option value="1">Period 1</option>
                                        <option value="2">Period 2</option>
                                        <option value="3">Period 3</option>
                                        <option value="4">Period 4</option>
                                        <option value="5">Period 5</option>
                                        <option value="6">Period 6</option>
                                        <option value="7">Period 7</option>
                                    </select>
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Date</label>
                                    <input type="date" name="attendance_date" class="form-control"
                                        value="{{ date('Y-m-d') }}" required max="{{ date('Y-m-d') }}">
                                </div>

                                <input type="hidden" name="attendance_data" id="attendanceDataInput">

                                <div class="col-12">
                                    <button type="submit" class="btn btn-success w-100 fw-semibold" id="submitBtn">
                                        Mark Attendance
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-header fw-bold" id="studentsHeader">
                        Select a class to view students
                    </div>
                    <div class="card-body">
                        <div id="studentsList">
                            <div class="text-center text-muted py-4">
                                Please select a class to view students
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm rounded-4">
            <div class="card-header fw-bold">Attendance Records</div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Date</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Period</th>
                                <th>Student</th>
                                <th>Roll No</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($attendances as $index => $attendance)
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>{{ \Carbon\Carbon::parse($attendance->date)->format('d-m-Y') }}</td>
                                    <td>{{ $attendance->student->schoolClass->class_name ?? 'N/A' }}</td>
                                    <td>{{ $attendance->subject->subject_name ?? 'N/A' }}</td>
                                    <td>Period {{ $attendance->period }}</td>
                                    <td>{{ $attendance->student->user->name ?? 'N/A' }}</td>
                                    <td>{{ $attendance->student->roll_number ?? 'N/A' }}</td>
                                    <td>
                                        <span
                                            class="badge {{ $attendance->status === 'present' ? 'bg-success' : 'bg-danger' }}">
                                            {{ ucfirst($attendance->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex gap-1 justify-content-center">
                                            <button class="btn btn-sm btn-warning"
                                                onclick="editAttendance({{ $attendance->id }})">
                                                Edit
                                            </button>
                                            <form action="{{ route('teacher.attendance.destroy', $attendance->id) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-sm btn-danger"
                                                    onclick="return confirm('Are you sure you want to delete this attendance record?')">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-muted text-center py-4">
                                        No attendance records found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const classSelect = document.getElementById('classSelect');
            const subjectSelect = document.getElementById('subjectSelect');
            const studentsHeader = document.getElementById('studentsHeader');
            const studentsList = document.getElementById('studentsList');
            const attendanceDataInput = document.getElementById('attendanceDataInput');
            const submitBtn = document.getElementById('submitBtn');
            const attendanceForm = document.getElementById('attendanceForm');

            let currentStudents = [];

            classSelect.addEventListener('change', function () {
                const classId = this.value;
                const className = this.options[this.selectedIndex].text;

                if (classId) {
                    loadStudents(classId, className);
                    filterSubjectsByClass(classId);
                    submitBtn.disabled = true;
                } else {
                    resetStudentsView();
                }
            });

            function loadStudents(classId, className) {
                studentsHeader.textContent = `Students in ${className}`;
                studentsList.innerHTML = '<div class="text-center py-4">Loading students...</div>';

                fetch(`/teacher/students/by-class?class_id=${classId}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.success && data.students.length > 0) {
                            currentStudents = data.students;
                            renderStudentsTable(data.students);
                            submitBtn.disabled = false;
                        } else {
                            showNoStudentsMessage();
                            submitBtn.disabled = true;
                        }
                    })
                    .catch(error => {
                        console.error('Error loading students:', error);
                        showErrorMessage();
                        submitBtn.disabled = true;
                    });
            }

            function renderStudentsTable(students) {
                let html = `
                                        <div class="table-responsive">
                                            <table class="table table-hover align-middle">
                                                <thead class="table-light">
                                                    <tr>
                                                        <th>No</th>
                                                        <th>Roll No</th>
                                                        <th>Student Name</th>
                                                        <th>Status</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                    `;

                students.forEach((student, index) => {
                    html += `
                                            <tr>
                                                <td>${index + 1}</td>
                                                <td>${student.roll_number}</td>
                                                <td>${student.name}</td>
                                                <td>
                                                    <div class="btn-group btn-group-sm" role="group">
                                                        <input type="radio" class="btn-check" name="attendance[${student.id}]" id="present_${student.id}" value="present" checked>
                                                        <label class="btn btn-outline-success" for="present_${student.id}">Present</label>

                                                        <input type="radio" class="btn-check" name="attendance[${student.id}]" id="absent_${student.id}" value="absent">
                                                        <label class="btn btn-outline-danger" for="absent_${student.id}">Absent</label>
                                                    </div>
                                                </td>
                                            </tr>
                                        `;
                });

                html += `
                                                </tbody>
                                            </table>
                                        </div>
                                    `;
                studentsList.innerHTML = html;
            }

            function showNoStudentsMessage() {
                studentsList.innerHTML = '<div class="text-center text-muted py-4">No students found in this class</div>';
            }

            function showErrorMessage() {
                studentsList.innerHTML = '<div class="text-center text-danger py-4">Error loading students</div>';
            }

            function resetStudentsView() {
                studentsHeader.textContent = 'Select a class to view students';
                studentsList.innerHTML = '<div class="text-center text-muted py-4">Please select a class to view students</div>';
                submitBtn.disabled = true;
                currentStudents = [];
            }

            function filterSubjectsByClass(classId) {
                Array.from(subjectSelect.options).forEach(option => {
                    if (option.value === '' || option.dataset.class === classId) {
                        option.style.display = 'block';
                    } else {
                        option.style.display = 'none';
                    }
                });

                const currentSubjectOption = subjectSelect.options[subjectSelect.selectedIndex];
                if (currentSubjectOption.value && currentSubjectOption.dataset.class !== classId) {
                    subjectSelect.value = '';
                }
            }

            attendanceForm.addEventListener('submit', function (e) {
                const classId = classSelect.value;
                const subjectId = subjectSelect.value;
                const period = document.querySelector('select[name="period"]').value;
                const date = document.querySelector('input[name="attendance_date"]').value;

                if (!classId) {
                    e.preventDefault();
                    alert('Please select a class first');
                    return;
                }

                if (!subjectId) {
                    e.preventDefault();
                    alert('Please select a subject');
                    return;
                }

                if (!period) {
                    e.preventDefault();
                    alert('Please select a period');
                    return;
                }

                if (!date) {
                    e.preventDefault();
                    alert('Please select a date');
                    return;
                }

                if (currentStudents.length === 0) {
                    e.preventDefault();
                    alert('No students found in the selected class');
                    return;
                }

                const attendanceData = {};
                let hasAttendanceData = false;

                currentStudents.forEach(student => {
                    const radioName = `attendance[${student.id}]`;
                    const selectedRadio = document.querySelector(`input[name="${radioName}"]:checked`);

                    if (selectedRadio) {
                        attendanceData[student.id] = selectedRadio.value;
                        hasAttendanceData = true;
                    }
                });

                if (!hasAttendanceData) {
                    e.preventDefault();
                    alert('Please mark attendance for at least one student');
                    return;
                }

                
                attendanceDataInput.value = JSON.stringify(attendanceData);
                console.log('Attendance data being sent:', attendanceData);

                submitBtn.disabled = true;
                submitBtn.innerHTML = 'Saving Attendance...';
            });
        });

        function editAttendance(attendanceId) {
            alert('Edit functionality for attendance ID: ' + attendanceId);
        }
    </script>

    <style>
        .btn-check:checked+.btn {
            border-color: #0d6efd;
            background-color: #0d6efd;
            color: white;
        }
    </style>
@endsection