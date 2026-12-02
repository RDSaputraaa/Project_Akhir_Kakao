@extends('layouts.admin')

@section('title', 'Ubah Lokasi')

@section('content')
    <h1>Ubah lokasi kakao</h1>
    <p class="lead">Perubahan akan langsung tersimpan di database dan diperbarui pada peta.</p>
    @include('admin.locations._form', ['location' => $location, 'action' => route('admin.locations.update', $location), 'method' => 'PUT'])
@endsection
