@props(['nama'])

@php $slug = Str::slug($nama); @endphp

<svg viewBox="0 0 64 64" fill="none" stroke="currentColor" stroke-width="1.2"
     stroke-linecap="round" stroke-linejoin="round" {{ $attributes }}>
    @switch($slug)
        @case('potong-rambut')
            <circle cx="14" cy="16" r="6"/>
            <circle cx="14" cy="48" r="6"/>
            <path d="M19 20 L58 44 M19 44 L58 20"/>
            @break

        @case('creambath')
            <path d="M32 8 C32 8 14 28 14 40 A18 18 0 0 0 50 40 C50 28 32 8 32 8 Z"/>
            <path d="M24 42 A8 8 0 0 0 32 50"/>
            @break

        @case('facial')
            <g transform="translate(32 32)">
                @foreach ([0, 60, 120, 180, 240, 300] as $r)
                    <ellipse cx="0" cy="-13" rx="6" ry="12" transform="rotate({{ $r }})"/>
                @endforeach
                <circle r="4"/>
            </g>
            @break

        @case('manicure-pedicure')
            <rect x="20" y="30" width="24" height="26" rx="5"/>
            <rect x="27" y="10" width="10" height="20" rx="2"/>
            <path d="M20 40 H44"/>
            @break

        @default
            <path d="M32 6 L38 26 L58 32 L38 38 L32 58 L26 38 L6 32 L26 26 Z"/>
    @endswitch
</svg>
