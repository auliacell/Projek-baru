<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Aulia Cell</title>
    <link
        href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;700;800&family=Inter:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: var(--dark);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-mesh {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.3;
            background:
                radial-gradient(circle at 0% 0%, var(--primary) 0%, transparent 40%),
                radial-gradient(circle at 100% 100%, var(--secondary) 0%, transparent 40%);
        }

        .login-card {
            background: white;
            padding: 50px 40px;
            border-radius: 32px;
            width: 100%;
            max-width: 440px;
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.5);
        }

        .brand {
            font-family: 'Lexend', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--primary);
            text-align: center;
            margin-bottom: 40px;
        }

        .form-input-premium {
            background: #f1f5f9 !important;
            border-color: #e2e8f0 !important;
            color: #0f172a !important;
        }
    </style>
</head>

<body>
    <div class="login-mesh"></div>
    <div class="login-card">
        <div class="brand">AULIA CELL</div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div style="margin-bottom: 20px;">
                <label
                    style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #475569;">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" class="form-input-premium"
                    placeholder="auliacell" required autofocus>
                @error('username') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="margin-bottom: 20px;">
                <label
                    style="display: block; margin-bottom: 8px; font-weight: 600; font-size: 14px; color: #475569;">Password</label>
                <input type="password" name="password" class="form-input-premium" placeholder="••••••••" required>
                @error('password') <div style="color: #ef4444; font-size: 13px; margin-top: 5px;">{{ $message }}</div>
                @enderror
            </div>

            <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 30px;">
            </div>

            <button type="submit" class="btn-premium btn-primary-premium"
                style="width: 100%; justify-content: center; border-radius: 12px; padding: 16px; font-size: 16px;">
                Login
            </button>
        </form>
    </div>
</body>

</html>