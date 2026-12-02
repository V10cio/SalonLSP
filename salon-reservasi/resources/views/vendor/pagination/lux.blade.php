@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Navigasi halaman"
         class="flex flex-col sm:flex-row items-center justify-between gap-3 mt-6">
        <p class="text-xs text-neutral-500">
            Menampilkan <b>{{ $paginator->firstItem() }}</b>–<b>{{ $paginator->lastItem() }}</b>
            dari <b>{{ $paginator->total() }}</b> data
        </p>

        <div class="flex flex-wrap items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="px-3 py-2 border border-neutral-200 text-neutral-300 text-xs">&lsaquo; Sebelumnya</span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev"
                   class="px-3 py-2 border border-neutral-300 text-xs hover:border-black transition">&lsaquo; Sebelumnya</a>
            @endif

            @foreach ($elements as $element)
                @if (is_string($element))
                    <span class="px-2 py-2 text-xs text-neutral-400">{{ $element }}</span>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <span aria-current="page"
                                  class="px-3 py-2 border border-black bg-black text-white text-xs">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}"
                               class="px-3 py-2 border border-neutral-300 text-xs hover:border-black transition">{{ $page }}</a>
                        @endif
                    @endforeach
                @endif
            @endforeach

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next"
                   class="px-3 py-2 border border-neutral-300 text-xs hover:border-black transition">Berikutnya &rsaquo;</a>
            @else
                <span class="px-3 py-2 border border-neutral-200 text-neutral-300 text-xs">Berikutnya &rsaquo;</span>
            @endif
        </div>
    </nav>
@endif