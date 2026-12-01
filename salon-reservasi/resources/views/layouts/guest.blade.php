<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">
    @if (request()->routeIs('status-pendaftaran') && request()->filled('email'))
    <meta name="live-refresh" content="5000">
    @endif
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lux-body antialiased">
    <div class="min-h-screen flex flex-col justify-center items-center py-10 px-4">
        <a href="{{ url('/') }}" class="lux-brand mb-8">{{ config('app.name') }}</a>

        <div data-live-root="{{ request()->path() }}" class="w-full sm:max-w-md bg-white border border-neutral-200 px-8 py-8">
            {{ $slot }}
        </div>
    </div>
    <x-notifikasi />
</body>
</html>
