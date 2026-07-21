<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login - Vita Guard</title>

    <!-- AdminLTE CSS -->
    <link rel="stylesheet" href="{{ asset('adminlte4/css/adminlte.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body class="login-page bg-body-secondary">

<div class="login-box">
    <div class="card card-outline card-success">
        <div class="card-header text-center">
            <h3><b>Vita</b>Guard</h3>
        </div>

        <div class="card-body">
            <p class="login-box-msg">Sign in to start your session</p>

          
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif

       
            <form action="{{ url('/login') }}" method="POST">
                @csrf

               
                <div class="input-group mb-3">
                    <input type="email" name="email" class="form-control" placeholder="Email" required>
                    <div class="input-group-text">
                        <span class="bi bi-envelope"></span>
                    </div>
                </div>

                
                <div class="input-group mb-3">
                    <input type="password" name="password" class="form-control" placeholder="Password" required>
                    <div class="input-group-text">
                        <span class="bi bi-lock-fill"></span>
                    </div>
                </div>

               
                <div class="d-grid">
                    <button type="submit" class="btn btn-success">Login</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="{{ asset('adminlte4/js/adminlte.js') }}"></script>

</body>
</html>