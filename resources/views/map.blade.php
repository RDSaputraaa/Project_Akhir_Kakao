<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7f2">
    <title>Peta Administrasi Lampung | SIG</title>
    <link rel="preconnect" href="https://unpkg.com">
    <link rel="preconnect" href="https://server.arcgisonline.com">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            color: #17231d;
            background: #f5f7f2;
            font-synthesis: none;
            text-rendering: optimizeLegibility;
        }

        * { box-sizing: border-box; }
        body { margin: 0; min-width: 320px; min-height: 100vh; overflow: hidden; }
        button, input, select { font: inherit; }
        .topbar {
            position: fixed;
            z-index: 1200;
            inset: 0 0 auto;
            min-height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding: 8px clamp(12px, 2vw, 24px);
            background: transparent;
            border-bottom: 0;
            box-shadow: none;
            backdrop-filter: none;
        }
        .topbar-leading { display: flex; align-items: center; gap: 18px; }
        .brand {
            display: flex;
            align-items: center;
            gap: 11px;
            padding: 4px 11px 4px 5px;
            border: 1px solid #dce7dc;
            border-radius: 10px;
            background: rgba(255, 255, 255, .8);
        }
        .brand-mark {
            display: grid;
            width: 40px;
            height: 40px;
            place-items: center;
            border-radius: 14px;
            background: linear-gradient(145deg, #37815b, #1d5e3d);
            color: #fff;
            box-shadow: 0 4px 10px rgba(38, 115, 77, .22);
        }
        .brand-mark svg { width: 22px; height: 22px; }
        .brand-copy { display: grid; gap: 3px; }
        .brand-copy strong { color: #20382b; font-size: 13px; font-weight: 800; letter-spacing: .09em; }
        .brand-copy small { color: #7a877f; font-size: 9px; font-weight: 650; letter-spacing: .11em; text-transform: uppercase; }
        .topbar-note { color: #708078; font-size: 13px; }
        .topbar-action {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 38px;
            padding: 0 13px;
            border: 1px solid #dfe6dd;
            border-radius: 10px;
            background: rgba(255, 255, 255, .82);
            color: #315d43;
            font-size: 12px;
            font-weight: 700;
            text-decoration: none;
            transition: background .18s ease, border-color .18s ease, transform .18s ease;
        }
        .topbar-action:hover { transform: translateY(-1px); border-color: #b8d2bf; background: #f0f7f1; }
        .topbar-action-primary { border-color: #26734d; background: #26734d; color: #fff; box-shadow: 0 4px 12px rgba(38, 115, 77, .18); }
        .topbar-action-primary:hover { border-color: #1d5e3d; background: #1d5e3d; color: #fff; }
        .topbar-actions { display: flex; align-items: center; gap: 8px; }
        .panel-toggle {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            min-height: 38px;
            padding: 0 12px;
            border: 1px solid #dce7dc;
            border-radius: 10px;
            background: rgba(255, 255, 255, .8);
            color: #315d43;
            font-size: 12px;
            font-weight: 650;
            cursor: pointer;
            transition: background .18s ease, border-color .18s ease;
        }
        .panel-toggle:hover { border-color: #b8d2bf; background: #f0f7f1; }
        .panel-toggle-icon { display: grid; gap: 3px; width: 15px; }
        .panel-toggle-icon i { display: block; height: 2px; border-radius: 2px; background: currentColor; }
        main { position: fixed; inset: 0; width: auto; margin: 0; padding: 0; }
        .intro { margin-bottom: 24px; }
        .eyebrow { margin: 0 0 8px; color: #37815b; font-size: 11px; font-weight: 750; letter-spacing: .15em; text-transform: uppercase; }
        h1 { margin: 0; font-size: clamp(26px, 4vw, 38px); line-height: 1.15; letter-spacing: -.04em; }
        .subtitle { margin: 10px 0 0; color: #68766e; font-size: 14px; line-height: 1.6; }
        .workspace { position: absolute; inset: 0; display: block; }
        .panel, .map-card { overflow: hidden; border: 1px solid #e4e9e1; border-radius: 18px; background: white; box-shadow: 0 10px 35px rgba(27, 47, 34, .045); }
        .panel {
            position: absolute;
            z-index: 1100;
            top: 76px;
            bottom: 14px;
            left: 14px;
            width: min(340px, calc(100vw - 28px));
            overflow-x: hidden;
            overflow-y: auto;
            padding: 20px;
            transition: transform .24s ease, visibility .24s ease;
        }
        body.panel-collapsed .panel { visibility: hidden; transform: translateX(calc(-100% - 20px)); }
        .legend-panel {
            left: auto;
            right: 14px;
            width: min(360px, calc(100vw - 28px));
            transform: translateX(calc(100% + 20px));
            visibility: hidden;
        }
        body.legend-panel-open .legend-panel {
            visibility: visible;
            transform: translateX(0);
        }
        .legend-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            margin: 14px 0 8px;
            padding-bottom: 6px;
            border-bottom: 1px solid #e4e9e1;
        }
        .legend-toolbar-title {
            font-size: 11px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
            color: #526158;
        }
        .legend-bulk-btn {
            padding: 4px 8px;
            border: 1px solid #d5e0d7;
            border-radius: 6px;
            background: #f5f8f5;
            color: #2f6b47;
            font-size: 11px;
            font-weight: 650;
            cursor: pointer;
        }
        .legend-bulk-btn:hover { background: #e8f2ea; border-color: #b8d2bf; }
        .legend-kabupaten-list { display: grid; gap: 2px; }
        .legend-kabupaten-item {
            border-bottom: 1px solid #eef2ec;
            background: transparent;
        }
        .legend-kabupaten-item summary {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 4px;
            cursor: pointer;
            list-style: none;
            font-size: 12px;
            font-weight: 650;
            color: #24352a;
        }
        .legend-kabupaten-item summary:hover { background: #f7faf7; border-radius: 6px; }
        .legend-kabupaten-item summary::-webkit-details-marker { display: none; }
        .legend-kabupaten-item[open] summary {
            background: #f3f8f4;
            border-radius: 6px;
        }
        .legend-kab-left { display: flex; align-items: center; gap: 8px; min-width: 0; }
        .legend-kab-dot {
            width: 10px;
            height: 10px;
            border-radius: 999px;
            flex-shrink: 0;
            background: #2f6b47;
        }
        .legend-kab-meta {
            font-size: 11px;
            font-weight: 600;
            color: #6a786f;
            white-space: nowrap;
        }
        .legend-kecamatan-list {
            display: grid;
            gap: 6px;
            padding: 10px 12px;
            background: #fff;
        }
        .legend-kecamatan-row {
            display: grid;
            gap: 5px;
            font-size: 11.5px;
            color: #24352a;
            padding: 8px 10px;
            border-radius: 8px;
            background: #f7faf7;
            border: 1px solid #e8efe9;
        }
        .legend-kec-top {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 6px;
        }
        .legend-kec-name { font-weight: 650; }
        .legend-kec-badges { display: flex; flex-wrap: wrap; gap: 4px; }
        .legend-prog-badge {
            padding: 2px 6px;
            border-radius: 999px;
            font-size: 10px;
            font-weight: 650;
            line-height: 1.2;
        }
        .legend-prog-peremajaan { background: #e6f2ec; color: #246341; }
        .legend-prog-perluasan { background: #e8eff8; color: #26548a; }
        .legend-kec-stats {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            color: #637369;
            font-size: 11px;
        }
        .legend-kec-bar {
            height: 4px;
            border-radius: 999px;
            background: #e3ebe5;
            overflow: hidden;
        }
        .legend-kec-bar > i {
            display: block;
            height: 100%;
            border-radius: 999px;
            background: #37815b;
        }
        .panel h2 { margin: 0; font-size: 15px; letter-spacing: -.02em; }
        .panel-copy { margin: 6px 0 20px; color: #7a877f; font-size: 12px; line-height: 1.5; }
        .field { display: block; margin: 0 0 16px; }
        .field span { display: block; margin-bottom: 7px; color: #526158; font-size: 11px; font-weight: 700; }
        .field input, .field select {
            width: 100%;
            min-height: 42px;
            padding: 0 12px;
            border: 1px solid #dfe6dd;
            border-radius: 10px;
            outline: none;
            background: #fff;
            color: #26352c;
            font-size: 12px;
        }
        .field input:disabled { cursor: not-allowed; background: #f5f7f4; color: #8a958d; }
        .field input:focus, .field select:focus { border-color: #53a477; box-shadow: 0 0 0 3px rgba(83, 164, 119, .13); }
        .breadcrumbs { display: flex; flex-wrap: wrap; align-items: center; gap: 6px; margin: 0 0 14px; }
        .breadcrumbs button { padding: 0; border: 0; background: transparent; color: #37815b; font-size: 11px; font-weight: 650; cursor: pointer; }
        .breadcrumbs button[aria-current="page"] { color: #35433a; cursor: default; }
        .breadcrumbs span { color: #9aa59d; font-size: 11px; }
        .stats { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 21px 0 17px; }
        .stat { padding: 13px; border-radius: 12px; background: #f5f8f3; }
        .stat strong { display: block; font-size: 20px; letter-spacing: -.04em; }
        .stat span { display: block; margin-top: 4px; color: #7a877f; font-size: 10px; }
        .result-count { margin: 0; color: #627068; font-size: 11px; }
        .spatial-analysis { margin-top: 14px; padding: 12px; border: 1px solid #dfe9df; border-radius: 11px; background: #f6f9f4; }
        .spatial-analysis strong { display: block; color: #344a3c; font-size: 11px; }
        .spatial-analysis p { margin: 5px 0 0; color: #68766e; font-size: 10px; line-height: 1.5; }
        .radius-controls { display: grid; grid-template-columns: 1fr auto; gap: 8px; align-items: center; margin-top: 10px; padding-top: 10px; border-top: 1px dashed #d5e2d5; }
        .radius-toggle { display: flex; align-items: center; gap: 7px; color: #344a3c; font-size: 11px; font-weight: 650; cursor: pointer; }
        .radius-toggle input { width: 15px; height: 15px; margin: 0; accent-color: #2f6d8a; }
        .radius-controls select { min-height: 30px; padding: 0 8px; border: 1px solid #d5e2d5; border-radius: 8px; background: #fff; color: #26352c; font-size: 11px; }
        .thematic-box { margin-bottom: 16px; padding: 12px; border: 1px solid #dfe9df; border-radius: 12px; background: #f8faf6; }
        .thematic-box .field { margin-bottom: 10px; }
        .thematic-box .field:last-child { margin-bottom: 0; }
        .thematic-desc { margin: 6px 0 0; color: #68766e; font-size: 10px; line-height: 1.45; }
        .year-filter-box { margin: 10px 0 8px; padding: 10px; border: 1px solid #dfe9df; border-radius: 10px; background: #f8fbf8; }
        .year-filter-label { display: block; margin-bottom: 6px; font-size: 10px; font-weight: 700; letter-spacing: 0.04em; text-transform: uppercase; color: #54665b; }
        .year-filter-pills { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 4px; padding: 3px; border-radius: 8px; background: #e8f0e9; }
        .year-pill-btn { border: 0; border-radius: 6px; padding: 6px 8px; background: transparent; color: #4a5e52; font-size: 11px; font-weight: 600; cursor: pointer; transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease; }
        .year-pill-btn:hover { color: #244530; }
        .year-pill-btn.is-active { background: #2c5e3b; color: #ffffff; box-shadow: 0 1px 3px rgba(24, 54, 34, 0.22); }
        .map-legend {
            position: absolute;
            z-index: 500;
            bottom: 16px;
            left: 14px;
            max-width: 245px;
            padding: 10px 12px;
            border: 1px solid rgba(226, 232, 224, .95);
            border-radius: 11px;
            background: rgba(255, 255, 255, .95);
            box-shadow: 0 4px 16px rgba(27, 47, 34, .1);
            font-size: 10px;
            color: #344a3c;
        }
        .map-legend strong { display: block; margin-bottom: 6px; font-size: 11px; }
        .legend-item { display: flex; align-items: center; gap: 7px; margin-top: 4px; color: #526158; }
        .legend-swatch { width: 14px; height: 11px; border-radius: 3px; border: 1px solid rgba(0,0,0,.12); flex: 0 0 auto; }
        .legend-circle { border-radius: 50%; border: 1.5px solid #fff; box-shadow: 0 0 0 1px rgba(0,0,0,.22); flex: 0 0 auto; }
        .divider { height: 1px; margin: 19px 0; background: #edf0eb; }
        .layer-details { margin-top: 19px; border-top: 1px solid #edf0eb; }
        .layer-details summary { padding: 14px 0 8px; color: #344a3c; font-size: 12px; font-weight: 700; cursor: pointer; }
        .layer-details summary small { display: block; margin-top: 4px; color: #7a877f; font-size: 10px; font-weight: 400; }
        .layer-list { padding-top: 2px; }
        .site-toggle { display: grid; grid-template-columns: 16px 12px minmax(0, 1fr); align-items: center; gap: 9px; margin-top: 8px; padding: 9px; border: 1px solid #e8ece5; border-radius: 11px; cursor: pointer; }
        .site-toggle[hidden] { display: none !important; }
        .site-toggle input { width: 16px; height: 16px; margin: 0; accent-color: #8a4b2f; }
        .site-toggle-copy strong, .site-toggle-copy small { display: block; }
        .site-toggle-copy strong { color: #344a3c; font-size: 11px; }
        .site-toggle-copy small { margin-top: 3px; color: #7a877f; font-size: 10px; }
        .site-toggle-copy .site-status { margin-top: 4px; color: #718078; font-size: 9px; line-height: 1.4; }
        .site-marker-legend { width: 12px; height: 12px; flex: 0 0 auto; border: 2px solid #fff; border-radius: 50%; background: #8a4b2f; box-shadow: 0 0 0 1px #8a4b2f; }
        .site-marker-legend-south { background: #2f6d8a; box-shadow: 0 0 0 1px #2f6d8a; }
        .site-marker-legend-west-rejuvenation { background: #6a8f3c; box-shadow: 0 0 0 1px #6a8f3c; }
        .site-marker-legend-west-expansion { background: #9a5c9e; box-shadow: 0 0 0 1px #9a5c9e; }
        .site-marker-legend-mesuji { background: #d57835; box-shadow: 0 0 0 1px #d57835; }
        .site-marker-legend-tubaba { background: #267f8f; box-shadow: 0 0 0 1px #267f8f; }
        .site-marker-legend-lampung-timur { background: #6d5aa5; box-shadow: 0 0 0 1px #6d5aa5; }
        .site-marker-legend-lampung-tengah { background: #c4872b; box-shadow: 0 0 0 1px #c4872b; }
        .site-marker-legend-database { background: #d94f4f; box-shadow: 0 0 0 1px #d94f4f; }
        .site-polygon-legend { width: 14px; height: 11px; flex: 0 0 auto; border: 1.5px solid #b45309; border-radius: 3px; background: rgba(250, 204, 21, .63); }
        .source-note { margin: 16px 0 0; color: #869189; font-size: 10px; line-height: 1.6; }
        .map-card { position: absolute; inset: 0; min-height: 0; border: 0; border-radius: 0; box-shadow: none; }
        #map { position: absolute; inset: 0; min-height: 0; background: #edf2eb; }
        .map-tag {
            position: absolute;
            z-index: 500;
            top: 76px;
            right: 16px;
            padding: 9px 12px;
            border: 1px solid rgba(226, 232, 224, .9);
            border-radius: 10px;
            background: rgba(255, 255, 255, .94);
            color: #405248;
            font-size: 11px;
            font-weight: 650;
            box-shadow: 0 3px 12px rgba(30, 48, 36, .08);
            pointer-events: none;
            transition: top .2s ease;
        }
        .map-error { display: none; position: absolute; z-index: 600; inset: 0; place-items: center; padding: 24px; background: rgba(255,255,255,.92); text-align: center; }
        .map-error.visible { display: grid; }
        .map-error strong { display: block; margin-bottom: 6px; color: #8e382f; font-size: 14px; }
        .map-error span { color: #68766e; font-size: 12px; line-height: 1.5; }
        .leaflet-popup-content-wrapper { border-radius: 12px; }
        .popup-title { margin: 0 0 8px; color: #20352a; font-size: 14px; font-weight: 750; }
        .popup-row { margin: 4px 0; color: #617168; font-size: 11px; }
        .popup-row strong { color: #344a3c; }
        .leaflet-tooltip.map-label { max-width: 130px; padding: 0; border: 0; border-radius: 0; background: transparent; color: #17231d; box-shadow: none; font-size: 10px; font-weight: 800; line-height: 1.2; text-align: center; white-space: normal; text-shadow: -1px -1px 0 #fff, 1px -1px 0 #fff, -1px 1px 0 #fff, 1px 1px 0 #fff, 0 1px 3px rgba(255, 255, 255, .95); pointer-events: none; }
        .leaflet-tooltip.map-label small { display: block; margin-top: 1px; font-size: 8.5px; font-weight: 700; color: #204632; }
        .leaflet-tooltip.map-label::before { display: none; }
        .leaflet-tooltip.map-label-kecamatan { font-size: 9px; }
        .leaflet-tooltip.map-label-desa { max-width: 100px; font-size: 8px; font-weight: 800; }
        .leaflet-control-zoom a { color: #345743 !important; }

        @media (max-width: 760px) {
            .topbar { min-height: 60px; flex-wrap: wrap; gap: 7px; padding-top: 8px; padding-bottom: 8px; }
            .topbar-leading { width: 100%; justify-content: space-between; }
            .topbar-actions { width: 100%; flex-wrap: wrap; justify-content: flex-start; }
            .topbar-action { padding: 8px 9px; font-size: 11px; }
            .topbar-note { display: none; }
            .panel { top: 108px; bottom: 12px; left: 12px; width: min(360px, calc(100vw - 24px)); }
            .map-tag { top: 108px; right: 12px; }
            .panel { padding: 17px; }
            .filter-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
            .filter-row .field { min-width: 0; }
        }
        @media (max-width: 430px) {
            .topbar-leading { gap: 8px; }
            .brand { gap: 8px; }
            .brand-mark { width: 34px; height: 34px; border-radius: 11px; }
            .brand-copy strong { font-size: 11px; }
            .brand-copy small { font-size: 8px; }
            .panel-toggle { min-height: 34px; padding: 0 9px; font-size: 11px; }
            .topbar-actions { gap: 5px; }
            .topbar-action { padding: 7px 8px; font-size: 10px; }
            .panel { top: 104px; }
            .map-tag { top: 104px; }
            .filter-row { grid-template-columns: 1fr; gap: 0; }
        }
        .leaflet-tooltip-pane { z-index: 550 !important; }
        .leaflet-marker-pane { z-index: 650 !important; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="topbar-leading">
            <div class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none"><path d="M3.5 6.5 8.5 4l7 3 5-2.5v13L15.5 20l-7-3-5 2.5v-13Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.5 4v13m7-10v13" stroke="currentColor" stroke-width="1.7"/></svg>
                </span>
                <span class="brand-copy">
                    <strong>SIG KAKAO LAMPUNG</strong>
                    <small>Peta &amp; informasi spasial</small>
                </span>
            </div>
            <button class="panel-toggle" id="panel-toggle" type="button" aria-controls="map-panel" aria-expanded="true" aria-label="Sembunyikan panel fitur peta">
                <span class="panel-toggle-icon" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="panel-toggle-label">Panel fitur</span>
            </button>
        </div>
        <nav class="topbar-actions" aria-label="Navigasi peta dan data">
            <button class="panel-toggle" id="legend-panel-toggle" type="button" aria-controls="legend-panel" aria-expanded="false" aria-label="Tampilkan panel legenda kakao">
                <span class="panel-toggle-icon" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="panel-toggle-label">Legenda</span>
            </button>
            @if (auth()->check() && auth()->user()->is_admin)
                <a class="topbar-action" href="{{ route('admin.locations.create') }}">+ Tambah titik</a>
                <a class="topbar-action" href="{{ route('admin.locations.index') }}">Kelola lokasi</a>
                <a class="topbar-action" href="{{ route('admin.climate.index') }}">Runtun waktu</a>
            @else
                <a class="topbar-action topbar-action-primary" href="{{ route('login') }}">Login</a>
            @endif
        </nav>
    </header>

    <main>
        <section class="workspace" aria-label="Peta administrasi kecamatan">
            <aside class="panel" id="map-panel" aria-label="Panel fitur peta" aria-hidden="false">
                <h2>Jelajahi wilayah</h2>
                <p class="panel-copy">Pilih batas wilayah di peta untuk masuk ke tingkat administrasi berikutnya.</p>

                <nav class="breadcrumbs" id="breadcrumbs" aria-label="Navigasi tingkat peta"></nav>

                <section class="thematic-box" aria-label="Pemilih 7 peta tematik dan periode">
                    <label class="field">
                        <span>Peta Tematik (P1–P7)</span>
                        <select id="thematic-map">
                            <option value="p1">P1 · Sebaran Program Kakao (Nominal)</option>
                            <option value="p2">P2 · Indeks Vegetasi NDVI (Choropleth)</option>
                            <option value="p3">P3 · Curah Hujan CHIRPS (Choropleth)</option>
                            <option value="p4">P4 · Luas Lahan Bantuan (Proporsional)</option>
                            <option value="p5">P5 · Kepadatan &amp; Verifikasi (Spasial)</option>
                            <option value="p6">P6 · Skor Prioritas Peremajaan</option>
                            <option value="p7">P7 · Skor Prioritas Perluasan</option>
                        </select>
                    </label>
                    <label class="field" id="periode-field" hidden>
                        <span>Periode Runtun Waktu</span>
                        <select id="periode-select"></select>
                    </label>
                    <p class="thematic-desc" id="thematic-desc">Simbologi kategori membedakan titik program peremajaan &amp; perluasan kakao per kabupaten.</p>
                </section>

                <label class="field">
                    <span id="search-label">Cari kabupaten/kota</span>
                    <input id="search" type="search" placeholder="Contoh: Lampung Selatan" autocomplete="off">
                </label>

                <div class="stats">
                    <div class="stat"><strong id="total-count">—</strong><span id="total-label">BATAS WILAYAH</span></div>
                    <div class="stat"><strong id="current-level">—</strong><span>LEVEL PETA</span></div>
                </div>
                <p class="result-count" id="result-count" aria-live="polite">Memuat data peta...</p>
                <section class="spatial-analysis" aria-labelledby="spatial-analysis-title">
                    <strong id="spatial-analysis-title">Analisis spasial (Wilayah &amp; Radius)</strong>
                    <p id="spatial-analysis-status" aria-live="polite">Klik poligon kabupaten, kecamatan, atau desa untuk menghitung titik kakao di dalam batasnya.</p>
                    <div class="radius-controls">
                        <label class="radius-toggle" for="radius-mode-toggle">
                            <input id="radius-mode-toggle" type="checkbox">
                            <span>Mode analisis radius</span>
                        </label>
                        <select id="radius-km-select" aria-label="Jarak radius analisis">
                            <option value="5">5 km</option>
                            <option value="10" selected>10 km</option>
                            <option value="25">25 km</option>
                            <option value="50">50 km</option>
                        </select>
                    </div>
                </section>

                <details class="layer-details" hidden>
                    <summary>Layer lokasi kakao<small>Atur layer titik</small></summary>
                    <div class="layer-list">
                        <label class="site-toggle" for="cocoa-sites-toggle" data-years="2026">
                            <input id="cocoa-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Way Kanan</strong><small>Usulan CPCL Tahun Anggaran 2026</small><small class="site-status" id="site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="rejuvenation-sites-toggle" data-years="2026">
                            <input id="rejuvenation-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend site-marker-legend-south"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Lampung Selatan</strong><small>Program peremajaan Tahun Anggaran 2026</small><small class="site-status" id="rejuvenation-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="west-rejuvenation-sites-toggle" data-years="2026">
                            <input id="west-rejuvenation-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend site-marker-legend-west-rejuvenation"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Lampung Barat</strong><small>Program peremajaan Tahun Anggaran 2026</small><small class="site-status" id="west-rejuvenation-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="west-expansion-sites-toggle" data-years="2026">
                            <input id="west-expansion-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend site-marker-legend-west-expansion"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Lampung Barat</strong><small>Program perluasan Tahun Anggaran 2026</small><small class="site-status" id="west-expansion-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="mesuji-expansion-sites-toggle" data-years="2026">
                            <input id="mesuji-expansion-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend site-marker-legend-mesuji"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Mesuji</strong><small>Program perluasan Tahun Anggaran 2026</small><small class="site-status" id="mesuji-expansion-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="tubaba-expansion-sites-toggle" data-years="2026">
                            <input id="tubaba-expansion-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend site-marker-legend-tubaba"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Tulang Bawang Barat</strong><small>Program perluasan Tahun Anggaran 2026</small><small class="site-status" id="tubaba-expansion-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="lampung-timur-rejuvenation-sites-toggle" data-years="2025,2026">
                            <input id="lampung-timur-rejuvenation-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend site-marker-legend-lampung-timur"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Lampung Timur</strong><small>Program peremajaan Tahun Anggaran 2025 &amp; 2026</small><small class="site-status" id="lampung-timur-rejuvenation-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="lampung-tengah-expansion-sites-toggle" data-years="2025,2026">
                            <input id="lampung-tengah-expansion-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend site-marker-legend-lampung-tengah"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Lampung Tengah</strong><small>Program perluasan Tahun Anggaran 2025 &amp; 2026</small><small class="site-status" id="lampung-tengah-expansion-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="lampung-tengah-rejuvenation-sites-toggle" data-years="2025">
                            <input id="lampung-tengah-rejuvenation-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend" style="background:#b04a6f;"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Lampung Tengah (2025)</strong><small>Program peremajaan Tahun Anggaran 2025</small><small class="site-status" id="lampung-tengah-rejuvenation-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="pesawaran-expansion-sites-toggle" data-years="2025">
                            <input id="pesawaran-expansion-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend" style="background:#3a8f6e;"></span>
                            <span class="site-toggle-copy"><strong>Kakao · Pesawaran (2025)</strong><small>Program perluasan Tahun Anggaran 2025</small><small class="site-status" id="pesawaran-expansion-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" id="additional-sites-toggle-row" for="additional-sites-toggle" hidden>
                            <input id="additional-sites-toggle" type="checkbox" checked>
                            <span class="site-marker-legend site-marker-legend-database"></span>
                            <span class="site-toggle-copy"><strong>Lokasi tambahan</strong><small>Data admin di luar layer utama</small><small class="site-status" id="additional-site-status" aria-live="polite">Memuat titik lokasi...</small></span>
                        </label>
                        <label class="site-toggle" for="digitized-blocks-toggle">
                            <input id="digitized-blocks-toggle" type="checkbox" checked>
                            <span class="site-polygon-legend"></span>
                            <span class="site-toggle-copy"><strong>Digitasi Blok Kebun (QGIS)</strong><small>Poligon sampel area CPCL hasil digitasi sendiri</small><small class="site-status" id="digitized-blocks-status" aria-live="polite">Memuat poligon digitasi...</small></span>
                        </label>
                        <p class="source-note"><strong>Sumber Data:</strong> (1) Batas administrasi <a href="https://tanahair.indonesia.go.id/" target="_blank" rel="noopener">BIG / Inageoportal</a>, (2) Data CPCL Kakao 2026 <a href="https://ditjenbun.pertanian.go.id/" target="_blank" rel="noopener">Ditjenbun Kementan</a> / Dinas Perkebunan, (3) Citra <a href="https://developers.google.com/earth-engine/datasets/catalog/COPERNICUS_S2_SR_HARMONIZED" target="_blank" rel="noopener">Sentinel-2 SR (NDVI)</a> &amp; <a href="https://developers.google.com/earth-engine/datasets/catalog/UCSB-CHG_CHIRPS_DAILY" target="_blank" rel="noopener">CHIRPS Daily</a> via Google Earth Engine, (4) Digitasi poligon blok kebun di QGIS (<code>digitasi-blok-kakao.geojson</code>), dan (5) Peta dasar <a href="https://www.openstreetmap.org/copyright" target="_blank" rel="noopener">OpenStreetMap</a>.</p>
                        <p class="source-note">Lampiran Tulang Bawang Barat mencantumkan total 844,635 ha, sedangkan 45 baris yang tersedia berjumlah 837,635 ha; nomor 10 tidak tercantum.</p>
                    </div>
                </details>
            </aside>

            <aside class="panel legend-panel" id="legend-panel" aria-label="Panel legenda sebaran kakao" aria-hidden="true">
                <h2>Legenda Sebaran Kakao</h2>
                <p class="panel-copy">Pilih tahun anggaran dan klik kabupaten untuk melihat rincian per kecamatan.</p>

                <div class="year-filter-box">
                    <span class="year-filter-label">Tahun Anggaran</span>
                    <div class="year-filter-pills" id="cocoa-year-filter" role="group" aria-label="Filter Tahun Anggaran">
                        <button type="button" class="year-pill-btn" data-year="all">Semua</button>
                        <button type="button" class="year-pill-btn is-active" data-year="2026">2026</button>
                        <button type="button" class="year-pill-btn" data-year="2025">2025</button>
                    </div>
                </div>

                <div class="legend-toolbar">
                    <span class="legend-toolbar-title">Legenda Kabupaten</span>
                    <button type="button" class="legend-bulk-btn" id="legend-toggle-all-btn">Uncentang semua</button>
                </div>

                <div class="legend-kabupaten-list" id="legend-kabupaten-list">
                    <p class="panel-copy">Memuat data legenda...</p>
                </div>
                <label class="site-toggle" for="legend-digitized-blocks-toggle" style="margin-top:12px;">
                    <input id="legend-digitized-blocks-toggle" type="checkbox" checked>
                    <span class="site-polygon-legend"></span>
                    <span class="site-toggle-copy"><strong>Digitasi Blok Kebun (QGIS)</strong><small>Tampilkan/sembunyikan poligon digitasi</small></span>
                </label>
            </aside>

            <div class="map-card">
                <div id="map" role="application" aria-label="Peta interaktif kecamatan di Provinsi Lampung"></div>
                <div class="map-tag" id="map-tag">Kabupaten/kota · klik untuk melihat kecamatan</div>
                <div class="map-legend" id="map-legend" aria-live="polite"></div>
                <div class="map-error" id="map-error" role="alert">
                    <div><strong>Data peta tidak dapat dimuat</strong><span id="map-error-message">Pastikan file GeoJSON tersedia dan coba muat ulang halaman.</span></div>
                </div>
            </div>
        </section>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const map = L.map('map', { scrollWheelZoom: true, zoomControl: false });
        L.control.zoom({ position: 'bottomright' }).addTo(map);
        const osmLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);
        const satelliteLayer = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri'
        });
        L.control.layers(
            { 'OpenStreetMap': osmLayer, 'Citra Satelit (Esri)': satelliteLayer },
            null,
            { position: 'bottomright', collapsed: true }
        ).addTo(map);

        const searchInput = document.getElementById('search');
        const searchLabel = document.getElementById('search-label');
        const resultCount = document.getElementById('result-count');
        const spatialAnalysisStatus = document.getElementById('spatial-analysis-status');
        const mapPanel = document.getElementById('map-panel');
        const panelToggle = document.getElementById('panel-toggle');
        const breadcrumbs = document.getElementById('breadcrumbs');
        const cocoaSitesToggle = document.getElementById('cocoa-sites-toggle');
        const cocoaYearFilter = document.getElementById('cocoa-year-filter');
        const siteStatus = document.getElementById('site-status');
        const rejuvenationSitesToggle = document.getElementById('rejuvenation-sites-toggle');
        const rejuvenationSiteStatus = document.getElementById('rejuvenation-site-status');
        const westRejuvenationSitesToggle = document.getElementById('west-rejuvenation-sites-toggle');
        const westRejuvenationSiteStatus = document.getElementById('west-rejuvenation-site-status');
        const westExpansionSitesToggle = document.getElementById('west-expansion-sites-toggle');
        const westExpansionSiteStatus = document.getElementById('west-expansion-site-status');
        const mesujiExpansionSitesToggle = document.getElementById('mesuji-expansion-sites-toggle');
        const mesujiExpansionSiteStatus = document.getElementById('mesuji-expansion-site-status');
        const tubabaExpansionSitesToggle = document.getElementById('tubaba-expansion-sites-toggle');
        const tubabaExpansionSiteStatus = document.getElementById('tubaba-expansion-site-status');
        const lampungTimurRejuvenationSitesToggle = document.getElementById('lampung-timur-rejuvenation-sites-toggle');
        const lampungTimurRejuvenationSiteStatus = document.getElementById('lampung-timur-rejuvenation-site-status');
        const lampungTengahExpansionSitesToggle = document.getElementById('lampung-tengah-expansion-sites-toggle');
        const lampungTengahExpansionSiteStatus = document.getElementById('lampung-tengah-expansion-site-status');
        const additionalSitesToggle = document.getElementById('additional-sites-toggle');
        const additionalSitesToggleRow = document.getElementById('additional-sites-toggle-row');
        const additionalSiteStatus = document.getElementById('additional-site-status');
        const digitizedBlocksToggle = document.getElementById('digitized-blocks-toggle');
        const digitizedBlocksStatus = document.getElementById('digitized-blocks-status');
        const dataBase = @json(asset('data'));
        const cocoaLocationsUrl = @json(route('map.cocoa-locations', [], false));
        const climateIndicesUrl = @json(route('map.climate-indices', [], false));
        const thematicSelect = document.getElementById('thematic-map');
        const periodeSelect = document.getElementById('periode-select');
        const periodeField = document.getElementById('periode-field');
        const thematicDesc = document.getElementById('thematic-desc');
        const mapLegend = document.getElementById('map-legend');
        const radiusModeToggle = document.getElementById('radius-mode-toggle');
        const radiusKmSelect = document.getElementById('radius-km-select');
        const urlParams = new URLSearchParams(window.location.search);
        const requestedThematic = urlParams.get('thematic');
        const requestedPeriode = urlParams.get('periode');
        let activeThematicMap = ['p1', 'p2', 'p3', 'p4', 'p5', 'p6', 'p7'].includes(requestedThematic) ? requestedThematic : 'p1';
        thematicSelect.value = activeThematicMap;
        let activePeriode = requestedPeriode || null;
        let userSelectedPeriode = Boolean(requestedPeriode);
        let climateData = { periodes: [], active_periode: null, latest_ndvi_periode: null, latest_chirps_periode: null, by_kecamatan: {}, by_kabupaten: {} };
        const climateCache = new Map();
        let priorityData = { by_kecamatan: {}, by_kabupaten: {} };
        let priorityRequest = null;
        let allCocoaFeatures = [];
        let kabupatenOutlineLayer = null;
        let radiusCircleLayer = null;
        let radiusCenterMarker = null;
        let nearestLineLayer = null;
        const cocoaLocationSources = [
            ['Way Kanan', 'perluasan'],
            ['Lampung Selatan', 'peremajaan'],
            ['Lampung Barat', 'peremajaan'],
            ['Lampung Barat', 'perluasan'],
            ['Mesuji', 'perluasan'],
            ['Tulang Bawang Barat', 'perluasan'],
            ['Lampung Timur', 'peremajaan'],
            ['Lampung Tengah', 'perluasan'],
            ['Lampung Tengah', 'peremajaan'],
            ['Pesawaran', 'perluasan']
        ];
        const cocoaGeoJSONRequests = new Map();
        const districtColors = new Map();
        const districtCache = new Map();
        const villageCache = new Map();
        let districtData = null;
        let activeLayer = null;
        let activeCocoaYear = '2026';
        let cocoaLayer = null;
        let rejuvenationLayer = null;
        let westRejuvenationLayer = null;
        let westExpansionLayer = null;
        let mesujiExpansionLayer = null;
        let tubabaExpansionLayer = null;
        let lampungTimurRejuvenationLayer = null;
        let lampungTengahExpansionLayer = null;
        let lampungTengahRejuvenationLayer = null;
        let pesawaranExpansionLayer = null;
        let additionalCocoaLayer = null;
        let digitizedBlocksLayer = null;
        let activeLayers = [];
        let activeLevel = 'kabupaten';
        let selectedDistrict = null;
        let selectedKecamatan = null;
        let navigationRequest = 0;
        let spatialAnalysisRequest = 0;

        const levels = {
            kabupaten: { label: 'Kabupaten/kota', plural: 'kabupaten/kota', tag: 'Kabupaten/kota · klik untuk melihat kecamatan' },
            kecamatan: { label: 'Kecamatan', plural: 'kecamatan', tag: 'Kecamatan · klik untuk melihat desa' },
            desa: { label: 'Desa/kelurahan', plural: 'desa/kelurahan', tag: 'Desa/kelurahan · batas wilayah' }
        };
        const mapError = (message) => {
            document.getElementById('map-error-message').textContent = message;
            document.getElementById('map-error').classList.add('visible');
            resultCount.textContent = 'Data peta gagal dimuat.';
        };
        panelToggle.addEventListener('click', () => {
            const expanded = panelToggle.getAttribute('aria-expanded') !== 'true';
            document.body.classList.toggle('panel-collapsed', !expanded);
            panelToggle.setAttribute('aria-expanded', String(expanded));
            panelToggle.setAttribute('aria-label', `${expanded ? 'Sembunyikan' : 'Tampilkan'} panel fitur peta`);
            mapPanel.setAttribute('aria-hidden', String(!expanded));
            requestAnimationFrame(() => map.invalidateSize({ pan: false }));
        });
        const loadGeoJSON = async (path) => {
            const response = await fetch(`${dataBase}/${path}`);
            if (!response.ok) {
                throw new Error(`Data peta ${path} tidak dapat dimuat (HTTP ${response.status}).`);
            }
            if (path.endsWith('.gz') && !('DecompressionStream' in window)) {
                throw new Error('Browser ini belum mendukung pembacaan data peta terkompresi.');
            }

            const geojson = path.endsWith('.gz')
                ? await new Response(response.body.pipeThrough(new DecompressionStream('gzip'))).json()
                : await response.json();
            if (geojson.type !== 'FeatureCollection' || !Array.isArray(geojson.features) || geojson.features.length === 0) {
                throw new Error(`Data peta ${path} kosong atau tidak valid.`);
            }

            return geojson;
        };
        const loadCocoaGeoJSON = (kabupaten = null, program = null) => {
            const key = `${kabupaten || ''}|${program || ''}`;
            if (!cocoaGeoJSONRequests.has(key)) {
                const request = (async () => {
                    const url = new URL(cocoaLocationsUrl, window.location.href);
                    if (kabupaten) url.searchParams.set('kabupaten', kabupaten);
                    if (program) url.searchParams.set('program', program);
                    const response = await fetch(url);
                    if (!response.ok) {
                        throw new Error(`Data lokasi kakao${kabupaten ? ` ${kabupaten}` : ''} tidak dapat dimuat (HTTP ${response.status}).`);
                    }

                    const geojson = await response.json();
                    if (geojson.type !== 'FeatureCollection' || !Array.isArray(geojson.features)) {
                        throw new Error(`Data lokasi kakao${kabupaten ? ` ${kabupaten}` : ''} tidak valid.`);
                    }

                    return geojson;
                })();
                cocoaGeoJSONRequests.set(key, request);
            }

            return cocoaGeoJSONRequests.get(key);
        };
        const cocoaLocationsReady = loadCocoaGeoJSON()
            .then((geojson) => {
                allCocoaFeatures = geojson.features || [];
                if (activeThematicMap === 'p5') {
                    refreshThematicMap();
                }
                return geojson;
            })
            .catch((error) => {
                console.error('Gagal menyiapkan data analisis spasial:', error);
                return { error };
            });

        const loadClimateIndices = async (periode = null) => {
            const cacheKey = periode || '__latest__';
            if (climateCache.has(cacheKey)) {
                climateData = climateCache.get(cacheKey);
                return climateData;
            }
            const url = new URL(climateIndicesUrl, window.location.href);
            if (periode) url.searchParams.set('periode', periode);
            const response = await fetch(url);
            if (!response.ok) {
                throw new Error(`Data runtun waktu gagal dimuat (HTTP ${response.status}).`);
            }
            const data = await response.json();
            climateCache.set(cacheKey, data);
            if (data.active_periode) {
                climateCache.set(data.active_periode, data);
            }
            climateData = data;
            activePeriode = data.active_periode;
            return data;
        };

        const populatePeriodeOptions = (periodes, selected) => {
            periodeSelect.innerHTML = '';
            periodes.forEach((p) => {
                const opt = document.createElement('option');
                opt.value = p;
                opt.textContent = p;
                if (p === selected) opt.selected = true;
                periodeSelect.appendChild(opt);
            });
        };

        const getNdviColor = (val) => {
            if (val === null || val === undefined || Number.isNaN(Number(val))) return '#e2e8e0';
            const v = Number(val);
            if (v >= 0.75) return '#006d2c';
            if (v >= 0.60) return '#31a354';
            if (v >= 0.45) return '#74c476';
            if (v >= 0.30) return '#bae4b3';
            return '#edf8e9';
        };

        const getChirpsColor = (val) => {
            if (val === null || val === undefined || Number.isNaN(Number(val))) return '#e2e8e0';
            const v = Number(val);
            if (v >= 350) return '#08519c';
            if (v >= 250) return '#3182bd';
            if (v >= 150) return '#6baed6';
            if (v >= 50) return '#bdd7e7';
            return '#eff3ff';
        };

        const getDensityColor = (areaHa) => {
            if (areaHa <= 0) return '#f1f4ef';
            if (areaHa >= 500) return '#7f2704';
            if (areaHa >= 200) return '#d94801';
            if (areaHa >= 50) return '#fd8d3c';
            return '#fdd0a2';
        };

        const getRejuvenationScoreColor = (score) => {
            const v = Number(score || 0);
            if (v <= 0) return '#f1f5f9';
            if (v >= 45) return '#16a34a';
            if (v >= 25) return '#fb923c';
            return '#fef08a';
        };

        const getExpansionScoreColor = (score) => {
            const v = Number(score || 0);
            if (v <= 0) return '#f1f5f9';
            if (v >= 45) return '#dc2626';
            if (v >= 25) return '#fdba74';
            return '#fef08a';
        };

        const loadPriorityScores = () => {
            if (!priorityRequest) {
                priorityRequest = fetch(`${dataBase}/skor-prioritas.json`)
                    .then((res) => (res.ok ? res.json() : { by_kecamatan: {}, by_kabupaten: {} }))
                    .then((json) => {
                        priorityData = json || { by_kecamatan: {}, by_kabupaten: {} };
                        return priorityData;
                    })
                    .catch(() => priorityData);
            }
            return priorityRequest;
        };

        const getFeaturePriority = (properties) => {
            if (!properties) return null;
            if (properties.kode_kecamatan && priorityData.by_kecamatan?.[properties.kode_kecamatan]) {
                return priorityData.by_kecamatan[properties.kode_kecamatan];
            }
            if (properties.kode_kabupaten && priorityData.by_kabupaten?.[properties.kode_kabupaten]) {
                return priorityData.by_kabupaten[properties.kode_kabupaten];
            }
            return null;
        };

        const matchesActiveYear = (feature) => (
            activeCocoaYear === 'all'
            || String(feature?.properties?.tahun ?? 2026) === activeCocoaYear
        );

        const getFeatureClimate = (properties) => {
            if (!properties) return null;
            if (properties.kode_kecamatan && climateData.by_kecamatan?.[properties.kode_kecamatan]) {
                return climateData.by_kecamatan[properties.kode_kecamatan];
            }
            if (properties.kode_kabupaten && climateData.by_kabupaten?.[properties.kode_kabupaten]) {
                return climateData.by_kabupaten[properties.kode_kabupaten];
            }
            return null;
        };

        const getPolygonAreaSum = (feature) => {
            if (!allCocoaFeatures.length) return 0;
            return allCocoaFeatures.reduce((sum, loc) => {
                if (matchesActiveYear(loc) && loc.geometry?.type === 'Point' && pointInGeometry(loc.geometry.coordinates, feature.geometry)) {
                    return sum + Number(loc.properties?.luas_lahan_ha || 0);
                }
                return sum;
            }, 0);
        };

        const getPolygonStyle = (feature) => {
            const props = feature.properties || {};
            const districtColor = districtColors.get(props.kode_kabupaten)
                || districtColors.get(selectedDistrict?.kode)
                || '#758577';
            const boundaryStyle = activeLevel === 'kecamatan'
                ? { color: '#1e293b', weight: 2.2, opacity: 1 }
                : activeLevel === 'desa'
                    ? { color: '#1e293b', weight: 1.5, opacity: 0.95 }
                    : { color: '#334155', weight: 1, opacity: 0.9 };
            if (activeThematicMap === 'p2') {
                const climate = getFeatureClimate(props);
                const fill = getNdviColor(climate?.ndvi);
                return { ...boundaryStyle, fillColor: fill, fillOpacity: 0.72 };
            }
            if (activeThematicMap === 'p3') {
                const climate = getFeatureClimate(props);
                const fill = getChirpsColor(climate?.chirps);
                return { ...boundaryStyle, fillColor: fill, fillOpacity: 0.72 };
            }
            if (activeThematicMap === 'p5') {
                const areaSum = getPolygonAreaSum(feature);
                const fill = getDensityColor(areaSum);
                const stroke = areaSum <= 0 ? '#cbd5e1' : '#6b4226';
                return { color: stroke, weight: 1, opacity: 0.9, fillColor: fill, fillOpacity: 0.68 };
            }
            if (activeThematicMap === 'p6') {
                const prio = getFeaturePriority(props);
                const fill = getRejuvenationScoreColor(prio?.skor_peremajaan);
                return { ...boundaryStyle, fillColor: fill, fillOpacity: 0.72 };
            }
            if (activeThematicMap === 'p7') {
                const prio = getFeaturePriority(props);
                const fill = getExpansionScoreColor(prio?.skor_perluasan);
                return { ...boundaryStyle, fillColor: fill, fillOpacity: 0.72 };
            }
            if (activeLevel === 'kecamatan') {
                return { ...boundaryStyle, fillColor: districtColor, fillOpacity: 0.42 };
            }
            if (activeLevel === 'desa') {
                return { ...boundaryStyle, fillColor: districtColor, fillOpacity: 0.42 };
            }
            return { color: '#1e293b', weight: 1.8, opacity: 0.9, fillColor: districtColor, fillOpacity: 0.38 };
        };

        const thematicDescriptions = {
            p1: 'Simbologi kategori (nominal) membedakan titik program peremajaan & perluasan kakao per kabupaten.',
            p2: 'Choropleth NDVI (rasio) dari Sentinel-2 SR menampilkan tingkat kehijauan kanopi per wilayah sesuai periode.',
            p3: 'Choropleth Curah Hujan (rasio) dari CHIRPS Daily (mm/bulan) per wilayah sesuai periode.',
            p4: 'Simbol proporsional (kuantitatif) menyesuaikan ukuran titik berdasarkan luas lahan bantuan (ha).',
            p5: 'Peta analisis spasial menampilkan kepadatan total luas bantuan per wilayah & status verifikasi titik.',
            p6: 'Skor prioritas peremajaan kakao per wilayah berdasarkan luas usulan, NDVI, dan curah hujan.',
            p7: 'Skor prioritas perluasan kakao per wilayah berdasarkan luas usulan, NDVI, dan curah hujan.'
        };

        const updateLegend = () => {
            if (activeThematicMap === 'p1') {
                mapLegend.innerHTML = `
                    <strong>Legenda P1 · Program Kakao</strong>
                    <div class="legend-item"><span class="legend-circle" style="width:11px;height:11px;background:#8a4b2f;"></span>Way Kanan (Perluasan)</div>
                    <div class="legend-item"><span class="legend-circle" style="width:11px;height:11px;background:#2f6d8a;"></span>Lampung Selatan (Peremajaan)</div>
                    <div class="legend-item"><span class="legend-circle" style="width:11px;height:11px;background:#6a8f3c;"></span>Lampung Barat (Peremajaan)</div>
                    <div class="legend-item"><span class="legend-circle" style="width:11px;height:11px;background:#9a5c9e;"></span>Lampung Barat (Perluasan)</div>
                    <div class="legend-item"><span class="legend-circle" style="width:11px;height:11px;background:#d57835;"></span>Mesuji (Perluasan)</div>
                    <div class="legend-item"><span class="legend-circle" style="width:11px;height:11px;background:#267f8f;"></span>Tulang Bawang Barat (Perluasan)</div>
                    <div class="legend-item"><span class="legend-circle" style="width:11px;height:11px;background:#6d5aa5;"></span>Lampung Timur (Peremajaan)</div>
                    <div class="legend-item"><span class="legend-circle" style="width:11px;height:11px;background:#c4872b;"></span>Lampung Tengah (Perluasan)</div>
                    <div class="legend-item"><span class="site-polygon-legend"></span>Digitasi Blok Kebun (QGIS)</div>
                `;
            } else if (activeThematicMap === 'p2') {
                mapLegend.innerHTML = `
                    <strong>Legenda P2 · NDVI (${activePeriode || '—'})</strong>
                    <div class="legend-item"><span class="legend-swatch" style="background:#006d2c;"></span>≥ 0,75 (Sangat Rapat)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#31a354;"></span>0,60 – 0,74 (Rapat)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#74c476;"></span>0,45 – 0,59 (Sedang)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#bae4b3;"></span>0,30 – 0,44 (Jarang)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#edf8e9;"></span>&lt; 0,30 (Sangat Rendah)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#e2e8e0;"></span>Tidak ada data</div>
                `;
            } else if (activeThematicMap === 'p3') {
                mapLegend.innerHTML = `
                    <strong>Legenda P3 · CHIRPS (${activePeriode || '—'})</strong>
                    <div class="legend-item"><span class="legend-swatch" style="background:#08519c;"></span>≥ 350 mm (Sangat Tinggi)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#3182bd;"></span>250 – 349 mm (Tinggi)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#6baed6;"></span>150 – 249 mm (Menengah)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#bdd7e7;"></span>50 – 149 mm (Rendah)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#eff3ff;"></span>&lt; 50 mm (Kering)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#e2e8e0;"></span>Belum tersedia</div>
                `;
            } else if (activeThematicMap === 'p4') {
                mapLegend.innerHTML = `
                    <strong>Legenda P4 · Luas Lahan Poktan</strong>
                    <div class="legend-item"><span class="legend-circle" style="width:8px;height:8px;background:#37815b;"></span>&lt; 10 ha</div>
                    <div class="legend-item"><span class="legend-circle" style="width:12px;height:12px;background:#37815b;"></span>10 – 24 ha</div>
                    <div class="legend-item"><span class="legend-circle" style="width:16px;height:16px;background:#37815b;"></span>25 – 49 ha</div>
                    <div class="legend-item"><span class="legend-circle" style="width:20px;height:20px;background:#37815b;"></span>≥ 50 ha</div>
                `;
            } else if (activeThematicMap === 'p6') {
                mapLegend.innerHTML = `
                    <strong>Legenda P6 · Skor Prioritas Peremajaan</strong>
                    <div class="legend-item"><span class="legend-swatch" style="background:#16a34a;"></span>≥ 45 (Tinggi)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#fb923c;"></span>25 – 44 (Sedang)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#fef08a;"></span>&lt; 25 (Rendah)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#f1f5f9;"></span>0 (Tidak ada usulan)</div>
                `;
            } else if (activeThematicMap === 'p7') {
                mapLegend.innerHTML = `
                    <strong>Legenda P7 · Skor Prioritas Perluasan</strong>
                    <div class="legend-item"><span class="legend-swatch" style="background:#dc2626;"></span>≥ 45 (Tinggi)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#fdba74;"></span>25 – 44 (Sedang)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#fef08a;"></span>&lt; 25 (Rendah)</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#f1f5f9;"></span>0 (Tidak ada usulan)</div>
                `;
            } else {
                mapLegend.innerHTML = `
                    <strong>Legenda P5 · Kepadatan &amp; Status</strong>
                    <div class="legend-item"><span class="legend-swatch" style="background:#7f2704;"></span>≥ 500 ha bantuan</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#d94801;"></span>200 – 499 ha</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#fd8d3c;"></span>50 – 199 ha</div>
                    <div class="legend-item"><span class="legend-swatch" style="background:#fdd0a2;"></span>&lt; 50 ha</div>
                    <div class="legend-item"><span class="legend-circle" style="width:10px;height:10px;background:#26734d;"></span>Titik Terverifikasi</div>
                `;
            }
        };

        const cocoaIconCache = new Map();
        const makeCocoaPodIcon = (fillColor, sizePx) => {
            const key = `${fillColor}|${sizePx}`;
            if (cocoaIconCache.has(key)) return cocoaIconCache.get(key);
            const icon = L.divIcon({
                className: 'cacao-pod-marker',
                html: `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64" width="${sizePx}" height="${sizePx}" style="display:block;filter:drop-shadow(0 1px 2px rgba(0,0,0,0.35));"><path d="M26 28 C18 20, 16 11, 20 5 C28 9, 34 17, 34 26 Z" fill="#65a30d" stroke="#365314" stroke-width="1.6" stroke-linejoin="round"/><path d="M21 8 C24 14, 27 20, 30 25" fill="none" stroke="#bef264" stroke-width="1.1" stroke-linecap="round"/><path d="M33 27 C30 16, 33 7, 40 3 C45 11, 46 21, 40 29 Z" fill="#4d7c0f" stroke="#365314" stroke-width="1.6" stroke-linejoin="round"/><path d="M39 6 C38 13, 37 20, 36 26" fill="none" stroke="#a3e635" stroke-width="1.1" stroke-linecap="round"/><path d="M9 36 C12 26, 25 22, 37 26 C44 28, 47 34, 43 40 C35 45, 19 46, 10 40 C8 39, 8 37, 9 36 Z" fill="${fillColor}" stroke="#451a03" stroke-width="1.8" stroke-linejoin="round"/><path d="M13 35 C21 31, 31 31, 39 33" fill="none" stroke="#ffffff" stroke-width="1.2" stroke-opacity="0.65" stroke-linecap="round"/><path d="M16 52 C17 42, 27 33, 41 31 C49 30, 54 33, 54 37 C53 45, 45 55, 31 58 C22 59, 16 56, 16 52 Z" fill="${fillColor}" stroke="#451a03" stroke-width="1.9" stroke-linejoin="round"/><path d="M53 35 C56 33, 58 31, 59 29" fill="none" stroke="#451a03" stroke-width="2.4" stroke-linecap="round"/><path d="M21 51 C22 43, 30 36, 42 34 C48 33, 50 35, 50 38 C49 44, 42 52, 31 54 C24 55, 20 53, 21 51 Z" fill="#fde68a" stroke="#78350f" stroke-width="1.2"/><g fill="#fffbeb" stroke="#78350f" stroke-width="1.0"><ellipse cx="26" cy="50" rx="2.6" ry="1.9" transform="rotate(-25 26 50)"/><ellipse cx="31" cy="48" rx="2.8" ry="2.0" transform="rotate(-25 31 48)"/><ellipse cx="36" cy="45" rx="2.8" ry="2.0" transform="rotate(-25 36 45)"/><ellipse cx="41" cy="42" rx="2.7" ry="1.9" transform="rotate(-25 41 42)"/><ellipse cx="46" cy="39" rx="2.3" ry="1.7" transform="rotate(-25 46 39)"/><ellipse cx="29" cy="44" rx="2.6" ry="1.9" transform="rotate(-25 29 44)"/><ellipse cx="34" cy="41" rx="2.7" ry="1.9" transform="rotate(-25 34 41)"/><ellipse cx="39" cy="38" rx="2.6" ry="1.8" transform="rotate(-25 39 38)"/><ellipse cx="44" cy="36" rx="2.2" ry="1.6" transform="rotate(-25 44 36)"/></g></svg>`,
                iconSize: [sizePx, sizePx],
                iconAnchor: [sizePx / 2, sizePx / 2],
                popupAnchor: [0, -sizePx / 2]
            });
            cocoaIconCache.set(key, icon);
            return icon;
        };

        const updatePointSymbology = () => {
            const pointLayers = [
                cocoaLayer,
                rejuvenationLayer,
                westRejuvenationLayer,
                westExpansionLayer,
                mesujiExpansionLayer,
                tubabaExpansionLayer,
                lampungTimurRejuvenationLayer,
                lampungTengahExpansionLayer,
                additionalCocoaLayer
            ].filter(Boolean);

            pointLayers.forEach((group) => {
                group.eachLayer((marker) => {
                    const meta = marker._cocoaMeta;
                    if (!meta || !marker.setIcon) return;
                    if (activeThematicMap === 'p4') {
                        const area = meta.totalArea || 0;
                        const sizePx = area >= 50 ? 32 : area >= 25 ? 26 : area >= 10 ? 20 : 15;
                        marker.setIcon(makeCocoaPodIcon('#37815b', sizePx));
                    } else if (activeThematicMap === 'p5') {
                        marker.setIcon(makeCocoaPodIcon(meta.needsReview ? '#d94f4f' : '#26734d', 20));
                    } else {
                        marker.setIcon(makeCocoaPodIcon(meta.baseColor, 20));
                    }
                });
            });
        };

        const buildPolygonLabel = (feature) => {
            const container = document.createElement('span');
            const props = feature.properties || {};
            container.textContent = props.nama || 'Wilayah tidak bernama';

            if (activeThematicMap === 'p2') {
                const climate = getFeatureClimate(props);
                const val = climate?.ndvi !== null && climate?.ndvi !== undefined
                    ? Number(climate.ndvi).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 3 })
                    : '—';
                const sub = document.createElement('small');
                sub.textContent = `NDVI: ${val}`;
                container.appendChild(sub);
            } else if (activeThematicMap === 'p3') {
                const climate = getFeatureClimate(props);
                const val = climate?.chirps !== null && climate?.chirps !== undefined
                    ? `${Number(climate.chirps).toLocaleString('id-ID', { maximumFractionDigits: 0 })} mm`
                    : '—';
                const sub = document.createElement('small');
                sub.textContent = val;
                container.appendChild(sub);
            } else if (activeThematicMap === 'p5') {
                const areaSum = getPolygonAreaSum(feature);
                const sub = document.createElement('small');
                sub.textContent = `${areaSum.toLocaleString('id-ID', { maximumFractionDigits: 1 })} ha`;
                container.appendChild(sub);
            } else if (activeThematicMap === 'p6') {
                const prio = getFeaturePriority(props);
                const sub = document.createElement('small');
                sub.textContent = `Skor: ${Number(prio?.skor_peremajaan || 0).toLocaleString('id-ID', { maximumFractionDigits: 1 })}`;
                container.appendChild(sub);
            } else if (activeThematicMap === 'p7') {
                const prio = getFeaturePriority(props);
                const sub = document.createElement('small');
                sub.textContent = `Skor: ${Number(prio?.skor_perluasan || 0).toLocaleString('id-ID', { maximumFractionDigits: 1 })}`;
                container.appendChild(sub);
            }

            return container;
        };

        const updatePolygonTooltips = () => {
            if (!activeLayer) return;
            activeLayer.eachLayer((layer) => {
                if (layer.feature) {
                    layer.setTooltipContent(buildPolygonLabel(layer.feature));
                }
            });
        };

        const hasMetricDataForCurrentPeriod = (metric) => {
            const entries = Object.values(climateData.by_kecamatan || {});
            return entries.some((item) => item[metric] !== null && item[metric] !== undefined);
        };

        const refreshThematicMap = () => {
            const showPeriode = activeThematicMap === 'p2' || activeThematicMap === 'p3';
            periodeField.hidden = !showPeriode;
            thematicDesc.textContent = thematicDescriptions[activeThematicMap] || '';
            if (activeLayer) {
                activeLayer.setStyle(getPolygonStyle);
                updatePolygonTooltips();
            }
            updatePointSymbology();
            updateLegend();
        };

        const runRadiusAnalysis = async (latlng) => {
            const radiusKm = Number(radiusKmSelect.value || 10);
            const radiusMeters = radiusKm * 1000;

            if (radiusCircleLayer) map.removeLayer(radiusCircleLayer);
            if (radiusCenterMarker) map.removeLayer(radiusCenterMarker);
            if (nearestLineLayer) map.removeLayer(nearestLineLayer);

            radiusCircleLayer = L.circle(latlng, {
                radius: radiusMeters,
                color: '#2f6d8a',
                weight: 2,
                dashArray: '5, 5',
                fillColor: '#6baed6',
                fillOpacity: 0.18
            }).addTo(map);

            radiusCenterMarker = L.circleMarker(latlng, {
                radius: 5,
                color: '#fff',
                weight: 2,
                fillColor: '#2f6d8a',
                fillOpacity: 1
            }).addTo(map);

            const data = await cocoaLocationsReady;
            if (data.error) {
                spatialAnalysisStatus.textContent = `Analisis radius gagal: ${data.error.message}`;
                return;
            }

            let nearestFeature = null;
            let nearestDistance = Infinity;
            const matched = [];

            for (const loc of data.features) {
                if (!matchesActiveYear(loc) || loc.geometry?.type !== 'Point') continue;
                const [lng, lat] = loc.geometry.coordinates;
                const dist = map.distance(latlng, L.latLng(lat, lng));
                if (dist < nearestDistance) {
                    nearestDistance = dist;
                    nearestFeature = loc;
                }
                if (dist <= radiusMeters) {
                    matched.push(loc);
                }
            }

            if (nearestFeature && nearestFeature.geometry?.type === 'Point') {
                const [nLng, nLat] = nearestFeature.geometry.coordinates;
                nearestLineLayer = L.polyline([latlng, [nLat, nLng]], {
                    color: '#d94801',
                    weight: 2,
                    dashArray: '4, 4'
                }).addTo(map);
            }

            const totalArea = matched.reduce((sum, loc) => sum + Number(loc.properties?.luas_lahan_ha || 0), 0);
            const totalSeeds = matched.reduce((sum, loc) => sum + Number(loc.properties?.jumlah_benih_batang || 0), 0);
            const peremajaanCount = matched.filter((loc) => loc.properties?.program === 'peremajaan').length;
            const perluasanCount = matched.filter((loc) => loc.properties?.program === 'perluasan').length;
            const nearestNote = nearestFeature
                ? ` Titik terdekat: ${nearestFeature.properties?.nama_poktan} (${nearestFeature.properties?.kabupaten}) berjarak ${(nearestDistance / 1000).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} km.`
                : '';

            spatialAnalysisStatus.textContent = `Radius ${radiusKm} km (${latlng.lat.toFixed(4)}, ${latlng.lng.toFixed(4)}): ${matched.length.toLocaleString('id-ID')} titik kakao (${peremajaanCount} peremajaan, ${perluasanCount} perluasan) · ${totalArea.toLocaleString('id-ID')} ha · ${totalSeeds.toLocaleString('id-ID')} batang benih.${nearestNote}`;
        };
        const pointInRing = (point, ring) => {
            let inside = false;
            const [longitude, latitude] = point;
            for (let index = 0, previous = ring.length - 1; index < ring.length; previous = index++) {
                const [currentLongitude, currentLatitude] = ring[index];
                const [previousLongitude, previousLatitude] = ring[previous];
                const crossesLatitude = (currentLatitude > latitude) !== (previousLatitude > latitude);
                if (
                    crossesLatitude
                    && longitude < ((previousLongitude - currentLongitude) * (latitude - currentLatitude))
                        / (previousLatitude - currentLatitude) + currentLongitude
                ) {
                    inside = !inside;
                }
            }

            return inside;
        };
        const pointInPolygon = (point, rings) => (
            rings.length > 0
            && pointInRing(point, rings[0])
            && !rings.slice(1).some((ring) => pointInRing(point, ring))
        );
        const pointInGeometry = (point, geometry) => {
            if (geometry?.type === 'Polygon') {
                return pointInPolygon(point, geometry.coordinates);
            }
            if (geometry?.type === 'MultiPolygon') {
                return geometry.coordinates.some((polygon) => pointInPolygon(point, polygon));
            }

            return false;
        };
        const analyzeRegion = async (feature) => {
            const request = ++spatialAnalysisRequest;
            const properties = feature.properties || {};
            const regionName = properties.nama || 'wilayah terpilih';
            spatialAnalysisStatus.textContent = `Menghitung titik kakao di dalam batas ${regionName}...`;

            try {
                const data = await cocoaLocationsReady;
                if (data.error) {
                    throw data.error;
                }
                if (request !== spatialAnalysisRequest) return;

                const locations = data.features.filter((location) => (
                    matchesActiveYear(location)
                    && location.geometry?.type === 'Point'
                    && pointInGeometry(location.geometry.coordinates, feature.geometry)
                ));
                const totalArea = locations.reduce(
                    (total, location) => total + Number(location.properties?.luas_lahan_ha || 0),
                    0
                );
                const verifiedCount = locations.filter((location) => !location.properties?.perlu_verifikasi).length;
                const reviewCount = locations.length - verifiedCount;
                const climate = getFeatureClimate(properties);
                const climateInfo = climate
                    ? ` | NDVI (${activePeriode}): ${climate.ndvi !== null && climate.ndvi !== undefined ? Number(climate.ndvi).toLocaleString('id-ID', { minimumFractionDigits: 3, maximumFractionDigits: 4 }) : '—'}, CHIRPS: ${climate.chirps !== null && climate.chirps !== undefined ? `${Number(climate.chirps).toLocaleString('id-ID', { maximumFractionDigits: 1 })} mm` : '—'}`
                    : '';
                const verificationInfo = locations.length > 0 ? ` (${verifiedCount} terverifikasi, ${reviewCount} perlu verifikasi)` : '';
                spatialAnalysisStatus.textContent = `${locations.length.toLocaleString('id-ID')} titik kakao${verificationInfo} · ${totalArea.toLocaleString('id-ID')} ha berada di dalam batas ${regionName}.${climateInfo}`;
            } catch (error) {
                if (request !== spatialAnalysisRequest) return;
                console.error(`Analisis spasial gagal untuk ${regionName}:`, error);
                spatialAnalysisStatus.textContent = `Analisis ${regionName} gagal: ${error.message}`;
            }
        };
        const createPopup = (properties) => {
            const content = document.createElement('div');
            const title = document.createElement('p');
            title.className = 'popup-title';
            title.textContent = properties.nama || 'Wilayah tidak bernama';
            content.appendChild(title);

            for (const [label, value] of [
                ['Kabupaten/kota', properties.kabupaten],
                ['Kecamatan', properties.kecamatan],
                ['Provinsi', properties.provinsi],
                ['Kode desa', properties.kode_desa],
                ['Status batas', properties.status]
            ]) {
                if (!value) continue;
                const row = document.createElement('p');
                row.className = 'popup-row';
                const heading = document.createElement('strong');
                heading.textContent = `${label}: `;
                row.append(heading, document.createTextNode(value));
                content.appendChild(row);
            }
            return content;
        };
        const createCocoaPopup = (records) => {
            const content = document.createElement('div');
            if (records.length > 1) {
                const heading = document.createElement('p');
                heading.className = 'popup-title';
                heading.textContent = `${records.length} kelompok pada titik yang sama`;
                content.appendChild(heading);
            }

            records.forEach((properties) => {
                const title = document.createElement('p');
                title.className = 'popup-title';
                title.textContent = properties.nama_poktan || 'Kelompok tani';
                content.appendChild(title);

                const rows = [
                    ['Kabupaten', properties.kabupaten],
                    ['Kecamatan', properties.kecamatan],
                    ['Desa', properties.desa],
                    ['Luas lahan', `${Number(properties.luas_lahan_ha).toLocaleString('id-ID')} ha`],
                    ['Jumlah benih', properties.jumlah_benih_batang ? `${Number(properties.jumlah_benih_batang).toLocaleString('id-ID')} batang` : null],
                    ['Tenaga kerja', properties.hok ? `${Number(properties.hok).toLocaleString('id-ID')} HOK` : null],
                    ['Varietas', properties.varietas_benih],
                    ['Koordinat', `${properties.latitude}, ${properties.longitude}`],
                    ['Koordinat pada dokumen', properties.catatan_koordinat ? properties.koordinat_sumber : null],
                    ['Catatan koordinat', properties.catatan_koordinat],
                    ['Status koordinat', properties.perlu_verifikasi ? 'Perlu verifikasi' : null]
                ];
                for (const [label, value] of rows) {
                    if (!value) continue;
                    const row = document.createElement('p');
                    row.className = 'popup-row';
                    const rowHeading = document.createElement('strong');
                    rowHeading.textContent = `${label}: `;
                    row.append(rowHeading, document.createTextNode(value));
                    content.appendChild(row);
                }
            });
            return content;
        };
        const createCocoaLayer = (geojson, color) => {
            const pointFeatures = geojson.features.filter((item) => item.geometry?.type === 'Point' && item.geometry.coordinates?.length === 2);
            const markers = pointFeatures.map((feature) => {
                const [longitude, latitude] = feature.geometry.coordinates;
                const totalArea = Number(feature.properties?.luas_lahan_ha || 0);
                const needsReview = Boolean(feature.properties?.perlu_verifikasi);
                const sizePx = activeThematicMap === 'p4'
                    ? (totalArea >= 50 ? 32 : totalArea >= 25 ? 26 : totalArea >= 10 ? 20 : 15)
                    : 20;
                const fillColor = activeThematicMap === 'p4'
                    ? '#37815b'
                    : activeThematicMap === 'p5'
                        ? (needsReview ? '#d94f4f' : '#26734d')
                        : color;

                const coordKey = `${latitude.toFixed(6)},${longitude.toFixed(6)}`;
                window.__cocoaCoordCounts = window.__cocoaCoordCounts || new Map();
                const dupIndex = window.__cocoaCoordCounts.get(coordKey) || 0;
                window.__cocoaCoordCounts.set(coordKey, dupIndex + 1);
                let plotLat = latitude;
                let plotLng = longitude;
                if (dupIndex > 0) {
                    const angle = dupIndex * 2.3999632; // golden angle
                    const radius = 0.0007 * Math.sqrt(dupIndex);
                    plotLat += Math.sin(angle) * radius;
                    plotLng += Math.cos(angle) * radius;
                }

                const years = new Set([String(feature.properties?.tahun ?? 2026)]);
                const marker = L.marker([plotLat, plotLng], {
                    icon: makeCocoaPodIcon(fillColor, sizePx)
                }).bindPopup(() => createCocoaPopup([feature.properties || {}]));
                marker._cocoaMeta = { baseColor: color, totalArea, needsReview, years };
                return marker;
            });
            const layer = L.featureGroup(markers);
            layer._allMarkers = markers;
            applyCocoaYearFilter(layer);
            return layer;
        };
        const applyCocoaYearFilter = (layer) => {
            if (!layer || !Array.isArray(layer._allMarkers)) return;
            layer.clearLayers();
            for (const marker of layer._allMarkers) {
                if (activeCocoaYear === 'all' || marker._cocoaMeta?.years?.has(activeCocoaYear)) {
                    layer.addLayer(marker);
                }
            }
        };
        const applyAllCocoaYearFilters = () => {
            [
                cocoaLayer,
                rejuvenationLayer,
                westRejuvenationLayer,
                westExpansionLayer,
                mesujiExpansionLayer,
                tubabaExpansionLayer,
                lampungTimurRejuvenationLayer,
                lampungTengahExpansionLayer,
                lampungTengahRejuvenationLayer,
                pesawaranExpansionLayer,
                additionalCocoaLayer,
            ].forEach(applyCocoaYearFilter);
            document.querySelectorAll('.site-toggle[data-years]').forEach((el) => {
                const years = (el.dataset.years || '').split(',');
                el.hidden = activeCocoaYear !== 'all' && !years.includes(activeCocoaYear);
            });
        };
        const updateCocoaVisibility = () => {
            if (!cocoaLayer) return;
            if (cocoaSitesToggle.checked) cocoaLayer.addTo(map).bringToFront();
            else map.removeLayer(cocoaLayer);
        };
        const updateRejuvenationVisibility = () => {
            if (!rejuvenationLayer) return;
            if (rejuvenationSitesToggle.checked) rejuvenationLayer.addTo(map).bringToFront();
            else map.removeLayer(rejuvenationLayer);
        };
        const updateWestRejuvenationVisibility = () => {
            if (!westRejuvenationLayer) return;
            if (westRejuvenationSitesToggle.checked) westRejuvenationLayer.addTo(map).bringToFront();
            else map.removeLayer(westRejuvenationLayer);
        };
        const updateWestExpansionVisibility = () => {
            if (!westExpansionLayer) return;
            if (westExpansionSitesToggle.checked) westExpansionLayer.addTo(map).bringToFront();
            else map.removeLayer(westExpansionLayer);
        };
        const updateMesujiExpansionVisibility = () => {
            if (!mesujiExpansionLayer) return;
            if (mesujiExpansionSitesToggle.checked) mesujiExpansionLayer.addTo(map).bringToFront();
            else map.removeLayer(mesujiExpansionLayer);
        };
        const updateTubabaExpansionVisibility = () => {
            if (!tubabaExpansionLayer) return;
            if (tubabaExpansionSitesToggle.checked) tubabaExpansionLayer.addTo(map).bringToFront();
            else map.removeLayer(tubabaExpansionLayer);
        };
        const updateLampungTimurRejuvenationVisibility = () => {
            if (!lampungTimurRejuvenationLayer) return;
            if (lampungTimurRejuvenationSitesToggle.checked) lampungTimurRejuvenationLayer.addTo(map).bringToFront();
            else map.removeLayer(lampungTimurRejuvenationLayer);
        };
        const updateLampungTengahExpansionVisibility = () => {
            if (!lampungTengahExpansionLayer) return;
            if (lampungTengahExpansionSitesToggle.checked) lampungTengahExpansionLayer.addTo(map).bringToFront();
            else map.removeLayer(lampungTengahExpansionLayer);
        };
        const updateAdditionalCocoaVisibility = () => {
            if (!additionalCocoaLayer) return;
            if (additionalSitesToggle.checked) additionalCocoaLayer.addTo(map).bringToFront();
            else map.removeLayer(additionalCocoaLayer);
        };
        const updateDigitizedBlocksVisibility = () => {
            if (!digitizedBlocksLayer) return;
            if (digitizedBlocksToggle.checked) {
                digitizedBlocksLayer.addTo(map);
                if (activeLayer) activeLayer.bringToBack();
            } else {
                map.removeLayer(digitizedBlocksLayer);
            }
        };
        const createDigitizedPopup = (properties) => {
            const content = document.createElement('div');
            const title = document.createElement('p');
            title.className = 'popup-title';
            title.textContent = properties.nama_blok || 'Blok Digitasi';
            content.appendChild(title);

            const rows = [
                ['Kode blok', properties.kode_blok],
                ['Kelompok tani', properties.nama_poktan],
                ['Program', properties.program ? properties.program.charAt(0).toUpperCase() + properties.program.slice(1) : null],
                ['Kabupaten', properties.kabupaten],
                ['Kecamatan', properties.kecamatan],
                ['Desa', properties.desa],
                ['Luas digitasi', properties.luas_digitasi_ha ? `${Number(properties.luas_digitasi_ha).toLocaleString('id-ID')} ha` : null],
                ['Varietas', properties.varietas],
                ['Metode', properties.metode_digitasi],
                ['Sumber', properties.sumber]
            ];
            for (const [label, value] of rows) {
                if (!value) continue;
                const row = document.createElement('p');
                row.className = 'popup-row';
                const heading = document.createElement('strong');
                heading.textContent = `${label}: `;
                row.append(heading, document.createTextNode(value));
                content.appendChild(row);
            }
            return content;
        };
        const renderBreadcrumbs = () => {
            breadcrumbs.replaceChildren();
            const addCrumb = (label, action, isCurrent) => {
                if (breadcrumbs.childElementCount > 0) {
                    const separator = document.createElement('span');
                    separator.textContent = '›';
                    breadcrumbs.appendChild(separator);
                }

                const button = document.createElement('button');
                button.type = 'button';
                button.textContent = label;
                if (isCurrent) {
                    button.setAttribute('aria-current', 'page');
                } else {
                    button.addEventListener('click', action);
                }
                breadcrumbs.appendChild(button);
            };

            addCrumb('Kabupaten/kota', showKabupaten, activeLevel === 'kabupaten');
            if (selectedDistrict) {
                addCrumb(selectedDistrict.nama, () => showKecamatan(selectedDistrict), activeLevel === 'kecamatan');
            }
            if (selectedKecamatan) {
                addCrumb(selectedKecamatan.nama, null, activeLevel === 'desa');
            }
        };
        const updateVisibleFeatures = () => {
            if (!activeLayer) return;

            const query = searchInput.value.trim().toLocaleLowerCase('id-ID');
            let visible = 0;
            for (const layer of activeLayers) {
                const properties = layer.feature.properties || {};
                const text = `${properties.nama || ''} ${properties.kecamatan || ''}`.toLocaleLowerCase('id-ID');
                const matches = !query || text.includes(query);
                if (matches) {
                    activeLayer.addLayer(layer);
                    visible++;
                } else {
                    layer.closeTooltip();
                    activeLayer.removeLayer(layer);
                }
            }

            const level = levels[activeLevel];
            resultCount.textContent = query
                ? `Menampilkan ${visible.toLocaleString('id-ID')} dari ${activeLayers.length.toLocaleString('id-ID')} ${level.plural}.`
                : activeLevel === 'kabupaten'
                    ? 'Klik kabupaten/kota pada peta untuk melihat batas kecamatannya.'
                    : activeLevel === 'kecamatan'
                        ? `Menampilkan ${visible.toLocaleString('id-ID')} kecamatan di ${selectedDistrict.nama}. Klik kecamatan untuk melihat desa.`
                        : `Menampilkan ${visible.toLocaleString('id-ID')} desa/kelurahan di ${selectedKecamatan.nama}.`;
        };
        const renderLayer = (geojson, level) => {
            const levelInfo = levels[level];
            activeLevel = level;
            activeLayers = [];
            searchInput.value = '';
            searchLabel.textContent = `Cari ${levelInfo.plural}`;
            searchInput.placeholder = `Cari nama ${levelInfo.plural}`;
            document.getElementById('total-count').textContent = geojson.features.length.toLocaleString('id-ID');
            document.getElementById('total-label').textContent = `${levelInfo.label} ditampilkan`.toLocaleUpperCase('id-ID');
            document.getElementById('current-level').textContent = levelInfo.label;
            document.getElementById('map-tag').textContent = levelInfo.tag;
            document.getElementById('map').setAttribute('aria-label', `Peta interaktif ${levelInfo.plural} di Lampung`);
            document.getElementById('map-error').classList.remove('visible');
            renderBreadcrumbs();

            let layerGroup;
            layerGroup = L.geoJSON(geojson, {
                style: getPolygonStyle,
                onEachFeature: (feature, layer) => {
                    layer.bindTooltip(buildPolygonLabel(feature), {
                        permanent: true,
                        direction: 'center',
                        className: `map-label map-label-${level}`
                    });
                    layer.on({
                        mouseover: (event) => event.target.setStyle({ weight: 2, color: '#315b42', fillOpacity: 0.78 }),
                        mouseout: (event) => layerGroup.resetStyle(event.target)
                    });

                    if (level === 'kabupaten') {
                        layer.on('click', (event) => {
                            if (radiusModeToggle.checked) {
                                runRadiusAnalysis(event.latlng);
                                return;
                            }
                            analyzeRegion(feature);
                            showKecamatan(feature.properties);
                        });
                    } else if (level === 'kecamatan') {
                        layer.on('click', (event) => {
                            if (radiusModeToggle.checked) {
                                runRadiusAnalysis(event.latlng);
                                return;
                            }
                            analyzeRegion(feature);
                            showDesa(feature.properties);
                        });
                    } else {
                        layer.bindPopup(() => createPopup(feature.properties || {}));
                        layer.on('click', (event) => {
                            if (radiusModeToggle.checked) {
                                runRadiusAnalysis(event.latlng);
                                return;
                            }
                            analyzeRegion(feature);
                        });
                    }
                }
            });

            if (activeLayer) {
                activeLayer.eachLayer((layer) => {
                    layer.closeTooltip();
                    layer.unbindTooltip();
                });
                map.removeLayer(activeLayer);
            }
            activeLayer = layerGroup.addTo(map);
            if (kabupatenOutlineLayer) {
                map.removeLayer(kabupatenOutlineLayer);
                kabupatenOutlineLayer = null;
            }
            if ((level === 'kecamatan' || level === 'desa') && districtData) {
                kabupatenOutlineLayer = L.geoJSON(districtData, {
                    interactive: false,
                    style: { color: '#1e293b', weight: 2, opacity: 0.85, fillOpacity: 0 }
                }).addTo(map);
            }
            if (digitizedBlocksLayer && digitizedBlocksToggle.checked) digitizedBlocksLayer.bringToFront();
            if (cocoaLayer && cocoaSitesToggle.checked) cocoaLayer.bringToFront();
            if (rejuvenationLayer && rejuvenationSitesToggle.checked) rejuvenationLayer.bringToFront();
            if (westRejuvenationLayer && westRejuvenationSitesToggle.checked) westRejuvenationLayer.bringToFront();
            if (westExpansionLayer && westExpansionSitesToggle.checked) westExpansionLayer.bringToFront();
            if (mesujiExpansionLayer && mesujiExpansionSitesToggle.checked) mesujiExpansionLayer.bringToFront();
            if (tubabaExpansionLayer && tubabaExpansionSitesToggle.checked) tubabaExpansionLayer.bringToFront();
            if (lampungTimurRejuvenationLayer && lampungTimurRejuvenationSitesToggle.checked) lampungTimurRejuvenationLayer.bringToFront();
            if (lampungTengahExpansionLayer && lampungTengahExpansionSitesToggle.checked) lampungTengahExpansionLayer.bringToFront();
            if (additionalCocoaLayer && additionalSitesToggle.checked) additionalCocoaLayer.bringToFront();
            activeLayer.eachLayer((layer) => activeLayers.push(layer));
            const bounds = activeLayer.getBounds();
            if (bounds.isValid()) {
                map.fitBounds(bounds, { padding: [24, 24] });
            }
            updateVisibleFeatures();
        };
        const showKabupaten = () => {
            navigationRequest++;
            selectedDistrict = null;
            selectedKecamatan = null;
            renderLayer(districtData, 'kabupaten');
        };
        const showKecamatan = async (district) => {
            const request = ++navigationRequest;
            const districtCode = district.kode_kabupaten || district.kode;
            selectedDistrict = { nama: district.kabupaten || district.nama, kode: districtCode };
            selectedKecamatan = null;
            resultCount.textContent = `Memuat batas kecamatan di ${selectedDistrict.nama}...`;

            try {
                let geojson = districtCache.get(districtCode);
                if (!geojson) {
                    geojson = await loadGeoJSON(`kecamatan/${encodeURIComponent(districtCode)}.geojson.gz`);
                    districtCache.set(districtCode, geojson);
                }
                if (request !== navigationRequest) return;

                const features = geojson.features.filter((feature) => feature.properties?.kode_kabupaten === districtCode);
                if (features.length === 0) {
                    throw new Error(`Data kecamatan untuk ${selectedDistrict.nama} tidak ditemukan.`);
                }
                renderLayer({ type: 'FeatureCollection', features }, 'kecamatan');
            } catch (error) {
                if (request !== navigationRequest) return;
                console.error('Gagal memuat kecamatan:', error);
                mapError(error.message);
            }
        };
        const showDesa = async (kecamatan) => {
            const request = ++navigationRequest;
            selectedKecamatan = { nama: kecamatan.nama, kode: kecamatan.kode_kecamatan };
            resultCount.textContent = `Memuat batas desa di ${selectedKecamatan.nama}...`;

            try {
                let geojson = villageCache.get(selectedDistrict.kode);
                if (!geojson) {
                    geojson = await loadGeoJSON(`desa/${encodeURIComponent(selectedDistrict.kode)}.geojson.gz`);
                    villageCache.set(selectedDistrict.kode, geojson);
                }
                if (request !== navigationRequest) return;

                const features = geojson.features.filter((feature) => feature.properties?.kode_kecamatan === selectedKecamatan.kode);
                if (features.length === 0) {
                    throw new Error(`Data desa untuk Kecamatan ${selectedKecamatan.nama} tidak ditemukan.`);
                }
                renderLayer({ type: 'FeatureCollection', features }, 'desa');
            } catch (error) {
                if (request !== navigationRequest) return;
                console.error('Gagal memuat desa:', error);
                mapError(error.message);
            }
        };

        searchInput.addEventListener('input', updateVisibleFeatures);
        thematicSelect.addEventListener('change', async () => {
            activeThematicMap = thematicSelect.value;
            if (activeThematicMap === 'p2' || activeThematicMap === 'p3') {
                try {
                    if (climateData.periodes.length === 0) {
                        const data = await loadClimateIndices(activePeriode);
                        populatePeriodeOptions(data.periodes, data.active_periode);
                    }
                    const metric = activeThematicMap === 'p2' ? 'ndvi' : 'chirps';
                    const targetPeriode = activeThematicMap === 'p2'
                        ? climateData.latest_ndvi_periode
                        : climateData.latest_chirps_periode;
                    if (!hasMetricDataForCurrentPeriod(metric) && targetPeriode && targetPeriode !== activePeriode) {
                        const data = await loadClimateIndices(targetPeriode);
                        populatePeriodeOptions(data.periodes, data.active_periode);
                    }
                } catch (error) {
                    console.error(error);
                }
            }
            if (activeThematicMap === 'p5') {
                await cocoaLocationsReady;
            }
            if (activeThematicMap === 'p6' || activeThematicMap === 'p7') {
                await loadPriorityScores();
            }
            refreshThematicMap();
        });
        periodeSelect.addEventListener('change', async () => {
            const selected = periodeSelect.value;
            if (!selected) return;
            userSelectedPeriode = true;
            try {
                await loadClimateIndices(selected);
                refreshThematicMap();
            } catch (error) {
                console.error('Gagal mengganti periode:', error);
            }
        });
        radiusModeToggle.addEventListener('change', () => {
            if (radiusModeToggle.checked) {
                spatialAnalysisStatus.textContent = `Mode analisis radius aktif (${radiusKmSelect.value} km). Klik di mana saja pada peta untuk menghitung titik kakao dalam radius & jarak terdekat.`;
            } else {
                if (radiusCircleLayer) map.removeLayer(radiusCircleLayer);
                if (radiusCenterMarker) map.removeLayer(radiusCenterMarker);
                if (nearestLineLayer) map.removeLayer(nearestLineLayer);
                spatialAnalysisStatus.textContent = 'Klik poligon kabupaten, kecamatan, atau desa untuk menghitung titik kakao di dalam batasnya.';
            }
        });
        radiusKmSelect.addEventListener('change', () => {
            if (radiusModeToggle.checked && radiusCenterMarker) {
                runRadiusAnalysis(radiusCenterMarker.getLatLng());
            }
        });
        map.on('click', (event) => {
            if (radiusModeToggle.checked) {
                runRadiusAnalysis(event.latlng);
            }
        });

        updateLegend();
        if (activeThematicMap === 'p6' || activeThematicMap === 'p7') {
            loadPriorityScores().then(() => refreshThematicMap());
        }
        loadClimateIndices(activePeriode)
            .then(async (data) => {
                if (activeThematicMap === 'p3' && !userSelectedPeriode && !hasMetricDataForCurrentPeriod('chirps') && data.latest_chirps_periode) {
                    await loadClimateIndices(data.latest_chirps_periode);
                }
                populatePeriodeOptions(climateData.periodes, climateData.active_periode);
                refreshThematicMap();
            })
            .catch((error) => {
                console.error('Gagal memuat daftar periode:', error);
            });
        cocoaSitesToggle.addEventListener('change', updateCocoaVisibility);
        applyAllCocoaYearFilters();
        cocoaYearFilter.querySelectorAll('.year-pill-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                activeCocoaYear = btn.dataset.year || 'all';
                cocoaYearFilter.querySelectorAll('.year-pill-btn').forEach((b) => {
                    b.classList.toggle('is-active', b === btn);
                });
                applyAllCocoaYearFilters();
                refreshThematicMap();
                if (radiusModeToggle.checked && radiusCenterMarker) {
                    runRadiusAnalysis(radiusCenterMarker.getLatLng());
                }
            });
        });
        rejuvenationSitesToggle.addEventListener('change', updateRejuvenationVisibility);
        westRejuvenationSitesToggle.addEventListener('change', updateWestRejuvenationVisibility);
        westExpansionSitesToggle.addEventListener('change', updateWestExpansionVisibility);
        mesujiExpansionSitesToggle.addEventListener('change', updateMesujiExpansionVisibility);
        tubabaExpansionSitesToggle.addEventListener('change', updateTubabaExpansionVisibility);
        lampungTimurRejuvenationSitesToggle.addEventListener('change', updateLampungTimurRejuvenationVisibility);
        lampungTengahExpansionSitesToggle.addEventListener('change', updateLampungTengahExpansionVisibility);
        additionalSitesToggle.addEventListener('change', updateAdditionalCocoaVisibility);
        digitizedBlocksToggle.addEventListener('change', updateDigitizedBlocksVisibility);
        resultCount.textContent = 'Memuat batas kabupaten/kota...';
        loadCocoaGeoJSON()
            .then((geojson) => {
                const configuredSources = new Set(cocoaLocationSources.map(([kabupaten, program]) => `${kabupaten}|${program}`));
                const additionalFeatures = geojson.features.filter((feature) => (
                    !configuredSources.has(`${feature.properties?.kabupaten}|${feature.properties?.program}`)
                ));
                if (additionalFeatures.length === 0) return;

                const mappedCount = additionalFeatures.filter((feature) => feature.geometry?.type === 'Point').length;
                const totalArea = additionalFeatures.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0),
                    0
                );
                const reviewCount = additionalFeatures.filter((feature) => feature.properties?.perlu_verifikasi).length;
                additionalCocoaLayer = createCocoaLayer({ features: additionalFeatures }, '#d94f4f');
                additionalSitesToggleRow.hidden = false;
                additionalSiteStatus.textContent = `${additionalFeatures.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${mappedCount < additionalFeatures.length ? ` · ${mappedCount} bertitik, ${additionalFeatures.length - mappedCount} tanpa koordinat` : ''}${reviewCount ? ` · ${reviewCount} perlu verifikasi` : ''}`;
                updateAdditionalCocoaVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat lokasi tambahan:', error);
                additionalSitesToggleRow.hidden = false;
                additionalSiteStatus.textContent = `Titik tambahan gagal dimuat: ${error.message}`;
                additionalSitesToggle.disabled = true;
            });
        loadCocoaGeoJSON('Way Kanan', 'perluasan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0),
                    0
                );
                cocoaLayer = createCocoaLayer(geojson, '#8a4b2f');
                siteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha`;
                updateCocoaVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat titik lokasi kakao:', error);
                siteStatus.textContent = `Titik kakao gagal dimuat: ${error.message}`;
                cocoaSitesToggle.disabled = true;
            });
        loadCocoaGeoJSON('Lampung Selatan', 'peremajaan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0),
                    0
                );
                const reviewCount = geojson.features.filter((feature) => feature.properties?.perlu_verifikasi).length;
                rejuvenationLayer = createCocoaLayer(geojson, '#2f6d8a');
                rejuvenationSiteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${reviewCount ? ` · ${reviewCount} titik perlu verifikasi` : ''}`;
                updateRejuvenationVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat titik peremajaan kakao:', error);
                rejuvenationSiteStatus.textContent = `Titik peremajaan gagal dimuat: ${error.message}`;
                rejuvenationSitesToggle.disabled = true;
            });
        loadCocoaGeoJSON('Lampung Barat', 'peremajaan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0),
                    0
                );
                const mappedCount = geojson.features.filter((feature) => feature.geometry?.type === 'Point').length;
                const reviewCount = geojson.features.filter((feature) => feature.properties?.perlu_verifikasi).length;
                const unlocatedCount = geojson.features.length - mappedCount;
                westRejuvenationLayer = createCocoaLayer(geojson, '#6a8f3c');
                westRejuvenationSiteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${unlocatedCount ? ` · ${mappedCount} titik dipetakan, ${unlocatedCount} tanpa koordinat valid` : ''}${reviewCount ? ` · ${reviewCount} titik perlu verifikasi` : ''}`;
                updateWestRejuvenationVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat titik peremajaan kakao Lampung Barat:', error);
                westRejuvenationSiteStatus.textContent = `Titik peremajaan gagal dimuat: ${error.message}`;
                westRejuvenationSitesToggle.disabled = true;
            });
        loadCocoaGeoJSON('Lampung Barat', 'perluasan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0),
                    0
                );
                const reviewCount = geojson.features.filter((feature) => feature.properties?.perlu_verifikasi).length;
                westExpansionLayer = createCocoaLayer(geojson, '#9a5c9e');
                westExpansionSiteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${reviewCount ? ` · ${reviewCount} titik perlu verifikasi` : ''}`;
                updateWestExpansionVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat titik perluasan kakao Lampung Barat:', error);
                westExpansionSiteStatus.textContent = `Titik perluasan gagal dimuat: ${error.message}`;
                westExpansionSitesToggle.disabled = true;
            });
        loadCocoaGeoJSON('Mesuji', 'perluasan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0),
                    0
                );
                const mappedCount = geojson.features.filter((feature) => feature.geometry?.type === 'Point').length;
                const reviewCount = geojson.features.filter((feature) => feature.properties?.perlu_verifikasi).length;
                const unlocatedCount = geojson.features.length - mappedCount;
                mesujiExpansionLayer = createCocoaLayer(geojson, '#d57835');
                mesujiExpansionSiteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${unlocatedCount ? ` · ${mappedCount} titik dipetakan, ${unlocatedCount} tanpa koordinat valid` : ''}${reviewCount ? ` · ${reviewCount} titik perlu verifikasi` : ''}`;
                updateMesujiExpansionVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat titik perluasan kakao Mesuji:', error);
                mesujiExpansionSiteStatus.textContent = `Titik perluasan gagal dimuat: ${error.message}`;
                mesujiExpansionSitesToggle.disabled = true;
            });
        loadCocoaGeoJSON('Tulang Bawang Barat', 'perluasan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0),
                    0
                );
                const mappedCount = geojson.features.filter((feature) => feature.geometry?.type === 'Point').length;
                const reviewCount = geojson.features.filter((feature) => feature.properties?.perlu_verifikasi).length;
                const unlocatedCount = geojson.features.length - mappedCount;
                tubabaExpansionLayer = createCocoaLayer(geojson, '#267f8f');
                tubabaExpansionSiteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${unlocatedCount ? ` · ${mappedCount} titik dipetakan, ${unlocatedCount} tanpa koordinat valid` : ''}${reviewCount ? ` · ${reviewCount} titik perlu verifikasi` : ''}`;
                updateTubabaExpansionVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat titik perluasan kakao Tulang Bawang Barat:', error);
                tubabaExpansionSiteStatus.textContent = `Titik perluasan gagal dimuat: ${error.message}`;
                tubabaExpansionSitesToggle.disabled = true;
            });
        loadCocoaGeoJSON('Lampung Timur', 'peremajaan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0),
                    0
                );
                const reviewCount = geojson.features.filter((feature) => feature.properties?.perlu_verifikasi).length;
                lampungTimurRejuvenationLayer = createCocoaLayer(geojson, '#6d5aa5');
                lampungTimurRejuvenationSiteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${reviewCount ? ` · ${reviewCount} titik perlu verifikasi` : ''}`;
                updateLampungTimurRejuvenationVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat titik peremajaan kakao Lampung Timur:', error);
                lampungTimurRejuvenationSiteStatus.textContent = `Titik peremajaan gagal dimuat: ${error.message}`;
                lampungTimurRejuvenationSitesToggle.disabled = true;
            });
        loadCocoaGeoJSON('Lampung Tengah', 'perluasan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0),
                    0
                );
                const reviewCount = geojson.features.filter((feature) => feature.properties?.perlu_verifikasi).length;
                lampungTengahExpansionLayer = createCocoaLayer(geojson, '#c4872b');
                lampungTengahExpansionSiteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${reviewCount ? ` · ${reviewCount} titik perlu verifikasi` : ''}`;
                updateLampungTengahExpansionVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat titik perluasan kakao Lampung Tengah:', error);
                lampungTengahExpansionSiteStatus.textContent = `Titik perluasan gagal dimuat: ${error.message}`;
                lampungTengahExpansionSitesToggle.disabled = true;
            });
        const lampungTengahRejuvenationSitesToggle = document.getElementById('lampung-tengah-rejuvenation-sites-toggle');
        const lampungTengahRejuvenationSiteStatus = document.getElementById('lampung-tengah-rejuvenation-site-status');
        const updateLampungTengahRejuvenationVisibility = () => {
            if (!lampungTengahRejuvenationLayer) return;
            if (lampungTengahRejuvenationSitesToggle.checked) lampungTengahRejuvenationLayer.addTo(map).bringToFront();
            else map.removeLayer(lampungTengahRejuvenationLayer);
        };
        lampungTengahRejuvenationSitesToggle.addEventListener('change', updateLampungTengahRejuvenationVisibility);
        loadCocoaGeoJSON('Lampung Tengah', 'peremajaan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce((total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0), 0);
                const reviewCount = geojson.features.filter((feature) => feature.properties?.perlu_verifikasi).length;
                lampungTengahRejuvenationLayer = createCocoaLayer(geojson, '#b04a6f');
                lampungTengahRejuvenationSiteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${reviewCount ? ` · ${reviewCount} titik perlu verifikasi` : ''}`;
                updateLampungTengahRejuvenationVisibility();
            })
            .catch((error) => {
                lampungTengahRejuvenationSiteStatus.textContent = `Titik peremajaan gagal dimuat: ${error.message}`;
                lampungTengahRejuvenationSitesToggle.disabled = true;
            });
        const pesawaranExpansionSitesToggle = document.getElementById('pesawaran-expansion-sites-toggle');
        const pesawaranExpansionSiteStatus = document.getElementById('pesawaran-expansion-site-status');
        const updatePesawaranExpansionVisibility = () => {
            if (!pesawaranExpansionLayer) return;
            if (pesawaranExpansionSitesToggle.checked) pesawaranExpansionLayer.addTo(map).bringToFront();
            else map.removeLayer(pesawaranExpansionLayer);
        };
        pesawaranExpansionSitesToggle.addEventListener('change', updatePesawaranExpansionVisibility);
        loadCocoaGeoJSON('Pesawaran', 'perluasan')
            .then((geojson) => {
                const totalArea = geojson.features.reduce((total, feature) => total + Number(feature.properties?.luas_lahan_ha || 0), 0);
                const reviewCount = geojson.features.filter((feature) => feature.properties?.perlu_verifikasi).length;
                pesawaranExpansionLayer = createCocoaLayer(geojson, '#3a8f6e');
                pesawaranExpansionSiteStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} lokasi · ${totalArea.toLocaleString('id-ID')} ha${reviewCount ? ` · ${reviewCount} titik perlu verifikasi` : ''}`;
                updatePesawaranExpansionVisibility();
            })
            .catch((error) => {
                pesawaranExpansionSiteStatus.textContent = `Titik perluasan gagal dimuat: ${error.message}`;
                pesawaranExpansionSitesToggle.disabled = true;
            });
        loadGeoJSON('digitasi-blok-kakao.geojson')
            .then((geojson) => {
                const totalArea = geojson.features.reduce(
                    (total, feature) => total + Number(feature.properties?.luas_digitasi_ha || 0),
                    0
                );
                digitizedBlocksLayer = L.geoJSON(geojson, {
                    style: {
                        color: '#b45309',
                        weight: 2,
                        fillColor: '#facc15',
                        fillOpacity: 0.63
                    },
                    onEachFeature: (feature, layer) => {
                        layer.bindPopup(() => createDigitizedPopup(feature.properties || {}));
                    }
                });
                digitizedBlocksStatus.textContent = `${geojson.features.length.toLocaleString('id-ID')} blok poligon · ${totalArea.toLocaleString('id-ID')} ha (QGIS)`;
                updateDigitizedBlocksVisibility();
            })
            .catch((error) => {
                console.error('Gagal memuat poligon digitasi:', error);
                digitizedBlocksStatus.textContent = `Poligon digitasi gagal dimuat: ${error.message}`;
                digitizedBlocksToggle.disabled = true;
            });
        const qgisDistrictPalette = {
            'Kota Bandar Lampung': '#b82e2e',
            'Kota Metro': '#b8652e',
            'Lampung Barat': '#b89c2e',
            'Lampung Tengah': '#9cb82e',
            'Lampung Timur': '#65b82e',
            'Lampung Utara': '#2eb82e',
            'Mesuji': '#2eb865',
            'Pesawaran': '#2eb89c',
            'Pesisir Barat': '#2e9cb8',
            'Pringsewu': '#2e65b8',
            'Tanggamus': '#2e2eb8',
            'Tulang Bawang': '#652eb8',
            'Tulang Bawang Barat': '#9c2eb8',
            'Way Kanan': '#b82e9c',
            'Lampung Selatan': '#b82e65'
        };
        loadGeoJSON('kabupaten.geojson.gz')
            .then((geojson) => {
                districtData = geojson;
                const districts = [...geojson.features].sort((a, b) => a.properties.nama.localeCompare(b.properties.nama, 'id'));
                districts.forEach((feature, index) => {
                    const code = feature.properties.kode_kabupaten;
                    const nama = feature.properties.nama;
                    const hue = (index * 360) / districts.length;
                    districtColors.set(code, qgisDistrictPalette[nama] || `hsl(${hue.toFixed(2)} 60% 45%)`);
                });
                renderLayer(geojson, 'kabupaten');
            })
            .catch((error) => {
                console.error('Gagal memuat batas kabupaten/kota:', error);
                mapError(error.message);
            });
        const legendPanelToggle = document.getElementById('legend-panel-toggle');
        const legendPanel = document.getElementById('legend-panel');
        const legendKabupatenList = document.getElementById('legend-kabupaten-list');
        let legendLocationsCache = [];

        if (legendPanelToggle && legendPanel) {
            legendPanelToggle.addEventListener('click', () => {
                const isOpen = document.body.classList.toggle('legend-panel-open');
                legendPanelToggle.setAttribute('aria-expanded', String(isOpen));
                legendPanel.setAttribute('aria-hidden', String(!isOpen));
            });
        }

        function renderLegendKabupatenList(yearFilter) {
            if (!legendKabupatenList) return;
            const filtered = legendLocationsCache.filter((item) => {
                if (!yearFilter || yearFilter === 'all') return true;
                return String(item.tahun) === String(yearFilter);
            });

            if (filtered.length === 0) {
                legendKabupatenList.innerHTML = '<p class="panel-copy">Tidak ada data untuk tahun anggaran ini.</p>';
                return;
            }

            const byKab = new Map();
            filtered.forEach((item) => {
                const kab = item.kabupaten || 'Lainnya';
                const kec = item.kecamatan || 'Lainnya';
                const luas = Number(item.luas_lahan_ha) || 0;
                const batang = Number(item.jumlah_benih_batang) || 0;
                const prog = item.program ? (item.program.charAt(0).toUpperCase() + item.program.slice(1)) : '';
                if (!byKab.has(kab)) {
                    byKab.set(kab, { count: 0, luas: 0, batang: 0, programs: new Set(), kecamatans: new Map() });
                }
                const kabEntry = byKab.get(kab);
                kabEntry.count += 1;
                kabEntry.luas += luas;
                kabEntry.batang += batang;
                if (prog) kabEntry.programs.add(prog);
                if (!kabEntry.kecamatans.has(kec)) {
                    kabEntry.kecamatans.set(kec, { count: 0, luas: 0, batang: 0, programs: new Set() });
                }
                const kecEntry = kabEntry.kecamatans.get(kec);
                kecEntry.count += 1;
                kecEntry.luas += luas;
                kecEntry.batang += batang;
                if (prog) kecEntry.programs.add(prog);
            });

            const sortedKabs = [...byKab.entries()].sort((a, b) => a[0].localeCompare(b[0], 'id'));
            legendKabupatenList.innerHTML = sortedKabs.map(([kab, data]) => {
                const color = qgisDistrictPalette[kab] || '#2f6b47';
                const progLabel = [...data.programs].sort().join(' & ');
                const sortedKecs = [...data.kecamatans.entries()].sort((a, b) => a[0].localeCompare(b[0], 'id'));
                const kecRows = sortedKecs.map(([kec, kData]) => {
                    const kProgs = [...kData.programs].sort();
                    const badges = kProgs.map((p) => {
                        const cls = p.toLowerCase() === 'peremajaan' ? 'legend-prog-peremajaan' : 'legend-prog-perluasan';
                        return `<span class="legend-prog-badge ${cls}">${p}</span>`;
                    }).join('');
                    const batangText = kData.batang > 0 ? ` · ${kData.batang.toLocaleString('id-ID')} btg` : '';
                    const pct = data.luas > 0 ? Math.min(100, Math.round((kData.luas / data.luas) * 100)) : 0;
                    return `
                        <div class="legend-kecamatan-row">
                            <div class="legend-kec-top">
                                <span class="legend-kec-name">${kec}</span>
                                <span class="legend-kec-badges">${badges}</span>
                            </div>
                            <div class="legend-kec-stats">
                                <span>${kData.count} poktan · ${kData.luas.toLocaleString('id-ID', { maximumFractionDigits: 2 })} ha${batangText}</span>
                                <span>${pct}%</span>
                            </div>
                            <div class="legend-kec-bar"><i style="width:${pct}%;background:${color};"></i></div>
                        </div>
                    `;
                }).join('');

                const kabBatangText = data.batang > 0 ? ` · ${data.batang.toLocaleString('id-ID')} btg` : '';
                return `
                    <details class="legend-kabupaten-item">
                        <summary>
                            <span class="legend-kab-left">
                                <input type="checkbox" class="legend-kab-toggle" data-kab="${kab}" checked onclick="event.stopPropagation()" aria-label="Tampilkan ${kab}">
                                <span class="legend-kab-dot" style="background:${color};"></span>
                                <span>
                                    ${kab}
                                    ${progLabel ? `<small style="display:block;font-weight:500;color:#6a786f;font-size:10.5px;">${progLabel}</small>` : ''}
                                </span>
                            </span>
                            <span class="legend-kab-meta">${data.count} poktan · ${data.luas.toLocaleString('id-ID', { maximumFractionDigits: 2 })} ha${kabBatangText}</span>
                        </summary>
                        <div class="legend-kecamatan-list">
                            ${kecRows}
                        </div>
                    </details>
                `;
            }).join('');

            legendKabupatenList.querySelectorAll('.legend-kab-toggle').forEach((cb) => {
                cb.addEventListener('change', (e) => {
                    const kabName = e.target.dataset.kab;
                    const checked = e.target.checked;
                    document.querySelectorAll('.layer-list .site-toggle').forEach((row) => {
                        const title = row.querySelector('strong')?.textContent || '';
                        if (title.includes(kabName)) {
                            const input = row.querySelector('input[type="checkbox"]');
                            if (input && input.checked !== checked) {
                                input.checked = checked;
                                input.dispatchEvent(new Event('change', { bubbles: true }));
                            }
                        }
                    });
                });
            });
        }

        fetch('/map-data/cocoa-locations')
            .then((res) => res.json())
            .then((data) => {
                if (Array.isArray(data?.features)) {
                    legendLocationsCache = data.features.map((f) => f.properties || {});
                } else {
                    legendLocationsCache = Array.isArray(data) ? data : (data.data || []);
                }
                const activeBtn = document.querySelector('#cocoa-year-filter .year-pill-btn.is-active');
                renderLegendKabupatenList(activeBtn ? activeBtn.dataset.year : '2026');
            })
            .catch(() => {
                if (legendKabupatenList) {
                    legendKabupatenList.innerHTML = '<p class="panel-copy">Gagal memuat data legenda.</p>';
                }
            });

        document.querySelectorAll('#cocoa-year-filter .year-pill-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                renderLegendKabupatenList(btn.dataset.year);
            });
        });

        const legendToggleAllBtn = document.getElementById('legend-toggle-all-btn');
        if (legendToggleAllBtn && legendKabupatenList) {
            legendToggleAllBtn.addEventListener('click', () => {
                const checkboxes = [...legendKabupatenList.querySelectorAll('.legend-kab-toggle')];
                if (checkboxes.length === 0) return;
                const anyChecked = checkboxes.some((cb) => cb.checked);
                const nextState = !anyChecked;
                checkboxes.forEach((cb) => {
                    if (cb.checked !== nextState) {
                        cb.checked = nextState;
                        cb.dispatchEvent(new Event('change', { bubbles: true }));
                    }
                });
                legendToggleAllBtn.textContent = nextState ? 'Uncentang semua' : 'Centang semua';
            });
        }

        const legendDigitizedToggle = document.getElementById('legend-digitized-blocks-toggle');
        const mainDigitizedToggle = document.getElementById('digitized-blocks-toggle');
        if (legendDigitizedToggle && mainDigitizedToggle) {
            legendDigitizedToggle.addEventListener('change', () => {
                mainDigitizedToggle.checked = legendDigitizedToggle.checked;
                mainDigitizedToggle.dispatchEvent(new Event('change', { bubbles: true }));
            });
        }
    </script>
</body>
</html>
