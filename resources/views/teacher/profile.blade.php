@extends('layouts.app')

@section('title', 'My Profile | Teacher Panel')

@section('content')
    <div class="container-fluid px-4 py-4">
        <h2 class="fw-bold mb-4">👤 My Profile</h2>

        <div class="card shadow-sm border-0 rounded-4">
            <div class="card-body">

                @if(request()->query('edit') == 'true')
                    <form action="{{ route('teacher.profile.update') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name', $teacher->user->name) }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', $teacher->user->email) }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Phone Number</label>
                            <input type="text" name="phone" class="form-control" value="{{ old('phone', $teacher->phone) }}">
                        </div>

                        <button type="submit" class="btn btn-primary">💾 Save Changes</button>
                        <a href="{{ route('teacher.profile') }}" class="btn btn-secondary ms-2">⬅️ Cancel</a>
                    </form>

                @else

                    <p><strong>Name:</strong> {{ $teacher->user->name }}</p>
                    <p><strong>Email:</strong> {{ $teacher->user->email }}</p>
                    <p><strong>Phone:</strong> {{ $teacher->phone ?? 'N/A' }}</p>
                    <p><strong>Subject Specialization:</strong> {{ $teacher->subject->subject_name ?? 'N/A' }}</p>

                    <a href="{{ route('teacher.profile', ['edit' => 'true']) }}" class="btn btn-success mt-3">
                        ✏️ Edit Profile
                    </a>
                @endif

            </div>
        </div>
    </div>
@endsection