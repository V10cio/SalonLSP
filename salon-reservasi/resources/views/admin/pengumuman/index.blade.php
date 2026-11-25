<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kelola Pengumuman</h2>
            <a href="{{ route('admin.pengumuman.create') }}"
               class="px-4 py-2 bg-gray-800 text-white rounded text-sm">+ Tambah Pengumuman</a>
        </div>
    </x-slot>

    <div class="py-8 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <x-alert />

        <div class="bg-white shadow rounded overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 text-left">
                    <tr>
                        <th class="p-3">Judul</th>
                        <th class="p-3">Gambar</th>
                        <th class="p-3">Video</th>
                        <th class="p-3">Dibuat</th>
                        <th class="p-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengumuman as $p)
                        <tr class="border-t">
                            <td class="p-3">{{ $p->judul }}</td>
                            <td class="p-3">
                                @if ($p->gambar)
                                    <img src="{{ asset('storage/'.$p->gambar) }}" alt="" class="h-12 rounded">
                                @else
                                    -
                                @endif
                            </td>
                            <td class="p-3">{{ $p->video_url ? 'Ada' : '-' }}</td>
                            <td class="p-3">{{ $p->created_at->format('d-m-Y') }}</td>
                            <td class="p-3 flex gap-2 items-center">
                                <a href="{{ route('admin.pengumuman.edit', $p) }}"
                                   class="px-2 py-1 bg-blue-600 text-white rounded text-xs">Ubah</a>
                                <form method="POST" action="{{ route('admin.pengumuman.destroy', $p) }}"
                                    data-confirm="Yakin ingin menghapus pengumuman ini?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-2 py-1 bg-red-600 text-white rounded text-xs">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-6 text-center text-gray-500">Belum ada pengumuman.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>