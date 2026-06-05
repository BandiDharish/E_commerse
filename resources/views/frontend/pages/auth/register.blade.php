@extends('layouts.frontend.app')
@section('title', 'register')
@section('content')
    <div class="container d-flex justify-content-center align-items-center min-vh-100">

        <div class="card shadow-lg border-0 rounded-4 p-4" style="width: 450px;">

            <!-- Heading -->
            <div class="text-center mb-4">
                <h2 class="fw-bold text-dark">
                    Create Account
                </h2>

                <p class="text-muted">
                    Register your new account
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">
                        Full Name
                    </label>

                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                        class="form-control rounded-3" placeholder="Enter your name" required autofocus>

                    @error('name')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <!-- Email -->
                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        Email Address
                    </label>

                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                        class="form-control rounded-3" placeholder="Enter your email" required>

                    @error('email')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">
                        Password
                    </label>

                    <input type="password" id="password" name="password" class="form-control rounded-3"
                        placeholder="Enter password" required>

                    @error('password')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <!-- Confirm Password -->
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label fw-semibold">
                        Confirm Password
                    </label>

                    <input type="password" id="password_confirmation" name="password_confirmation"
                        class="form-control rounded-3" placeholder="Confirm password" required>

                    @error('password_confirmation')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <!-- Register Button -->
                <button type="submit" class="btn btn-dark w-100 rounded-3 py-4 mt-3">
                    Register
                </button>

                <!-- Login Link -->
                <div class="text-center mt-4">
                    <span class="text-muted">
                        Already have an account?
                    </span>

                    <a href="{{ route('login') }}" class="text-decoration-none fw-semibold ">
                        Login
                    </a>
                </div>

            </form>

        </div>

    </div>
@endsection
