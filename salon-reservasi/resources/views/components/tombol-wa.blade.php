@props(['url', 'label' => 'Chat WA'])

@if ($url)
    <a href="{{ $url }}" target="_blank" rel="noopener" class="lux-btn-wa lux-btn-xs">{{ $label }}</a>
@endif