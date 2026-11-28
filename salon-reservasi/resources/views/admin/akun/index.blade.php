<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Verifikasi Akun Pelanggan</h2>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <x-alert />

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-3">Nama</th>
                        <th class="p-3">Email</th>
                        <th class="p-3">No. HP</th>
                        <th class="p-3">Terdaftar</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($akun as $a)
                        <tr class="border-t">
                            <td class="p-3">{{ $a->name }}</td>
                            <td class="p-3">{{ $a->email }}</td>
                            <td class="p-3">{{ $a->no_hp }}</td>
                            <td class="p-3">{{ $a->created_at->format('d-m-Y H:i') }}</td>
                            <td class="p-3"><x-status-badge :status="$a->status_akun" /></td>
                            <td class="p-3">
                                @if ($a->status_akun === 'menunggu')
                                    <x-verify-buttons :action="route('admin.akun.update', $a)" />
                                @endif
                                <x-tombol-wa :url="\App\Support\WhatsApp::link($a->no_hp, 'Halo '.$a->name.', kami dari '.config('app.name').' terkait akun Anda.')" />
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada pelanggan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>