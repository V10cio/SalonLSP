@php $totalMenunggu = array_sum($jumlah); @endphp

<x-app-layout>
    <x-slot name="header">
        <h2>Dashboard Admin</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">

        {{-- Banner --}}
        <section class="lux-hero text-white p-8 md:p-12" style="background:linear-gradient(135deg,#171717,#3b2f25)">
            <div class="lux-glow lux-glow-1"></div>
            <div class="lux-glow lux-glow-2"></div>

            <div class="relative flex flex-col md:flex-row md:items-end md:justify-between gap-6">
                <div>
                    <div class="lux-eyebrow mb-3" style="color:#e6cfa3">{{ $tanggalHariIni }}</div>
                    <h1 class="lux-serif text-4xl md:text-5xl leading-tight">
                        {{ $sapaan }},<br>{{ auth()->user()->name }}
                    </h1>
                    <p class="mt-4 text-sm font-light text-neutral-300 max-w-xl">
                        @if ($totalMenunggu > 0)
                            Ada <b class="text-white">{{ $totalMenunggu }}</b> item yang menunggu verifikasi Anda.
                        @else
                            Semua sudah terverifikasi. Tidak ada yang menunggu saat ini.
                        @endif
                    </p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('admin.reservasi.index') }}" class="lux-btn-light">Reservasi</a>
                    <a href="{{ route('admin.pembayaran.index') }}" class="lux-btn-light">Pembayaran</a>
                </div>
            </div>
        </section>

        {{-- Kartu statistik --}}
        <section class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach ([
                ['Akun Menunggu', $jumlah['akun'], 'Perlu diverifikasi', route('admin.akun.index'), true],
                ['Reservasi Menunggu', $jumlah['reservasi'], 'Perlu diverifikasi', route('admin.reservasi.index'), true],
                ['Pembayaran Menunggu', $jumlah['pembayaran'], 'Perlu diverifikasi', route('admin.pembayaran.index'), true],
            ] as [$label, $angka, $ket, $link, $sorot])
                @php $aktif = $sorot && $angka > 0; @endphp
                <a href="{{ $link }}" class="block bg-white border p-5 transition hover:shadow-md {{ $aktif ? 'border-[#b08d57]' : 'border-neutral-200' }}">
                    <div class="lux-eyebrow" style="{{ $aktif ? '' : 'color:#888' }}">{{ $label }}</div>
                    <div class="lux-serif text-5xl mt-2">{{ $angka }}</div>
                    <div class="text-xs text-neutral-500 mt-1">{{ $ket }}</div>
                </a>
            @endforeach

            <div class="bg-black text-white p-5">
                <div class="lux-eyebrow" style="color:#e6cfa3">Pendapatan</div>
                <div class="lux-serif text-3xl mt-3 leading-tight">Rp {{ number_format($pendapatan, 0, ',', '.') }}</div>
                <div class="text-xs text-neutral-400 mt-2">Pembayaran terkonfirmasi</div>
            </div>
        </section>

        {{-- Grafik dan ringkasan --}}
        <section class="grid lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-neutral-200 p-6">
                <div class="lux-eyebrow mb-1">7 Hari ke Depan</div>
                <h3 class="lux-serif text-2xl mb-6">Jadwal Reservasi</h3>

                <div class="flex items-end gap-3 h-44">
                    @foreach ($grafik as $g)
                        <div class="flex-1 flex flex-col items-center justify-end h-full">
                            <div class="text-xs text-neutral-500 mb-1">{{ $g['jumlah'] }}</div>
                            <div class="w-full max-w-[44px]"
                                 style="height:{{ $g['jumlah'] > 0 ? max(6, round($g['jumlah'] / $maks * 100)) : 2 }}%;
                                        background:{{ $g['jumlah'] > 0 ? 'linear-gradient(#b08d57,#d8bf8e)' : '#e7e2da' }}"></div>
                        </div>
                    @endforeach
                </div>
                <div class="flex gap-3 mt-2">
                    @foreach ($grafik as $g)
                        <div class="flex-1 text-center">
                            <div class="text-[11px] uppercase tracking-[.15em]">{{ $g['label'] }}</div>
                            <div class="text-[10px] text-neutral-400">{{ $g['tanggal'] }}</div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="bg-white border border-neutral-200 p-6">
                <div class="lux-eyebrow mb-1">Ringkasan</div>
                <h3 class="lux-serif text-2xl mb-4">Salon Anda</h3>

                <dl class="divide-y divide-neutral-100 text-sm">
                    @foreach ([
                        ['Pelanggan aktif', $ringkasan['pelanggan']],
                        ['Jadwal hari ini', $ringkasan['hariIni']],
                        ['Total reservasi', $ringkasan['totalReservasi']],
                        ['Pengumuman', $ringkasan['pengumuman']],
                    ] as [$nama, $angka])
                        <div class="flex justify-between items-baseline py-3">
                            <dt class="text-neutral-500">{{ $nama }}</dt>
                            <dd class="lux-serif text-3xl">{{ $angka }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>
        </section>

        {{-- Perlu diverifikasi --}}
        <section>
            <div class="lux-eyebrow mb-1">Prioritas</div>
            <h3 class="lux-serif text-3xl mb-4">Perlu Diverifikasi</h3>

            <div class="grid lg:grid-cols-3 gap-6">

                {{-- Akun --}}
                <div class="bg-white border border-neutral-200">
                    <div class="flex justify-between items-center px-5 py-4 border-b border-neutral-100">
                        <div class="text-[11px] uppercase tracking-[.2em]">Akun Baru ({{ $jumlah['akun'] }})</div>
                        <a href="{{ route('admin.akun.index') }}" class="lux-link">Semua</a>
                    </div>
                    @forelse ($daftar['akun'] as $a)
                        <div class="px-5 py-4 border-b border-neutral-100 last:border-0">
                            <div class="font-medium text-sm">{{ $a->name }}</div>
                            <div class="text-xs text-neutral-500">{{ $a->email }} · {{ $a->no_hp }}</div>
                            <div class="mt-3"><x-verify-buttons :action="route('admin.akun.update', $a)" /></div>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-neutral-400">Tidak ada yang menunggu ✓</div>
                    @endforelse
                </div>

                {{-- Reservasi --}}
                <div class="bg-white border border-neutral-200">
                    <div class="flex justify-between items-center px-5 py-4 border-b border-neutral-100">
                        <div class="text-[11px] uppercase tracking-[.2em]">Reservasi ({{ $jumlah['reservasi'] }})</div>
                        <a href="{{ route('admin.reservasi.index') }}" class="lux-link">Semua</a>
                    </div>
                    @forelse ($daftar['reservasi'] as $r)
                        <div class="px-5 py-4 border-b border-neutral-100 last:border-0">
                            <div class="font-medium text-sm">{{ $r->user->name }} · {{ $r->perawatan->nama }}</div>
                            <div class="text-xs text-neutral-500">
                                {{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y') }}, {{ substr($r->jam, 0, 5) }}
                            </div>
                            <div class="mt-3"><x-verify-buttons :action="route('admin.reservasi.update', $r)" /></div>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-neutral-400">Tidak ada yang menunggu ✓</div>
                    @endforelse
                </div>

                {{-- Pembayaran --}}
                <div class="bg-white border border-neutral-200">
                    <div class="flex justify-between items-center px-5 py-4 border-b border-neutral-100">
                        <div class="text-[11px] uppercase tracking-[.2em]">Pembayaran ({{ $jumlah['pembayaran'] }})</div>
                        <a href="{{ route('admin.pembayaran.index') }}" class="lux-link">Semua</a>
                    </div>
                    @forelse ($daftar['pembayaran'] as $p)
                        <div class="px-5 py-4 border-b border-neutral-100 last:border-0">
                            <div class="flex gap-3">
                                <a href="{{ asset('storage/'.$p->bukti_bayar) }}" target="_blank" class="shrink-0">
                                    <img src="{{ asset('storage/'.$p->bukti_bayar) }}" alt="Bukti"
                                         class="w-14 h-14 object-cover border border-neutral-200">
                                </a>
                                <div>
                                    <div class="font-medium text-sm">{{ $p->reservasi->user->name }} · {{ $p->reservasi->perawatan->nama }}</div>
                                    <div class="text-xs text-neutral-500">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</div>
                                </div>
                            </div>
                            <div class="mt-3"><x-verify-buttons :action="route('admin.pembayaran.update', $p)" /></div>
                        </div>
                    @empty
                        <div class="px-5 py-8 text-center text-sm text-neutral-400">Tidak ada yang menunggu ✓</div>
                    @endforelse
                </div>
            </div>
        </section>
    </div>
</x-app-layout>