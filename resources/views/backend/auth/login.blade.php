
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        body {
            background: linear-gradient(135deg, #0f172a, #1e293b);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-card {
            width: 420px;
            background: #fff;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .admin-icon {
            width: 80px;
            height: 80px;
            background: #2563eb;
            color: white;
            border-radius: 50%;
            font-size: 35px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: auto;
        }

        .form-control {
            height: 50px;
            border-radius: 12px;
        }

        .btn-admin {
            background: #2563eb;
            border: none;
            height: 50px;
            border-radius: 12px;
            font-weight: 600;
        }

        .btn-admin:hover {
            background: #1d4ed8;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <!-- Admin Logo -->
        <div class="text-center mb-4">
            <div class="admin-icon">
                <i class="bi bi-shield-lock-fill"></i>
            </div>

            <h2 class="fw-bold mt-3">
                Admin Panel
            </h2>

            <p class="text-muted">
                Sign in to access dashboard
            </p>
        </div>

        <!-- Error Message -->
        @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login.store') }}">
            @csrf

            <!-- Email -->
            <div class="mb-3">
                <label class="fw-semibold mb-2">
                    Email Address
                </label>

                <input type="email"
                    name="email"
                    class="form-control"
                    placeholder="Enter admin email"
                    value="{{ old('email') }}"
                    required>

                @error('email')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label class="fw-semibold mb-2">
                    Password
                </label>

                <input type="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter password"
                    required>

                @error('password')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
            </div>

            <!-- Remember -->
            <div class="form-check mb-3">
                <input class="form-check-input"
                    type="checkbox"
                    name="remember"
                    id="remember">

                <label class="form-check-label" for="remember">
                    Remember me
                </label>
            </div>

            <!-- Login Button -->
            <button type="submit" class="btn btn-admin w-100 text-white">
                Login to Dashboard
            </button>
        </form>

    </div>

</body>

</html>

