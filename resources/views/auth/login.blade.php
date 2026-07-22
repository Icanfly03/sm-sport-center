@extends('layouts.app')

@section('title', 'Masuk - SM Sport Center')

@section('content')
<div class="auth-box">
    <h2>Masuk ke SM Sport Center</h2>

    @if (session('status'))
        <div class="alert-success">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert-error">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf
        <label for="email">Email</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>

        <label for="password">Password</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Login</button>
    </form>

    <p style="margin-top:16px; font-size:14px;">Belum punya akun? <a href="{{ route('register') }}">Daftar di sini</a></p>
</div>
@endsection
