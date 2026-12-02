<x-app-layout>
    <x-slot name="header">
        <h2>Pengumuman</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if ($pengumuman->isEmpty())
            <div class="bg-white border border-neutral-200 py-16 px-6 text-center">
                <x-ikon-perawatan nama="pengumuman" class="lux-ph-icon w-14 h-14 mx-auto text-[#b08d57]" />
                <h3 class="lux-serif text-3xl mt-4">Belum Ada Pengumuman</h3>
                <p class="text-sm text-neutral-500 mt-2">Informasi dan promo terbaru dari salon akan muncul di sini.</p>
            </div>
        @else
            @php
                $koleksi = $pengumuman->getCollection();
                // Pengumuman besar hanya di halaman 1; halaman berikutnya semuanya kartu
                $utama = $pengumuman->currentPage() === 1 ? $koleksi->first() : null;
                $lainnya = $utama ? $koleksi->skip(1) : $koleksi;
            @endphp

            {{-- Pengumuman terbaru --}}
            @if ($utama)
            <article class="lux-card grid md:grid-cols-2 bg-white border border-neutral-200 mb-8">
                <div class="lux-card-img bg-neutral-100 min-h-[260px]">
                    @if ($utama->gambar)
                        <img src="{{ asset('storage/'.$utama->gambar) }}" alt="{{ $utama->judul }}"
                             class="w-full h-full object-cover">
                    @else
                        <div class="lux-ph w-full h-full min-h-[260px] flex items-center justify-center">
                            <x-ikon-perawatan nama="pengumuman" class="lux-ph-icon w-16 h-16 text-[#b08d57]" />
                        </div>
                    @endif
                </div>

                <div class="p-8 md:p-10 flex flex-col justify-center">
                    <div class="lux-eyebrow mb-2">Terbaru · {{ $utama->created_at->locale('id')->translatedFormat('d F Y') }}</div>
                    <h3 class="lux-serif text-3xl md:text-4xl leading-tight">{{ $utama->judul }}</h3>
                    <p class="text-sm text-neutral-600 font-light mt-4 whitespace-pre-line">{{ $utama->isi }}</p>

                    @if ($utama->video_url)
                        <div class="mt-5">
                            <x-video-pengumuman :p="$utama" />
                        </div>
                    @endif
                </div>
            </article>
            @endif

            {{-- Navigasi halaman --}}

            {{-- Pengumuman lainnya --}}
            @if ($lainnya->count())
                <div class="lux-eyebrow mb-4">Sebelumnya</div>
                <div class="grid md:grid-cols-2 gap-6">
                    @foreach ($lainnya as $p)
                        <article class="lux-card bg-white border border-neutral-200">
                            @if ($p->gambar)
                                <div class="lux-card-img aspect-[16/9]">
                                    <img src="{{ asset('storage/'.$p->gambar) }}" alt="{{ $p->judul }}"
                                         class="w-full h-full object-cover">
                                </div>
                            @endif

                            <div class="p-6">
                                <div class="text-[11px] uppercase tracking-[.2em] text-neutral-400">
                                    {{ $p->created_at->locale('id')->translatedFormat('d F Y') }}
                                </div>
                                <h3 class="lux-serif text-2xl mt-1">{{ $p->judul }}</h3>
                                <p class="text-sm text-neutral-600 font-light mt-2 whitespace-pre-line">{{ $p->isi }}</p>

                                @if ($p->video_url)
                                    <div class="mt-4">
                                        <x-video-pengumuman :p="$p" />
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        @endif
    </div>
</x-app-layout>