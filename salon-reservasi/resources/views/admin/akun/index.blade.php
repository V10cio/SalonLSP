@php
    $tab = [
        'semua' => ['Semua', $akun->count()],
        'menunggu' => ['Menunggu', $akun->where('status_akun', 'menunggu')->count()],
        'diterima' => ['Diterima', $akun->where('status_akun', 'diterima')->count()],
        'ditolak' => ['Ditolak', $akun->where('status_akun', 'ditolak')->count()],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2>Verifikasi Akun Pelanggan</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ filter: 'semua', cari: '' }">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            <x-filter-status :tabs="$tab" />
            <input type="search" x-model="cari" placeholder="Cari nama atau email..."
                   class="w-full md:w-72 border-neutral-300 text-sm">
        </div>

        <div class="bg-white border border-neutral-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left">
                    <tr>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">No. HP</th>
                        <th class="px-6 py-3">Terdaftar</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($akun as $a)
                        <tr class="border-t border-neutral-100"
                            data-cari="{{ \Illuminate\Support\Str::lower($a->name.' '.$a->email) }}"
                            x-show="(filter === 'semua' || filter === '{{ $a->status_akun }}') && $el.dataset.cari.includes(cari.toLowerCase())">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <span class="w-9 h-9 rounded-full bg-black text-white flex items-center justify-center lux-serif text-lg shrink-0">
                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($a->name, 0, 1)) }}
                                    </span>
                                    <div>
                                        <div class="font-medium">{{ $a->name }}</div>
                                        <div class="text-xs text-neutral-500">{{ $a->email }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">{{ $a->no_hp }}</td>
                            <td class="px-6 py-4 text-neutral-600">{{ $a->created_at->format('d-m-Y H:i') }}</td>
                            <td class="px-6 py-4"><x-status-badge :status="$a->status_akun" /></td>
                            <td class="px-6 py-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    @if ($a->status_akun === 'menunggu')
                                        <x-verify-buttons :action="route('admin.akun.update', $a)" />
                                    @endif
                                    <x-tombol-wa :url="\App\Support\WhatsApp::link($a->no_hp, 'Halo '.$a->name.', kami dari '.config('app.name').' terkait akun Anda.')" />
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-neutral-500">Belum ada pelanggan terdaftar.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>