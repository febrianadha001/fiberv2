<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Login - Sistem Monitoring Logistik Fiber">
    <title>Login - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    <style>
        * { font-family: 'Inter', sans-serif; }

        body {
            background: linear-gradient(135deg, #0f172a 0%, #1e3a5f 50%, #0f172a 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            position: relative;
            overflow: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle at 30% 40%, rgba(13,110,253,.12) 0%, transparent 50%),
                        radial-gradient(circle at 70% 60%, rgba(99,102,241,.08) 0%, transparent 50%);
            animation: bgMove 15s ease-in-out infinite alternate;
        }

        @keyframes bgMove {
            0% { transform: translate(0, 0) rotate(0deg); }
            100% { transform: translate(2%, 2%) rotate(5deg); }
        }

        .login-card {
            background: rgba(255,255,255,.97);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 25px 60px rgba(0,0,0,.3), 0 0 0 1px rgba(255,255,255,.05);
            padding: 2.5rem;
            width: 100%;
            max-width: 420px;
            position: relative;
            z-index: 1;
            animation: slideUp .5s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .login-logo {
            width: 64px;
            height: 64px;
            background: linear-gradient(135deg, #0d6efd, #0a58ca);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.25rem;
            font-size: 1.6rem;
            color: #fff;
            box-shadow: 0 8px 20px rgba(13,110,253,.35);
        }

        .login-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1a1f2e;
            text-align: center;
            margin-bottom: .25rem;
        }

        .login-subtitle {
            font-size: .85rem;
            color: #6c757d;
            text-align: center;
            margin-bottom: 2rem;
        }

        .form-label {
            font-weight: 500;
            font-size: .875rem;
            color: #374151;
            margin-bottom: .4rem;
        }

        .form-control {
            border-radius: 10px;
            border: 1.5px solid #e5e7eb;
            padding: .6rem .875rem;
            font-size: .9rem;
            transition: all .2s ease;
        }

        .form-control:focus {
            border-color: #0d6efd;
            box-shadow: 0 0 0 3px rgba(13,110,253,.12);
        }

        .input-group-text {
            border-radius: 10px 0 0 10px;
            background: #f9fafb;
            border: 1.5px solid #e5e7eb;
            border-right: none;
            color: #6c757d;
        }

        .input-group .form-control { border-radius: 0 10px 10px 0; border-left: none; }
        .input-group .form-control:focus { border-left: none; }

        .btn-login {
            background: linear-gradient(135deg, #0d6efd, #0b5ed7);
            border: none;
            border-radius: 10px;
            padding: .7rem;
            font-weight: 600;
            font-size: .95rem;
            letter-spacing: .3px;
            transition: all .2s ease;
            box-shadow: 0 4px 12px rgba(13,110,253,.3);
        }

        .btn-login:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(13,110,253,.4);
        }

        .btn-login:active { transform: translateY(0); }

        .form-check-input:checked { background-color: #0d6efd; border-color: #0d6efd; }

        .alert { border-radius: 10px; font-size: .875rem; }

        .copyright {
            text-align: center;
            margin-top: 1.5rem;
            font-size: .75rem;
            color: rgba(255,255,255,.4);
            position: relative;
            z-index: 1;
        }
    </style>
</head>
<body>
    <div>
        <div class="login-card">
            <!-- Logo -->
            <div class="login-logo">
                <i class="fas fa-truck"></i>
            </div>

            <div class="login-title">{{ config('app.name') }}</div>
            <div class="login-subtitle">Sistem Monitoring Logistik Fiber</div>

            <!-- Session Status -->
            @if (session('status'))
            <div class="alert alert-success mb-3">{{ session('status') }}</div>
            @endif

            <!-- Errors -->
            @if ($errors->any())
            <div class="alert alert-danger mb-3">
                <i class="fas fa-exclamation-circle me-1"></i>
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label">Alamat Email</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                            id="email" name="email" value="{{ old('email') }}" required autofocus
                            autocomplete="username" placeholder="email@contoh.com">
                    </div>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" class="form-control @error('password') is-invalid @enderror"
                            id="password" name="password" required autocomplete="current-password"
                            placeholder="Masukkan password Anda">
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember_me">
                        <label class="form-check-label text-muted" for="remember_me" style="font-size:.875rem;">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100 text-white">
                    <i class="fas fa-sign-in-alt me-2"></i>Masuk ke Sistem
                </button>
            </form>
        </div>

        <div class="copyright">
            &copy; {{ date('Y') }} {{ config('app.name') }} — Internal System
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
