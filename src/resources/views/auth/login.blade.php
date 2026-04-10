<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Syutend Mart.</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fb;
            font-family: 'Segoe UI', sans-serif;
        }

        .login-card {
            border-radius: 16px;
            padding: 40px;
        }

        .form-control {
            height: 45px;
            border-radius: 10px;
        }

        .btn-primary {
            border-radius: 8px;
            padding: 10px;
            font-weight: 700;
            font-size: 0.95rem;
        }
    </style>
</head>

<body>

    <div class="d-flex align-items-center justify-content-center vh-100">
        <div class="col-md-4">
            <div class="card shadow-sm login-card border-0">

                <h5 class="mb-4 fw-semibold">Log In Form - Syutend Mart.</h5>

                <div class="alert alert-info py-2 mb-3" style="font-size:13px;">
                    <strong>Admin:</strong> admin@admin.com / admin123<br>
                    <strong>Petugas:</strong> petugas@petugas.com / petugas123
                </div>


                @if (session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ url('/login') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label text-muted">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required
                            autofocus>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary">
                            Login
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

</body>

</html>
