<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Fitness</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Teko:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            width: 100%;
            max-width: 420px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.3);
            overflow: hidden;
        }

        .login-header {
            background: #D4145A;
            padding: 30px;
            text-align: center;
        }

        .login-header h2 {
            font-family: 'Teko', sans-serif;
            color: #fff;
            margin: 0;
            font-size: 32px;
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-control {
            border: 1px solid #e0e0e0;
            padding: 12px 15px 12px 45px;
            border-radius: 6px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #D4145A;
        }

        .input-group-text {
            background: #f8f9fa;
            border-right: none;
            color: #D4145A;
            border: 1px solid #e0e0e0;
            border-radius: 6px 0 0 6px;
        }

        .input-group .form-control {
            border-left: none;
        }

        .btn-login {
            background: #D4145A;
            color: #fff;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            font-weight: 600;
        }

        .btn-login:hover {
            background: #b8103f;
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="login-header">
            <h2><i class="fas fa-key me-2"></i> RESET PASSWORD</h2>
            <p class="text-white-50 mb-0 mt-2" style="font-size: 14px;">Enter your email to get a reset link</p>
        </div>

        <div class="login-body">
            <form action="{{ route('password.email') }}" method="POST">
                @csrf

                @if(session('status'))
                <div class="alert alert-success" style="font-size: 13px; padding: 10px;">
                    {{ session('status') }}
                </div>
                @endif

                <div class="mb-4">
                    <label class="form-label text-dark fw-bold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="admin@gmail.com" required>
                    </div>
                    <div class="form-text text-muted mt-2">We will email you a password reset link.</div>
                </div>

                <button type="submit" class="btn btn-login mb-3">
                    <i class="fas fa-paper-plane me-2"></i> Send Reset Link
                </button>

                <div class="text-center">
                    <a href="{{ route('login') }}" class="text-decoration-none" style="color: #1a1a2e; font-weight: 500;">
                        <i class="fas fa-arrow-left me-1"></i> Back to Login
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>