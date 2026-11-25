<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50 text-gray-800">
    <header class="bg-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-4 flex justify-between items-center">
            <div class="font-bold text-lg">{{ config('app.name') }}</div>
            <nav class="flex items-center gap-4 text-sm">
                <a href="{{ route('status-pendaftaran') }}" class="underline">Cek Status Pendaftaran</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="px-3 py-1 bg-gray-800 text-white rounded">Dashboard</a>
                @else
                    <a href="{{ route('login') }}">Login</a>
                    <a href="{{ route('register') }}" class="px-3 py-1 bg-gray-800 text-white rounded">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <section class="max-w-6xl mx-auto px-4 py-12 grid md:grid-cols-2 gap-8 items-center">
        <div>
            <h1 class="text-3xl font-bold mb-3">Reservasi Perawatan Salon Kecantikan</h1>
            <p class="text-gray-600 mb-6">
                Pilih perawatan, tentukan jadwal, dan lakukan pembayaran dengan mudah secara online.
            </p>
            @guest
                <a href="{{ route('register') }}" class="px-5 py-2 bg-gray-800 text-white rounded">Daftar Sekarang</a>
            @endguest
        </div>

        @if (file_exists(public_path('media/profil-salon.mp4')))
            <video controls class="rounded shadow w-full">
                <source src="{{ asset('media/profil-salon.mp4') }}" type="video/mp4">
            </video>
        @endif
    </section>

    <section class="max-w-6xl mx-auto px-4 pb-16">
        <h2 class="text-xl font-semibold mb-4">Daftar Perawatan</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach ($perawatan as $p)
                @php $file = 'images/perawatan/'.Str::slug($p->nama).'.jpg'; @endphp
                <div class="bg-white rounded shadow overflow-hidden">
                    @if (file_exists(public_path($file)))
                        <img src="{{ asset($file) }}" alt="{{ $p->nama }}" class="h-40 w-full object-cover">
                    @else
                        <div class="h-40 bg-pink-100 flex items-center justify-center text-4xl font-bold text-pink-300">
                            {{ Str::substr($p->nama, 0, 1) }}
                        </div>
                    @endif
                    <div class="p-4">
                        <h3 class="font-semibold">{{ $p->nama }}</h3>
                        <p class="text-sm text-gray-600">{{ $p->deskripsi }}</p>
                        <div class="mt-2 text-sm">
                            <b>Rp {{ number_format($p->harga, 0, ',', '.') }}</b>
                            <span class="text-gray-500">• {{ $p->durasi_menit }} menit</span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</body>
</html>