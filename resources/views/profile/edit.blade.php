@extends('layouts.app')

@section('title', 'Ganti Password')
@section('heading', 'Ganti Password')

@section('content')

<div class="form-card">
    <p style="color:#889; margin-top:-6px;">Masuk sebagai <b>{{ auth()->user()->isAdmin() ? 'Admin' : 'Pelanggan' }}</b> ({{ auth()->user()->name }})</p>

    <form method="POST" action="{{ route('profile.update') }}">
        @csrf
        @method('PUT')

        <label for="password_lama">Password Lama</label>
        <input type="password" id="password_lama" name="password_lama" required>

        <label for="password">Password Baru</label>
        <input type="password" id="password" name="password" required minlength="6">

        <label for="password_confirmation">Ulangi Password Baru</label>
        <input type="password" id="password_confirmation" name="password_confirmation" required minlength="6">

        <div style="margin-top:18px;">
            <button type="submit">Simpan Password Baru</button>
            <a href="{{ route('dashboard') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>
</div>

@endsection
