<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'UniPeer') }}</title>

    <link rel="stylesheet" href="{{ asset('css/newauth.css') }}">
    
</head>
<body class="loading">

    <div class="login-container">
        <div class="brand-box text-center mb-2">
            <span class="material-icons brand-icon">school</span>
            <h2 class="logo-text mb-0">UNIPeer</h2>
        </div>

        <div class="login-card shadow-sm">
            {{ $slot }}
        </div>
    </div>

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/newauth.js') }}"></script>
</body>
</html>