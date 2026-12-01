@php
    $tab = [
        'semua' => ['Semua', $pembayaran->count()],
        'menunggu' => ['Menunggu', $pembayaran->where('status', 'menunggu')->count()],
        'diterima' => ['Diterima', $pembayaran->where('status', 'diterima')->count()],
        'ditolak' => ['Ditolak', $pembayaran->where('status', 'ditolak')->count()],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2>Verifikasi Pembayaran</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ filter: 'semua', foto: null }"
         @keydown.escape.window="foto = null">
        <div class="mb-6">
            <x-filter-status :tabs="$tab" />
        </div>

        <div class="bg-white border border-neutral-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left">
                    <tr>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">Perawatan</th>
                        <th class="px-6 py-3">Jumlah</th>
                        <th class="px-6 py-3">Bukti Transfer</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayaran as $p)
                        @php $r = $p->reservasi; @endphp
                        <tr class="border-t border-neutral-100"
                            x-show="filter === 'semua' || filter === '{{ $p->status }}'">
                            <td class="px-6 py-4">
                                <div class="font-medium">{{ $r->user->name }}</div>
                                <div class="text-xs text-neutral-500">{{ $r->user->no_hp }}</div>
                            </td>
                            <td class="px-6 py-4">
                                {{ $r->perawatan->nama }}
                                <div class="text-xs text-neutral-500">
                                    {{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y') }}, {{ substr($r->jam, 0, 5) }}
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="lux-serif text-xl">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</span>
                            </td>
                            <td class="px-6 py-4">
                                <button type="button" @click="foto = '{{ asset('storage/'.$p->bukti_bayar) }}'"
                                        class="block border border-neutral-200 hover:border-[#b08d57] transition" title="Klik untuk memperbesar">
                                    <img src="{{ asset('storage/'.$p->bukti_bayar) }}" alt="Bukti transfer"
                                         class="w-16 h-16 object-cover">
                                </button>
                            </td>
                            <td class="px-6 py-4"><x-status-badge :status="$p->status" /></td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($p->status === 'menunggu')
                                        <x-verify-buttons :action="route('admin.pembayaran.update', $p)" />
                                    @endif
                                    <x-tombol-wa :url="\App\Support\WhatsApp::link($r->user->no_hp, 'Halo '.$r->user->name.', kami dari '.config('app.name').' terkait pembayaran '.$r->perawatan->nama.'.')" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-12 text-center text-neutral-500">Belum ada pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Lightbox bukti transfer --}}
        <div x-show="foto" style="display: none;" x-transition.opacity @click="foto = null"
     class="fixed inset-0 z-50 bg-black/85 flex flex-col items-center justify-center p-6">
            <img :src="foto" alt="Bukti transfer" class="max-h-[80vh] max-w-full border border-white/20" @click.stop>
            <a :href="foto" target="_blank" rel="noopener" class="lux-link mt-4" style="color:#e6cfa3" @click.stop>
                Buka di tab baru
            </a>
            <button type="button" @click="foto = null" class="absolute top-5 right-7 text-white text-4xl leading-none">&times;</button>
        </div>
    </div>
</x-app-layout>
