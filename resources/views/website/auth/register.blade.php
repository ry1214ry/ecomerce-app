@extends('layouts.main')

@section('title', 'Register')

@section('content')
<style>
    .register-card {
        max-width: 400px;
        width: 100%;
        background: #fff;
        padding: 1.5rem;
        border-radius: 1rem;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        transition: 0.3s;
    }

    .register-card:hover {
        transform: translateY(-2px);
    }

    .form-label,
    .form-control,
    .btn,
    .alert,
    .small {
        font-size: 0.85rem;
    }

    .form-control:focus {
        border-color: #28a745;
        box-shadow: 0 0 0 0.15rem rgba(40, 167, 69, 0.2);
    }

    .btn-success:hover {
        background-color: #218838;
        transform: scale(1.01);
    }
</style>

<div class="container d-flex justify-content-center align-items-center" style="margin-top: 50px; margin-bottom: 100px;">
    <div class="register-card animate__animated animate__fadeIn">

        <h5 class="text-center text-success fw-bold mb-2">Create Account</h5>

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-1 px-2" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
        @endif

        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show py-1 px-2" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close btn-sm" data-bs-dismiss="alert"></button>
        </div>
        @endif

        <form action="{{ route('web.register') }}" method="POST" novalidate>
            @csrf
            <div class="mb-2">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control rounded-2" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded-2" required>
            </div>

            <div class="mb-2">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control rounded-2" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>
                <input type="password" name="password_confirmation" class="form-control rounded-2" required>
            </div>

            <button type="submit" class="btn btn-success w-100 rounded-pill py-2">Register</button>
        </form>

        <div class="text-center mt-3 small">
            Already have an account?
            <a href="{{ route('web.login') }}" class="text-primary fw-semibold">Login here</a>
        </div>
    </div>
</div>
@endsection
