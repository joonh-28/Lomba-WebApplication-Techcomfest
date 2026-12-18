@props([
    'label',
    'value',
    'icon',
    'meta' => null,
    'tone' => 'primary',
])

<div class="sa-stat-card">
    <span class="sa-stat-icon sa-stat-icon-{{ $tone }}">
        <x-superadmin.icon :name="$icon" :size="22" />
    </span>
    <div class="sa-stat-content">
        <span class="sa-stat-label">{{ $label }}</span>
        <strong class="sa-stat-value">{{ $value }}</strong>
        @if($meta)
            <span class="sa-stat-meta">{{ $meta }}</span>
        @endif
    </div>
</div>
