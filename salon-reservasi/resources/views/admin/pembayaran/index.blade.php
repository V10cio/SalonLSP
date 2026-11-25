<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Verifikasi Pembayaran</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <x-alert />

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-3">Pelanggan</th>
                        <th class="p-3">Perawatan</th>
                        <th class="p-3">Jumlah</th>
                        <th class="p-3">Bukti Transfer</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pembayaran as $p)
                        <tr class="border-t">
                            <td class="p-3">{{ $p->reservasi->user->name }}</td>
                            <td class="p-3">{{ $p->reservasi->perawatan->nama }}</td>
                            <td class="p-3">Rp {{ number_format($p->jumlah, 0, ',', '.') }}</td>
                            <td class="p-3">
                                <a href="{{ asset('storage/'.$p->bukti_bayar) }}" target="_blank">
                                    <img src="{{ asset('storage/'.$p->bukti_bayar) }}" alt="Bukti transfer"
                                         class="h-16 rounded border">
                                </a>
                            </td>
                            <td class="p-3"><x-status-badge :status="$p->status" /></td>
                            <td class="p-3">
                                @if ($p->status === 'menunggu')
                                    <x-verify-buttons :action="route('admin.pembayaran.update', $p)" />
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>