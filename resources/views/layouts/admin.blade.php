<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7f2">
    <title>@yield('title', 'Kelola Lokasi Kakao') | SIG Lampung</title>
    <link rel="preconnect" href="https://unpkg.com">
    <link rel="preconnect" href="https://tile.openstreetmap.org">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        :root { font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #17231d; background: #f5f7f2; font-synthesis: none; text-rendering: optimizeLegibility; }
        * { box-sizing: border-box; }
        body { margin: 0; min-width: 320px; min-height: 100vh; }
        button, input, select, textarea { font: inherit; }
        a { color: #26734d; text-decoration: none; }
        .topbar { min-height: 68px; display: flex; align-items: center; justify-content: space-between; gap: 16px; padding: 12px clamp(18px, 5vw, 72px); background: #fff; border-bottom: 1px solid #e8ece5; }
        .brand { color: #17231d; font-size: 13px; font-weight: 750; letter-spacing: .08em; }
        .top-actions { display: flex; align-items: center; flex-wrap: wrap; gap: 14px; color: #68766e; font-size: 12px; }
        .top-actions form { margin: 0; }
        .link-button { padding: 0; border: 0; background: transparent; color: #26734d; cursor: pointer; }
        main { width: min(1180px, 100%); margin: 0 auto; padding: 32px clamp(16px, 4vw, 48px) 48px; }
        h1 { margin: 0; font-size: clamp(24px, 4vw, 32px); letter-spacing: -.04em; }
        .lead { margin: 8px 0 24px; color: #68766e; font-size: 13px; line-height: 1.6; }
        .toolbar, .filters, .actions { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; }
        .toolbar { justify-content: space-between; margin-bottom: 16px; }
        .filters { margin-bottom: 16px; }
        .card { padding: 20px; border: 1px solid #e4e9e1; border-radius: 16px; background: #fff; box-shadow: 0 10px 35px rgba(27, 47, 34, .045); }
        .button { display: inline-flex; min-height: 38px; align-items: center; justify-content: center; padding: 0 13px; border: 1px solid #dfe6dd; border-radius: 9px; background: #fff; color: #344a3c; font-size: 12px; font-weight: 650; cursor: pointer; }
        .button-primary { border-color: #26734d; background: #26734d; color: #fff; }
        .button-danger { border-color: #e8d4d1; color: #9c3d32; }
        .field { display: grid; gap: 6px; min-width: 0; }
        .field label { color: #526158; font-size: 11px; font-weight: 700; }
        .field input, .field select, .field textarea { width: 100%; min-height: 40px; padding: 8px 10px; border: 1px solid #dfe6dd; border-radius: 9px; outline: none; background: #fff; color: #26352c; font-size: 12px; }
        .field textarea { min-height: 76px; resize: vertical; }
        .coordinate-map { width: 100%; height: 350px; overflow: hidden; border: 1px solid #dfe6dd; border-radius: 11px; background: #edf2eb; }
        .coordinate-map-help { margin: 0; color: #68766e; font-size: 12px; line-height: 1.5; }
        .coordinate-map-status { margin: 0; color: #526158; font-size: 11px; line-height: 1.5; }
        .field input:focus, .field select:focus, .field textarea:focus { border-color: #53a477; box-shadow: 0 0 0 3px rgba(83, 164, 119, .13); }
        .field-error { color: #a23d32; font-size: 11px; }
        .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; }
        .form-grid .wide { grid-column: 1 / -1; }
        .checkbox { display: flex; align-items: center; gap: 8px; color: #526158; font-size: 12px; }
        .checkbox input { width: 16px; height: 16px; accent-color: #26734d; }
        .notice { margin-bottom: 16px; padding: 11px 13px; border: 1px solid #d6eadb; border-radius: 10px; background: #f0f8f1; color: #286341; font-size: 12px; }
        .error-list { margin: 0 0 16px; padding: 12px 14px 12px 30px; border: 1px solid #f0d7d2; border-radius: 10px; background: #fff7f5; color: #943d32; font-size: 12px; }
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; text-align: left; }
        th, td { padding: 11px 9px; border-bottom: 1px solid #edf0eb; vertical-align: middle; font-size: 12px; }
        th { color: #718078; font-size: 10px; letter-spacing: .04em; text-transform: uppercase; }
        td small { display: block; margin-top: 3px; color: #7a877f; }
        .actions form { margin: 0; }
        .empty { padding: 28px 12px; color: #718078; text-align: center; font-size: 12px; }
        .pagination { margin-top: 16px; }
        .pagination nav { display: flex; justify-content: center; }
        .pagination a, .pagination span { display: inline-block; padding: 7px 10px; border: 1px solid #e5eae2; color: #45554a; font-size: 11px; }
        .pagination [aria-current="page"] span { background: #26734d; color: #fff; }
        @media (max-width: 650px) { .topbar { align-items: flex-start; } .top-actions { flex-wrap: wrap; justify-content: flex-end; } .form-grid { grid-template-columns: 1fr; } .form-grid .wide { grid-column: auto; } .card { padding: 15px; } }
    </style>
</head>
<body>
    <header class="topbar">
        <a class="brand" href="{{ route('map') }}">SIG LAMPUNG · ADMIN</a>
        <div class="top-actions">
            @auth
                <a href="{{ route('admin.locations.index') }}">Lokasi kakao</a>
                <a href="{{ route('admin.climate.index') }}">Data runtun waktu</a>
                <span>{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="link-button" type="submit">Keluar</button>
                </form>
            @else
                <a href="{{ route('map') }}">Kembali ke peta</a>
            @endauth
        </div>
    </header>
    <main>
        @if (session('status'))
            <div class="notice" role="status">
                {{ session('status') }}
                @if (session('map_url'))
                    <a href="{{ session('map_url') }}" style="margin-left: 10px; font-weight: 700; text-decoration: underline;">Lihat perubahan di peta →</a>
                @endif
            </div>
        @endif
        @if ($errors->any())
            <ul class="error-list" role="alert">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        @endif
        @yield('content')
    </main>
</body>
</html>
