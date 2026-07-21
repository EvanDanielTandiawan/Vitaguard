<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register - VitaGuard</title>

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

        .auth-toggle { position: absolute; top: 1.5rem; right: 1.5rem; }
        .auth-toggle .btn { font-weight: 600; padding: 0.4rem 1rem; }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 8px;
        }

        .auth-card .brand { text-align: center; padding: 2rem 2rem 0.5rem; }
        .auth-card .brand i { font-size: 2rem; color: var(--primary-color); }
        .auth-card .brand h3 { font-weight: 700; margin: 0.5rem 0 0; color: #212529; }
        .auth-card .brand p { color: #6c757d; margin: 0.25rem 0 0; font-size: 0.9rem; }
        .auth-card .card-body { padding: 1.5rem 2rem 2rem; }

        .form-label-sm { font-size: 0.8rem; color: #555; font-weight: 500; margin-bottom: 0.25rem; }
        .input-group-text { background: #f8f9fa; border-right: none; color: #6c757d; }
        .input-group .form-control { border-left: none; }
        .input-group .form-control:focus { box-shadow: none; border-color: #ced4da; }

        .auth-footer-link { text-align: center; margin-top: 1.25rem; font-size: 0.9rem; color: #666; }
        .auth-footer-link a { color: var(--primary-color); font-weight: 600; text-decoration: none; }
    </style>
</head>

<body>

    <div class="auth-toggle btn-group shadow-sm" role="group" aria-label="Auth Navigation">
        <a href="{{ route('login') }}" class="btn btn-outline-light">
            <i class="bi bi-box-arrow-in-right me-1"></i> Login
        </a>
        <a href="{{ route('register') }}" class="btn btn-light">
            <i class="bi bi-person-plus-fill me-1"></i> Register
        </a>
    </div>

    <div class="auth-card">
        <div class="brand">
            <i class="bi bi-heart-pulse-fill"></i>
            <h3><b>Vita</b>Guard</h3>
            <p>Register a new membership</p>
        </div>

        <div class="card-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="form-label-sm">Full Name</div>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-person"></i></span>
                    <input id="name" type="text" class="form-control @error('name') is-invalid @enderror"
                        name="name" placeholder="Full Name" value="{{ old('name') }}" required autocomplete="name"
                        autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-label-sm">Email Address</div>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror"
                        name="email" placeholder="Email Address" value="{{ old('email') }}" required
                        autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-label-sm">Phone Number</div>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                    <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror"
                        name="phone" placeholder="Phone Number" value="{{ old('phone') }}" autocomplete="phone">
                    @error('phone')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-label-sm">Date of Birth</div>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-calendar"></i></span>
                    <input id="birth_date" type="date"
                        class="form-control @error('birth_date') is-invalid @enderror" name="birth_date"
                        value="{{ old('birth_date') }}">
                    @error('birth_date')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-label-sm">Password</div>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                    <input id="password" type="password"
                        class="form-control @error('password') is-invalid @enderror" name="password"
                        placeholder="Password" required autocomplete="new-password">
                    @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="form-label-sm">Confirm Password</div>
                <div class="input-group mb-3">
                    <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation"
                        placeholder="Confirm Password" required autocomplete="new-password">
                </div>

                <div class="d-grid mt-2">
                    <button type="submit" class="btn btn-primary-grad">Register</button>
                </div>
            </form>

            <p class="auth-footer-link">
                Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
            </p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>