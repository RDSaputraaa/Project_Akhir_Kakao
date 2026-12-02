<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f5f7f2">
    <title>Peta Kecamatan Lampung | SIG</title>
    <link rel="preconnect" href="https://unpkg.com">
    <link rel="preconnect" href="https://tile.openstreetmap.org">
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
        body { margin: 0; min-width: 320px; min-height: 100vh; }
        button, input, select { font: inherit; }
        .topbar {
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 clamp(20px, 5vw, 72px);
            background: rgba(255, 255, 255, .9);
            border-bottom: 1px solid #e8ece5;
        }
        .brand { display: flex; align-items: center; gap: 12px; font-size: 14px; font-weight: 750; letter-spacing: .08em; }
        .brand-mark {
            display: grid;
            width: 36px;
            height: 36px;
            place-items: center;
            border-radius: 12px;
            background: #e7f2e8;
            color: #26734d;
        }
        .brand-mark svg { width: 21px; height: 21px; }
        .topbar-note { color: #708078; font-size: 13px; }
        main { width: min(1440px, 100%); margin: 0 auto; padding: 34px clamp(18px, 4vw, 56px) 48px; }
        .intro { margin-bottom: 24px; }
        .eyebrow { margin: 0 0 8px; color: #37815b; font-size: 11px; font-weight: 750; letter-spacing: .15em; text-transform: uppercase; }
        h1 { margin: 0; font-size: clamp(26px, 4vw, 38px); line-height: 1.15; letter-spacing: -.04em; }
        .subtitle { margin: 10px 0 0; color: #68766e; font-size: 14px; line-height: 1.6; }
        .workspace { display: grid; grid-template-columns: 292px minmax(0, 1fr); gap: 18px; align-items: stretch; }
        .panel, .map-card { overflow: hidden; border: 1px solid #e4e9e1; border-radius: 18px; background: white; box-shadow: 0 10px 35px rgba(27, 47, 34, .045); }
        .panel { padding: 20px; }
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
        .field input:focus, .field select:focus { border-color: #53a477; box-shadow: 0 0 0 3px rgba(83, 164, 119, .13); }
        .stats { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin: 21px 0 17px; }
        .stat { padding: 13px; border-radius: 12px; background: #f5f8f3; }
        .stat strong { display: block; font-size: 20px; letter-spacing: -.04em; }
        .stat span { display: block; margin-top: 4px; color: #7a877f; font-size: 10px; }
        .result-count { margin: 0; color: #627068; font-size: 11px; }
        .divider { height: 1px; margin: 19px 0; background: #edf0eb; }
        .legend { display: flex; align-items: center; gap: 9px; color: #647168; font-size: 11px; line-height: 1.5; }
        .legend-swatch { width: 17px; height: 17px; flex: 0 0 auto; border: 2px solid #fff; border-radius: 5px; background: linear-gradient(135deg, #e87968, #e7c55a 35%, #62b58a 68%, #768add); box-shadow: 0 0 0 1px #b8c5ba; }
        .source-note { margin: 16px 0 0; color: #869189; font-size: 10px; line-height: 1.6; }
        .map-card { position: relative; min-height: 570px; }
        #map { position: absolute; inset: 0; min-height: 570px; background: #edf2eb; }
        .map-tag {
            position: absolute;
            z-index: 500;
            top: 14px;
            left: 14px;
            padding: 9px 12px;
            border: 1px solid rgba(226, 232, 224, .9);
            border-radius: 10px;
            background: rgba(255, 255, 255, .94);
            color: #405248;
            font-size: 11px;
            font-weight: 650;
            box-shadow: 0 3px 12px rgba(30, 48, 36, .08);
            pointer-events: none;
        }
        .map-error { display: none; position: absolute; z-index: 600; inset: 0; place-items: center; padding: 24px; background: rgba(255,255,255,.92); text-align: center; }
        .map-error.visible { display: grid; }
        .map-error strong { display: block; margin-bottom: 6px; color: #8e382f; font-size: 14px; }
        .map-error span { color: #68766e; font-size: 12px; line-height: 1.5; }
        .leaflet-popup-content-wrapper { border-radius: 12px; }
        .popup-title { margin: 0 0 8px; color: #20352a; font-size: 14px; font-weight: 750; }
        .popup-row { margin: 4px 0; color: #617168; font-size: 11px; }
        .popup-row strong { color: #344a3c; }
        .leaflet-control-zoom a { color: #345743 !important; }

        @media (max-width: 760px) {
            .topbar { height: 62px; }
            .topbar-note { display: none; }
            main { padding-top: 26px; }
            .workspace { grid-template-columns: 1fr; }
            .panel { padding: 17px; }
            .map-card, #map { min-height: 62vh; }
            .map-card { min-height: 62vh; }
            .filter-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
            .filter-row .field { min-width: 0; }
        }
        @media (max-width: 430px) {
            .filter-row { grid-template-columns: 1fr; gap: 0; }
            .map-card, #map { min-height: 58vh; }
            .map-card { min-height: 58vh; }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <span class="brand-mark" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none"><path d="M3.5 6.5 8.5 4l7 3 5-2.5v13L15.5 20l-7-3-5 2.5v-13Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M8.5 4v13m7-10v13" stroke="currentColor" stroke-width="1.7"/></svg>
            </span>
            SIG LAMPUNG
        </div>
        <span class="topbar-note">Peta batas wilayah administrasi</span>
    </header>

    <main>
        <section class="intro">
            <p class="eyebrow">Sistem Informasi Geografis</p>
            <h1>Peta Kecamatan Lampung</h1>
            <p class="subtitle">Jelajahi batas wilayah kecamatan dan cari berdasarkan nama kecamatan atau kabupaten/kota.</p>
        </section>

        <section class="workspace" aria-label="Peta administrasi kecamatan">
            <aside class="panel">
                <h2>Jelajahi wilayah</h2>
                <p class="panel-copy">Gunakan pencarian atau pilih kabupaten/kota untuk menyaring peta.</p>

                <div class="filter-row">
                    <label class="field">
                        <span>Cari wilayah</span>
                        <input id="search" type="search" placeholder="Contoh: Kalianda" autocomplete="off">
                    </label>
                    <label class="field">
                        <span>Kabupaten / kota</span>
                        <select id="district-filter">
                            <option value="">Semua kabupaten/kota</option>
                        </select>
                    </label>
                </div>

                <div class="stats">
                    <div class="stat"><strong id="total-count">—</strong><span>FITUR WILAYAH</span></div>
                    <div class="stat"><strong id="district-count">—</strong><span>KABUPATEN / KOTA</span></div>
                </div>
                <p class="result-count" id="result-count" aria-live="polite">Memuat data peta...</p>

                <div class="divider"></div>
                <div class="legend"><span class="legend-swatch"></span><span>Warna berbeda untuk setiap kabupaten/kota</span></div>
                <p class="source-note">Sumber: data shapefile Kecamatan.zip. Sistem koordinat sumber WGS 84 (EPSG:4326). Peta dasar dari OpenStreetMap.</p>
            </aside>

            <div class="map-card">
                <div id="map" role="application" aria-label="Peta interaktif kecamatan di Provinsi Lampung"></div>
                <div class="map-tag">Lampung · Batas administrasi</div>
                <div class="map-error" id="map-error" role="alert">
                    <div><strong>Data peta tidak dapat dimuat</strong><span id="map-error-message">Pastikan file GeoJSON tersedia dan coba muat ulang halaman.</span></div>
                </div>
            </div>
        </section>
    </main>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        const map = L.map('map', { scrollWheelZoom: false, zoomControl: false });
        L.control.zoom({ position: 'topright' }).addTo(map);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(map);

        const searchInput = document.getElementById('search');
        const districtFilter = document.getElementById('district-filter');
        const resultCount = document.getElementById('result-count');
        const districtColors = new Map();
        const colorForFeature = (feature) => {
            return districtColors.get(feature.properties?.kabupaten) || '#758577';
        };
        const mapError = (message) => {
            document.getElementById('map-error-message').textContent = message;
            document.getElementById('map-error').classList.add('visible');
            resultCount.textContent = 'Data peta gagal dimuat.';
        };
        const createPopup = (properties) => {
            const content = document.createElement('div');
            const title = document.createElement('p');
            title.className = 'popup-title';
            title.textContent = properties.nama || 'Wilayah tidak bernama';
            content.appendChild(title);

            for (const [label, value] of [['Kabupaten / kota', properties.kabupaten], ['Provinsi', properties.provinsi], ['Kode kecamatan', properties.kode_kecamatan], ['Kode kabupaten', properties.kode_kabupaten]]) {
                if (!value) continue;
                const row = document.createElement('p');
                row.className = 'popup-row';
                const heading = document.createElement('strong');
                heading.textContent = `${label}: `;
                row.append(heading, document.createTextNode(value));
                content.appendChild(row);
            }

            if (properties.keterangan) {
                const note = document.createElement('p');
                note.className = 'popup-row';
                note.textContent = properties.keterangan;
                content.appendChild(note);
            }
            return content;
        };

        fetch(@json(asset('data/kecamatan.geojson')))
            .then((response) => {
                if (!response.ok) throw new Error(`Server mengembalikan status ${response.status}.`);
                return response.json();
            })
            .then((geojson) => {
                if (geojson.type !== 'FeatureCollection' || !Array.isArray(geojson.features) || geojson.features.length === 0) {
                    throw new Error('Struktur GeoJSON kosong atau tidak valid.');
                }

                const features = geojson.features;
                const districts = [...new Set(features.map((feature) => feature.properties?.kabupaten).filter(Boolean))]
                    .sort((a, b) => a.localeCompare(b, 'id'));
                document.getElementById('total-count').textContent = features.length.toLocaleString('id-ID');
                document.getElementById('district-count').textContent = districts.length.toLocaleString('id-ID');
                districts.forEach((district, index) => {
                    const option = document.createElement('option');
                    option.value = district;
                    option.textContent = district;
                    districtFilter.appendChild(option);
                    const hue = (index * 360) / districts.length;
                    districtColors.set(district, `hsl(${hue.toFixed(2)} 60% 45%)`);
                });

                const sourceLayer = L.geoJSON(geojson, {
                    style: (feature) => ({
                        color: colorForFeature(feature),
                        weight: 1,
                        opacity: 0.9,
                        fillColor: colorForFeature(feature),
                        fillOpacity: 0.48
                    }),
                    onEachFeature: (feature, layer) => {
                        layer.bindPopup(() => createPopup(feature.properties || {}));
                        layer.on({
                            mouseover: (event) => event.target.setStyle({ weight: 2, color: '#315b42', fillOpacity: 0.62 }),
                            mouseout: (event) => sourceLayer.resetStyle(event.target)
                        });
                    }
                });
                const visibleLayer = L.featureGroup().addTo(map);
                const layers = [];
                sourceLayer.eachLayer((layer) => layers.push(layer));
                map.fitBounds(sourceLayer.getBounds(), { padding: [24, 24] });

                const updateVisibleFeatures = () => {
                    const query = searchInput.value.trim().toLocaleLowerCase('id-ID');
                    const selectedDistrict = districtFilter.value;
                    let visible = 0;

                    for (const layer of layers) {
                        const properties = layer.feature.properties || {};
                        const matchesDistrict = !selectedDistrict || properties.kabupaten === selectedDistrict;
                        const searchableText = `${properties.nama || ''} ${properties.kabupaten || ''} ${properties.provinsi || ''}`.toLocaleLowerCase('id-ID');
                        const matchesSearch = !query || searchableText.includes(query);
                        if (matchesDistrict && matchesSearch) {
                            visibleLayer.addLayer(layer);
                            visible++;
                        } else {
                            visibleLayer.removeLayer(layer);
                        }
                    }

                    resultCount.textContent = `Menampilkan ${visible.toLocaleString('id-ID')} dari ${features.length.toLocaleString('id-ID')} fitur wilayah.`;
                };

                searchInput.addEventListener('input', updateVisibleFeatures);
                districtFilter.addEventListener('change', updateVisibleFeatures);
                updateVisibleFeatures();
            })
            .catch((error) => {
                console.error('Gagal memuat data GeoJSON kecamatan:', error);
                mapError(error.message);
            });
    </script>
</body>
</html>
