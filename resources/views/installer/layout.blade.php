<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Kurulum Sihirbazı') — Alaz Development</title>
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #0f172a; color: #f1f5f9; min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 2rem 1rem; line-height: 1.5; }
        .shell { width: 100%; max-width: 720px; }
        .card { background: #1e293b; border: 1px solid rgba(148,163,184,0.2); border-radius: 16px; padding: 28px; }
        h1 { font-size: 1.35rem; margin-bottom: .35rem; }
        .sub { color: #94a3b8; font-size: .9rem; margin-bottom: 1.5rem; }
        .row { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; margin-bottom: 14px; }
        .field { display: flex; flex-direction: column; gap: 5px; margin-bottom: 12px; }
        label { font-size: .84rem; font-weight: 600; color: #cbd5e1; }
        input, select { width: 100%; padding: 10px 12px; border-radius: 10px; border: 1px solid rgba(148,163,184,0.28); background: #0f172a; color: #f8fafc; font-size: .92rem; }
        .btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 18px; border-radius: 10px; border: none; font-weight: 700; font-size: .92rem; cursor: pointer; text-decoration: none; }
        .btn-primary { background: #ff6b00; color: #fff; }
        .btn-secondary { background: #334155; color: #f8fafc; }
        .alert { padding: 12px 14px; border-radius: 10px; margin-bottom: 14px; font-size: .88rem; }
        .alert-danger { background: rgba(239,68,68,.15); border: 1px solid rgba(239,68,68,.35); color: #fecaca; }
        .alert-success { background: rgba(16,185,129,.15); border: 1px solid rgba(16,185,129,.35); color: #a7f3d0; }
        .check-item { display: flex; justify-content: space-between; padding: 8px 12px; border-radius: 8px; background: rgba(15,23,42,.5); margin-bottom: 6px; font-size: .88rem; }
        .ok { color: #34d399; font-weight: 700; }
        .fail { color: #f87171; font-weight: 700; }
        .actions { display: flex; justify-content: space-between; gap: 10px; margin-top: 20px; }
        @media (max-width: 600px) { .row { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <div class="shell">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
            <strong style="font-size:1.05rem;">Alaz Development · Kurulum Sihirbazı</strong>
            <span style="font-size:.8rem; color:#94a3b8;">Adım {{ $step ?? 1 }} / 4</span>
        </div>
        <div class="card">
            @yield('content')
        </div>
    </div>
</body>
</html>
