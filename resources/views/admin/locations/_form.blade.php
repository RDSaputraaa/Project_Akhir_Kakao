<form class="card" method="POST" action="{{ $action }}">
    @csrf
    @if ($method !== 'POST')
        @method($method)
    @endif
    <div class="form-grid">
        <div class="field">
            <label for="program">Program *</label>
            <select id="program" name="program" required>
                <option value="">Pilih program</option>
                <option value="perluasan" @selected(old('program', $location?->program) === 'perluasan')>Perluasan</option>
                <option value="peremajaan" @selected(old('program', $location?->program) === 'peremajaan')>Peremajaan</option>
            </select>
            @error('program')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="kabupaten">Kabupaten/kota *</label>
            <select id="kabupaten" name="kabupaten" data-current="{{ old('kabupaten', $location?->kabupaten) }}" required>
                <option value="" selected disabled>Pilih kabupaten/kota</option>
                @foreach ($administrativeAreas as $district => $subdistricts)
                    <option value="{{ $district }}">{{ preg_replace('/^Kota /', '', $district) }}</option>
                @endforeach
            </select>
            @error('kabupaten')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="kecamatan">Kecamatan *</label>
            <select id="kecamatan" name="kecamatan" data-current="{{ old('kecamatan', $location?->kecamatan) }}" required disabled>
                <option value="" selected disabled>Pilih kabupaten/kota terlebih dahulu</option>
            </select>
            @error('kecamatan')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        @foreach (['desa' => 'Desa/kelurahan', 'nama_poktan' => 'Nama kelompok tani'] as $name => $label)
            <div class="field">
                <label for="{{ $name }}">{{ $label }} *</label>
                <input id="{{ $name }}" name="{{ $name }}" value="{{ old($name, $location?->$name) }}" maxlength="255" required>
                @error($name)<span class="field-error">{{ $message }}</span>@enderror
            </div>
        @endforeach
        <div class="field">
            <label for="luas_lahan_ha">Luas lahan (ha) *</label>
            <input id="luas_lahan_ha" name="luas_lahan_ha" type="number" min="0.001" step="0.001" value="{{ old('luas_lahan_ha', $location?->luas_lahan_ha) }}" required>
            @error('luas_lahan_ha')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="jumlah_benih_batang">Jumlah benih (batang)</label>
            <input id="jumlah_benih_batang" name="jumlah_benih_batang" type="number" min="0" step="1" value="{{ old('jumlah_benih_batang', $location?->jumlah_benih_batang) }}">
            @error('jumlah_benih_batang')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="varietas_benih">Varietas benih</label>
            <input id="varietas_benih" name="varietas_benih" value="{{ old('varietas_benih', $location?->varietas_benih) }}" maxlength="255">
            @error('varietas_benih')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="hok">Tenaga kerja (HOK)</label>
            <input id="hok" name="hok" type="number" min="0" step="0.001" value="{{ old('hok', $location?->hok) }}">
            @error('hok')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field wide">
            <label>Pilih titik pada peta</label>
            <p class="coordinate-map-help">Klik lokasi yang tepat pada peta, atau isi latitude dan longitude di bawah. Marker dapat digeser untuk menyesuaikan titik.</p>
            <p class="coordinate-map-status" id="coordinate-map-status" role="status" aria-live="polite">Memuat peta pemilih koordinat...</p>
            <div class="coordinate-map" id="coordinate-map" role="application" aria-label="Peta untuk memilih koordinat lokasi kakao"></div>
        </div>
        <div class="field">
            <label for="latitude">Lintang (latitude)</label>
            <input id="latitude" name="latitude" type="number" min="-90" max="90" step="any" value="{{ old('latitude', $location?->latitude) }}" placeholder="Contoh: -4.2020">
            @error('latitude')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field">
            <label for="longitude">Bujur (longitude)</label>
            <input id="longitude" name="longitude" type="number" min="-180" max="180" step="any" value="{{ old('longitude', $location?->longitude) }}" placeholder="Contoh: 105.0850">
            @error('longitude')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field wide">
            <label for="koordinat_sumber">Koordinat sesuai dokumen sumber</label>
            <input id="koordinat_sumber" name="koordinat_sumber" value="{{ old('koordinat_sumber', $location?->koordinat_sumber) }}" maxlength="255">
            @error('koordinat_sumber')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field wide">
            <label for="catatan_koordinat">Catatan koordinat</label>
            <textarea id="catatan_koordinat" name="catatan_koordinat" maxlength="2000">{{ old('catatan_koordinat', $location?->catatan_koordinat) }}</textarea>
            @error('catatan_koordinat')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <div class="field wide">
            <label for="sumber_dokumen">Sumber data/dokumen</label>
            <input id="sumber_dokumen" name="sumber_dokumen" value="{{ old('sumber_dokumen', $location?->sumber_dokumen) }}" maxlength="255">
            @error('sumber_dokumen')<span class="field-error">{{ $message }}</span>@enderror
        </div>
        <label class="checkbox wide">
            <input type="checkbox" name="perlu_verifikasi" value="1" @checked(old('perlu_verifikasi', $location?->perlu_verifikasi ?? false))>
            Koordinat perlu diverifikasi
        </label>
        <div class="actions wide">
            <button class="button button-primary" type="submit">Simpan</button>
            <a class="button" href="{{ route('admin.locations.index') }}">Batal</a>
        </div>
    </div>
</form>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    (() => {
        const districtSelect = document.getElementById('kabupaten');
        const subdistrictSelect = document.getElementById('kecamatan');
        const administrativeAreas = @json($administrativeAreas);
        const normalizeAreaName = (value) => String(value || '')
            .trim()
            .toLocaleLowerCase('id-ID')
            .replace(/^(kota|kabupaten)\s+/, '')
            .replace(/\s+/g, ' ');
        const matchingOptionValue = (select, value) => [...select.options]
            .find((option) => option.value && normalizeAreaName(option.value) === normalizeAreaName(value))?.value || '';
        const populateSubdistricts = (selectedName = '') => {
            const district = districtSelect.value;
            const names = administrativeAreas[district] || [];
            subdistrictSelect.replaceChildren(new Option(
                district ? 'Pilih kecamatan' : 'Pilih kabupaten/kota terlebih dahulu',
                ''
            ));
            subdistrictSelect.disabled = names.length === 0;

            names.forEach((name) => subdistrictSelect.add(new Option(name, name)));

            const selectedValue = matchingOptionValue(subdistrictSelect, selectedName);
            if (selectedValue) subdistrictSelect.value = selectedValue;
        };
        const selectedDistrict = matchingOptionValue(districtSelect, districtSelect.dataset.current);
        if (selectedDistrict) districtSelect.value = selectedDistrict;
        districtSelect.addEventListener('change', () => populateSubdistricts());
        populateSubdistricts(subdistrictSelect.dataset.current);

        const mapElement = document.getElementById('coordinate-map');
        const status = document.getElementById('coordinate-map-status');
        const latitudeInput = document.getElementById('latitude');
        const longitudeInput = document.getElementById('longitude');

        if (!window.L) {
            status.textContent = 'Peta pemilih tidak dapat dimuat. Koordinat tetap bisa diisi secara manual.';
            return;
        }

        const readCoordinates = () => {
            const latitudeText = latitudeInput.value.trim();
            const longitudeText = longitudeInput.value.trim();
            if (!latitudeText || !longitudeText) return null;

            const latitude = Number(latitudeText);
            const longitude = Number(longitudeText);
            if (!Number.isFinite(latitude) || !Number.isFinite(longitude)
                || latitude < -90 || latitude > 90 || longitude < -180 || longitude > 180) {
                return null;
            }

            return [latitude, longitude];
        };
        const initialCoordinates = readCoordinates();
        const coordinateMap = L.map(mapElement).setView(initialCoordinates || [-4.8, 105.2], initialCoordinates ? 12 : 7);
        L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(coordinateMap);

        let marker = null;
        const setInputs = (latitude, longitude) => {
            latitudeInput.value = latitude.toFixed(6);
            longitudeInput.value = longitude.toFixed(6);
            status.textContent = `Koordinat terpilih: ${latitudeInput.value}, ${longitudeInput.value}`;
        };
        const setMarker = (coordinates, centerMap = false) => {
            if (!marker) {
                marker = L.marker(coordinates, { draggable: true }).addTo(coordinateMap);
                marker.on('dragend', () => {
                    const position = marker.getLatLng();
                    setInputs(position.lat, position.lng);
                });
            } else {
                marker.setLatLng(coordinates);
            }

            if (centerMap) coordinateMap.setView(coordinates, Math.max(coordinateMap.getZoom(), 12));
        };
        const updateFromInputs = (centerMap = false) => {
            const coordinates = readCoordinates();
            if (!coordinates) {
                if (marker) {
                    coordinateMap.removeLayer(marker);
                    marker = null;
                }

                status.textContent = latitudeInput.value || longitudeInput.value
                    ? 'Isi latitude dan longitude dengan angka yang valid, atau klik peta.'
                    : 'Klik peta untuk memilih titik, atau isi koordinat secara manual.';
                return;
            }

            setMarker(coordinates, centerMap);
            status.textContent = `Koordinat terpilih: ${latitudeInput.value}, ${longitudeInput.value}`;
        };

        coordinateMap.on('click', (event) => {
            setInputs(event.latlng.lat, event.latlng.lng);
            setMarker([event.latlng.lat, event.latlng.lng]);
        });
        latitudeInput.addEventListener('input', () => updateFromInputs());
        longitudeInput.addEventListener('input', () => updateFromInputs());
        latitudeInput.addEventListener('change', () => updateFromInputs(true));
        longitudeInput.addEventListener('change', () => updateFromInputs(true));

        if (initialCoordinates) {
            setMarker(initialCoordinates);
            status.textContent = `Koordinat terpilih: ${latitudeInput.value}, ${longitudeInput.value}`;
        } else {
            status.textContent = 'Klik peta untuk memilih titik, atau isi koordinat secara manual.';
        }
    })();
</script>
