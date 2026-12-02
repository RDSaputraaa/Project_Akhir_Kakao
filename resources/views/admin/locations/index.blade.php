@extends('layouts.admin')

@section('title', 'Data Lokasi Kakao')

@section('content')
    <div class="toolbar">
        <div>
            <h1>Data lokasi kakao</h1>
            <p class="lead">Tambah, ubah, atau hapus titik lokasi yang tampil pada peta.</p>
        </div>
        <a class="button button-primary" href="{{ route('admin.locations.create') }}">+ Tambah lokasi</a>
    </div>

    <form class="filters" method="GET" action="{{ route('admin.locations.index') }}">
        <div class="field" style="flex: 2 1 240px;">
            <label for="q">Cari kelompok, desa, atau kecamatan</label>
            <input id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Nama kelompok atau wilayah">
        </div>
        <div class="field" style="flex: 1 1 150px;">
            <label for="program">Program</label>
            <select id="program" name="program">
                <option value="">Semua program</option>
                <option value="peremajaan" @selected(($filters['program'] ?? '') === 'peremajaan')>Peremajaan</option>
                <option value="perluasan" @selected(($filters['program'] ?? '') === 'perluasan')>Perluasan</option>
            </select>
        </div>
        <div class="field" style="flex: 1 1 180px;">
            <label for="kabupaten">Kabupaten</label>
            <select id="kabupaten" name="kabupaten">
                <option value="">Semua kabupaten</option>
                @foreach ($districts as $district)
                    <option value="{{ $district }}" @selected(($filters['kabupaten'] ?? '') === $district)>{{ $district }}</option>
                @endforeach
            </select>
        </div>
        <button class="button" type="submit">Terapkan</button>
        <a class="button" href="{{ route('admin.locations.index') }}">Reset</a>
    </form>

    <section class="card">
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Kelompok & wilayah</th>
                        <th>Program</th>
                        <th>Luas</th>
                        <th>Koordinat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($locations as $location)
                        <tr>
                            <td>
                                <strong>{{ $location->nama_poktan }}</strong>
                                <small>{{ $location->desa }}, {{ $location->kecamatan }}, {{ $location->kabupaten }}</small>
                                @if ($location->perlu_verifikasi)
                                    <small>Perlu verifikasi koordinat</small>
                                @endif
                            </td>
                            <td>{{ ucfirst($location->program) }}</td>
                            <td>{{ number_format($location->luas_lahan_ha, 2, ',', '.') }} ha</td>
                            <td>{{ $location->latitude !== null && $location->longitude !== null ? $location->latitude . ', ' . $location->longitude : 'Belum ada' }}</td>
                            <td>
                                <div class="actions">
                                    <a class="button" href="{{ route('admin.locations.edit', $location) }}">Ubah</a>
                                    <form method="POST" action="{{ route('admin.locations.destroy', $location) }}" onsubmit="return confirm('Hapus lokasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="button button-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="5">Tidak ada lokasi yang cocok dengan pencarian.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pagination">{{ $locations->links() }}</div>
    </section>
@endsection
