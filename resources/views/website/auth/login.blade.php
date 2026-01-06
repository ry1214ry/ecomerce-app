@extends('layouts.main')

@section('title', 'Customer Login')

@section('content')

{{-- Add custom background styling --}}
<style>
    body {
        background: url('/images/bg-login.jpg') no-repeat center center fixed;
        background-size: cover;
    }

    .login-card {
        backdrop-filter: blur(8px);
        background-color: rgba(255, 255, 255, 0.85);
    }
</style>

<div class="container min-vh-100 d-flex justify-content-center align-items-center">
    <div class="card login-card shadow-lg border-0 rounded-4 p-4" style="max-width: 450px; width: 100%;">
        <h4 class="mb-4 text-center fw-bold text-primary">Welcome Back!</h4>

        {{-- Success Message --}}
        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show py-2 px-3 small" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        {{-- Error Message --}}
        @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show py-2 px-3 small" role="alert">
            {{ $errors->first() }}
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <form action="{{ route('web.login') }}" method="POST" novalidate>
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label small text-muted">Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                    class="form-control form-control-sm rounded-3 shadow-sm @error('email') is-invalid @enderror"
                    placeholder="Enter your email" required autofocus>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label small text-muted">Password</label>
                <input type="password" id="password" name="password"
                    class="form-control form-control-sm rounded-3 shadow-sm @error('password') is-invalid @enderror"
                    placeholder="Enter your password" required>
            </div>

            <div class="d-grid">
                <button type="submit" class="btn btn-primary btn-sm fw-semibold shadow-sm">
                    <i class="bi bi-box-arrow-in-right me-1"></i> Login
                </button>
            </div>
        </form>

        <p class="text-center mt-3 small">
            Don't have an account?
            <a href="{{ route('web.register.form') }}" class="text-decoration-none fw-semibold">Register here</a>
        </p>
    </div>
</div>
@endsection