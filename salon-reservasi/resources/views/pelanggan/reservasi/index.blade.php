<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reservasi Saya</h2>
            <a href="{{ route('pelanggan.reservasi.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded text-sm">+ Buat Reservasi</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <x-alert />

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-3">Perawatan</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Jam</th>
                        <th class="p-3">Status Reservasi</th>
                        <th class="p-3">Pembayaran</th>
                        <th class="p-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $r)
                        <tr class="border-t">
                            <td class="p-3">
                                {{ $r->perawatan->nama }}
                                <div class="text-gray-500">Rp {{ number_format($r->perawatan->harga, 0, ',', '.') }}</div>
                            </td>
                            <td class="p-3">{{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y') }}</td>
                            <td class="p-3">{{ substr($r->jam, 0, 5) }}</td>
                            <td class="p-3"><x-status-badge :status="$r->status" /></td>
                            <td class="p-3">
                                @if ($r->pembayaran)
                                    <x-status-badge :status="$r->pembayaran->status" />
                                @else
                                    <span class="text-gray-400">Belum bayar</span>
                                @endif
                            </td>
                            <td class="p-3">
                                @if ($r->status === 'diterima' && (! $r->pembayaran || $r->pembayaran->status === 'ditolak'))
                                    <a class="underline text-blue-600"
                                       href="{{ route('pelanggan.pembayaran.create', $r) }}">Konfirmasi Pembayaran</a>
                                @endif
                                <x-tombol-wa label="Kabari Admin" :url="\App\Support\WhatsApp::keAdmin('Halo Admin '.config('app.name').', saya '.auth()->user()->name.' ingin menanyakan reservasi '.$r->perawatan->nama.' pada '.\Carbon\Carbon::parse($r->tanggal)->format('d-m-Y').' pukul '.substr($r->jam, 0, 5).'.')" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500">Belum ada reservasi.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>