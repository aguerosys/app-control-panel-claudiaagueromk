<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Ingresar — {{ config('app.name', 'Panel') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #09090b;
            color: #fafafa;
            padding: 24px;
        }

        .login-wrapper {
            width: 100%;
            max-width: 420px;
            animation: fadeUp .5s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-header {
            text-align: center;
            margin-bottom: 32px;
        }

        .login-header h1 {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -.02em;
        }

        .login-header p {
            color: #71717a;
            font-size: 14px;
            margin-top: 6px;
        }

        .login-card {
            background: #111113;
            border: 1px solid rgba(255,255,255,.06);
            border-radius: 16px;
            padding: 32px;
        }

        .field + .field { margin-top: 20px; }

        .field label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: #a1a1aa;
            margin-bottom: 8px;
        }

        .field input[type="email"],
        .field input[type="password"] {
            width: 100%;
            padding: 11px 14px;
            border-radius: 10px;
            border: 1px solid rgba(255,255,255,.08);
            background: rgba(255,255,255,.03);
            color: #fafafa;
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .field input:focus {
            border-color: rgba(255,255,255,.18);
            box-shadow: 0 0 0 3px rgba(255,255,255,.04);
        }

        .field .error-msg {
            color: #f87171;
            font-size: 12px;
            margin-top: 6px;
        }

        .options-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 13px;
        }

        .remember-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #a1a1aa;
            cursor: pointer;
            user-select: none;
        }

        .remember-label input[type="checkbox"] {
            accent-color: #fafafa;
            width: 15px;
            height: 15px;
            cursor: pointer;
        }

        .link {
            color: #a1a1aa;
            text-decoration: none;
            transition: color .2s;
        }

        .link:hover { color: #fafafa; }

        .submit-btn {
            display: block;
            width: 100%;
            margin-top: 28px;
            padding: 12px;
            border-radius: 10px;
            border: none;
            background: #fafafa;
            color: #09090b;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: opacity .2s;
        }

        .submit-btn:hover { opacity: .88; }
        .submit-btn:active { opacity: .76; }
    </style>
</head>
<body>
    <div class="login-wrapper">
        <div class="login-header">
            <h1>Bienvenida</h1>
            <p>Ingresá con tu cuenta para continuar</p>
        </div>

        <div class="login-card">
            <form method="POST" action="{{ url('/login') }}">
                @csrf

                <div class="field">
                    <label for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
                    @error('email')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="field">
                    <label for="password">Contraseña</label>
                    <input id="password" name="password" type="password" required>
                    @error('password')
                        <div class="error-msg">{{ $message }}</div>
                    @enderror
                </div>

                <div class="options-row">
                    <label class="remember-label">
                        <input name="remember" type="checkbox" value="1"> Recordarme
                    </label>
                    <a class="link" href="{{ route('register') }}">Crear cuenta</a>
                </div>

                <button class="submit-btn" type="submit">Entrar</button>
            </form>
        </div>
    </div>
</body>
</html>
