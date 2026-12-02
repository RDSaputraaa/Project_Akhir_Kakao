@php
    $selectedKabupaten = old('kabupaten_filter', $record->kabupaten ?? '');
    $selectedKodeKecamatan = old('kode_kecamatan', $record->kode_kecamatan ?? '');
@endphp

<div class="form-grid">
    <div class="field">
        <label for="kabupaten_filter">Kabupaten/Kota</label>
        <select id="kabupaten_filter" name="kabupaten_filter" required>
            <option value="">Pilih kabupaten/kota</option>
            @foreach (array_keys($kecamatanCatalog) as $kabupaten)
                <option value="{{ $kabupaten }}" @selected($selectedKabupaten === $kabupaten)>{{ $kabupaten }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="kode_kecamatan">Kecamatan</label>
        <select id="kode_kecamatan" name="kode_kecamatan" required>
            <option value="">Pilih kecamatan</option>
        </select>
        @error('kode_kecamatan') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="periode">Periode (YYYY-MM)</label>
        <input id="periode" name="periode" type="text" value="{{ old('periode', $record->periode ?? '2026-11') }}" placeholder="Contoh: 2026-11" pattern="\d{4}-(0[1-9]|1[0-2])" required>
        @error('periode') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="sumber_data">Sumber Data</label>
        <input id="sumber_data" name="sumber_data" type="text" value="{{ old('sumber_data', $record->sumber_data ?? 'Google Earth Engine / Input Admin') }}">
        @error('sumber_data') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="ndvi">Nilai NDVI (-1 s.d. 1)</label>
        <input id="ndvi" name="ndvi" type="number" step="0.0001" min="-1" max="1" value="{{ old('ndvi', $record->ndvi ?? '') }}" placeholder="Contoh: 0.7250">
        @error('ndvi') <span class="field-error">{{ $message }}</span> @enderror
    </div>

    <div class="field">
        <label for="chirps">Curah Hujan CHIRPS (mm)</label>
        <input id="chirps" name="chirps" type="number" step="0.01" min="0" max="5000" value="{{ old('chirps', $record->chirps ?? '') }}" placeholder="Contoh: 185.50">
        @error('chirps') <span class="field-error">{{ $message }}</span> @enderror
    </div>
</div>

<script>
    (function () {
        const catalog = @json($kecamatanCatalog);
        const kabSelect = document.getElementById('kabupaten_filter');
        const kecSelect = document.getElementById('kode_kecamatan');
        const initialCode = @json($selectedKodeKecamatan);

        function populateKecamatan(kabupaten, selectedCode) {
            const items = catalog[kabupaten] || [];
            kecSelect.innerHTML = '<option value="">Pilih kecamatan</option>';
            items.forEach((item) => {
                const opt = document.createElement('option');
                opt.value = item.kode_kecamatan;
                opt.textContent = `${item.kecamatan} (${item.kode_kecamatan})`;
                if (selectedCode && item.kode_kecamatan === selectedCode) {
                    opt.selected = true;
                }
                kecSelect.appendChild(opt);
            });
        }

        if (kabSelect.value) {
            populateKecamatan(kabSelect.value, initialCode);
        }

        kabSelect.addEventListener('change', () => {
            populateKecamatan(kabSelect.value, '');
        });
    })();
</script>
