@php
    $tab = [
        'semua' => ['Semua', $hitung->sum()],
        'menunggu' => ['Menunggu', $hitung['menunggu'] ?? 0],
        'diterima' => ['Diterima', $hitung['diterima'] ?? 0],
        'ditolak' => ['Ditolak', $hitung['ditolak'] ?? 0],
    ];
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2>Verifikasi Akun Pelanggan</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
            {{-- Tab filter status (server-side) --}}
            <div class="flex flex-wrap gap-2">
                @foreach ($tab as $kunci => [$label, $jumlah])
                    @php
                        $aktif = ($status ?? 'semua') === $kunci;
                        $param = array_filter([
                            'status' => $kunci === 'semua' ? null : $kunci,
                            'cari' => $cari ?: null,
                        ]);
                    @endphp
                    <a href="{{ route('admin.akun.index', $param) }}"
                       class="px-4 py-2 border text-[11px] uppercase tracking-[.18em] transition {{ $aktif ? 'bg-black text-white border-black' : 'bg-white text-neutral-600 border-neutral-300 hover:border-black' }}">
                        {{ $label }} <span class="opacity-60">({{ $jumlah }})</span>
                    </a>
                @endforeach
            </div>

            {{-- Pencarian (server-side) --}}
            <form method="GET" action="{{ route('admin.akun.index') }}" data-live-skip
                  class="flex w-full md:w-96 gap-2">
                @if ($status)
                    <input type="hidden" name="status" value="{{ $status }}">
                @endif
                <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari nama atau email..."
                       class="flex-1 border-neutral-300 text-sm">
                <button type="submit" class="lux-btn lux-btn-sm">Cari</button>
            </form>
        </div>

        <div class="bg-white border border-neutral-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Pelanggan</th>
                        <th class="px-6 py-3">No. HP</th>
                        <th class="px-6 py-3">Terdaftar</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($akun as $a)
                        <tr class="border-t border-neutral-100">
                            <td class="px-6 py-4 text-neutral-500">{{ $akun->firstItem() + $loop->index }}</td>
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
                            <td colspan="6" class="px-6 py-12 text-center text-neutral-500">
                                @if ($status || $cari)
                                    Tidak ada data yang cocok dengan filter atau pencarian.
                                    <a class="underline" href="{{ route('admin.akun.index') }}">Hapus filter</a>
                                @else
                                    Belum ada pelanggan terdaftar.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination (5 data per halaman) --}}
        {{ $akun->links('vendor.pagination.lux') }}

        @if (! $akun->hasPages() && $akun->total() > 0)
            <p class="text-xs text-neutral-500 mt-6">Menampilkan semua {{ $akun->total() }} data.</p>
        @endif
    </div>
</x-app-layout>