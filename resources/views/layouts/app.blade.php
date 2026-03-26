<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Panel') }}</title>
    <style>
        body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; margin: 0; background: #0b0b0d; color: #f7f7f9; }
        a { color: inherit; }
        .container { max-width: 1100px; margin: 0 auto; padding: 24px; }
        .card { background: #121216; border: 1px solid #232327; border-radius: 12px; padding: 16px; }
        .row { display: flex; gap: 12px; flex-wrap: wrap; align-items: center; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 14px; border-radius: 10px; border: 1px solid #232327; background: #232327; color: #f7f7f9; text-decoration: none; cursor: pointer; }
        .btn-secondary { background: transparent; }
        .input { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid #232327; background: #0b0b0d; color: #f7f7f9; }
        .label { font-size: 12px; color: #b5b5bc; margin-bottom: 6px; display: block; }
        .error { color: #ffb4b4; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #232327; text-align: left; vertical-align: middle; }
        th { color: #b5b5bc; font-size: 12px; font-weight: 600; text-transform: uppercase; letter-spacing: .08em; }
        .badge { font-size: 12px; padding: 4px 8px; border-radius: 999px; border: 1px solid #232327; }
        .badge-on { background: #232327; }
        .topbar { border-bottom: 1px solid #232327; background: rgba(11,11,13,.8); position: sticky; top: 0; backdrop-filter: blur(8px); }
        .topbar-inner { max-width: 1100px; margin: 0 auto; padding: 14px 24px; display: flex; justify-content: space-between; align-items: center; }
        .muted { color: #b5b5bc; }
    </style>
</head>
<body>
    <div class="topbar">
        <div class="topbar-inner">
            <div class="row">
                <strong>{{ config('app.name', 'Panel') }}</strong>
                @auth
                    <a class="muted" href="{{ route('admin.work-photos.index') }}">Mis trabajos</a>
                @endauth
            </div>
            <div class="row">
                @auth
                    <span class="muted">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-secondary" type="submit">Salir</button>
                    </form>
                @else
                    <a class="btn btn-secondary" href="{{ route('login') }}">Ingresar</a>
                @endauth
            </div>
        </div>
    </div>

    <div class="container">
        @yield('content')
    </div>
</body>
</html>
