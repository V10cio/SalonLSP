<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @if (auth()->check() && auth()->user()->role === 'admin')
    <meta name="admin-notifikasi-url" content="{{ route('admin.notifikasi') }}">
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

        <main>{{ $slot }}</main>
    </div>
    <x-notifikasi />
</body>
</html>
