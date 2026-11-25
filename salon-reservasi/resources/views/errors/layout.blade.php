<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('kode') - {{ config('app.name') }}</title>
    @vite(['resources/css/app.css'])
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white p-8 rounded shadow text-center max-w-md w-full">
        <div class="text-6xl font-bold text-gray-300">@yield('kode')</div>
        <h1 class="text-xl font-semibold mt-2">@yield('judul')</h1>
        <p class="text-gray-600 mt-2 text-sm">@yield('pesan')</p>
        <div class="mt-6 flex justify-center gap-3">
            <a href="{{ url('/') }}" class="px-4 py-2 bg-gray-800 text-white rounded text-sm">Ke Beranda</a>
            <a href="javascript:history.back()" class="px-4 py-2 border rounded text-sm">Kembali</a>
        </div>
    </div>
</body>
</html>