<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Panel') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ── Reset & base ─────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:        #09090b;
            --surface:   #111113;
            --border:    rgba(255,255,255,.06);
            --border-h:  rgba(255,255,255,.10);
            --text:      #fafafa;
            --muted:     #71717a;
            --muted-lt:  #a1a1aa;
            --danger:    #f87171;
            --radius:    12px;
            --radius-sm: 10px;
        }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            -webkit-font-smoothing: antialiased;
        }

        a { color: inherit; text-decoration: none; }

        /* ── Topbar ───────────────────────────────────── */
        .topbar {
            position: sticky;
            top: 0;
            z-index: 50;
            border-bottom: 1px solid var(--border);
            background: rgba(9,9,11,.82);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .topbar-inner {
            max-width: 1140px;
            margin: 0 auto;
            padding: 0 24px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .topbar-left,
        .topbar-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .topbar-brand {
            font-weight: 600;
            font-size: 15px;
            letter-spacing: -.02em;
        }

        .topbar-link {
            font-size: 13px;
            color: var(--muted-lt);
            transition: color .2s;
        }

        .topbar-link:hover { color: var(--text); }

        .topbar-user {
            font-size: 13px;
            color: var(--muted);
        }

        /* ── Container ────────────────────────────────── */
        .container {
            max-width: 1140px;
            margin: 0 auto;
            padding: 28px 24px 48px;
        }

        /* ── Card ─────────────────────────────────────── */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 24px;
        }

        /* ── Buttons ──────────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            padding: 9px 16px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background: var(--surface);
            color: var(--text);
            font-size: 13px;
            font-weight: 500;
            font-family: inherit;
            cursor: pointer;
            transition: background .2s, border-color .2s;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn:hover {
            background: rgba(255,255,255,.06);
            border-color: var(--border-h);
        }

        .btn-primary {
            background: #fafafa;
            color: #09090b;
            border-color: #fafafa;
        }

        .btn-primary:hover {
            opacity: .88;
            background: #fafafa;
            border-color: #fafafa;
        }

        .btn-ghost {
            background: transparent;
            border-color: transparent;
        }

        .btn-ghost:hover {
            background: rgba(255,255,255,.04);
            border-color: var(--border);
        }

        .btn-danger {
            color: var(--danger);
            border-color: rgba(248,113,113,.18);
        }

        .btn-danger:hover {
            background: rgba(248,113,113,.08);
            border-color: rgba(248,113,113,.28);
        }

        /* ── Inputs ───────────────────────────────────── */
        .input, .select {
            width: 100%;
            padding: 10px 14px;
            border-radius: var(--radius-sm);
            border: 1px solid var(--border);
            background: rgba(255,255,255,.03);
            color: var(--text);
            font-size: 14px;
            font-family: inherit;
            outline: none;
            transition: border-color .2s, box-shadow .2s;
        }

        .input:focus, .select:focus {
            border-color: rgba(255,255,255,.18);
            box-shadow: 0 0 0 3px rgba(255,255,255,.04);
        }

        .select { appearance: none; cursor: pointer; }

        .label {
            display: block;
            font-size: 13px;
            font-weight: 500;
            color: var(--muted-lt);
            margin-bottom: 8px;
        }

        .error { color: var(--danger); font-size: 12px; margin-top: 6px; }

        /* ── Utilities ────────────────────────────────── */
        .row {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
            align-items: center;
        }

        .muted { color: var(--muted); }

        /* ── Table ────────────────────────────────────── */
        .table-wrap { overflow-x: auto; -webkit-overflow-scrolling: touch; }

        table { width: 100%; border-collapse: collapse; }

        th, td {
            padding: 12px 16px;
            border-bottom: 1px solid var(--border);
            text-align: left;
            vertical-align: middle;
        }

        th {
            color: var(--muted);
            font-size: 11px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
        }

        /* ── Badge ────────────────────────────────────── */
        .badge {
            display: inline-flex;
            align-items: center;
            font-size: 12px;
            font-weight: 500;
            padding: 3px 10px;
            border-radius: 999px;
            border: 1px solid var(--border);
            color: var(--muted-lt);
        }

        .badge-on {
            background: rgba(134,239,172,.10);
            border-color: rgba(134,239,172,.22);
            color: #86efac;
        }

        /* ── Page header ──────────────────────────────── */
        .page-header {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }

        .page-header h1 {
            font-size: 22px;
            font-weight: 600;
            letter-spacing: -.02em;
        }

        .page-header .subtitle {
            color: var(--muted);
            font-size: 14px;
            margin-top: 4px;
        }

        /* ── Responsive ───────────────────────────────── */
        @media (max-width: 640px) {
            .topbar-inner { padding: 0 16px; }
            .container { padding: 20px 16px 40px; }
            .card { padding: 18px; }
            .page-header { flex-direction: column; }
            th, td { padding: 10px 12px; font-size: 13px; }
        }
    </style>
</head>
<body>
    <nav class="topbar">
        <div class="topbar-inner">
            <div class="topbar-left">
                <span class="topbar-brand">{{ config('app.name', 'Panel') }}</span>
                @auth
                    <a class="topbar-link" href="{{ route('admin.work-photos.index') }}">Mis trabajos</a>
                @endauth
            </div>
            <div class="topbar-right">
                @auth
                    <span class="topbar-user">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-ghost" type="submit">Salir</button>
                    </form>
                @else
                    <a class="btn btn-ghost" href="{{ route('login') }}">Ingresar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>
</body>
</html>
