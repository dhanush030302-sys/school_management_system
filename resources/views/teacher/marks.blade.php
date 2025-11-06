@extends('layouts.app')

@section('title', 'Marks | Teacher Panel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <h2 class="fw-bold mb-4">🧾 Marks Entry</h2>

        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header fw-bold">Add Marks</div>
            <div class="card-body">
                <form action="{{ route('teacher.marks.store') }}" method="POST" class="row g-3" id="marksForm">
                    @csrf

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Select Student</label>
                        <select id="studentSelect" name="student_id" class="form-select" required>
                            <option value="">Select Student</option>
                            @foreach($students as $student)
                                <option value="{{ $student->id }}" data-class="{{ $student->class_id }}"
                                    data-class-name="{{ $student->schoolClass->class_name ?? 'N/A' }}"
                                    data-roll-number="{{ $student->roll_number ?? 'Not Assigned' }}">
                                    {{ $student->user->name ?? $student->name }}
                                    (Roll: {{ $student->roll_number ?? 'Not Assigned' }}) - Class:
                                    {{ $student->schoolClass->class_name ?? 'N/A' }}
                                </option>
                            @endforeach
                        </select>
                        <div class="student-info mt-2 p-2 bg-light rounded border" id="studentInfo" style="display: none;">
                            <div class="row small">
                                <div class="col-12 mb-1">
                                    <strong class="text-primary">Selected Student:</strong>
                                </div>
                                <div class="col-12 mb-2">
                                    <span id="selectedStudentName" class="fw-bold text-dark"></span>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted d-block">Roll No:</span>
                                    <span id="selectedRollNumber" class="badge bg-secondary fw-bold"></span>
                                </div>
                                <div class="col-6">
                                    <span class="text-muted d-block">Class:</span>
                                    <span id="selectedClassName" class="badge bg-primary"></span>
                                </div>
                            </div>
                        </div>
                        @error('student_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Select Class</label>
                        <select id="classSelect" name="class_id" class="form-select" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $class)
                                <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                            @endforeach
                        </select>
                        @error('class_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Select Subject</label>
                        <select id="subjectSelect" name="subject_id" class="form-select" required>
                            <option value="">Select Subject</option>
                            @foreach($subjects as $subject)
                                <option value="{{ $subject->id }}" data-class="{{ $subject->class_id }}">
                                    {{ $subject->subject_name }}
                                </option>
                            @endforeach
                        </select>
                        @error('subject_id')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Exam Type</label>
                        <select name="exam_type" class="form-select" required>
                            <option value="">Select Type</option>
                            <option value="Quarterly Exam">Quarterly Exam</option>
                            <option value="Half Yearly Exam">Half Yearly Exam</option>
                            <option value="Annual Exam">Annual Exam</option>
                            <option value="Unit Test 1">Unit Test 1</option>
                            <option value="Unit Test 2">Unit Test 2</option>
                            <option value="Unit Test 3">Unit Test 3</option>
                            <option value="Assignment">Assignment</option>
                            <option value="Project">Project</option>
                            <option value="Practical">Practical</option>
                        </select>
                        @error('exam_type')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Marks Obtained</label>
                        <input type="number" name="marks_obtained" class="form-control" placeholder="0-100" required min="0"
                            max="100" value="{{ old('marks_obtained') }}" id="marksObtained">
                        @error('marks_obtained')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-2">
                        <label class="form-label fw-semibold">Total Marks</label>
                        <input type="number" name="total_marks" class="form-control" placeholder="0-100" required min="1"
                            max="100" value="{{ old('total_marks', 100) }}" id="totalMarks">
                        @error('total_marks')
                            <div class="text-danger small">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-success fw-semibold">Save Marks</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm rounded-4">
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Student</th>
                            <th>Roll No</th>
                            <th>Class</th>
                            <th>Subject</th>
                            <th>Exam Type</th>
                            <th>Marks Obtained</th>
                            <th>Total Marks</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($marks as $index => $mark)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $mark->student->user->name ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-secondary fw-bold">
                                        {{ $mark->student->roll_number ?? 'N/A' }}
                                    </span>
                                </td>
                                <td>{{ $mark->student->schoolClass->class_name ?? 'N/A' }}</td>
                                <td>{{ $mark->subject->subject_name ?? 'N/A' }}</td>
                                <td>{{ $mark->exam_type }}</td>
                                <td>
                                    <span class="fw-bold {{ $mark->marks_obtained >= 40 ? 'text-success' : 'text-danger' }}">
                                        {{ $mark->marks_obtained }}
                                    </span>
                                </td>
                                <td>{{ $mark->total_marks }}</td>
                                <td>
                                    <div class="d-flex gap-1 justify-content-center">
                                        <button class="btn btn-sm btn-primary" data-bs-toggle="modal"
                                            data-bs-target="#editMark{{ $mark->id }}">Edit</button>

                                        <form action="{{ route('teacher.marks.destroy', $mark) }}" method="POST"
                                            class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-sm btn-danger"
                                                onclick="return confirm('Are you sure you want to delete this mark?')">Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editMark{{ $mark->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <form action="{{ route('teacher.marks.update', $mark) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Edit Marks - {{ $mark->student->user->name ?? 'N/A' }}
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Student</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ $mark->student->user->name ?? 'N/A' }}" readonly>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Roll No</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ $mark->student->roll_number ?? 'N/A' }}" readonly>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Class</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ $mark->student->schoolClass->class_name ?? 'N/A' }}" readonly>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Subject</label>
                                                    <input type="text" class="form-control"
                                                        value="{{ $mark->subject->subject_name ?? 'N/A' }}" readonly>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Exam Type</label>
                                                    <select name="exam_type" class="form-select" required>
                                                        <option value="Quarterly Exam" {{ $mark->exam_type == 'Quarterly Exam' ? 'selected' : '' }}>Quarterly Exam</option>
                                                        <option value="Half Yearly Exam" {{ $mark->exam_type == 'Half Yearly Exam' ? 'selected' : '' }}>Half Yearly Exam</option>
                                                        <option value="Annual Exam" {{ $mark->exam_type == 'Annual Exam' ? 'selected' : '' }}>Annual Exam</option>
                                                        <option value="Unit Test 1" {{ $mark->exam_type == 'Unit Test 1' ? 'selected' : '' }}>Unit Test 1</option>
                                                        <option value="Unit Test 2" {{ $mark->exam_type == 'Unit Test 2' ? 'selected' : '' }}>Unit Test 2</option>
                                                        <option value="Unit Test 3" {{ $mark->exam_type == 'Unit Test 3' ? 'selected' : '' }}>Unit Test 3</option>
                                                        <option value="Assignment" {{ $mark->exam_type == 'Assignment' ? 'selected' : '' }}>Assignment</option>
                                                        <option value="Project" {{ $mark->exam_type == 'Project' ? 'selected' : '' }}>Project</option>
                                                        <option value="Practical" {{ $mark->exam_type == 'Practical' ? 'selected' : '' }}>Practical</option>
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Marks Obtained</label>
                                                    <input type="number" name="marks_obtained" class="form-control"
                                                        value="{{ $mark->marks_obtained }}" required min="0" max="100">
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold">Total Marks</label>
                                                    <input type="number" name="total_marks" class="form-control"
                                                        value="{{ $mark->total_marks }}" required min="1" max="100">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-success">Save Changes</button>
                                            </div>
                                        </div>
                                    </form>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="9" class="text-muted text-center py-4">
                                    No marks records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const studentSelect = document.getElementById('studentSelect');
            const classSelect = document.getElementById('classSelect');
            const subjectSelect = document.getElementById('subjectSelect');
            const studentInfo = document.getElementById('studentInfo');
            const selectedStudentName = document.getElementById('selectedStudentName');
            const selectedClassName = document.getElementById('selectedClassName');
            const selectedRollNumber = document.getElementById('selectedRollNumber');
            const marksObtainedInput = document.getElementById('marksObtained');
            const totalMarksInput = document.getElementById('totalMarks');

            studentSelect.addEventListener('change', function () {
                const selectedOption = this.options[this.selectedIndex];

                if (selectedOption.value) {
                    const studentText = selectedOption.text;
                    const studentName = studentText.split(' (Roll:')[0];
                    const className = selectedOption.dataset.className;
                    const rollNumber = selectedOption.dataset.rollNumber;

                    selectedStudentName.textContent = studentName;
                    selectedClassName.textContent = className;
                    selectedRollNumber.textContent = rollNumber;
                    studentInfo.style.display = 'block';

                    classSelect.value = selectedOption.dataset.class;
                    filterSubjectsByClass(selectedOption.dataset.class);
                } else {
                    studentInfo.style.display = 'none';
                }
            });

            classSelect.addEventListener('change', function () {
                const classId = this.value;
                filterSubjectsByClass(classId);
            });

            marksObtainedInput.addEventListener('change', function () {
                const marksObtained = parseInt(this.value);
                const totalMarks = parseInt(totalMarksInput.value);

                if (marksObtained > totalMarks) {
                    alert('Marks obtained cannot exceed total marks!');
                    this.value = totalMarks;
                }
            });

            totalMarksInput.addEventListener('change', function () {
                const totalMarks = parseInt(this.value);
                const marksObtained = parseInt(marksObtainedInput.value);

                if (totalMarks < marksObtained) {
                    alert('Total marks cannot be less than marks obtained!');
                    this.value = marksObtained;
                }
            });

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

            if (classSelect.value) {
                filterSubjectsByClass(classSelect.value);
            }
        });
    </script>

    <style>
        .student-info {
            border-left: 4px solid #0d6efd;
            transition: all 0.3s ease;
        }

        .badge {
            font-size: 0.8em;
            padding: 0.4em 0.6em;
        }
    </style>
@endsection