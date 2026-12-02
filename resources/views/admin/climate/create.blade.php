@extends('layouts.admin')

@section('title', 'Tambah Data Runtun Waktu')

@section('content')
    <div class="toolbar">
        <div>
            <h1>Tambah Data Runtun Waktu</h1>
            <p class="lead">Masukkan nilai NDVI dan/atau curah hujan CHIRPS untuk periode baru (misalnya <code>2026-11</code>).</p>
        </div>
        <a class="button" href="{{ route('admin.climate.index') }}">Kembali</a>
    </div>

    <div class="card">
        <form method="POST" action="{{ route('admin.climate.store') }}">
            @csrf
            @include('admin.climate._form', ['record' => null])
            <div class="actions" style="margin-top: 20px;">
                <button class="button button-primary" type="submit">Simpan data periode</button>
                <a class="button" href="{{ route('admin.climate.index') }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
