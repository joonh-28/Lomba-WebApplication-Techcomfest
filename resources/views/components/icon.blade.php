@props(['name', 'size' => 18])

@php
    $iconName = preg_replace('/[^A-Za-z0-9_-]/', '', (string) $name);
    $iconPath = public_path("icons/{$iconName}.svg");
    $icon = is_file($iconPath) ? file_get_contents($iconPath) : '';

    $icon = preg_replace('/stroke="#[0-9a-fA-F]{3,8}"/', 'stroke="currentColor"', $icon);
    $icon = preg_replace('/fill="#(?!none)[0-9a-fA-F]{3,8}"/i', 'fill="currentColor"', $icon);
    $icon = preg_replace('/\s(?:width|height)="\d+"/', '', $icon);
@endphp

<span
    {{ $attributes->merge([
        'class' => 'sa-icon',
        'style' => "width: {$size}px; height: {$size}px;",
        'aria-hidden' => 'true',
    ]) }}
>
    {!! $icon !!}
</span>
