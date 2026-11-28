<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Verifikasi Reservasi</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <x-alert />

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-3">Pelanggan</th>
                        <th class="p-3">Perawatan</th>
                        <th class="p-3">Tanggal</th>
                        <th class="p-3">Jam</th>
                        <th class="p-3">Catatan</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reservasi as $r)
                        <tr class="border-t">
                            <td class="p-3">{{ $r->user->name }}</td>
                            <td class="p-3">{{ $r->perawatan->nama }}</td>
                            <td class="p-3">{{ \Carbon\Carbon::parse($r->tanggal)->format('d-m-Y') }}</td>
                            <td class="p-3">{{ substr($r->jam, 0, 5) }}</td>
                            <td class="p-3">{{ $r->catatan ?? '-' }}</td>
                            <td class="p-3"><x-status-badge :status="$r->status" /></td>
                            <td class="p-3">
                                @if ($r->status === 'menunggu')
                                    <x-verify-buttons :action="route('admin.reservasi.update', $r)" />
                                @endif
                                <x-tombol-wa :url="\App\Support\WhatsApp::link($r->user->no_hp, 'Halo '.$r->user->name.', kami dari '.config('app.name').' terkait reservasi '.$r->perawatan->nama.' pada '.\Carbon\Carbon::parse($r->tanggal)->format('d-m-Y').' pukul '.substr($r->jam, 0, 5).'.')" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="p-6 text-center text-gray-500">Belum ada reservasi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>