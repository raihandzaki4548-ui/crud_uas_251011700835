<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | Grand Horizon Hotel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(rgba(0,0,0,.65), rgba(0,0,0,.65)),
            url('https://images.unsplash.com/photo-1611892440504-42a792e24d32?auto=format&fit=crop&w=1920&q=80');
            background-size: cover;
            background-position: center;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 15px 50px rgba(0,0,0,.3);
        }

        .brand {
            color: #b18a4a;
            letter-spacing: 3px;
            font-weight: bold;
        }

        .btn-login {
            background: #b18a4a;
            color: white;
            border: none;
            padding: 12px;
            font-weight: bold;
        }

        .btn-login:hover {
            background: #94703b;
            color: white;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <div class="text-center mb-4">
            <h3 class="brand">GRAND HORIZON</h3>
            <p class="text-muted">HOTEL MANAGEMENT SYSTEM</p>
            <hr>
            <h4 class="fw-bold">Admin Login</h4>
            <p class="text-muted small">Silakan masuk untuk mengelola data kamar.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username"
                    class="form-control"
                    value="{{ old('username') }}"
                    placeholder="Masukkan username"
                    required autofocus>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                    class="form-control"
                    placeholder="Masukkan password"
                    required>
            </div>

            <button type="submit" class="btn btn-login w-100">
                LOGIN
            </button>
        </form>

        <div class="text-center mt-4">
            <small class="text-muted">
                &copy; 2026 Grand Horizon Hotel
            </small>
        </div>
    </div>

</body>
</html>
