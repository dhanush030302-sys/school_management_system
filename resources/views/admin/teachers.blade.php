@extends('layouts.app')

@section('title', 'Manage Teachers | Admin Panel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <h2 class="fw-bold mb-4">👨‍🏫 Manage Teachers</h2>

        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header fw-bold">All Teachers</div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Full Name</th>
                            <th>Email</th>
                            <th>Subject Specialization</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $index => $teacher)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $teacher->user->name ?? 'N/A' }}</td>
                                <td>{{ $teacher->user->email ?? 'N/A' }}</td>
                                <td>{{ $teacher->subject->subject_name ?? $teacher->subject_specialization ?? 'N/A' }}
                                    ({{ $teacher->subject->class->class_name ?? '-' }})</td>
                                <td>{{ $teacher->phone ?? 'N/A' }}</td>
                                <td>
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#editTeacherModal{{ $teacher->id }}">Edit</button>
                                    <form action="{{ route('admin.teachers.destroy', $teacher->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this teacher?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="editTeacherModal{{ $teacher->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg rounded-4">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Teacher</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.teachers.update', $teacher->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold">Full Name</label>
                                                    <input type="text" name="name" value="{{ $teacher->user->name ?? '' }}"
                                                        class="form-control" required>
                                                </div>
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold">Email</label>
                                                    <input type="email" name="email" value="{{ $teacher->user->email ?? '' }}"
                                                        class="form-control" required>
                                                </div>
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold">Subject Specialization</label>
                                                    <select name="subject_id" class="form-select" required>
                                                        <option value="">Select Subject</option>
                                                        @foreach($subjects as $subject)
                                                            <option value="{{ $subject->id }}" {{ $teacher->subject_id == $subject->id ? 'selected' : '' }}>
                                                                {{ $subject->subject_name }}
                                                                ({{ $subject->class->class_name ?? '-' }})
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold">Phone</label>
                                                    <input type="text" name="phone" value="{{ $teacher->phone ?? '' }}"
                                                        class="form-control">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Save Changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="6" class="text-muted py-3">No teachers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <h3 class="fw-bold mt-5">📚 Manage Subjects</h3>

        <div class="card shadow-sm border-0 rounded-4 mb-4">
            <div class="card-header fw-bold">Add New Subject</div>
            <div class="card-body">
                <form action="{{ route('admin.subjects.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="subject_name" class="form-control" placeholder="Subject Name" required>
                        </div>
                        <div class="col-md-4">
                            <select name="class_id" class="form-select" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <select name="teacher_id" class="form-select">
                                <option value="">Select Teacher (optional)</option>
                                @foreach($teachers as $teacher)
                                    <option value="{{ $teacher->id }}">
                                        {{ $teacher->user->name ?? $teacher->subject_specialization }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-12 text-end">
                            <button type="submit" class="btn btn-success px-4">Add Subject</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-header fw-bold">All Subjects</div>
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle text-center">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Subject (Class)</th>
                            <th>Class</th>
                            <th>Teacher</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($subjects as $index => $subject)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $subject->subject_name }} ({{ $subject->class->class_name ?? '-' }})</td>
                                <td>{{ $subject->class->class_name ?? '-' }}</td>
                                <td>{{ $subject->teacher->user->name ?? '-' }}</td>
                                <td>
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal"
                                        data-bs-target="#editSubjectModal{{ $subject->id }}">
                                        Edit
                                    </button>
                                    <form action="{{ route('admin.subjects.destroy', $subject->id) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Are you sure you want to delete this subject?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="editSubjectModal{{ $subject->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg rounded-4">
                                        <div class="modal-header">
                                            <h5 class="modal-title fw-bold">Edit Subject</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <form action="{{ route('admin.subjects.update', $subject->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-body">
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold">Subject Name</label>
                                                    <input type="text" name="subject_name" value="{{ $subject->subject_name }}"
                                                        class="form-control" required>
                                                </div>
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold">Class</label>
                                                    <select name="class_id" class="form-select" required>
                                                        @foreach($classes as $class)
                                                            <option value="{{ $class->id }}" {{ $subject->class_id == $class->id ? 'selected' : '' }}>
                                                                {{ $class->class_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold">Teacher</label>
                                                    <select name="teacher_id" class="form-select">
                                                        <option value="">Select Teacher</option>
                                                        @foreach($teachers as $teacher)
                                                            <option value="{{ $teacher->id }}" {{ $subject->teacher_id == $teacher->id ? 'selected' : '' }}>
                                                                {{ $teacher->user->name ?? $teacher->subject_specialization }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary">Update Subject</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No subjects found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection