@props(['status'])

@php
    [$kotak, $titik] = match ($status) {
        'diterima' => ['bg-green-50 text-green-800 border-green-200', 'bg-green-500'],
        'ditolak' => ['bg-red-50 text-red-800 border-red-200', 'bg-red-500'],
        default => ['bg-amber-50 text-amber-800 border-amber-200', 'bg-amber-500'],
    };
@endphp

<span class="inline-flex items-center gap-1.5 px-2.5 py-1 border text-[10px] uppercase tracking-[.14em] {{ $kotak }}">
    <span class="w-1.5 h-1.5 rounded-full {{ $titik }}"></span>{{ $status }}
</span>