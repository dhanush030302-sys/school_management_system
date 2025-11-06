@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Add New Teacher</h2>

        <form action="{{ route('teachers.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label>User</label>
                <select name="user_id" class="form-control" required>
                    <option value="">-- Select User --</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Subject</label>
                <select name="subject_id" class="form-control" required>
                    <option value="">-- Select Subject --</option>
                    @foreach($subjects as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->subject_name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label>Qualification</label>
                <input type="text" name="qualification" class="form-control" required>
            </div>

            <button type="submit" class="btn btn-success">Save Teacher</button>
            <a href="{{ route('teachers.index') }}" class="btn btn-secondary">Back</a>
        </form>
    </div>
@endsection