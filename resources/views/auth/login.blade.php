<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - VitaGuard</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fontsource/poppins@5.0.8/index.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --primary-color: #0d6efd;
        }

        body {
            min-height: 100vh;
            background-color: #f5f7fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        .auth-toggle {
            position: absolute;
            top: 1.5rem;
            right: 1.5rem;
        }

        .auth-toggle .btn {
            font-weight: 600;
            padding: 0.4rem 1rem;
        }

        .auth-card {
            width: 100%;
            max-width: 400px;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }

        .auth-card .brand {
            text-align: center;
            padding: 2rem 2rem 0.5rem;
        }

        .auth-card .brand i {
            font-size: 2rem;
            color: var(--primary-color);
        }

        .auth-card .brand h3 {
            font-weight: 700;
            margin: 0.5rem 0 0;
            color: #212529;
        }

        .auth-card .brand p {
            color: #6c757d;
            margin: 0.25rem 0 0;
            font-size: 0.9rem;
        }

        .auth-card .card-body {
            padding: 1.5rem 2rem 2rem;
        }

        .form-label-sm {
            font-size: 0.8rem;
            color: #555;
            font-weight: 500;
            margin-bottom: 0.25rem;
        }

        .input-group-text {
            background: #f8f9fa;
            border-right: none;
            color: #6c757d;
        }

        .input-group .form-control {
            border-left: none;
        }

        .input-group .form-control:focus {
            box-shadow: none;
            border-color: #ced4da;
        }

        .auth-footer-link {
            text-align: center;
            margin-top: 1.25rem;
            font-size: 0.9rem;
            color: #666;
        }

        .auth-footer-link a {
            color: var(--primary-color);
            font-weight: 600;
            text-decoration: none;
        }
    </style>
</head>

<body>

    <div class="auth-toggle btn-group shadow-sm" role="group" aria-label="Auth Navigation">
        <a href="{{ route('login') }}" class="btn btn-light">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </a>
        <a href="{{ route('register') }}" class="btn btn-outline-light">
            <i class="bi bi-person-plus-fill me-1"></i> Register
        </a>
    </div>

    <div class="auth-card">
        <div class="brand">
            <i class="bi bi-heart-pulse-fill"></i>
            <h3><b>Vita</b>Guard</h3>
            <p>Sign in to start your session</p>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <strong>Sukses!</strong> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif
        <div class="card-body">
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="form-label-sm">Email Address</div>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                        placeholder="Email" value="{{ old('email') }}" required autocomplete="email" autofocus>
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-label-sm">Password</div>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input type="password" name="password" class="form-control @error('email') is-invalid @enderror"
                        placeholder="Password" required autocomplete="current-password">
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember"
                            {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember" style="font-size: 0.9rem;">
                            Remember Me
                        </label>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary-grad">Login</button>
                </div>
            </form>

            <p class="auth-footer-link">
                Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
