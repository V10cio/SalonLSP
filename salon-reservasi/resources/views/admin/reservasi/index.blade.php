@php
    $tab = [
        'semua' => ['Semua', $reservasi->count()],
        'menunggu' => ['Menunggu', $reservasi->where('status', 'menunggu')->count()],
        'diterima' => ['Diterima', $reservasi->where('status', 'diterima')->count()],
        'ditolak' => ['Ditolak', $reservasi->where('status', 'ditolak')->count()],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2>Verifikasi Reservasi</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ filter: 'semua', cari: '' }">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <x-filter-status :tabs="$tab" />
            <input type="search" x-model="cari" placeholder="Cari pelanggan atau perawatan..."
                   class="w-full md:w-72 border-neutral-300 text-sm">
        </div>

        <div class="bg-white border border-neutral-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left">
                    <tr>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Perawatan</th>
                        <th class="px-6 py-3">Jadwal</th>
                        <th class="px-6 py-3">Catatan</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Pembayaran</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $r)
                        @php $tgl = \Carbon\Carbon::parse($r->tanggal); @endphp
                        <tr class="border-t border-neutral-100"
                            data-cari="{{ \Illuminate\Support\Str::lower($r->user->name.' '.$r->perawatan->nama) }}"
                            x-show="(filter === 'semua' || filter === '{{ $r->status }}') && $el.dataset.cari.includes(cari.toLowerCase())">
                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $r->user->name }}</div>
                                <div class="text-xs text-neutral-500">{{ $r->user->no_hp }}</div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $r->perawatan->nama }}
                                <div class="text-xs text-neutral-500">Rp {{ number_format($r->perawatan->harga, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="lux-serif text-xl leading-none">{{ $tgl->format('d-m-Y') }}</div>
                                <div class="text-xs text-neutral-500 mt-1">Pukul {{ substr($r->jam, 0, 5) }}</div>
                            </td>
                            <td class="px-6 py-4 text-neutral-600 max-w-[200px]">{{ $r->catatan ?? '-' }}</td>
                            <td class="px-6 py-4"><x-status-badge :status="$r->status" /></td>
                            <td class="px-6 py-4">
                                @if ($r->pembayaran)
                                    <x-status-badge :status="$r->pembayaran->status" />
                                @else
                                    <span class="text-xs text-neutral-400">Belum bayar</span>
                                @endif
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($r->status === 'menunggu')
                                        <x-verify-buttons :action="route('admin.reservasi.update', $r)" />
                                    @endif
                                    <x-tombol-wa :url="\App\Support\WhatsApp::link($r->user->no_hp, 'Halo '.$r->user->name.', kami dari '.config('app.name').' terkait reservasi '.$r->perawatan->nama.' pada '.$tgl->format('d-m-Y').' pukul '.substr($r->jam, 0, 5).'.')" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-neutral-500">Belum ada reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>