<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SM Sport Center')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        @auth
            <div class="header-bar">
                <h2>@yield('heading', 'SM Sport Center')</h2>
                <div class="header-actions">
                    Halo, <strong>{{ auth()->user()->name }}</strong>
                    | <a href="{{ route('profile.edit') }}">Ganti Password</a>
                    | <form method="POST" action="{{ route('logout') }}" class="inline-form">
                        @csrf
                        <a href="#" onclick="event.preventDefault(); this.closest('form').submit();">Keluar</a>
                      </form>
                </div>
            </div>
        @endauth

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

        @yield('content')
    </div>

    <script src="{{ asset('js/reservasi.js') }}" defer></script>
    @yield('scripts')
</body>
</html>
