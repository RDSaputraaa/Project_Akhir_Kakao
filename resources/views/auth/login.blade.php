@extends('layouts.admin')

@section('title', 'Masuk Pengelola')

@section('content')
    <section class="card" style="max-width: 440px; margin: 5vh auto;">
        <h1>Masuk pengelola</h1>
        <p class="lead">Login diperlukan untuk mengubah data lokasi kakao.</p>
        <form method="POST" action="{{ route('login.store') }}" class="form-grid">
            @csrf
            <div class="field wide">
                <label for="email">Email admin</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required autofocus>
            </div>
            <div class="field wide">
                <label for="password">Kata sandi</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required>
            </div>
            <label class="checkbox wide">
                <input type="checkbox" name="remember" value="1">
                Ingat saya di perangkat ini
            </label>
            <div class="actions wide">
                <button class="button button-primary" type="submit">Masuk</button>
                <a class="button" href="{{ route('map') }}">Kembali ke peta</a>
            </div>
        </form>
    </section>
@endsection
