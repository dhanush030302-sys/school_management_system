@extends('layouts.app')

@section('title', 'My Profile')

@section('content')
    <div class="container mt-4">
        <h3 class="mb-4 d-flex justify-content-between align-items-center">
            👤 My Profile
            <button id="edit-btn" class="btn btn-success btn-sm">✏️ Edit Profile</button>
        </h3>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <form id="profile-form" action="{{ route('student.profile.update') }}" method="POST">
                            @csrf

                            <table class="table table-bordered align-middle">
                                <tbody>
                                    <tr>
                                        <th>Student ID</th>
                                        <td>{{ $student->id }}</td>
                                    </tr>
                                    <tr>
                                        <th>Class</th>
                                        <td>{{ $student->class->class_name ?? 'N/A' }}</td>
                                    </tr>
                                    <tr>
                                        <th>Roll Number</th>
                                        <td>{{ $student->roll_number ?? 'N/A' }}</td>
                                    </tr>

                                    <tr>
                                        <th>Name</th>
                                        <td>
                                            <span class="view-mode">{{ $student->user->name }}</span>
                                            <input type="text" name="name" value="{{ $student->user->name }}"
                                                class="form-control edit-mode d-none">
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Email</th>
                                        <td>
                                            <span class="view-mode">{{ $student->user->email }}</span>
                                            <input type="email" name="email" value="{{ $student->user->email }}"
                                                class="form-control edit-mode d-none">
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Date of Birth</th>
                                        <td>
                                            <span class="view-mode">
                                                {{ $student->dob ? \Carbon\Carbon::parse($student->dob)->format('d-m-Y') : 'N/A' }}
                                            </span>
                                            <input type="date" name="dob" value="{{ $student->dob }}"
                                                class="form-control edit-mode d-none">
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Gender</th>
                                        <td>
                                            <span class="view-mode">{{ $student->gender ?? 'N/A' }}</span>
                                            <select name="gender" class="form-select edit-mode d-none">
                                                <option value="">Select Gender</option>
                                                <option value="Male" {{ $student->gender == 'Male' ? 'selected' : '' }}>Male
                                                </option>
                                                <option value="Female" {{ $student->gender == 'Female' ? 'selected' : '' }}>
                                                    Female</option>
                                            </select>
                                        </td>
                                    </tr>

                                    <tr>
                                        <th>Joined On</th>
                                        <td>{{ $student->created_at->format('d M Y') }}</td>
                                    </tr>
                                </tbody>
                            </table>

                            <div class="text-end d-none edit-mode" id="action-buttons">
                                <button type="button" id="cancel-btn" class="btn btn-secondary">❌ Cancel</button>
                                <button type="submit" class="btn btn-success">💾 Save Changes</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('edit-btn').addEventListener('click', function () {
            document.querySelectorAll('.edit-mode').forEach(e => e.classList.remove('d-none'));
            document.querySelectorAll('.view-mode').forEach(e => e.classList.add('d-none'));
            document.getElementById('edit-btn').classList.add('d-none');
        });

        document.getElementById('cancel-btn').addEventListener('click', function () {
            document.querySelectorAll('.edit-mode').forEach(e => e.classList.add('d-none'));
            document.querySelectorAll('.view-mode').forEach(e => e.classList.remove('d-none'));
            document.getElementById('edit-btn').classList.remove('d-none');
        });
    </script>
@endsection