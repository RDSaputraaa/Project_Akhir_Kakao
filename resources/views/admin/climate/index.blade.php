@extends('layouts.admin')

@section('title', 'Data Runtun Waktu NDVI & CHIRPS')

@section('content')
    <div class="toolbar">
        <div>
            <h1>Data Runtun Waktu (NDVI &amp; CHIRPS)</h1>
            <p class="lead">Kelola data indeks vegetasi (NDVI) dan curah hujan bulanan (CHIRPS) per kecamatan. Menambah periode baru (misalnya <code>2026-11</code>) akan langsung memperbarui pilihan periode dan tampilan Peta P2 &amp; P3.</p>
        </div>
        <div class="actions">
            <a class="button" href="{{ route('map') }}">Lihat peta</a>
            <a class="button button-primary" href="{{ route('admin.climate.create') }}">+ Tambah periode</a>
        </div>
    </div>

    <div class="card">
        <form class="filters" method="GET" action="{{ route('admin.climate.index') }}">
            <div class="field" style="flex: 1 1 200px;">
                <label for="q">Cari kecamatan</label>
                <input id="q" name="q" type="search" value="{{ $filters['q'] ?? '' }}" placeholder="Contoh: Natar, Kasui">
            </div>
            <div class="field" style="flex: 0 1 170px;">
                <label for="periode">Periode</label>
                <select id="periode" name="periode">
                    <option value="">Semua periode</option>
                    @foreach ($periodes as $periode)
                        <option value="{{ $periode }}" @selected(($filters['periode'] ?? '') === $periode)>{{ $periode }}</option>
                    @endforeach
                </select>
            </div>
            <div class="field" style="flex: 0 1 210px;">
                <label for="kabupaten">Kabupaten/Kota</label>
                <select id="kabupaten" name="kabupaten">
                    <option value="">Semua kabupaten</option>
                    @foreach ($districts as $district)
                        <option value="{{ $district }}" @selected(($filters['kabupaten'] ?? '') === $district)>{{ $district }}</option>
                    @endforeach
                </select>
            </div>
            <div class="actions" style="align-self: flex-end;">
                <button class="button button-primary" type="submit">Terapkan</button>
                @if (array_filter($filters))
                    <a class="button" href="{{ route('admin.climate.index') }}">Reset</a>
                @endif
            </div>
        </form>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Periode</th>
                        <th>Kecamatan</th>
                        <th>Kabupaten/Kota</th>
                        <th>NDVI</th>
                        <th>CHIRPS (mm)</th>
                        <th>Sumber</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td><strong>{{ $record->periode }}</strong></td>
                            <td>{{ $record->kecamatan }}<small>{{ $record->kode_kecamatan }}</small></td>
                            <td>{{ $record->kabupaten }}</td>
                            <td>{{ $record->ndvi !== null ? number_format($record->ndvi, 4, ',', '.') : '—' }}</td>
                            <td>{{ $record->chirps !== null ? number_format($record->chirps, 2, ',', '.') : '—' }}</td>
                            <td><small>{{ $record->sumber_data ?? '—' }}</small></td>
                            <td>
                                <div class="actions">
                                    <a class="button" href="{{ route('admin.climate.edit', $record) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.climate.destroy', $record) }}" onsubmit="return confirm('Hapus data periode ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="empty" colspan="7">Belum ada data runtun waktu yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="pagination">
            {{ $records->links() }}
        </div>
    </div>
@endsection
