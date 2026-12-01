<x-app-layout>
    <x-slot name="header">
        <h2>Dashboard</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        {{-- Banner sapaan --}}
        <section class="lux-hero text-white p-8 md:p-12"
                 style="background:linear-gradient(135deg,#171717,#3b2f25)">
            <div class="lux-glow lux-glow-1"></div>
            <div class="lux-glow lux-glow-2"></div>

            <div class="relative">
                <div class="lux-eyebrow mb-3" style="color:#e6cfa3">{{ $tanggalHariIni }}</div>
                <h1 class="lux-serif text-4xl md:text-5xl leading-tight">
                    {{ $sapaan }},<br>{{ auth()->user()->name }}
                </h1>
                <p class="mt-4 text-sm font-light text-neutral-300 max-w-xl">
                    Kelola reservasi perawatan Anda, pantau statusnya, dan temukan perawatan favorit di satu tempat.
                </p>
                <div class="mt-8 flex flex-wrap items-center gap-5">
                    <a href="{{ route('pelanggan.reservasi.create') }}" class="lux-btn-light">Buat Reservasi</a>
                    <a href="{{ route('pelanggan.reservasi.index') }}" class="lux-link" style="color:#e6cfa3">Lihat Semua Reservasi</a>
                </div>
            </div>
        </section>

        {{-- Statistik --}}
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([
                ['Total Reservasi', $statistik['total'], 'Seluruh reservasi Anda', false],
                ['Menunggu', $statistik['menunggu'], 'Sedang dicek admin', false],
                ['Diterima', $statistik['diterima'], 'Jadwal terkonfirmasi', false],
                ['Perlu Dibayar', $statistik['perluBayar'], 'Segera selesaikan pembayaran', true],
            ] as [$label, $angka, $ket, $sorot])
                @php $aktif = $sorot && $angka > 0; @endphp
                <a href="{{ route('pelanggan.reservasi.index') }}"
                   class="block bg-white border p-5 transition hover:shadow-md {{ $aktif ? 'border-[#b08d57]' : 'border-neutral-200' }}">
                    <div class="lux-eyebrow" style="{{ $aktif ? '' : 'color:#888' }}">{{ $label }}</div>
                    <div class="lux-serif text-5xl mt-2">{{ $angka }}</div>
                    <div class="text-xs text-neutral-500 mt-1">{{ $ket }}</div>
                </a>
            @endforeach
        </section>

        {{-- Progres dan jadwal berikutnya --}}
        <section class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-neutral-200 p-6">
                <div class="lux-eyebrow mb-1">Progres</div>
                <h3 class="lux-serif text-2xl mb-6">Reservasi Terakhir Anda</h3>

                @if ($terakhir)
                    <div class="flex items-start">
                        @foreach (['Reservasi dibuat', 'Verifikasi admin', 'Pembayaran', 'Terkonfirmasi'] as $i => $nama)
                            @php
                                $n = $i + 1;
                                $state = $n <= $progres['selesai'] ? 'done'
                                    : ($n === $progres['selesai'] + 1 ? ($progres['gagal'] ? 'gagal' : 'aktif') : 'tunda');
                                $lingkaran = [
                                    'done' => 'bg-black text-white border-black',
                                    'aktif' => 'bg-white text-black border-[#b08d57] ring-4 ring-[#b08d57]/20',
                                    'gagal' => 'bg-red-600 text-white border-red-600',
                                    'tunda' => 'bg-white text-neutral-400 border-neutral-300',
                                ][$state];
                            @endphp
                            <div class="flex-1 text-center">
                                <div class="relative flex items-center justify-center">
                                    @if (! $loop->first)
                                        <div class="absolute right-1/2 top-1/2 w-full h-px {{ $n <= $progres['selesai'] ? 'bg-black' : 'bg-neutral-300' }}"></div>
                                    @endif
                                    <div class="relative z-10 w-9 h-9 rounded-full border flex items-center justify-center text-sm {{ $lingkaran }}">
                                        @if ($state === 'done') ✓ @elseif ($state === 'gagal') ✕ @else {{ $n }} @endif
                                    </div>
                                </div>
                                <div class="mt-2 text-[10px] sm:text-[11px] uppercase tracking-[.12em] {{ $state === 'tunda' ? 'text-neutral-400' : 'text-neutral-800' }}">
                                    {{ $nama }}
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-4 border-t border-neutral-200 text-sm text-neutral-600">
                        {{ $terakhir->perawatan->nama }} ·
                        {{ \Carbon\Carbon::parse($terakhir->tanggal)->format('d-m-Y') }},
                        {{ substr($terakhir->jam, 0, 5) }}
                    </div>
                @else
                    <div class="text-sm text-neutral-500 py-6">
                        Belum ada reservasi.
                        <a class="underline" href="{{ route('pelanggan.reservasi.create') }}">Buat reservasi pertama Anda</a>.
                    </div>
                @endif
            </div>

            <div class="bg-black text-white p-6 flex flex-col">
                <div class="lux-eyebrow mb-1" style="color:#e6cfa3">Berikutnya</div>
                <h3 class="lux-serif text-2xl mb-5">Jadwal Anda</h3>

                @if ($berikutnya)
                    <div class="flex items-center gap-4">
                        <div class="text-center border border-neutral-700 px-4 py-3">
                            <div class="lux-serif text-4xl leading-none">{{ $waktuBerikutnya->format('d') }}</div>
                            <div class="text-[10px] uppercase tracking-[.2em] mt-1" style="color:#e6cfa3">
                                {{ $waktuBerikutnya->translatedFormat('M') }}
                            </div>
                        </div>
                        <div class="text-sm">
                            <div class="font-medium">{{ $berikutnya->perawatan->nama }}</div>
                            <div class="text-neutral-400">Pukul {{ substr($berikutnya->jam, 0, 5) }}</div>
                        </div>
                    </div>
                    <p class="mt-5 text-xs text-neutral-400">{{ ucfirst($waktuBerikutnya->diffForHumans()) }}</p>
                @else
                    <p class="text-sm text-neutral-400">Belum ada jadwal terkonfirmasi yang akan datang.</p>
                    <a href="{{ route('pelanggan.reservasi.create') }}" class="lux-btn-light mt-auto self-start">Pesan Sekarang</a>
                @endif
            </div>
        </section>

        {{-- Pengingat --}}
        @if (count($pengingat))
            <section>
                <div class="lux-eyebrow mb-3">Pengingat</div>
                <div class="space-y-3">
                    @foreach ($pengingat as $p)
                        @php
                            $warna = [
                                'success' => 'border-green-500 bg-green-50 text-green-900',
                                'warning' => 'border-yellow-500 bg-yellow-50 text-yellow-900',
                                'error' => 'border-red-500 bg-red-50 text-red-900',
                                'info' => 'border-blue-400 bg-blue-50 text-blue-900',
                            ][$p['tipe']];
                        @endphp
                        <div class="border-l-4 p-4 text-sm flex justify-between items-center gap-4 {{ $warna }}">
                            <span>{{ $p['pesan'] }}</span>
                            @if (! empty($p['link']))
                                <a href="{{ $p['link'] }}" class="underline whitespace-nowrap">{{ $p['aksi'] }}</a>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
        @endif

        {{-- Riwayat dan pengumuman --}}
        <section class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-neutral-200">
                <div class="flex justify-between items-center p-6 pb-3">
                    <h3 class="lux-serif text-2xl">Riwayat Reservasi</h3>
                    <a href="{{ route('pelanggan.reservasi.index') }}" class="lux-link">Lihat semua</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm">
                        <thead class="text-left text-[11px] uppercase tracking-[.15em] text-neutral-500">
                            <tr>
                                <th class="px-6 py-2 font-normal">Perawatan</th>
                                <th class="px-6 py-2 font-normal">Jadwal</th>
                                <th class="px-6 py-2 font-normal">Status</th>
                                <th class="px-6 py-2 font-normal">Pembayaran</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($riwayat as $r)
                                <tr class="border-t border-neutral-100">
                                    <td class="px-6 py-3">{{ $r->perawatan->nama }}</td>
                                    <td class="px-6 py-3 text-neutral-600">
                                        {{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y') }}, {{ substr($r->jam, 0, 5) }}
                                    </td>
                                    <td class="px-6 py-3"><x-status-badge :status="$r->status" /></td>
                                    <td class="px-6 py-3">
                                        @if ($r->pembayaran)
                                            <x-status-badge :status="$r->pembayaran->status" />
                                        @else
                                            <span class="text-neutral-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-neutral-500">Belum ada reservasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white border border-neutral-200 p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="lux-serif text-2xl">Pengumuman</h3>
                    <a href="{{ route('pelanggan.pengumuman.index') }}" class="lux-link">Semua</a>
                </div>

                <div class="space-y-5">
                    @forelse ($pengumuman as $p)
                        <div>
                            <div class="text-[11px] uppercase tracking-[.2em] text-neutral-400">
                                {{ $p->created_at->format('d M Y') }}
                            </div>
                            <div class="lux-serif text-xl mt-0.5">{{ $p->judul }}</div>
                            <p class="text-sm text-neutral-600 font-light mt-1">{{ Str::limit($p->isi, 80) }}</p>
                        </div>
                    @empty
                        <p class="text-sm text-neutral-500">Belum ada pengumuman.</p>
                    @endforelse
                </div>
            </div>
        </section>

        {{-- Pilihan perawatan --}}
        <section>
            <div class="flex justify-between items-end mb-4">
                <div>
                    <div class="lux-eyebrow mb-1">Koleksi</div>
                    <h3 class="lux-serif text-3xl">Pilih Perawatan</h3>
                </div>
            </div>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach ($perawatan as $p)
                    @php $file = 'images/perawatan/'.Str::slug($p->nama).'.jpg'; @endphp
                    <a href="{{ route('pelanggan.reservasi.create', ['perawatan' => $p->id]) }}" class="lux-card block bg-white border border-neutral-200">
                        <div class="lux-card-img aspect-[3/4] bg-neutral-100">
                            @if (file_exists(public_path($file)))
                                <img src="{{ asset($file) }}" alt="{{ $p->nama }}" class="w-full h-full object-cover">
                            @else
                                <div class="lux-ph w-full h-full flex items-center justify-center">
                                    <x-ikon-perawatan :nama="$p->nama" class="lux-ph-icon w-14 h-14 text-[#b08d57]" />
                                </div>
                            @endif
                        </div>
                        <div class="p-3 text-center">
                            <div class="text-[11px] uppercase tracking-[.2em]">{{ $p->nama }}</div>
                            <div class="lux-serif text-lg mt-1">Rp {{ number_format($p->harga, 0, ',', '.') }}</div>
                            <div class="text-[11px] uppercase tracking-[.15em] mt-1" style="color:#b08d57">Pesan</div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    </div>
</x-app-layout>