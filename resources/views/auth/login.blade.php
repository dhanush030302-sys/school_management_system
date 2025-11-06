@extends('layouts.app')

@section('title', 'Login | SchoolMS')

@section('content')
<style>
    .login-wrapper {
        position: fixed;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        width: 400px;
        max-width: 90%;
    }
    .login-card {
        padding: 30px;
        border-radius: 15px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.2);
        background-color: #fbf9f9e5;
    }
    .login-icon {
        width: 80px;
        height: 80px;
        margin-bottom: 20px;
    }
</style>

<div class="login-wrapper">
    <div class="login-card text-center">
        <img src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png" 
             alt="User Icon" class="login-icon">

        <h3 class="text-success fw-bold mb-4">Login</h3>
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-3 text-start">
                <label for="email" class="form-label">Email Address</label>
                <input type="email" id="email" name="email" 
                       value="{{ old('email') }}" 
                       class="form-control @error('email') is-invalid @enderror" 
                       required autofocus placeholder="Enter your email">
            </div>

            <div class="mb-3 text-start">
                <label for="password" class="form-label">Password</label>
                <input type="password" id="password" name="password" 
                       class="form-control @error('password') is-invalid @enderror" 
                       required placeholder="Enter your password">
            </div>

            @if (Route::has('password.request'))
                <p class="text-end mb-3">
                    <a href="{{ route('password.request') }}" class="small text-success">Forgot Password?</a>
                </p>
            @endif

            <button type="submit" class="btn btn-success w-100 btn-lg">Login</button>
        </form>

        <p class="mt-4">
            Don’t have an account? 
            <a href="{{ route('register.create') }}" class="text-success fw-semibold">Register Now</a>
        </p>
    </div>
</div>
@endsection
