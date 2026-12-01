<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <h2>Reservasi Saya</h2>
            <a href="{{ route('pelanggan.reservasi.create') }}" class="lux-btn">+ Buat Reservasi</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ filter: 'semua' }">
        @if ($reservasi->isEmpty())
            <div class="bg-white border border-neutral-200 py-16 px-6 text-center">
                <x-ikon-perawatan nama="reservasi" class="lux-ph-icon w-14 h-14 mx-auto text-[#b08d57]" />
                <h3 class="lux-serif text-3xl mt-4">Belum Ada Reservasi</h3>
                <p class="text-sm text-neutral-500 mt-2">Pilih perawatan favorit Anda dan tentukan jadwalnya.</p>
                <a href="{{ route('pelanggan.reservasi.create') }}" class="lux-btn mt-6">Buat Reservasi Pertama</a>
            </div>
        @else
            @php
                $tab = [
                    'semua' => ['Semua', $reservasi->count()],
                    'menunggu' => ['Menunggu', $reservasi->where('status', 'menunggu')->count()],
                    'diterima' => ['Diterima', $reservasi->where('status', 'diterima')->count()],
                    'ditolak' => ['Ditolak', $reservasi->where('status', 'ditolak')->count()],
                ];
            @endphp

            <div class="flex flex-wrap gap-2 mb-6">
                @foreach ($tab as $kunci => [$label, $jumlah])
                    <button type="button" @click="filter = '{{ $kunci }}'"
                            :class="filter === '{{ $kunci }}' ? 'bg-black text-white border-black' : 'bg-white text-neutral-600 border-neutral-300 hover:border-black'"
                            class="px-4 py-2 border text-[11px] uppercase tracking-[.18em] transition">
                        {{ $label }} <span class="opacity-60">({{ $jumlah }})</span>
                    </button>
                @endforeach
            </div>

            @foreach ($reservasi as $r)
                @php
                    $t = \Carbon\Carbon::parse($r->tanggal)->locale('id');
                    $bisaBayar = $r->status === 'diterima' && (! $r->pembayaran || $r->pembayaran->status === 'ditolak');
                @endphp

                <div x-show="filter === 'semua' || filter === '{{ $r->status }}'" x-transition.opacity
                     class="flex flex-col md:flex-row md:items-center gap-5 bg-white border border-neutral-200 p-5 mb-4 {{ $bisaBayar ? 'border-l-4 border-l-[#b08d57]' : '' }}">

                    <div class="text-center border border-neutral-200 px-5 py-3 md:min-w-[88px]">
                        <div class="lux-serif text-4xl leading-none">{{ $t->format('d') }}</div>
                        <div class="text-[10px] uppercase tracking-[.2em] mt-1" style="color:#b08d57">
                            {{ $t->translatedFormat('M Y') }}
                        </div>
                    </div>

                    <div class="flex-1">
                        <div class="lux-serif text-2xl">{{ $r->perawatan->nama }}</div>
                        <div class="text-sm text-neutral-500 mt-0.5">
                            Pukul {{ substr($r->jam, 0, 5) }} · {{ $r->perawatan->durasi_menit }} menit ·
                            Rp {{ number_format($r->perawatan->harga, 0, ',', '.') }}
                        </div>
                        @if ($r->catatan)
                            <div class="text-xs text-neutral-400 mt-1">Catatan: {{ $r->catatan }}</div>
                        @endif
                    </div>

                    <div class="space-y-2">
                        <div class="flex items-center gap-3">
                            <span class="w-24 text-[10px] uppercase tracking-[.15em] text-neutral-400">Reservasi</span>
                            <x-status-badge :status="$r->status" />
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="w-24 text-[10px] uppercase tracking-[.15em] text-neutral-400">Pembayaran</span>
                            @if ($r->pembayaran)
                                <x-status-badge :status="$r->pembayaran->status" />
                            @else
                                <span class="text-xs text-neutral-400">Belum bayar</span>
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-2 md:justify-end md:min-w-[170px]">
                        @if ($bisaBayar)
                            <a href="{{ route('pelanggan.pembayaran.create', $r) }}" class="lux-btn lux-btn-sm">Bayar</a>
                        @endif
                        <x-tombol-wa label="Kabari Admin"
                            :url="\App\Support\WhatsApp::keAdmin('Halo Admin '.config('app.name').', saya '.auth()->user()->name.' ingin menanyakan reservasi '.$r->perawatan->nama.' pada '.$t->format('d-m-Y').' pukul '.substr($r->jam, 0, 5).'.')" />
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</x-app-layout>