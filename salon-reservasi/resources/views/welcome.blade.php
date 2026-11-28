@php
    $linkReservasi = auth()->guest()
        ? route('register')
        : (auth()->user()->role === 'pelanggan' ? route('pelanggan.reservasi.create') : route('admin.dashboard'));

    $adaHero = file_exists(public_path('images/hero.jpg'));
    $gayaHero = $adaHero
        ? "background:linear-gradient(rgba(0,0,0,.45),rgba(0,0,0,.45)),url('".asset('images/hero.jpg')."') center/cover"
        : 'background:linear-gradient(135deg,#171717,#3b2f25)';
@endphp
<!DOCTYPE html>
<html lang="id" style="scroll-behavior:smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Jost:wght@300;400;500&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="lux-body antialiased">

    {{-- Bar pengumuman tipis --}}
    <div class="bg-black text-white text-center py-2 text-[11px] uppercase tracking-[.25em]">
        Reservasi perawatan online, mudah dan elegan
    </div>

    {{-- Header --}}
    <header class="bg-white border-b border-neutral-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 grid grid-cols-3 items-center">
            <nav class="hidden md:flex gap-6">
                <a href="#koleksi" class="lux-link">Perawatan</a>
                <a href="#pengumuman" class="lux-link">Pengumuman</a>
                <a href="#langkah" class="lux-link">Cara Reservasi</a>
            </nav>
            <div class="md:hidden"></div>

            <a href="{{ url('/') }}" class="lux-brand text-center">{{ config('app.name') }}</a>

            <nav class="flex justify-end items-center gap-5">
                <a href="{{ route('status-pendaftaran') }}" class="lux-link hidden sm:inline">Cek Status</a>
                @auth
                    <a href="{{ route('dashboard') }}" class="lux-link">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="lux-link">Masuk</a>
                    <a href="{{ route('register') }}" class="lux-link">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    {{-- Hero --}}
    @php
        $adaVideo = file_exists(public_path('media/hero.mp4'));
        $adaHero = file_exists(public_path('images/hero.jpg'));
    @endphp
    <section class="lux-hero flex items-center justify-center text-center text-white min-h-[560px] h-[90vh]">
        @if ($adaVideo)
            <video class="lux-hero-video" autoplay muted loop playsinline
                @if ($adaHero) poster="{{ asset('images/hero.jpg') }}" @endif>
                <source src="{{ asset('media/hero.mp4') }}" type="video/mp4">
            </video>
        @elseif ($adaHero)
            <div class="lux-hero-bg" style="background-image:url('{{ asset('images/hero.jpg') }}')"></div>
        @else
            <div class="lux-hero-bg" style="background:linear-gradient(135deg,#171717,#3b2f25)"></div>
            <div class="lux-glow lux-glow-1"></div>
            <div class="lux-glow lux-glow-2"></div>
        @endif
        <div class="lux-hero-overlay"></div>

        <div class="px-6 max-w-3xl reveal">
            <div class="lux-eyebrow mb-4" style="color:#e6cfa3">Salon Kecantikan</div>
            <h1 class="lux-hero-title text-5xl md:text-7xl leading-tight font-medium">
                Seni Merawat<br>Kecantikan Anda
            </h1>
            <p class="mt-6 text-sm md:text-base font-light tracking-wide text-neutral-200">
                Pilih perawatan, tentukan jadwal, dan nikmati pengalaman yang dirancang khusus untuk Anda.
            </p>
            <div class="mt-10">
                <a href="{{ $linkReservasi }}" class="lux-btn-light">Reservasi Sekarang</a>
            </div>
        </div>
    </section>

    {{-- Pengantar --}}
    <section class="max-w-3xl mx-auto px-6 py-24 text-center reveal">
        <div class="lux-eyebrow mb-4">Filosofi Kami</div>
        <p class="lux-serif text-3xl md:text-4xl leading-snug">
            Setiap perawatan adalah momen untuk Anda: tenang, personal, dan dikerjakan dengan penuh ketelitian.
        </p>
    </section>

    {{-- Koleksi perawatan --}}
    <section id="koleksi" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24">
        <div class="text-center mb-12 reveal">
            <div class="lux-eyebrow mb-3">Koleksi</div>
            <h2 class="lux-serif text-4xl">Perawatan Kami</h2>
        </div>

        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-x-6 gap-y-12">
            @foreach ($perawatan as $p)
                @php $file = 'images/perawatan/'.Str::slug($p->nama).'.jpg'; @endphp
                <a href="{{ $linkReservasi }}" class="lux-card block reveal">
                    <div class="lux-card-img aspect-[3/4] bg-neutral-100">
                        @if (file_exists(public_path($file)))
                            <img src="{{ asset($file) }}" alt="{{ $p->nama }}" class="w-full h-full object-cover">
                        @else
                            <div class="lux-ph w-full h-full flex items-center justify-center">
                                <x-ikon-perawatan :nama="$p->nama" class="lux-ph-icon w-20 h-20 text-[#b08d57]" />
                            </div>
                        @endif
                    </div>
                    <div class="pt-4 text-center">
                        <h3 class="text-xs uppercase tracking-[.25em]">{{ $p->nama }}</h3>
                        <p class="text-sm text-neutral-500 mt-2 font-light">{{ $p->deskripsi }}</p>
                        <p class="mt-2 lux-serif text-xl">
                            Rp {{ number_format($p->harga, 0, ',', '.') }}
                            <span class="text-sm text-neutral-400 font-sans">· {{ $p->durasi_menit }} menit</span>
                        </p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Video profil --}}
    @if (file_exists(public_path('media/profil-salon.mp4')))
        <section class="bg-black text-white py-24">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center reveal">
                <div class="lux-eyebrow mb-3" style="color:#e6cfa3">Kisah Kami</div>
                <h2 class="lux-serif text-4xl mb-10">Pengalaman di Salon Kami</h2>
                <video controls class="w-full">
                    <source src="{{ asset('media/profil-salon.mp4') }}" type="video/mp4">
                </video>
            </div>
        </section>
    @endif

    {{-- Pengumuman terbaru --}}
    @if ($pengumuman->count())
        <section id="pengumuman" class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
            <div class="text-center mb-12 reveal">
                <div class="lux-eyebrow mb-3">Terbaru</div>
                <h2 class="lux-serif text-4xl">Pengumuman</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                @foreach ($pengumuman as $p)
                    <article class="lux-card reveal">
                        @if ($p->gambar)
                            <div class="lux-card-img aspect-[4/3] mb-4">
                                <img src="{{ asset('storage/'.$p->gambar) }}" alt="{{ $p->judul }}"
                                     class="w-full h-full object-cover">
                            </div>
                        @endif
                        <x-video-pengumuman :p="$p" />
                        <div class="text-xs uppercase tracking-[.2em] text-neutral-400">
                            {{ $p->created_at->format('d M Y') }}
                        </div>
                        <h3 class="lux-serif text-2xl mt-1">{{ $p->judul }}</h3>
                        <p class="text-sm text-neutral-600 font-light mt-2">{{ Str::limit($p->isi, 120) }}</p>
                    </article>
                @endforeach
            </div>
        </section>
    @endif

    {{-- Langkah reservasi --}}
    <section id="langkah" class="bg-white border-y border-neutral-200 py-24">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-14 reveal">
                <div class="lux-eyebrow mb-3">Mudah</div>
                <h2 class="lux-serif text-4xl">Cara Reservasi</h2>
            </div>

            <div class="grid md:grid-cols-3 gap-10 text-center">
                @foreach ([
                    ['01', 'Daftar Akun', 'Buat akun dan tunggu verifikasi dari admin salon.'],
                    ['02', 'Pilih Jadwal', 'Pilih perawatan, tanggal, dan jam. Admin akan mengonfirmasi jadwal Anda.'],
                    ['03', 'Konfirmasi Pembayaran', 'Unggah bukti transfer dan pantau statusnya langsung di akun Anda.'],
                ] as [$no, $judul, $isi])
                    <div class="reveal">
                        <div class="lux-serif text-6xl" style="color:#b08d57">{{ $no }}</div>
                        <h3 class="text-xs uppercase tracking-[.25em] mt-3">{{ $judul }}</h3>
                        <p class="text-sm text-neutral-500 font-light mt-3">{{ $isi }}</p>
                    </div>
                @endforeach
            </div>

            <div class="text-center mt-14 reveal">
                <a href="{{ $linkReservasi }}" class="lux-btn">Mulai Reservasi</a>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer class="bg-black text-neutral-400">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16 grid md:grid-cols-3 gap-10 text-sm font-light">
            <div>
                <div class="lux-brand" style="color:#fff">{{ config('app.name') }}</div>
                <p class="mt-4">Salon kecantikan dengan layanan reservasi online.</p>
            </div>
            <div>
                <div class="text-white text-xs uppercase tracking-[.25em] mb-4">Kontak</div>
                <p>Jl. Contoh No. 123</p>
                <p>+62 812-3456-7890</p>
                <p>halo@salon.test</p>
            </div>
            <div>
                <div class="text-white text-xs uppercase tracking-[.25em] mb-4">Jam Buka</div>
                <p>Senin - Sabtu: 09.00 - 20.00</p>
                <p>Minggu: 10.00 - 17.00</p>
            </div>
        </div>
        <div class="border-t border-neutral-800 text-center py-5 text-xs tracking-wider">
            &copy; {{ date('Y') }} {{ config('app.name') }}
        </div>
    </footer>
    <x-notifikasi />
</body>
</html>
