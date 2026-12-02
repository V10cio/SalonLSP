<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap justify-between items-center gap-4">
            <h2>Kelola Pengumuman</h2>
            <a href="{{ route('admin.pengumuman.create') }}" class="lux-btn">+ Tambah Pengumuman</a>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <form method="GET" action="{{ route('admin.pengumuman.index') }}" data-live-skip
              class="mb-6 flex w-full md:w-96 md:ml-auto gap-2">
            <input type="search" name="cari" value="{{ $cari }}" placeholder="Cari judul atau isi..."
                   class="flex-1 border-neutral-300 text-sm">
            <button type="submit" class="lux-btn lux-btn-sm">Cari</button>
        </form>

        <div class="bg-white border border-neutral-200 overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="text-left">
                    <tr>
                        <th class="px-6 py-3">No</th>
                        <th class="px-6 py-3">Pengumuman</th>
                        <th class="px-6 py-3">Media</th>
                        <th class="px-6 py-3">Dibuat</th>
                        <th class="px-6 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengumuman as $p)
                        <tr class="border-t border-neutral-100">
                            <td class="px-6 py-4 text-neutral-500">{{ $pengumuman->firstItem() + $loop->index }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    @if ($p->gambar)
                                        <img src="{{ asset('storage/'.$p->gambar) }}" alt=""
                                             class="w-16 h-16 object-cover border border-neutral-200 shrink-0">
                                    @else
                                        <div class="lux-ph w-16 h-16 shrink-0 flex items-center justify-center">
                                            <x-ikon-perawatan nama="pengumuman" class="w-7 h-7 text-[#b08d57]" />
                                        </div>
                                    @endif
                                    <div>
                                        <div class="lux-serif text-xl">{{ $p->judul }}</div>
                                        <div class="text-xs text-neutral-500 max-w-md">{{ \Illuminate\Support\Str::limit($p->isi, 90) }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex gap-2">
                                    <span class="px-2 py-1 border text-[10px] uppercase tracking-[.14em] {{ $p->gambar ? 'border-neutral-400 text-neutral-700' : 'border-neutral-200 text-neutral-300' }}">Gambar</span>
                                    <span class="px-2 py-1 border text-[10px] uppercase tracking-[.14em] {{ $p->video_url ? 'border-neutral-400 text-neutral-700' : 'border-neutral-200 text-neutral-300' }}">Video</span>
                                </div>
                            </td>
                            <td class="px-6 py-4 text-neutral-600 whitespace-nowrap">{{ $p->created_at->format('d-m-Y') }}</td>
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('admin.pengumuman.edit', $p) }}" class="lux-btn-outline lux-btn-xs">Ubah</a>
                                    <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}"
                                          data-confirm="Yakin ingin menghapus pengumuman ini?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="lux-btn-danger lux-btn-xs">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-12 text-center text-neutral-500">
                                @if ($cari)
                                    Tidak ada pengumuman yang cocok dengan pencarian.
                                    <a class="underline" href="{{ route('admin.pengumuman.index') }}">Hapus pencarian</a>
                                @else
                                    Belum ada pengumuman.
                                    <a class="underline" href="{{ route('admin.pengumuman.create') }}">Tambah pengumuman pertama</a>.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination (5 data per halaman) --}}
        {{ $pengumuman->links('vendor.pagination.lux') }}
    </div>
</x-app-layout>