<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pengumuman</h2>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8 space-y-4">
        @forelse ($pengumuman as $p)
            <div class="bg-white p-6 shadow rounded">
                <h3 class="font-semibold text-lg">{{ $p->judul }}</h3>
                <div class="text-xs text-gray-500 mb-2">{{ $p->created_at->format('d-m-Y H:i') }}</div>

                @if ($p->gambar)
                    <img src="{{ asset('storage/'.$p->gambar) }}" alt="{{ $p->judul }}"
                         class="mb-3 rounded max-h-64">
                @endif

                @if ($p->embed_url)
                    <div class="aspect-video mb-3">
                        <iframe src="{{ $p->embed_url }}" class="w-full h-full rounded"
                                loading="lazy" allowfullscreen></iframe>
                    </div>
                @elseif ($p->is_file_video)
                    <video controls class="mb-3 rounded w-full max-h-96">
                        <source src="{{ $p->video_url }}">
                    </video>
                @elseif ($p->video_url)
                    <a href="{{ $p->video_url }}" target="_blank" rel="noopener"
                    class="underline text-blue-600 text-sm">Tonton video</a>
                @endif

                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $p->isi }}</p>
            </div>
        @empty
            <div class="bg-white p-6 shadow rounded text-center text-gray-500">Belum ada pengumuman.</div>
        @endforelse
    </div>
</x-app-layout>
