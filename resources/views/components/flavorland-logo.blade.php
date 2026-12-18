<span {{ $attributes->merge(['class' => 'flavorland-logo']) }} aria-label="FlavorLand">
    <span class="flavorland-logo__flavor">flavor</span><span class="flavorland-logo__land">Land</span>
</span>

@once
<style>
    .flavorland-logo {
        display: inline-flex;
        align-items: center;
        font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        font-weight: 800;
        font-size: 24px;
        letter-spacing: -0.5px;
        line-height: 1;
        color: #084C61;
        white-space: nowrap;
    }

    .flavorland-logo__flavor {
        color: #00B4D8;
    }

    .flavorland-logo__land {
        color: #2EC4B6;
    }
</style>
@endonce
