@props(['url', 'label' => 'Chat WA'])

@if ($url)
    <a href="{{ $url }}" target="_blank" rel="noopener"
       class="inline-block px-2 py-1 rounded text-xs text-white"
       style="background:#25D366">{{ $label }}</a>
@endif