@props(['p'])

@if ($p->embed_url)
    <div x-data="{ main: false }" class="group relative aspect-video mb-2 bg-black overflow-hidden">
        <button type="button" x-show="!main" @click="main = true"
                class="absolute inset-0 w-full h-full" aria-label="Putar video {{ $p->judul }}">
            <img src="{{ $p->thumbnail_url }}" alt="" loading="lazy"
                 class="w-full h-full object-cover opacity-90 transition-transform duration-700 group-hover:scale-105">
            <span class="absolute inset-0 flex items-center justify-center">
                <span class="w-16 h-16 rounded-full border border-white/80 bg-black/40 flex items-center justify-center">
                    <svg class="w-6 h-6 text-white ml-1" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M8 5v14l11-7z"/>
                    </svg>
                </span>
            </span>
        </button>

        <template x-if="main">
            <iframe src="{{ $p->embed_url }}?autoplay=1&amp;rel=0"
                    class="absolute inset-0 w-full h-full"
                    title="{{ $p->judul }}"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen></iframe>
        </template>
    </div>
    <a href="{{ $p->video_url }}" target="_blank" rel="noopener"
       class="lux-link inline-block mb-3">Buka di YouTube</a>
@elseif ($p->is_file_video)
    <video controls preload="metadata" class="w-full mb-4 bg-black">
        <source src="{{ $p->video_url }}">
    </video>
@elseif ($p->video_url)
    <a href="{{ $p->video_url }}" target="_blank" rel="noopener"
       class="lux-link inline-block mb-3">Tonton video</a>
@endif
