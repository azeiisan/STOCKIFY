<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register STOCKIFY</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: radial-gradient(circle at top, #1e293b, #0f172a);
            color: #e5e7eb;
        }

        .auth-card {
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 16px;
        }

        .form-control {
            background: #0b1220;
            border: 1px solid #334155;
            color: #e5e7eb;
        }

        .form-control:focus {
            background: #0b1220;
            border-color: #3b82f6;
            color: #fff;
            box-shadow: none;
        }

        .form-label {
            color: #cbd5e1;
            font-size: 14px;
        }

        .btn-success {
            background: #22c55e;
            border: none;
        }

        .btn-success:hover {
            background: #16a34a;
        }

        a {
            color: #60a5fa;
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        .title {
            font-weight: 700;
            letter-spacing: 0.5px;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 100vh;">

        <div class="col-md-5">

            <div class="auth-card shadow p-4">

                <h3 class="text-center mb-4 title">
                    STOCKIFY REGISTER
                </h3>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Nama</label>
                        <input type="text" name="name" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>

                    <button class="btn btn-success w-100 py-2">
                        Register
                    </button>

                </form>

                <div class="text-center mt-3">
                    <small>
                        Sudah punya akun?
                        <a href="{{ route('login') }}">Login</a>
                    </small>
                </div>

            </div>

        </div>
    </div>
</div>

</body>
</html>