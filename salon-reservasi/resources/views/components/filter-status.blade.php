@props(['tabs'])

<div class="flex flex-wrap gap-2">
    @foreach ($tabs as $kunci => [$label, $jumlah])
        <button type="button" @click="filter = '{{ $kunci }}'"
                :class="filter === '{{ $kunci }}' ? 'bg-black text-white border-black' : 'bg-white text-neutral-600 border-neutral-300 hover:border-black'"
                class="px-4 py-2 border text-[11px] uppercase tracking-[.18em] transition">
            {{ $label }} <span class="opacity-60">({{ $jumlah }})</span>
        </button>
    @endforeach
</div>