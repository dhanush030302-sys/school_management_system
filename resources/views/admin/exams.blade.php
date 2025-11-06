@extends('layouts.app')

@section('title', 'Manage Exams | Admin Panel')

@section('content')
<div class="container-fluid px-4 py-4">
    <h2 class="fw-bold mb-4">🧾 Exams Management</h2>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header fw-bold">Add New Exam</div>
        <div class="card-body">
            <form action="{{ route('admin.exams.store') }}" method="POST" class="row g-3">
                @csrf

                <div class="col-md-3">
                    <input type="text" name="exam_name" class="form-control" placeholder="Exam Name"
                           value="{{ old('exam_name') }}" required>
                    @error('exam_name') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-3 position-relative">
                    <div class="dropdown w-100">
                        <button class="form-control text-start dropdown-toggle selected-classes-btn" type="button" id="classDropdown"
                                data-bs-toggle="dropdown" data-bs-auto-close="outside" title="Select Classes">
                            Select Classes
                        </button>
                        <ul class="dropdown-menu w-100 p-2" style="max-height: 250px; overflow-y: auto;">
                            @foreach($classes as $class)
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input class-checkbox" type="checkbox"
                                               value="{{ $class->id }}" id="classCheck{{ $class->id }}"
                                               name="class_ids[]"
                                               {{ collect(old('class_ids'))->contains($class->id) ? 'checked' : '' }}>
                                        <label class="form-check-label"
                                               for="classCheck{{ $class->id }}">{{ $class->class_name }}</label>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    @error('class_ids') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-2">
                    <select name="subject_id" class="form-select" required>
                        <option value="">Select Subject</option>
                    </select>
                    @error('subject_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-2">
                    <select name="teacher_id" class="form-select" required>
                        <option value="">Select Teacher</option>
                    </select>
                    @error('teacher_id') <small class="text-danger">{{ $message }}</small> @enderror
                </div>

                <div class="col-md-1">
                    <input type="date" name="date" class="form-control" value="{{ old('date') }}" required>
                </div>

                <div class="col-md-1">
                    <input type="time" name="time" class="form-control" value="{{ old('time') }}">
                </div>

                <div class="col-12 text-end">
                    <button type="submit" class="btn btn-theme fw-semibold">Add Exam</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4 mb-4">
        <div class="card-header fw-bold">Filter Exams</div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.exams.index') }}" class="row g-3 mb-3">
                <div class="col-md-4">
                    <select name="teacher_id" class="form-select">
                        <option value="">-- Select Teacher --</option>
                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}" {{ request('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2">
                    <button type="submit" class="btn btn-success w-100">🔍 Filter</button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('admin.exams.index') }}" class="btn btn-secondary w-100">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-header fw-bold">All Exams</div>
        <div class="card-body table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Exam Name</th>
                        <th>Classes</th>
                        <th>Subject</th>
                        <th>Teacher</th>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($exams as $index => $exam)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $exam->exam_name }}</td>
                            <td>
                                @if($exam->class_ids)
                                    @foreach(json_decode($exam->class_ids) as $classId)
                                        {{ $classes->firstWhere('id', $classId)->class_name ?? 'N/A' }}@if(!$loop->last), @endif
                                    @endforeach
                                @else
                                    N/A
                                @endif
                            </td>
                            <td>{{ $exam->subject->subject_name ?? 'N/A' }}</td>
                            <td>{{ $exam->teacher->user->name ?? 'N/A' }}</td>
                            <td>{{ $exam->date }}</td>
                            <td>{{ $exam->time ?? '-' }}</td>
                            <td>
                                <form action="{{ route('admin.exams.destroy', $exam) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this exam?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-muted">No exams found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<style>
.selected-classes-btn {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    height: 38px;
    display: inline-block;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dropdownButton = document.getElementById('classDropdown');
    const checkboxes = document.querySelectorAll('.class-checkbox');
    const subjectSelect = document.querySelector('select[name="subject_id"]');
    const teacherSelect = document.querySelector('select[name="teacher_id"]');

    function updateButtonText() {
        const selected = Array.from(checkboxes)
            .filter(chk => chk.checked)
            .map(chk => chk.nextElementSibling.textContent.trim());
        dropdownButton.textContent = selected.length ? selected.join(', ') : 'Select Classes';
        dropdownButton.title = selected.join(', ');
    }

    function fetchSubjects() {
        const selectedClasses = Array.from(checkboxes)
            .filter(chk => chk.checked)
            .map(chk => chk.value);

        subjectSelect.innerHTML = '<option value="">Select Subject</option>';
        teacherSelect.innerHTML = '<option value="">Select Teacher</option>';

        if (selectedClasses.length === 0) return;

        const url = `{{ route('admin.getSubjectsByClass') }}?` + selectedClasses.map(id => `class_ids[]=${id}`).join('&');

        fetch(url)
            .then(response => response.json())
            .then(subjects => {
                subjects.forEach(subject => {
                    const opt = document.createElement('option');
                    opt.value = subject.id;
                    opt.textContent = subject.subject_name;
                    subjectSelect.appendChild(opt);
                });
            })
            .catch(err => console.error('Error fetching subjects:', err));
    }

    function fetchTeachers(subjectId) {
        teacherSelect.innerHTML = '<option value="">Select Teacher</option>';
        if (!subjectId) return;

        const url = `{{ route('admin.getTeachersBySubject') }}?subject_id=${subjectId}`;
        fetch(url)
            .then(response => response.json())
            .then(teachers => {
                teachers.forEach(teacher => {
                    const opt = document.createElement('option');
                    opt.value = teacher.id;
                    opt.textContent = teacher.name;
                    teacherSelect.appendChild(opt);
                });
            })
            .catch(err => console.error('Error fetching teachers:', err));
    }

    checkboxes.forEach(chk => chk.addEventListener('change', () => {
        updateButtonText();
        fetchSubjects();
    }));

    subjectSelect.addEventListener('change', e => fetchTeachers(e.target.value));

    updateButtonText();
});
</script>
@endsection
