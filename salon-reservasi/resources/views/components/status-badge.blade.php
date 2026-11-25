@props(['status'])

@php
    $warna = match ($status) {
        'diterima' => 'bg-green-100 text-green-800',
        'ditolak' => 'bg-red-100 text-red-800',
        default => 'bg-yellow-100 text-yellow-800',
    };
@endphp

<span class="px-2 py-1 rounded text-xs {{ $warna }}">{{ ucfirst($status) }}</span>