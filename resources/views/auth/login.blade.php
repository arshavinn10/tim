@extends('auth.layout')

@section('title', 'Masuk')
@section('heading', 'Masuk')
@section('intro', 'Masuk dengan akun pengguna. Akun admin masuk melalui panel admin.')

@section('content')
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="field">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            @error('email')<div class="error">{{ $message }}</div>@enderror
        </div>
        <div class="field">
            <label for="password">Kata sandi</label>
            <input id="password" name="password" type="password" autocomplete="current-password" required>
            @error('password')<div class="error">{{ $message }}</div>@enderror
        </div>
        <label class="remember">
            <input name="remember" type="checkbox" value="1">
            Ingat saya
        </label>
        <button type="submit">Masuk</button>
    </form>
    <p class="switch">Belum punya akun? <a href="{{ route('register') }}">Daftar</a></p>
@endsection
