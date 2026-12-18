@props(['name', 'size' => 20])

@php
    $iconPath = public_path('icons/' . $name . '.svg');
    $icon = file_exists($iconPath) ? file_get_contents($iconPath) : '';
    $icon = str_replace(['stroke="#ffffff"', 'stroke="#FFFFFF"'], 'stroke="currentColor"', $icon);
@endphp

<span {{ $attributes->merge(['class' => 'sa-icon']) }} style="width: {{ $size }}px; height: {{ $size }}px;" aria-hidden="true">
    {!! $icon !!}
</span>
