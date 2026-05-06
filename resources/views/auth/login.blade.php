<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Fitness</title>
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
            letter-spacing: 1px;
        }

        .login-body {
            padding: 40px 30px;
        }

        .form-control {
            border: 1px solid #e0e0e0;
            padding: 12px 15px 12px 45px;
            border-radius: 6px;
            font-size: 14px;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: #D4145A;
        }

        .form-control.is-invalid {
            border-color: #dc3545;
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

        .input-group .form-control.is-invalid {
            border-color: #dc3545;
        }

        .input-group .form-control.is-invalid + .input-group-text {
            border-color: #dc3545;
        }

        .invalid-feedback {
            font-size: 13px;
            font-weight: 500;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .btn-login {
            background: #D4145A;
            color: #fff;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 6px;
            font-weight: 600;
            transition: 0.3s;
        }

        .btn-login:hover {
            background: #b8103f;
            color: #fff;
        }

        .error-box {
            background: #f8d7da;
            border: 1px solid #f5c2c7;
            color: #842029;
            padding: 12px 15px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
</head>

<body>

    <div class="login-card">
        <div class="login-header">
            <h2><i class="fas fa-hand-rock me-2"></i> FITNESS</h2>
            <p class="text-white-50 mb-0 mt-2" style="font-size: 14px;">Admin Panel Login</p>
        </div>

        <div class="login-body">
            <form action="{{ route('login') }}" method="POST">
                @csrf

                <!-- General Error (both wrong) -->
                @if ($errors->has('both'))
                <div class="error-box">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ $errors->first('both') }}
                </div>
                @endif

                <!-- Email Field -->
                <div class="mb-3">
                    <label class="form-label text-dark fw-bold">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input 
                            type="email" 
                            name="email" 
                            class="form-control @error('email') is-invalid @enderror" 
                            value="{{ old('email') }}" 
                            placeholder="admin@gmail.com" 
                            required
                        >
                    </div>
                    @error('email')
                        <div class="invalid-feedback text-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Password Field -->
                <div class="mb-4">
                    <label class="form-label text-dark fw-bold">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input 
                            type="password" 
                            name="password" 
                            class="form-control @error('password') is-invalid @enderror" 
                            placeholder="**********" 
                            required
                        >
                    </div>
                    @error('password')
                        <div class="invalid-feedback text-danger">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-login mb-3">
                    <i class="fas fa-sign-in-alt me-2"></i> Sign In
                </button>

                <div class="text-center">
                      <a href="{{ route('password.request') }}" class="text-decoration-none" style="color: #D4145A; font-weight: 500;">
                        Forgot Password?
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>

</html>