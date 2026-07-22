@extends('layouts.app')

@section('title', 'Daftar Akun - SM Sport Center')

@section('content')
<div class="auth-box">
    <h2>Daftar Akun Pelanggan</h2>

    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf
        <label for="name">Nama Lengkap</label>
        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus>

        <label for="no_hp">No. HP</label>
        <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" required>

        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required minlength="6">

        <label for="password_confirmation">Konfirmasi Password</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6">

        <button type="submit">Daftar</button>
    </form>

    <p style="margin-top:16px; font-size:14px;">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
</div>
@endsection
