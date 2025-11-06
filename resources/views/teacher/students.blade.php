@extends('layouts.app')

@section('title', 'My Students | Teacher Panel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <h2 class="fw-bold mb-4">👩‍🎓 My Students</h2>

        <div class="table-responsive">
            <table class="table table-hover align-middle text-center table-dashboard">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Name</th>
                        <th>Class</th>
                        <th>Gender</th>
                        <th>DOB</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($students as $index => $student)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $student->user->name }}</td>
                            <td>{{ $student->schoolClass->class_name ?? 'N/A' }}</td>
                            <td>{{ $student->gender }}</td>
                            <td>{{ \Carbon\Carbon::parse($student->dob)->format('d-m-Y') }}</td>
                            <td>
                                <button class="btn btn-sm btn-theme" data-bs-toggle="modal"
                                    data-bs-target="#editStudent{{ $student->id }}">Edit</button>
                                <form action="{{ route('teacher.students.destroy', $student->id) }}" method="POST"
                                    class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure?')">Delete</button>
                                </form>
                            </td>
                        </tr>

                        <div class="modal fade" id="editStudent{{ $student->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Edit Student</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form action="{{ route('teacher.students.update', $student->id) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label>Name</label>
                                                <input type="text" name="name" value="{{ $student->user->name }}"
                                                    class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Email</label>
                                                <input type="email" name="email" value="{{ $student->user->email }}"
                                                    class="form-control" required>
                                            </div>
                                            <div class="mb-3">
                                                <label>Gender</label>
                                                <select name="gender" class="form-select" required>
                                                    <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male
                                                    </option>
                                                    <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>
                                                        Female</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label>DOB</label>
                                                <input type="date" name="dob" value="{{ $student->dob }}" class="form-control"
                                                    required>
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
                            <td colspan="6" class="text-muted">No students assigned to your classes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection