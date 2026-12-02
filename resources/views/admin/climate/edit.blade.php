@extends('layouts.admin')

@section('title', 'Ubah Data Runtun Waktu')

@section('content')
    <div class="toolbar">
        <div>
            <h1>Ubah Data Runtun Waktu</h1>
            <p class="lead">Perbarui nilai NDVI atau curah hujan CHIRPS untuk {{ $record->kecamatan }} ({{ $record->periode }}).</p>
        </div>
        <a class="button" href="{{ route('admin.climate.index') }}">Kembali</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.climate.update', $record) }}">
            @csrf
            @method('PUT')
            @include('admin.climate._form', ['record' => $record])
            <div class="actions" style="margin-top: 20px;">
                <button class="button button-primary" type="submit">Simpan perubahan</button>
                <a class="button" href="{{ route('admin.climate.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
