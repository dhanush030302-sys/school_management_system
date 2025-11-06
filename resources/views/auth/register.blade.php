@extends('layouts.app')

@section('title', 'Register - SchoolMS')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-primary text-white text-center py-3 rounded-4 rounded-bottom-0">
                    <h4 class="mb-0">Register for SchoolMS</h4>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('register.store') }}" id="registrationForm">
                        @csrf

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold">Full Name</label>
                                <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" 
                                       name="name" value="{{ old('name') }}" required autocomplete="name" autofocus
                                       placeholder="Enter full name">
                                @error('name')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label fw-semibold">Email Address</label>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" 
                                       name="email" value="{{ old('email') }}" required autocomplete="email"
                                       placeholder="Enter email address">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>
\
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="password" class="form-label fw-semibold">Password</label>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" 
                                       name="password" required autocomplete="new-password"
                                       placeholder="Enter password">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password-confirm" class="form-label fw-semibold">Confirm Password</label>
                                <input id="password-confirm" type="password" class="form-control" 
                                       name="password_confirmation" required autocomplete="new-password"
                                       placeholder="Confirm password">
                            </div>
                        </div>

                        <div class="row mb-4">
                            <div class="col-12">
                                <label for="role" class="form-label fw-semibold">Register As</label>
                                <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" required>
                                    <option value="">Select Role</option>
                                    <option value="student" {{ old('role') == 'student' ? 'selected' : '' }}>Student</option>
                                    <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                    <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                                </select>
                                @error('role')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div id="studentDetails" style="display: {{ old('role') == 'student' ? 'block' : 'none' }};">
                            <div class="border-top pt-4 mb-3">
                                <h5 class="text-primary mb-3">Student Details</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="roll_number" class="form-label fw-semibold">Roll Number</label>
                                        <input id="roll_number" type="text" 
                                               class="form-control @error('roll_number') is-invalid @enderror" 
                                               name="roll_number" value="{{ old('roll_number') }}" 
                                               autocomplete="off"
                                               placeholder="Enter roll number (e.g., R101)">
                                        <div class="form-text">Enter your assigned roll number</div>
                                        @error('roll_number')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="class_id" class="form-label fw-semibold">Class</label>
                                        <select id="class_id" name="class_id" 
                                                class="form-control @error('class_id') is-invalid @enderror">
                                            <option value="">-- Select Class --</option>
                                            @foreach($classes as $class)
                                                <option value="{{ $class->id }}" {{ old('class_id') == $class->id ? 'selected' : '' }}>
                                                    {{ $class->class_name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('class_id')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="gender" class="form-label fw-semibold">Gender</label>
                                        <select id="gender" name="gender" 
                                                class="form-control @error('gender') is-invalid @enderror">
                                            <option value="">-- Select Gender --</option>
                                            <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                                            <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                                            <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                                        </select>
                                        @error('gender')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="dob" class="form-label fw-semibold">Date of Birth</label>
                                        <input id="dob" type="date" 
                                               class="form-control @error('dob') is-invalid @enderror" 
                                               name="dob" value="{{ old('dob') }}"
                                               max="{{ date('Y-m-d') }}">
                                        @error('dob')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="teacherDetails" style="display: {{ old('role') == 'teacher' ? 'block' : 'none' }};">
                            <div class="border-top pt-4 mb-3">
                                <h5 class="text-primary mb-3">Teacher Details</h5>
                                
                                <div class="row mb-3">
                                    <div class="col-md-6">
                                        <label for="phone" class="form-label fw-semibold">Phone Number</label>
                                        <input id="phone" type="tel" 
                                               class="form-control @error('phone') is-invalid @enderror" 
                                               name="phone" value="{{ old('phone') }}"
                                               placeholder="+91 9876543210">
                                        @error('phone')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="subject_specialization" class="form-label fw-semibold">Subject Specialization</label>
                                        <input id="subject_specialization" type="text" 
                                               class="form-control @error('subject_specialization') is-invalid @enderror" 
                                               name="subject_specialization" value="{{ old('subject_specialization') }}"
                                               placeholder="e.g., Mathematics, Science">
                                        @error('subject_specialization')
                                            <span class="invalid-feedback" role="alert">
                                                <strong>{{ $message }}</strong>
                                            </span>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                                    Register
                                </button>
                            </div>
                        </div>

                        <div class="text-center">
                            <p class="mb-0">
                                Already have an account? 
                                <a href="{{ route('login') }}" class="text-primary text-decoration-none fw-semibold">Login</a>
                            </p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const roleSelect = document.getElementById('role');
        const studentDetails = document.getElementById('studentDetails');
        const teacherDetails = document.getElementById('teacherDetails');
        
        const rollNumberInput = document.getElementById('roll_number');
        const classSelect = document.getElementById('class_id');
        const genderSelect = document.getElementById('gender');
        const dobInput = document.getElementById('dob');
        
        const phoneInput = document.getElementById('phone');
        const subjectInput = document.getElementById('subject_specialization');

        roleSelect.addEventListener('change', function() {
            studentDetails.style.display = 'none';
            teacherDetails.style.display = 'none';
            
            rollNumberInput.required = false;
            classSelect.required = false;
            genderSelect.required = false;
            dobInput.required = false;
            phoneInput.required = false;
            subjectInput.required = false;

            if (this.value === 'student') {
                studentDetails.style.display = 'block';
                rollNumberInput.required = true;
                classSelect.required = true;
                genderSelect.required = true;
                dobInput.required = true;
            } else if (this.value === 'teacher') {
                teacherDetails.style.display = 'block';
                phoneInput.required = true;
                subjectInput.required = true;
            }
        });

        if (rollNumberInput) {
            rollNumberInput.addEventListener('input', function() {
                this.value = this.value.toUpperCase().replace(/\s/g, '');
            });
        }

        if (roleSelect.value === 'student') {
            studentDetails.style.display = 'block';
            rollNumberInput.required = true;
            classSelect.required = true;
            genderSelect.required = true;
            dobInput.required = true;
        } else if (roleSelect.value === 'teacher') {
            teacherDetails.style.display = 'block';
            phoneInput.required = true;
            subjectInput.required = true;
        }
    });
</script>

<style>
    .card {
        border: none;
        margin-top: 2rem;
    }
    
    .card-header {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border: none;
    }
    
    .form-control:focus {
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.25);
    }
    
    .btn-primary {
        background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
        border: none;
        font-size: 1.1rem;
    }
    

    .btn-primary:hover {
        background: linear-gradient(135deg, #0a58ca 0%, #084298 100%);
        transform: translateY(-1px);
        transition: all 0.3s ease;
    }
    
    
    #studentDetails, #teacherDetails {
        background-color: #f8f9fa;
        border-radius: 8px;
        padding: 20px;
    }
</style>
@endsection