@php
    $halamanLive = auth()->check() && request()->routeIs(...[
        'admin.dashboard', 'admin.akun.index', 'admin.reservasi.index',
        'admin.pembayaran.index', 'admin.pengumuman.index',
        'pelanggan.dashboard', 'pelanggan.reservasi.index', 'pelanggan.pengumuman.index',
    ]);
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @auth
    <meta name="notifikasi-feed" content="{{ route('notifikasi.feed') }}">
@endauth
@if ($halamanLive)
    <meta name="live-refresh" content="5000">
    @endif
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lux-body antialiased">
    <div class="min-h-screen">
        @include('layouts.navigation')

        @isset($header)
            <header class="bg-white border-b border-neutral-200">
                <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8 lux-heading">
                    {{ $header }}
                </div>
            </header>
        @endisset

        <main data-live-root="{{ request()->path() }}">{{ $slot }}</main>
    </div>
    <x-notifikasi />
</body>
</html>
