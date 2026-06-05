@extends('layouts.frontend.app')
@section('title', 'login')
@section('content')


    <div class="container d-flex justify-content-center align-items-center min-vh-100">

        <div class="card shadow-lg border-0 rounded-4 p-4" style="width: 430px;">

            <div class="text-center mb-4">

                <h2 class="fw-bold text-dark">
                    Welcome Back 👋
                </h2>

                <p class="text-muted">
                    Login to continue shopping
                </p>

            </div>


            @if (session('status'))
                <div class="alert alert-success">
                    {{ session('status') }}
                </div>
            @endif


            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif


            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">

                    <label for="email" class="form-label fw-semibold">
                        Email Address
                    </label>

                    <input type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        class="form-control rounded-3 @error('email') is-invalid @enderror"
                        placeholder="Enter your email"
                        required>

                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="mb-3">

                    <label for="password" class="form-label fw-semibold">
                        Password
                    </label>

                    <div class="input-group">

                        <input type="password"
                            id="password"
                            name="password"
                            class="form-control rounded-start-3 @error('password') is-invalid @enderror"
                            placeholder="Enter your password"
                            required>

                        <button type="button"
                            class="btn btn-outline-secondary"
                            onclick="togglePassword()">

                            👁
                        </button>
                    </div>

                    @error('password')
                        <div class="text-danger small mt-1">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                <div class="d-flex justify-content-between align-items-center mb-4">

                    <div class="form-check">

                        <input class="form-check-input"
                            type="checkbox"
                            name="remember"
                            id="remember_me">

                        <label class="form-check-label"
                            for="remember_me">

                            Remember me
                        </label>

                    </div>
                </div>


                <button type="submit"
                    class="btn btn-dark w-100 rounded-3 py-2 fw-semibold mt-2">

                    Login
                </button>


                <div class="text-center mt-4">

                    <p class="mb-0 text-muted">
                        Don't have an account?

                        <a href="{{ route('register') }}"
                            class="text-decoration-none fw-semibold">

                            Register
                        </a>
                    </p>

                </div>

            </form>

        </div>

    </div>


    <script>
        function togglePassword() {

            let password =
                document.getElementById('password');

            password.type =
                password.type === 'password'
                ? 'text'
                : 'password';
        }
    </script>

@endsection