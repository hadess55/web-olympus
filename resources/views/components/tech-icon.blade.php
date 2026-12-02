@props([
    'logo' => null,
    'iconify' => null,
    'alt' => '',
    'invert' => false,
    'sizeClass' => 'h-3.5 w-3.5',
    'textClass' => 'text-sm',
])

@if($logo)
    <img
        src="{{ $logo }}"
        alt="{{ $alt }}"
        {{ $attributes->merge(['class' => 'shrink-0 object-contain ' . $sizeClass . ($invert ? ' invert brightness-200' : '')]) }}
        loading="lazy"
        decoding="async"
    >
@elseif($iconify)
    <iconify-icon
        icon="{{ $iconify }}"
        {{ $attributes->merge(['class' => 'shrink-0 leading-none ' . $textClass . ($invert ? ' invert brightness-200' : '')]) }}
        aria-hidden="true"
    ></iconify-icon>
@endif
