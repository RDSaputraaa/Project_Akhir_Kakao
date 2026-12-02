@extends('layouts.admin')

@section('title', 'Tambah Lokasi')

@section('content')
    <h1>Tambah lokasi kakao</h1>
    <p class="lead">Lokasi tanpa koordinat tersimpan di daftar, tetapi tidak muncul sebagai titik pada peta.</p>
    @include('admin.locations._form', ['location' => null, 'action' => route('admin.locations.store'), 'method' => 'POST'])
@endsection
