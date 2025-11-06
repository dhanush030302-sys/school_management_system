@extends('layouts.app')

@section('title', 'My Subjects | Teacher Panel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <h2 class="fw-bold mb-4">📚 My Subjects</h2>


        <div class="table-responsive">
            <table class="table table-hover align-middle text-center">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Subject Name</th>
                        <th>Class</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($subjects as $index => $subject)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $subject->subject_name }}</td>
                            <td>{{ $subject->schoolClass->class_name ?? 'N/A' }}</td>
                            <td>
                                <button class="btn btn-sm btn-theme" data-bs-toggle="modal"
                                    data-bs-target="#editSubject{{ $subject->id }}">Edit</button>
                                <form action="{{ route('teacher.subjects.destroy', $subject) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editSubject{{ $subject->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Subject</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('teacher.subjects.update', $subject) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Subject Name</label>
                                                <input type="text" name="subject_name" value="{{ $subject->subject_name }}"
                                                    class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Class</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $subject->schoolClass->class_name ?? 'N/A' }}" disabled>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary"
                                                data-bs-dismiss="modal">Cancel</button>
                                            <button type="submit" class="btn btn-theme">Save Changes</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>

                    @empty
                        <tr>
                            <td colspan="4" class="text-muted">No subjects found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="modal fade" id="addSubjectModal" tabindex="-1">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">Add Subject</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('teacher.subjects.store') }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="mb-3">
                                <label>Subject Name</label>
                                <input type="text" name="subject_name" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label>Class</label>
                                <select name="class_id" class="form-select" required>
                                    <option value="">Select Class</option>
                                    @foreach(App\Models\SchoolClass::all() as $class)
                                        <option value="{{ $class->id }}">{{ $class->class_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" class="btn btn-theme">Add Subject</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection